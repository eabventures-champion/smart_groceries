@extends('mail.layout')

@section('title', 'SG Bulk Quotation ' . $bulkRequest->quote_no . ' Is Ready')
@section('header_badge', 'SG Bulk Quotation')
@section('header_title', 'Your Bulk Quotation Is Ready')
@section('header_subtitle', 'Quote ' . $bulkRequest->quote_no . ($sentQuotation ? ' (Revision v' . $sentQuotation->version . ')' : '') . ' for ' . ($bulkRequest->organisation_name ?: $bulkRequest->customer_name))

@section('content')
    @php
        $snapshotOptions = $sentQuotation && is_array($sentQuotation->options_snapshot)
            ? $sentQuotation->options_snapshot
            : $bulkRequest->quoteOptions->map(fn ($o) => [
                'item_label' => $o->item_label,
                'option_code' => $o->option_code,
                'option_title' => $o->option_title,
                'quantity' => (int) $o->quantity,
                'unit' => $o->unit,
                'unit_price' => (float) $o->unit_price,
                'line_total' => (float) $o->line_total,
            ])->all();

        $sub = $sentQuotation ? (float) $sentQuotation->quoted_subtotal : (float) ($bulkRequest->quoted_subtotal ?? 0);
        $fee = $sentQuotation ? (float) $sentQuotation->delivery_fee : (float) ($bulkRequest->delivery_fee ?? 0);
        $tot = $sentQuotation ? (float) $sentQuotation->quoted_total : (float) ($bulkRequest->quoted_total ?? 0);
        $custNotes = $sentQuotation ? $sentQuotation->quote_notes_customer : $bulkRequest->quote_notes_customer;
    @endphp

    <p class="greeting">Hello {{ $bulkRequest->customer_name }},</p>
    <p class="lead-text">
        Smart Groceries has prepared your official bulk quotation{{ $sentQuotation ? ' (v' . $sentQuotation->version . ')' : '' }}. Compare the available quantity options below, choose the best option for your group or event, and confirm online or request changes.
    </p>

    <div class="amount-banner">
        <div class="amount-label">Quoted Total ({{ $bulkRequest->quote_no }}{{ $sentQuotation ? ' • v' . $sentQuotation->version : '' }})</div>
        <div class="amount-value">GH&#8373; {{ number_format($tot, 2) }}</div>
        <div class="amount-meta">
            Subtotal: GH&#8373; {{ number_format($sub, 2) }} &middot;
            Delivery Fee: GH&#8373; {{ number_format($fee, 2) }}
        </div>
    </div>

    @if(!empty($custNotes))
        <div class="info-card" style="border-left: 4px solid #3bb77e; background-color: #f0fdf4;">
            <strong style="color: #15803d;">Note from Smart Groceries:</strong><br>
            <span>{{ $custNotes }}</span>
        </div>
    @endif

    <div class="section-title">Quotation Options</div>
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
            @forelse($snapshotOptions as $opt)
                <tr>
                    <td>
                        {{ $opt['item_label'] ?? '' }}
                        @if(!empty($opt['option_title']))
                            <div style="font-size: 12px; color: #64748b;">{{ $opt['option_title'] }}</div>
                        @endif
                    </td>
                    <td>Option {{ $opt['option_code'] ?? 'A' }}</td>
                    <td class="num">{{ (int) ($opt['quantity'] ?? 1) }} {{ $opt['unit'] ?? '' }}</td>
                    <td class="num">GH&#8373; {{ number_format((float) ($opt['unit_price'] ?? 0), 2) }}</td>
                    <td class="num">GH&#8373; {{ number_format((float) ($opt['line_total'] ?? 0), 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #64748b;">No itemized options listed.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td class="label">Selected Subtotal:</td>
            <td class="value">GH&#8373; {{ number_format($sub, 2) }}</td>
        </tr>
        <tr>
            <td class="label">Delivery Fee:</td>
            <td class="value">GH&#8373; {{ number_format($fee, 2) }}</td>
        </tr>
        <tr class="grand-total">
            <td class="label">Quoted Total:</td>
            <td class="value">GH&#8373; {{ number_format($tot, 2) }}</td>
        </tr>
    </table>

    <p class="lead-text" style="margin-top: 18px;">
        Click below to view your interactive quotation, compare Options A–D, request adjustments, or confirm and pay via Paystack.
    </p>

    <div class="cta-wrap">
        <a href="{{ route('bulk.order.quote.show', $bulkRequest->quote_no) }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
            Review &amp; Accept Quote {{ $bulkRequest->quote_no }}
        </a>
    </div>
@endsection
