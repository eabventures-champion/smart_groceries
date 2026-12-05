@php
    $popularItems = \Illuminate\Support\Facades\Cache::remember('footer_popular_products', 3600, function () {
        $deals = App\Models\Product::where(['hot_deals' => 1, 'status' => 1])
            ->whereNotNull('discount_price')
            ->select('id', 'product_name', 'product_slug', 'selling_price', 'discount_price')
            ->orderBy('id', 'DESC')
            ->limit(4)
            ->get();

        if ($deals->isEmpty()) {
            $deals = App\Models\Product::where('status', 1)
                ->select('id', 'product_name', 'product_slug', 'selling_price', 'discount_price')
                ->orderBy('id', 'DESC')
                ->limit(4)
                ->get();
        }

        return $deals;
    });

    $supportPhoneRaw = (string) ($setting->support_phone ?? '');
    $firstSupportTel = preg_replace('/[^0-9+]/', '', trim(explode('/', $supportPhoneRaw)[0] ?? ''));
    $supplyPhoneRaw = (string) ($setting->phone_one ?? '');
    $firstSupplyTel = preg_replace('/[^0-9+]/', '', trim(explode('/', $supplyPhoneRaw)[0] ?? ''));
    $copyrightText = str_replace('Parnter', 'Partner', (string) ($setting->copyright ?? 'Your Trusted Campus Grocery Partner!'));
@endphp

