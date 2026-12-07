<?php

namespace App\Http\Controllers\Front;

use Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Coupon;
use App\Models\Order;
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

    public function handleGatewayCallback()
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
        $reference = $data['reference'] ?? null;
        $paidAmountPesewas = (int) ($data['amount'] ?? 0);
        $currency = strtoupper((string) ($data['currency'] ?? ''));
        $gatewayStatus = $data['status'] ?? null;

        if (($paymentDetails['status'] ?? false) !== true || $gatewayStatus !== 'success' || !$reference) {
            return redirect()->route('mycart')->with([
                'message' => 'Something went wrong. Please try again',
                'alert-type' => 'error',
            ]);
        }

        // Prevent replay attacks using an already-processed Paystack reference.
        if (Order::where('transaction_id', $reference)->exists()) {
            return redirect()->route('user.order.page')->with([
                'message' => 'This payment has already been processed.',
                'alert-type' => 'info',
            ]);
        }

        $totals = $this->calculateOrderTotals();
        $total_amount = $totals['subtotal'];
        $final_amount = $totals['final_amount'];
        $expectedPesewas = (int) round($final_amount * 100);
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
            return redirect()->route('mycart')->with([
                'message' => 'Payment amount mismatch or invalid transaction.',
                'alert-type' => 'error',
            ]);
        }

        $metadata = $data['metadata'] ?? [];
        $deliveryInfo = \App\Models\Order::getDeliveryEstimation();

        $order_id = DB::transaction(function () use ($data, $metadata, $reference, $currency, $final_amount, $deliveryInfo) {
            $orderId = Order::insertGetId([
                'user_id' => Auth::id(),
                'region_id' => $metadata['region_id'] ?? null,
                'district_id' => $metadata['district_id'] ?? null,
                'city_id' => $metadata['city_id'] ?? null,
                'name' => $metadata['name'] ?? Auth::user()->name,
                'email' => $metadata['email'] ?? Auth::user()->email,
                'phone' => $metadata['phone'] ?? '',
                'adress' => $metadata['address'] ?? '',
                'transaction_id' => $reference,
                'post_code' => 'null',
                'notes' => $metadata['notes'] ?? null,

                'payment_type' => 'Mobile money',
                'payment_method' => 'Mobile money',

                'currency' => $currency,
                'amount' => $final_amount,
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

            foreach (Cart::content() as $cart) {
                $order_item = new OrderItem;
                $order_item->order_id = $orderId;
                $order_item->product_id = $cart->id;
                $order_item->vendor_id = $cart->options->vendor;
                $order_item->color = $cart->options->color;
                $order_item->size = $cart->options->size;
                $order_item->qty = $cart->qty;
                $order_item->price = $cart->price;
                $order_item->created_at = Carbon::now();
                $order_item->save();

                $get_product_stock = ProductAttribute::get_product_stock($cart->id, $cart->options->size);
                $new_product_stock = max(0, $get_product_stock - $cart->qty);
                ProductAttribute::where(['product_id' => $cart->id, 'size' => $cart->options->size])
                    ->update(['stock' => $new_product_stock]);

                // Check if product stock is low and trigger alert
                $product = Product::find($cart->id);
                if ($product) {
                    $product->checkStockAndAlert();
                }
            }

            return $orderId;
        });

        $invoice = Order::with(['orderItems.product', 'region', 'district', 'city', 'user'])->findOrFail($order_id);

        // Notify all admins of the new order
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\AdminNewOrderNotification($invoice));
        }

        // Process affiliate / partner referral commission on purchase (First purchase ONLY)
        $userId = Auth::id();
        if ($userId) {
            $orderUser = User::find($userId);
            \App\Models\SiteSetting::processReferralCommissionOnFirstPurchase($orderUser, $total_amount);
        }

        $customerEmail = $invoice->email ?: $invoice->user?->email;
        if (!empty($customerEmail)) {
            try {
                Mail::to($customerEmail)->send(new OrderMail([
                    'invoice_no' => $invoice->invoice_no,
                    'amount' => $final_amount,
                    'name' => $invoice->name,
                    'email' => $customerEmail,
                ], $invoice, $totals['subtotal'], $totals['delivery_fee']));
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
                    new AdminNewOrderMail($invoice, $totals['subtotal'], $totals['delivery_fee'])
                );
            } catch (\Throwable $e) {
                Log::error('Failed to send admin order alert email: ' . $e->getMessage(), [
                    'order_id' => $invoice->id,
                    'admin_email' => $alertAdmin->email,
                ]);
            }
        }

        Session::forget(['coupon', 'pending_payment']);
        Cart::destroy();

        Notification::send($admins, new OrderComplete($invoice->name));

        return redirect()->route('user.order.page')->with([
            'message' => 'Your Order Placed Successfully',
            'alert-type' => 'info',
        ]);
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

        Session::put('pending_payment', [
            'reference' => $reference,
            'amount_pesewas' => $amountInPesewas,
            'currency' => 'GHS',
        ]);

        $metadata = json_encode([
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
        ]);

        $data = array(
            'metadata' => $metadata,
            'email' => $validated['email'],
            'amount' => $amountInPesewas,
            'reference' => $reference,
            'currency' => "GHS",
            'callback_url' => url('/payment/callback'),
        );

        return $this->paystack->getAuthorizationUrl($data)->redirectNow();
    }
}
