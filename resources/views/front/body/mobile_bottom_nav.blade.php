{{-- Mobile Floating Bottom Navigation Panel, Search Overlay & Account Quick Sheet (< 992px) --}}
@php
    $mobNavCats = \Illuminate\Support\Facades\Cache::remember('all_categories_menu_with_sub', 86400, function() {
        return App\Models\Category::with(['subcategories' => function($query) {
            $query->orderBy('subcategory_name', 'ASC');
        }])->orderBy('category_name', 'ASC')->get();
    })->take(6);

    $mobNavCartQty = 0;
    try {
        $mobNavCartQty = (int) \Gloudemans\Shoppingcart\Facades\Cart::count();
    } catch (\Throwable $e) {
        $mobNavCartQty = 0;
    }

    $mobNavWishQty = 0;
    if (\Illuminate\Support\Facades\Auth::check()) {
        try {
            $mobNavWishQty = (int) \App\Models\WishList::where('user_id', \Illuminate\Support\Facades\Auth::id())->count();
        } catch (\Throwable $e) {
            $mobNavWishQty = 0;
        }
    }

    $isMobShopActive = request()->routeIs('shop.page') || request()->routeIs('shop.*');
    $isMobWishActive = request()->routeIs('wishlist');
    $isMobSearchActive = request()->routeIs('product.search');
    $isMobCartActive = request()->routeIs('mycart') || request()->routeIs('checkout');
    $isMobProfileActive = request()->routeIs('dashboard')
        || request()->routeIs('user.*')
        || request()->routeIs('return.order.page')
        || request()->routeIs('login')
        || request()->routeIs('register');

    $mobCampuses = \Illuminate\Support\Facades\Cache::remember('home_hero_campuses', 3600, function () {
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
        $mobDeliveryDays = \App\Models\SiteSetting::getDeliveryDaysFormatted();
    } catch (\Throwable $e) {
        $mobDeliveryDays = 'Scheduled Days';
    }
@endphp

<div class="d-block d-lg-none" id="sgMobBottomNavRoot">
    {{-- Floating Bottom Pill Dock --}}
    <nav id="sg-mob-bottom-nav" class="sg-mbn-dock" aria-label="Mobile quick navigation">
        <a href="{{ route('shop.page') }}" class="sg-mbn-item {{ $isMobShopActive ? 'is-active' : '' }}">
            <span class="sg-mbn-icon-wrap" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l2-5h14l2 5"/>
                    <path d="M3 9v2a3 3 0 0 0 6 0V9"/>
                    <path d="M9 9v2a3 3 0 0 0 6 0V9"/>
                    <path d="M15 9v2a3 3 0 0 0 6 0V9"/>
                    <path d="M5 13v7a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-7"/>
                    <path d="M9 21v-5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v5"/>
                </svg>
            </span>
            <span class="sg-mbn-label">Shop</span>
        </a>

        <a href="{{ route('wishlist') }}" class="sg-mbn-item {{ $isMobWishActive ? 'is-active' : '' }}">
            <span class="sg-mbn-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="{{ $isMobWishActive ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
                <span class="sg-mbn-badge {{ $mobNavWishQty <= 0 ? 'is-empty' : '' }}" id="wishQty-mobile">{{ $mobNavWishQty }}</span>
            </span>
            <span class="sg-mbn-label">Wishlist</span>
        </a>

        <button type="button" id="sgMobSearchTrigger" class="sg-mbn-item sg-mbn-item--search {{ $isMobSearchActive ? 'is-active' : '' }}" aria-label="Search items" aria-expanded="false" aria-controls="sgMobSearchOverlay">
            <span class="sg-mbn-search-orb" aria-hidden="true">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </span>
            <span class="sg-mbn-label">Search</span>
        </button>

        <a href="{{ route('mycart') }}" class="sg-mbn-item {{ $isMobCartActive ? 'is-active' : '' }}">
            <span class="sg-mbn-icon-wrap">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                <span class="sg-mbn-badge {{ $mobNavCartQty <= 0 ? 'is-empty' : '' }}" id="cartQty-mobile">{{ $mobNavCartQty }}</span>
            </span>
            <span class="sg-mbn-label">Cart</span>
        </a>

        @auth
            <button type="button" id="sgMobProfileTrigger" class="sg-mbn-item {{ $isMobProfileActive ? 'is-active' : '' }}" aria-label="Profile menu" aria-expanded="false" aria-controls="sgMobProfileSheet">
                <span class="sg-mbn-icon-wrap" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <circle cx="12" cy="9" r="3"/>
                        <path d="M7 18.5a5.5 5.5 0 0 1 10 0"/>
                    </svg>
                </span>
                <span class="sg-mbn-label">Profile</span>
            </button>
        @else
            <a href="{{ route('login') }}" class="sg-mbn-item {{ $isMobProfileActive ? 'is-active' : '' }}" data-sg-auth-modal="login">
                <span class="sg-mbn-icon-wrap" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <circle cx="12" cy="9" r="3"/>
                        <path d="M7 18.5a5.5 5.5 0 0 1 10 0"/>
                    </svg>
                </span>
                <span class="sg-mbn-label">Profile</span>
            </a>
        @endauth
    </nav>

    {{-- Top-Anchored Mobile Search Overlay --}}
    <div id="sgMobSearchOverlay" class="sg-ms-overlay" aria-hidden="true" role="dialog" aria-label="Search groceries">
        <div class="sg-ms-backdrop" data-sg-ms-close></div>
        <div class="sg-ms-card">
            <div class="sg-ms-header">
                <span class="sg-ms-title">Search Smart Groceries</span>
                <button type="button" class="sg-ms-close" data-sg-ms-close aria-label="Close search">&times;</button>
            </div>

            <form action="{{ route('product.search') }}" method="get" class="sg-ms-form">
                <span class="sg-ms-input-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </span>
                <input type="text"
                       name="search"
                       id="search-mobile"
                       class="sg-ms-input"
                       value="{{ request('search') }}"
                       autocomplete="off"
                       placeholder="Search groceries, snacks..." />
                <button type="button" id="sgMobSearchClear" class="sg-ms-clear" aria-label="Clear search">&times;</button>
                <button type="submit" class="sg-ms-submit">Go</button>
            </form>

            <div id="searchProducts-mobile" class="sg-ms-results"></div>

            @include('front.body.search_modal_discovery', ['categories' => $mobNavCats, 'scope' => 'mobile'])
        </div>
    </div>

    {{-- Top-Anchored Mobile Location & Delivery Info Overlay --}}
    <div id="sgMobLocationOverlay" class="sg-ml-overlay" aria-hidden="true" role="dialog" aria-label="Delivery schedule and campuses">
        <div class="sg-ml-backdrop" data-sg-ml-close></div>
        <div class="sg-ml-card">
            <div class="sg-ml-header">
                <div class="sg-ml-title-wrap">
                    <span class="sg-ml-pin-badge" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </span>
                    <div>
                        <div class="sg-ml-title">Delivery &amp; Campus Info</div>
                        <div class="sg-ml-subtitle">Fast campus grocery delivery</div>
                    </div>
                </div>
                <button type="button" class="sg-ml-close" data-sg-ml-close aria-label="Close delivery info">&times;</button>
            </div>

            <div class="sg-ml-rows">
                <div class="sg-ml-row is-verified">
                    <span class="sg-ml-row-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </span>
                    <div class="sg-ml-row-text">
                        <strong>Paystack Verified</strong>
                        <span>Safe &amp; encrypted checkout</span>
                    </div>
                </div>

                <div class="sg-ml-row">
                    <span class="sg-ml-row-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </span>
                    <div class="sg-ml-row-text">
                        <strong>Delivery Schedule</strong>
                        <span>{{ $mobDeliveryDays }}</span>
                    </div>
                </div>
            </div>

            @if($mobCampuses->isNotEmpty())
                <div class="sg-ml-campus-section">
                    <div class="sg-ml-campus-head">
                        <span class="sg-ml-campus-label">Delivering To</span>
                        <span class="sg-ml-campus-count">{{ $mobCampuses->count() }} {{ $mobCampuses->count() === 1 ? 'campus' : 'campuses' }}</span>
                    </div>
                    <div class="sg-ml-campus-list">
                        @foreach($mobCampuses as $campusName)
                            <a href="{{ route('shop.page', ['campus' => $campusName]) }}" class="sg-ml-campus-chip">
                                {{ $campusName }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <a href="{{ route('user.track.order') }}" class="sg-ml-track-btn">
                <span class="sg-ml-track-left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                    <span>Track Your Order</span>
                </span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>

    {{-- Mobile Account Quick Sheet (Logged-in Users) --}}
    @auth
        @php
            $mobSheetName = trim((string) (Auth::user()->name ?? 'Student'));
            $mobSheetFirst = trim(explode(' ', $mobSheetName)[0] ?? '') ?: 'Student';
            $mobSheetInitial = strtoupper(mb_substr($mobSheetFirst, 0, 1));
        @endphp
        <div id="sgMobProfileSheet" class="sg-mp-overlay" aria-hidden="true" role="dialog" aria-label="Account quick menu">
            <div class="sg-mp-backdrop" data-sg-mp-close></div>
            <div class="sg-mp-sheet">
                <div class="sg-mp-head">
                    <div class="sg-mp-user">
                        <span class="sg-mp-avatar">{{ $mobSheetInitial }}</span>
                        <div class="sg-mp-user-meta">
                            <strong>Hi, {{ $mobSheetFirst }}</strong>
                            <span>{{ Auth::user()->email }}</span>
                        </div>
                    </div>
                    <button type="button" class="sg-mp-close" data-sg-mp-close aria-label="Close account menu">&times;</button>
                </div>

                <div class="sg-mp-grid">
                    <a href="{{ route('dashboard') }}" class="sg-mp-link">
                        <i class="fi fi-ss-home"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('user.order.page') }}" class="sg-mp-link">
                        <i class="fi fi-rs-order-history"></i>
                        <span>My Orders</span>
                    </a>
                    <a href="{{ route('user.track.order') }}" class="sg-mp-link">
                        <i class="fi fi-rs-map-location-track"></i>
                        <span>Track Order</span>
                    </a>
                    <a href="{{ route('return.order.page') }}" class="sg-mp-link">
                        <i class="fi fi-rr-truck-arrow-left"></i>
                        <span>Returns</span>
                    </a>
                </div>

                <a href="{{ route('user.logout') }}" class="sg-mp-logout">
                    <i class="fi fi-rs-sign-out"></i>
                    <span>Sign out</span>
                </a>
            </div>
        </div>
    @endauth
</div>

<style>
    @media (max-width: 991.98px) {
        body {
            padding-bottom: calc(88px + env(safe-area-inset-bottom, 0px)) !important;
        }
    }

    /* Floating Pill Dock */
    #sg-mob-bottom-nav.sg-mbn-dock {
        position: fixed;
        left: 50%;
        bottom: calc(12px + env(safe-area-inset-bottom, 0px));
        transform: translateX(-50%);
        width: calc(100% - 24px);
        max-width: 420px;
        height: 64px;
        padding: 0 8px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(18px) saturate(180%);
        -webkit-backdrop-filter: blur(18px) saturate(180%);
        border: 1px solid rgba(203, 213, 225, 0.85);
        box-shadow: 0 12px 32px -6px rgba(15, 23, 42, 0.16), 0 4px 12px -2px rgba(15, 23, 42, 0.08);
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        align-items: center;
        z-index: 9990;
        transition: transform 0.22s ease, opacity 0.22s ease;
    }

    body.modal-open #sg-mob-bottom-nav,
    body.sg-drawer-open #sg-mob-bottom-nav,
    body.sg-auth-modal-open #sg-mob-bottom-nav,
    body.mobile-menu-active #sg-mob-bottom-nav {
        opacity: 0 !important;
        pointer-events: none !important;
        transform: translate(-50%, 16px) !important;
    }

    .sg-mbn-item {
        position: relative;
        display: flex !important;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        height: 50px;
        padding: 4px 2px;
        margin: 0;
        border: none;
        border-radius: 999px;
        background: transparent;
        color: #64748b !important;
        text-decoration: none !important;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
        transition: background-color 0.16s ease, color 0.16s ease, transform 0.12s ease;
    }

    .sg-mbn-item:active {
        transform: scale(0.95);
    }

    .sg-mbn-item.is-active {
        background: #ecfdf5;
        color: #15803d !important;
    }

    .sg-mbn-item.sg-mbn-item--search.is-active {
        background: transparent;
        color: #15803d !important;
    }

    .sg-mbn-icon-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 22px;
    }

    .sg-mbn-label {
        font-size: 10.5px;
        font-weight: 700;
        line-height: 1;
        letter-spacing: -0.01em;
        white-space: nowrap;
    }

    .sg-mbn-badge {
        position: absolute;
        top: -5px;
        right: -9px;
        min-width: 17px;
        height: 17px;
        padding: 0 4px;
        border-radius: 999px;
        background: #ef4444;
        color: #ffffff;
        font-size: 9.5px;
        font-weight: 800;
        line-height: 17px;
        text-align: center;
        border: 1.5px solid #ffffff;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.35);
    }

    .sg-mbn-badge.is-empty {
        display: none !important;
    }

    /* Center Featured Search Orb */
    .sg-mbn-item--search {
        overflow: visible;
    }

    .sg-mbn-search-orb {
        width: 44px;
        height: 44px;
        margin-top: -18px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3bb77e 0%, #15803d 100%);
        color: #ffffff;
        border: 3px solid #ffffff;
        box-shadow: 0 8px 18px rgba(59, 183, 126, 0.38);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .sg-mbn-item--search.is-active .sg-mbn-search-orb,
    .sg-mbn-item--search:active .sg-mbn-search-orb {
        transform: scale(1.06);
        box-shadow: 0 10px 22px rgba(21, 128, 61, 0.45);
    }

    /* Search Overlay */
    .sg-ms-overlay {
        position: fixed;
        inset: 0;
        z-index: 10050;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 14px 12px;
    }

    .sg-ms-overlay.is-open {
        display: flex;
    }

    .sg-ms-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    .sg-ms-card {
        position: relative;
        width: 100%;
        max-width: 480px;
        margin: 0;
        max-height: calc(100vh - 32px);
        max-height: calc(100dvh - 32px);
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 14px;
        box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.28);
        animation: sgMobSheetDrop 0.18s ease-out;
    }

    @keyframes sgMobSheetDrop {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .sg-ms-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .sg-ms-title {
        font-size: 14px;
        font-weight: 800;
        color: #253d4e;
    }

    .sg-ms-close,
    .sg-mp-close,
    .sg-ml-close {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: none;
        background: #f1f5f9;
        color: #475569;
        font-size: 20px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .sg-ms-form {
        display: flex;
        align-items: center;
        gap: 6px;
        height: 44px;
        padding: 0 5px 0 12px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
    }

    .sg-ms-form:focus-within {
        background: #ffffff;
        border-color: #3bb77e;
        box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.16);
    }

    .sg-ms-input-icon {
        color: #64748b;
        display: inline-flex;
        flex-shrink: 0;
    }

    .sg-ms-input {
        flex: 1;
        min-width: 0;
        height: 100% !important;
        border: none !important;
        background: transparent !important;
        padding: 0 !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        color: #253d4e !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .sg-ms-clear {
        display: none;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: none;
        background: #e2e8f0;
        color: #475569;
        font-size: 15px;
        line-height: 1;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
    }

    .sg-ms-clear.is-visible {
        display: inline-flex;
    }

    #sgMobSearchOverlay button.sg-ms-submit {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 34px !important;
        min-height: 0 !important;
        min-width: 52px !important;
        padding: 0 16px !important;
        margin: 0 !important;
        line-height: 1 !important;
        border: none !important;
        border-radius: 999px !important;
        background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
        color: #ffffff !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        letter-spacing: 0.01em !important;
        white-space: nowrap !important;
        box-shadow: 0 4px 10px rgba(59, 183, 126, 0.25) !important;
        flex-shrink: 0;
        cursor: pointer;
    }

    #sgMobSearchOverlay button.sg-ms-submit:hover,
    #sgMobSearchOverlay button.sg-ms-submit:focus {
        background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
        filter: brightness(1.06);
    }

    #searchProducts-mobile.sg-ms-results {
        position: static !important;
        top: auto !important;
        left: auto !important;
        width: 100% !important;
        margin-top: 10px;
    }

    #searchProducts-mobile .sg-sd-panel {
        position: static !important;
        box-shadow: none !important;
        border: 1px solid #eef2f6 !important;
        border-radius: 14px !important;
        max-height: 46vh;
        overflow-y: auto;
    }

    .sg-ms-cats {
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
    }

    .sg-ms-cats-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 8px;
    }

    .sg-ms-cats-list {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .sg-ms-cat-chip {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155 !important;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
    }

    /* Profile Quick Sheet */
    .sg-mp-overlay {
        position: fixed;
        inset: 0;
        z-index: 10040;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 14px 12px;
    }

    .sg-mp-overlay.is-open {
        display: flex;
    }

    .sg-mp-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.36);
        backdrop-filter: blur(2.5px);
        -webkit-backdrop-filter: blur(2.5px);
    }

    .sg-mp-sheet {
        position: relative;
        width: 100%;
        max-width: 420px;
        max-height: calc(100vh - 32px);
        max-height: calc(100dvh - 32px);
        overflow-y: auto;
        margin: 0;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 16px;
        box-shadow: 0 22px 44px -10px rgba(15, 23, 42, 0.25);
        animation: sgMobSheetUp 0.18s ease-out;
    }

    @keyframes sgMobSheetUp {
        from { opacity: 0; transform: translateY(-8px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .sg-mp-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .sg-mp-user {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .sg-mp-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3bb77e 0%, #15803d 100%);
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sg-mp-user-meta {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .sg-mp-user-meta strong {
        font-size: 14px;
        font-weight: 800;
        color: #253d4e;
        line-height: 1.2;
    }

    .sg-mp-user-meta span {
        font-size: 11.5px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sg-mp-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 10px;
    }

    .sg-mp-link {
        display: flex !important;
        align-items: center;
        gap: 8px;
        padding: 11px 12px;
        border-radius: 13px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #253d4e !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
    }

    .sg-mp-link i {
        color: #3bb77e;
        font-size: 15px;
        line-height: 1;
    }

    .sg-mp-logout {
        display: flex !important;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        padding: 10px 14px;
        border-radius: 12px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
    }

    /* Mobile Location & Delivery Info Overlay */
    .sg-ml-overlay {
        position: fixed;
        inset: 0;
        z-index: 10010;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 14px 12px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }

    .sg-ml-overlay.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .sg-ml-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    .sg-ml-card {
        position: relative;
        width: 100%;
        max-width: 460px;
        margin: 0;
        max-height: calc(100vh - 32px);
        max-height: calc(100dvh - 32px);
        overflow-y: auto;
        background: rgba(255, 255, 255, 0.98);
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 16px;
        box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.28);
        transform: translateY(-10px) scale(0.98);
        transition: transform 0.22s ease;
    }

    .sg-ml-overlay.is-open .sg-ml-card {
        transform: translateY(0) scale(1);
    }

    .sg-ml-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .sg-ml-title-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .sg-ml-pin-badge {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #15803d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sg-ml-title {
        font-size: 14.5px;
        font-weight: 800;
        color: #253d4e;
        line-height: 1.2;
    }

    .sg-ml-subtitle {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        margin-top: 2px;
    }

    .sg-ml-rows {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 14px;
    }

    .sg-ml-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 13px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .sg-ml-row.is-verified {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .sg-ml-row-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #253d4e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sg-ml-row.is-verified .sg-ml-row-icon {
        border-color: #bbf7d0;
        color: #15803d;
    }

    .sg-ml-row-text {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .sg-ml-row-text strong {
        font-size: 13px;
        font-weight: 800;
        color: #253d4e;
        line-height: 1.25;
    }

    .sg-ml-row.is-verified .sg-ml-row-text strong {
        color: #15803d;
    }

    .sg-ml-row-text span {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        line-height: 1.35;
        margin-top: 2px;
        white-space: normal;
    }

    .sg-ml-campus-section {
        padding-top: 12px;
        border-top: 1px dashed #e2e8f0;
        margin-bottom: 14px;
    }

    .sg-ml-campus-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }

    .sg-ml-campus-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
    }

    .sg-ml-campus-count {
        font-size: 11px;
        font-weight: 700;
        color: #15803d;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        border-radius: 999px;
        padding: 2px 8px;
    }

    .sg-ml-campus-list {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .sg-ml-campus-chip {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 999px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        font-size: 12px;
        font-weight: 700;
        color: #253d4e !important;
        text-decoration: none !important;
    }

    .sg-ml-campus-chip:active {
        background: #dcfce7;
        border-color: #86efac;
        color: #15803d !important;
    }

    .sg-ml-track-btn {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 11px 14px;
        border-radius: 13px;
        background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
        color: #ffffff !important;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none !important;
        box-shadow: 0 8px 18px rgba(59, 183, 126, 0.25);
    }

    .sg-ml-track-left {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
</style>

<script>
    (function () {
        document.addEventListener('DOMContentLoaded', function () {
            var searchOverlay = document.getElementById('sgMobSearchOverlay');
            var searchTrigger = document.getElementById('sgMobSearchTrigger');
            var searchInput = document.getElementById('search-mobile');
            var searchClear = document.getElementById('sgMobSearchClear');
            var searchResults = document.getElementById('searchProducts-mobile');

            var profileSheet = document.getElementById('sgMobProfileSheet');
            var profileTrigger = document.getElementById('sgMobProfileTrigger');

            var locationOverlay = document.getElementById('sgMobLocationOverlay');
            var locationTrigger = document.getElementById('sgMobLocationTrigger');
            var mobDiscoveryWrap = document.querySelector('[data-sg-smd-wrap="mobile"]');

            function syncClearBtn() {
                if (!searchInput) return;
                var hasText = searchInput.value.trim().length > 0;
                if (searchClear) searchClear.classList.toggle('is-visible', hasText);
                if (mobDiscoveryWrap) mobDiscoveryWrap.classList.toggle('is-hidden', hasText);
            }

            function closeProfileSheet() {
                if (!profileSheet) return;
                profileSheet.classList.remove('is-open');
                profileSheet.setAttribute('aria-hidden', 'true');
                if (profileTrigger) profileTrigger.setAttribute('aria-expanded', 'false');
            }

            function closeLocationOverlay() {
                if (!locationOverlay) return;
                locationOverlay.classList.remove('is-open');
                locationOverlay.setAttribute('aria-hidden', 'true');
                if (locationTrigger) locationTrigger.setAttribute('aria-expanded', 'false');
            }

            function closeSearchOverlay() {
                if (!searchOverlay) return;
                searchOverlay.classList.remove('is-open');
                searchOverlay.setAttribute('aria-hidden', 'true');
                if (searchTrigger) searchTrigger.setAttribute('aria-expanded', 'false');
            }

            function openSearchOverlay() {
                closeProfileSheet();
                closeLocationOverlay();
                if (!searchOverlay) return;
                searchOverlay.classList.add('is-open');
                searchOverlay.setAttribute('aria-hidden', 'false');
                if (searchTrigger) searchTrigger.setAttribute('aria-expanded', 'true');
                syncClearBtn();
                if (searchInput) {
                    setTimeout(function () {
                        searchInput.focus();
                        var len = searchInput.value.length;
                        if (typeof searchInput.setSelectionRange === 'function') {
                            searchInput.setSelectionRange(len, len);
                        }
                    }, 40);
                }
            }

            if (searchTrigger) {
                searchTrigger.addEventListener('click', openSearchOverlay);
            }

            document.querySelectorAll('[data-sg-ms-close]').forEach(function (el) {
                el.addEventListener('click', closeSearchOverlay);
            });

            if (searchInput) {
                searchInput.addEventListener('input', syncClearBtn);
                syncClearBtn();
            }

            if (searchClear && searchInput) {
                searchClear.addEventListener('click', function () {
                    searchInput.value = '';
                    syncClearBtn();
                    if (searchResults) searchResults.innerHTML = '';
                    searchInput.focus();
                });
            }

            if (profileTrigger && profileSheet) {
                profileTrigger.addEventListener('click', function () {
                    closeSearchOverlay();
                    closeLocationOverlay();
                    var willOpen = !profileSheet.classList.contains('is-open');
                    profileSheet.classList.toggle('is-open', willOpen);
                    profileSheet.setAttribute('aria-hidden', willOpen ? 'false' : 'true');
                    profileTrigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                });

                document.querySelectorAll('[data-sg-mp-close]').forEach(function (el) {
                    el.addEventListener('click', closeProfileSheet);
                });
            }

            if (locationTrigger && locationOverlay) {
                locationTrigger.addEventListener('click', function () {
                    closeSearchOverlay();
                    closeProfileSheet();
                    var willOpen = !locationOverlay.classList.contains('is-open');
                    locationOverlay.classList.toggle('is-open', willOpen);
                    locationOverlay.setAttribute('aria-hidden', willOpen ? 'false' : 'true');
                    locationTrigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                });

                document.querySelectorAll('[data-sg-ml-close]').forEach(function (el) {
                    el.addEventListener('click', closeLocationOverlay);
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeSearchOverlay();
                    closeProfileSheet();
                    closeLocationOverlay();
                }
            });
        });
    })();
</script>
