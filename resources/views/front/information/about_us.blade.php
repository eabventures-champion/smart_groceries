@extends('front.master')
@section('title')
    About Us — Smart Groceries &amp; Delivery
@endsection
@section('content')
@php
    $aboutCampuses = \Illuminate\Support\Facades\Cache::remember('home_hero_campuses', 3600, function () {
        try {
            return \App\Models\DeliveryDistrict::where('district_name', '!=', '.select institution')
                ->orderBy('district_name', 'ASC')
                ->pluck('district_name')
                ->filter()
                ->values();
        } catch (\Throwable $e) {
            return collect();
        }
    });

    try {
        $deliveryDaysFormatted = \App\Models\SiteSetting::getDeliveryDaysFormatted();
        $cutoffTimeFormatted = \App\Models\SiteSetting::getCutoffTimeFormatted();
    } catch (\Throwable $e) {
        $deliveryDaysFormatted = 'Scheduled Days';
        $cutoffTimeFormatted = '11:00 AM';
    }

    $supportRaw = (string) ($setting->support_phone ?? '');
    $supportFirst = trim(explode('/', $supportRaw)[0] ?? '');
    $supportTel = preg_replace('/[^0-9+]/', '', $supportFirst);

    $supplyRaw = (string) ($setting->phone_one ?? '');
    $supplyFirst = trim(explode('/', $supplyRaw)[0] ?? '');
    $supplyTel = preg_replace('/[^0-9+]/', '', $supplyFirst);

    $contactEmail = !empty($setting->email ?? null) ? trim((string) $setting->email) : 'info@smartgroceries.org';
    $companyAddress = !empty($setting->company_address ?? null) ? trim((string) $setting->company_address) : '';
    $whatsappUrl = !empty($setting->twitter ?? null) ? trim((string) $setting->twitter) : '';
    $instagramUrl = !empty($setting->facebook ?? null) ? trim((string) $setting->facebook) : '';
@endphp

