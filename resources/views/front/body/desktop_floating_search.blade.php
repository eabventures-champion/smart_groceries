{{-- Desktop Floating Search Button (Aligned with SG Panel) & Spotlight Modal (>= 992px) --}}
@php
    $deskSearchCats = \Illuminate\Support\Facades\Cache::remember('all_categories_menu_with_sub', 86400, function() {
        return App\Models\Category::with(['subcategories' => function($query) {
            $query->orderBy('subcategory_name', 'ASC');
        }])->orderBy('category_name', 'ASC')->get();
    })->take(6);

    $deskFloatCartQty = 0;
    try {
        $deskFloatCartQty = (int) \Gloudemans\Shoppingcart\Facades\Cart::count();
    } catch (\Throwable $e) {
        $deskFloatCartQty = 0;
    }

    $deskFloatWishQty = 0;
    if (\Illuminate\Support\Facades\Auth::check()) {
        try {
            $deskFloatWishQty = (int) \App\Models\WishList::where('user_id', \Illuminate\Support\Facades\Auth::id())->count();
        } catch (\Throwable $e) {
            $deskFloatWishQty = 0;
        }
    }
@endphp

<div class="d-none d-lg-block" id="sgDeskFloatSearchRoot">
    {{-- Floating Quick Dock Aligned on Same Horizontal Line as SG Panel --}}
    <nav id="sgDeskFloatDock" class="sg-dfs-dock" aria-label="Quick search, wishlist, and cart">
        <button type="button"
                id="sgDeskFloatSearchBtn"
                class="sg-dfs-item sg-dfs-item--search"
                aria-label="Search products"
                aria-expanded="false"
                aria-controls="sgDeskSearchOverlay">
            <span class="sg-dfs-icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </span>
            <span class="sg-dfs-label">Search</span>
        </button>

        <span class="sg-dfs-sep" aria-hidden="true"></span>

        <a href="{{ route('wishlist') }}" class="sg-dfs-item sg-dfs-item--link" aria-label="Wishlist">
            <span class="sg-dfs-icon-wrap" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
                <span class="sg-dfs-badge {{ $deskFloatWishQty <= 0 ? 'is-empty' : '' }}" id="wishQty-desk-float">{{ $deskFloatWishQty }}</span>
            </span>
            <span class="sg-dfs-label">Wishlist</span>
        </a>

        <span class="sg-dfs-sep" aria-hidden="true"></span>

        <a href="{{ route('mycart') }}" class="sg-dfs-item sg-dfs-item--link" aria-label="Shopping Cart">
            <span class="sg-dfs-icon-wrap" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <span class="sg-dfs-badge sg-dfs-badge--cart {{ $deskFloatCartQty <= 0 ? 'is-empty' : '' }}" id="cartQty-desk-float">{{ $deskFloatCartQty }}</span>
            </span>
            <span class="sg-dfs-label">Cart</span>
        </a>
    </nav>

    {{-- Desktop Search Spotlight Modal --}}
    <div id="sgDeskSearchOverlay" class="sg-ds-overlay" aria-hidden="true" role="dialog" aria-label="Search Smart Groceries">
        <div class="sg-ds-backdrop" data-sg-ds-close></div>
        <div class="sg-ds-card">
            <div class="sg-ds-header">
                <div class="sg-ds-header-left">
                    <span class="sg-ds-dot" aria-hidden="true"></span>
                    <span class="sg-ds-title">Search Smart Groceries</span>
                </div>
                <button type="button" class="sg-ds-close" data-sg-ds-close aria-label="Close search">&times;</button>
            </div>

            <form action="{{ route('product.search') }}" method="get" class="sg-ds-form">
                <span class="sg-ds-input-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </span>
                <input type="text"
                       name="search"
                       id="search-floating-desktop"
                       class="sg-ds-input"
                       value="{{ request('search') }}"
                       autocomplete="off"
                       placeholder="Search Milo, noodles, drinks, snacks..." />
                <button type="button" id="sgDeskSearchClear" class="sg-ds-clear" aria-label="Clear search">&times;</button>
                <button type="submit" class="sg-ds-submit">Search</button>
            </form>

            <div id="searchProducts-floating-desktop" class="sg-ds-results"></div>

            @include('front.body.search_modal_discovery', ['categories' => $deskSearchCats, 'scope' => 'desktop'])
        </div>
    </div>
</div>

