<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\AdminBulkDeliveryConfirmedMail;
use App\Mail\AdminBulkPaymentArrangedMail;
use App\Mail\AdminNewBulkQuoteMail;
use App\Mail\BulkQuoteSubmittedUserMail;
use App\Models\BulkQuoteOption;
use App\Models\BulkRequest;
use App\Models\BulkRequestItem;
use App\Models\BulkSentQuotation;
use App\Models\DeliveryDistrict;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Unicodeveloper\Paystack\Paystack;

class BulkOrderController extends Controller
{
    public function index()
    {
        $bulkProducts = Product::bulkEligibleProducts(40);
        $campuses = DeliveryDistrict::where('district_name', '!=', '.select institution')
            ->orderBy('district_name', 'ASC')
            ->pluck('district_name')
            ->filter()
            ->values();
        $setting = SiteSetting::find(1);

        $orderTypes = BulkRequest::ORDER_TYPES;
        $valueTiers = BulkRequest::VALUE_TIERS;
        $units = BulkRequest::UNITS;
        $quantityRanges = BulkRequest::QUANTITY_RANGES;
        $deliveryMethods = BulkRequest::DELIVERY_METHODS;
        $turnarounds = BulkRequest::TURNAROUNDS;

        return view('front.bulk.index', compact(
            'bulkProducts',
            'campuses',
            'setting',
            'orderTypes',
            'valueTiers',
            'units',
            'quantityRanges',
            'deliveryMethods',
            'turnarounds'
        ));
    }

