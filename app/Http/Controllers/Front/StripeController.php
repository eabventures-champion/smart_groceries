<?php

namespace App\Http\Controllers\Front;

use Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\PendingCheckout;
use App\Mail\AdminNewOrderMail;
use App\Mail\OrderMail;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Models\ProductAttribute;
use App\Models\Product;
use App\Http\Controllers\Controller;
use App\Notifications\OrderComplete;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Notification;
use Unicodeveloper\Paystack\Paystack;

class StripeController extends Controller
{

    public $paystack;

    public function __construct(?Paystack $paystack = null)
    {
        $this->paystack = $paystack ?? new Paystack();
    }

    /**
     * Calculate authoritative cart subtotal, delivery fee, and final total server-side.
     *
     * @return array{subtotal: float, delivery_fee: float, final_amount: float}
     */
    private function calculateOrderTotals(): array
    {
        $cartTotal = (float) Cart::total(2, '.', '');
        if ($cartTotal <= 0) {
            return ['subtotal' => 0.0, 'delivery_fee' => 0.0, 'final_amount' => 0.0];
        }

        $subtotal = round($cartTotal, 2);
        if (Session::has('coupon')) {
            $couponName = Session::get('coupon')['coupon_name'] ?? null;
            $coupon = $couponName
                ? Coupon::where('coupon_name', $couponName)
                    ->where('coupon_validity', '>=', Carbon::now()->format('Y-m-d'))
                    ->first()
                : null;

            if ($coupon) {
                $discount = ($cartTotal * (float) $coupon->coupon_discount) / 100;
                $subtotal = round(max(0, $cartTotal - $discount), 2);
            } else {
                Session::forget('coupon');
            }
        }

        $orderUser = Auth::id() ? User::find(Auth::id()) : null;
        $isStudent = $orderUser && $orderUser->status_identity === 'student';
        $deliveryFee = (float) \App\Models\SiteSetting::calculateDeliveryFee($subtotal, $isStudent);
        $finalAmount = round($subtotal + $deliveryFee, 2);

        return [
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'final_amount' => $finalAmount,
        ];
    }

