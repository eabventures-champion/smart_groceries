@extends('mail.layout')

@php
    $customerName = $order?->name ?? ($data['name'] ?? 'Customer');
    $customerEmail = $order?->email ?? ($data['email'] ?? '');
    $invoiceNo = $order?->invoice_no ?? ($data['invoice_no'] ?? '');
    $totalAmount = (float) ($order?->amount ?? ($data['amount'] ?? 0));
@endphp

@section('title', 'Order Confirmation - #' . $invoiceNo)
@section('header_badge', 'Order Confirmed')
@section('header_title', 'Thank You for Your Order!')
@section('header_subtitle', 'Your payment has been confirmed and your order is being prepared')

@section('content')
    <p class="greeting">Hello {{ $customerName }},</p>
    <p class="lead-text">
        We have received your order and confirmed your payment. Below is a summary of your purchase.
    </p>

    <div class="amount-banner">
        <div class="amount-label">Total Amount Paid</div>
        <div class="amount-value">GH&#8373; {{ number_format($totalAmount, 2) }}</div>
    </div>

    <div class="section-title">Order Details</div>
    <div class="info-card">
        <table>
            <tr>
                <td class="label">Invoice No:</td>
                <td class="value">{{ $invoiceNo }}</td>
            </tr>
            @if(!empty($customerEmail))
            <tr>
                <td class="label">Email:</td>
                <td class="value">{{ $customerEmail }}</td>
            </tr>
            @endif
            @if($order)
            <tr>
                <td class="label">Order Date:</td>
                <td class="value">{{ $order->order_date ?: ($order->created_at ? $order->created_at->format('d F Y') : 'N/A') }}</td>
            </tr>
            <tr>
                <td class="label">Payment Method:</td>
                <td class="value">{{ $order->payment_method ?: ($order->payment_type ?: 'Mobile money') }}</td>
            </tr>
            <tr>
                <td class="label">Status:</td>
                <td class="value">{{ ucfirst((string) $order->status) }}</td>
            </tr>
            <tr>
                <td class="label">Estimated Delivery:</td>
                <td class="value">{{ $order->estimated_delivery_date ? \Carbon\Carbon::parse($order->estimated_delivery_date)->format('d F Y') : 'N/A' }}</td>
            </tr>
            @endif
        </table>
    </div>

    @if($order)
    <div class="section-title">Delivery Details</div>
    <div class="info-card">
        <table>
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
        </table>
    </div>
    @endif

    @if($order && $order->orderItems->isNotEmpty())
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
            @foreach($order->orderItems as $item)
            <tr>
                <td>{{ $item->product?->product_name ?? ('Product #' . $item->product_id) }}</td>
                <td>{{ $item->size ?: '-' }}</td>
                <td class="num">{{ (int) $item->qty }}</td>
                <td class="num">GH&#8373; {{ number_format((float) $item->price, 2) }}</td>
                <td class="num">GH&#8373; {{ number_format((float) $item->price * (int) $item->qty, 2) }}</td>
            </tr>
            @endforeach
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
            <td class="value">GH&#8373; {{ number_format($totalAmount, 2) }}</td>
        </tr>
    </table>
    @endif

    <div class="cta-wrap">
        <a href="{{ route('user.order.page') }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
            View My Orders
        </a>
    </div>
@endsection
