@extends('front.master')
@section('title')
    Privacy Policy — Smart Groceries &amp; Delivery
@endsection
@section('content')
@php
    $contactEmail = !empty($setting->email ?? null) ? trim((string) $setting->email) : 'info@smartgroceries.org';
@endphp

<div class="sg-legal-page">
    <div class="container">
        <div class="sg-legal-wrap">

            <header class="sg-legal-header">
                <nav class="sg-legal-bc" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <span>/</span>
                    <span>Privacy Policy</span>
                </nav>
                <h1>Privacy Policy</h1>
                <p class="sg-legal-meta">
                    Smart Groceries &amp; Delivery &bull; How we collect, use, and safeguard your personal information
                </p>
            </header>

            <div class="sg-legal-card">
                <section class="sg-legal-sec">
                    <h2>1. Information We Collect</h2>
                    <p>We collect the following types of information to process and deliver your orders reliably:</p>
                    <ul>
                        <li><strong>Personal Information:</strong> Name, email address, phone number, campus hall or hostel delivery address, and order details.</li>
                        <li><strong>Usage Data:</strong> Interactions with our website, including pages visited and search activity, used to improve reliability and speed.</li>
                        <li><strong>Cookies:</strong> Essential session and cart cookies stored on your device to keep your cart, login session, and checkout accurate.</li>
                    </ul>
                </section>

                <section class="sg-legal-sec">
                    <h2>2. How We Use Your Information</h2>
                    <ul>
                        <li>To verify payments, generate official PDF receipts, and deliver groceries to your campus location.</li>
                        <li>To communicate order updates, delivery confirmations, and customer support responses.</li>
                        <li>To improve our storefront, delivery scheduling, and student experience.</li>
                        <li>To comply with applicable legal obligations.</li>
                    </ul>
                </section>

                <section class="sg-legal-sec">
                    <h2>3. Sharing of Information</h2>
                    <p>We do not sell your personal information. We share only the minimum details necessary with:</p>
                    <ul>
                        <li><strong>Delivery Team:</strong> Name, phone number, and campus hall/hostel location so your package reaches you smoothly.</li>
                        <li><strong>Payment Processor (Paystack):</strong> To securely process Mobile Money and card transactions.</li>
                        <li><strong>Legal Authorities:</strong> Only if required by law or to protect our users and platform against fraud.</li>
                    </ul>
                </section>

                <section class="sg-legal-sec">
                    <h2>4. Data &amp; Payment Security</h2>
                    <p>
                        We use industry-standard encryption (HTTPS/TLS) and security controls to protect your account and order information. All payments are encrypted and handled directly by <strong>Paystack</strong> — Smart Groceries never sees or stores your Mobile Money PIN, card number, or CVV credentials.
                    </p>
                </section>

                <section class="sg-legal-sec">
                    <h2>5. Your Rights</h2>
                    <p>You have the right to:</p>
                    <ul>
                        <li>Access, update, or request deletion of your personal account data.</li>
                        <li>Opt out of non-essential promotional communications.</li>
                        <li>Request a copy of the personal data we hold about you.</li>
                    </ul>
                </section>

                <section class="sg-legal-sec">
                    <h2>6. Changes to This Privacy Policy</h2>
                    <p>
                        We may update this Privacy Policy from time to time. Any updates will be published on this page.
                    </p>
                </section>

                <section class="sg-legal-sec">
                    <h2>7. Contact Us</h2>
                    <p>
                        For questions or concerns about your privacy or personal data, please contact us at Email:
                        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.
                    </p>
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