<style>
    /* Floating Quick Dock Aligned with #sg-mob-radial-fab (bottom: 72px, height: 62px -> center 103px) */
    #sgDeskFloatDock.sg-dfs-dock {
        position: fixed;
        left: 18px;
        right: auto;
        bottom: 77px;
        height: 52px;
        padding: 0 8px 0 6px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1.5px solid #cbd5e1;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14);
        display: inline-flex;
        align-items: center;
        gap: 2px;
        z-index: 9997;
        opacity: 0;
        pointer-events: none;
        transform: translateY(10px) scale(0.92);
        transition: opacity 0.22s ease, transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.16s ease, box-shadow 0.16s ease;
    }

    #sgDeskFloatDock.sg-dfs-dock.is-visible {
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0) scale(1);
    }

    #sgDeskFloatDock.sg-dfs-dock:hover {
        border-color: #3bb77e;
        box-shadow: 0 14px 30px rgba(59, 183, 126, 0.22);
    }

    .sg-dfs-item {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        height: 40px !important;
        margin: 0 !important;
        border: none !important;
        border-radius: 999px !important;
        background: transparent !important;
        color: #253d4e !important;
        text-decoration: none !important;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.16s ease, color 0.16s ease, transform 0.12s ease;
    }

    .sg-dfs-item:hover {
        background: #f0fdf4 !important;
        color: #15803d !important;
    }

    .sg-dfs-item:active {
        transform: scale(0.96);
    }

    .sg-dfs-item--search {
        padding: 0 12px 0 2px !important;
        gap: 8px;
    }

    .sg-dfs-item--link {
        padding: 0 12px !important;
        gap: 7px;
    }

    .sg-dfs-sep {
        width: 1px;
        height: 22px;
        background: #e2e8f0;
        margin: 0 2px;
        flex-shrink: 0;
    }

    .sg-dfs-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3bb77e 0%, #15803d 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(59, 183, 126, 0.32);
    }

    .sg-dfs-icon-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #334155;
        flex-shrink: 0;
        transition: color 0.16s ease;
    }

    .sg-dfs-item--link:hover .sg-dfs-icon-wrap {
        color: #15803d;
    }

    .sg-dfs-badge {
        position: absolute;
        top: -6px;
        right: -8px;
        min-width: 17px;
        height: 17px;
        padding: 0 4px;
        border-radius: 999px;
        background: #ef4444;
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid #ffffff;
        box-shadow: 0 2px 5px rgba(15, 23, 42, 0.16);
    }

    .sg-dfs-badge--cart {
        background: #3bb77e;
    }

    .sg-dfs-badge.is-empty {
        background: #94a3b8;
    }

    .sg-dfs-label {
        font-size: 13px;
        font-weight: 800;
        color: inherit;
        line-height: 1;
        white-space: nowrap;
    }

    /* Hide floating quick dock when modals, drawers, or radial hub are open */
    body.modal-open #sgDeskFloatDock,
    body.sg-drawer-open #sgDeskFloatDock,
    body.sg-radial-open #sgDeskFloatDock,
    body.sg-auth-modal-open #sgDeskFloatDock {
        opacity: 0 !important;
        pointer-events: none !important;
        transform: translateY(10px) scale(0.92) !important;
    }

    /* Desktop Spotlight Modal */
    .sg-ds-overlay {
        position: fixed;
        inset: 0;
        z-index: 10055;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .sg-ds-overlay.is-open {
        display: flex;
    }

    .sg-ds-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.48);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    .sg-ds-card {
        position: relative;
        width: 100%;
        max-width: 660px;
        max-height: calc(100vh - 48px);
        max-height: calc(100dvh - 48px);
        overflow-y: auto;
        margin: 0;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 18px 20px;
        box-shadow: 0 28px 65px -16px rgba(15, 23, 42, 0.3);
        animation: sgDeskSearchPop 0.18s ease-out;
    }

    @keyframes sgDeskSearchPop {
        from { opacity: 0; transform: translateY(-10px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .sg-ds-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .sg-ds-header-left {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .sg-ds-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #3bb77e;
        box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.2);
    }

    .sg-ds-title {
        font-size: 15px;
        font-weight: 800;
        color: #253d4e;
    }

    .sg-ds-close {
        width: 32px;
        height: 32px;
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
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .sg-ds-close:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .sg-ds-form {
        display: flex;
        align-items: center;
        gap: 8px;
        height: 48px;
        padding: 0 6px 0 15px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
    }

    .sg-ds-form:focus-within {
        background: #ffffff;
        border-color: #3bb77e;
        box-shadow: 0 0 0 3.5px rgba(59, 183, 126, 0.16);
    }

    .sg-ds-input-icon {
        color: #64748b;
        display: inline-flex;
        flex-shrink: 0;
    }

    .sg-ds-input {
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

    .sg-ds-clear {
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

    .sg-ds-clear.is-visible {
        display: inline-flex;
    }

    #sgDeskSearchOverlay button.sg-ds-submit {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 36px !important;
        min-height: 0 !important;
        padding: 0 20px !important;
        margin: 0 !important;
        line-height: 1 !important;
        border: none !important;
        border-radius: 999px !important;
        background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
        color: #ffffff !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        white-space: nowrap !important;
        flex-shrink: 0;
        cursor: pointer;
        transition: filter 0.15s ease;
    }

    #sgDeskSearchOverlay button.sg-ds-submit:hover,
    #sgDeskSearchOverlay button.sg-ds-submit:focus {
        background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
        filter: brightness(1.06);
    }

    #searchProducts-floating-desktop.sg-ds-results {
        position: static !important;
        width: 100% !important;
        margin-top: 10px;
    }

    #searchProducts-floating-desktop .sg-sd-panel {
        position: static !important;
        box-shadow: none !important;
        border: 1px solid #eef2f6 !important;
        border-radius: 14px !important;
        max-height: 48vh;
        overflow-y: auto;
    }

    .sg-ds-cats {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed #e2e8f0;
    }

    .sg-ds-cats-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 8px;
    }

    .sg-ds-cats-list {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .sg-ds-cat-chip {
        display: inline-flex;
        align-items: center;
        padding: 6px 13px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155 !important;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
    }

    .sg-ds-cat-chip:hover {
        border-color: #3bb77e;
        background: #f0fdf4;
        color: #15803d !important;
    }
</style>

<script>
    (function () {
        document.addEventListener('DOMContentLoaded', function () {
            var floatDock = document.getElementById('sgDeskFloatDock');
            var floatBtn = document.getElementById('sgDeskFloatSearchBtn');
            var overlay = document.getElementById('sgDeskSearchOverlay');
            var input = document.getElementById('search-floating-desktop');
            var clearBtn = document.getElementById('sgDeskSearchClear');
            var resultsEl = document.getElementById('searchProducts-floating-desktop');
            var navSearch = document.querySelector('.sg-nav-search');
            var radialRoot = document.getElementById('sg-mobile-radial-root');

            if (!floatDock || !floatBtn || !overlay) return;

            function setButtonVisible(visible) {
                var isDesktop = window.innerWidth >= 992;
                var shouldShow = isDesktop && visible;
                floatDock.classList.toggle('is-visible', shouldShow);
                document.body.classList.toggle('sg-desk-search-fab-visible', shouldShow);
            }

            function checkNavbarSearchVisibility() {
                if (window.innerWidth < 992) {
                    setButtonVisible(false);
                    return;
                }
                if (!navSearch) {
                    setButtonVisible(window.scrollY > 120);
                    return;
                }
                var rect = navSearch.getBoundingClientRect();
                var outOfView = rect.height === 0 || rect.bottom <= 0;
                setButtonVisible(outOfView);
            }

            if (navSearch && 'IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    var entry = entries[0];
                    setButtonVisible(entry ? !entry.isIntersecting : false);
                }, { threshold: 0 });
                observer.observe(navSearch);
            }

            window.addEventListener('scroll', checkNavbarSearchVisibility, { passive: true });
            window.addEventListener('resize', checkNavbarSearchVisibility, { passive: true });
            checkNavbarSearchVisibility();

            if (radialRoot && 'MutationObserver' in window) {
                var radialObserver = new MutationObserver(function () {
                    document.body.classList.toggle('sg-radial-open', radialRoot.classList.contains('is-open'));
                });
                radialObserver.observe(radialRoot, { attributes: true, attributeFilter: ['class'] });
            }

            var deskDiscoveryWrap = document.querySelector('[data-sg-smd-wrap="desktop"]');

            function syncClear() {
                if (!input) return;
                var hasText = input.value.trim().length > 0;
                if (clearBtn) clearBtn.classList.toggle('is-visible', hasText);
                if (deskDiscoveryWrap) deskDiscoveryWrap.classList.toggle('is-hidden', hasText);
            }

            function closeDesktopSearch() {
                overlay.classList.remove('is-open');
                overlay.setAttribute('aria-hidden', 'true');
                floatBtn.setAttribute('aria-expanded', 'false');
            }

            function openDesktopSearch() {
                overlay.classList.add('is-open');
                overlay.setAttribute('aria-hidden', 'false');
                floatBtn.setAttribute('aria-expanded', 'true');
                syncClear();
                if (input) {
                    setTimeout(function () {
                        input.focus();
                        var len = input.value.length;
                        if (typeof input.setSelectionRange === 'function') {
                            input.setSelectionRange(len, len);
                        }
                    }, 30);
                }
            }

            floatBtn.addEventListener('click', openDesktopSearch);

            document.querySelectorAll('[data-sg-ds-close]').forEach(function (el) {
                el.addEventListener('click', closeDesktopSearch);
            });

            if (input) {
                input.addEventListener('input', syncClear);
                syncClear();
            }

            if (clearBtn && input) {
                clearBtn.addEventListener('click', function () {
                    input.value = '';
                    syncClear();
                    if (resultsEl) resultsEl.innerHTML = '';
                    input.focus();
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
                    closeDesktopSearch();
                }
            });
        });
    })();
</script>
