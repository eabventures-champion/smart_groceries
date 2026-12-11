@extends('front.master')
@section('title')
    Terms &amp; Conditions — Smart Groceries &amp; Delivery
@endsection
@section('content')
@php
    try {
        $deliveryDaysFormatted = \App\Models\SiteSetting::getDeliveryDaysFormatted();
        $cutoffTimeFormatted = \App\Models\SiteSetting::getCutoffTimeFormatted();
    } catch (\Throwable $e) {
        $deliveryDaysFormatted = 'Scheduled Days';
        $cutoffTimeFormatted = '11:00 AM';
    }

    $contactEmail = !empty($setting->email ?? null) ? trim((string) $setting->email) : 'info@smartgroceries.org';
    $supportRaw = (string) ($setting->support_phone ?? '');
    $supportFirst = trim(explode('/', $supportRaw)[0] ?? '');
    $supportTel = preg_replace('/[^0-9+]/', '', $supportFirst);
    $supplyRaw = (string) ($setting->phone_one ?? '');
    $supplyFirst = trim(explode('/', $supplyRaw)[0] ?? '');
    $supplyTel = preg_replace('/[^0-9+]/', '', $supplyFirst);
@endphp

<div class="sg-legal-page">
    <div class="container">
        <div class="sg-legal-wrap">

            <header class="sg-legal-header">
                <nav class="sg-legal-bc" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <span>/</span>
                    <span>Terms &amp; Conditions</span>
                </nav>
                <h1>Terms &amp; Conditions</h1>
                <p class="sg-legal-meta">
                    Smart Groceries &amp; Delivery &bull; Transparent Policies for Students &amp; Campus Customers
                </p>
            </header>

            <div class="sg-legal-card">
                <section class="sg-legal-sec">
                    <h2>1. Introduction</h2>
                    <p>
                        Welcome to Smart Groceries &amp; Delivery. By accessing our website and placing an order, you agree to these Terms and Conditions. Please review them carefully so you know how payments, scheduled deliveries, cancellations, and refunds work.
                    </p>
                </section>

                <section class="sg-legal-sec">
                    <h2>2. Eligibility &amp; Service Coverage</h2>
                    <p>
                        Our services are available to students, staff, and residents across supported university campuses, halls of residence, hostels, and delivery locations listed at checkout.
                    </p>
                </section>

                <section class="sg-legal-sec">
                    <h2>3. Orders &amp; Payments</h2>
                    <ul>
                        <li>All orders must be placed directly through the Smart Groceries website.</li>
                        <li>Accepted payment methods via our official <strong>Paystack</strong> checkout include <strong>MTN MoMo</strong>, <strong>Telecel Cash</strong>, <strong>AT Money</strong>, and <strong>Visa / Mastercard</strong>.</li>
                        <li>Orders are confirmed automatically upon verified Paystack payment, and an official email confirmation plus downloadable PDF receipt are generated immediately.</li>
                        <li>Smart Groceries never asks customers to transfer funds to personal mobile money accounts.</li>
                    </ul>
                </section>

                <section class="sg-legal-sec">
                    <h2>4. Delivery Schedule &amp; Cutoff</h2>
                    <ul>
                        <li>Deliveries are made directly to your selected campus hall, hostel, or delivery location.</li>
                        <li>Scheduled delivery runs take place on <strong>{{ $deliveryDaysFormatted }}</strong> with a <strong>{{ $cutoffTimeFormatted }}</strong> cutoff time.</li>
                        <li>Orders confirmed before <strong>{{ $cutoffTimeFormatted }}</strong> on a delivery day are scheduled for same-day delivery; orders placed after cutoff or on non-delivery days are queued for the next delivery day.</li>
                        <li>You can monitor your order status on the <a href="{{ route('user.track.order') }}">Track Order</a> page and confirm receipt in your dashboard upon delivery.</li>
                    </ul>
                </section>

                <section class="sg-legal-sec" id="refund-policy">
                    <h2>5. Cancellation, Returns &amp; Refund Policy</h2>
                    <ul>
                        <li>Orders may be canceled before dispatch (within 12 hours of placing the order, prior to delivery processing) for a full refund.</li>
                        <li>If an ordered item is unavailable at fulfillment, we will contact you promptly to arrange a substitution of equal value or issue a full Mobile Money refund for that item.</li>
                        <li>If an item arrives damaged, expired, or missing from your package, report it immediately via your account (<a href="{{ auth()->check() ? route('user.complaints') : route('login') }}">Complaints &amp; Suggestions</a> or <a href="{{ auth()->check() ? route('return.order.page') : route('login') }}">Order Returns</a>) or contact support for a fast replacement or Mobile Money refund.</li>
                    </ul>
                </section>

                <section class="sg-legal-sec">
                    <h2>6. User Accounts</h2>
                    <ul>
                        <li>You are responsible for maintaining the confidentiality of your account credentials and accurate delivery contact details.</li>
                        <li>We reserve the right to suspend or terminate accounts involved in fraudulent or abusive activity.</li>
                    </ul>
                </section>

                <section class="sg-legal-sec">
                    <h2>7. Prohibited Activities</h2>
                    <p>Users may not:</p>
                    <ul>
                        <li>Submit false, fraudulent, or malicious orders.</li>
                        <li>Use the website for unlawful activities.</li>
                        <li>Interfere with or attempt to disrupt the website&rsquo;s functionality or security.</li>
                    </ul>
                </section>

                <section class="sg-legal-sec">
                    <h2>8. Limitation of Liability</h2>
                    <p>Smart Groceries is not liable for:</p>
                    <ul>
                        <li>Delays caused by events beyond our reasonable control (such as extreme weather or campus access restrictions), though we will communicate promptly and reschedule or refund as needed.</li>
                        <li>Losses resulting from unauthorized use or sharing of your account credentials.</li>
                    </ul>
                </section>

                <section class="sg-legal-sec">
                    <h2>9. Modifications to Terms</h2>
                    <p>
                        We may update these Terms &amp; Conditions from time to time. Updated terms take effect when published on this page.
                    </p>
                </section>

                <section class="sg-legal-sec">
                    <h2>10. Contact Information</h2>
                    <p>For inquiries, order verification, or refund assistance, contact our team directly:</p>
                    <ul>
                        <li>Email: <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></li>
                        @if($supportRaw !== '')
                            <li>
                                Support Line:
                                @if($supportTel)
                                    <a href="tel:{{ $supportTel }}">{{ $supportRaw }}</a>
                                @else
                                    {{ $supportRaw }}
                                @endif
                            </li>
                        @endif
                        @if($supplyRaw !== '')
                            <li>
                                Supplies / Inquiries:
                                @if($supplyTel)
                                    <a href="tel:{{ $supplyTel }}">{{ $supplyRaw }}</a>
                                @else
                                    {{ $supplyRaw }}
                                @endif
                            </li>
                        @endif
                    </ul>
                </section>
            </div>

        </div>
    </div>
