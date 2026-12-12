@extends('back.admin.master')
@section('content')
@php
    $waPhone = preg_replace('/\D+/', '', (string) $bulkRequest->customer_phone);
    if ($waPhone !== '' && str_starts_with($waPhone, '0')) {
        $waPhone = '233' . substr($waPhone, 1);
    }
    $publicQuoteUrl = route('bulk.order.quote.show', $bulkRequest->quote_no);
    $waMsg = rawurlencode(
        "Hello {$bulkRequest->customer_name},\n"
        . "Your Smart Groceries Bulk Quotation ({$bulkRequest->quote_no}) is ready.\n"
        . ($bulkRequest->quoted_total !== null ? "Quoted Total: GHS " . number_format((float)$bulkRequest->quoted_total, 2) . "\n" : '')
        . "Compare your options & accept or request changes here: {$publicQuoteUrl}"
    );
    $waSendUrl = $waPhone !== '' ? "https://wa.me/{$waPhone}?text={$waMsg}" : 'javascript:;';

    $existingOptions = $bulkRequest->quoteOptions;
    if ($existingOptions->isEmpty()) {
        $seedRows = [];
        if ($bulkRequest->request_mode === 'event') {
            $seedRows[] = [
                'bulk_request_item_id' => '',
                'item_label' => 'Event Package (' . ($bulkRequest->expected_attendance ?? 'Group') . ' Guests)',
                'option_code' => 'C',
                'option_title' => 'Recommended Event Package',
                'quantity' => 1,
                'unit' => 'Package',
                'unit_price' => 0,
                'internal_unit_cost' => '',
            ];
        } else {
            foreach ($bulkRequest->items as $it) {
                $seedRows[] = [
                    'bulk_request_item_id' => $it->id,
                    'item_label' => $it->product_name . ($it->brand_preference ? ' (' . $it->brand_preference . ')' : ''),
                    'option_code' => 'C',
                    'option_title' => $optionLabels['C'] ?? "Customer's requested quantity",
                    'quantity' => $it->quantity_needed,
                    'unit' => $it->unit,
                    'unit_price' => 0,
                    'internal_unit_cost' => '',
                ];
            }
        }
    }
@endphp