    public function store(Request $request)
    {
        $mode = $request->input('request_mode', 'standard');
        $rules = [
            'request_mode' => 'required|in:standard,event',
            'customer_name' => 'required|string|max:120',
            'organisation_name' => 'nullable|string|max:160',
            'customer_email' => 'required|email|max:160',
            'customer_phone' => 'required|string|max:40',
            'bulk_order_type' => 'required|string|max:80',
            'preferred_delivery_date' => 'required|date|after_or_equal:today',
            'delivery_location' => 'required|string|max:180',
            'delivery_method' => 'required|string|max:60',
            'delivery_instructions' => 'nullable|string|max:1000',
            'quote_turnaround' => 'required|string|max:40',
            'acknowledged' => 'accepted',
        ];

        if ($mode === 'event') {
            $rules['estimated_value_tier'] = 'nullable|string|max:60';
            $rules['expected_attendance'] = 'required|integer|min:5|max:50000';
            $rules['event_budget'] = 'required|string|max:80';
            $rules['event_food_required'] = 'nullable|string|max:1000';
            $rules['event_drinks_required'] = 'nullable|string|max:1000';
            $rules['event_snacks_required'] = 'nullable|string|max:1000';
            $rules['event_other_requirements'] = 'nullable|string|max:1000';
        } else {
            $rules['estimated_value_tier'] = 'required|string|max:60';
            $rules['items'] = 'required|array|min:1|max:25';
            $rules['items.*.product_id'] = 'nullable|integer|exists:products,id';
            $rules['items.*.product_name'] = 'nullable|string|max:160';
            $rules['items.*.brand_preference'] = 'nullable|string|max:120';
            $rules['items.*.quantity_needed'] = 'required|integer|min:1|max:100000';
            $rules['items.*.unit'] = 'required|string|max:40';
            $rules['items.*.quantity_range_pref'] = 'required|string|max:80';
            $rules['items.*.allow_alternative'] = 'nullable|in:0,1';
            $rules['items.*.special_instruction'] = 'nullable|string|max:500';
        }

        $validated = $request->validate($rules);

        if ($mode === 'standard') {
            $hasValidItem = false;
            foreach ($request->input('items', []) as $itemRow) {
                if (!empty($itemRow['product_id']) || trim((string) ($itemRow['product_name'] ?? '')) !== '') {
                    $hasValidItem = true;
                    break;
                }
            }
            if (!$hasValidItem) {
                return back()
                    ->withInput()
                    ->withErrors(['items' => 'Please select or enter at least one product for your bulk request.']);
            }
        }

        $bulkRequest = DB::transaction(function () use ($request, $validated, $mode) {
            $quoteNo = BulkRequest::generateQuoteNo();

            $bulk = BulkRequest::create([
                'quote_no' => $quoteNo,
                'user_id' => Auth::id(),
                'request_mode' => $mode,
                'customer_name' => trim($validated['customer_name']),
                'organisation_name' => trim((string) ($validated['organisation_name'] ?? '')) ?: null,
                'customer_email' => trim($validated['customer_email']),
                'customer_phone' => trim($validated['customer_phone']),
                'bulk_order_type' => $validated['bulk_order_type'],
                'estimated_value_tier' => $validated['estimated_value_tier'] ?? ($mode === 'event' ? ($validated['event_budget'] ?? null) : null),
                'preferred_delivery_date' => $validated['preferred_delivery_date'],
                'delivery_location' => trim($validated['delivery_location']),
                'delivery_method' => $validated['delivery_method'],
                'delivery_instructions' => trim((string) ($validated['delivery_instructions'] ?? '')) ?: null,
                'quote_turnaround' => $validated['quote_turnaround'],
                'expected_attendance' => $mode === 'event' ? (int) $validated['expected_attendance'] : null,
                'event_budget' => $mode === 'event' ? trim((string) ($validated['event_budget'] ?? '')) : null,
                'event_food_required' => $mode === 'event' ? trim((string) ($validated['event_food_required'] ?? '')) ?: null : null,
                'event_drinks_required' => $mode === 'event' ? trim((string) ($validated['event_drinks_required'] ?? '')) ?: null : null,
                'event_snacks_required' => $mode === 'event' ? trim((string) ($validated['event_snacks_required'] ?? '')) ?: null : null,
                'event_other_requirements' => $mode === 'event' ? trim((string) ($validated['event_other_requirements'] ?? '')) ?: null : null,
                'status' => 'request_submitted',
                'payment_status' => 'unpaid',
            ]);

            if ($mode === 'standard') {
                $productIds = collect($request->input('items', []))
                    ->pluck('product_id')
                    ->filter()
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->all();
                $productsById = !empty($productIds)
                    ? Product::whereIn('id', $productIds)->pluck('product_name', 'id')
                    : collect();

                foreach ($request->input('items', []) as $row) {
                    $pid = !empty($row['product_id']) ? (int) $row['product_id'] : null;
                    $pname = trim((string) ($row['product_name'] ?? ''));
                    if ($pid && isset($productsById[$pid])) {
                        $pname = $productsById[$pid];
                    }
                    if ($pname === '') {
                        continue;
                    }

                    BulkRequestItem::create([
                        'bulk_request_id' => $bulk->id,
                        'product_id' => $pid,
                        'product_name' => $pname,
                        'brand_preference' => trim((string) ($row['brand_preference'] ?? '')) ?: null,
                        'quantity_needed' => max(1, (int) ($row['quantity_needed'] ?? 1)),
                        'unit' => trim((string) ($row['unit'] ?? 'Pack')) ?: 'Pack',
                        'quantity_range_pref' => trim((string) ($row['quantity_range_pref'] ?? 'My requested quantity')),
                        'allow_alternative' => ($row['allow_alternative'] ?? '1') !== '0',
                        'special_instruction' => trim((string) ($row['special_instruction'] ?? '')) ?: null,
                    ]);
                }
            }

            return $bulk;
        });

        $bulkRequest->loadMissing('items');

        if (!empty($bulkRequest->customer_email)) {
            try {
                Mail::to($bulkRequest->customer_email)->send(new BulkQuoteSubmittedUserMail($bulkRequest));
            } catch (\Throwable $e) {
                Log::error('Failed to send bulk quote confirmation email to customer: ' . $e->getMessage(), [
                    'quote_no' => $bulkRequest->quote_no,
                    'customer_email' => $bulkRequest->customer_email,
                ]);
            }
        }

        $alertAdmins = User::orderAlertAdmins();
        if ($alertAdmins->isEmpty()) {
            $alertAdmins = User::where('role', 'admin')
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->get()
                ->unique(fn (User $u) => strtolower(trim((string) $u->email)))
                ->values();
        }

        foreach ($alertAdmins as $alertAdmin) {
            try {
                Mail::to($alertAdmin->email)->send(new AdminNewBulkQuoteMail($bulkRequest));
            } catch (\Throwable $e) {
                Log::error('Failed to send admin bulk quote alert email: ' . $e->getMessage(), [
                    'quote_no' => $bulkRequest->quote_no,
                    'admin_email' => $alertAdmin->email,
                ]);
            }
        }

        $verified = session('bulk_verified_quotes', []);
        if (!in_array($bulkRequest->quote_no, $verified, true)) {
            $verified[] = $bulkRequest->quote_no;
            session(['bulk_verified_quotes' => $verified]);
        }

        if (!Auth::check()) {
            session(['bulk_claim_quote' => $bulkRequest->quote_no]);
        }

        return redirect()->route('bulk.order.quote.show', $bulkRequest->quote_no)->with([
            'message' => 'Bulk quote request ' . $bulkRequest->quote_no . ' submitted! Save this reference number to track your quotation.',
            'alert-type' => 'success',
        ]);
    }

