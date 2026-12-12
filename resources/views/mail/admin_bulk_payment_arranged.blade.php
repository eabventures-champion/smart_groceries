@extends('mail.layout')

@section('title', 'Bulk Payment Arrangement — ' . $bulkRequest->quote_no)
@section('header_badge', 'Payment Arrangement')
@section('header_title', 'Customer Ready to Make Payment')
@section('header_subtitle', $bulkRequest->quote_no . ' confirmed by ' . ($bulkRequest->organisation_name ?: $bulkRequest->customer_name) . ' — payment status set to Arranged')

@section('content')
    @php
        $acceptedOptions = $bulkRequest->quoteOptions->where('is_selected', true);
        if ($acceptedOptions->isEmpty()) {
            $acceptedOptions = $bulkRequest->quoteOptions;
        }
    @endphp

    <p class="greeting">Hello Admin,</p>
    <p class="lead-text">
        The customer for bulk quotation <strong>{{ $bulkRequest->quote_no }}</strong> has confirmed their quotation with <strong>Payment Status: Arranged</strong>, indicating they are ready to proceed with payment. Please reach out or finalize payment verification and move the order into processing once confirmed.
    </p>

    <div class="amount-banner">
        <div class="amount-label">Accepted Quotation Total ({{ $bulkRequest->quote_no }})</div>
        <div class="amount-value">GH&#8373; {{ number_format((float) ($bulkRequest->quoted_total ?? 0), 2) }}</div>
        <div class="amount-meta">
            Subtotal: GH&#8373; {{ number_format((float) ($bulkRequest->quoted_subtotal ?? 0), 2) }} &middot;
            Delivery Fee: GH&#8373; {{ number_format((float) ($bulkRequest->delivery_fee ?? 0), 2) }} &middot;
            Payment Status: {{ ucfirst((string) $bulkRequest->payment_status) }}
        </div>
    </div>

    <div class="section-title">Customer &amp; Delivery Contact</div>
    <div class="info-card">
        <table>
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
                <td class="label">Delivery Date:</td>
                <td class="value">{{ $bulkRequest->preferred_delivery_date?->format('d F Y') ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Delivery Location:</td>
                <td class="value">{{ $bulkRequest->delivery_location }} ({{ $bulkRequest->delivery_method }})</td>
            </tr>
        </table>
    </div>

    @if($acceptedOptions->isNotEmpty())
        <div class="section-title">Selected Quotation Options</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product / Item</th>
                    <th>Option</th>
                    <th class="num">Qty &amp; Unit</th>
                    <th class="num">Unit Price</th>
                    <th class="num">Line Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($acceptedOptions as $opt)
                    <tr>
                        <td>
                            {{ $opt->item_label }}
                            @if(!empty($opt->option_title))
                                <div style="font-size: 12px; color: #64748b;">{{ $opt->option_title }}</div>
                            @endif
                        </td>
                        <td>Option {{ $opt->option_code }}</td>
                        <td class="num">{{ (int) $opt->quantity }} {{ $opt->unit }}</td>
                        <td class="num">GH&#8373; {{ number_format((float) $opt->unit_price, 2) }}</td>
                        <td class="num">GH&#8373; {{ number_format((float) $opt->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="cta-wrap">
        <a href="{{ route('admin.bulk.orders.show', $bulkRequest->id) }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
            Open Bulk Request &amp; Confirm Payment
        </a>
    </div>
@endsection