<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Bulk Quote {{ $bulkRequest->quote_no }}</div>
        <div class="ps-3">
            <span class="badge bg-success">{{ $bulkRequest->statusLabel() }}</span>
            <span class="badge bg-dark ms-1">Payment: {{ ucfirst($bulkRequest->payment_status) }}</span>
        </div>
        <div class="ms-auto d-flex gap-2">
            @if($waPhone !== '')
                <a href="{{ $waSendUrl }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">
                    <i class="bx bxl-whatsapp me-1"></i> Send Link on WhatsApp
                </a>
            @endif
            <a href="{{ $publicQuoteUrl }}" target="_blank" class="btn btn-outline-primary btn-sm">
                Preview Customer View
            </a>
            <a href="{{ route('admin.bulk.orders.index') }}" class="btn btn-light btn-sm">Back to Queue</a>
        </div>
    </div>

    @if($bulkRequest->customer_change_request)
        <div class="alert alert-warning border-warning mb-3">
            <strong>Customer Requested Changes:</strong><br>
            {{ $bulkRequest->customer_change_request }}
        </div>
    @endif

    {{-- Clean 3-Column Summary (Customer / Order / Delivery) --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-4">
            <div class="card h-100 mb-0">
                <div class="card-header fw-bold">Customer</div>
                <div class="card-body small">
                    <div><strong>Name:</strong> {{ $bulkRequest->customer_name }}</div>
                    <div><strong>Organisation:</strong> {{ $bulkRequest->organisation_name ?: 'N/A' }}</div>
                    <div><strong>Category:</strong> {{ $bulkRequest->bulk_order_type }}</div>
                    <div><strong>Phone:</strong> {{ $bulkRequest->customer_phone }}</div>
                    <div><strong>Email:</strong> {{ $bulkRequest->customer_email }}</div>
                    <div><strong>Turnaround:</strong> {{ $bulkRequest->quote_turnaround }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100 mb-0">
                <div class="card-header fw-bold">Order Summary ({{ ucfirst($bulkRequest->request_mode) }})</div>
                <div class="card-body small">
                    @if($bulkRequest->request_mode === 'event')
                        <div><strong>Attendance:</strong> {{ $bulkRequest->expected_attendance ?? 'N/A' }}</div>
                        <div><strong>Budget:</strong> {{ $bulkRequest->event_budget ?? 'N/A' }}</div>
                        <div><strong>Food:</strong> {{ $bulkRequest->event_food_required ?: '-' }}</div>
                        <div><strong>Drinks:</strong> {{ $bulkRequest->event_drinks_required ?: '-' }}</div>
                        <div><strong>Snacks:</strong> {{ $bulkRequest->event_snacks_required ?: '-' }}</div>
                        <div><strong>Other:</strong> {{ $bulkRequest->event_other_requirements ?: '-' }}</div>
                    @else
                        <div><strong>Value Tier:</strong> {{ $bulkRequest->estimated_value_tier }}</div>
                        <ul class="ps-3 mt-2 mb-0">
                            @foreach($bulkRequest->items as $it)
                                <li class="mb-1">
                                    <strong>{{ $it->product_name }}</strong>
                                    @if($it->brand_preference) ({{ $it->brand_preference }}) @endif
                                    &mdash; {{ $it->quantity_needed }} {{ $it->unit }}
                                    <div class="text-muted">
                                        Range: {{ $it->quantity_range_pref }} | Alt: {{ $it->allow_alternative ? 'Yes' : 'No' }}
                                        @if($it->special_instruction) | Note: {{ $it->special_instruction }} @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100 mb-0">
                <div class="card-header fw-bold">Delivery &amp; Status Control</div>
                <div class="card-body small">
                    <div class="mb-2">
                        <div><strong>Date:</strong> {{ $bulkRequest->preferred_delivery_date?->format('d M Y') }}</div>
                        <div><strong>Location:</strong> {{ $bulkRequest->delivery_location }}</div>
                        <div><strong>Method:</strong> {{ $bulkRequest->delivery_method }}</div>
                        @if($bulkRequest->delivery_instructions)
                            <div><strong>Notes:</strong> {{ $bulkRequest->delivery_instructions }}</div>
                        @endif
                    </div>
                    <hr class="my-2">
                    <form action="{{ route('admin.bulk.orders.status', $bulkRequest->id) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0 fw-bold">Order Stage</label>
                                @if($bulkRequest->status === 'delivered')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">
                                        &#10004; Delivered (Customer Confirmed)
                                    </span>
                                @elseif($bulkRequest->quoted_at || $bulkRequest->sentQuotations->isNotEmpty() || $bulkRequest->status === 'quotation_sent')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">
                                        &#10004; Quotation Sent
                                    </span>
                                @endif
                            </div>
                            <select name="status" class="form-select form-select-sm">
                                @if($bulkRequest->status === 'quotation_sent')
                                    <option value="" selected disabled>Quotation Sent (Auto-marked on Send)</option>
                                @elseif($bulkRequest->status === 'delivered')
                                    <option value="" selected disabled>Delivered (Confirmed by Customer)</option>
                                @endif
                                @foreach($statuses as $sKey => $sLabel)
                                    @continue(in_array($sKey, ['quotation_sent', 'delivered'], true))
                                    <option value="{{ $sKey }}" {{ $bulkRequest->status === $sKey ? 'selected' : '' }}>{{ $sLabel }}</option>
                                @endforeach
                            </select>
                            @if($bulkRequest->status === 'ready_for_delivery')
                                <div class="form-text text-success" style="font-size: 11px;">
                                    "Delivered" is confirmed by the customer on their quote page alongside their delivery review.
                                </div>
                            @elseif(!($bulkRequest->quoted_at || $bulkRequest->sentQuotations->isNotEmpty() || $bulkRequest->status === 'quotation_sent'))
                                <div class="form-text" style="font-size: 11px;">
                                    "Quotation Sent" is automatically checked when you click <strong>Save &amp; Send Quotation to Customer</strong>.
                                </div>
                            @endif
                        </div>
                        <div class="mb-2">
                            <label class="form-label mb-1 fw-bold">Payment Status</label>
                            <select name="payment_status" class="form-select form-select-sm">
                                <option value="unpaid" {{ $bulkRequest->payment_status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="arranged" {{ $bulkRequest->payment_status === 'arranged' ? 'selected' : '' }}>Arranged</option>
                                <option value="paid" {{ $bulkRequest->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                        <input type="hidden" name="admin_internal_notes" value="{{ $bulkRequest->admin_internal_notes }}">
                        <button type="submit" class="btn btn-primary btn-sm w-100">Update Stage</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Customer Delivery Confirmation & Review --}}
    @if($bulkRequest->status === 'delivered' || !empty($bulkRequest->delivery_feedback))
        @php
            $custRating = max(1, min(5, (int) ($bulkRequest->delivery_rating ?? 5)));
        @endphp
        <div class="card border-success mb-3">
            <div class="card-header bg-success-subtle text-success d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="fw-bold">
                    &#10004; Customer Delivery Confirmation &amp; Review
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark">
                        {!! str_repeat('&#9733;', $custRating) . str_repeat('&#9734;', 5 - $custRating) !!} ({{ $custRating }}/5)
                    </span>
                    @if($bulkRequest->delivered_at)
                        <small class="text-muted fw-semibold">
                            Confirmed {{ $bulkRequest->delivered_at->format('d M Y, h:i A') }}
                        </small>
                    @endif
                </div>
            </div>
            <div class="card-body">
                @if($bulkRequest->delivery_feedback)
                    <p class="mb-1" style="white-space: pre-line; font-size: 14px; color: #1e293b;">
                        "{{ $bulkRequest->delivery_feedback }}"
                    </p>
                @endif
                <small class="text-muted fw-semibold">
                    &mdash; {{ $bulkRequest->customer_name }}{{ $bulkRequest->organisation_name ? ' (' . $bulkRequest->organisation_name . ')' : '' }}
                </small>
            </div>
        </div>
    @endif

    {{-- Multi-Option (A/B/C/D) Quote Builder --}}
    @php
        $isQuoteLocked = $bulkRequest->isQuotationLocked();
        $latestSent = $bulkRequest->sentQuotations->first();
    @endphp
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 fw-bold">Quotation Builder (Options A / B / C / D)</h5>
                <small class="text-muted">Supplier unit costs &amp; internal notes stay completely hidden from the customer.</small>
            </div>
            @if($isQuoteLocked)
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                    &#10004; Quotation Sent &amp; Locked
                </span>
            @else
                <div class="d-flex flex-wrap gap-2">
                    @foreach($bulkRequest->items as $it)
                        <button type="button"
                                class="btn btn-outline-success btn-sm"
                                data-add-abcd-id="{{ $it->id }}"
                                data-add-abcd-label="{{ $it->product_name }}"
                                data-add-abcd-qty="{{ $it->quantity_needed }}"
                                data-add-abcd-unit="{{ $it->unit }}">
                            + A/B/C/D for {{ \Illuminate\Support\Str::limit($it->product_name, 18) }}
                        </button>
                    @endforeach
                    <button type="button" id="sgAdminAddOptRow" class="btn btn-dark btn-sm">+ Add Option Row</button>
                </div>
            @endif
        </div>

        <form action="{{ route('admin.bulk.orders.quote.save', $bulkRequest->id) }}" method="POST" class="card-body">
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="alert alert-light border mb-3 py-2 px-3" style="border-style: dashed !important; background-color: #f8fafc;">
                <div class="fw-bold text-dark mb-1" style="font-size: 12.5px;">
                    Quantity vs. Price Options Guide (Options A / B / C / D):
                </div>
                <div class="row g-2" style="font-size: 12px; color: #475569;">
                    <div class="col-sm-6 col-xl-3">
                        <strong class="text-success">Option A:</strong> {{ $adminOptionLabels['A'] ?? 'Minimum bulk quantity we can supply to customer' }}
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <strong class="text-success">Option B:</strong> {{ $adminOptionLabels['B'] ?? 'Medium bulk quantity option to offer customer' }}
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <strong class="text-success">Option C:</strong> {{ $adminOptionLabels['C'] ?? "Customer's requested quantity" }}
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <strong class="text-success">Option D:</strong> {{ $adminOptionLabels['D'] ?? 'Higher quantity with a better unit rate for customer' }}
                    </div>
                </div>
            </div>

            <fieldset {{ $isQuoteLocked ? 'disabled' : '' }} style="min-width: 0; border: 0; padding: 0; margin: 0;">
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="sgAdminOptTable">
                    <thead class="table-light">
                        <tr>
                            <th style="min-width: 190px;">Product / Package Label</th>
                            <th style="width: 90px;">Option</th>
                            <th style="min-width: 170px;">Option Description</th>
                            <th style="width: 95px;">Qty</th>
                            <th style="width: 110px;">Unit</th>
                            <th style="width: 120px;">Quote Price (Gh)</th>
                            <th style="width: 120px;">Supplier Cost <small class="text-muted">(Private)</small></th>
                            <th style="width: 120px;">Line Total</th>
                            @if(!$isQuoteLocked)
                                <th style="width: 65px;">Del</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody id="sgAdminOptBody">
                        @php
                            $rowsToRender = $existingOptions->isNotEmpty()
                                ? $existingOptions->map(fn ($o) => $o->toArray())->all()
                                : ($seedRows ?? []);
                        @endphp
                        @foreach($rowsToRender as $rIdx => $row)
                            <tr class="sg-opt-row">
                                <td>
                                    <input type="hidden" name="options[{{ $rIdx }}][bulk_request_item_id]" value="{{ $row['bulk_request_item_id'] ?? '' }}">
                                    <input type="text" name="options[{{ $rIdx }}][item_label]" class="form-control form-control-sm" value="{{ $row['item_label'] ?? '' }}" required>
                                </td>
                                <td>
                                    <select name="options[{{ $rIdx }}][option_code]" class="form-select form-select-sm sg-opt-code" required>
                                        @foreach(['A', 'B', 'C', 'D'] as $code)
                                            <option value="{{ $code }}" {{ ($row['option_code'] ?? 'C') === $code ? 'selected' : '' }}>Option {{ $code }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="options[{{ $rIdx }}][option_title]" class="form-control form-control-sm" value="{{ $row['option_title'] ?? '' }}" placeholder="e.g. Requested qty">
                                </td>
                                <td>
                                    <input type="number" min="1" name="options[{{ $rIdx }}][quantity]" class="form-control form-control-sm sg-opt-qty" value="{{ $row['quantity'] ?? 1 }}" required>
                                </td>
                                <td>
                                    <select name="options[{{ $rIdx }}][unit]" class="form-select form-select-sm" required>
                                        @php $allUnits = array_unique(array_merge($units, ['Package'])); @endphp
                                        @foreach($allUnits as $u)
                                            <option value="{{ $u }}" {{ ($row['unit'] ?? 'Pack') === $u ? 'selected' : '' }}>{{ $u }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" name="options[{{ $rIdx }}][unit_price]" class="form-control form-control-sm sg-opt-price" value="{{ $row['unit_price'] ?? 0 }}" required>
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" name="options[{{ $rIdx }}][internal_unit_cost]" class="form-control form-control-sm sg-opt-cost" value="{{ $row['internal_unit_cost'] ?? '' }}" placeholder="Private">
                                </td>
                                <td class="fw-bold text-success sg-opt-line">Gh 0.00</td>
                                @if(!$isQuoteLocked)
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger sg-opt-del">&times;</button>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row g-3 mt-2">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Delivery Fee (Gh)</label>
                    <input type="number" step="0.01" min="0" name="delivery_fee" id="sgAdminDeliveryFee" class="form-control" value="{{ (float)($bulkRequest->delivery_fee ?? 0) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Customer Note <small class="text-muted">(Visible to customer)</small></label>
                    <textarea name="quote_notes_customer" rows="2" class="form-control" placeholder="Valid for 48 hours, bulk rate terms...">{{ $bulkRequest->quote_notes_customer }}</textarea>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-bold">Internal Admin / Margin Notes <small class="text-danger">(Private)</small></label>
                    <textarea name="admin_internal_notes" rows="2" class="form-control" placeholder="Supplier quote notes, private cost breakdowns...">{{ $bulkRequest->admin_internal_notes }}</textarea>
                </div>
            </div>
            </fieldset>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 pt-3 border-top">
                <div class="d-flex flex-wrap gap-4 small">
                    <div>Default Subtotal: <strong id="sgAdminSubPreview">Gh 0.00</strong></div>
                    <div>Delivery: <strong id="sgAdminFeePreview">Gh 0.00</strong></div>
                    <div>Est. Customer Total: <strong class="text-success fs-6" id="sgAdminTotPreview">Gh 0.00</strong></div>
                    <div>Private Est. Profit: <strong class="text-primary" id="sgAdminProfitPreview">Gh 0.00</strong></div>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if($isQuoteLocked)
                        <div class="alert alert-success py-2 px-3 mb-0 small fw-bold">
                            &#10004; Quotation Already Sent{{ $latestSent ? ' (v' . $latestSent->version . ' • ' . $latestSent->sent_at?->format('d M Y, h:i A') . ')' : '' }}
                        </div>
                    @else
                        <button type="submit" name="quote_action" value="draft" class="btn btn-outline-secondary">
                            Save Quotation Draft
                        </button>
                        <button type="submit" name="quote_action" value="send" class="btn btn-success px-4 fw-bold">
                            {{ $latestSent ? 'Save & Send Revised Quotation (v' . ($latestSent->version + 1) . ')' : 'Save & Send Quotation to Customer' }}
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Sent Quotation History Against Customer --}}
    <div class="card mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold">Sent Quotation History ({{ $bulkRequest->sentQuotations->count() }})</h5>
                <small class="text-muted">Immutable log of every quotation revision sent to this customer.</small>
            </div>
            @if($bulkRequest->user_id)
                <a href="{{ route('admin.client.detail', $bulkRequest->user_id) }}" class="btn btn-sm btn-outline-primary">
                    View Customer Profile
                </a>
            @endif
        </div>
        <div class="card-body">
            @if($bulkRequest->sentQuotations->isEmpty())
                <div class="text-muted small">No quotation has been sent to the customer yet. Click <strong>Save &amp; Send Quotation to Customer</strong> above to email and record revision v1.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Revision</th>
                                <th>Sent At</th>
                                <th>Sent By</th>
                                <th>Subtotal</th>
                                <th>Delivery Fee</th>
                                <th>Quoted Total</th>
                                <th>Email Status</th>
                                <th>Snapshot</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bulkRequest->sentQuotations as $sq)
                                @php $opts = is_array($sq->options_snapshot) ? $sq->options_snapshot : []; @endphp
                                <tr>
                                    <td><span class="badge bg-dark">v{{ $sq->version }}</span></td>
                                    <td>{{ $sq->sent_at?->format('d M Y, h:i A') }}</td>
                                    <td>{{ $sq->sentByAdmin?->name ?? 'Admin' }}</td>
                                    <td>Gh {{ number_format((float)$sq->quoted_subtotal, 2) }}</td>
                                    <td>Gh {{ number_format((float)$sq->delivery_fee, 2) }}</td>
                                    <td class="fw-bold text-success">Gh {{ number_format((float)$sq->quoted_total, 2) }}</td>
                                    <td>
                                        @if($sq->email_sent)
                                            <span class="badge bg-success">Email Sent</span>
                                        @else
                                            <span class="badge bg-danger" title="{{ $sq->email_error }}">Failed</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#sgQuoteRev{{ $sq->id }}">
                                            View ({{ count($opts) }})
                                        </button>
                                    </td>
                                </tr>
                                <tr class="collapse" id="sgQuoteRev{{ $sq->id }}">
                                    <td colspan="8" class="bg-light p-2">
                                        @if(!empty($opts))
                                            <table class="table table-sm table-bordered bg-white mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Item</th>
                                                        <th>Option</th>
                                                        <th>Qty</th>
                                                        <th>Unit Price</th>
                                                        <th>Supplier Cost</th>
                                                        <th>Line Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($opts as $opt)
                                                        <tr>
                                                            <td>{{ $opt['item_label'] ?? '' }}</td>
                                                            <td>Option {{ $opt['option_code'] ?? 'A' }}</td>
                                                            <td>{{ $opt['quantity'] ?? 1 }} {{ $opt['unit'] ?? '' }}</td>
                                                            <td>Gh {{ number_format((float)($opt['unit_price'] ?? 0), 2) }}</td>
                                                            <td>{{ isset($opt['internal_unit_cost']) && $opt['internal_unit_cost'] !== null ? 'Gh ' . number_format((float)$opt['internal_unit_cost'], 2) : '-' }}</td>
                                                            <td class="fw-bold">Gh {{ number_format((float)($opt['line_total'] ?? 0), 2) }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                        @if($sq->quote_notes_customer)
                                            <div class="small mt-1"><strong>Customer Note:</strong> {{ $sq->quote_notes_customer }}</div>
                                        @endif
                                        @if($sq->admin_internal_notes)
                                            <div class="small text-danger mt-1"><strong>Private Notes:</strong> {{ $sq->admin_internal_notes }}</div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-3 text-end">
        <form action="{{ route('admin.bulk.orders.delete', $bulkRequest->id) }}" method="POST" onsubmit="return confirm('Delete bulk request {{ $bulkRequest->quote_no }}?');">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger">Delete Request</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tbody = document.getElementById('sgAdminOptBody');
    var feeInput = document.getElementById('sgAdminDeliveryFee');
    var optionLabels = @json($optionLabels);

    function renumberAndRecalc() {
        if (!tbody) return;
        var rows = tbody.querySelectorAll('.sg-opt-row');
        var groupSums = {};
        var groupCosts = {};

        rows.forEach(function (tr, idx) {
            tr.querySelectorAll('[name]').forEach(function (inp) {
                inp.name = inp.name.replace(/options\[\d+\]/, 'options[' + idx + ']');
            });

            var qty = parseFloat(tr.querySelector('.sg-opt-qty')?.value || '0') || 0;
            var price = parseFloat(tr.querySelector('.sg-opt-price')?.value || '0') || 0;
            var costRaw = tr.querySelector('.sg-opt-cost')?.value;
            var cost = costRaw !== '' && costRaw !== undefined ? (parseFloat(costRaw) || 0) : null;
            var code = tr.querySelector('.sg-opt-code')?.value || 'C';
            var itemLabel = tr.querySelector('[name$="[item_label]"]')?.value || 'item';
            var itemId = tr.querySelector('[name$="[bulk_request_item_id]"]')?.value || '';
            var gKey = itemId ? ('i_' + itemId) : ('l_' + itemLabel.toLowerCase());

            var lineTotal = qty * price;
            var lineCell = tr.querySelector('.sg-opt-line');
            if (lineCell) lineCell.textContent = 'Gh ' + lineTotal.toFixed(2);

            if (!(gKey in groupSums) || code === 'C') {
                groupSums[gKey] = lineTotal;
                groupCosts[gKey] = cost !== null ? (qty * cost) : 0;
            }
        });

        var sub = Object.values(groupSums).reduce(function (a, b) { return a + b; }, 0);
        var costSum = Object.values(groupCosts).reduce(function (a, b) { return a + b; }, 0);
        var fee = parseFloat(feeInput?.value || '0') || 0;

        document.getElementById('sgAdminSubPreview').textContent = 'Gh ' + sub.toFixed(2);
        document.getElementById('sgAdminFeePreview').textContent = 'Gh ' + fee.toFixed(2);
        document.getElementById('sgAdminTotPreview').textContent = 'Gh ' + (sub + fee).toFixed(2);
        document.getElementById('sgAdminProfitPreview').textContent = 'Gh ' + (sub - costSum).toFixed(2);
    }

    function appendRow(preset) {
        if (!tbody) return;
        var template = tbody.querySelector('.sg-opt-row');
        if (!template) return;
        var clone = template.cloneNode(true);
        var nextCode = preset?.code || 'A';
        var nextTitle = preset?.title || (optionLabels[nextCode] || '');
        clone.querySelector('[name$="[bulk_request_item_id]"]').value = preset?.item_id || '';
        clone.querySelector('[name$="[item_label]"]').value = preset?.label || '';
        clone.querySelector('[name$="[option_code]"]').value = nextCode;
        clone.querySelector('[name$="[option_title]"]').value = nextTitle;
        clone.querySelector('[name$="[quantity]"]').value = preset?.qty || 1;
        clone.querySelector('[name$="[unit]"]').value = preset?.unit || 'Pack';
        clone.querySelector('[name$="[unit_price]"]').value = preset?.price ?? 0;
        clone.querySelector('[name$="[internal_unit_cost]"]').value = '';
        tbody.appendChild(clone);
        renumberAndRecalc();
    }

    document.getElementById('sgAdminAddOptRow')?.addEventListener('click', function () {
        appendRow(null);
    });

    document.querySelectorAll('[data-add-abcd-id]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-add-abcd-id');
            var label = btn.getAttribute('data-add-abcd-label');
            var baseQty = parseInt(btn.getAttribute('data-add-abcd-qty') || '10', 10) || 10;
            var unit = btn.getAttribute('data-add-abcd-unit') || 'Pack';
            var qtys = {
                A: Math.max(1, Math.round(baseQty * 0.5)),
                B: Math.max(1, Math.round(baseQty * 0.75)),
                C: baseQty,
                D: Math.max(baseQty + 1, Math.round(baseQty * 1.5))
            };
            ['A', 'B', 'C', 'D'].forEach(function (code) {
                appendRow({
                    item_id: id,
                    label: label,
                    code: code,
                    title: optionLabels[code] || ('Option ' + code),
                    qty: qtys[code],
                    unit: unit,
                    price: 0
                });
            });
        });
    });

    tbody?.addEventListener('click', function (e) {
        var del = e.target.closest('.sg-opt-del');
        if (del && tbody.querySelectorAll('.sg-opt-row').length > 1) {
            del.closest('.sg-opt-row').remove();
            renumberAndRecalc();
        }
    });

    tbody?.addEventListener('input', renumberAndRecalc);
    tbody?.addEventListener('change', function (e) {
        var optSel = e.target.closest('.sg-opt-code');
        if (optSel) {
            var row = optSel.closest('.sg-opt-row');
            var descInp = row ? row.querySelector('[name$="[option_title]"]') : null;
            if (descInp) {
                var val = descInp.value.trim();
                var standardTitles = Object.values(optionLabels).concat(['Recommended Event Package', 'Your requested quantity']);
                if (val === '' || standardTitles.indexOf(val) !== -1) {
                    descInp.value = optionLabels[optSel.value] || '';
                }
            }
        }
        renumberAndRecalc();
    });
    feeInput?.addEventListener('input', renumberAndRecalc);
    renumberAndRecalc();
});
</script>
@endsection
