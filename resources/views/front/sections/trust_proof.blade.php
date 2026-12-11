@php
    $campusList = \Illuminate\Support\Facades\Cache::remember('home_hero_campuses', 3600, function () {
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

    $deliveredCount = \Illuminate\Support\Facades\Cache::remember('home_trust_order_count', 600, function () {
        try {
            return \App\Models\Order::whereIn('status', ['delivered', 'confirm', 'processing', 'delivering'])->count();
        } catch (\Throwable $e) {
            return 0;
        }
    });

    $approvedReviews = \Illuminate\Support\Facades\Cache::remember('home_verified_student_reviews', 600, function () {
        try {
            return \App\Models\Review::with([
                'user:id,name,hall,institution',
                'product:id,product_name,product_slug',
            ])
                ->where('status', 1)
                ->whereNotNull('comment')
                ->orderBy('id', 'DESC')
                ->limit(6)
                ->get();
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
    $whatsappUrl = !empty($setting->twitter ?? null) ? trim((string) $setting->twitter) : '';
@endphp

<section class="sg-trust-section" aria-label="Why students trust Smart Groceries">
    <div class="container">

        {{-- Block 1: Why Students Trust Smart Groceries --}}
        <div class="sg-trust-head">
            <span class="sg-trust-eyebrow">Transparent &amp; Verified Campus Service</span>
            <h2 class="sg-trust-title">Why Students Trust Smart Groceries</h2>
            <p class="sg-trust-sub">
                Every order goes through verified Paystack checkout, receives an instant official receipt, and is backed by live order tracking and our buyer protection guarantee.
            </p>
        </div>

        <div class="row g-3 mb-40">
            <div class="col-lg-3 col-md-6">
                <div class="sg-trust-card">
                    <div class="sg-trust-card-head">
                        <div class="sg-trust-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <h4 class="sg-trust-card-title">Secured by Paystack</h4>
                    </div>
                    <p class="sg-trust-card-text">
                        Pay safely with MTN MoMo, Telecel Cash, AT Money, or Visa/Mastercard through official Paystack checkout — never random personal transfers.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="sg-trust-card">
                    <div class="sg-trust-card-head">
                        <div class="sg-trust-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        </div>
                        <h4 class="sg-trust-card-title">Scheduled Campus Delivery</h4>
                    </div>
                    <p class="sg-trust-card-text">
                        Deliveries run on <strong>{{ $deliveryDaysFormatted }}</strong> ({{ $cutoffTimeFormatted }} cutoff) across {{ $campusList->count() === 1 ? '1 active campus' : ($campusList->count() > 1 ? $campusList->count() . ' active campuses' : 'campus halls & hostels') }}.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="sg-trust-card">
                    <div class="sg-trust-card-head">
                        <div class="sg-trust-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        </div>
                        <h4 class="sg-trust-card-title">Live Tracking &amp; PDF Receipts</h4>
                    </div>
                    <p class="sg-trust-card-text">
                        Receive an automatic invoice number, download your PDF receipt anytime, track order progress live, and confirm delivery in your account.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="sg-trust-card">
                    <div class="sg-trust-card-head">
                        <div class="sg-trust-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                        </div>
                        <h4 class="sg-trust-card-title">Buyer Protection Guarantee</h4>
                    </div>
                    <p class="sg-trust-card-text">
                        Missing, unavailable, or damaged item? Get a fast replacement or full MoMo refund. {{ $deliveredCount >= 10 ? number_format($deliveredCount) . '+ campus orders processed.' : 'Dedicated support team on standby.' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Block 2: How Smart Groceries Works --}}
        <div class="sg-how-box mb-40">
            <div class="sg-how-header">
                <h3>How Smart Groceries Works</h3>
                <span>4 simple steps from cart to your hostel door</span>
            </div>

            <div class="row g-3">
                <div class="col-lg-3 col-sm-6">
                    <div class="sg-how-step">
                        <div class="sg-how-step-head">
                            <span class="sg-how-num">1</span>
                            <h5>Browse &amp; Add to Cart</h5>
                        </div>
                        <p>Pick groceries, provisions, and essentials at student-friendly prices.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="sg-how-step">
                        <div class="sg-how-step-head">
                            <span class="sg-how-num">2</span>
                            <h5>Pick Your Campus &amp; Hall</h5>
                        </div>
                        <p>Select your institution, hall of residence, or off-campus hostel with delivery notes.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="sg-how-step">
                        <div class="sg-how-step-head">
                            <span class="sg-how-num">3</span>
                            <h5>Pay Safely via Paystack</h5>
                        </div>
                        <p>Complete payment with MTN MoMo, Telecel Cash, AT Money, or card and get an instant receipt.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="sg-how-step">
                        <div class="sg-how-step-head">
                            <span class="sg-how-num">4</span>
                            <h5>Track &amp; Receive at Your Hostel</h5>
                        </div>
                        <p>Follow your delivery status online and confirm receipt right at your doorstep.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Block 3: Verified Student Reviews (Real DB Records Only) --}}
        @if($approvedReviews->isNotEmpty())
            <div class="sg-reviews-wrap mb-40">
                <div class="sg-reviews-head">
                    <div>
                        <h3>Verified Student Reviews</h3>
                        <p>Real feedback submitted by Smart Groceries customers</p>
                    </div>
                    <a href="{{ route('shop.page') }}" class="sg-reviews-cta">Explore Products &rarr;</a>
                </div>

                <div class="row g-3">
                    @foreach($approvedReviews as $review)
                        @php
                            $rawName = trim((string) optional($review->user)->name);
                            $nameParts = $rawName !== '' ? preg_split('/\s+/', $rawName) : [];
                            if (count($nameParts) >= 2) {
                                $displayName = $nameParts[0] . ' ' . strtoupper(substr($nameParts[count($nameParts) - 1], 0, 1)) . '.';
                            } elseif (count($nameParts) === 1) {
                                $displayName = $nameParts[0];
                            } else {
                                $displayName = 'Verified Student';
                            }
                            $badgePlace = trim((string) (optional($review->user)->hall ?: optional($review->user)->institution));
                            $rating = max(1, min(5, (int) ($review->rating ?? 5)));
                        @endphp
                        <div class="col-lg-4 col-md-6">
                            <article class="sg-review-card">
                                <div class="sg-review-top">
                                    <div class="sg-review-stars" aria-label="{{ $rating }} out of 5 stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="{{ $i <= $rating ? '#f59e0b' : '#e2e8f0' }}" stroke="{{ $i <= $rating ? '#f59e0b' : '#cbd5e1' }}" stroke-width="1.5">
                                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="sg-review-verified">Verified Review</span>
                                </div>

                                <p class="sg-review-comment">&ldquo;{{ \Illuminate\Support\Str::limit(trim((string) $review->comment), 165) }}&rdquo;</p>

                                <div class="sg-review-meta">
                                    <div>
                                        <strong class="sg-review-author">{{ $displayName }}</strong>
                                        <span class="sg-review-place">{{ $badgePlace !== '' ? $badgePlace : 'Verified Student' }}</span>
                                    </div>
                                    @if($review->product)
                                        <a href="{{ url('product/details/' . $review->product->id . '/' . $review->product->product_slug) }}" class="sg-review-product">
                                            {{ \Illuminate\Support\Str::limit($review->product->product_name, 26) }}
                                        </a>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Verification & Support Banner --}}
        <div class="sg-verify-banner">
            <div class="sg-verify-copy">
                <h4>Still Have Questions? Verify With Our Team</h4>
                <p>
                    Check our business address, refund policy, and campus coverage, or speak directly with our support team before placing your first order.
                </p>
            </div>
            <div class="sg-verify-actions">
                <a href="{{ route('about_us') }}" class="sg-verify-btn is-primary">About Us &amp; FAQ</a>
                <a href="{{ route('user.track.order') }}" class="sg-verify-btn">Track an Order</a>
                @if($supportTel)
                    <a href="tel:{{ $supportTel }}" class="sg-verify-btn">Call {{ $supportFirst }}</a>
                @endif
                @if($whatsappUrl !== '')
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="sg-verify-btn is-whatsapp">WhatsApp Support</a>
                @endif
            </div>
        </div>

    </div>
</section>

<style>
    .sg-trust-section {
        padding: 46px 0 36px;
        background: #f8fafc;
        border-top: 1px solid #eef2f6;
        font-family: 'Inter', sans-serif;
    }
    .sg-trust-head {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 28px;
    }
    .sg-trust-eyebrow {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #15803d;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 10px;
    }
    .sg-trust-title {
        font-family: 'Outfit', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 8px;
        line-height: 1.2;
    }
    .sg-trust-sub {
        font-size: 14px;
        color: #64748b;
        margin: 0;
        line-height: 1.55;
    }

    .sg-trust-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 18px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.03);
    }
    .sg-trust-card-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }
    .sg-trust-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #15803d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-bottom: 0;
    }
    .sg-trust-card-title {
        font-family: 'Outfit', sans-serif;
        font-size: 16.5px;
        font-weight: 800;
        color: #253d4e;
        margin: 0;
        line-height: 1.25;
    }
    .sg-trust-card-text {
        font-size: 13px;
        color: #475569;
        line-height: 1.55;
        margin: 0;
    }

    /* How It Works */
    .sg-how-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 8px 26px rgba(15, 23, 42, 0.03);
    }
    .sg-how-header {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }
    .sg-how-header h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 21px;
        font-weight: 800;
        color: #253d4e;
        margin: 0;
    }
    .sg-how-header span {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }
    .sg-how-step {
        background: #f8fafc;
        border: 1px solid #eef2f6;
        border-radius: 14px;
        padding: 16px;
        height: 100%;
    }
    .sg-how-step-head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }
    .sg-how-num {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #3bb77e;
        color: #ffffff;
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-bottom: 0;
    }
    .sg-how-step h5 {
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 800;
        color: #253d4e;
        margin: 0;
        line-height: 1.25;
    }
    .sg-how-step p {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.5;
        margin: 0;
    }

    /* Verified Student Reviews */
    .sg-reviews-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }
    .sg-reviews-head h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 22px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 2px;
    }
    .sg-reviews-head p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }
    .sg-reviews-cta {
        font-size: 13px;
        font-weight: 700;
        color: #3bb77e !important;
        text-decoration: none !important;
    }
    .sg-review-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 16px;
        padding: 18px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.025);
    }
    .sg-review-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }
    .sg-review-stars {
        display: inline-flex;
        align-items: center;
        gap: 2px;
    }
    .sg-review-verified {
        font-size: 10.5px;
        font-weight: 700;
        color: #15803d;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        padding: 2px 8px;
        border-radius: 999px;
    }
    .sg-review-comment {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.55;
        margin: 0 0 14px;
        flex: 1;
    }
    .sg-review-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
    }
    .sg-review-author {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #253d4e;
    }
    .sg-review-place {
        display: block;
        font-size: 11.5px;
        color: #64748b;
    }
    .sg-review-product {
        font-size: 11.5px;
        font-weight: 600;
        color: #3bb77e !important;
        background: #f0fdf4;
        padding: 3px 8px;
        border-radius: 8px;
        text-decoration: none !important;
        white-space: nowrap;
    }

    /* Verification Banner */
    .sg-verify-banner {
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 1px solid #bbf7d0;
        border-radius: 18px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
    }
    .sg-verify-copy {
        max-width: 560px;
    }
    .sg-verify-copy h4 {
        font-family: 'Outfit', sans-serif;
        font-size: 18px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 4px;
    }
    .sg-verify-copy p {
        font-size: 13px;
        color: #475569;
        margin: 0;
        line-height: 1.5;
    }
    .sg-verify-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .sg-verify-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #253d4e !important;
        text-decoration: none !important;
        transition: all 0.16s ease;
    }
    .sg-verify-btn:hover {
        border-color: #3bb77e;
        color: #15803d !important;
    }
    .sg-verify-btn.is-primary {
        background: #3bb77e;
        border-color: #3bb77e;
        color: #ffffff !important;
    }
    .sg-verify-btn.is-primary:hover {
        background: #2ca36c;
        color: #ffffff !important;
    }
    .sg-verify-btn.is-whatsapp {
        background: #f0fdf4;
        border-color: #86efac;
        color: #15803d !important;
    }

    @media (max-width: 767px) {
        .sg-trust-section { padding: 30px 0 28px; }
        .sg-trust-title { font-size: 22px; }
        .sg-how-box { padding: 18px; }
        .sg-verify-banner { padding: 18px; }
    }
</style>
