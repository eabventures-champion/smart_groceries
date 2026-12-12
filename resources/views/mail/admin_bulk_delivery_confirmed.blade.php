@extends('mail.layout')

@section('title', 'Bulk Delivery Confirmed — ' . $bulkRequest->quote_no)
@section('header_badge', 'Delivery Confirmed')
@section('header_title', 'Customer Confirmed Bulk Delivery')
@section('header_subtitle', $bulkRequest->quote_no . ' marked Delivered by ' . ($bulkRequest->organisation_name ?: $bulkRequest->customer_name) . ' with a ' . ((int) ($bulkRequest->delivery_rating ?? 5)) . '/5 rating')

@section('content')
    @php
        $rating = max(1, min(5, (int) ($bulkRequest->delivery_rating ?? 5)));
        $stars = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
    @endphp

    <p class="greeting">Hello Admin,</p>
    <p class="lead-text">
        The customer for bulk quotation <strong>{{ $bulkRequest->quote_no }}</strong> has confirmed that their order has been <strong>Delivered</strong> and submitted a rating and review below.
    </p>

    <div class="amount-banner">
        <div class="amount-label">Customer Rating ({{ $bulkRequest->quote_no }})</div>
        <div class="amount-value" style="color: #d97706; letter-spacing: 2px;">{{ $stars }} ({{ $rating }} / 5)</div>
        <div class="amount-meta">
            Order Total: GH&#8373; {{ number_format((float) ($bulkRequest->quoted_total ?? 0), 2) }} &middot;
            Confirmed: {{ $bulkRequest->delivered_at?->format('d F Y, h:i A') ?? now()->format('d F Y, h:i A') }}
        </div>
    </div>

    <div class="section-title">Customer Review &amp; Feedback</div>
    <div class="info-card" style="background-color: #f0fdf4; border-color: #86efac;">
        <div style="font-size: 14.5px; line-height: 1.65; color: #064e3b; white-space: pre-line;">
            "{{ $bulkRequest->delivery_feedback }}"
        </div>
        <div style="margin-top: 8px; font-size: 12px; color: #15803d; font-weight: 700;">
            &mdash; {{ $bulkRequest->customer_name }}{{ $bulkRequest->organisation_name ? ' (' . $bulkRequest->organisation_name . ')' : '' }}
        </div>
    </div>

    <div class="section-title">Customer &amp; Order Details</div>
    <div class="info-card">
        <table>
            <tr>
                <td class="label">Quote Reference:</td>
                <td class="value">{{ $bulkRequest->quote_no }}</td>
            </tr>
            <tr>
                <td class="label">Customer Name:</td>
                <td class="value">{{ $bulkRequest->customer_name }}</td>
            </tr>
            @if(!empty($bulkRequest->organisation_name))
            <tr>
                <td class="label">Organisation / Group:</td>
                <td class="value">{{ $bulkRequest->organisation_name }}</td>
            </tr>
            @endif
            <tr>
                <td class="label">Phone / WhatsApp:</td>
                <td class="value">{{ $bulkRequest->customer_phone }}</td>
            </tr>
            <tr>
                <td class="label">Email:</td>
                <td class="value">{{ $bulkRequest->customer_email }}</td>
            </tr>
            <tr>
                <td class="label">Delivery Location:</td>
                <td class="value">{{ $bulkRequest->delivery_location }} ({{ $bulkRequest->delivery_method }})</td>
            </tr>
        </table>
    </div>

    <div class="cta-wrap">
        <a href="{{ route('admin.bulk.orders.show', $bulkRequest->id) }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
            View Bulk Order &amp; Feedback
        </a>
    </div>
@endsection