    public function trackForm(Request $request)
    {
        $prefillQuoteNo = strtoupper(trim((string) $request->query('quote_no', '')));
        return view('front.bulk.track', compact('prefillQuoteNo'));
    }

    public function trackLookup(Request $request)
    {
        $request->validate([
            'quote_no' => 'required|string|max:32',
            'contact' => 'required|string|max:160',
        ]);

        $quoteNo = strtoupper(trim((string) $request->input('quote_no')));
        $contact = trim((string) $request->input('contact'));

        $bulkRequest = BulkRequest::whereRaw('UPPER(quote_no) = ?', [$quoteNo])->first();

        if (!$bulkRequest || !$bulkRequest->matchesContact($contact)) {
            return back()
                ->withInput()
                ->withErrors(['contact' => 'We could not match that Quote No. with the phone number or email provided.']);
        }

        $verified = session('bulk_verified_quotes', []);
        if (!in_array($bulkRequest->quote_no, $verified, true)) {
            $verified[] = $bulkRequest->quote_no;
            session(['bulk_verified_quotes' => $verified]);
        }

        if (!Auth::check()) {
            session(['bulk_claim_quote' => $bulkRequest->quote_no]);
        }

        return redirect()->route('bulk.order.quote.show', $bulkRequest->quote_no);
    }

    private function authorizeQuoteAccess(BulkRequest $bulkRequest): bool
    {
        $verified = session('bulk_verified_quotes', []);
        $inSession = in_array($bulkRequest->quote_no, is_array($verified) ? $verified : [], true);

        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                return true;
            }
            if ((int) $bulkRequest->user_id === (int) $user->id) {
                return true;
            }
            $emailMatches = strcasecmp(trim((string) $bulkRequest->customer_email), trim((string) $user->email)) === 0;
            $claimedSession = session('bulk_claim_quote') === $bulkRequest->quote_no;

