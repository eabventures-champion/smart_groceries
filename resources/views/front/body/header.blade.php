   <header class="header-area header-style-1 header-height-2" style="background-color: #351313;">

       <div class="mobile-promotion">
           {{-- <span>
               Leave <strong>the</strong> grocery <strong>shopping</strong> to us.
            </span> --}}
           <span>
               <img class="mobile_name" src="{{ asset('front/assets/imgs/theme/smart_8i.png') }}" />
               <p style="font-size: .65rem !important; color:white;">Your Trusted Campus Grocery Partner!</p>
           </span>

       </div>

        {{-- Information at the top --}}
       {{-- Large screen - Header 1 --}}
       <div class="header-top header-top-ptb-1 d-none d-lg-block sg-topbar">
           <div class="container">
               <div class="sg-topbar-inner">
                   {{-- Left Utility Links --}}
                   <nav class="sg-topbar-links" aria-label="Quick links">
                       <a href="{{ route('mycart') }}" class="sg-topbar-link">
                           <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                               <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                               <line x1="3" y1="6" x2="21" y2="6"></line>
                               <path d="M16 10a4 4 0 0 1-8 0"></path>
                           </svg>
                           <span>My Cart</span>
                       </a>
                       <span class="sg-topbar-dot" aria-hidden="true"></span>
                       <a href="{{ route('user.track.order') }}" class="sg-topbar-link">
                           <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                               <rect x="1" y="3" width="15" height="13"></rect>
                               <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                               <circle cx="5.5" cy="18.5" r="2.5"></circle>
                               <circle cx="18.5" cy="18.5" r="2.5"></circle>
                           </svg>
                           <span>Order Tracking</span>
                       </a>
                       <span class="sg-topbar-dot" aria-hidden="true"></span>
                       <a href="{{ auth()->check() ? route('user.complaints') : route('login') }}" class="sg-topbar-link">
                           <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                               <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                           </svg>
                           <span>Complaints &amp; Suggestions</span>
                       </a>
                   </nav>

                   {{-- Center Announcement Pill Ticker --}}
                   @php
                       $topbarAnnouncements = \App\Models\SiteSetting::getTopbarAnnouncements();
                   @endphp
                   <div class="sg-topbar-ticker-wrap">
                       <span class="sg-topbar-pulse" aria-hidden="true"></span>
                       <div id="sg-topbar-ticker" class="sg-topbar-ticker">
                           <ul>
                               @foreach($topbarAnnouncements as $idx => $announcement)
                                   <li class="{{ $idx === 0 ? 'is-active' : '' }}">{{ $announcement }}</li>
                               @endforeach
                           </ul>
                       </div>
                   </div>

                   {{-- Right Support Hotline --}}
                   @php
                       $rawSupportPhone = (string) ($setting->support_phone ?? '');
                       $firstSupportPhone = trim(explode('/', $rawSupportPhone)[0] ?? $rawSupportPhone);
                       $telHref = preg_replace('/[^0-9+]/', '', $firstSupportPhone);
                   @endphp
                   <div class="sg-topbar-support">
                       <span class="sg-topbar-help-label">Need help?</span>
                       <a href="{{ $telHref ? 'tel:' . $telHref : 'javascript:;' }}" class="sg-topbar-phone-pill">
                           <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                               <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                           </svg>
                           <span>{{ $setting->support_phone }}</span>
                       </a>
                   </div>
               </div>
           </div>
       </div>
       {{-- End of Large Screen - Header 1 --}}


       {{-- Large screen - Header 2 --}}
       <div class="header-middle header-middle-ptb-1 d-none d-lg-block sg-navbar">
           <div class="container">
               <div class="sg-nav-inner">
                   {{-- Brand Lockup --}}
                   <a href="{{ url('/') }}" class="sg-brand" aria-label="Smart Groceries Home">
                       <span class="sg-brand-icon-wrap">
                           <img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" class="sg-brand-icon" />
                       </span>
                       <span class="sg-brand-text-wrap">
                           <img src="{{ asset('front/assets/imgs/theme/smart_8i.png') }}" alt="Smart Groceries" class="sg-brand-wordmark" />
                           <span class="sg-brand-tagline"><span class="sg-tagline-dot"></span>Campus Groceries • Fast Delivery</span>
                       </span>
                   </a>

                   {{-- Elevated Pill Search Bar --}}
                   <div class="sg-nav-search">
                       <form action="{{ route('product.search') }}" method="get" class="sg-search-form">
                           <span class="sg-search-leading-icon" aria-hidden="true">
                               <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                   <circle cx="11" cy="11" r="8"></circle>
                                   <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                               </svg>
                           </span>
                           <input type="text"
                               onfocus="search_result_show()"
                               onblur="search_result_hide()"
                               name="search"
                               id="search"
                               class="sg-search-input"
                               value="{{ request('search') }}"
                               autocomplete="off"
                               placeholder="Search Milo, noodles, drinks, snacks..." />
                           <button type="submit" class="sg-search-submit" aria-label="Search">
                               <span>Search</span>
                           </button>
                           <div id="searchProducts"></div>
                       </form>
                   </div>

                   @php
                       $sgHeaderCartQty = 0;
                       try {
                           $sgHeaderCartQty = (int) \Gloudemans\Shoppingcart\Facades\Cart::count();
                       } catch (\Throwable $e) {
                           $sgHeaderCartQty = 0;
                       }
                       $sgHeaderWishQty = 0;
                       if (\Illuminate\Support\Facades\Auth::check()) {
                           try {
                               $sgHeaderWishQty = (int) \App\Models\WishList::where('user_id', \Illuminate\Support\Facades\Auth::id())->count();
                           } catch (\Throwable $e) {
                               $sgHeaderWishQty = 0;
                           }
                       }
                   @endphp
                   {{-- Right Actions Cluster --}}
                   <div class="sg-nav-actions">
                       {{-- Wishlist --}}
                       <div class="header-action-icon-2 sg-action-slot">
                           <a href="{{ route('wishlist') }}" class="sg-action-pill" aria-label="Wishlist">
                               <span class="sg-action-icon">
                                   <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                       <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                   </svg>
                                   <span class="sg-count-badge" id="wishQty">{{ $sgHeaderWishQty }}</span>
                               </span>
                               <span class="sg-action-label">Wishlist</span>
                           </a>
                       </div>

                       {{-- Cart + Mini Cart Dropdown --}}
                       <div class="header-action-icon-2 sg-action-slot">
                           <a class="mini-cart-icon sg-action-pill" href="{{ route('mycart') }}" aria-label="Shopping Cart">
                               <span class="sg-action-icon">
                                   <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                       <circle cx="9" cy="21" r="1"></circle>
                                       <circle cx="20" cy="21" r="1"></circle>
                                       <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                   </svg>
                                   <span class="sg-count-badge sg-count-badge--green" id="cartQty">{{ $sgHeaderCartQty }}</span>
                               </span>
                               <span class="sg-action-label">Cart</span>
                           </a>
                           <div class="cart-dropdown-wrap cart-dropdown-hm2 sg-minicart-wrap" style="right: -10px !important;">
                               <div class="sg-mc-header">
                                   <span class="sg-mc-title">Shopping Cart</span>
                                   <span class="sg-mc-badge"><span id="miniCartHeaderQty">{{ $sgHeaderCartQty }}</span> items</span>
                               </div>
                               <div id="miniCart" class="sg-mc-body"></div>
                               <div class="sg-mc-footer">
                                   <div class="sg-mc-total-row">
                                       <span class="sg-mc-total-label">Subtotal</span>
                                       <span class="sg-mc-total-val">Gh <span id="cartSubTotal">0.00</span></span>
                                   </div>
                                   <div class="sg-mc-actions">
                                       <a href="{{ route('mycart') }}" class="sg-mc-btn-view">View Cart</a>
                                       <a href="{{ route('checkout') }}" class="sg-mc-btn-checkout">
                                           <span>Checkout</span>
                                           <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                       </a>
                                   </div>
                               </div>
                           </div>
                       </div>

                       <span class="sg-nav-divider" aria-hidden="true"></span>

                       {{-- Auth / Account --}}
                       @auth
                           @php
                               $firstName = trim(explode(' ', trim((string) (Auth::user()->name ?? '')))[0] ?? '');
                               $userInitial = $firstName !== '' ? strtoupper(mb_substr($firstName, 0, 1)) : 'U';
                           @endphp
                           <div class="header-action-icon-2 sg-action-slot">
                               <a href="{{ route('dashboard') }}" class="sg-auth-account-btn">
                                   <span class="sg-auth-avatar">{{ $userInitial }}</span>
                                   <span class="sg-action-label">{{ $firstName !== '' ? 'Hi, ' . \Illuminate\Support\Str::limit($firstName, 10, '') : 'My Account' }}</span>
                                   <svg class="sg-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                       <polyline points="6 9 12 15 18 9"></polyline>
                                   </svg>
                               </a>
                               <div class="cart-dropdown-wrap cart-dropdown-hm2 account-dropdown">
                                   <ul>
                                       <li>
                                           <a href="{{ route('dashboard') }}">
                                               <i class="fi fi-ss-home"></i><span>Dashboard</span>
                                           </a>
                                       </li>
                                       <li>
                                           <a href="{{ route('user.order.page') }}">
                                               <i class="fi fi-rs-order-history"></i><span>My Orders</span>
                                           </a>
                                       </li>
                                       <li>
                                           <a href="{{ route('user.logout') }}">
                                               <i class="fi fi-rs-sign-out"></i><span>Sign out</span>
                                           </a>
                                       </li>
                                   </ul>
                               </div>
                           </div>
                       @else
                           <div class="sg-auth-group">
                               <a href="{{ route('login') }}" class="sg-btn-login" data-sg-auth-modal="login">
                                   <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                       <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                       <circle cx="12" cy="7" r="4"></circle>
                                   </svg>
                                   <span>Log In</span>
                               </a>
                               <a href="{{ route('register') }}" class="sg-btn-register" data-sg-auth-modal="register">
                                   <span>Register</span>
                               </a>
                           </div>
                       @endauth
                   </div>
               </div>
           </div>
       </div>
       {{-- End of Large Screen - Header 2 --}}


       {{-- Large screen - Header 3 --}}
       {{-- Stickable header --}}
       @php
            $categories = \Illuminate\Support\Facades\Cache::remember('all_categories_menu_with_sub', 86400, function() {
                return App\Models\Category::with(['subcategories' => function($query) {
                    $query->orderBy('subcategory_name', 'ASC');
                }])->orderBy('category_name', 'ASC')->get();
            });
       @endphp
        <div class="header-bottom header-bottom-bg-color sticky-bar sg-subnav">
           <div class="container">
               <div class="header-wrap header-space-between position-relative sg-subnav-wrap">


                   {{-- For mobile --}}
                   <div class="logo logo-width-1 d-block d-lg-none">
                       <a href="/"><img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}"
                               alt="logo" />
                       </a>
                   </div>


                   {{-- Large screen - line 3 --}}
                   {{-- Not showing on mobile --}}
                   <div class="header-nav d-none d-lg-flex sg-subnav-inner">

                       {{-- Category Button & Redesigned 2-Pane Mega Dropdown --}}
                       @php
                           $catCount = $categories->count();
                       @endphp
                       <div class="main-categori-wrap d-none d-lg-block sg-cat-wrap">
                           <a class="categories-button-active sg-cat-trigger" href="javascript:;">
                               <span class="sg-cat-trigger-icon" aria-hidden="true">
                                   <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                       <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                                       <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                                       <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                                       <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                                   </svg>
                               </span>
                               <span>All Categories</span>
                               <i class="fi-rs-angle-down sg-cat-caret"></i>
                           </a>

                           <div class="categories-dropdown-wrap categories-dropdown-active-large font-heading sg-cat-dropdown" id="sgCatMegaDropdown">
                               <div class="sg-cat-mega-layout">
                                   {{-- Left Pane: Categories List --}}
                                   <div class="sg-cat-left-pane">
                                       <div class="sg-cat-dropdown-header">
                                           <span class="sg-cat-dropdown-title">Shop by Category</span>
                                           <span class="sg-cat-dropdown-count">{{ $catCount }} {{ $catCount === 1 ? 'category' : 'categories' }}</span>
                                       </div>

                                       <div class="sg-cat-grid">
                                           @foreach ($categories as $category)
                                               @php
                                                   $subCount = $category->subcategories ? $category->subcategories->count() : 0;
                                               @endphp
                                               <a href="{{ url('product/category/' . $category->id . '/' . $category->category_slug) }}"
                                                  class="sg-cat-card"
                                                  data-cat-pane="sg-subpane-{{ $category->id }}">
                                                   <span class="sg-cat-thumb-wrap">
                                                       <img src="{{ asset($category->category_photo) }}" alt="{{ $category->category_name }}" class="sg-cat-thumb" loading="lazy" />
                                                   </span>
                                                   <span class="sg-cat-text-col">
                                                       <span class="sg-cat-name">{{ $category->category_name }}</span>
                                                       @if($subCount > 0)
                                                           <span class="sg-cat-subcount">{{ $subCount }} {{ $subCount === 1 ? 'section' : 'sections' }}</span>
                                                       @endif
                                                   </span>
                                                   <span class="sg-cat-arrow" aria-hidden="true">
                                                       <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                                           <polyline points="9 18 15 12 9 6"></polyline>
                                                       </svg>
                                                   </span>
                                               </a>
                                           @endforeach
                                       </div>

                                       <div class="sg-cat-dropdown-footer">
                                           <a href="{{ route('shop.page') }}" class="sg-cat-all-link">
                                               <span>Explore Full Shop</span>
                                               <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                                   <line x1="5" y1="12" x2="19" y2="12"></line>
                                                   <polyline points="12 5 19 12 12 19"></polyline>
                                               </svg>
                                           </a>
                                       </div>
                                   </div>

                                   {{-- Right Flyout Pane: Projected Subcategories --}}
                                   <div class="sg-cat-right-pane" id="sgCatRightPane">
                                       @foreach ($categories as $category)
                                           @php
                                               $subs = $category->subcategories ?? collect();
                                           @endphp
                                           <div class="sg-subpane" id="sg-subpane-{{ $category->id }}">
                                               <div class="sg-subpane-header">
                                                   <div class="sg-subpane-head-left">
                                                       <span class="sg-subpane-thumb">
                                                           <img src="{{ asset($category->category_photo) }}" alt="{{ $category->category_name }}" loading="lazy" />
                                                       </span>
                                                       <div>
                                                           <div class="sg-subpane-title">{{ $category->category_name }}</div>
                                                           <div class="sg-subpane-subtitle">
                                                               {{ $subs->isNotEmpty() ? 'Choose a subcategory' : 'Browse category items' }}
                                                           </div>
                                                       </div>
                                                   </div>
                                                   <a href="{{ url('product/category/' . $category->id . '/' . $category->category_slug) }}" class="sg-subpane-viewall">
                                                       View all &rarr;
                                                   </a>
                                               </div>

                                               @if($subs->isNotEmpty())
                                                   <div class="sg-subpane-grid">
                                                       @foreach($subs as $sub)
                                                           <a href="{{ url('product/subcategory/' . $sub->id . '/' . $sub->subcategory_slug) }}" class="sg-sub-chip">
                                                               <span class="sg-sub-dot" aria-hidden="true"></span>
                                                               <span class="sg-sub-label">{{ $sub->subcategory_name }}</span>
                                                               <svg class="sg-sub-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                                                   <polyline points="9 18 15 12 9 6"></polyline>
                                                               </svg>
                                                           </a>
                                                       @endforeach
                                                   </div>
                                               @else
                                                   <div class="sg-subpane-empty">
                                                       <p>Explore all fresh products available under <strong>{{ $category->category_name }}</strong>.</p>
                                                       <a href="{{ url('product/category/' . $category->id . '/' . $category->category_slug) }}" class="sg-subpane-cta">
                                                           Shop {{ $category->category_name }} &rarr;
                                                       </a>
                                                   </div>
                                               @endif
                                           </div>
                                       @endforeach
                                   </div>
                               </div>
                           </div>
                       </div>
                       {{-- End of Category Button --}}

                       {{-- Main Navigation Menu --}}
                       <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block font-heading sg-main-menu">
                           <nav>
                               <ul>
                                   <li>
                                       <a class="{{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                                   </li>
                                   <li>
                                       <a class="{{ request()->routeIs('shop.page') ? 'active' : '' }}" href="{{ route('shop.page') }}">Shop</a>
                                   </li>

                                   @php
                                        $categories_nav = \Illuminate\Support\Facades\Cache::remember('categories_nav_5', 86400, function() {
                                            return App\Models\Category::with(['subcategories' => function($query) {
                                                $query->has('products');
                                            }])->orderBy('category_name', 'ASC')
                                                ->limit(5)
                                                ->get();
                                        });
                                   @endphp

                                   @foreach ($categories_nav as $category)
                                       @php
                                           $hasSubs = $category->subcategories && $category->subcategories->isNotEmpty();
                                           $isCurrentCat = request()->is('product/category/' . $category->id . '/*');
                                       @endphp
                                       <li>
                                           <a class="{{ $isCurrentCat ? 'active' : '' }}"
                                               href="{{ url('product/category/' . $category->id . '/' . $category->category_slug) }}">
                                               {{ $category->category_name }}
                                               @if($hasSubs)
                                                   <i class="fi-rs-angle-down"></i>
                                               @endif
                                           </a>

                                           @if($hasSubs)
                                               <ul class="sub-menu sg-submenu">
                                                   @foreach ($category->subcategories as $subcategory)
                                                       <li>
                                                           <a href="{{ url('product/subcategory/' . $subcategory->id . '/' . $subcategory->subcategory_slug) }}">
                                                               {{ $subcategory->subcategory_name }}
                                                           </a>
                                                       </li>
                                                   @endforeach
                                                   <li class="sg-submenu-divider"></li>
                                                   <li>
                                                       <a class="sg-submenu-view-all" href="{{ url('product/category/' . $category->id . '/' . $category->category_slug) }}">
                                                           View all {{ $category->category_name }} &rarr;
                                                       </a>
                                                   </li>
                                               </ul>
                                           @endif
                                       </li>
                                   @endforeach

                                   {{--
                              <li class="position-static">
                                 <a href="#">Mega menu <i class="fi-rs-angle-down"></i></a>
                                 <ul class="mega-menu">
                                    <li class="sub-mega-menu sub-mega-menu-width-22">
                                       <a class="menu-title" href="#">Fruit & Vegetables</a>
                                       <ul>
                                          <li><a href="shop-product-right.html">Meat & Poultry</a></li>
                                          <li><a href="shop-product-right.html">Fresh Vegetables</a></li>
                                          <li><a href="shop-product-right.html">Herbs & Seasonings</a></li>
                                          <li><a href="shop-product-right.html">Cuts & Sprouts</a></li>
                                          <li><a href="shop-product-right.html">Exotic Fruits & Veggies</a></li>
                                          <li><a href="shop-product-right.html">Packaged Produce</a></li>
                                       </ul>
                                    </li>
                                    <li class="sub-mega-menu sub-mega-menu-width-22">
                                       <a class="menu-title" href="#">Breakfast & Dairy</a>
                                       <ul>
                                          <li><a href="shop-product-right.html">Milk & Flavoured Milk</a></li>
                                          <li><a href="shop-product-right.html">Butter and Margarine</a></li>
                                          <li><a href="shop-product-right.html">Eggs Substitutes</a></li>
                                          <li><a href="shop-product-right.html">Marmalades</a></li>
                                          <li><a href="shop-product-right.html">Sour Cream</a></li>
                                          <li><a href="shop-product-right.html">Cheese</a></li>
                                       </ul>
                                    </li>
                                    <li class="sub-mega-menu sub-mega-menu-width-22">
                                       <a class="menu-title" href="#">Meat & Seafood</a>
                                       <ul>
                                          <li><a href="shop-product-right.html">Breakfast Sausage</a></li>
                                          <li><a href="shop-product-right.html">Dinner Sausage</a></li>
                                          <li><a href="shop-product-right.html">Chicken</a></li>
                                          <li><a href="shop-product-right.html">Sliced Deli Meat</a></li>
                                          <li><a href="shop-product-right.html">Wild Caught Fillets</a></li>
                                          <li><a href="shop-product-right.html">Crab and Shellfish</a></li>
                                       </ul>
                                    </li>
                                    <li class="sub-mega-menu sub-mega-menu-width-34">
                                       <div class="menu-banner-wrap">
                                          <a href="shop-product-right.html"><img src="{{ asset('front/assets/imgs/banner/banner-menu.png') }}" alt="SmartGroceries&Deliveries" /></a>
                                          <div class="menu-banner-content">
                                             <h4>Hot deals</h4>
                                             <h3>
                                                Don't miss<br />
                                                Trending
                                             </h3>
                                             <div class="menu-banner-price">
                                                <span class="new-price text-success">Save to 50%</span>
                                             </div>
                                             <div class="menu-banner-btn">
                                                <a href="shop-product-right.html">Shop now</a>
                                             </div>
                                          </div>
                                          <div class="menu-banner-discount">
                                             <h3>
                                                <span>25%</span>
                                                off
                                             </h3>
                                          </div>
                                       </div>
                                    </li>
                                 </ul>
                              </li>
                              --}}

                                   {{--
                              <li>
                                 <a href="blog-category-grid.html">Blog <i class="fi-rs-angle-down"></i></a>
                                 <ul class="sub-menu">
                                    <li><a href="blog-category-grid.html">Blog Category Grid</a></li>
                                    <li><a href="blog-category-list.html">Blog Category List</a></li>
                                    <li><a href="blog-category-big.html">Blog Category Big</a></li>
                                    <li><a href="blog-category-fullwidth.html">Blog Category Wide</a></li>
                                    <li>
                                       <a href="#">Single Post <i class="fi-rs-angle-right"></i></a>
                                       <ul class="level-menu level-menu-modify">
                                          <li><a href="blog-post-left.html">Left Sidebar</a></li>
                                          <li><a href="blog-post-right.html">Right Sidebar</a></li>
                                          <li><a href="blog-post-fullwidth.html">No Sidebar</a></li>
                                       </ul>
                                    </li>
                                 </ul>
                              </li>
                              --}}

                                   {{--
                              <li>
                                   <li>
                                      <a href="#">Pages <i class="fi-rs-angle-down"></i></a>
                                      <ul class="sub-menu">
                                         <li><a href="page-about.html">About Us</a></li>
                                         <li><a href="page-contact.html">Contact</a></li>
                                         <li><a href="page-account.html">My Account</a></li>
                                          <li><a href="{{ route('login') }}">Login</a></li>
                                          <li><a href="{{ route('register') }}">Register</a></li>
                                          <li><a href="{{ route('password.request') }}">Forgot password</a></li>
                                         <li><a href="page-reset-password.html">Reset password</a></li>
                                         <li><a href="page-purchase-guide.html">Purchase Guide</a></li>
                                         <li><a href="page-privacy-policy.html">Privacy Policy</a></li>
                                         <li><a href="page-terms.html">Terms of Service</a></li>
                                         <li><a href="page-404.html">404 Page</a></li>
                                      </ul>
                                   </li>

                                   {{-- <li>
                                 <a href="{{ route('shop.page') }}">Shop</a>
                               </li> --}}
                               </ul>
                           </nav>
                       </div>
                       {{-- End of list of Categories --}}

                   </div>
                   {{-- End of Not showing on mobile --}}

                   {{-- Desktop Opposite-End Bulk Order CTA --}}
                   <a href="{{ route('bulk.order.index') }}"
                      class="sg-desk-bulk-btn d-none d-lg-inline-flex {{ request()->routeIs('bulk.order.*') ? 'is-active' : '' }}"
                      title="Order in bulk for Halls, Hostels, Associations, Events & Institutions">
                       <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                           <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                           <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                           <line x1="12" y1="22.08" x2="12" y2="12"></line>
                       </svg>
                       <span>Bulk Order</span>
                       <span class="sg-desk-bulk-tag">Save</span>
                   </a>


                   {{-- For mobile --}}
                   {{-- 3 lines --}}
                   <div class="header-action-icon-2 d-block d-lg-none">
                       <div class="burger-icon burger-icon-white">
                           <span class="burger-icon-top"></span>
                           <span class="burger-icon-mid"></span>
                           <span class="burger-icon-bottom"></span>
                       </div>
                   </div>

                   {{-- Mobile Right Actions (Bulk CTA + Location Pin, opposite side of logo) --}}
                   <div class="sg-mob-right-actions d-inline-flex d-lg-none">
                       <a href="{{ route('bulk.order.index') }}"
                          class="sg-mob-bulk-btn {{ request()->routeIs('bulk.order.*') ? 'is-active' : '' }}"
                          aria-label="Bulk Order">
                           <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                               <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                               <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                               <line x1="12" y1="22.08" x2="12" y2="12"></line>
                           </svg>
                           <span>Bulk Order</span>
                       </a>
                       <button type="button"
                               id="sgMobLocationTrigger"
                               class="sg-mob-loc-btn"
                               aria-label="Delivery schedule and campuses"
                               aria-expanded="false"
                               aria-controls="sgMobLocationOverlay">
                           <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                               <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                               <circle cx="12" cy="10" r="3"></circle>
                           </svg>
                           <span class="sg-mob-loc-dot" aria-hidden="true"></span>
                       </button>
                   </div>
                   {{-- End for mobile --}}

               </div>
           </div>

       </div>
       {{-- End of Large Screen - Header 3 --}}

   </header>

     @auth
         @php
             $couponNotification = Auth::user()->unreadNotifications->where('type', 'App\Notifications\CustomerCouponAssignedNotification')->first();
         @endphp
         @if($couponNotification)
             <!-- Premium Coupon Notification Banner -->
             <div id="coupon-notification-banner" style="background: linear-gradient(90deg, #7B2828 0%, #a63a3a 100%); color: #fff; padding: 12px 15px; text-align: center; font-weight: 600; font-size: 14px; position: relative; z-index: 999; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-bottom: 1px solid rgba(255,255,255,0.1);">
                 <div class="container d-flex align-items-center justify-content-center flex-wrap gap-2">
                     <span>
                         <i class="fa fa-gift" style="margin-right: 5px; animation: pulse 1.5s infinite;"></i> 
                         <strong>Exclusive Reward:</strong> 
                         You received a <strong>{{ $couponNotification->data['coupon_discount'] }}% OFF</strong> coupon code: <code style="color: #7B2828; background: #fff; padding: 2px 6px; border-radius: 4px; font-weight: bold; font-family: monospace; font-size: 14px; margin: 0 5px;">{{ $couponNotification->data['coupon_name'] }}</code>
                     </span>
                     <span class="banner-buttons d-inline-flex gap-2" style="margin-left: 15px; align-items: center;">
                         <button onclick="dismissCouponNotification('{{ $couponNotification->id }}')" class="btn btn-sm" style="background: #fff; border: none; color: #7B2828; padding: 4px 12px; font-weight: 700; border-radius: 4px; font-size: 12px; cursor: pointer; transition: all 0.2s;">
                             Dismiss
                         </button>
                     </span>
                 </div>
             </div>
             <script>
                 function dismissCouponNotification(notificationId) {
                     fetch('/user/mark-notification-as-read/' + notificationId, {
                         method: 'POST',
                         headers: {
                             'X-CSRF-TOKEN': '{{ csrf_token() }}',
                             'Content-Type': 'application/json'
                         }
                     })
                     .then(response => response.json())
                     .then(data => {
                         if (data.success) {
                             var banner = document.getElementById('coupon-notification-banner');
                             if (banner) {
                                 banner.style.transition = 'all 0.5s ease';
                                 banner.style.opacity = '0';
                                 setTimeout(() => banner.remove(), 500);
                             }
                         }
                     });
                 }
             </script>
         @endif

         @php
             $deliveringOrders = App\Models\Order::where('user_id', Auth::id())->where('status', 'delivering')->get();
         @endphp
         @if($deliveringOrders->count() > 0)
            <!-- Premium Delivery Notification Banner -->
            <div class="delivery-notification-banner" style="background: linear-gradient(90deg, #3BB77E 0%, #27ae60 100%); color: #fff; padding: 12px 15px; text-align: center; font-weight: 600; font-size: 14px; position: relative; z-index: 999; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-bottom: 1px solid rgba(255,255,255,0.1);">
                <div class="container d-flex align-items-center justify-content-center flex-wrap gap-2">
                    <span>
                        <i class="fa fa-box-open" style="margin-right: 5px; animation: pulse 1.5s infinite;"></i> 
                        <strong>Delivery Update:</strong> 
                        @if($deliveringOrders->count() == 1)
                            Your order <strong>#{{ $deliveringOrders->first()->invoice_no }}</strong> is out for delivery!
                        @else
                            You have <strong>{{ $deliveringOrders->count() }}</strong> orders out for delivery!
                        @endif
                    </span>
                    <span class="banner-buttons d-inline-flex gap-2" style="margin-left: 15px; align-items: center;">
                        @if($deliveringOrders->count() == 1)
                            <form action="{{ route('user.confirm.delivery', $deliveringOrders->first()->id) }}" method="POST" style="display:inline; margin: 0;" onsubmit="return confirm('Are you sure you have received this delivery?');">
                                @csrf
                                <button type="submit" class="btn btn-sm" style="background: #fff; border: none; color: #27ae60; padding: 4px 12px; font-weight: 700; border-radius: 4px; font-size: 12px; cursor: pointer; transition: all 0.2s;">
                                    <i class="fa fa-check" style="margin-right: 5px;"></i> Confirm Receipt
                                </button>
                            </form>
                            <a href="{{ url('user/order_details/'.$deliveringOrders->first()->id) }}" class="btn btn-sm text-white" style="border: 1px solid #fff; background: transparent; padding: 3px 10px; font-weight: 600; border-radius: 4px; font-size: 12px; text-decoration: none; display: inline-flex; align-items: center; line-height: 1;">
                                View Details
                            </a>
                        @else
                            <a href="{{ route('user.order.page') }}" class="btn btn-sm" style="background: #fff; border: none; color: #27ae60; padding: 4px 12px; font-weight: 700; border-radius: 4px; font-size: 12px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; line-height: 1;">
                                <i class="fa fa-list" style="margin-right: 5px;"></i> View Orders to Confirm
                            </a>
                        @endif
                    </span>
                </div>
            </div>
            <style>
                @keyframes pulse {
                    0% { transform: scale(1); }
                    50% { transform: scale(1.1); }
                    100% { transform: scale(1); }
                }
                .delivery-notification-banner button:hover {
                    background: #f8f9fa !important;
                    transform: translateY(-1px);
                }
            </style>
        @endif
    @endauth

   <style>
       /* Redesigned Top Utility Bar */
       .sg-topbar.header-top-ptb-1 {
           padding: 7px 0 !important;
           background: #f8fafc !important;
           border-bottom: 1px solid #e2e8f0 !important;
       }

       .sg-topbar-inner {
           display: flex;
           align-items: center;
           justify-content: space-between;
           gap: 16px;
       }

       .sg-topbar-links {
           display: inline-flex;
           align-items: center;
           gap: 10px;
           flex-shrink: 0;
       }

       .sg-topbar-link {
           display: inline-flex !important;
           align-items: center;
           gap: 5px;
           font-size: 12.5px;
           font-weight: 600;
           color: #475569 !important;
           text-decoration: none !important;
           white-space: nowrap;
           padding: 3px 8px;
           border-radius: 999px;
           transition: background-color 0.15s ease, color 0.15s ease;
       }

       .sg-topbar-link svg {
           color: #3bb77e;
           flex-shrink: 0;
       }

       .sg-topbar-link:hover {
           background: #f0fdf4;
           color: #15803d !important;
       }

       .sg-topbar-dot {
           width: 3px;
           height: 3px;
           border-radius: 50%;
           background: #cbd5e1;
           flex-shrink: 0;
       }

       .sg-topbar-ticker-wrap {
           display: inline-flex;
           align-items: center;
           gap: 8px;
           padding: 4px 14px;
           border-radius: 999px;
           background: #f0fdf4;
           border: 1px solid #dcfce7;
           width: auto;
           min-width: 0;
           max-width: 440px;
           overflow: hidden;
       }

       .sg-topbar-pulse {
           width: 7px;
           height: 7px;
           border-radius: 50%;
           background: #3bb77e;
           box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.22);
           flex-shrink: 0;
       }

       .sg-topbar.header-top-ptb-1 #sg-topbar-ticker,
       .sg-topbar-ticker {
           flex: 0 1 auto;
           min-width: 0 !important;
           width: auto;
           max-width: 100%;
           height: 20px !important;
           line-height: 20px !important;
           font-size: 12px !important;
           font-weight: 700 !important;
           position: relative;
           overflow: hidden !important;
       }

       .sg-topbar.header-top-ptb-1 #sg-topbar-ticker ul,
       .sg-topbar-ticker ul {
           position: relative !important;
           width: auto;
           max-width: 100%;
           height: 20px;
           margin: 0 !important;
           padding: 0 !important;
           list-style: none !important;
       }

       .sg-topbar.header-top-ptb-1 #sg-topbar-ticker ul li,
       .sg-topbar-ticker ul li {
           display: none;
           max-width: 100%;
           height: 20px;
           min-height: 20px !important;
           margin: 0 !important;
           padding: 0 !important;
           font-size: 12px !important;
           font-weight: 700 !important;
           color: #166534 !important;
           line-height: 20px !important;
           white-space: nowrap;
           overflow: hidden;
           text-overflow: ellipsis;
       }

       .sg-topbar.header-top-ptb-1 #sg-topbar-ticker ul li.is-active,
       .sg-topbar-ticker ul li.is-active {
           display: block !important;
           opacity: 1;
           transform: translateY(0);
           transition: opacity 0.22s ease, transform 0.22s ease;
           animation: sgTickerIn 0.28s ease;
       }

       .sg-topbar.header-top-ptb-1 #sg-topbar-ticker ul li.is-exiting,
       .sg-topbar-ticker ul li.is-exiting {
           opacity: 0;
           transform: translateY(-6px);
           animation: none;
       }

       @keyframes sgTickerIn {
           from {
               opacity: 0;
               transform: translateY(6px);
           }
           to {
               opacity: 1;
               transform: translateY(0);
           }
       }

       @media (prefers-reduced-motion: reduce) {
           .sg-topbar.header-top-ptb-1 #sg-topbar-ticker ul li.is-active,
           .sg-topbar-ticker ul li.is-active {
               animation: none;
               transform: none;
               transition: opacity 0.2s ease;
           }
           .sg-topbar.header-top-ptb-1 #sg-topbar-ticker ul li.is-exiting,
           .sg-topbar-ticker ul li.is-exiting {
               transform: none;
           }
       }

       .sg-topbar-support {
           display: inline-flex;
           align-items: center;
           gap: 8px;
           flex-shrink: 0;
       }

       .sg-topbar-help-label {
           font-size: 12px;
           font-weight: 600;
           color: #64748b;
           white-space: nowrap;
       }

       .sg-topbar-phone-pill {
           display: inline-flex !important;
           align-items: center;
           gap: 6px;
           padding: 4px 11px;
           border-radius: 999px;
           background: #ffffff;
           border: 1px solid #e2e8f0;
           color: #253d4e !important;
           font-size: 12px;
           font-weight: 700;
           text-decoration: none !important;
           white-space: nowrap;
           transition: border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
       }

       .sg-topbar-phone-pill svg {
           color: #3bb77e;
           flex-shrink: 0;
       }

       .sg-topbar-phone-pill:hover {
           border-color: #3bb77e;
           background: #f0fdf4;
           color: #15803d !important;
       }

       @media (max-width: 1199px) {
           .sg-topbar-help-label {
               display: none;
           }
           .sg-topbar-ticker-wrap {
               max-width: 260px;
           }
       }

       /* Premium Middle Navbar (Logo -> Search -> Actions -> Auth) */
       .sg-navbar.header-middle-ptb-1 {
           padding: 14px 0 !important;
           background: linear-gradient(135deg, #270d0d 0%, #3d1515 52%, #2b0f0f 100%) !important;
           border-bottom: 1px solid rgba(255, 255, 255, 0.08);
           box-shadow: 0 8px 28px rgba(39, 13, 13, 0.22);
           position: relative;
           z-index: 1002;
       }

       .sg-nav-inner {
           display: flex;
           align-items: center;
           justify-content: space-between;
           gap: 24px;
       }

       /* Brand Lockup */
       .sg-brand {
           display: inline-flex;
           align-items: center;
           gap: 11px;
           text-decoration: none !important;
           flex-shrink: 0;
           transition: opacity 0.18s ease, transform 0.18s ease;
       }

       .sg-brand:hover {
           opacity: 0.94;
           transform: translateY(-1px);
       }

       .sg-brand-icon-wrap {
           display: inline-flex;
           align-items: center;
           justify-content: center;
           width: 50px;
           height: 50px;
           border-radius: 14px;
           background: rgba(255, 255, 255, 0.08);
           border: 1px solid rgba(255, 255, 255, 0.12);
           padding: 5px;
           flex-shrink: 0;
       }

       .sg-brand-icon {
           width: 100%;
           height: 100%;
           object-fit: contain;
       }

       .sg-brand-text-wrap {
           display: flex;
           flex-direction: column;
           justify-content: center;
           gap: 2px;
       }

       .sg-brand-wordmark {
           height: 22px;
           width: auto;
           object-fit: contain;
           display: block;
       }

       .sg-brand-tagline {
           display: inline-flex;
           align-items: center;
           gap: 5px;
           font-size: 10.5px;
           font-weight: 600;
           letter-spacing: 0.03em;
           color: rgba(255, 255, 255, 0.72);
           line-height: 1;
       }

       .sg-tagline-dot {
           width: 6px;
           height: 6px;
           border-radius: 50%;
           background: #4ade80;
           box-shadow: 0 0 8px rgba(74, 222, 128, 0.7);
           flex-shrink: 0;
       }

       /* Search Pill */
       .sg-nav-search {
           flex: 1 1 auto;
           max-width: 540px;
           min-width: 240px;
       }

       .sg-search-form {
           position: relative;
           display: flex;
           align-items: center;
           background: #ffffff;
           border-radius: 999px;
           padding: 4px 5px 4px 16px;
           border: 2px solid transparent;
           box-shadow: 0 6px 20px rgba(0, 0, 0, 0.18);
           transition: border-color 0.18s ease, box-shadow 0.18s ease;
       }

       .sg-search-form:focus-within {
           border-color: #3bb77e;
           box-shadow: 0 0 0 4px rgba(59, 183, 126, 0.25), 0 8px 24px rgba(0, 0, 0, 0.22);
       }

       .sg-search-leading-icon {
           display: inline-flex;
           align-items: center;
           color: #94a3b8;
           margin-right: 10px;
           flex-shrink: 0;
           transition: color 0.16s ease;
       }

       .sg-search-form:focus-within .sg-search-leading-icon {
           color: #3bb77e;
       }

       .sg-search-input {
           flex: 1 !important;
           width: 100% !important;
           height: 38px !important;
           border: none !important;
           outline: none !important;
           background: transparent !important;
           box-shadow: none !important;
           padding: 0 8px 0 0 !important;
           font-size: 14px !important;
           font-weight: 500 !important;
           color: #1e293b !important;
       }

       .sg-search-input::placeholder {
           color: #94a3b8;
           font-weight: 400;
       }

       .sg-search-submit {
           flex-shrink: 0;
           height: 38px !important;
           padding: 0 22px !important;
           border: none !important;
           border-radius: 999px !important;
           background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
           color: #ffffff !important;
           font-size: 13.5px !important;
           font-weight: 700 !important;
           letter-spacing: 0.01em;
           cursor: pointer;
           display: inline-flex;
           align-items: center;
           justify-content: center;
           transition: filter 0.16s ease, transform 0.14s ease;
       }

       .sg-search-submit:hover {
           filter: brightness(1.06);
           background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
           transform: translateY(-0.5px);
       }

       /* Actions Cluster */
       .sg-nav-actions {
           display: flex;
           align-items: center;
           gap: 10px;
           flex-shrink: 0;
       }

       .sg-action-slot.header-action-icon-2 {
           position: relative;
           display: inline-flex;
           align-items: center;
           padding: 0 !important;
           margin: 0 !important;
       }

       .sg-action-pill {
           display: inline-flex !important;
           align-items: center;
           gap: 8px;
           height: 42px;
           padding: 0 14px;
           border-radius: 999px;
           background: rgba(255, 255, 255, 0.07);
           border: 1px solid rgba(255, 255, 255, 0.12);
           color: #ffffff !important;
           text-decoration: none !important;
           transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.16s ease;
           white-space: nowrap;
       }

       .sg-action-pill:hover {
           background: rgba(255, 255, 255, 0.15);
           border-color: rgba(255, 255, 255, 0.25);
           transform: translateY(-1px);
           color: #ffffff !important;
       }

       .sg-action-icon {
           position: relative;
           display: inline-flex;
           align-items: center;
           justify-content: center;
           color: #ffffff;
       }

       .sg-count-badge {
           position: absolute;
           top: -7px;
           right: -9px;
           min-width: 18px;
           height: 18px;
           padding: 0 4px;
           border-radius: 999px;
           background: #ef4444;
           color: #ffffff;
           font-size: 10.5px;
           font-weight: 800;
           line-height: 18px;
           text-align: center;
           box-shadow: 0 2px 6px rgba(0, 0, 0, 0.28);
           border: 1.5px solid #351313;
       }

       .sg-count-badge--green {
           background: #3bb77e;
       }

       .sg-action-label {
           font-size: 13.5px;
           font-weight: 600;
           color: #ffffff;
           line-height: 1;
       }

       .sg-nav-divider {
           width: 1px;
           height: 24px;
           background: rgba(255, 255, 255, 0.18);
           margin: 0 2px;
           flex-shrink: 0;
       }

       /* Auth Buttons */
       .sg-auth-group {
           display: inline-flex;
           align-items: center;
           gap: 8px;
       }

       .sg-btn-login {
           display: inline-flex !important;
           align-items: center;
           gap: 7px;
           height: 42px;
           padding: 0 15px;
           border-radius: 999px;
           background: transparent;
           border: 1px solid rgba(255, 255, 255, 0.26);
           color: #ffffff !important;
           font-size: 13.5px;
           font-weight: 600;
           text-decoration: none !important;
           white-space: nowrap;
           transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.16s ease;
       }

       .sg-btn-login:hover {
           background: rgba(255, 255, 255, 0.12);
           border-color: rgba(255, 255, 255, 0.45);
           transform: translateY(-1px);
           color: #ffffff !important;
       }

       .sg-btn-register {
           display: inline-flex !important;
           align-items: center;
           justify-content: center;
           height: 42px;
           padding: 0 20px;
           border-radius: 999px;
           background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
           border: 1px solid rgba(255, 255, 255, 0.14);
           color: #ffffff !important;
           font-size: 13.5px;
           font-weight: 700;
           text-decoration: none !important;
           white-space: nowrap;
           box-shadow: 0 4px 14px rgba(59, 183, 126, 0.38);
           transition: filter 0.16s ease, transform 0.16s ease, box-shadow 0.16s ease;
       }

       .sg-btn-register:hover {
           filter: brightness(1.06);
           transform: translateY(-1px);
           box-shadow: 0 6px 20px rgba(59, 183, 126, 0.5);
           color: #ffffff !important;
       }

       .sg-auth-account-btn {
           display: inline-flex !important;
           align-items: center;
           gap: 8px;
           height: 42px;
           padding: 0 14px 0 7px;
           border-radius: 999px;
           background: rgba(255, 255, 255, 0.1);
           border: 1px solid rgba(255, 255, 255, 0.18);
           color: #ffffff !important;
           text-decoration: none !important;
           white-space: nowrap;
           transition: background-color 0.16s ease, border-color 0.16s ease;
       }

       .sg-auth-account-btn:hover {
           background: rgba(255, 255, 255, 0.18);
           border-color: rgba(255, 255, 255, 0.3);
           color: #ffffff !important;
       }

       .sg-auth-avatar {
           width: 28px;
           height: 28px;
           border-radius: 50%;
           background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
           color: #ffffff;
           font-size: 13px;
           font-weight: 800;
           display: inline-flex;
           align-items: center;
           justify-content: center;
           box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
       }

       .sg-navbar {
           position: relative;
           z-index: 1035;
           overflow: visible !important;
       }

       .sg-action-slot .cart-dropdown-wrap {
           position: absolute !important;
           right: 0 !important;
           top: calc(100% + 10px) !important;
           z-index: 1050 !important;
           border-radius: 16px !important;
           border: 1px solid rgba(15, 23, 42, 0.08) !important;
           box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18) !important;
           background: #ffffff !important;
           opacity: 0;
           visibility: hidden;
           pointer-events: none;
           transform: translateY(6px);
           transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s ease;
       }

       /* Invisible hover bridge between trigger pill and dropdown */
       .sg-action-slot .cart-dropdown-wrap::before {
           content: "";
           position: absolute;
           top: -18px;
           left: 0;
           right: 0;
           height: 20px;
       }

       .sg-action-slot:hover .cart-dropdown-wrap,
       .sg-action-slot:focus-within .cart-dropdown-wrap {
           opacity: 1 !important;
           visibility: visible !important;
           pointer-events: auto !important;
           transform: translateY(0) !important;
       }

       @media (max-width: 991.98px) {
           .header-area.header-height-2 {
               min-height: 0 !important;
           }
           .sg-subnav.header-bottom,
           .sg-subnav.header-bottom.sticky-bar.stick {
               padding: 6px 0 !important;
               margin: 0 !important;
           }
           .sg-subnav-wrap {
               min-height: 44px;
               position: relative;
               align-items: center;
           }
           .sg-subnav-wrap .logo.d-block.d-lg-none {
               position: absolute;
               left: 50%;
               transform: translateX(-50%);
               margin: 0 !important;
               pointer-events: none;
           }
           .sg-subnav-wrap .logo.d-block.d-lg-none a img {
               width: 48px !important;
               min-width: 48px !important;
               height: auto;
               display: block;
               pointer-events: auto;
           }
           .sg-mob-right-actions {
               position: relative;
               z-index: 6;
               margin-left: auto;
               align-items: center;
               gap: 7px;
               flex-shrink: 0;
           }
           .sg-mob-bulk-btn {
               display: inline-flex !important;
               align-items: center;
               justify-content: center;
               gap: 4px;
               height: 34px;
               padding: 0 10px !important;
               border-radius: 999px;
               background: linear-gradient(135deg, #15803d 0%, #3bb77e 100%);
               color: #ffffff !important;
               font-size: 11.5px;
               font-weight: 800;
               letter-spacing: 0.01em;
               text-decoration: none !important;
               box-shadow: 0 4px 12px rgba(21, 128, 61, 0.24);
               white-space: nowrap;
               -webkit-tap-highlight-color: transparent;
               transition: transform 0.14s ease, filter 0.16s ease;
           }
           .sg-mob-bulk-btn:active {
               transform: scale(0.95);
           }
           .sg-mob-bulk-btn.is-active {
               background: linear-gradient(135deg, #351313 0%, #6d2121 100%);
           }
           .sg-mob-loc-btn {
               position: relative;
               z-index: 6;
               display: inline-flex;
               width: 36px;
               height: 36px;
               padding: 0 !important;
               border-radius: 50%;
               align-items: center;
               justify-content: center;
               background: #ecfdf5;
               border: 1px solid #a7f3d0;
               color: #15803d;
               box-shadow: 0 3px 10px rgba(21, 128, 61, 0.12);
               cursor: pointer;
               flex-shrink: 0;
               -webkit-tap-highlight-color: transparent;
               transition: transform 0.14s ease, background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
           }
           .sg-mob-loc-btn:active {
               transform: scale(0.93);
           }
           .sg-mob-loc-btn[aria-expanded="true"] {
               background: #3bb77e;
               border-color: #3bb77e;
               color: #ffffff;
           }
           .sg-mob-loc-dot {
               position: absolute;
               top: 5px;
               right: 5px;
               width: 7px;
               height: 7px;
               border-radius: 50%;
               background: #22c55e;
               border: 1.5px solid #ffffff;
           }
           .sg-mob-loc-btn[aria-expanded="true"] .sg-mob-loc-dot {
               background: #ffffff;
               border-color: #3bb77e;
           }
       }

       .sg-action-slot:hover .sg-chevron {
           transform: rotate(180deg);
       }

       .sg-action-slot .sg-chevron {
           transition: transform 0.18s ease;
       }

       .sg-action-slot .account-dropdown {
           width: 210px !important;
           min-width: 210px !important;
           padding: 10px !important;
       }

       .sg-action-slot .account-dropdown ul {
           list-style: none !important;
           margin: 0 !important;
           padding: 0 !important;
           width: 100% !important;
           display: flex !important;
           flex-direction: column !important;
           gap: 4px !important;
       }

       .sg-action-slot .account-dropdown ul li {
           display: block !important;
           width: 100% !important;
           margin: 0 !important;
           padding: 0 !important;
       }

       .sg-action-slot .account-dropdown ul li a {
           display: flex !important;
           width: 100% !important;
           box-sizing: border-box !important;
           align-items: center !important;
           justify-content: flex-start !important;
           gap: 10px !important;
           padding: 10px 14px !important;
           border-radius: 10px !important;
           font-size: 13.5px !important;
           font-weight: 600 !important;
           line-height: 1.25 !important;
           color: #334155 !important;
           text-decoration: none !important;
           white-space: nowrap !important;
           transition: background-color 0.15s ease, color 0.15s ease;
       }

       .sg-action-slot .account-dropdown ul li a i {
           display: inline-flex !important;
           align-items: center !important;
           justify-content: center !important;
           width: 18px !important;
           height: 18px !important;
           font-size: 15px !important;
           line-height: 1 !important;
           margin: 0 !important;
           flex-shrink: 0 !important;
       }

       .sg-action-slot .account-dropdown ul li a i::before {
           display: block !important;
           line-height: 1 !important;
       }

       .sg-action-slot .account-dropdown ul li a span {
           line-height: 1.25 !important;
       }

       .sg-action-slot .account-dropdown ul li a:hover {
           background: #f0fdf4 !important;
           color: #15803d !important;
       }

       .sg-action-slot .account-dropdown ul li:last-child a:hover {
           background: #fef2f2 !important;
           color: #dc2626 !important;
       }

       /* Redesigned Mini Cart Hover Dropdown */
       .sg-action-slot .sg-minicart-wrap {
           width: 355px !important;
           padding: 0 !important;
           overflow: visible !important;
       }
       .sg-mc-header {
           display: flex;
           align-items: center;
           justify-content: space-between;
           padding: 14px 18px;
           background: linear-gradient(135deg, #f8fafc 0%, #f0fdf4 100%);
           border-bottom: 1px solid #eef2f6;
           border-radius: 15px 15px 0 0;
       }
       .sg-mc-title {
           font-family: 'Outfit', sans-serif;
           font-size: 15px;
           font-weight: 800;
           color: #253d4e;
       }
       .sg-mc-badge {
           font-size: 11.5px;
           font-weight: 700;
           color: #15803d;
           background: #dcfce7;
           border: 1px solid #bbf7d0;
           padding: 2px 10px;
           border-radius: 999px;
       }
       .sg-mc-body {
           max-height: 290px;
           overflow-y: auto;
           scrollbar-width: thin;
           padding: 6px 16px;
       }
       .sg-mc-list {
           list-style: none !important;
           margin: 0 !important;
           padding: 0 !important;
       }
       .sg-mc-item {
           display: flex !important;
           align-items: center;
           gap: 12px;
           padding: 11px 0 !important;
           margin: 0 !important;
           border-bottom: 1px solid #f1f5f9 !important;
       }
       .sg-mc-item:last-child {
           border-bottom: none !important;
       }
       .sg-mc-thumb {
           width: 54px;
           height: 54px;
           border-radius: 12px;
           background: #f8fafc;
           border: 1px solid #eef2f6;
           padding: 4px;
           flex-shrink: 0;
           display: flex;
           align-items: center;
           justify-content: center;
       }
       .sg-mc-thumb img {
           max-width: 100%;
           max-height: 100%;
           object-fit: contain;
           display: block;
       }
       .sg-mc-info {
           flex: 1;
           min-width: 0;
       }
       .sg-mc-name {
           display: block;
           font-family: 'Outfit', sans-serif;
           font-size: 14px;
           font-weight: 700;
           color: #253d4e !important;
           text-decoration: none !important;
           white-space: nowrap;
           overflow: hidden;
           text-overflow: ellipsis;
           line-height: 1.3;
       }
       .sg-mc-name:hover {
           color: #3bb77e !important;
       }
       .sg-mc-meta {
           display: inline-block;
           font-size: 11px;
           font-weight: 600;
           color: #64748b;
           background: #f1f5f9;
           padding: 1px 7px;
           border-radius: 6px;
           margin: 3px 0 4px;
           max-width: 100%;
           white-space: nowrap;
           overflow: hidden;
           text-overflow: ellipsis;
       }
       .sg-mc-price-row {
           display: flex;
           align-items: baseline;
           justify-content: space-between;
           gap: 8px;
       }
       .sg-mc-unit {
           font-size: 11.5px;
           font-weight: 600;
           color: #94a3b8;
           white-space: nowrap;
       }
       .sg-mc-sub {
           font-family: 'Outfit', sans-serif;
           font-size: 13.5px;
           font-weight: 800;
           color: #3bb77e;
           white-space: nowrap;
       }
       .sg-mc-del {
           width: 26px;
           height: 26px;
           border-radius: 8px;
           background: #f8fafc;
           border: 1px solid #eef2f6;
           color: #94a3b8 !important;
           display: inline-flex;
           align-items: center;
           justify-content: center;
           flex-shrink: 0;
           cursor: pointer;
           transition: all 0.16s ease;
           text-decoration: none !important;
       }
       .sg-mc-del:hover {
           background: #fef2f2;
           border-color: #fecaca;
           color: #ef4444 !important;
       }
       .sg-mc-empty {
           text-align: center;
           padding: 26px 12px;
           color: #94a3b8;
       }
       .sg-mc-empty p {
           margin: 8px 0 0;
           font-size: 13px;
           font-weight: 600;
           color: #64748b;
       }
       .sg-mc-footer {
           padding: 14px 16px 16px;
           background: #f8fafc;
           border-top: 1px solid #eef2f6;
           border-radius: 0 0 15px 15px;
       }
       .sg-mc-total-row {
           display: flex;
           align-items: center;
           justify-content: space-between;
           margin-bottom: 12px;
       }
       .sg-mc-total-label {
           font-size: 13px;
           font-weight: 600;
           color: #64748b;
       }
       .sg-mc-total-val {
           font-family: 'Outfit', sans-serif;
           font-size: 19px;
           font-weight: 800;
           color: #253d4e;
       }
       .sg-mc-actions {
           display: grid;
           grid-template-columns: 1fr 1fr;
           gap: 9px;
       }
       .sg-mc-btn-view {
           height: 40px;
           border-radius: 11px;
           background: #ffffff;
           border: 1.5px solid #dbe4ee;
           color: #253d4e !important;
           font-family: 'Outfit', sans-serif;
           font-size: 13.5px;
           font-weight: 700;
           display: inline-flex;
           align-items: center;
           justify-content: center;
           text-decoration: none !important;
           transition: all 0.18s ease;
       }
       .sg-mc-btn-view:hover {
           border-color: #3bb77e;
           color: #3bb77e !important;
           background: #f0fdf4;
       }
       .sg-mc-btn-checkout {
           height: 40px;
           border-radius: 11px;
           background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
           color: #ffffff !important;
           font-family: 'Outfit', sans-serif;
           font-size: 13.5px;
           font-weight: 700;
           display: inline-flex;
           align-items: center;
           justify-content: center;
           gap: 6px;
           text-decoration: none !important;
           box-shadow: 0 6px 16px rgba(59, 183, 126, 0.28);
           transition: all 0.18s ease;
       }
       .sg-mc-btn-checkout:hover {
           filter: brightness(1.05);
           transform: translateY(-1px);
           box-shadow: 0 8px 20px rgba(59, 183, 126, 0.38);
           color: #ffffff !important;
       }

       /* Redesigned Sub-Navbar (Categories + Navigation Menus) */
       .sg-subnav.header-bottom {
           background: #ffffff !important;
           border-top: none !important;
           border-bottom: 1px solid #eef2f6 !important;
           box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
       }

       .sg-subnav-inner {
           align-items: center;
           gap: 18px;
           padding: 8px 0;
       }

       /* Desktop Opposite-End Bulk Order CTA */
       .sg-desk-bulk-btn {
           margin-left: auto;
           align-items: center;
           gap: 8px;
           height: 40px;
           padding: 0 14px 0 15px !important;
           border-radius: 999px;
           background: linear-gradient(135deg, #15803d 0%, #3bb77e 100%);
           color: #ffffff !important;
           font-size: 13px;
           font-weight: 800;
           letter-spacing: 0.01em;
           text-decoration: none !important;
           white-space: nowrap;
           flex-shrink: 0;
           box-shadow: 0 6px 16px rgba(21, 128, 61, 0.24);
           transition: transform 0.16s ease, box-shadow 0.16s ease, filter 0.16s ease;
       }

       .sg-desk-bulk-btn:hover {
           transform: translateY(-1px);
           box-shadow: 0 10px 22px rgba(21, 128, 61, 0.34);
           filter: brightness(1.04);
           color: #ffffff !important;
       }

       .sg-desk-bulk-btn.is-active {
           background: linear-gradient(135deg, #351313 0%, #6d2121 100%);
           box-shadow: 0 8px 20px rgba(53, 19, 19, 0.28);
       }

       .sg-desk-bulk-tag {
           display: inline-flex;
           align-items: center;
           padding: 2px 7px;
           border-radius: 999px;
           background: rgba(255, 255, 255, 0.22);
           border: 1px solid rgba(255, 255, 255, 0.32);
           color: #ffffff;
           font-size: 10.5px;
           font-weight: 800;
           line-height: 1.2;
       }

       /* Categories Trigger Button */
       .sg-cat-wrap {
           margin-right: 4px !important;
           position: relative;
       }

       .sg-cat-trigger.categories-button-active {
           display: inline-flex !important;
           align-items: center !important;
           gap: 9px !important;
           height: 42px !important;
           line-height: 1 !important;
           padding: 0 18px !important;
           border-radius: 12px !important;
           background: linear-gradient(135deg, #6d2121 0%, #4b1515 100%) !important;
           color: #ffffff !important;
           font-size: 13.5px !important;
           font-weight: 700 !important;
           letter-spacing: 0.01em;
           box-shadow: 0 4px 12px rgba(75, 21, 21, 0.22);
           transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.16s ease !important;
       }

       .sg-cat-trigger.categories-button-active:hover,
       .sg-cat-trigger.categories-button-active.open {
           background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
           color: #ffffff !important;
           box-shadow: 0 6px 16px rgba(59, 183, 126, 0.32);
           transform: translateY(-1px);
       }

       .sg-cat-trigger-icon {
           display: inline-flex;
           align-items: center;
       }

       .sg-cat-caret {
           font-size: 11px !important;
           margin-left: 2px !important;
           color: rgba(255, 255, 255, 0.85) !important;
           transition: transform 0.2s ease !important;
       }

       .sg-cat-trigger.categories-button-active.open .sg-cat-caret {
           transform: rotate(180deg);
       }

       /* Redesigned Categories 2-Pane Mega Dropdown */
       .sg-cat-dropdown.categories-dropdown-active-large {
           min-width: 305px !important;
           width: auto !important;
           padding: 0 !important;
           border-radius: 16px !important;
           border: 1px solid rgba(15, 23, 42, 0.08) !important;
           background: #ffffff !important;
           box-shadow: 0 24px 54px -12px rgba(15, 23, 42, 0.22), 0 8px 20px -8px rgba(15, 23, 42, 0.09) !important;
           overflow: hidden !important;
           top: calc(100% + 12px) !important;
       }

       .sg-cat-mega-layout {
           display: flex;
           align-items: stretch;
       }

       .sg-cat-left-pane {
           width: 305px;
           flex-shrink: 0;
           display: flex;
           flex-direction: column;
           background: #ffffff;
       }

       .sg-cat-text-col {
           flex: 1;
           min-width: 0;
           display: flex;
           flex-direction: column;
           gap: 1px;
       }

       .sg-cat-subcount {
           font-size: 11px;
           font-weight: 500;
           color: #94a3b8;
           line-height: 1.2;
       }

       .sg-cat-card.is-active {
           background: #f0fdf4 !important;
           border-color: #bbf7d0 !important;
           transform: translateX(2px);
       }

       .sg-cat-card.is-active .sg-cat-name {
           color: #15803d;
       }

       .sg-cat-card.is-active .sg-cat-arrow {
           color: #3bb77e;
           transform: translateX(3px);
       }

       /* Right Projected Subcategories Panel */
       .sg-cat-right-pane {
           display: none;
           width: 360px;
           border-left: 1px solid #eef2f6;
           background: linear-gradient(180deg, #fafdfb 0%, #ffffff 100%);
           padding: 16px 18px;
           animation: sgSubpaneReveal 0.16s ease-out;
       }

       .sg-cat-right-pane.is-visible {
           display: flex;
           flex-direction: column;
       }

       @keyframes sgSubpaneReveal {
           from {
               opacity: 0;
               transform: translateX(-6px);
           }
           to {
               opacity: 1;
               transform: translateX(0);
           }
       }

       .sg-subpane {
           display: none;
           flex-direction: column;
           height: 100%;
       }

       .sg-subpane.is-active {
           display: flex;
       }

       .sg-subpane-header {
           display: flex;
           align-items: center;
           justify-content: space-between;
           gap: 10px;
           padding-bottom: 13px;
           margin-bottom: 13px;
           border-bottom: 1px solid #eef2f6;
       }

       .sg-subpane-head-left {
           display: flex;
           align-items: center;
           gap: 10px;
           min-width: 0;
       }

       .sg-subpane-thumb {
           width: 38px;
           height: 38px;
           border-radius: 10px;
           background: #ffffff;
           border: 1px solid #dcfce7;
           display: inline-flex;
           align-items: center;
           justify-content: center;
           padding: 3px;
           flex-shrink: 0;
           overflow: hidden;
       }

       .sg-subpane-thumb img {
           width: 100% !important;
           height: 100% !important;
           object-fit: cover;
           border-radius: 7px;
           margin: 0 !important;
       }

       .sg-subpane-title {
           font-size: 14.5px;
           font-weight: 800;
           color: #253d4e;
           line-height: 1.2;
       }

       .sg-subpane-subtitle {
           font-size: 11.5px;
           font-weight: 500;
           color: #64748b;
           margin-top: 2px;
       }

       .sg-subpane-viewall {
           flex-shrink: 0;
           font-size: 12px;
           font-weight: 700;
           color: #15803d !important;
           background: #dcfce7;
           padding: 5px 10px;
           border-radius: 999px;
           text-decoration: none !important;
           white-space: nowrap;
           transition: background-color 0.15s ease, color 0.15s ease;
       }

       .sg-subpane-viewall:hover {
           background: #3bb77e;
           color: #ffffff !important;
       }

       .sg-subpane-grid {
           display: grid;
           grid-template-columns: repeat(2, minmax(0, 1fr));
           gap: 8px;
           align-content: start;
       }

       .sg-sub-chip {
           display: flex !important;
           align-items: center;
           gap: 8px;
           padding: 10px 12px;
           border-radius: 11px;
           background: #ffffff;
           border: 1px solid #eef2f6;
           color: #334155 !important;
           font-size: 13px;
           font-weight: 600;
           text-decoration: none !important;
           transition: all 0.15s ease;
       }

       .sg-sub-chip:hover {
           background: #f0fdf4;
           border-color: #86efac;
           color: #15803d !important;
           transform: translateY(-1px);
           box-shadow: 0 4px 12px rgba(59, 183, 126, 0.12);
       }

       .sg-sub-dot {
           width: 6px;
           height: 6px;
           border-radius: 50%;
           background: #3bb77e;
           flex-shrink: 0;
       }

       .sg-sub-label {
           flex: 1;
           min-width: 0;
           white-space: nowrap;
           overflow: hidden;
           text-overflow: ellipsis;
       }

       .sg-sub-chevron {
           color: #cbd5e1;
           flex-shrink: 0;
           transition: color 0.15s ease, transform 0.15s ease;
       }

       .sg-sub-chip:hover .sg-sub-chevron {
           color: #3bb77e;
           transform: translateX(2px);
       }

       .sg-subpane-empty {
           margin: auto 0;
           text-align: center;
           padding: 24px 16px;
           border-radius: 14px;
           background: #f8fafc;
           border: 1px dashed #cbd5e1;
       }

       .sg-subpane-empty p {
           font-size: 13px;
           color: #64748b;
           margin: 0 0 12px 0;
           line-height: 1.5;
       }

       .sg-subpane-cta {
           display: inline-flex !important;
           align-items: center;
           gap: 6px;
           padding: 8px 16px;
           border-radius: 999px;
           background: #3bb77e;
           color: #ffffff !important;
           font-size: 12.5px;
           font-weight: 700;
           text-decoration: none !important;
           transition: background-color 0.15s ease;
       }

       .sg-subpane-cta:hover {
           background: #2ca36c;
       }

       .sg-cat-dropdown-header {
           display: flex;
           align-items: center;
           justify-content: space-between;
           padding: 12px 16px;
           background: #f8fafc;
           border-bottom: 1px solid #eef2f6;
       }

       .sg-cat-dropdown-title {
           font-size: 12.5px;
           font-weight: 700;
           color: #253d4e;
           letter-spacing: 0.01em;
       }

       .sg-cat-dropdown-count {
           font-size: 11px;
           font-weight: 700;
           color: #15803d;
           background: #dcfce7;
           padding: 3px 9px;
           border-radius: 999px;
       }

       .sg-cat-grid {
           display: grid;
           grid-template-columns: 1fr;
           gap: 4px;
           padding: 8px;
           max-height: 360px;
           overflow-y: auto;
       }

       .sg-cat-grid.sg-cat-grid--two {
           grid-template-columns: repeat(2, minmax(0, 1fr));
           gap: 6px;
       }

       .sg-cat-card {
           display: flex !important;
           align-items: center !important;
           gap: 12px !important;
           padding: 8px 10px !important;
           border-radius: 12px !important;
           border: 1px solid transparent !important;
           text-decoration: none !important;
           color: #253d4e !important;
           transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease !important;
       }

       .sg-cat-card:hover {
           background: #f0fdf4 !important;
           border-color: #bbf7d0 !important;
           transform: translateX(2px);
       }

       .sg-cat-thumb-wrap {
           width: 40px;
           height: 40px;
           border-radius: 10px;
           background: #f8fafc;
           border: 1px solid #eef2f6;
           display: inline-flex;
           align-items: center;
           justify-content: center;
           overflow: hidden;
           flex-shrink: 0;
           padding: 3px;
       }

       .sg-cat-thumb {
           width: 100% !important;
           height: 100% !important;
           max-width: 34px !important;
           max-height: 34px !important;
           margin: 0 !important;
           object-fit: cover;
           border-radius: 7px;
       }

       .sg-cat-name {
           flex: 1;
           min-width: 0;
           font-size: 13.5px;
           font-weight: 700;
           color: #253d4e;
           white-space: nowrap;
           overflow: hidden;
           text-overflow: ellipsis;
       }

       .sg-cat-card:hover .sg-cat-name {
           color: #15803d;
       }

       .sg-cat-arrow {
           color: #cbd5e1;
           display: inline-flex;
           align-items: center;
           transition: color 0.15s ease, transform 0.15s ease;
       }

       .sg-cat-card:hover .sg-cat-arrow {
           color: #3bb77e;
           transform: translateX(3px);
       }

       .sg-cat-dropdown-footer {
           padding: 8px 10px;
           background: #f8fafc;
           border-top: 1px solid #eef2f6;
       }

       .sg-cat-all-link {
           display: flex !important;
           align-items: center;
           justify-content: center;
           gap: 6px;
           padding: 9px 14px;
           border-radius: 10px;
           background: #ffffff;
           border: 1px solid #e2e8f0;
           color: #253d4e !important;
           font-size: 12.5px;
           font-weight: 700;
           text-decoration: none !important;
           transition: all 0.16s ease;
       }

       .sg-cat-all-link:hover {
           background: #3bb77e;
           border-color: #3bb77e;
           color: #ffffff !important;
       }

       /* Redesigned Main Navigation Links */
       .sg-main-menu.main-menu > nav > ul {
           display: flex;
           align-items: center;
           gap: 4px;
       }

       .sg-main-menu.main-menu > nav > ul > li {
           line-height: normal !important;
           padding: 0 !important;
       }

       .sg-main-menu.main-menu > nav > ul > li > a {
           display: inline-flex !important;
           align-items: center;
           gap: 5px;
           line-height: 1 !important;
           padding: 10px 14px !important;
           border-radius: 999px !important;
           font-size: 14px !important;
           font-weight: 600 !important;
           color: #253d4e !important;
           transition: background-color 0.16s ease, color 0.16s ease !important;
       }

       .sg-main-menu.main-menu > nav > ul > li > a i {
           font-size: 9px !important;
           opacity: 0.65;
           transition: transform 0.18s ease, opacity 0.18s ease;
       }

       .sg-main-menu.main-menu > nav > ul > li:hover > a,
       .sg-main-menu.main-menu > nav > ul > li > a.active {
           background: #f0fdf4 !important;
           color: #2ca36c !important;
       }

       .sg-main-menu.main-menu > nav > ul > li:hover > a i {
           opacity: 1;
           transform: rotate(180deg);
       }

       /* Redesigned Subcategory Dropdowns */
       .sg-main-menu.main-menu > nav > ul > li ul.sub-menu.sg-submenu {
           min-width: 225px !important;
           padding: 8px !important;
           border-radius: 14px !important;
           border: 1px solid rgba(15, 23, 42, 0.08) !important;
           box-shadow: 0 18px 40px -10px rgba(15, 23, 42, 0.16) !important;
           margin-top: 10px !important;
           background: #ffffff !important;
       }

       .sg-main-menu.main-menu > nav > ul > li ul.sub-menu.sg-submenu li {
           margin-bottom: 2px !important;
       }

       .sg-main-menu.main-menu > nav > ul > li ul.sub-menu.sg-submenu li a {
           display: block !important;
           padding: 9px 12px !important;
           border-radius: 9px !important;
           font-size: 13.5px !important;
           font-weight: 600 !important;
           color: #334155 !important;
           line-height: 1.3 !important;
           transition: background-color 0.14s ease, color 0.14s ease, transform 0.14s ease !important;
       }

       .sg-main-menu.main-menu > nav > ul > li ul.sub-menu.sg-submenu li a:hover {
           background: #f0fdf4 !important;
           color: #15803d !important;
           transform: translateX(3px);
       }

       .sg-submenu-divider {
           height: 1px;
           background: #eef2f6;
           margin: 6px 4px !important;
       }

       .sg-main-menu.main-menu > nav > ul > li ul.sub-menu.sg-submenu li a.sg-submenu-view-all {
           font-size: 12.5px !important;
           font-weight: 700 !important;
           color: #3bb77e !important;
       }

       .sg-chevron {
           opacity: 0.75;
           transition: transform 0.16s ease;
       }

       .sg-action-slot:hover .sg-chevron {
           transform: rotate(180deg);
       }

       @media (max-width: 1199px) {
           .sg-nav-inner {
               gap: 14px;
           }
           .sg-brand-tagline {
               display: none;
           }
           .sg-action-pill {
               padding: 0 11px;
           }
           .sg-search-submit {
               padding: 0 14px;
           }
       }

       #searchProducts {
           position: absolute;
           top: calc(100% + 8px);
           left: 0;
           width: 100%;
           background: transparent;
           z-index: 1050;
           border-radius: 16px;
       }

       .sg-sd-panel {
           background: #ffffff;
           border-radius: 16px;
           border: 1px solid rgba(15, 23, 42, 0.08);
           box-shadow: 0 22px 50px -12px rgba(15, 23, 42, 0.22), 0 8px 20px -8px rgba(15, 23, 42, 0.1);
           overflow: hidden;
           animation: sgSdFadeIn 0.16s ease-out;
           text-align: left;
       }

       @keyframes sgSdFadeIn {
           from {
               opacity: 0;
               transform: translateY(-6px);
           }
           to {
               opacity: 1;
               transform: translateY(0);
           }
       }

       .sg-sd-header {
           display: flex;
           align-items: center;
           justify-content: space-between;
           gap: 10px;
           padding: 11px 16px;
           background: #f8fafc;
           border-bottom: 1px solid #eef2f6;
       }

       .sg-sd-header-label {
           font-size: 12px;
           font-weight: 600;
           color: #64748b;
           letter-spacing: 0.01em;
           white-space: nowrap;
           overflow: hidden;
           text-overflow: ellipsis;
       }

       .sg-sd-count-pill {
           flex-shrink: 0;
           font-size: 11px;
           font-weight: 700;
           color: #15803d;
           background: #dcfce7;
           padding: 3px 9px;
           border-radius: 999px;
       }

       .sg-sd-list {
           max-height: 360px;
           overflow-y: auto;
           padding: 6px;
       }

       .sg-sd-list::-webkit-scrollbar {
           width: 6px;
       }

       .sg-sd-list::-webkit-scrollbar-thumb {
           background: #cbd5e1;
           border-radius: 999px;
       }

       .sg-sd-item {
           display: flex !important;
           align-items: center;
           gap: 13px;
           padding: 10px 12px;
           border-radius: 12px;
           text-decoration: none !important;
           color: inherit;
           position: relative;
           transition: background-color 0.15s ease, transform 0.15s ease;
       }

       .sg-sd-item + .sg-sd-item {
           margin-top: 2px;
       }

       .sg-sd-item:hover,
       .sg-sd-item.is-active {
           background: #f0fdf4;
       }

       .sg-sd-item:hover::before,
       .sg-sd-item.is-active::before {
           content: "";
           position: absolute;
           left: 0;
           top: 10px;
           bottom: 10px;
           width: 3px;
           border-radius: 0 4px 4px 0;
           background: #3bb77e;
       }

       .sg-sd-thumb-wrap {
           position: relative;
           width: 54px;
           height: 54px;
           flex-shrink: 0;
           border-radius: 11px;
           background: #f8fafc;
           border: 1px solid #eef2f6;
           display: flex;
           align-items: center;
           justify-content: center;
           overflow: hidden;
           padding: 4px;
       }

       .sg-sd-thumb {
           width: 100%;
           height: 100%;
           object-fit: contain;
           transition: transform 0.2s ease;
       }

       .sg-sd-item:hover .sg-sd-thumb,
       .sg-sd-item.is-active .sg-sd-thumb {
           transform: scale(1.07);
       }

       .sg-sd-discount-tag {
           position: absolute;
           top: 3px;
           left: 3px;
           background: #ef4444;
           color: #ffffff;
           font-size: 9px;
           font-weight: 800;
           line-height: 1;
           padding: 2px 4px;
           border-radius: 4px;
       }

       .sg-sd-info {
           flex: 1;
           min-width: 0;
       }

       .sg-sd-name {
           font-size: 14.5px;
           font-weight: 700;
           color: #253d4e;
           line-height: 1.3;
           white-space: nowrap;
           overflow: hidden;
           text-overflow: ellipsis;
       }

       .sg-sd-mark {
           background: #dcfce7;
           color: #166534;
           padding: 0 3px;
           border-radius: 4px;
           font-weight: 800;
       }

       .sg-sd-meta {
           margin-top: 4px;
           display: flex;
           align-items: center;
           gap: 6px;
       }

       .sg-sd-cat {
           display: inline-block;
           font-size: 11px;
           font-weight: 600;
           color: #64748b;
           background: #f1f5f9;
           padding: 2px 8px;
           border-radius: 6px;
           line-height: 1.3;
       }

       .sg-sd-right {
           display: flex;
           align-items: center;
           gap: 10px;
           flex-shrink: 0;
           text-align: right;
       }

       .sg-sd-prices {
           display: flex;
           flex-direction: column;
           align-items: flex-end;
           line-height: 1.25;
       }

       .sg-sd-price {
           font-size: 15px;
           font-weight: 800;
           color: #3bb77e;
           white-space: nowrap;
       }

       .sg-sd-old-price {
           font-size: 11.5px;
           font-weight: 600;
           color: #94a3b8;
           text-decoration: line-through;
           white-space: nowrap;
       }

       .sg-sd-arrow {
           color: #cbd5e1;
           display: inline-flex;
           align-items: center;
           transition: transform 0.15s ease, color 0.15s ease;
       }

       .sg-sd-item:hover .sg-sd-arrow,
       .sg-sd-item.is-active .sg-sd-arrow {
           color: #3bb77e;
           transform: translateX(3px);
       }

       .sg-sd-footer {
           border-top: 1px solid #eef2f6;
           background: #f8fafc;
           padding: 8px 10px;
       }

       .sg-sd-view-all {
           display: flex !important;
           align-items: center;
           justify-content: center;
           gap: 6px;
           padding: 9px 14px;
           border-radius: 10px;
           font-size: 13px;
           font-weight: 600;
           color: #253d4e !important;
           background: #ffffff;
           border: 1px solid #e2e8f0;
           text-decoration: none !important;
           transition: all 0.16s ease;
       }

       .sg-sd-view-all:hover {
           background: #3bb77e;
           border-color: #3bb77e;
           color: #ffffff !important;
       }

       .sg-sd-empty {
           padding: 28px 20px;
           text-align: center;
       }

       .sg-sd-empty-icon {
           width: 52px;
           height: 52px;
           margin: 0 auto 12px;
           border-radius: 50%;
           background: #fef2f2;
           color: #b91c1c;
           display: flex;
           align-items: center;
           justify-content: center;
       }

       .sg-sd-empty-title {
           font-size: 15px;
           font-weight: 700;
           color: #253d4e;
           margin-bottom: 4px;
       }

       .sg-sd-empty-sub {
           font-size: 12.5px;
           color: #64748b;
           margin: 0 auto 14px;
           max-width: 280px;
           line-height: 1.45;
       }

       .sg-sd-empty-btn {
           display: inline-flex !important;
           align-items: center;
           gap: 6px;
           padding: 8px 16px;
           border-radius: 999px;
           background: #3bb77e;
           color: #ffffff !important;
           font-size: 12.5px;
           font-weight: 700;
           text-decoration: none !important;
           transition: background-color 0.16s ease, transform 0.16s ease;
       }

       .sg-sd-empty-btn:hover {
           background: #2fa06b;
           transform: translateY(-1px);
       }

       /* Loading skeleton */
       .sg-sd-skeleton-row {
           display: flex;
           align-items: center;
           gap: 13px;
           padding: 10px 14px;
       }

       .sg-sd-skel {
           background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
           background-size: 200% 100%;
           animation: sgSdShimmer 1.1s infinite linear;
           border-radius: 8px;
       }

       @keyframes sgSdShimmer {
           0% { background-position: 200% 0; }
           100% { background-position: -200% 0; }
       }

       .sg-sd-skel-thumb {
           width: 50px;
           height: 50px;
           border-radius: 10px;
           flex-shrink: 0;
       }

       .sg-sd-skel-lines {
           flex: 1;
           display: flex;
           flex-direction: column;
           gap: 7px;
       }

       .sg-sd-skel-title {
           height: 13px;
           width: 62%;
       }

       .sg-sd-skel-sub {
           height: 10px;
           width: 34%;
       }

       .sg-sd-skel-price {
           width: 58px;
           height: 15px;
           flex-shrink: 0;
       }
   </style>

   <script>
        function search_result_show() {
            if ($("#searchProducts").html().trim() !== "") {
                $("#searchProducts").stop(true, true).fadeIn(140);
            }
            if ($("#searchProducts-mobile").html().trim() !== "") {
                $("#searchProducts-mobile").stop(true, true).fadeIn(140);
            }
        }

        function search_result_hide() {
            setTimeout(function() {
                $("#searchProducts").stop(true, true).fadeOut(140);
                $("#searchProducts-mobile").stop(true, true).fadeOut(140);
            }, 220);
        }

        document.addEventListener("DOMContentLoaded", function() {
            var mega = document.getElementById("sgCatMegaDropdown");
            var rightPane = document.getElementById("sgCatRightPane");
            if (!mega || !rightPane) return;

            var catCards = mega.querySelectorAll(".sg-cat-card[data-cat-pane]");
            var subPanes = rightPane.querySelectorAll(".sg-subpane");

            function activateCategoryPane(card) {
                var targetId = card.getAttribute("data-cat-pane");
                catCards.forEach(function(c) { c.classList.remove("is-active"); });
                subPanes.forEach(function(p) { p.classList.remove("is-active"); });

                card.classList.add("is-active");
                var targetPane = document.getElementById(targetId);
                if (targetPane) {
                    targetPane.classList.add("is-active");
                    rightPane.classList.add("is-visible");
                }
            }

            catCards.forEach(function(card) {
                card.addEventListener("mouseenter", function() {
                    activateCategoryPane(card);
                });
                card.addEventListener("focus", function() {
                    activateCategoryPane(card);
                });
            });

            mega.addEventListener("mouseleave", function() {
                catCards.forEach(function(c) { c.classList.remove("is-active"); });
                subPanes.forEach(function(p) { p.classList.remove("is-active"); });
                rightPane.classList.remove("is-visible");
            });
        });

       var prevScrollpos = window.pageYOffset;
       window.addEventListener("scroll", function() {
           var el = document.getElementById("search_bar_hide_show");
           if (!el) return;
           var currentScrollPos = window.pageYOffset;
           if (prevScrollpos > currentScrollPos) {
               el.style.top = "0";
           } else {
               el.style.top = "-50px";
           }
           prevScrollpos = currentScrollPos;
       }, { passive: true });
   </script>

   {{-- Redesigned Mobile Side Drawer --}}
   <div class="mobile-header-active mobile-header-wrapper-style sg-mob-drawer">
       <div class="mobile-header-wrapper-inner sg-mob-drawer-inner">
           {{-- Branded Dark-Maroon Drawer Header --}}
           <div class="mobile-header-top sg-mob-drawer-top">
               <a href="{{ url('/') }}" class="sg-md-brand">
                   <span class="sg-md-logo-tile">
                       <img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" />
                   </span>
                   <span class="sg-md-brand-text">
                       <img src="{{ asset('front/assets/imgs/theme/smart_8i.png') }}" alt="Smart Groceries" class="sg-md-wordmark" />
                       <span class="sg-md-tagline"><span class="sg-md-dot"></span>Campus Express</span>
                   </span>
               </a>
               <div class="mobile-menu-close close-style-wrap close-style-position-inherit">
                   <button class="close-style search-close sg-md-close-btn" aria-label="Close menu">
                       <i class="icon-top"></i>
                       <i class="icon-bottom"></i>
                   </button>
               </div>
           </div>

           <div class="mobile-header-content-area sg-md-content">
               {{-- Auth / Account Quick Strip --}}
               @auth
                   @php
                       $mobFirstName = trim(explode(' ', trim((string) (Auth::user()->name ?? '')))[0] ?? '');
                       $mobInitial = $mobFirstName !== '' ? strtoupper(mb_substr($mobFirstName, 0, 1)) : 'U';
                   @endphp
                   <div class="sg-md-user-card">
                       <span class="sg-md-avatar">{{ $mobInitial }}</span>
                       <div class="sg-md-user-meta">
                           <strong>Hi, {{ $mobFirstName ?: 'Student' }}</strong>
                           <div class="sg-md-user-links">
                               <a href="{{ route('dashboard') }}">Dashboard</a>
                               <span>&bull;</span>
                               <a href="{{ route('user.order.page') }}">My Orders</a>
                               <span>&bull;</span>
                               <a href="{{ route('user.logout') }}" class="text-danger">Sign out</a>
                           </div>
                       </div>
                   </div>
               @else
                   <div class="sg-md-auth-row">
                       <a href="{{ route('login') }}" class="sg-md-btn-login" data-sg-auth-modal="login">Log In</a>
                       <a href="{{ route('register') }}" class="sg-md-btn-register" data-sg-auth-modal="register">Register Free</a>
                   </div>
               @endauth

               {{-- Primary Navigation Menu --}}
               <div class="mobile-menu-wrap sg-md-nav-wrap">
                   <nav>
                       <ul class="mobile-menu font-heading sg-md-menu">
                           @php
                               $all_categories = \Illuminate\Support\Facades\Cache::remember('all_categories_menu_with_sub', 86400, function() {
                                   return App\Models\Category::with(['subcategories' => function($query) {
                                       $query->orderBy('subcategory_name', 'ASC');
                                   }])->orderBy('category_name', 'ASC')->get();
                               });
                           @endphp
                           <li>
                               <a class="{{ request()->is('/') ? 'sg-md-active' : '' }}" href="{{ url('/') }}">
                                   <span class="sg-md-nav-icon">🏠</span> Home
                               </a>
                           </li>
                           <li>
                               <a class="{{ request()->routeIs('shop.page') ? 'sg-md-active' : '' }}" href="{{ route('shop.page') }}">
                                   <span class="sg-md-nav-icon">🛍️</span> Shop All Items
                               </a>
                           </li>
                           <li>
                               <a class="{{ request()->routeIs('bulk.order.*') ? 'sg-md-active' : '' }}" href="{{ route('bulk.order.index') }}">
                                   <span class="sg-md-nav-icon">📦</span> Bulk Order
                               </a>
                           </li>
                           <li class="menu-item-has-children">
                               <a href="#">
                                   <span class="sg-md-nav-icon">📦</span> Categories
                               </a>
                               <ul class="dropdown">
                                   @foreach ($all_categories as $category)
                                       @php $hasSubMob = $category->subcategories && $category->subcategories->isNotEmpty(); @endphp
                                       <li class="{{ $hasSubMob ? 'menu-item-has-children' : '' }}">
                                           <a href="{{ url('product/category/' . $category->id . '/' . $category->category_slug) }}">
                                               {{ $category->category_name }}
                                           </a>
                                           @if($hasSubMob)
                                               <ul class="dropdown">
                                                   @foreach ($category->subcategories as $subcategory)
                                                       <li>
                                                           <a href="{{ url('product/subcategory/' . $subcategory->id . '/' . $subcategory->subcategory_slug) }}">
                                                               {{ $subcategory->subcategory_name }}
                                                           </a>
                                                       </li>
                                                   @endforeach
                                               </ul>
                                           @endif
                                       </li>
                                   @endforeach
                               </ul>
                           </li>
                           <li>
                               <a href="{{ route('user.track.order') }}">
                                   <span class="sg-md-nav-icon">🚚</span> Track Order
                               </a>
                           </li>
                           <li>
                               <a href="{{ route('mycart') }}">
                                   <span class="sg-md-nav-icon">🛒</span> My Cart
                               </a>
                           </li>
                           <li>
                               <a href="{{ auth()->check() ? route('user.complaints') : route('login') }}">
                                   <span class="sg-md-nav-icon">💬</span> Complaints &amp; Suggestions
                               </a>
                           </li>
                           <li class="menu-item-has-children">
                               <a href="#">
                                   <span class="sg-md-nav-icon">ℹ️</span> More Info
                               </a>
                               <ul class="dropdown">
                                   <li><a href="{{ route('about_us') }}">About Us</a></li>
                                   <li><a href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                                   <li><a href="{{ route('terms_conditions') }}">Terms &amp; Conditions</a></li>
                               </ul>
                           </li>
                       </ul>
                   </nav>
               </div>

               {{-- Support Card --}}
               @php
                   $mobSupportPhone = (string) ($setting->support_phone ?? '0548795583 / 0555700931');
                   $mobTelHref = preg_replace('/[^0-9+]/', '', trim(explode('/', $mobSupportPhone)[0] ?? ''));
               @endphp
               <a href="{{ $mobTelHref ? 'tel:' . $mobTelHref : 'javascript:;' }}" class="sg-md-support-card">
                   <span class="sg-md-support-icon">
                       <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                           <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                       </svg>
                   </span>
                   <span class="sg-md-support-text">
                       <small>Need help? Tap to call</small>
                       <strong>{{ $mobSupportPhone }}</strong>
                   </span>
               </a>

               {{-- Social & Copyright --}}
               <div class="sg-md-footer">
                   <div class="sg-md-socials">
                       <span>Follow Us</span>
                       <div class="sg-md-social-icons">
                           @if(!empty($setting->facebook))
                               <a href="{{ $setting->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                                   <img src="{{ asset('front/assets/imgs/theme/icons/instagram_icon.png') }}" alt="Instagram" />
                               </a>
                           @endif
                           @if(!empty($setting->twitter))
                               <a href="{{ $setting->twitter }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                                   <img src="{{ asset('front/assets/imgs/theme/icons/whatsapp_icon.png') }}" alt="WhatsApp" />
                               </a>
                           @endif
                       </div>
                   </div>
                   <div class="sg-md-copy">&copy; {{ date('Y') }} Smart Groceries &amp; Delivery. All rights reserved.</div>
               </div>
           </div>
       </div>
   </div>

   <style>
       /* Redesigned Mobile Drawer */
       .sg-mob-drawer.mobile-header-wrapper-style {
           width: 310px !important;
           max-width: 86vw !important;
           background: #ffffff !important;
           box-shadow: 12px 0 40px rgba(15, 23, 42, 0.25) !important;
       }

       .sg-mob-drawer-inner {
           padding: 0 !important;
           display: flex;
           flex-direction: column;
           height: 100%;
       }

       .sg-mob-drawer-top.mobile-header-top {
           padding: 16px 18px !important;
           background: linear-gradient(135deg, #270d0d 0%, #3d1515 100%) !important;
           border-bottom: 2px solid #3bb77e !important;
           display: flex;
           align-items: center;
           justify-content: space-between;
       }

       .sg-md-brand {
           display: inline-flex;
           align-items: center;
           gap: 10px;
           text-decoration: none !important;
       }

       .sg-md-logo-tile {
           width: 40px;
           height: 40px;
           border-radius: 11px;
           background: rgba(255, 255, 255, 0.12);
           border: 1px solid rgba(255, 255, 255, 0.18);
           padding: 5px;
           display: inline-flex;
           align-items: center;
           justify-content: center;
       }

       .sg-md-logo-tile img {
           width: 100%;
           height: 100%;
           object-fit: contain;
       }

       .sg-md-brand-text {
           display: flex;
           flex-direction: column;
           gap: 2px;
       }

       .sg-md-wordmark {
           height: 17px;
           width: auto;
           object-fit: contain;
       }

       .sg-md-tagline {
           display: inline-flex;
           align-items: center;
           gap: 5px;
           font-size: 10px;
           font-weight: 600;
           color: rgba(255, 255, 255, 0.72);
       }

       .sg-md-dot {
           width: 6px;
           height: 6px;
           border-radius: 50%;
           background: #4ade80;
       }

       .sg-md-close-btn.close-style {
           background: rgba(255, 255, 255, 0.2) !important;
           border: 1.5px solid rgba(255, 255, 255, 0.38) !important;
           width: 34px !important;
           height: 34px !important;
           border-radius: 50% !important;
           display: inline-flex !important;
           align-items: center;
           justify-content: center;
       }

       .sg-md-close-btn.close-style > i {
           width: 14px !important;
           height: 2px !important;
           border-radius: 2px;
           background-color: #ffffff !important;
       }

       .sg-md-close-btn.close-style > i::before,
       .sg-md-close-btn.close-style > i::after {
           background-color: #ffffff !important;
           border-radius: 2px;
       }

       .sg-md-content.mobile-header-content-area {
           padding: 16px 16px 22px !important;
           flex: 1;
           overflow-y: auto;
       }

       /* Auth Row / User Card */
       .sg-md-auth-row {
           display: grid;
           grid-template-columns: repeat(2, 1fr);
           gap: 8px;
           margin-bottom: 16px;
       }

       .sg-md-btn-login,
       .sg-md-btn-register {
           display: inline-flex !important;
           align-items: center;
           justify-content: center;
           height: 40px;
           border-radius: 11px;
           font-size: 13px;
           font-weight: 700;
           text-decoration: none !important;
       }

       .sg-md-btn-login {
           background: #f8fafc;
           border: 1.5px solid #e2e8f0;
           color: #253d4e !important;
       }

       .sg-md-btn-register {
           background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
           color: #ffffff !important;
           box-shadow: 0 4px 12px rgba(59, 183, 126, 0.3);
       }

       .sg-md-user-card {
           display: flex;
           align-items: center;
           gap: 10px;
           padding: 10px 12px;
           border-radius: 13px;
           background: #f0fdf4;
           border: 1px solid #dcfce7;
           margin-bottom: 16px;
       }

       .sg-md-avatar {
           width: 36px;
           height: 36px;
           border-radius: 50%;
           background: #3bb77e;
           color: #ffffff;
           font-weight: 800;
           font-size: 15px;
           display: inline-flex;
           align-items: center;
           justify-content: center;
           flex-shrink: 0;
       }

       .sg-md-user-meta strong {
           display: block;
           font-size: 13.5px;
           color: #253d4e;
           line-height: 1.2;
       }

       .sg-md-user-links {
           display: flex;
           align-items: center;
           gap: 6px;
           margin-top: 3px;
           font-size: 11.5px;
           font-weight: 600;
           color: #94a3b8;
       }

       .sg-md-user-links a {
           color: #15803d;
           text-decoration: none;
       }

       /* Mobile Menu List */
       .sg-md-nav-wrap {
           border: none !important;
           padding-bottom: 8px !important;
           margin-bottom: 14px !important;
       }

       .sg-md-menu > li {
           border-bottom: 1px solid #f1f5f9 !important;
           padding: 3px 0 !important;
       }

       .sg-md-menu > li:last-child {
           border-bottom: none !important;
       }

       .sg-md-menu > li > a {
           display: flex !important;
           align-items: center;
           gap: 10px;
           padding: 10px 10px !important;
           border-radius: 10px;
           font-size: 14px !important;
           font-weight: 700 !important;
           color: #253d4e !important;
           transition: background-color 0.14s ease, color 0.14s ease;
       }

       .sg-md-menu > li > a.sg-md-active,
       .sg-md-menu > li > a:active {
           background: #f0fdf4 !important;
           color: #15803d !important;
       }

       .sg-md-nav-icon {
           font-size: 15px;
           line-height: 1;
       }

       .sg-md-menu li.menu-item-has-children .menu-expand {
           top: 9px !important;
           right: 6px !important;
       }

       .sg-md-menu ul.dropdown {
           padding: 4px 0 8px 34px !important;
       }

       .sg-md-menu ul.dropdown li a {
           font-size: 13px !important;
           font-weight: 600 !important;
           color: #475569 !important;
           padding: 6px 0 !important;
       }

       /* Support Card */
       .sg-md-support-card {
           display: flex !important;
           align-items: center;
           gap: 11px;
           padding: 12px 14px;
           border-radius: 14px;
           background: #f0fdf4;
           border: 1px solid #dcfce7;
           text-decoration: none !important;
           margin-bottom: 16px;
       }

       .sg-md-support-icon {
           width: 34px;
           height: 34px;
           border-radius: 10px;
           background: #3bb77e;
           color: #ffffff;
           display: inline-flex;
           align-items: center;
           justify-content: center;
           flex-shrink: 0;
       }

       .sg-md-support-text {
           display: flex;
           flex-direction: column;
           line-height: 1.25;
           min-width: 0;
       }

       .sg-md-support-text small {
           font-size: 11px;
           font-weight: 600;
           color: #64748b;
       }

       .sg-md-support-text strong {
           font-size: 12.5px;
           font-weight: 800;
           color: #15803d;
       }

       /* Footer */
       .sg-md-footer {
           border-top: 1px solid #f1f5f9;
           padding-top: 14px;
       }

       .sg-md-socials {
           display: flex;
           align-items: center;
           justify-content: space-between;
           margin-bottom: 12px;
       }

       .sg-md-socials span {
           font-size: 12.5px;
           font-weight: 700;
           color: #475569;
       }

       .sg-md-social-icons {
           display: inline-flex;
           gap: 8px;
       }

       .sg-md-social-icons a {
           width: 34px;
           height: 34px;
           border-radius: 50%;
           background: #f8fafc;
           border: 1px solid #e2e8f0;
           display: inline-flex;
           align-items: center;
           justify-content: center;
       }

       .sg-md-social-icons a img {
           width: 19px;
           height: 19px;
           object-fit: contain;
       }

       .sg-md-copy {
           font-size: 11px;
           color: #94a3b8;
           text-align: center;
       }
   </style>
   <script>
       document.addEventListener('DOMContentLoaded', function () {
           var ticker = document.getElementById('sg-topbar-ticker');
           if (!ticker) {
               return;
           }
           var items = ticker.querySelectorAll('ul > li');
           if (!items.length) {
               return;
           }

           var currentIndex = 0;
           var isPaused = false;
           var exitTimer = null;

           for (var i = 0; i < items.length; i++) {
               items[i].classList.remove('is-active', 'is-exiting');
               items[i].removeAttribute('style');
           }
           items[0].classList.add('is-active');

           if (items.length <= 1) {
               return;
           }

           var wrap = ticker.closest('.sg-topbar-ticker-wrap');
           if (wrap) {
               wrap.addEventListener('mouseenter', function () {
                   isPaused = true;
               });
               wrap.addEventListener('mouseleave', function () {
                   isPaused = false;
               });
           }

           setInterval(function () {
               if (isPaused || document.hidden) {
                   return;
               }

               var current = items[currentIndex];
               var nextIndex = (currentIndex + 1) % items.length;
               var next = items[nextIndex];

               current.classList.add('is-exiting');
               if (exitTimer) {
                   clearTimeout(exitTimer);
               }
               exitTimer = setTimeout(function () {
                   current.classList.remove('is-active', 'is-exiting');
                   next.classList.remove('is-exiting');
                   next.classList.add('is-active');
                   currentIndex = nextIndex;
               }, 220);
           }, 3500);
       });
   </script>