<footer class="main sg-footer-root">
    <section class="newsletter mb-15 wow animate__animated animate__fadeIn section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="position-relative newsletter-inner">
                        <div class="newsletter-content"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="sg-footer-shell">
        <div class="sg-footer-accent-line" aria-hidden="true"></div>

        <section class="sg-footer-main">
            <div class="container">
                <div class="row g-4">
                    {{-- Column 1: Brand & Contact --}}
                    <div class="col-lg-4 col-md-12">
                        <div class="sg-footer-brand-block">
                            <a href="{{ url('/') }}" class="sg-footer-brand">
                                <span class="sg-footer-logo-tile">
                                    <img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" />
                                </span>
                                <span class="sg-footer-brand-text">
                                    <img src="{{ asset('front/assets/imgs/theme/smart_8i.png') }}" alt="Smart Groceries" class="sg-footer-wordmark" />
                                    <span class="sg-footer-tagline">
                                        <span class="sg-footer-dot"></span>Campus Groceries &bull; Fast Delivery
                                    </span>
                                </span>
                            </a>

                            <ul class="sg-footer-contact-list">
                                <li>
                                    <span class="sg-fc-icon">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                            <circle cx="12" cy="10" r="3"></circle>
                                        </svg>
                                    </span>
                                    <span class="sg-fc-text">
                                        <strong>Address:</strong> {{ $setting->company_address }}
                                    </span>
                                </li>
                                <li>
                                    <span class="sg-fc-icon">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                        </svg>
                                    </span>
                                    <span class="sg-fc-text">
                                        <strong>Call for supplies:</strong>
                                        <a href="{{ $firstSupplyTel ? 'tel:' . $firstSupplyTel : 'javascript:;' }}">{{ $setting->phone_one }}</a>
                                    </span>
                                </li>
                                <li>
                                    <span class="sg-fc-icon">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                    </span>
                                    <span class="sg-fc-text">
                                        <strong>Email:</strong>
                                        <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a>
                                    </span>
                                </li>
                                <li>
                                    <span class="sg-fc-icon">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                    </span>
                                    <span class="sg-fc-text">
                                        <strong>Hours:</strong> 9:00 – 18:00, Mon – Sat
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Column 2: Company --}}
                    <div class="col-lg-2 col-md-4 col-6">
                        <h4 class="sg-footer-heading">Company</h4>
                        <ul class="sg-footer-links">
                            <li><a href="{{ route('about_us') }}">About Us</a></li>
                            <li><a href="{{ route('shop.page') }}">Browse Shop</a></li>
                            <li><a href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                            <li><a href="{{ route('terms_conditions') }}">Terms &amp; Conditions</a></li>
                        </ul>
                    </div>

                    {{-- Column 3: Account --}}
                    <div class="col-lg-3 col-md-4 col-6">
                        <h4 class="sg-footer-heading">Account</h4>
                        <ul class="sg-footer-links">
                            @auth
                                <li><a href="{{ route('dashboard') }}">My Dashboard</a></li>
                                <li><a href="{{ route('user.order.page') }}">My Orders</a></li>
                            @else
                                <li><a href="{{ route('login') }}">Sign In</a></li>
                                <li><a href="{{ route('register') }}">Create Account</a></li>
                            @endauth
                            <li><a href="{{ route('mycart') }}">View Cart</a></li>
                            <li><a href="{{ route('user.track.order') }}">Track My Order</a></li>
                            <li>
                                <a href="{{ auth()->check() ? route('user.complaints') : route('login') }}">Complaints &amp; Suggestions</a>
                            </li>
                        </ul>
                    </div>

                    {{-- Column 4: Popular --}}
                    <div class="col-lg-3 col-md-4 col-12">
                        <h4 class="sg-footer-heading">Popular Items</h4>
                        <div class="sg-footer-popular-list">
                            @forelse($popularItems as $item)
                                @php
                                    $sell = (float) $item->selling_price;
                                    $disc = $item->discount_price !== null ? (float) $item->discount_price : 0;
                                    $final = $disc > 0 ? ((100 - $disc) / 100) * $sell : $sell;
                                @endphp
                                <a href="{{ url('product/details/' . $item->id . '/' . $item->product_slug) }}" class="sg-footer-pop-item">
                                    <span class="sg-pop-name">{{ $item->product_name }}</span>
                                    <span class="sg-pop-meta">
                                        <span class="sg-pop-price">Gh {{ number_format($final, 2) }}</span>
                                        @if($disc > 0)
                                            <span class="sg-pop-badge">-{{ round($disc) }}%</span>
                                        @endif
                                    </span>
                                </a>
                            @empty
                                <a href="{{ route('shop.page') }}" class="sg-footer-pop-item">
                                    <span class="sg-pop-name">Explore Fresh Groceries</span>
                                    <span class="sg-pop-price">&rarr;</span>
                                </a>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Bottom Bar --}}
        <div class="sg-footer-bottom">
            <div class="container">
                <div class="sg-footer-bottom-inner">
                    <div class="sg-footer-copy">
                        &copy; {{ date('Y') }}, <strong>Smart Groceries &amp; Delivery</strong> &mdash; {{ $copyrightText }}
                    </div>

                    <a href="{{ $firstSupportTel ? 'tel:' . $firstSupportTel : 'javascript:;' }}" class="sg-footer-hotline-pill">
                        <span class="sg-hotline-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </span>
                        <span class="sg-hotline-text">
                            <strong>{{ $setting->support_phone }}</strong>
                            <small>24/7 Support Center</small>
                        </span>
                    </a>

                    <div class="sg-footer-socials">
                        <span class="sg-social-label">Follow Us</span>
                        @if(!empty($setting->facebook))
                            <a href="{{ $setting->facebook }}" target="_blank" rel="noopener noreferrer" class="sg-social-btn" aria-label="Instagram">
                                <img src="{{ asset('front/assets/imgs/theme/icons/instagram_icon.png') }}" alt="Instagram" />
                            </a>
                        @endif
                        @if(!empty($setting->twitter))
                            <a href="{{ $setting->twitter }}" target="_blank" rel="noopener noreferrer" class="sg-social-btn" aria-label="WhatsApp">
                                <img src="{{ asset('front/assets/imgs/theme/icons/whatsapp_icon.png') }}" alt="WhatsApp" />
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    .sg-footer-shell {
        background: linear-gradient(180deg, #2b0f0f 0%, #1c0808 100%);
        color: rgba(255, 255, 255, 0.82);
        position: relative;
        overflow: hidden;
    }

    .sg-footer-accent-line {
        height: 3px;
        width: 100%;
        background: linear-gradient(90deg, #3bb77e 0%, #f59e0b 50%, #3bb77e 100%);
    }

    .sg-footer-main {
        padding: 46px 0 34px;
    }

    /* Brand Block */
    .sg-footer-brand {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        text-decoration: none !important;
        margin-bottom: 18px;
    }

    .sg-footer-logo-tile {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.14);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px;
        flex-shrink: 0;
    }

    .sg-footer-logo-tile img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .sg-footer-brand-text {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .sg-footer-wordmark {
        height: 20px;
        width: auto;
        object-fit: contain;
        display: block;
    }

    .sg-footer-tagline {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10.5px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.68);
        letter-spacing: 0.03em;
    }

    .sg-footer-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 8px rgba(74, 222, 128, 0.7);
    }

    /* Contact List */
    .sg-footer-contact-list {
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .sg-footer-contact-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13px;
        line-height: 1.5;
        color: rgba(255, 255, 255, 0.78);
    }

    .sg-fc-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(59, 183, 126, 0.14);
        color: #4ade80;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .sg-fc-text strong {
        color: #ffffff;
        font-weight: 700;
        margin-right: 4px;
    }

    .sg-fc-text a {
        color: rgba(255, 255, 255, 0.85) !important;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .sg-fc-text a:hover {
        color: #4ade80 !important;
    }

    /* Column Headings */
    .sg-footer-heading {
        font-size: 15.5px !important;
        font-weight: 800 !important;
        color: #ffffff !important;
        margin: 0 0 16px 0 !important;
        padding-bottom: 10px;
        position: relative;
        letter-spacing: 0.01em;
    }

    .sg-footer-heading::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 30px;
        height: 2.5px;
        border-radius: 999px;
        background: #3bb77e;
    }

    /* Links */
    .sg-footer-links {
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .sg-footer-links li a {
        display: inline-flex;
        align-items: center;
        font-size: 13.5px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.76) !important;
        text-decoration: none !important;
        transition: color 0.15s ease, transform 0.15s ease;
    }

    .sg-footer-links li a:hover {
        color: #4ade80 !important;
        transform: translateX(4px);
    }

    /* Popular Items */
    .sg-footer-popular-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .sg-footer-pop-item {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 11px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
        text-decoration: none !important;
        transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.16s ease;
    }

    .sg-footer-pop-item:hover {
        background: rgba(59, 183, 126, 0.16);
        border-color: rgba(74, 222, 128, 0.4);
        transform: translateX(3px);
    }

    .sg-pop-name {
        font-size: 13px;
        font-weight: 600;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sg-pop-meta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    .sg-pop-price {
        font-size: 12.5px;
        font-weight: 700;
        color: #4ade80;
        white-space: nowrap;
    }

    .sg-pop-badge {
        font-size: 10px;
        font-weight: 800;
        color: #ffffff;
        background: #ef4444;
        padding: 2px 6px;
        border-radius: 999px;
    }

    /* Bottom Bar */
    .sg-footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(0, 0, 0, 0.22);
        padding: 18px 0;
    }

    .sg-footer-bottom-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .sg-footer-copy {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.7);
    }

    .sg-footer-copy strong {
        color: #4ade80;
        font-weight: 700;
    }

    .sg-footer-hotline-pill {
        display: inline-flex !important;
        align-items: center;
        gap: 10px;
        padding: 7px 16px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        text-decoration: none !important;
        transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.16s ease;
    }

    .sg-footer-hotline-pill:hover {
        background: rgba(59, 183, 126, 0.2);
        border-color: rgba(74, 222, 128, 0.45);
        transform: translateY(-1px);
    }

    .sg-hotline-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #3bb77e;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sg-hotline-text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .sg-hotline-text strong {
        font-size: 13.5px;
        font-weight: 800;
        color: #ffffff;
    }

    .sg-hotline-text small {
        font-size: 11px;
        color: #86efac;
        font-weight: 600;
    }

    .sg-footer-socials {
        display: inline-flex;
        align-items: center;
        gap: 9px;
    }

    .sg-social-label {
        font-size: 12.5px;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.78);
    }

    .sg-social-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        transition: transform 0.16s ease, background-color 0.16s ease, border-color 0.16s ease;
    }

    .sg-social-btn img {
        width: 20px;
        height: 20px;
        object-fit: contain;
    }

    .sg-social-btn:hover {
        transform: translateY(-2px);
        background: rgba(59, 183, 126, 0.25);
        border-color: #4ade80;
    }

    @media (max-width: 767px) {
        .sg-footer-main {
            padding: 32px 0 24px;
        }
        .sg-footer-bottom-inner {
            flex-direction: column;
            text-align: center;
        }
    }
</style>