            if ($emailMatches || $inSession || $claimedSession) {
                if (!$bulkRequest->user_id) {
                    $bulkRequest->update(['user_id' => $user->id]);
                }
                BulkSentQuotation::where('bulk_request_id', $bulkRequest->id)
                    ->whereNull('user_id')
                    ->update(['user_id' => $user->id]);
                if (!$inSession) {
                    $verified[] = $bulkRequest->quote_no;
                    session(['bulk_verified_quotes' => $verified]);
                }
                if ($claimedSession) {
                    session()->forget('bulk_claim_quote');
                }
                return true;
            }
        }

        return $inSession;
    }

    public function showQuote(string $quote_no)
    {
        $normalized = strtoupper(trim($quote_no));
        $bulkRequest = BulkRequest::with(['items.product', 'quoteOptions'])
            ->whereRaw('UPPER(quote_no) = ?', [$normalized])
            ->firstOrFail();

        if (!$this->authorizeQuoteAccess($bulkRequest)) {
            return redirect()
                ->route('bulk.order.track', ['quote_no' => $bulkRequest->quote_no])
                ->with([
                    'message' => 'Enter the phone number or email used for ' . $bulkRequest->quote_no . ' to view your quotation.',
                    'alert-type' => 'info',
                ]);
        }

        if (!Auth::check()) {
            session([
                'bulk_claim_quote' => $bulkRequest->quote_no,
                'url.intended' => route('bulk.order.quote.show', $bulkRequest->quote_no),
            ]);
        }

        $optionGroups = $bulkRequest->quoteOptions->groupBy(function ($opt) {
            return $opt->bulk_request_item_id
                ? 'item_' . $opt->bulk_request_item_id
                : 'label_' . md5(mb_strtolower(trim((string) $opt->item_label)));
        });

        $setting = SiteSetting::find(1);
        $statuses = BulkRequest::STATUSES;
        $currentStepIndex = $bulkRequest->statusStepIndex();

        return view('front.bulk.quote', compact(
            'bulkRequest',
            'optionGroups',
            'setting',
            'statuses',
            'currentStepIndex'
        ));
    }

    public function requestChanges(Request $request, string $quote_no)
    {
        $normalized = strtoupper(trim($quote_no));
        $bulkRequest = BulkRequest::whereRaw('UPPER(quote_no) = ?', [$normalized])->firstOrFail();

        if (!$this->authorizeQuoteAccess($bulkRequest)) {
            return redirect()->route('bulk.order.track', ['quote_no' => $bulkRequest->quote_no]);
        }

        $request->validate([
            'customer_change_request' => 'required|string|max:1500',
        ]);

        $bulkRequest->update([
            'customer_change_request' => trim((string) $request->input('customer_change_request')),
            'status' => 'under_review',
        ]);

        return back()->with([
            'message' => 'Your requested adjustments were sent to Smart Groceries. We will update your quote shortly.',
            'alert-type' => 'success',
        ]);
    }

    public function acceptQuote(Request $request, string $quote_no)
    {
        $normalized = strtoupper(trim($quote_no));
        $bulkRequest = BulkRequest::with('quoteOptions')->whereRaw('UPPER(quote_no) = ?', [$normalized])->firstOrFail();

        if (!$this->authorizeQuoteAccess($bulkRequest)) {
            return redirect()->route('bulk.order.track', ['quote_no' => $bulkRequest->quote_no]);
        }

        if ($bulkRequest->payment_status === 'paid') {
            return back()->with([
                'message' => 'This bulk order has already been paid and confirmed.',
                'alert-type' => 'info',
            ]);
        }

        $request->validate([
            'payment_action' => 'required|in:paystack,arrangement',
            'selected_options' => 'nullable|array',
            'selected_options.*' => 'integer',
        ]);

        if ($bulkRequest->quoteOptions->isEmpty() && (float) ($bulkRequest->quoted_total ?? 0) <= 0) {
            return back()->with([
                'message' => 'Your quotation is still being prepared. Please check back once pricing options are available.',
                'alert-type' => 'warning',
            ]);
        }

        DB::transaction(function () use ($request, $bulkRequest) {
            if ($bulkRequest->quoteOptions->isNotEmpty()) {
                $submitted = $request->input('selected_options', []);
                $groups = $bulkRequest->quoteOptions->groupBy(function ($opt) {
                    return $opt->bulk_request_item_id
                        ? 'item_' . $opt->bulk_request_item_id
                        : 'label_' . md5(mb_strtolower(trim((string) $opt->item_label)));
                });

                BulkQuoteOption::where('bulk_request_id', $bulkRequest->id)->update(['is_selected' => false]);

                foreach ($groups as $groupKey => $groupOptions) {
                    $chosenId = isset($submitted[$groupKey]) ? (int) $submitted[$groupKey] : null;
                    $target = $chosenId ? $groupOptions->firstWhere('id', $chosenId) : null;
                    if (!$target) {
                        $target = $groupOptions->first();
                    }
                    if ($target) {
                        $target->update(['is_selected' => true]);
                    }
                }
            }

            $bulkRequest->update([
                'user_id' => $bulkRequest->user_id ?: Auth::id(),
                'accepted_at' => $bulkRequest->accepted_at ?: now(),
            ]);

            $bulkRequest->recalculateTotals();
        });

        $bulkRequest->refresh();

        if ($request->input('payment_action') === 'paystack') {
            $totalAmount = (float) ($bulkRequest->quoted_total ?? 0);
            if ($totalAmount <= 0) {
                return back()->with([
                    'message' => 'Unable to initialize online payment for zero total.',
                    'alert-type' => 'error',
                ]);
            }

            try {
                $paystack = new Paystack();
                $reference = 'SG-BULK-' . $bulkRequest->id . '-' . time();
                $bulkRequest->update([
                    'payment_method' => 'paystack',
                    'payment_reference' => $reference,
                    'status' => 'awaiting_confirmation',
                ]);

                $data = [
                    'amount' => (int) round($totalAmount * 100),
                    'email' => Auth::user()->email ?: $bulkRequest->customer_email,
                    'reference' => $reference,
                    'currency' => 'GHS',
                    'callback_url' => route('bulk.order.payment.callback'),
                    'metadata' => json_encode([
                        'bulk_request_id' => $bulkRequest->id,
                        'quote_no' => $bulkRequest->quote_no,
                        'user_id' => Auth::id(),
                    ]),
                ];

                return $paystack->getAuthorizationUrl($data)->redirectNow();
            } catch (\Throwable $e) {
                Log::error('Bulk order Paystack init failed', [
                    'quote_no' => $bulkRequest->quote_no,
                    'error' => $e->getMessage(),
                ]);

                return back()->with([
                    'message' => 'Could not connect to Paystack right now. You can select "Confirm with Payment Arrangement" or try again.',
                    'alert-type' => 'error',
                ]);
            }
        }

        $bulkRequest->update([
            'payment_method' => 'arrangement',
            'payment_status' => 'arranged',
            'status' => 'awaiting_confirmation',
        ]);

        if (Auth::check()) {
            BulkSentQuotation::where('bulk_request_id', $bulkRequest->id)
                ->whereNull('user_id')
                ->update(['user_id' => Auth::id()]);
        }

        $bulkRequest->refresh();
        AdminBulkPaymentArrangedMail::dispatchToAdmins($bulkRequest);

        return back()->with([
            'message' => 'Quotation accepted! Our team has received your confirmation and will finalize payment arrangement shortly.',
            'alert-type' => 'success',
        ]);
    }

    public function handlePaymentCallback(Request $request)
    {
        try {
            $paystack = new Paystack();
            $paymentDetails = $paystack->getPaymentData();
        } catch (\Throwable $e) {
            return redirect()->route('bulk.order.track')->with([
                'message' => 'Payment verification failed. Please check your quote using your Quote No.',
                'alert-type' => 'error',
            ]);
        }

        $data = $paymentDetails['data'] ?? [];
        $reference = (string) ($data['reference'] ?? '');
        $status = strtolower((string) ($data['status'] ?? ''));

        if ($reference === '' || $status !== 'success') {
            return redirect()->route('bulk.order.track')->with([
                'message' => 'Payment was not completed. Your quotation remains saved for retry.',
                'alert-type' => 'warning',
            ]);
        }

        $bulkRequest = BulkRequest::where('payment_reference', $reference)->first();
        if (!$bulkRequest) {
            return redirect()->route('bulk.order.track')->with([
                'message' => 'Matching bulk quotation record not found for this payment reference.',
                'alert-type' => 'error',
            ]);
        }

        if ($bulkRequest->payment_status !== 'paid') {
            $bulkRequest->update([
                'payment_status' => 'paid',
                'payment_method' => 'paystack',
                'status' => 'payment_confirmed',
                'paid_at' => now(),
                'accepted_at' => $bulkRequest->accepted_at ?: now(),
            ]);
        }

        $verified = session('bulk_verified_quotes', []);
        if (!in_array($bulkRequest->quote_no, $verified, true)) {
            $verified[] = $bulkRequest->quote_no;
            session(['bulk_verified_quotes' => $verified]);
        }

        return redirect()->route('bulk.order.quote.show', $bulkRequest->quote_no)->with([
            'message' => 'Payment confirmed for ' . $bulkRequest->quote_no . '! Smart Groceries is now preparing your bulk order.',
            'alert-type' => 'success',
        ]);
    }

    public function confirmDelivery(Request $request, string $quote_no)
    {
        $normalized = strtoupper(trim($quote_no));
        $bulkRequest = BulkRequest::whereRaw('UPPER(quote_no) = ?', [$normalized])->firstOrFail();

        if (!$this->authorizeQuoteAccess($bulkRequest)) {
            return redirect()->route('bulk.order.track', ['quote_no' => $bulkRequest->quote_no]);
        }

        if ($bulkRequest->status === 'delivered') {
            return back()->with([
                'message' => 'Delivery for ' . $bulkRequest->quote_no . ' has already been confirmed.',
                'alert-type' => 'info',
            ]);
        }

        if ($bulkRequest->status !== 'ready_for_delivery') {
            return back()->with([
                'message' => 'Delivery can only be confirmed once your order reaches Ready for Delivery.',
                'alert-type' => 'warning',
            ]);
        }

        $validated = $request->validate([
            'delivery_rating' => 'required|integer|min:1|max:5',
            'delivery_feedback' => 'required|string|min:3|max:1500',
        ]);

        $bulkRequest->update([
            'status' => 'delivered',
            'payment_status' => 'paid',
            'paid_at' => $bulkRequest->paid_at ?: now(),
            'delivered_at' => now(),
            'delivery_rating' => (int) $validated['delivery_rating'],
            'delivery_feedback' => trim((string) $validated['delivery_feedback']),
            'user_id' => $bulkRequest->user_id ?: Auth::id(),
        ]);

        AdminBulkDeliveryConfirmedMail::dispatchToAdmins($bulkRequest->fresh());

        return back()->with([
            'message' => 'Thank you! Delivery confirmed for ' . $bulkRequest->quote_no . ' and your review has been sent to Smart Groceries.',
            'alert-type' => 'success',
        ]);
    }

    public function userBulkOrders()
    {
        $user = Auth::user();
        $requests = BulkRequest::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->orWhere('customer_email', $user->email);
        })
            ->withCount('items')
            ->latest()
            ->paginate(12);

        return view('front.user.bulk_orders', compact('requests'));
    }
}
