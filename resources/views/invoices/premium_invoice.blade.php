<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->invoice_no }}</title>
    <style>
        @page {
            margin: 22px 26px;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            line-height: 1.45;
            color: #1e293b;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }
        table {
            border-collapse: collapse;
        }
        .header-banner {
            width: 100%;
            background-color: #270d0d;
            color: #ffffff;
            border-bottom: 4px solid #3bb77e;
        }
        .header-banner td {
            padding: 18px 20px;
            vertical-align: middle;
        }
        .brand-name {
            font-size: 18px;
            font-weight: bold;
            color: #ffffff;
            margin: 0;
            line-height: 1.2;
        }
        .brand-tagline {
            font-size: 10px;
            color: #a7f3d0;
            margin-top: 3px;
            letter-spacing: 0.3px;
        }
        .contact-line {
            font-size: 9.5px;
            color: #e2e8f0;
            line-height: 1.5;
            text-align: right;
        }
        .title-strip {
            width: 100%;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-top: none;
            margin-bottom: 14px;
        }
        .title-strip td {
            padding: 10px 18px;
            vertical-align: middle;
        }
        .invoice-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            font-weight: bold;
        }
        .invoice-number {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 11px;
            border-radius: 12px;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #ffffff;
        }
        .info-grid {
            width: 100%;
            margin-bottom: 14px;
        }
        .info-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px 14px;
            vertical-align: top;
        }
        .card-heading {
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #15803d;
            border-bottom: 1px solid #dcfce7;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }
        .meta-row {
            margin-bottom: 3px;
            font-size: 10.5px;
            color: #334155;
        }
        .meta-key {
            color: #64748b;
            font-weight: bold;
        }
        .section-heading {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #0f172a;
            margin: 4px 0 8px;
        }
        .items-table {
            width: 100%;
            border: 1px solid #e2e8f0;
            margin-bottom: 14px;
        }
        .items-table thead th {
            background-color: #166534;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 8px 10px;
            text-align: left;
            border-bottom: 2px solid #14532d;
        }
        .items-table tbody td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
            font-size: 10.5px;
        }
        .items-table tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .items-table .num {
            text-align: right;
            white-space: nowrap;
        }
        .items-table .center {
            text-align: center;
            white-space: nowrap;
        }
        .item-name {
            font-weight: bold;
            color: #0f172a;
            font-size: 11px;
        }
        .item-sub {
            font-size: 9px;
            color: #64748b;
            margin-top: 2px;
        }
        .summary-grid {
            width: 100%;
            page-break-inside: avoid;
        }
        .notes-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-left: 3px solid #3bb77e;
            padding: 10px 12px;
            font-size: 10px;
            color: #166534;
            margin-bottom: 12px;
        }
        .totals-box {
            width: 100%;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }
        .totals-box td {
            padding: 7px 12px;
            font-size: 10.5px;
            border-bottom: 1px solid #e2e8f0;
        }
        .totals-box td.lbl {
            color: #475569;
            font-weight: bold;
        }
        .totals-box td.val {
            text-align: right;
            color: #0f172a;
            font-weight: bold;
            white-space: nowrap;
        }
        .totals-box tr.grand-row td {
            background-color: #ecfdf5;
            color: #047857;
            font-size: 13px;
            font-weight: bold;
            border-bottom: none;
            border-top: 2px solid #3bb77e;
            padding: 10px 12px;
        }
        .signature-wrap {
            margin-top: 14px;
            font-size: 10px;
            color: #475569;
        }
        .signature-line {
            width: 190px;
            border-top: 1px solid #94a3b8;
            padding-top: 4px;
            margin-top: 22px;
            font-weight: bold;
            color: #15803d;
            font-size: 9.5px;
        }
        .footer-bar {
            width: 100%;
            margin-top: 16px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9.5px;
            color: #64748b;
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    @php
        $siteSetting = \App\Models\SiteSetting::cached();
        $supportEmail = !empty($siteSetting?->email) ? $siteSetting->email : 'support@smartgroceries.org';
        $supportPhone = !empty($siteSetting?->support_phone) ? $siteSetting->support_phone : '0548795583 / 0555700931';
        $companyAddress = !empty($siteSetting?->company_address) ? $siteSetting->company_address : 'Accra, Ghana';

        $logoPath = public_path('front/assets/imgs/theme/smart_5.png');
        $hasLogo = is_file($logoPath);

        $statusRaw = strtolower(trim((string) ($order->status ?? 'pending')));
        $statusColor = match ($statusRaw) {
            'delivered' => '#16a34a',
            'delivering', 'shipped' => '#0284c7',
            'processing', 'confirmed' => '#2563eb',
            'queued' => '#d97706',
            'cancelled', 'canceled' => '#dc2626',
            default => '#64748b',
        };

        $reg = $order->region->region_name ?? '';
        $dis = $order->district->district_name ?? '';
        $place = $order->delivery_place_name ?? '';
        $streetAddress = trim((string) ($order->adress ?? ''));

        $itemsSubtotal = 0.0;
        foreach ($orderItem as $calcItem) {
            $itemsSubtotal += (float) ($calcItem->price ?? 0) * (int) ($calcItem->qty ?? 1);
        }
        $itemsSubtotal = round($itemsSubtotal, 2);
        $orderTotal = round((float) ($order->amount ?? 0), 2);
        $feeDiff = round($orderTotal - $itemsSubtotal, 2);

        $estDeliveryFormatted = !empty($order->estimated_delivery_date)
            ? \Carbon\Carbon::parse($order->estimated_delivery_date)->format('d F Y')
            : null;
        $deliveredFormatted = !empty($order->delivered_date)
            ? \Carbon\Carbon::parse($order->delivered_date)->format('d F Y, h:i A')
            : null;
    @endphp

    <!-- Brand Header -->
    <table class="header-banner" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 60%;">
                <table cellpadding="0" cellspacing="0">
                    <tr>
                        @if($hasLogo)
                        <td style="padding: 0 12px 0 0; width: 48px; vertical-align: middle;">
                            <div style="background-color: #ffffff; border-radius: 8px; padding: 4px; width: 42px; height: 42px; text-align: center;">
                                <img src="{{ $logoPath }}" alt="Smart Groceries" style="width: 34px; height: 34px;">
                            </div>
                        </td>
                        @endif
                        <td style="padding: 0; vertical-align: middle;">
                            <div class="brand-name">Smart Groceries &amp; Delivery</div>
                            <div class="brand-tagline">Campus Groceries &bull; Fast Doorstep Delivery</div>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 40%;" align="right">
                <div class="contact-line">
                    <strong>Email:</strong> {{ $supportEmail }}<br>
                    <strong>Hotline:</strong> {{ $supportPhone }}<br>
                    <strong>Location:</strong> {{ $companyAddress }}
                </div>
            </td>
        </tr>
    </table>

    <!-- Invoice Number & Status Strip -->
    <table class="title-strip" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 60%;">
                <div class="invoice-label">Official Campus Grocery Receipt</div>
                <div class="invoice-number">Invoice #{{ $order->invoice_no }}</div>
            </td>
            <td style="width: 40%; text-align: right;">
                <span class="invoice-label" style="display: block; margin-bottom: 4px;">Order Status</span>
                <span class="status-badge" style="background-color: {{ $statusColor }};">{{ ucfirst($statusRaw) }}</span>
            </td>
        </tr>
    </table>

    <!-- Delivery & Order Metadata Cards -->
    <table class="info-grid" cellpadding="0" cellspacing="0">
        <tr>
            <td class="info-card" style="width: 49%;">
                <div class="card-heading">Campus Delivery To</div>
                <div class="meta-row"><span class="meta-key">Customer:</span> {{ $order->name }}</div>
                <div class="meta-row"><span class="meta-key">Email:</span> {{ $order->email }}</div>
                <div class="meta-row"><span class="meta-key">Phone:</span> {{ $order->phone ?: 'N/A' }}</div>
                @if($dis !== '')
                    <div class="meta-row"><span class="meta-key">Campus / District:</span> {{ $dis }}</div>
                @endif
                @if($place !== '' && $place !== 'N/A')
                    <div class="meta-row"><span class="meta-key">Hall / Location:</span> {{ $place }}</div>
                @endif
                @if($reg !== '')
                    <div class="meta-row"><span class="meta-key">Region:</span> {{ $reg }}</div>
                @endif
                @if($streetAddress !== '' && strtoupper($streetAddress) !== 'N/A')
                    <div class="meta-row"><span class="meta-key">Room / Address:</span> {{ $streetAddress }}</div>
                @endif
            </td>
            <td style="width: 2%;"></td>
            <td class="info-card" style="width: 49%;">
                <div class="card-heading">Order &amp; Payment Details</div>
                <div class="meta-row"><span class="meta-key">Order Date:</span> {{ $order->order_date ?: ($order->created_at ? $order->created_at->format('d F Y') : 'N/A') }}</div>
                @if($estDeliveryFormatted)
                    <div class="meta-row"><span class="meta-key">Est. Delivery:</span> {{ $estDeliveryFormatted }}</div>
                @endif
                @if($deliveredFormatted)
                    <div class="meta-row"><span class="meta-key">Delivered On:</span> {{ $deliveredFormatted }}</div>
                @endif
                <div class="meta-row"><span class="meta-key">Payment Method:</span> {{ $order->payment_method ?: ($order->payment_type ?: 'Mobile money') }}</div>
                @if(!empty($order->transaction_id))
                    <div class="meta-row"><span class="meta-key">Transaction Ref:</span> {{ $order->transaction_id }}</div>
                @endif
                <div class="meta-row"><span class="meta-key">Currency:</span> {{ strtoupper((string) ($order->currency ?: 'GHS')) }}</div>
            </td>
        </tr>
    </table>

    <!-- Grocery Items Table -->
    <div class="section-heading">Grocery Items ({{ count($orderItem) }})</div>
    <table class="items-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th class="center" style="width: 28px;">#</th>
                <th style="width: 44px;">Item</th>
                <th>Product Description</th>
                <th class="center" style="width: 46px;">Qty</th>
                <th class="num" style="width: 82px;">Unit Price</th>
                <th class="num" style="width: 88px;">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orderItem as $idx => $item)
                @php
                    $product = $item->product;
                    $thumbRel = $product?->product_thumbnail ?: 'back/assets/images/admin/no_image.jpg';
                    $thumbPath = public_path($thumbRel);
                    $hasThumb = is_file($thumbPath);

                    $details = [];
                    if (!empty($item->size)) {
                        $details[] = 'Pack/Size: ' . $item->size;
                    }
                    if (!empty($item->color) && strtolower((string) $item->color) !== 'standard') {
                        $details[] = 'Variant: ' . $item->color;
                    }
                    if (!empty($product?->product_code)) {
                        $details[] = 'SKU: ' . $product->product_code;
                    }
                    $vendorName = ($item->vendor_id && $product?->vendor?->name) ? $product->vendor->name : 'Smart Groceries';
                    $details[] = 'Source: ' . $vendorName;

                    $unitPrice = (float) ($item->price ?? 0);
                    $qty = (int) ($item->qty ?? 1);
                    $lineTotal = round($unitPrice * $qty, 2);
                @endphp
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td class="center">
                        @if($hasThumb)
                            <img src="{{ $thumbPath }}" alt="" style="width: 34px; height: 34px; border-radius: 4px; border: 1px solid #e2e8f0;">
                        @else
                            <div style="width: 34px; height: 34px; border-radius: 4px; background-color: #f1f5f9; border: 1px solid #e2e8f0;"></div>
                        @endif
                    </td>
                    <td>
                        <div class="item-name">{{ $product?->product_name ?? ('Product #' . $item->product_id) }}</div>
                        <div class="item-sub">{{ implode('  |  ', $details) }}</div>
                    </td>
                    <td class="center"><strong>{{ $qty }}</strong></td>
                    <td class="num">GH&#8373; {{ number_format($unitPrice, 2) }}</td>
                    <td class="num"><strong>GH&#8373; {{ number_format($lineTotal, 2) }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center" style="color: #64748b; padding: 14px;">No items recorded on this order.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Summary & Signature -->
    <table class="summary-grid" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 55%; vertical-align: top; padding-right: 16px;">
                @if(!empty($order->notes))
                    <div class="notes-box">
                        <strong>Delivery Note:</strong> {{ $order->notes }}
                    </div>
                @endif
                <div class="notes-box" style="background-color: #f8fafc; border-color: #cbd5e1; border-left-color: #270d0d; color: #334155;">
                    <strong>Campus Freshness Guarantee:</strong> Thank you for ordering with Smart Groceries. For assistance with this delivery, contact us at <strong>{{ $supportPhone }}</strong> or <strong>{{ $supportEmail }}</strong>.
                </div>
                <div class="signature-wrap">
                    <div class="signature-line">Authorized Dispatch &mdash; Smart Groceries</div>
                </div>
            </td>
            <td style="width: 45%; vertical-align: top;">
                <table class="totals-box" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="lbl">Items Subtotal</td>
                        <td class="val">GH&#8373; {{ number_format($itemsSubtotal, 2) }}</td>
                    </tr>
                    <tr>
                        @if($feeDiff > 0)
                            <td class="lbl">Campus Delivery Fee</td>
                            <td class="val">GH&#8373; {{ number_format($feeDiff, 2) }}</td>
                        @elseif($feeDiff < 0)
                            <td class="lbl">Discount Applied</td>
                            <td class="val" style="color: #16a34a;">-GH&#8373; {{ number_format(abs($feeDiff), 2) }}</td>
                        @else
                            <td class="lbl">Campus Delivery Fee</td>
                            <td class="val" style="color: #16a34a;">Included</td>
                        @endif
                    </tr>
                    <tr class="grand-row">
                        <td>Total Paid</td>
                        <td style="text-align: right; white-space: nowrap;">GH&#8373; {{ number_format($orderTotal, 2) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer-bar">
        Thank you for making Smart Groceries your campus grocery partner!<br>
        &copy; {{ date('Y') }} Smart Groceries &amp; Delivery. All rights reserved.
    </div>
</body>
</html>