</div>

<style>
    .sg-legal-page {
        padding: 30px 0 70px;
        background: #f8fafc;
        font-family: 'Inter', sans-serif;
    }
    .sg-legal-wrap {
        max-width: 860px;
        margin: 0 auto;
    }
    .sg-legal-header {
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 1px solid #dbe4ee;
        border-radius: 20px;
        padding: 26px 30px;
        margin-bottom: 22px;
    }
    .sg-legal-bc {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 8px;
    }
    .sg-legal-bc a {
        color: #3bb77e !important;
        text-decoration: none !important;
    }
    .sg-legal-header h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 30px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 6px;
    }
    .sg-legal-meta {
        font-size: 13.5px;
        color: #64748b;
        margin: 0;
    }
    .sg-legal-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 20px;
        padding: 28px 32px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.03);
    }
    .sg-legal-sec {
        padding-bottom: 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid #f1f5f9;
    }
    .sg-legal-sec:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: none;
    }
    .sg-legal-sec h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 18px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 8px;
    }
    .sg-legal-sec p,
    .sg-legal-sec li {
        font-size: 14px;
        line-height: 1.65;
        color: #475569;
    }
    .sg-legal-sec ul {
        margin: 6px 0 0;
        padding-left: 20px;
    }
    .sg-legal-sec li {
        margin-bottom: 6px;
    }
    .sg-legal-sec a {
        color: #15803d;
        font-weight: 600;
        text-decoration: underline;
    }
    @media (max-width: 767px) {
        .sg-legal-page { padding: 18px 0 48px; }
        .sg-legal-header, .sg-legal-card { padding: 20px; border-radius: 16px; }
        .sg-legal-header h1 { font-size: 24px; }
    }
</style>
@endsection