<div class="sg-info-page">
    <div class="container">

        {{-- Hero Card --}}
        <div class="sg-info-hero">
            <div class="sg-info-hero-copy">
                <nav class="sg-info-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}">Home</a>
                    <span>/</span>
                    <span class="is-current">About Us</span>
                </nav>
                <span class="sg-info-eyebrow">Trusted Campus Grocery Partner</span>
                <h1 class="sg-info-title">About Smart Groceries &amp; Delivery</h1>
                <p class="sg-info-lead">
                    We built Smart Groceries to save students time, transport stress, and long market queues. Order fresh, affordable provisions and groceries online and have them delivered directly to your hall of residence or off-campus hostel on scheduled campus runs.
                </p>
                <div class="sg-info-hero-actions">
                    <a href="{{ route('shop.page') }}" class="sg-info-btn is-primary">Browse Shop</a>
                    <a href="{{ route('user.track.order') }}" class="sg-info-btn">Track Order</a>
                    <a href="{{ route('terms_conditions') }}#refund-policy" class="sg-info-btn">Refund Policy</a>
                </div>
            </div>
        </div>

        {{-- Why Students Trust Us (4 Cards with inline SVGs) --}}
        <section class="sg-info-section" aria-label="Why students trust Smart Groceries">
            <div class="sg-info-section-head">
                <h2>Why Students Trust Smart Groceries</h2>
                <p>Built around transparent payments, predictable campus delivery, and clear buyer protection.</p>
            </div>

            <div class="row g-3">
                <div class="col-lg-3 col-md-6">
                    <div class="sg-info-card">
                        <div class="sg-info-card-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <div class="sg-info-card-body">
                            <h3>Verified Paystack Checkout</h3>
                            <p>
                                Every payment goes through Paystack (MTN MoMo, Telecel Cash, AT Money, Visa/Mastercard) — never to unverified personal MoMo numbers.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="sg-info-card">
                        <div class="sg-info-card-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </div>
                        <div class="sg-info-card-body">
                            <h3>Reliable Campus Schedule</h3>
                            <p>
                                We deliver on <strong>{{ $deliveryDaysFormatted }}</strong>. Orders placed before <strong>{{ $cutoffTimeFormatted }}</strong> on delivery days ship same day.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="sg-info-card">
                        <div class="sg-info-card-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        </div>
                        <div class="sg-info-card-body">
                            <h3>Live Tracking &amp; Confirmation</h3>
                            <p>
                                Get an instant email &amp; downloadable PDF invoice, track every order stage live, and confirm delivery directly in your dashboard.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="sg-info-card">
                        <div class="sg-info-card-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                        </div>
                        <div class="sg-info-card-body">
                            <h3>Refund &amp; Replacement Guarantee</h3>
                            <p>
                                If an item is unavailable, missing, or damaged upon arrival, we provide a prompt replacement or a full MoMo refund.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Campuses We Serve --}}
        @if($aboutCampuses->isNotEmpty())
            <section class="sg-info-campuses" aria-label="Campuses we serve">
                <div class="sg-info-campuses-head">
                    <div>
                        <h2>Campuses We Serve</h2>
                        <p>Scheduled doorstep delivery to campus halls and nearby student hostels.</p>
                    </div>
                    <span class="sg-info-campus-count">{{ $aboutCampuses->count() }} {{ $aboutCampuses->count() === 1 ? 'Campus' : 'Campuses' }}</span>
                </div>
                <div class="sg-info-campus-pills">
                    @foreach($aboutCampuses as $campusName)
                        <a href="{{ route('shop.page', ['campus' => $campusName]) }}" class="sg-info-campus-pill">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>{{ $campusName }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Trust & Safety FAQ + Direct Contact --}}
        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <section class="sg-faq-card" aria-label="Frequently asked questions">
                    <h2>Trust &amp; Safety FAQ</h2>
                    <p class="sg-faq-sub">Honest answers to the questions students ask before their first order.</p>

                    <div class="sg-faq-list">
                        <details class="sg-faq-item" open>
                            <summary>Is Smart Groceries legitimate? How do I know my money is safe?</summary>
                            <div class="sg-faq-body">
                                Yes. All payments are processed directly through <strong>Paystack</strong>, a regulated payment gateway supporting MTN MoMo, Telecel Cash, AT Money, and bank cards. Smart Groceries never asks you to send money to a personal mobile number, and every paid order automatically generates an official invoice number, email confirmation, and downloadable PDF receipt.
                            </div>
                        </details>

                        <details class="sg-faq-item">
                            <summary>Why is payment made before delivery, and when will my order arrive?</summary>
                            <div class="sg-faq-body">
                                Prepaying via Paystack lets us purchase fresh stock specifically for your order and dispatch scheduled campus batches efficiently. Deliveries run on <strong>{{ $deliveryDaysFormatted }}</strong>. Orders confirmed before <strong>{{ $cutoffTimeFormatted }}</strong> on a delivery day are scheduled for that same day; orders placed after cutoff or on non-delivery days are queued for the next delivery day.
                            </div>
                        </details>

                        <details class="sg-faq-item">
                            <summary>What happens if an item is unavailable, damaged, or my order isn&rsquo;t delivered?</summary>
                            <div class="sg-faq-body">
                                You are protected by our <a href="{{ route('terms_conditions') }}#refund-policy">Cancellation, Returns &amp; Refund Policy</a>. If any item is out of stock, damaged, or missing, our team contacts you immediately to offer a free replacement or a prompt Mobile Money refund. You can also submit a return or complaint directly from your account dashboard.
                            </div>
                        </details>

                        <details class="sg-faq-item">
                            <summary>How do I track my order and get a receipt?</summary>
                            <div class="sg-faq-body">
                                After payment, your invoice number is sent to your email and saved in your <a href="{{ route('user.order.page') }}">My Orders</a> page, where you can download a PDF invoice anytime. You can also check live progress on the <a href="{{ route('user.track.order') }}">Track Order</a> page and confirm receipt when your package arrives.
                            </div>
                        </details>

                        <details class="sg-faq-item">
                            <summary>Can I contact a real person before placing my first order?</summary>
                            <div class="sg-faq-body">
                                Absolutely. You can call our support line, email us, or reach out via WhatsApp before placing an order to verify stock availability, delivery times for your hall/hostel, or any questions you have.
                            </div>
                        </details>
                    </div>
                </section>
            </div>

            <div class="col-lg-5">
                <section class="sg-contact-card" aria-label="Verify and contact us directly">
                    <h2>Verify &amp; Contact Us Directly</h2>
                    <p class="sg-contact-sub">Real support people you can reach before or after ordering.</p>

                    <ul class="sg-contact-list">
                        @if($companyAddress !== '')
                            <li>
                                <span class="sg-contact-ico">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                </span>
                                <div>
                                    <span class="sg-contact-lbl">Address</span>
                                    <strong class="sg-contact-val">{{ $companyAddress }}</strong>
                                </div>
                            </li>
                        @endif

                        @if($supportRaw !== '')
                            <li>
                                <span class="sg-contact-ico">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                </span>
                                <div>
                                    <span class="sg-contact-lbl">Customer Support</span>
                                    <strong class="sg-contact-val">
                                        @if($supportTel)
                                            <a href="tel:{{ $supportTel }}">{{ $supportRaw }}</a>
                                        @else
                                            {{ $supportRaw }}
                                        @endif
                                    </strong>
                                </div>
                            </li>
                        @endif

                        @if($supplyRaw !== '')
                            <li>
                                <span class="sg-contact-ico">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                </span>
                                <div>
                                    <span class="sg-contact-lbl">Order &amp; Supply Inquiries</span>
                                    <strong class="sg-contact-val">
                                        @if($supplyTel)
                                            <a href="tel:{{ $supplyTel }}">{{ $supplyRaw }}</a>
                                        @else
                                            {{ $supplyRaw }}
                                        @endif
                                    </strong>
                                </div>
                            </li>
                        @endif

                        <li>
                            <span class="sg-contact-ico">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </span>
                            <div>
                                <span class="sg-contact-lbl">Email</span>
                                <strong class="sg-contact-val"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></strong>
                            </div>
                        </li>

                        <li>
                            <span class="sg-contact-ico">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </span>
                            <div>
                                <span class="sg-contact-lbl">Operating Hours</span>
                                <strong class="sg-contact-val">9:00 AM &ndash; 6:00 PM, Mon &ndash; Sat</strong>
                            </div>
                        </li>
                    </ul>

                    @if($whatsappUrl !== '' || $instagramUrl !== '')
                        <div class="sg-contact-socials">
                            @if($whatsappUrl !== '')
                                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="sg-social-action is-whatsapp">
                                    Chat on WhatsApp
                                </a>
                            @endif
                            @if($instagramUrl !== '')
                                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="sg-social-action">
                                    Follow on Instagram
                                </a>
                            @endif
                        </div>
                    @endif
                </section>
            </div>
        </div>

    </div>
