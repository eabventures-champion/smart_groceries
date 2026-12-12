@extends('mail.layout')

@section('title', 'Bulk Quote Request ' . $bulkRequest->quote_no . ' — Smart Groceries')
@section('header_badge', 'SG Bulk Purchase')
@section('header_title', 'Bulk Quote Request Received')
@section('header_subtitle', 'Reference ' . $bulkRequest->quote_no . ' has been logged for review')

@section('content')
    <p class="greeting">Hello {{ $bulkRequest->customer_name }},</p>
    <p class="lead-text">
        Thank you for submitting your bulk purchase request to Smart Groceries. Our team is checking product availability, minimum quantities, and supplier rates to prepare your quotation options.
    </p>

    <div class="amount-banner">
        <div class="amount-label">Your Quote Reference Number</div>
        <div class="amount-value">{{ $bulkRequest->quote_no }}</div>
        <div class="amount-meta">
            Status: {{ $bulkRequest->statusLabel() }} &middot;
            Expected Turnaround: {{ $bulkRequest->quote_turnaround }}
        </div>
    </div>

    <div class="section-title">Request &amp; Delivery Summary</div>
    <div class="info-card">
        <table>
            <tr>
                <td class="label">Quote Reference:</td>
                <td class="value">{{ $bulkRequest->quote_no }}</td>
            </tr>
            @if(!empty($bulkRequest->organisation_name))
            <tr>
                <td class="label">Organisation / Group:</td>
                <td class="value">{{ $bulkRequest->organisation_name }}</td>
            </tr>
            @endif
            <tr>
                <td class="label">Order Category:</td>
                <td class="value">{{ $bulkRequest->bulk_order_type }} ({{ ucfirst($bulkRequest->request_mode) }})</td>
            </tr>
            @if(!empty($bulkRequest->estimated_value_tier))
            <tr>
                <td class="label">Estimated Value Tier:</td>
                <td class="value">{{ $bulkRequest->estimated_value_tier }}</td>
            </tr>
            @endif
            <tr>
                <td class="label">Preferred Delivery Date:</td>
                <td class="value">{{ $bulkRequest->preferred_delivery_date?->format('d F Y') ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Delivery Location:</td>
                <td class="value">{{ $bulkRequest->delivery_location }}</td>
            </tr>
            <tr>
                <td class="label">Delivery Method:</td>
                <td class="value">{{ $bulkRequest->delivery_method }}</td>
            </tr>
        </table>
    </div>

    @if($bulkRequest->request_mode === 'event')
        <div class="section-title">Event Package Details</div>
        <div class="info-card">
            <table>
                <tr>
                    <td class="label">Expected Attendance:</td>
                    <td class="value">{{ $bulkRequest->expected_attendance ?? 'N/A' }} guests</td>
                </tr>
                <tr>
                    <td class="label">Event Budget:</td>
                    <td class="value">{{ $bulkRequest->event_budget ?? 'N/A' }}</td>
                </tr>
                @if(!empty($bulkRequest->event_food_required))
                <tr>
                    <td class="label">Food Required:</td>
                    <td class="value">{{ $bulkRequest->event_food_required }}</td>
                </tr>
                @endif
                @if(!empty($bulkRequest->event_drinks_required))
                <tr>
                    <td class="label">Drinks Required:</td>
                    <td class="value">{{ $bulkRequest->event_drinks_required }}</td>
                </tr>
                @endif
                @if(!empty($bulkRequest->event_snacks_required))
                <tr>
                    <td class="label">Snacks Required:</td>
                    <td class="value">{{ $bulkRequest->event_snacks_required }}</td>
                </tr>
                @endif
                @if(!empty($bulkRequest->event_other_requirements))
                <tr>
                    <td class="label">Other Requirements:</td>
                    <td class="value">{{ $bulkRequest->event_other_requirements }}</td>
                </tr>
                @endif
            </table>
        </div>
    @else
        <div class="section-title">Requested Products ({{ $bulkRequest->items->count() }})</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Preference</th>
                    <th class="num">Qty &amp; Unit</th>
                    <th>Range Option</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bulkRequest->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->brand_preference ?: '-' }}</td>
                    <td class="num">{{ (int) $item->quantity_needed }} {{ $item->unit }}</td>
                    <td>{{ $item->quantity_range_pref }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #64748b;">No product lines attached.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <p class="lead-text" style="margin-top: 18px;">
        <strong>What happens next:</strong> Save your quote reference <strong>{{ $bulkRequest->quote_no }}</strong>. You can check status and review your quotation anytime using your phone number or email. When you are ready to confirm and place the order, simply log in or create an account.
    </p>

    <div class="cta-wrap">
        <a href="{{ route('bulk.order.track', ['quote_no' => $bulkRequest->quote_no]) }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
            Track Quote {{ $bulkRequest->quote_no }}
        </a>
    </div>
@endsection
