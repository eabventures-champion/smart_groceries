@extends('mail.layout')

@section('title', 'Low Stock Alert - ' . $product->product_name)
@section('accent_color', '#dc2626')
@section('header_badge', 'Low Stock Alert')
@section('header_title', 'Inventory Replenishment Needed')
@section('header_subtitle', $product->product_name . ' has fallen to ' . $stock . ' units')

@section('content')
    <p class="greeting">Hello Admin,</p>
    <p class="lead-text">
        This is an automated alert to notify you that the following product has reached or fallen below the minimum safety stock level of <strong>10 units</strong>:
    </p>

    <div class="info-card" style="border-left: 4px solid #dc2626;">
        <table>
            <tr>
                <td class="label">Product Name:</td>
                <td class="value">{{ $product->product_name }}</td>
            </tr>
            <tr>
                <td class="label">Category:</td>
                <td class="value">{{ $product->category?->category_name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Current Stock:</td>
                <td class="value" style="color: #dc2626;">{{ $stock }} units</td>
            </tr>
            <tr>
                <td class="label">Product SKU:</td>
                <td class="value">{{ $product->product_code ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <p style="margin: 0; font-size: 14px; color: #475569;">
        Please log in to the admin panel to update the stock or place a refill order as soon as possible.
    </p>

    <div class="cta-wrap">
        <a href="{{ url('/admin/dashboard') }}" class="btn-danger" style="display: inline-block; background-color: #dc2626; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
            Go to Admin Dashboard
        </a>
    </div>
@endsection