    /**
     * Verify Paystack transaction data and idempotently create the order and send alerts.
     *
     * @return array{status: string, order: ?Order, user_id: ?int, message: ?string}
     */
    private function fulfillPaidOrder(array $data): array
    {
        $reference = $data['reference'] ?? null;
        $paidAmountPesewas = (int) ($data['amount'] ?? 0);
        $currency = strtoupper((string) ($data['currency'] ?? ''));
        $gatewayStatus = $data['status'] ?? null;

        if ($gatewayStatus !== 'success' || !$reference || $paidAmountPesewas <= 0) {
            return [
                'status' => 'invalid',
                'order' => null,
                'user_id' => null,
                'message' => 'Something went wrong. Please try again',
            ];
        }

        // Prevent duplicate orders if callback or webhook already processed this Paystack reference.
        $existingOrder = Order::where('transaction_id', $reference)->first();
        if ($existingOrder) {
            PendingCheckout::where('reference', $reference)
                ->where('status', '!=', 'completed')
                ->update([
                    'status' => 'completed',
                    'order_id' => $existingOrder->id,
                    'completed_at' => Carbon::now(),
                ]);

            return [
                'status' => 'already_processed',
                'order' => $existingOrder,
                'user_id' => $existingOrder->user_id ? (int) $existingOrder->user_id : null,
                'message' => 'This payment has already been processed.',
            ];
        }

        $pendingCheckout = PendingCheckout::where('reference', $reference)->first();
        $rawMetadata = $data['metadata'] ?? [];
        if (is_string($rawMetadata)) {
            $decoded = json_decode($rawMetadata, true);
            $rawMetadata = is_array($decoded) ? $decoded : [];
        }

        if ($pendingCheckout) {
            $expectedCurrency = strtoupper((string) $pendingCheckout->currency);
            $expectedPesewas = (int) $pendingCheckout->amount_pesewas;
            if ($currency !== $expectedCurrency || $expectedPesewas <= 0 || $paidAmountPesewas !== $expectedPesewas) {
                return [
                    'status' => 'invalid',
                    'order' => null,
                    'user_id' => null,
                    'message' => 'Payment amount mismatch or invalid transaction.',
                ];
            }

            $metadata = is_array($pendingCheckout->metadata) ? $pendingCheckout->metadata : $rawMetadata;
            $orderUserId = (int) $pendingCheckout->user_id;
            $subtotal = (float) $pendingCheckout->subtotal;
            $deliveryFee = (float) $pendingCheckout->delivery_fee;
            $finalAmount = (float) $pendingCheckout->final_amount;
            $cartItems = is_array($pendingCheckout->cart_items) ? $pendingCheckout->cart_items : [];
        } else {
            // Fallback for session-only flows where no PendingCheckout row exists.
            $totals = $this->calculateOrderTotals();
            $subtotal = $totals['subtotal'];
            $deliveryFee = $totals['delivery_fee'];
            $finalAmount = $totals['final_amount'];
            $expectedPesewas = (int) round($finalAmount * 100);
            $pendingPayment = Session::get('pending_payment');

            if (
                $currency !== 'GHS' ||
                $expectedPesewas <= 0 ||
                $paidAmountPesewas !== $expectedPesewas ||
                ($pendingPayment && (
                    ($pendingPayment['reference'] ?? null) !== $reference ||
                    (int) ($pendingPayment['amount_pesewas'] ?? 0) !== $paidAmountPesewas
                ))
            ) {
                return [
                    'status' => 'invalid',
                    'order' => null,
                    'user_id' => null,
                    'message' => 'Payment amount mismatch or invalid transaction.',
                ];
            }

            $metadata = is_array($rawMetadata) ? $rawMetadata : [];
            $orderUserId = Auth::id() ? (int) Auth::id() : (isset($metadata['user_id']) ? (int) $metadata['user_id'] : 0);
            if ($orderUserId <= 0) {
                return [
                    'status' => 'invalid',
                    'order' => null,
                    'user_id' => null,
                    'message' => 'Unable to identify customer for this payment.',
                ];
            }

            $cartItems = [];
            foreach (Cart::content() as $cart) {
                $cartItems[] = [
                    'product_id' => $cart->id,
                    'vendor_id' => $cart->options->vendor,
                    'color' => $cart->options->color,
                    'size' => $cart->options->size,
                    'qty' => (int) $cart->qty,
                    'price' => (float) $cart->price,
                ];
            }
        }

        if (empty($cartItems) || $orderUserId <= 0) {
            return [
                'status' => 'invalid',
                'order' => null,
                'user_id' => null,
                'message' => 'Your cart is empty or invalid.',
            ];
        }

        $orderUser = User::find($orderUserId);
        $deliveryInfo = Order::getDeliveryEstimation();

        $txResult = DB::transaction(function () use (
            $data,
            $metadata,
            $reference,
            $currency,
            $finalAmount,
            $deliveryInfo,
            $orderUserId,
            $orderUser,
            $cartItems,
            $pendingCheckout
        ) {
            $lockedExisting = Order::where('transaction_id', $reference)->lockForUpdate()->first();
            if ($lockedExisting) {
                if ($pendingCheckout && $pendingCheckout->status !== 'completed') {
                    $pendingCheckout->update([
                        'status' => 'completed',
                        'order_id' => $lockedExisting->id,
                        'completed_at' => Carbon::now(),
                    ]);
                }

                return ['order_id' => $lockedExisting->id, 'created' => false];
            }

            $orderId = Order::insertGetId([
                'user_id' => $orderUserId,
                'region_id' => $metadata['region_id'] ?? null,
                'district_id' => $metadata['district_id'] ?? null,
                'city_id' => $metadata['city_id'] ?? null,
                'name' => $metadata['name'] ?? ($orderUser?->name ?? 'Customer'),
                'email' => $metadata['email'] ?? ($orderUser?->email ?? ''),
                'phone' => $metadata['phone'] ?? '',
                'adress' => $metadata['address'] ?? '',
                'transaction_id' => $reference,
                'post_code' => 'null',
                'notes' => $metadata['notes'] ?? null,

                'payment_type' => 'Mobile money',
                'payment_method' => 'Mobile money',

                'currency' => $currency,
                'amount' => $finalAmount,
                'order_number' => $data['receipt_number'] ?? $reference,

                'invoice_no' => 'SMART' . random_int(10000000, 99999999),
                'order_date' => Carbon::now()->format('d F Y'),
                'order_month' => Carbon::now()->format('F'),
                'order_year' => Carbon::now()->format('Y'),
                'status' => $deliveryInfo['is_queued'] ? 'queued' : 'pending',
                'estimated_delivery_date' => $deliveryInfo['next_delivery_date'],
                'delivery_proximity' => $deliveryInfo['proximity_days'],
                'created_at' => Carbon::now(),
            ]);

            foreach ($cartItems as $item) {
                $order_item = new OrderItem;
                $order_item->order_id = $orderId;
                $order_item->product_id = $item['product_id'];
                $order_item->vendor_id = $item['vendor_id'] ?? null;
                $order_item->color = $item['color'] ?? null;
                $order_item->size = $item['size'] ?? null;
                $order_item->qty = (int) ($item['qty'] ?? 1);
                $order_item->price = (float) ($item['price'] ?? 0);
                $order_item->created_at = Carbon::now();
                $order_item->save();

                $get_product_stock = ProductAttribute::get_product_stock($item['product_id'], $item['size'] ?? '');
                $new_product_stock = max(0, $get_product_stock - (int) ($item['qty'] ?? 1));
                ProductAttribute::where(['product_id' => $item['product_id'], 'size' => $item['size'] ?? ''])
                    ->update(['stock' => $new_product_stock]);

                // Check if product stock is low and trigger alert
                $product = Product::find($item['product_id']);
                if ($product) {
                    $product->checkStockAndAlert();
                }
            }

            if ($pendingCheckout) {
                $pendingCheckout->update([
                    'status' => 'completed',
                    'order_id' => $orderId,
                    'completed_at' => Carbon::now(),
                ]);
            }

            return ['order_id' => $orderId, 'created' => true];
        });

        $invoice = Order::with(['orderItems.product', 'region', 'district', 'city', 'user'])->findOrFail($txResult['order_id']);

        if (!$txResult['created']) {
            return [
                'status' => 'already_processed',
                'order' => $invoice,
                'user_id' => $orderUserId,
                'message' => 'This payment has already been processed.',
            ];
        }

        // Notify all admins of the new order
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\AdminNewOrderNotification($invoice));
        }

        // Process affiliate / partner referral commission on purchase (First purchase ONLY)
        if ($orderUser) {
            \App\Models\SiteSetting::processReferralCommissionOnFirstPurchase($orderUser, $subtotal);
        }

        $customerEmail = $invoice->email ?: $invoice->user?->email;
        if (!empty($customerEmail)) {
            try {
                Mail::to($customerEmail)->send(new OrderMail([
                    'invoice_no' => $invoice->invoice_no,
                    'amount' => $finalAmount,
                    'name' => $invoice->name,
                    'email' => $customerEmail,
                ], $invoice, $subtotal, $deliveryFee));
            } catch (\Throwable $e) {
                Log::error('Failed to send customer order email: ' . $e->getMessage(), [
                    'order_id' => $invoice->id,
                ]);
            }
        }

        $alertAdmins = User::orderAlertAdmins();
        foreach ($alertAdmins as $alertAdmin) {
            try {
                Mail::to($alertAdmin->email)->send(
                    new AdminNewOrderMail($invoice, $subtotal, $deliveryFee)
                );
            } catch (\Throwable $e) {
                Log::error('Failed to send admin order alert email: ' . $e->getMessage(), [
                    'order_id' => $invoice->id,
                    'admin_email' => $alertAdmin->email,
                ]);
            }
        }

        Notification::send($admins, new OrderComplete($invoice->name));

        return [
            'status' => 'created',
            'order' => $invoice,
            'user_id' => $orderUserId,
            'message' => 'Your Order Placed Successfully',
        ];
    }

    public function handleGatewayCallback(Request $request)
    {
        try {
            $paymentDetails = $this->paystack->getPaymentData();
        } catch (\Throwable $e) {
            return redirect()->route('mycart')->with([
                'message' => 'Payment verification failed. Please try again.',
                'alert-type' => 'error',
            ]);
        }

        $data = $paymentDetails['data'] ?? [];
        if (($paymentDetails['status'] ?? false) !== true) {
            return redirect()->route('mycart')->with([
                'message' => 'Something went wrong. Please try again',
                'alert-type' => 'error',
            ]);
        }

        $result = $this->fulfillPaidOrder($data);

        if ($result['status'] === 'invalid') {
            return redirect()->route('mycart')->with([
                'message' => $result['message'] ?? 'Payment amount mismatch or invalid transaction.',
                'alert-type' => 'error',
            ]);
        }

        Session::forget(['coupon', 'pending_payment']);
        Cart::destroy();

        if ($result['status'] === 'already_processed') {
            if (!Auth::check()) {
                return redirect()->route('login')->with([
                    'message' => 'This payment has already been processed. Please sign in to view your order.',
                    'alert-type' => 'info',
                ]);
            }

            return redirect()->route('user.order.page')->with([
                'message' => 'This payment has already been processed.',
                'alert-type' => 'info',
            ]);
        }

        if (!Auth::check() && !empty($result['user_id'])) {
            $orderUser = User::find($result['user_id']);
            if ($orderUser && $orderUser->role === 'user' && $orderUser->status === 'active') {
                Auth::login($orderUser);
                $request->session()->regenerate();
            }
        }

        if (!Auth::check()) {
            return redirect()->route('login')->with([
                'message' => 'Your Order Placed Successfully. Please sign in to view your order.',
                'alert-type' => 'info',
            ]);
        }

        return redirect()->route('user.order.page')->with([
            'message' => 'Your Order Placed Successfully',
            'alert-type' => 'info',
        ]);
    }

    public function handlePaystackWebhook(Request $request)
    {
        $secret = (string) (config('paystack.secretKey') ?: env('PAYSTACK_SECRET_KEY', ''));
        $signature = (string) $request->header('x-paystack-signature', '');
        $payloadRaw = $request->getContent();

        if ($secret === '' || $signature === '' || !hash_equals(hash_hmac('sha512', $payloadRaw, $secret), $signature)) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $payload = json_decode($payloadRaw, true);
        if (is_array($payload) && ($payload['event'] ?? null) === 'charge.success' && is_array($payload['data'] ?? null)) {
            $this->fulfillPaidOrder($payload['data']);
        }

        return response()->json(['status' => 'ok'], 200);
    }

    public function store_order(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'region_id' => ['required', 'integer', 'exists:delivery_regions,id'],
            'district_id' => ['required', 'integer', 'exists:delivery_districts,id'],
            'city_id' => ['required', 'integer'],
            'institution_region' => ['nullable', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'hall' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // Never trust $request->amount from the client; compute total server-side.
        $totals = $this->calculateOrderTotals();
        $finalAmount = $totals['final_amount'];
        if (Cart::count() === 0 || $finalAmount <= 0) {
            return redirect()->route('mycart')->with([
                'message' => 'Your cart is empty or invalid.',
                'alert-type' => 'error',
            ]);
        }

        $amountInPesewas = (int) round($finalAmount * 100);
        $reference = $this->paystack->genTranxRef();

        $cartItems = [];
        foreach (Cart::content() as $cart) {
            $cartItems[] = [
                'product_id' => $cart->id,
                'vendor_id' => $cart->options->vendor,
                'color' => $cart->options->color,
                'size' => $cart->options->size,
                'qty' => (int) $cart->qty,
                'price' => (float) $cart->price,
            ];
        }

        $metadataArray = [
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'price' => $finalAmount,
            'institution_region' => $validated['institution_region'] ?? null,
            'institution' => $validated['institution'] ?? null,
            'hall' => $validated['hall'] ?? null,
            'address' => $validated['address'] ?? '',
            'region_id' => $validated['region_id'],
            'district_id' => $validated['district_id'],
            'city_id' => $validated['city_id'],
            'notes' => $validated['notes'] ?? null,
        ];

        PendingCheckout::create([
            'reference' => $reference,
            'user_id' => (int) Auth::id(),
            'email' => $validated['email'],
            'subtotal' => $totals['subtotal'],
            'delivery_fee' => $totals['delivery_fee'],
            'final_amount' => $finalAmount,
            'amount_pesewas' => $amountInPesewas,
            'currency' => 'GHS',
            'metadata' => $metadataArray,
            'cart_items' => $cartItems,
            'status' => 'pending',
        ]);

        Session::put('pending_payment', [
            'reference' => $reference,
            'amount_pesewas' => $amountInPesewas,
            'currency' => 'GHS',
        ]);

        $data = array(
            'metadata' => json_encode($metadataArray),
            'email' => $validated['email'],
            'amount' => $amountInPesewas,
            'reference' => $reference,
            'currency' => "GHS",
            'callback_url' => route('payment.callback'),
        );

        return $this->paystack->getAuthorizationUrl($data)->redirectNow();
    }
}
