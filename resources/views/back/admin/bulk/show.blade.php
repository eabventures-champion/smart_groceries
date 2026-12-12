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
        . ($bulkRequest->quoted_total !== null ? "Quoted Total: GHS " . number_format((float) $bulkRequest->quoted_total, 2) . "\n" : '')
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

    $isQuoteLocked = $bulkRequest->isQuotationLocked();
    $latestSent = $bulkRequest->sentQuotations->first();
    $statusKeys = array_keys($statuses);
    $currentStepIndex = $bulkRequest->statusStepIndex();
    $isDelivered = $bulkRequest->status === 'delivered';
    $hasQuotedBefore = (bool) ($bulkRequest->quoted_at || $bulkRequest->sentQuotations->isNotEmpty() || $bulkRequest->status === 'quotation_sent');
@endphp

<div class="page-content sg-abq-page">
    {{-- Modern Executive Hero Banner --}}
    <div class="sg-abq-hero mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="sg-abq-pill sg-abq-pill--ref">
                        <i class="bx bx-package me-1"></i> {{ $bulkRequest->quote_no }}
                    </span>
                    <span class="sg-abq-pill sg-abq-pill--stage">
                        {{ $bulkRequest->statusLabel() }}
                    </span>
                    <span class="sg-abq-pill sg-abq-pill--pay {{ $bulkRequest->payment_status === 'paid' ? 'is-paid' : ($bulkRequest->payment_status === 'arranged' ? 'is-arranged' : '') }}">
                        Payment: {{ ucfirst($bulkRequest->payment_status) }}
                    </span>
                    <span class="sg-abq-pill sg-abq-pill--mode">
                        {{ ucfirst($bulkRequest->request_mode) }} Bulk
                    </span>
                </div>
                <h4 class="text-white fw-bold mb-1">
                    {{ $bulkRequest->organisation_name ?: $bulkRequest->customer_name }}
                </h4>
                <div class="sg-abq-hero-sub">
                    <span><i class="bx bx-user me-1"></i>{{ $bulkRequest->customer_name }}</span>
                    <span>&bull;</span>
                    <span><i class="bx bx-calendar me-1"></i>Submitted {{ $bulkRequest->created_at?->format('d M Y, h:i A') }}</span>
                    <span>&bull;</span>
                    <span><i class="bx bx-time-five me-1"></i>Turnaround: {{ $bulkRequest->quote_turnaround }}</span>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if($waPhone !== '')
                    <a href="{{ $waSendUrl }}" target="_blank" rel="noopener" class="btn sg-abq-btn-wa btn-sm">
                        <i class="bx bxl-whatsapp me-1"></i> Send on WhatsApp
                    </a>
                @endif
                <a href="{{ $publicQuoteUrl }}" target="_blank" rel="noopener" class="btn sg-abq-btn-ghost btn-sm">
                    <i class="bx bx-show me-1"></i> Preview Customer View
                </a>
                @if($bulkRequest->user_id)
                    <a href="{{ route('admin.client.detail', $bulkRequest->user_id) }}" class="btn sg-abq-btn-ghost btn-sm">
                        <i class="bx bx-id-card me-1"></i> Customer Profile
                    </a>
                @endif
                <a href="{{ route('admin.bulk.orders.index') }}" class="btn btn-light btn-sm fw-semibold">
                    <i class="bx bx-arrow-back me-1"></i> Back to Queue
                </a>
            </div>
        </div>
    </div>

    {{-- 9-Stage Progress Strip --}}
    <div class="card sg-abq-card mb-3">
        <div class="card-body py-3 px-3">
            <div class="sg-abq-stepper">
                @foreach($statuses as $sKey => $sLabel)
                    @php
                        $idx = array_search($sKey, $statusKeys, true);
                        $isDone = $idx < $currentStepIndex;
                        $isCurrent = $idx === $currentStepIndex;
                    @endphp
                    <div class="sg-abq-step {{ $isDone ? 'is-done' : ($isCurrent ? 'is-current' : '') }}">
                        <span class="sg-abq-step-dot">
                            @if($isDone)
                                &#10003;
                            @else
                                {{ $idx + 1 }}
                            @endif
                        </span>
                        <span class="sg-abq-step-label">{{ $sLabel }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Top 4 Metric KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="card sg-abq-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="sg-abq-kpi-icon bg-success-subtle text-success">
                        <i class="bx bx-wallet"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="sg-abq-kpi-lbl">Quoted Total</div>
                        <div class="sg-abq-kpi-val text-success">
                            {{ $bulkRequest->quoted_total !== null ? 'Gh ' . number_format((float) $bulkRequest->quoted_total, 2) : 'Pending Quote' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card sg-abq-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="sg-abq-kpi-icon bg-primary-subtle text-primary">
                        <i class="bx bx-car"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="sg-abq-kpi-lbl">Delivery Target</div>
                        <div class="sg-abq-kpi-val text-truncate">
                            {{ $bulkRequest->preferred_delivery_date?->format('d M Y') ?? 'TBD' }}
                        </div>
                        <small class="text-muted text-truncate d-block">{{ $bulkRequest->delivery_method }}</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card sg-abq-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="sg-abq-kpi-icon bg-warning-subtle text-warning">
                        <i class="bx bx-layer"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="sg-abq-kpi-lbl">{{ $bulkRequest->request_mode === 'event' ? 'Event Budget' : 'Estimated Tier' }}</div>
                        <div class="sg-abq-kpi-val text-truncate">
                            {{ $bulkRequest->request_mode === 'event' ? ($bulkRequest->event_budget ?? 'N/A') : ($bulkRequest->estimated_value_tier ?: 'Standard') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card sg-abq-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="sg-abq-kpi-icon bg-info-subtle text-info">
                        <i class="bx bx-send"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="sg-abq-kpi-lbl">Quotation Revisions</div>
                        <div class="sg-abq-kpi-val">
                            {{ $bulkRequest->sentQuotations->count() }} Sent
                        </div>
                        <small class="text-muted d-block">
                            {{ $bulkRequest->request_mode === 'event' ? (($bulkRequest->expected_attendance ?? 0) . ' Guests') : ($bulkRequest->items->count() . ' Product ' . ($bulkRequest->items->count() === 1 ? 'Line' : 'Lines')) }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Alerts: Customer Change Request OR Delivery Confirmation Review --}}
    @if($bulkRequest->customer_change_request)
        <div class="alert alert-warning border-warning d-flex align-items-start gap-2 mb-3">
            <i class="bx bx-revision fs-4 mt-1"></i>
            <div>
                <strong>Customer Requested Changes:</strong>
                <div class="mt-1">{{ $bulkRequest->customer_change_request }}</div>
            </div>
        </div>
    @endif

    @if($isDelivered || !empty($bulkRequest->delivery_feedback))
        @php
            $custRating = max(1, min(5, (int) ($bulkRequest->delivery_rating ?? 5)));
        @endphp
        <div class="card sg-abq-card border-success mb-3">
            <div class="card-header bg-success-subtle text-success d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 px-3">
                <div class="fw-bold d-flex align-items-center gap-2">
                    <i class="bx bx-check-circle fs-5"></i>
                    <span>Customer Delivery Confirmation &amp; Review</span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge bg-warning text-dark px-2 py-1">
                        {!! str_repeat('&#9733;', $custRating) . str_repeat('&#9734;', 5 - $custRating) !!} ({{ $custRating }}/5)
                    </span>
                    @if($bulkRequest->delivered_at)
                        <span class="badge bg-white text-success border border-success-subtle">
                            Confirmed {{ $bulkRequest->delivered_at->format('d M Y, h:i A') }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="card-body py-3">
                @if($bulkRequest->delivery_feedback)
                    <div class="sg-abq-review-quote mb-2">
                        "{{ $bulkRequest->delivery_feedback }}"
                    </div>
                @else
                    <div class="text-muted fst-italic small mb-2">
                        Customer confirmed delivery (no written comment was entered).
                    </div>
                @endif
                <div class="small text-muted fw-semibold">
                    &mdash; {{ $bulkRequest->customer_name }}{{ $bulkRequest->organisation_name ? ' (' . $bulkRequest->organisation_name . ')' : '' }}
                </div>
            </div>
        </div>
    @endif

    {{-- Main 3-Column Overview (Customer / Delivery / Stage & Payment Control) --}}
    <div class="row g-3 mb-3">
        {{-- Customer Contact Info --}}
        <div class="col-lg-4">
            <div class="card sg-abq-card h-100 mb-0">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="bx bx-user-circle text-success me-1"></i> Customer Details
                    </h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush sg-abq-kv">
                        <li class="list-group-item"><span>Name</span><strong>{{ $bulkRequest->customer_name }}</strong></li>
                        <li class="list-group-item"><span>Organisation</span><strong>{{ $bulkRequest->organisation_name ?: 'N/A' }}</strong></li>
                        <li class="list-group-item"><span>Category</span><strong>{{ $bulkRequest->bulk_order_type }}</strong></li>
                        <li class="list-group-item"><span>Phone / WA</span><a href="tel:{{ $bulkRequest->customer_phone }}" class="fw-bold text-success">{{ $bulkRequest->customer_phone }}</a></li>
                        <li class="list-group-item"><span>Email</span><a href="mailto:{{ $bulkRequest->customer_email }}" class="fw-bold text-dark text-break">{{ $bulkRequest->customer_email }}</a></li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Delivery Logistics Info --}}
        <div class="col-lg-4">
            <div class="card sg-abq-card h-100 mb-0">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="bx bx-map text-success me-1"></i> Delivery Logistics
                    </h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush sg-abq-kv">
                        <li class="list-group-item"><span>Preferred Date</span><strong>{{ $bulkRequest->preferred_delivery_date?->format('d M Y') }}</strong></li>
                        <li class="list-group-item"><span>Location</span><strong>{{ $bulkRequest->delivery_location }}</strong></li>
                        <li class="list-group-item"><span>Method</span><strong>{{ $bulkRequest->delivery_method }}</strong></li>
                        <li class="list-group-item"><span>Turnaround</span><strong>{{ $bulkRequest->quote_turnaround }}</strong></li>
                        @if($bulkRequest->delivery_instructions)
                            <li class="list-group-item flex-column align-items-start gap-1">
                                <span>Delivery Notes</span>
                                <div class="text-dark fw-semibold">{{ $bulkRequest->delivery_instructions }}</div>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        {{-- Order Stage & Payment Status Control --}}
        <div class="col-lg-4">
            <div class="card sg-abq-card sg-abq-control-card h-100 mb-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="bx bx-slider-alt text-success me-1"></i> Stage &amp; Payment Control
                    </h6>
                    @if($isDelivered)
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Locked</span>
                    @endif
                </div>
                <div class="card-body small">
                    @if($isDelivered)
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0 fw-bold">Order Stage</label>
                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">
                                    &#10004; Delivered (Customer Confirmed)
                                </span>
                            </div>
                            <input type="text" class="form-control form-control-sm bg-light fw-semibold text-success" value="Delivered (Confirmed by Customer)" disabled readonly>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0 fw-bold">Payment Status</label>
                                <span class="badge bg-success" style="font-size: 10px;">&#10004; Paid</span>
                            </div>
                            <input type="text" class="form-control form-control-sm bg-light fw-semibold" value="Paid (Locked)" disabled readonly>
                        </div>
                        <div class="alert alert-success py-2 px-2 mb-0 text-center fw-semibold" style="font-size: 11.5px;">
                            &#10004; Delivery Confirmed &mdash; Stage &amp; Payment Status Locked
                        </div>
                    @else
                        <form action="{{ route('admin.bulk.orders.status', $bulkRequest->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label mb-0 fw-bold">Order Stage</label>
                                    @if($hasQuotedBefore)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">
                                            &#10004; Quotation Sent
                                        </span>
                                    @endif
                                </div>
                                <select name="status" class="form-select form-select-sm">
                                    @if($bulkRequest->status === 'quotation_sent')
                                        <option value="" selected disabled>Quotation Sent (Auto-marked on Send)</option>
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
                                @elseif(!$hasQuotedBefore)
                                    <div class="form-text" style="font-size: 11px;">
                                        "Quotation Sent" is automatically checked when you click <strong>Save &amp; Send Quotation to Customer</strong>.
                                    </div>
                                @endif
                            </div>
                            <div class="mb-3">
                                <label class="form-label mb-1 fw-bold">Payment Status</label>
                                <select name="payment_status" class="form-select form-select-sm">
                                    <option value="unpaid" {{ $bulkRequest->payment_status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                    <option value="arranged" {{ $bulkRequest->payment_status === 'arranged' ? 'selected' : '' }}>Arranged</option>
                                    <option value="paid" {{ $bulkRequest->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                                </select>
                            </div>
                            <input type="hidden" name="admin_internal_notes" value="{{ $bulkRequest->admin_internal_notes }}">
                            <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">Update Stage &amp; Payment</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Customer Request Brief / Line Items (Full Width) --}}
    <div class="card sg-abq-card mb-3">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">
                            <i class="bx bx-list-check text-success me-1"></i>
                            Customer Request Specifications ({{ ucfirst($bulkRequest->request_mode) }})
                        </h6>
                    </div>
                    <span class="badge bg-light text-dark border">{{ $bulkRequest->bulk_order_type }}</span>
                </div>
                <div class="card-body">
                    @if($bulkRequest->request_mode === 'event')
                        <div class="row g-3 small">
                            <div class="col-sm-6">
                                <div class="sg-abq-brief-tile">
                                    <span class="sg-abq-brief-lbl">Expected Attendance</span>
                                    <strong>{{ $bulkRequest->expected_attendance ?? 'N/A' }} Guests</strong>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="sg-abq-brief-tile">
                                    <span class="sg-abq-brief-lbl">Event Budget</span>
                                    <strong>{{ $bulkRequest->event_budget ?? 'N/A' }}</strong>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="sg-abq-brief-tile">
                                    <span class="sg-abq-brief-lbl">Food / Staples</span>
                                    <div>{{ $bulkRequest->event_food_required ?: 'Not specified' }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="sg-abq-brief-tile">
                                    <span class="sg-abq-brief-lbl">Water &amp; Drinks</span>
                                    <div>{{ $bulkRequest->event_drinks_required ?: 'Not specified' }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="sg-abq-brief-tile">
                                    <span class="sg-abq-brief-lbl">Snacks &amp; Biscuits</span>
                                    <div>{{ $bulkRequest->event_snacks_required ?: 'Not specified' }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="sg-abq-brief-tile">
                                    <span class="sg-abq-brief-lbl">Other Requirements</span>
                                    <div>{{ $bulkRequest->event_other_requirements ?: 'None' }}</div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Requested Product</th>
                                        <th>Qty &amp; Unit</th>
                                        <th>Range Preference</th>
                                        <th>Alt. Brand</th>
                                        <th>Customer Note</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bulkRequest->items as $it)
                                        <tr>
                                            <td>
                                                <strong class="text-dark">{{ $it->product_name }}</strong>
                                                @if($it->brand_preference)
                                                    <div class="small text-muted">Brand: {{ $it->brand_preference }}</div>
                                                @endif
                                            </td>
                                            <td><span class="badge bg-success-subtle text-success border border-success-subtle">{{ $it->quantity_needed }} {{ $it->unit }}</span></td>
                                            <td class="small">{{ $it->quantity_range_pref }}</td>
                                            <td>
                                                @if($it->allow_alternative)
                                                    <span class="badge bg-light text-success border">Yes</span>
                                                @else
                                                    <span class="badge bg-light text-danger border">No</span>
                                                @endif
                                            </td>
                                            <td class="small text-muted">{{ $it->special_instruction ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Multi-Option (A/B/C/D) Quote Builder --}}
            <div class="card sg-abq-card mb-3">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">
                            <i class="bx bx-calculator text-success me-1"></i>
                            Quotation Builder (Options A / B / C / D)
                        </h6>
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

                    {{-- Admin Options Guide Strip --}}
                    <div class="sg-abq-opt-guide mb-3">
                        <div class="sg-abq-opt-guide-title">Quantity vs. Price Options Guide (Options A / B / C / D)</div>
                        <div class="row g-2">
                            <div class="col-sm-6 col-xl-3">
                                <div class="sg-abq-guide-chip">
                                    <strong>Option A</strong>
                                    <span>{{ $adminOptionLabels['A'] ?? 'Minimum bulk quantity we can supply to customer' }}</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="sg-abq-guide-chip">
                                    <strong>Option B</strong>
                                    <span>{{ $adminOptionLabels['B'] ?? 'Medium bulk quantity option to offer customer' }}</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="sg-abq-guide-chip is-primary">
                                    <strong>Option C</strong>
                                    <span>{{ $adminOptionLabels['C'] ?? "Customer's requested quantity" }}</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="sg-abq-guide-chip">
                                    <strong>Option D</strong>
                                    <span>{{ $adminOptionLabels['D'] ?? 'Higher quantity with a better unit rate for customer' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <fieldset {{ $isQuoteLocked ? 'disabled' : '' }} style="min-width: 0; border: 0; padding: 0; margin: 0;">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle" id="sgAdminOptTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product / Package Label</th>
                                        <th>Option</th>
                                        <th>Option Description</th>
                                        <th>Qty</th>
                                        <th>Unit</th>
                                        <th>Quote Price (Gh)</th>
                                        <th>Supplier Cost <small class="text-muted">(Private)</small></th>
                                        <th>Line Total</th>
                                        @if(!$isQuoteLocked)
                                            <th>Del</th>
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
                                                <input type="text" name="options[{{ $rIdx }}][option_title]" class="form-control form-control-sm" value="{{ $row['option_title'] ?? '' }}" placeholder="e.g. Customer's requested quantity">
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
                                <input type="number" step="0.01" min="0" name="delivery_fee" id="sgAdminDeliveryFee" class="form-control" value="{{ (float) ($bulkRequest->delivery_fee ?? 0) }}" required>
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

                    <div class="sg-abq-quote-footer mt-4">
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

            {{-- Sent Quotation History Against Customer (Full Width) --}}
            <div class="card sg-abq-card mb-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">
                            <i class="bx bx-history text-primary me-1"></i>
                            Sent Quotation History ({{ $bulkRequest->sentQuotations->count() }})
                        </h6>
                        <small class="text-muted">Immutable audit log of every quotation revision sent to this customer.</small>
                    </div>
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
                                        <th>Delivery</th>
                                        <th>Quoted Total</th>
                                        <th>Email</th>
                                        <th>Snapshot</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bulkRequest->sentQuotations as $sq)
                                        @php $opts = is_array($sq->options_snapshot) ? $sq->options_snapshot : []; @endphp
                                        <tr>
                                            <td><span class="badge bg-dark">v{{ $sq->version }}</span></td>
                                            <td class="small">{{ $sq->sent_at?->format('d M Y, h:i A') }}</td>
                                            <td class="small">{{ $sq->sentByAdmin?->name ?? 'Admin' }}</td>
                                            <td>Gh {{ number_format((float) $sq->quoted_subtotal, 2) }}</td>
                                            <td>Gh {{ number_format((float) $sq->delivery_fee, 2) }}</td>
                                            <td class="fw-bold text-success">Gh {{ number_format((float) $sq->quoted_total, 2) }}</td>
                                            <td>
                                                @if($sq->email_sent)
                                                    <span class="badge bg-success">Sent</span>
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
                                                                    <td>Gh {{ number_format((float) ($opt['unit_price'] ?? 0), 2) }}</td>
                                                                    <td>{{ isset($opt['internal_unit_cost']) && $opt['internal_unit_cost'] !== null ? 'Gh ' . number_format((float) $opt['internal_unit_cost'], 2) : '-' }}</td>
                                                                    <td class="fw-bold">Gh {{ number_format((float) ($opt['line_total'] ?? 0), 2) }}</td>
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

            {{-- Delete Action Bar --}}
            <div class="card sg-abq-card border-danger-subtle mb-0">
                <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-2 py-2 px-3">
                    <span class="small text-muted">Need to remove this bulk request record permanently?</span>
                    <form action="{{ route('admin.bulk.orders.delete', $bulkRequest->id) }}" method="POST" onsubmit="return confirm('Delete bulk request {{ $bulkRequest->quote_no }}?');">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete Request</button>
                    </form>
                </div>
            </div>
</div>

<style>
    .sg-abq-hero {
        background: linear-gradient(135deg, #064e3b 0%, #15803d 65%, #2ea46f 100%);
        border-radius: 16px;
        padding: 20px 22px;
        color: #ffffff;
        box-shadow: 0 14px 32px -14px rgba(6, 78, 59, 0.55);
    }

    .sg-abq-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .sg-abq-pill--ref { background: rgba(255, 255, 255, 0.2); color: #ffffff; }
    .sg-abq-pill--stage { background: #dcfce7; color: #14532d; }
    .sg-abq-pill--mode { background: rgba(15, 23, 42, 0.3); color: #ffffff; }
    .sg-abq-pill--pay { background: #fef3c7; color: #92400e; }
    .sg-abq-pill--pay.is-paid { background: #10b981; color: #ffffff; }
    .sg-abq-pill--pay.is-arranged { background: #e0f2fe; color: #075985; }

    .sg-abq-hero-sub {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.88);
    }

    .sg-abq-btn-wa {
        background: #25d366;
        color: #ffffff !important;
        border: none;
        font-weight: 700;
    }

    .sg-abq-btn-wa:hover { background: #1ebe5b; }

    .sg-abq-btn-ghost {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-weight: 600;
    }

    .sg-abq-btn-ghost:hover { background: rgba(255, 255, 255, 0.28); }

    .sg-abq-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px -8px rgba(15, 23, 42, 0.08);
        overflow: visible;
    }

    .sg-abq-card > .card-header {
        border-radius: 13px 13px 0 0;
    }

    .sg-abq-control-card {
        position: relative;
        z-index: 25;
    }

    .sg-abq-stepper {
        display: grid;
        grid-template-columns: repeat(9, minmax(0, 1fr));
        gap: 6px;
    }

    @media (max-width: 991.98px) {
        .sg-abq-stepper {
            display: flex;
            overflow-x: auto;
            padding-bottom: 4px;
        }
        .sg-abq-step {
            flex: 0 0 92px;
        }
    }

    .sg-abq-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 5px;
    }

    .sg-abq-step-dot {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .sg-abq-step.is-done .sg-abq-step-dot {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #86efac;
    }

    .sg-abq-step.is-current .sg-abq-step-dot {
        background: #15803d;
        color: #ffffff;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.22);
    }

    .sg-abq-step-label {
        font-size: 10.5px;
        font-weight: 700;
        color: #64748b;
        line-height: 1.2;
    }

    .sg-abq-step.is-done .sg-abq-step-label,
    .sg-abq-step.is-current .sg-abq-step-label {
        color: #15803d;
    }

    .sg-abq-kpi {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 12px -6px rgba(15, 23, 42, 0.06);
    }

    .sg-abq-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex: 0 0 44px;
    }

    .sg-abq-kpi-lbl {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .sg-abq-kpi-val {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
    }

    .sg-abq-review-quote {
        background: #f0fdf4;
        border-left: 3px solid #16a34a;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 13.5px;
        color: #064e3b;
        white-space: pre-line;
    }

    .sg-abq-brief-tile {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
        height: 100%;
    }

    .sg-abq-brief-lbl {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 3px;
    }

    .sg-abq-opt-guide {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        padding: 12px;
    }

    .sg-abq-opt-guide-title {
        font-size: 12px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .sg-abq-guide-chip {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 8px 10px;
        height: 100%;
        font-size: 11.5px;
        line-height: 1.35;
        color: #475569;
    }

    .sg-abq-guide-chip.is-primary {
        background: #f0fdf4;
        border-color: #86efac;
    }

    .sg-abq-guide-chip strong {
        display: block;
        color: #15803d;
        font-weight: 800;
        margin-bottom: 2px;
    }

    .sg-abq-quote-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
    }

    .sg-abq-kv .list-group-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        padding: 9px 14px;
    }

    .sg-abq-kv .list-group-item > span {
        color: #64748b;
        font-weight: 600;
        flex-shrink: 0;
    }

    #sgAdminOptTable th {
        font-size: 12px;
        white-space: nowrap;
        padding: 9px 8px;
    }

    #sgAdminOptTable td {
        padding: 8px;
    }

    #sgAdminOptTable input.sg-opt-qty {
        min-width: 78px !important;
        width: 100% !important;
        padding: 4px 6px !important;
        text-align: center;
        font-weight: 700;
        color: #0f172a;
    }

    #sgAdminOptTable select.sg-opt-code {
        min-width: 104px !important;
    }

    #sgAdminOptTable input.sg-opt-price,
    #sgAdminOptTable input.sg-opt-cost {
        min-width: 96px !important;
        padding: 4px 8px !important;
    }

    #sgAdminOptTable input[name$="[item_label]"] {
        min-width: 155px !important;
    }

    #sgAdminOptTable input[name$="[option_title]"] {
        min-width: 175px !important;
    }

    #sgAdminOptTable select[name$="[unit]"] {
        min-width: 95px !important;
    }

    #sgAdminOptTable .sg-opt-line {
        white-space: nowrap;
    }
</style>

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