</div>

<style>
    .sg-info-page,
    .sg-info-page * {
        box-sizing: border-box;
    }
    .sg-info-page {
        padding: 30px 0 70px;
        background: #f8fafc;
        font-family: 'Inter', sans-serif;
        overflow-x: hidden;
    }
    .sg-info-hero {
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 1px solid #dbe4ee;
        border-radius: 22px;
        padding: 32px 34px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.035);
    }
    .sg-info-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 13px;
        line-height: 1.3;
        font-weight: 600;
        color: #94a3b8;
        margin-bottom: 12px;
    }
    .sg-info-breadcrumb a {
        color: #3bb77e !important;
        text-decoration: none !important;
    }
    .sg-info-breadcrumb .is-current {
        color: #64748b;
    }
    .sg-info-eyebrow {
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        font-size: 11.5px;
        line-height: 1.3;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #15803d;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 12px;
    }
    .sg-info-title {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 10px;
        line-height: 1.2;
    }
    .sg-info-lead {
        max-width: 760px;
        font-size: 15px;
        line-height: 1.65;
        color: #475569;
        margin: 0 0 20px;
    }
    .sg-info-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .sg-info-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 18px;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.3;
        font-weight: 700;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #253d4e !important;
        text-decoration: none !important;
        transition: all 0.16s ease;
    }
    .sg-info-btn:hover {
        border-color: #3bb77e;
        color: #15803d !important;
    }
    .sg-info-btn.is-primary {
        background: #3bb77e;
        border-color: #3bb77e;
        color: #ffffff !important;
    }
    .sg-info-btn.is-primary:hover {
        background: #2ca36c;
        color: #ffffff !important;
    }

    .sg-info-section {
        margin-bottom: 30px;
    }
    .sg-info-section-head {
        margin-bottom: 18px;
    }
    .sg-info-section-head h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 4px;
    }
    .sg-info-section-head p {
        font-size: 14px;
        color: #64748b;
        margin: 0;
    }
    .sg-info-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 18px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.03);
    }
    .sg-info-card-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #15803d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }
    .sg-info-card h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 16.5px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 7px;
    }
    .sg-info-card p {
        font-size: 13px;
        color: #475569;
        line-height: 1.55;
        margin: 0;
    }

    /* Campuses */
    .sg-info-campuses {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 20px;
        padding: 22px 24px;
        margin-bottom: 30px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.025);
    }
    .sg-info-campuses-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .sg-info-campuses-head h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 20px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 2px;
    }
    .sg-info-campuses-head p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }
    .sg-info-campus-count {
        font-size: 12px;
        line-height: 1.25;
        font-weight: 700;
        color: #15803d;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
        padding: 4px 12px;
        border-radius: 999px;
    }
    .sg-info-campus-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .sg-info-campus-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        line-height: 1.3;
        font-weight: 600;
        color: #253d4e !important;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 7px 13px;
        border-radius: 999px;
        text-decoration: none !important;
        transition: all 0.16s ease;
    }
    .sg-info-campus-pill svg { color: #3bb77e; }
    .sg-info-campus-pill:hover {
        background: #f0fdf4;
        border-color: #3bb77e;
        color: #15803d !important;
    }

    /* FAQ */
    .sg-faq-card,
    .sg-contact-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 8px 26px rgba(15, 23, 42, 0.03);
    }
    .sg-faq-card h2,
    .sg-contact-card h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 21px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 4px;
    }
    .sg-faq-sub,
    .sg-contact-sub {
        font-size: 13px;
        color: #64748b;
        margin: 0 0 18px;
    }
    .sg-faq-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .sg-faq-item {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #f8fafc;
        overflow: hidden;
    }
    .sg-faq-item[open] {
        background: #ffffff;
        border-color: #bbf7d0;
    }
    .sg-faq-item summary {
        list-style: none;
        cursor: pointer;
        padding: 14px 16px;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        line-height: 1.38;
        font-weight: 700;
        color: #253d4e;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .sg-faq-item summary::-webkit-details-marker {
        display: none;
    }
    .sg-faq-item summary::after {
        content: '+';
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        font-size: 15px;
        font-weight: 700;
        color: #15803d;
        flex-shrink: 0;
    }
    .sg-faq-item[open] summary::after {
        content: '−';
    }
    .sg-faq-body {
        padding: 0 16px 15px;
        font-size: 13.5px;
        line-height: 1.6;
        color: #475569;
    }
    .sg-faq-body a {
        color: #15803d;
        font-weight: 600;
        text-decoration: underline;
    }

    /* Contact Card */
    .sg-contact-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .sg-contact-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 11px 13px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #eef2f6;
    }
    .sg-contact-list li > div {
        min-width: 0;
        flex: 1;
    }
    .sg-contact-ico {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #f0fdf4;
        color: #15803d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .sg-contact-lbl {
        display: block;
        font-size: 11px;
        line-height: 1.3;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #94a3b8;
        margin-bottom: 2px;
    }
    .sg-contact-val {
        display: block;
        font-size: 13.5px;
        line-height: 1.4;
        font-weight: 700;
        color: #253d4e;
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    .sg-contact-val a {
        color: #253d4e !important;
        text-decoration: none !important;
    }
    .sg-contact-val a:hover {
        color: #3bb77e !important;
    }
    .sg-contact-socials {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 16px;
    }
    .sg-social-action {
        flex: 1 1 140px;
        text-align: center;
        padding: 10px 14px;
        border-radius: 11px;
        font-size: 13px;
        line-height: 1.25;
        font-weight: 700;
        background: #f8fafc;
        border: 1px solid #dbe4ee;
        color: #253d4e !important;
        text-decoration: none !important;
    }
    .sg-social-action.is-whatsapp {
        background: #3bb77e;
        border-color: #3bb77e;
        color: #ffffff !important;
    }

    @media (max-width: 767px) {
        .sg-info-page { padding: 12px 0 44px; }
        .sg-info-hero { padding: 18px 16px; border-radius: 16px; margin-bottom: 20px; }
        .sg-info-breadcrumb { font-size: 12px; line-height: 1.3; margin-bottom: 8px; }
        .sg-info-eyebrow {
            font-size: 10.5px;
            letter-spacing: 0.04em;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
        .sg-info-title { font-size: 22px; line-height: 1.22; margin-bottom: 8px; }
        .sg-info-lead { font-size: 13.5px; line-height: 1.55; margin-bottom: 16px; }
        .sg-info-hero-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .sg-info-btn {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            font-size: 13px;
            line-height: 1.25;
            text-align: center;
        }
        .sg-info-btn.is-primary {
            grid-column: 1 / -1;
        }

        .sg-info-section { margin-bottom: 20px; }
        .sg-info-section-head { margin-bottom: 12px; }
        .sg-info-section-head h2 { font-size: 19px; line-height: 1.25; }
        .sg-info-section-head p { font-size: 13px; line-height: 1.45; }
        .sg-info-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px;
            border-radius: 14px;
        }
        .sg-info-card-icon {
            width: 38px;
            height: 38px;
            margin-bottom: 0;
            flex-shrink: 0;
            border-radius: 10px;
        }
        .sg-info-card-body {
            min-width: 0;
            flex: 1;
        }
        .sg-info-card h3 { font-size: 15px; line-height: 1.3; margin-bottom: 4px; }
        .sg-info-card p { font-size: 12.5px; line-height: 1.5; }

        .sg-info-campuses { padding: 16px; border-radius: 16px; margin-bottom: 20px; }
        .sg-info-campuses-head { margin-bottom: 12px; }
        .sg-info-campuses-head h2 { font-size: 18px; line-height: 1.25; }
        .sg-info-campuses-head p { font-size: 12.5px; line-height: 1.4; }
        .sg-info-campus-pills { gap: 6px; }
        .sg-info-campus-pill { font-size: 12px; padding: 6px 11px; line-height: 1.25; }

        .sg-faq-card,
        .sg-contact-card { padding: 16px; border-radius: 16px; }
        .sg-faq-card h2,
        .sg-contact-card h2 { font-size: 19px; line-height: 1.25; }
        .sg-faq-sub,
        .sg-contact-sub { font-size: 12.5px; line-height: 1.45; margin-bottom: 14px; }
        .sg-faq-item summary {
            padding: 13px 14px;
            font-size: 14px;
            line-height: 1.38;
            min-height: 46px;
        }
        .sg-faq-body {
            padding: 0 14px 14px;
            font-size: 13px;
            line-height: 1.55;
        }

        .sg-contact-list { gap: 10px; }
        .sg-contact-list li { padding: 10px 12px; gap: 10px; }
        .sg-contact-socials {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(135px, 1fr));
            gap: 8px;
        }
        .sg-social-action {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1.25;
            padding: 10px 12px;
        }
    }

    @media (max-width: 374px) {
        .sg-info-hero-actions,
        .sg-contact-socials {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
