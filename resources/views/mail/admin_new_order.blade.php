@extends('mail.layout')

@section('title', 'New Order Alert - #' . $order->invoice_no)
@section('header_badge', 'Admin Order Alert')
@section('header_title', 'New Order Received')
@section('header_subtitle', 'Invoice #' . $order->invoice_no . ' has been placed and paid for')

@section('content')
    <p class="greeting">Hello Admin,</p>
    <p class="lead-text">
        A new order has been placed and paid for on Smart Groceries. Below is a summary of the order and payment details.
    </p>

    <div class="amount-banner">
        <div class="amount-label">Amount Paid</div>
        <div class="amount-value">GH&#8373; {{ number_format((float) $order->amount, 2) }}</div>
        <div class="amount-meta">
            Currency: {{ strtoupper((string) ($order->currency ?: 'GHS')) }} &middot;
            Payment Method: {{ $order->payment_method ?: ($order->payment_type ?: 'Mobile money') }}
        </div>
    </div>

    <div class="section-title">Order Information</div>
    <div class="info-card">
        <table>
            <tr>
                <td class="label">Invoice No:</td>
                <td class="value">{{ $order->invoice_no }}</td>
            </tr>
            <tr>
                <td class="label">Order / Ref No:</td>
                <td class="value">{{ $order->order_number ?: ($order->transaction_id ?: 'N/A') }}</td>
            </tr>
            <tr>
                <td class="label">Order Date:</td>
                <td class="value">{{ $order->order_date ?: ($order->created_at ? $order->created_at->format('d F Y') : 'N/A') }}</td>
            </tr>
            <tr>
                <td class="label">Status:</td>
                <td class="value">{{ ucfirst((string) $order->status) }}</td>
            </tr>
            <tr>
                <td class="label">Payment Method:</td>
                <td class="value">{{ $order->payment_method ?: ($order->payment_type ?: 'N/A') }}</td>
            </tr>
            <tr>
                <td class="label">Estimated Delivery:</td>
                <td class="value">{{ $order->estimated_delivery_date ? \Carbon\Carbon::parse($order->estimated_delivery_date)->format('d F Y') : 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <div class="section-title">Customer &amp; Delivery Information</div>
    <div class="info-card">
        <table>
            <tr>
                <td class="label">Customer Name:</td>
                <td class="value">{{ $order->name }}</td>
            </tr>
            <tr>
                <td class="label">Email:</td>
                <td class="value">{{ $order->email }}</td>
            </tr>
            <tr>
                <td class="label">Phone:</td>
                <td class="value">{{ $order->phone ?: 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Region:</td>
                <td class="value">{{ $order->region?->region_name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Institution / District:</td>
                <td class="value">{{ $order->district?->district_name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Hall / Location:</td>
                <td class="value">{{ $order->delivery_place_name }}</td>
            </tr>
            <tr>
                <td class="label">Address:</td>
                <td class="value">{{ $order->adress ?: 'N/A' }}</td>
            </tr>
            @if(!empty($order->notes))
            <tr>
                <td class="label">Notes:</td>
                <td class="value">{{ $order->notes }}</td>
            </tr>
            @endif
        </table>
    </div>

    <div class="section-title">Ordered Items</div>
    <table class="items-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Size</th>
                <th class="num">Qty</th>
                <th class="num">Unit Price</th>
                <th class="num">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($order->orderItems as $item)
            <tr>
                <td>{{ $item->product?->product_name ?? ('Product #' . $item->product_id) }}</td>
                <td>{{ $item->size ?: '-' }}</td>
                <td class="num">{{ (int) $item->qty }}</td>
                <td class="num">GH&#8373; {{ number_format((float) $item->price, 2) }}</td>
                <td class="num">GH&#8373; {{ number_format((float) $item->price * (int) $item->qty, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #64748b;">No items recorded on this order.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td class="label">Subtotal:</td>
            <td class="value">GH&#8373; {{ number_format((float) $subtotal, 2) }}</td>
        </tr>
        <tr>
            <td class="label">Delivery Fee:</td>
            <td class="value">GH&#8373; {{ number_format((float) $deliveryFee, 2) }}</td>
        </tr>
        <tr class="grand-total">
            <td class="label">Total Amount Paid:</td>
            <td class="value">GH&#8373; {{ number_format((float) $order->amount, 2) }}</td>
        </tr>
    </table>

    <div class="cta-wrap">
        <a href="{{ route('admin.order.details', $order->id) }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
            View Order Details
        </a>
    </div>
@endsection
