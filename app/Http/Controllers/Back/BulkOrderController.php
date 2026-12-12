<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Mail\AdminBulkPaymentArrangedMail;
use App\Mail\BulkQuotationSentMail;
use App\Models\BulkQuoteOption;
use App\Models\BulkRequest;
use App\Models\BulkSentQuotation;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BulkOrderController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = trim((string) $request->query('status', ''));
        $modeFilter = trim((string) $request->query('mode', ''));
        $search = trim((string) $request->query('q', ''));

        $query = BulkRequest::withCount(['items', 'quoteOptions'])->latest();

        if ($statusFilter !== '' && array_key_exists($statusFilter, BulkRequest::STATUSES)) {
            $query->where('status', $statusFilter);
        }
        if (in_array($modeFilter, ['standard', 'event'], true)) {
            $query->where('request_mode', $modeFilter);
        }
        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('quote_no', 'like', $like)
                    ->orWhere('customer_name', 'like', $like)
                    ->orWhere('organisation_name', 'like', $like)
                    ->orWhere('customer_email', 'like', $like)
                    ->orWhere('customer_phone', 'like', $like);
            });
        }

        $requests = $query->paginate(20)->withQueryString();

        $counts = [
            'all' => BulkRequest::count(),
            'new' => BulkRequest::whereIn('status', ['request_submitted', 'under_review'])->count(),
            'quoted' => BulkRequest::whereIn('status', ['quotation_prepared', 'quotation_sent', 'awaiting_confirmation'])->count(),
            'active' => BulkRequest::whereIn('status', ['payment_confirmed', 'order_processing', 'ready_for_delivery'])->count(),
            'delivered' => BulkRequest::where('status', 'delivered')->count(),
        ];

        $statuses = BulkRequest::STATUSES;

        return view('back.admin.bulk.index', compact(
            'requests',
            'counts',
            'statuses',
            'statusFilter',
            'modeFilter',
            'search'
        ));
    }

    public function sentQuotations(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $emailFilter = trim((string) $request->query('email_status', ''));

        $query = BulkSentQuotation::with(['bulkRequest', 'customer', 'sentByAdmin'])
            ->orderByDesc('sent_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('quote_no', 'like', $like)
                    ->orWhere('customer_name', 'like', $like)
                    ->orWhere('organisation_name', 'like', $like)
                    ->orWhere('customer_email', 'like', $like)
                    ->orWhere('customer_phone', 'like', $like);
            });
        }

        if ($emailFilter === 'sent') {
            $query->where('email_sent', true);
        } elseif ($emailFilter === 'failed') {
            $query->where('email_sent', false);
        }

        $sentQuotations = $query->paginate(20)->withQueryString();

        $summary = [
            'total' => BulkSentQuotation::count(),
            'sent' => BulkSentQuotation::where('email_sent', true)->count(),
            'failed' => BulkSentQuotation::where('email_sent', false)->count(),
            'total_value' => (float) BulkSentQuotation::sum('quoted_total'),
        ];

        return view('back.admin.bulk.sent_quotations', compact(
            'sentQuotations',
            'summary',
            'search',
            'emailFilter'
        ));
    }

    public function show($id)
    {
        $bulkRequest = BulkRequest::with([
            'items.product',
            'quoteOptions',
            'user',
            'sentQuotations.sentByAdmin',
        ])->findOrFail($id);
        $statuses = BulkRequest::STATUSES;
        $optionLabels = BulkRequest::OPTION_LABELS;
        $adminOptionLabels = BulkRequest::ADMIN_OPTION_LABELS;
        $units = BulkRequest::UNITS;

        return view('back.admin.bulk.show', compact(
            'bulkRequest',
            'statuses',
            'optionLabels',
            'adminOptionLabels',
            'units'
        ));
    }

    public function saveQuote(Request $request, $id)
    {
        $bulkRequest = BulkRequest::with(['items', 'sentQuotations'])->findOrFail($id);

        if ($bulkRequest->isQuotationLocked()) {
            return back()->with([
                'message' => 'This quotation has already been sent to the customer and cannot be edited or re-sent unless the customer requests changes.',
                'alert-type' => 'warning',
            ]);
        }

        $validated = $request->validate([
            'delivery_fee' => 'required|numeric|min:0|max:999999',
            'quote_notes_customer' => 'nullable|string|max:2000',
            'admin_internal_notes' => 'nullable|string|max:2000',
            'quote_action' => 'required|in:draft,send',
            'options' => 'required|array|min:1',
            'options.*.bulk_request_item_id' => 'nullable|integer|exists:bulk_request_items,id',
            'options.*.item_label' => 'required|string|max:180',
            'options.*.option_code' => 'required|in:A,B,C,D',
            'options.*.option_title' => 'nullable|string|max:120',
            'options.*.quantity' => 'required|integer|min:1|max:100000',
            'options.*.unit' => 'required|string|max:40',
            'options.*.unit_price' => 'required|numeric|min:0|max:9999999',
            'options.*.internal_unit_cost' => 'nullable|numeric|min:0|max:9999999',
        ]);

        DB::transaction(function () use ($validated, $bulkRequest) {
            BulkQuoteOption::where('bulk_request_id', $bulkRequest->id)->delete();

            $createdByGroup = [];
            foreach ($validated['options'] as $optRow) {
                $qty = (int) $optRow['quantity'];
                $unitPrice = round((float) $optRow['unit_price'], 2);
                $lineTotal = round($qty * $unitPrice, 2);
                $internalCost = isset($optRow['internal_unit_cost']) && $optRow['internal_unit_cost'] !== '' && $optRow['internal_unit_cost'] !== null
                    ? round((float) $optRow['internal_unit_cost'], 2)
                    : null;

                $reqItemId = !empty($optRow['bulk_request_item_id']) ? (int) $optRow['bulk_request_item_id'] : null;
                $code = strtoupper(trim((string) $optRow['option_code']));
                $title = trim((string) ($optRow['option_title'] ?? '')) ?: (BulkRequest::OPTION_LABELS[$code] ?? ('Option ' . $code));

                $option = BulkQuoteOption::create([
                    'bulk_request_id' => $bulkRequest->id,
                    'bulk_request_item_id' => $reqItemId,
                    'item_label' => trim((string) $optRow['item_label']),
                    'option_code' => $code,
                    'option_title' => $title,
                    'quantity' => $qty,
                    'unit' => trim((string) ($optRow['unit'] ?? 'Pack')) ?: 'Pack',
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                    'internal_unit_cost' => $internalCost,
                    'is_selected' => false,
                ]);

                $groupKey = $reqItemId ? 'item_' . $reqItemId : 'label_' . mb_strtolower($option->item_label);
                $createdByGroup[$groupKey][] = $option;
            }

            foreach ($createdByGroup as $groupList) {
                $preferred = collect($groupList)->firstWhere('option_code', 'C') ?? $groupList[0];
                if ($preferred) {
                    $preferred->update(['is_selected' => true]);
                }
            }

            $updates = [
                'delivery_fee' => round((float) $validated['delivery_fee'], 2),
                'quote_notes_customer' => trim((string) ($validated['quote_notes_customer'] ?? '')) ?: null,
                'admin_internal_notes' => trim((string) ($validated['admin_internal_notes'] ?? '')) ?: null,
            ];

            if ($validated['quote_action'] === 'send') {
                $updates['status'] = 'quotation_sent';
                $updates['quoted_at'] = now();
                $updates['customer_change_request'] = null;
            } else {
                if (in_array($bulkRequest->status, ['request_submitted', 'under_review'], true)) {
                    $updates['status'] = 'quotation_prepared';
                }
            }

            $bulkRequest->update($updates);
            $bulkRequest->recalculateTotals();
        });

        $bulkRequest->refresh();
        $bulkRequest->loadMissing('quoteOptions');

        if ($validated['quote_action'] === 'send') {
            $customerUserId = $bulkRequest->user_id;
            if (!$customerUserId && !empty($bulkRequest->customer_email)) {
                $customerUserId = User::whereRaw('LOWER(email) = ?', [strtolower(trim((string) $bulkRequest->customer_email))])->value('id');
                if ($customerUserId) {
                    $bulkRequest->update(['user_id' => $customerUserId]);
                }
            }

            $nextVersion = ((int) $bulkRequest->sentQuotations()->max('version')) + 1;

            $optionsSnapshot = $bulkRequest->quoteOptions->map(function ($opt) {
                return [
                    'bulk_request_item_id' => $opt->bulk_request_item_id,
                    'item_label' => $opt->item_label,
                    'option_code' => $opt->option_code,
                    'option_title' => $opt->option_title,
                    'quantity' => (int) $opt->quantity,
                    'unit' => $opt->unit,
                    'unit_price' => (float) $opt->unit_price,
                    'line_total' => (float) $opt->line_total,
                    'internal_unit_cost' => $opt->internal_unit_cost !== null ? (float) $opt->internal_unit_cost : null,
                    'is_selected' => (bool) $opt->is_selected,
                ];
            })->values()->all();

            $sentRecord = BulkSentQuotation::create([
                'bulk_request_id' => $bulkRequest->id,
                'quote_no' => $bulkRequest->quote_no,
                'version' => $nextVersion,
                'user_id' => $customerUserId,
                'sent_by_admin_id' => Auth::id(),
                'customer_name' => $bulkRequest->customer_name,
                'organisation_name' => $bulkRequest->organisation_name,
                'customer_email' => $bulkRequest->customer_email,
                'customer_phone' => $bulkRequest->customer_phone,
                'quoted_subtotal' => (float) ($bulkRequest->quoted_subtotal ?? 0),
                'delivery_fee' => (float) ($bulkRequest->delivery_fee ?? 0),
                'quoted_total' => (float) ($bulkRequest->quoted_total ?? 0),
                'quote_notes_customer' => $bulkRequest->quote_notes_customer,
                'admin_internal_notes' => $bulkRequest->admin_internal_notes,
                'options_snapshot' => $optionsSnapshot,
                'email_sent' => false,
                'sent_at' => now(),
            ]);

            if (!empty($bulkRequest->customer_email)) {
                try {
                    Mail::to($bulkRequest->customer_email)->send(new BulkQuotationSentMail($bulkRequest, $sentRecord));
                    $sentRecord->update(['email_sent' => true, 'email_error' => null]);
                } catch (\Throwable $e) {
                    $sentRecord->update([
                        'email_sent' => false,
                        'email_error' => Str::limit($e->getMessage(), 240),
                    ]);
                    Log::error('Failed to send bulk quotation email to customer: ' . $e->getMessage(), [
                        'quote_no' => $bulkRequest->quote_no,
                        'customer_email' => $bulkRequest->customer_email,
                    ]);
                }
            }
        }

        $msg = $validated['quote_action'] === 'send'
            ? 'Quotation sent for ' . $bulkRequest->quote_no . '!'
            : 'Quotation draft saved for ' . $bulkRequest->quote_no . '.';

        return back()->with([
            'message' => $msg,
            'alert-type' => 'success',
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $bulkRequest = BulkRequest::findOrFail($id);
        if ($bulkRequest->status === 'delivered') {
            if ($bulkRequest->payment_status !== 'paid') {
                $bulkRequest->update([
                    'payment_status' => 'paid',
                    'paid_at' => $bulkRequest->paid_at ?: now(),
                ]);
            }

            return back()->with([
                'message' => 'This order is Delivered (Customer Confirmed). Order Stage and Payment Status (Paid) are locked.',
                'alert-type' => 'warning',
            ]);
        }

        $previousPaymentStatus = $bulkRequest->payment_status;
        $manualStatuses = array_values(array_diff(array_keys(BulkRequest::STATUSES), ['quotation_sent', 'delivered']));

        $validated = $request->validate([
            'status' => 'nullable|in:' . implode(',', $manualStatuses),
            'payment_status' => 'required|in:unpaid,arranged,paid',
            'admin_internal_notes' => 'nullable|string|max:2000',
        ]);

        $nextStatus = !empty($validated['status']) ? $validated['status'] : $bulkRequest->status;

        $updates = [
            'status' => $nextStatus,
            'payment_status' => $validated['payment_status'],
            'admin_internal_notes' => trim((string) ($validated['admin_internal_notes'] ?? '')) ?: null,
        ];

        if ($validated['payment_status'] === 'paid' && !$bulkRequest->paid_at) {
            $updates['paid_at'] = now();
        }
        if ($nextStatus === 'payment_confirmed' && !$bulkRequest->paid_at) {
            $updates['payment_status'] = 'paid';
            $updates['paid_at'] = now();
        }

        $bulkRequest->update($updates);

        if ($previousPaymentStatus !== 'arranged' && $validated['payment_status'] === 'arranged') {
            $bulkRequest->refresh();
            AdminBulkPaymentArrangedMail::dispatchToAdmins($bulkRequest);
        }

        return back()->with([
            'message' => 'Status updated to "' . $bulkRequest->statusLabel() . '".',
            'alert-type' => 'success',
        ]);
    }

    public function destroy($id)
    {
        $bulkRequest = BulkRequest::findOrFail($id);
        $quoteNo = $bulkRequest->quote_no;
        $bulkRequest->delete();

        return redirect()->route('admin.bulk.orders.index')->with([
            'message' => 'Bulk request ' . $quoteNo . ' deleted.',
            'alert-type' => 'success',
        ]);
    }

    public function eligibleProducts()
    {
        $products = Product::with('category:id,category_name')
            ->where('status', 1)
            ->orderByDesc('is_bulk_eligible')
            ->orderByDesc('featured')
            ->latest()
            ->get();

        $units = BulkRequest::UNITS;

        return view('back.admin.bulk.eligible_products', compact('products', 'units'));
    }

    public function toggleEligible(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $action = trim((string) $request->input('action', 'toggle'));

        if ($action === 'save_units') {
            $newState = (bool) $product->is_bulk_eligible;
        } elseif ($action === 'enable') {
            $newState = true;
        } elseif ($action === 'disable') {
            $newState = false;
        } else {
            $newState = $request->has('is_bulk_eligible')
                ? (bool) $request->boolean('is_bulk_eligible')
                : !$product->is_bulk_eligible;
        }

        $rawUnits = $request->input('bulk_units');
        if (!is_array($rawUnits)) {
            $singleFallback = trim((string) $request->input('bulk_default_unit', ''));
            $rawUnits = $singleFallback !== '' ? [$singleFallback] : $product->bulkUnitsList();
        }

        $allowedUnits = BulkRequest::UNITS;
        $selectedUnits = [];
        foreach ($allowedUnits as $allowed) {
            if (in_array($allowed, $rawUnits, true)) {
                $selectedUnits[] = $allowed;
            }
        }
        foreach ($rawUnits as $u) {
            $trimmed = trim((string) $u);
            if ($trimmed !== '' && in_array($trimmed, $allowedUnits, true) && !in_array($trimmed, $selectedUnits, true)) {
                $selectedUnits[] = $trimmed;
            }
        }

        if (empty($selectedUnits)) {
            $fallback = trim((string) ($product->bulk_default_unit ?: 'Carton'));
            $selectedUnits = [$fallback !== '' ? $fallback : 'Carton'];
        }

        $primaryUnit = $selectedUnits[0];

        $product->update([
            'is_bulk_eligible' => $newState,
            'bulk_units' => $selectedUnits,
            'bulk_default_unit' => $primaryUnit,
        ]);

        Product::bumpSearchCache();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'is_bulk_eligible' => $newState,
                'bulk_default_unit' => $primaryUnit,
                'bulk_units' => $selectedUnits,
            ]);
        }

        $message = $action === 'save_units'
            ? $product->product_name . ' bulk units updated (' . implode(', ', $selectedUnits) . ').'
            : $product->product_name . ($newState
                ? ' marked as Bulk Eligible (' . implode(', ', $selectedUnits) . ').'
                : ' removed from Bulk Eligible list.');

        return back()->with([
            'message' => $message,
            'alert-type' => 'success',
        ]);
    }
}
