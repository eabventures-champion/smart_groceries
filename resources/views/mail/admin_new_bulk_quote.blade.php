@extends('mail.layout')

@section('title', 'New Bulk Quote Request — ' . $bulkRequest->quote_no)
@section('header_badge', 'Admin Bulk Order Alert')
@section('header_title', 'New Bulk Quote Request')
@section('header_subtitle', $bulkRequest->quote_no . ' submitted by ' . ($bulkRequest->organisation_name ?: $bulkRequest->customer_name))

@section('content')
    <p class="greeting">Hello Admin,</p>
    <p class="lead-text">
        A new SG Bulk Purchase quotation request has been submitted. Below is a clean summary of the customer, requested order, and delivery requirements.
    </p>

    <div class="amount-banner">
        <div class="amount-label">Quote Reference</div>
        <div class="amount-value">{{ $bulkRequest->quote_no }}</div>
        <div class="amount-meta">
            Mode: {{ ucfirst($bulkRequest->request_mode) }} &middot;
            Category: {{ $bulkRequest->bulk_order_type }} &middot;
            Turnaround: {{ $bulkRequest->quote_turnaround }}
        </div>
    </div>

    <div class="section-title">Customer</div>
    <div class="info-card">
        <table>
            <tr>
                <td class="label">Customer Name:</td>
                <td class="value">{{ $bulkRequest->customer_name }}</td>
            </tr>
            <tr>
                <td class="label">Organisation / Hall:</td>
                <td class="value">{{ $bulkRequest->organisation_name ?: 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Category:</td>
                <td class="value">{{ $bulkRequest->bulk_order_type }}</td>
            </tr>
            <tr>
                <td class="label">Phone / WhatsApp:</td>
                <td class="value">{{ $bulkRequest->customer_phone }}</td>
            </tr>
            <tr>
                <td class="label">Email:</td>
                <td class="value">{{ $bulkRequest->customer_email }}</td>
            </tr>
            @if(!empty($bulkRequest->estimated_value_tier))
            <tr>
                <td class="label">Estimated Value Tier:</td>
                <td class="value">{{ $bulkRequest->estimated_value_tier }}</td>
            </tr>
            @endif
        </table>
    </div>

    @if($bulkRequest->request_mode === 'event')
        <div class="section-title">Order (Event Package Brief)</div>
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
        <div class="section-title">Order (Requested Products &amp; Quantities)</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Brand / Pref</th>
                    <th class="num">Qty &amp; Unit</th>
                    <th>Range Pref</th>
                    <th>Alt OK</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bulkRequest->items as $item)
                <tr>
                    <td>
                        {{ $item->product_name }}
                        @if(!empty($item->special_instruction))
                            <div style="font-size: 12px; color: #64748b;">Note: {{ $item->special_instruction }}</div>
                        @endif
                    </td>
                    <td>{{ $item->brand_preference ?: '-' }}</td>
                    <td class="num">{{ (int) $item->quantity_needed }} {{ $item->unit }}</td>
                    <td>{{ $item->quantity_range_pref }}</td>
                    <td>{{ $item->allow_alternative ? 'Yes' : 'No' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #64748b;">No product lines attached.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <div class="section-title">Delivery</div>
    <div class="info-card">
        <table>
            <tr>
                <td class="label">Preferred Date:</td>
                <td class="value">{{ $bulkRequest->preferred_delivery_date?->format('d F Y') ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Location:</td>
                <td class="value">{{ $bulkRequest->delivery_location }}</td>
            </tr>
            <tr>
                <td class="label">Delivery Method:</td>
                <td class="value">{{ $bulkRequest->delivery_method }}</td>
            </tr>
            @if(!empty($bulkRequest->delivery_instructions))
            <tr>
                <td class="label">Instructions:</td>
                <td class="value">{{ $bulkRequest->delivery_instructions }}</td>
            </tr>
            @endif
        </table>
    </div>

    <div class="cta-wrap">
        <a href="{{ route('admin.bulk.orders.show', $bulkRequest->id) }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
            Review &amp; Prepare Quotation
        </a>
    </div>
@endsection
