<!DOCTYPE html>
<html class="no-js" lang="en">
   <head>
      <meta charset="utf-8" />
      <title>@yield('title')</title>
      <meta http-equiv="x-ua-compatible" content="ie=edge" />
      <meta name="title" content="{{ optional($seo)->meta_title }}" />
      <meta name="author" content="{{ optional($seo)->meta_author }}" />
      <meta name="keywords" content="{{ optional($seo)->meta_keyword }}" />
      <meta name="description" content="{{ optional($seo)->meta_description }}" />

      <meta name="csrf-token" content="{{ csrf_token() }}">

      {{-- <meta name="viewport" content="width=device-width, initial-scale=1" /> --}}
      <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
      @php
         $rawPageTitle = trim(strip_tags($__env->yieldContent('title')));
         $decodedPageTitle = $rawPageTitle !== '' ? html_entity_decode($rawPageTitle, ENT_QUOTES, 'UTF-8') : '';
         $ogTitle = $decodedPageTitle !== ''
            ? $decodedPageTitle
            : (optional($seo)->meta_title ?: 'Smart Groceries & Delivery — Trusted Campus Groceries');
         $ogDescription = optional($seo)->meta_description ?: 'Order fresh, affordable groceries online with scheduled doorstep delivery to your campus hall or hostel. Payments secured by Paystack.';
         $ogImage = asset('front/assets/imgs/theme/smart_5.png');
      @endphp
      <meta property="og:site_name" content="Smart Groceries & Delivery" />
      <meta property="og:title" content="{{ $ogTitle }}" />
      <meta property="og:description" content="{{ $ogDescription }}" />
      <meta property="og:type" content="website" />
      <meta property="og:url" content="{{ url()->current() }}" />
      <meta property="og:image" content="{{ $ogImage }}" />
      <meta name="twitter:card" content="summary" />
      <meta name="twitter:title" content="{{ $ogTitle }}" />
      <meta name="twitter:description" content="{{ $ogDescription }}" />
      <meta name="twitter:image" content="{{ $ogImage }}" />

      <!-- DNS Prefetch & Preconnect for faster CDN loading -->
      <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />
      <link rel="preconnect" href="https://cdn-uicons.flaticon.com" crossorigin />
      <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />
      <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com" />
      <link rel="dns-prefetch" href="https://cdn-uicons.flaticon.com" />
      <link rel="dns-prefetch" href="https://cdn.jsdelivr.net" />

      <!-- Favicon -->
      <link rel="icon" type="image/png" href="{{ asset('front/assets/imgs/theme/_favicon/favicon-96x96.png') }}" sizes="96x96" />
      <link rel="icon" type="image/svg+xml" href="{{ asset('front/assets/imgs/theme/_favicon/favicon.svg') }}" />
      <link rel="shortcut icon" href="{{ asset('front/assets/imgs/theme/_favicon/favicon.ico') }}" />
      <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('front/assets/imgs/theme/_favicon/apple-touch-icon.png') }}" />
      <meta name="apple-mobile-web-app-title" content="smartgroceries.org" />
      <link rel="manifest" href="{{ asset('front/assets/imgs/theme/_favicon/site.webmanifest') }}" />

      <!-- Critical CSS (render-blocking - keep minimal) -->
      <link rel="stylesheet" href="{{ asset('front/assets/css/main.css?v=5.3') }}" />
      <link rel="stylesheet" href="{{ asset('front/assets/css/premium-select.css?v=' . (file_exists(public_path('front/assets/css/premium-select.css')) ? filemtime(public_path('front/assets/css/premium-select.css')) : '1.0')) }}" />

      <!-- Non-critical CSS (load async via media trick) -->
      <link rel="stylesheet" href="{{ asset('front/assets/css/plugins/animate.min.css') }}" media="print" onload="this.media='all'" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" media="print" onload="this.media='all'" />
      <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.6.0/uicons-solid-straight/css/uicons-solid-straight.css' media="print" onload="this.media='all'" />
      <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-straight/css/uicons-regular-straight.css' media="print" onload="this.media='all'" />
      <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css' media="print" onload="this.media='all'" />
      <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.6.0/uicons-bold-rounded/css/uicons-bold-rounded.css' media="print" onload="this.media='all'" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" media="print" onload="this.media='all'" />
      <link href="{{ asset('back/assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" media="print" onload="this.media='all'" />

      <!-- Stripe JS: only loaded on checkout pages -->
      @hasSection('needs_stripe')
      <script src="https://js.stripe.com/v3/"></script>
      @endif

      <!-- Custom CSS Overrides for product grid action buttons (Desktop & Mobile) -->
      <style>
         /* Completely hide category name above product name on cards */
         .product-cart-wrap .product-category {
            display: none !important;
         }

         /* Completely hide product action buttons below product name on mobile */
         .product-action-1-mobile {
            display: none !important;
         }

         /* Completely hide all Compare buttons across all views (Desktop & Mobile) */
         .product-cart-wrap .product-action-1 a.action-btn[aria-label="Compare"],
         .product-cart-wrap .product-action-1 a.action-btn[onclick*="Compare"],
         .product-cart-wrap .product-action-1 a.action-btn[onclick*="addToCompare"],
         .product-cart-wrap .product-action-1-mobile a.action-btn[aria-label="Compare"],
         a.action-btn[aria-label="Compare"] {
            display: none !important;
         }

         /* Master Horizontal Quantity Control Styling (+ QTY -) */
         .detail-qty {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            position: relative !important;
            padding: 4px 10px !important;
            border-radius: 25px !important;
            border: 1.5px solid #e2e8f0 !important;
            background: #ffffff !important;
            box-sizing: border-box !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 110px !important;
            height: 44px !important;
            overflow: hidden !important;
         }

         .detail-qty > a,
         .detail-qty > a.qty-up,
         .detail-qty > a.qty-down,
         .detail-qty > a:hover,
         .detail-qty > a:focus,
         .detail-qty > a:active,
         .detail-qty > a:visited {
            position: static !important;
            top: auto !important;
            bottom: auto !important;
            right: auto !important;
            left: auto !important;
            transform: none !important;
            flex-shrink: 0 !important;
            background-color: #3bb77e !important;
            color: #ffffff !important;
            width: 26px !important;
            height: 26px !important;
            border-radius: 50% !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-weight: 800 !important;
            font-size: 16px !important;
            line-height: 1 !important;
            text-decoration: none !important;
            box-shadow: 0 2px 4px rgba(59, 183, 126, 0.25) !important;
         }

         .detail-qty > input.qty-val {
            position: static !important;
            width: 28px !important;
            text-align: center !important;
            border: none !important;
            font-weight: 800 !important;
            color: #253D4E !important;
            margin: 0 !important;
            font-size: 14px !important;
            background: transparent !important;
            box-shadow: none !important;
            outline: none !important;
            padding: 0 !important;
         }

         /* Make product image wrapper overflow visible globally so tooltips aren't clipped */
         .product-cart-wrap .product-img-action-wrap {
            overflow: visible !important;
         }

         /* Desktop hover actions */
         .product-cart-wrap .product-action-1 {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            white-space: nowrap !important;
            background-color: #fff !important;
            border-radius: 5px !important;
            border: 1px solid #BCE3C9 !important;
         }
         .product-cart-wrap .product-action-1 a.action-btn {
         }
         .premium-product-item .content h6.title a {
            color: #253D4E !important;
            text-decoration: none !important;
            transition: color 0.2s ease !important;
         }
         .premium-product-item .content h6.title a:hover {
            color: #3bb77e !important;
         }
         .premium-product-item .content .price {
            font-size: 15px !important;
            font-weight: 700 !important;
            color: #3bb77e !important;
         }
         .premium-product-item .content .price-container {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            flex-wrap: wrap !important;
         }
         .premium-product-item .content .old-price {
            font-size: 12px !important;
            text-decoration: line-through !important;
            color: #adadad !important;
            font-weight: 600 !important;
         }

         /* Premium Product Category Navigation Tabs */
         .nav-tabs.links {
            border-bottom: none !important;
            display: flex !important;
            gap: 8px !important;
            flex-wrap: wrap !important;
            justify-content: center !important;
            max-width: 820px !important;
            margin: 0 auto !important;
         }
         .nav-tabs.links .nav-item {
            margin-bottom: 5px !important;
         }
         .nav-tabs.links .nav-link {
            padding: 8px 18px !important;
            background-color: #f4f6f8 !important;
            border-radius: 30px !important;
            border: 1px solid #eef0f2 !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            color: #4f5d66 !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            margin-left: 0 !important;
         }
         .nav-tabs.links .nav-link:first-child {
            padding: 8px 18px !important;
            margin-left: 0 !important;
         }
         .nav-tabs.links .nav-link:hover {
            background-color: #eef0f2 !important;
            color: #3bb77e !important;
            transform: translateY(-2px) !important;
            border-color: #d1d5db !important;
         }
         .nav-tabs.links .nav-link.active {
            background-color: #3bb77e !important;
            color: #ffffff !important;
            border-color: #3bb77e !important;
            box-shadow: 0 8px 20px rgba(59, 183, 126, 0.2) !important;
         }

         @media (max-width: 768px) {
            .section-title.style-2 {
               gap: 10px !important;
               margin-bottom: 20px !important;
            }
            .nav-tabs.links {
               display: flex !important;
               flex-wrap: nowrap !important;
               overflow-x: auto !important;
               -webkit-overflow-scrolling: touch !important;
               width: 100% !important;
               padding-bottom: 8px !important;
               padding-left: 15px !important;
               padding-right: 15px !important;
               border-bottom: none !important;
               scroll-behavior: smooth !important;
               justify-content: flex-start !important;
            }
            .nav-tabs.links::-webkit-scrollbar {
               display: none !important;
            }
            .nav-tabs.links .nav-item {
               flex: 0 0 auto !important;
               margin-bottom: 0 !important;
            }
         }

         /* Centered Products Category Section Header */
         .section-title.style-2 {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            margin-bottom: 30px !important;
            gap: 15px !important;
            border-bottom: none !important;
         }
         .section-title.style-2::after {
            display: none !important;
         }
         .products-category-title {
            font-size: 20px !important;
            font-weight: 700 !important;
            color: #253D4E !important;
            text-transform: capitalize !important;
            margin: 0 !important;
            cursor: pointer !important;
            user-select: none !important;
            transition: all 0.3s ease !important;
            position: relative !important;
            padding-bottom: 8px !important;
         }
         .products-category-title::after {
            content: "" !important;
            width: 40px !important;
            height: 2px !important;
            position: absolute !important;
            bottom: 0 !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            background-color: #BCE3C9 !important;
            transition: all 0.3s ease !important;
         }
         .products-category-title:hover {
            color: #3bb77e !important;
         }
         .products-category-title:hover::after {
            width: 70px !important;
            background-color: #3bb77e !important;
         }

         /* Premium Custom Checkboxes and Filter Widget */
         .premium-filter-widget .premium-custom-checkbox {
            position: relative !important;
            padding-left: 28px !important;
            margin-bottom: 12px !important;
            cursor: pointer !important;
            user-select: none !important;
            display: block !important;
         }
         .premium-filter-widget .premium-custom-checkbox input {
            position: absolute !important;
            opacity: 0 !important;
            cursor: pointer !important;
            height: 0 !important;
            width: 0 !important;
         }
         .premium-filter-widget .checkmark {
            position: absolute !important;
            top: 2px !important;
            left: 0 !important;
            height: 18px !important;
            width: 18px !important;
            background-color: #fff !important;
            border: 2px solid #e2e8f0 !important;
            border-radius: 4px !important;
            transition: all 0.25s ease !important;
         }
         .premium-filter-widget .premium-custom-checkbox:hover input ~ .checkmark {
            border-color: #BCE3C9 !important;
         }
         .premium-filter-widget .premium-custom-checkbox input:checked ~ .checkmark {
            background-color: #3bb77e !important;
            border-color: #3bb77e !important;
         }
         .premium-filter-widget .checkmark:after {
            content: "" !important;
            position: absolute !important;
            display: none !important;
         }
         .premium-filter-widget .premium-custom-checkbox input:checked ~ .checkmark:after {
            display: block !important;
         }
         .premium-filter-widget .premium-custom-checkbox .checkmark:after {
            left: 5px !important;
            top: 1px !important;
            width: 5px !important;
            height: 9px !important;
            border: solid white !important;
            border-width: 0 2px 2px 0 !important;
            transform: rotate(45deg) !important;
         }
         .premium-filter-widget .form-check-label {
            color: #253D4E !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            transition: color 0.2s ease !important;
         }
         .premium-filter-widget .premium-custom-checkbox:hover .form-check-label,
         .premium-filter-widget .premium-custom-checkbox input:checked ~ .form-check-label {
            color: #3bb77e !important;
         }
         .premium-filter-widget .count-badge {
            float: right !important;
            background-color: #f0f4f2 !important;
            color: #7e8e97 !important;
            font-size: 11px !important;
            font-weight: 600 !important;
            padding: 2px 6px !important;
            border-radius: 10px !important;
            transition: all 0.2s ease !important;
         }
         .premium-filter-widget .premium-custom-checkbox:hover .count-badge,
         .premium-filter-widget .premium-custom-checkbox input:checked ~ .form-check-label .count-badge {
            background-color: #3bb77e !important;
            color: #fff !important;
         }
         .filter-scroll-list {
            max-height: 240px !important;
            overflow-y: auto !important;
            padding-right: 8px !important;
            margin-bottom: 15px !important;
         }
         .filter-scroll-list::-webkit-scrollbar {
            width: 5px !important;
         }
         .filter-scroll-list::-webkit-scrollbar-track {
            background: #f1f5f9 !important;
            border-radius: 10px !important;
         }
         .filter-scroll-list::-webkit-scrollbar-thumb {
            background: #cbd5e1 !important;
            border-radius: 10px !important;
         }
         .filter-scroll-list::-webkit-scrollbar-thumb:hover {
            background: #94a3b8 !important;
         }
         .btn-reset-filter {
            background: transparent !important;
            border: 1px solid #ff5a5a !important;
            color: #ff5a5a !important;
            padding: 6px 14px !important;
            border-radius: 30px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            cursor: pointer !important;
            margin: 10px 0 !important;
            width: auto !important;
            justify-content: center !important;
         }
         .btn-reset-filter:hover {
            background-color: #ff5a5a !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(255, 90, 90, 0.15) !important;
         }
         .btn-reset-filter-header {
            background: #f0fdf4 !important;
            border: 1px solid #3bb77e !important;
            color: #3bb77e !important;
            padding: 8px 18px !important;
            border-radius: 30px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            cursor: pointer !important;
            margin: 0 !important;
         }
         .btn-reset-filter-header:hover {
            background-color: #3bb77e !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(59, 183, 126, 0.15) !important;
         }
         .shop-overlay-loader {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            background: rgba(255,255,255,0.7) !important;
            z-index: 10 !important;
            display: flex !important;
            align-items: flex-start !important;
            justify-content: center !important;
            padding-top: 150px !important;
         }
         .shop-spinner {
            width: 40px !important;
            height: 40px !important;
            border: 4px solid #f3f3f3 !important;
            border-top: 4px solid #3bb77e !important;
            border-radius: 50% !important;
            animation: spin 0.8s linear infinite !important;
         }
         @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
         }

         /* Custom Layout Width, Padding & Title Size Enhancements */
         @media (min-width: 1200px) {
            .container {
               max-width: 1380px !important;
            }
         }
         @media (min-width: 1400px) {
            .container {
               max-width: 1540px !important;
            }
         }
         
         /* Reduce padding in sidebar widgets so checkboxes fit on one line */
         .primary-sidebar .premium-filter-widget,
         .primary-sidebar .product-sidebar {
            padding: 24px 18px !important;
         }

         /* Reduce title size of Category, Brand and New products widgets */
         .collapsible-widget-title {
            font-size: 17px !important;
            font-weight: 700 !important;
            margin-bottom: 20px !important;
            cursor: pointer !important;
            display: block !important;
         }

         /* Chevron toggle icons rotation */
         .collapsible-widget-title .toggle-icon {
            float: right !important;
            transition: transform 0.3s ease !important;
         }
         .widget-collapsed .toggle-icon {
            transform: rotate(0deg) !important;
         }
         .sidebar-widget:not(.widget-collapsed) .toggle-icon {
            transform: rotate(180deg) !important;
         }
         
         /* Slightly reduce label text size */
         .premium-filter-widget .premium-custom-checkbox .form-check-label {
            font-size: 13.5px !important;
            font-weight: 550 !important;
         }

         /* Reduce product title size and keep it on a single line */
         .product-cart-wrap .product-content-wrap h2 {
            font-size: 13.5px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            margin-bottom: 4px !important;
         }

         /* Reduce Add button size and padding to prevent wrapping issues */
         .product-cart-wrap .product-card-bottom .add-cart .add {
            padding: 4px 10px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            border-radius: 4px !important;
         }
         
         /* Ensure prices do not wrap and have clear spacing */
         .product-cart-wrap .product-card-bottom .product-price span {
            font-size: 14.5px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
         }
         .product-cart-wrap .product-card-bottom .product-price span.old-price {
            font-size: 11.5px !important;
            margin-left: 4px !important;
         }

         /* Desktop View: Reduce height and width of product cards, and reduce product image size */
         @media (min-width: 992px) {
            .product-cart-wrap {
               max-width: 175px !important;
               margin-left: auto !important;
               margin-right: auto !important;
            }
            .product-cart-wrap .product-img-action-wrap {
               padding: 6px !important;
               max-height: 135px !important;
            }
            .product-cart-wrap .product-img-action-wrap .product-img {
               height: 120px !important;
               max-height: 120px !important;
            }
            .product-cart-wrap .product-img-action-wrap .product-img a {
               height: 100% !important;
               display: flex !important;
               align-items: center !important;
               justify-content: center !important;
            }
            .product-cart-wrap .product-img-action-wrap .product-img a img {
               height: 120px !important;
               max-height: 120px !important;
               width: 100% !important;
               object-fit: contain !important;
            }
            .product-cart-wrap .product-content-wrap {
               padding: 4px 8px 8px 8px !important;
            }
         }

         @media (max-width: 991px) {
            input:not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="file"]):not([type="hidden"]):not([type="submit"]):not([type="button"]):not(.qty-val),
            textarea,
            select {
               font-size: 16px !important;
               touch-action: manipulation;
            }
         }
       </style>
   </head>
   <body>
      @include('front.body.pre_loader')
      @include('front.body.impersonate_banner')
      {{-- @include('front.body.loader') --}}
      @include('front.body.quick_view')
      @include('front.body.header')
      <main class="main">
         @yield('content')
      </main>
      @include('front.body.footer')
      @include('front.body.mobile_bottom_nav')
      @include('front.body.desktop_floating_search')
      @guest
         @include('front.body.auth_modal')
      @endguest
      <!-- Core JS (must load first - not deferred) -->
      <script src="{{ asset('front/assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
      <script src="{{ asset('front/assets/js/vendor/bootstrap.bundle.min.js') }}"></script>

      <!-- Deferred Vendor JS (non-blocking) -->
      <script src="{{ asset('front/assets/js/vendor/modernizr-3.6.0.min.js') }}" defer></script>
      {{-- <script src="{{ asset('front/assets/js/jquery.min.js') }}"></script> --}}
      <script src="{{ asset('front/assets/js/vendor/jquery-migrate-3.3.0.min.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/slick.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/jquery.syotimer.min.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/waypoints.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/wow.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/perfect-scrollbar.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/magnific-popup.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/select2.min.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/counterup.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/jquery.countdown.min.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/images-loaded.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/isotope.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/scrollup.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/jquery.theia.sticky.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/jquery.elevatezoom.js') }}" defer></script>
      <!-- Template JS -->
      <script src="{{ asset('front/assets/js/main.js?v=' . (file_exists(public_path('front/assets/js/main.js')) ? filemtime(public_path('front/assets/js/main.js')) : '5.7')) }}" defer></script>
      <script src="{{ asset('front/assets/js/shop.js?v=' . (file_exists(public_path('front/assets/js/shop.js')) ? filemtime(public_path('front/assets/js/shop.js')) : '6.4')) }}" defer></script>
      <script src="{{ asset('front/assets/js/script.js?v=' . (file_exists(public_path('front/assets/js/script.js')) ? filemtime(public_path('front/assets/js/script.js')) : '2.1')) }}" defer></script>
      <script src="{{ asset('front/assets/js/premium-select.js?v=' . (file_exists(public_path('front/assets/js/premium-select.js')) ? filemtime(public_path('front/assets/js/premium-select.js')) : '1.0')) }}" defer></script>
      <script src="{{ asset('back/assets/plugins/datatable/js/jquery.dataTables.min.js') }}" defer></script>
      <script>
         $(document).ready(function() {
            if ($('#example').length) { $('#example').DataTable(); }
           } );
      </script>
      <script src="{{ asset('front/assets/js/code.js?v=' . (file_exists(public_path('front/assets/js/code.js')) ? filemtime(public_path('front/assets/js/code.js')) : '2.1')) }}" defer></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" defer></script>
      <script src="//cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" defer></script>
      <script>
         document.addEventListener('DOMContentLoaded', function() {
            @if(Session::has('message'))
            var type = "{{ Session::get('alert-type','info') }}";
            var message = "{{ Session::get('message') }}";

            if (typeof toastr !== 'undefined') {
               switch(type){
                  case 'info': toastr.info(message); break;
                  case 'success': toastr.success(message); break;
                  case 'warning': toastr.warning(message); break;
                  case 'error': toastr.error(message); break;
               }
            }

            if (typeof Swal !== 'undefined' && (type === 'error' || type === 'warning')) {
               Swal.fire({
                  icon: type === 'error' ? 'error' : 'warning',
                  title: type === 'error' ? 'Notice' : 'Warning',
                  text: message,
                  confirmButtonColor: '#3bb77e'
               });
            }
            @endif
         });
      </script>

      <script type="text/javascript">
         $.ajaxSetup({
             headers:{
                 'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
             }
         })
         /// Start product view with Modal (instant image preview + client-side cache + hover prefetch)
         window.__sgQuickViewCache = window.__sgQuickViewCache || new Map();
         window.__sgQuickViewInFlight = window.__sgQuickViewInFlight || new Map();
         window.__sgQuickViewActiveId = null;

         function fetchQuickViewData(id) {
            var cacheKey = String(id);
            if (window.__sgQuickViewCache.has(cacheKey)) {
               return $.Deferred().resolve(window.__sgQuickViewCache.get(cacheKey)).promise();
            }
            if (window.__sgQuickViewInFlight.has(cacheKey)) {
               return window.__sgQuickViewInFlight.get(cacheKey);
            }

            var req = $.ajax({
               type: 'GET',
               url: '/product/view/modal/' + id,
               dataType: 'json'
            }).done(function(data) {
               window.__sgQuickViewCache.set(cacheKey, data);
            }).always(function() {
               window.__sgQuickViewInFlight.delete(cacheKey);
            });

            window.__sgQuickViewInFlight.set(cacheKey, req);
            return req;
         }

         function prefetchQuickView(id) {
            if (!id) return;
            var cacheKey = String(id);
            if (window.__sgQuickViewCache.has(cacheKey) || window.__sgQuickViewInFlight.has(cacheKey)) {
               return;
            }
            fetchQuickViewData(id);
         }

         $(document).on('mouseenter touchstart focus', '[data-bs-target="#quickViewModal"][onclick*="productView"]', function() {
            var match = ($(this).attr('onclick') || '').match(/productView\(\s*['"]?(\d+)['"]?\s*\)/);
            if (match && match[1]) {
               prefetchQuickView(match[1]);
            }
         });

         function renderQuickViewData(id, data) {
            $('#pname').text(data.product.product_name);
            var formattedSellingPrice = parseFloat(data.product.selling_price || 0).toFixed(2);
            $('#pprice').text(formattedSellingPrice);
            $('#pcode').text(data.product.product_code || '—');
            $('#pcategory').text(data.product.category ? data.product.category.category_name : '—');
            $('#pbrand').text(data.product.brand ? data.product.brand.brand_name : '—');

            var thumbUrl = '/' + String(data.product.product_thumbnail || '').replace(/^\/+/, '');
            var $img = $('#pimage');
            if ($img.attr('src') !== thumbUrl) {
               $img.attr('src', thumbUrl);
            }
            $('#sgQvStage').removeClass('is-loading');

            if (data.product.product_slug) {
               $('#qvFullDetailsLink').attr('href', '/product/details/' + id + '/' + data.product.product_slug);
            }

            $('#pvendor_id').text(data.product.vendor_id || '');
            $('#product_id').val(id);
            $('#qty').val(1);
            $('#total_stock').text(data.total_stock);
            $('#modal-qty-stock').html('');

            if (data.product.discount_price == null || parseFloat(data.product.discount_price) <= 0) {
               $('#oldprice').text('').attr('data-base-price', '');
               $('#hide_curreny').text('');
               $('#qvOldPriceWrap').hide();
               $('#pprice').text(formattedSellingPrice).attr('data-base-price', data.product.selling_price);
            } else {
               $('#pprice').text(parseFloat(data.new_price).toFixed(2)).attr('data-base-price', data.new_price);
               $('#oldprice').text(formattedSellingPrice).attr('data-base-price', data.product.selling_price);
               $('#hide_curreny').text('Gh');
               $('#qvOldPriceWrap').show();
            }

            if (data.total_stock > 0) {
               $('#stockout').text('').hide();
               $('#call_us').text('');
               $('#total_stock').text(data.total_stock);
               $('#available').text('Available in stock').show();
               $('#quantity_stock').text('');
            } else {
               $('#available').text('').hide();
               $('#stockout').text('Stock Out').show();
               $('#call_us').text('Call for supplies: 0548795583 / 0555700931');
               $('#total_stock').text('');
               $('#quantity_stock').text('0');
            }

            $('select[name="size"]').empty();
            if (data.product_attribute && data.product_attribute.length > 0) {
               $('select[name="size"]').append('<option selected="" disabled=""> -- Select size -- </option>');
               $.each(data.product_attribute, function(key, value) {
                  $('select[name="size"]').append('<option value="' + $.trim(value.size) + '">' + $.trim(value.size) + '</option>');
               });
               $('#sizeArea').show();
               $('select[name="size"]').show();
            } else {
               $('#sizeArea').hide();
            }

            $('select[name="color"]').empty();
            var validColors = [];
            if (data.color && Array.isArray(data.color)) {
               validColors = data.color.filter(function(c) {
                  if (!c) return false;
                  var str = c.trim().toLowerCase();
                  return str !== '' && str !== 'none' && str !== 'color or type';
               });
            }
            if (validColors.length === 0) {
               $('#colorArea').hide();
            } else {
               $('select[name="color"]').append('<option selected="" disabled=""> -- Select variant -- </option>');
               $('#colorArea').show();
               $.each(validColors, function(key, value) {
                  $('select[name="color"]').append('<option value="' + value.trim() + '">' + value.trim() + '</option>');
               });
            }

            var hasSizes = !!(data.product_attribute && data.product_attribute.length > 0);
            var hasColors = validColors.length > 0;
            $('.sg-qv-selectors').toggle(hasSizes || hasColors);

            if (validColors.length === 1) {
               $('select[name="color"]').prop('selectedIndex', 1);
            }
            if (data.product_attribute && data.product_attribute.length === 1) {
               $('select[name="size"]').prop('selectedIndex', 1).trigger('change');
            }

            if (typeof window.refreshQuickViewDropdowns === 'function') {
               window.refreshQuickViewDropdowns();
            }

            if (typeof window.updateQuantityState === 'function') {
               window.updateQuantityState($('#quickViewModal'));
            }
         }

         function productView(id) {
            var cacheKey = String(id);
            window.__sgQuickViewActiveId = cacheKey;

            if (window.__sgQuickViewCache.has(cacheKey)) {
               renderQuickViewData(id, window.__sgQuickViewCache.get(cacheKey));
               return;
            }

            // Instantly reuse the already-loaded card image, title, price, category & link from the DOM
            var previewImgSrc = '';
            var previewTitle = 'Loading...';
            var previewPrice = '';
            var previewOldPrice = '';
            var previewCategory = '';
            var previewHref = '';
            try {
               var triggerEl = (window.event && window.event.target) ? window.event.target : null;
               var $card = triggerEl ? $(triggerEl).closest('.sg-home-card, .sg-product-card, .sg-rel-card, .sg-mf-card, .product-cart-wrap') : $();
               if ($card.length) {
                  previewImgSrc = $card.find('img').first().attr('src') || '';
                  var $titleLink = $card.find('h2 a, h3 a, h4 a').first();
                  var t = ($titleLink.length ? $titleLink.text() : $card.find('h2, h3, h4').first().text()).trim();
                  if (t) previewTitle = t;
                  previewHref = $titleLink.attr('href') || $card.find('a[href*="/product/details/"]').first().attr('href') || '';
                  previewPrice = $card.find('.sg-hc-price, .sg-card-price, .sg-rel-price, .sg-mf-price, .product-price span:not(.old-price)').first().text().replace(/^Gh\s*/i, '').trim();
                  previewOldPrice = $card.find('.sg-hc-old-price, .sg-card-old-price, .sg-rel-old, .sg-mf-old-price, .old-price').first().text().replace(/^Gh\s*/i, '').trim();
                  previewCategory = $card.find('.sg-hc-cat, .sg-card-cat, .sg-rel-cat, .sg-mf-cat').first().text().trim();
               }
            } catch (e) {}

            $('#pname').text(previewTitle);
            $('#pprice').text(previewPrice || '0.00');
            if (previewOldPrice) {
               $('#oldprice').text(previewOldPrice);
               $('#hide_curreny').text('Gh');
               $('#qvOldPriceWrap').show();
            } else {
               $('#oldprice').text('');
               $('#hide_curreny').text('');
               $('#qvOldPriceWrap').hide();
            }
            if (previewHref) {
               $('#qvFullDetailsLink').attr('href', previewHref);
            }
            $('#pbrand').text('—');
            $('#pcategory').text(previewCategory || '—');
            $('#pcode').text('—');
            $('#available').text('').hide();
            $('#stockout').text('').hide();
            $('#call_us').text('');
            $('#quantity_stock').text('');
            $('#total_stock').text('');
            $('#modal-qty-stock').html('');
            $('select[name="size"]').empty();
            $('#sizeArea').hide();
            $('select[name="color"]').empty();
            $('#colorArea').hide();
            $('.sg-qv-selectors').hide();

            if (previewImgSrc) {
               $('#pimage').attr('src', previewImgSrc);
               $('#sgQvStage').removeClass('is-loading');
            } else {
               $('#pimage').attr('src', '');
               $('#sgQvStage').addClass('is-loading');
            }

            fetchQuickViewData(id).done(function(data) {
               if (window.__sgQuickViewActiveId === cacheKey) {
                  renderQuickViewData(id, data);
               }
            }).fail(function() {
               if (window.__sgQuickViewActiveId === cacheKey) {
                  $('#sgQvStage').removeClass('is-loading');
               }
            });
         }

          /// Start Add To Cart Product
          function addToCart(){
             // Validate size selection if sizeArea is visible
             if ($('#sizeArea').is(':visible')) {
                var sizeVal = $('select[name="size"]').val();
                if (!sizeVal || sizeVal === '' || sizeVal.indexOf('--select') !== -1 || sizeVal.indexOf('--Choose') !== -1) {
                   toastr.error('Please select a size first');
                   return;
                }
             }
             // Validate color/variant selection if colorArea is visible
             if ($('#colorArea').is(':visible')) {
                var colorVal = $('select[name="color"]').val();
                if (!colorVal || colorVal === '' || colorVal.indexOf('--select') !== -1) {
                   toastr.error('Please select a variant first');
                   return;
                }
             }

             var product_name = $('#pname').text();
             var id = $('#product_id').val();
             var vendor = $('#pvendor_id').text();
             var color = $('#color option:selected').text();
             var size = $('.size option:selected').text();
             var quantity = $('#qty').val();

            // $('#getPrice_modal').val('');
            // $('#color').val('');
            // $('#qty').val(1);

               $.ajax({
                  type: "POST",
                  dataType : 'json',
                  data:{
                        color:color,
                        size:size,
                        quantity:quantity,
                        product_name:product_name,
                        vendor:vendor
                  },
                     url: "/cart/data/store/"+id,
                     success:function(data){
                        miniCart(data);
                        $('#closeModal').click();

                        // Start Message
                        const Toast = Swal.mixin({
                              toast: true,
                              position: 'top-end',
                              icon: 'success',
                              showConfirmButton: false,
                              timer: 3000
                        })
                        if ($.isEmptyObject(data.error)){
                           // Live-refresh the Cart page table & summary if user added an item while on /mycart
                           if ($('#cartPage').length) {
                              if (typeof cart === 'function') { cart(true); }
                              if (typeof renderCouponSummaryHtml === 'function') { renderCouponSummaryHtml(data); }
                              if (typeof window.syncQuickAddShelf === 'function') { window.syncQuickAddShelf(data.carts); }
                           } else if (window.location.pathname === '/mycart') {
                              window.location.reload();
                           }
                           Toast.fire({
                           type: 'success',
                           icon: 'success',
                           title: data.success,
                           })
                        }else{

                           Toast.fire({
                                 type: 'error',
                                 icon: 'error',
                                 title: data.error,
                           })
                        }
                     }
               })
         }
      </script>

      <script type="text/javascript">
         function renderMiniCart(response){
            $('span[id="cartSubTotal"]').text(response.cartTotal);
            $('#cartQty').text(response.cartQty);
            $('#cartQty-mobile, #cartQty-desk-float').text(response.cartQty).toggleClass('is-empty', (parseInt(response.cartQty, 10) || 0) <= 0);
            $('#cartItems').text(response.cartItems);
            $('#miniCartHeaderQty').text(response.cartQty);
            if ($('#cartCountHeader').length && response.cartItems !== undefined) {
               $('#cartCountHeader').text(response.cartItems);
            }

            var hasItems = response.carts && Object.keys(response.carts).length > 0;
            if (!hasItems) {
                var emptyHtml = `
                    <div class="sg-mc-empty">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                        <p>Your cart is empty</p>
                    </div>`;
                $('#miniCart').html(emptyHtml);
                $('#miniCart-mobile').html(emptyHtml);
                return;
            }

            var miniCart = '<ul class="sg-mc-list">';
            $.each(response.carts, function(key,value){
                var parts = [];
                if (value.options && value.options.size) parts.push(value.options.size);
                if (value.options && value.options.color) parts.push(value.options.color);
                var detailText = parts.join(' • ');
                var unitPrice = parseFloat(value.price || 0).toFixed(2);
                var lineSub = (parseFloat(value.qty || 1) * parseFloat(value.price || 0)).toFixed(2);

                miniCart += `
                  <li class="sg-mc-item">
                     <a href="/product/details/${value.id}/product" class="sg-mc-thumb">
                        <img alt="${value.name}" src="/${value.options.image}" />
                     </a>
                     <div class="sg-mc-info">
                        <a href="/product/details/${value.id}/product" class="sg-mc-name">${value.name}</a>
                        ${detailText ? `<span class="sg-mc-meta">${detailText}</span>` : ''}
                        <div class="sg-mc-price-row">
                           <span class="sg-mc-unit">${value.qty} &times; Gh ${unitPrice}</span>
                           <span class="sg-mc-sub">Gh ${lineSub}</span>
                        </div>
                     </div>
                     <a href="javascript:void(0)" class="sg-mc-del" id="${value.rowId}" onclick="miniCartRemove(this.id)" aria-label="Remove item">
                        <i class="fi-rs-cross-small"></i>
                     </a>
                  </li>
                `;
            });
            miniCart += '</ul>';
            $('#miniCart').html(miniCart);
            $('#miniCart-mobile').html(miniCart);
         }

         function miniCart(data = null){
            if (data && data.carts !== undefined) {
               renderMiniCart(data);
            } else {
               $.ajax({
                  type: 'GET',
                  url: '/product/mini/cart',
                  dataType: 'json',
                  cache: false,
                  success:function(response){
                     renderMiniCart(response);
                  }
               });
            }
         }
         // Sync checkout page on focus if cart updated in another tab/window
         $(window).on('focus', function() {
            if (window.location.pathname === '/checkout') {
               $.ajax({
                  type: 'GET',
                  url: '/product/mini/cart',
                  dataType: 'json',
                  success: function(response) {
                     if (response && response.cartQty !== undefined) {
                        const currentQty = parseInt(response.cartQty);
                        const currentTotal = parseFloat(response.cartTotal.replace(/,/g, ''));
                        if (window.checkoutCartQty !== undefined && (window.checkoutCartQty !== currentQty || window.checkoutCartTotal !== currentTotal)) {
                           window.location.reload();
                        }
                     }
                  }
               });
            }
         });

         // Delay miniCart load until after page renders
         setTimeout(function(){ miniCart(); }, 800);

         /// Mini Cart Remove Start
         function miniCartRemove(rowId){
            $.ajax({
               type: 'GET',
               url: '/minicart/product/remove/'+rowId,
               dataType:'json',
               success:function(data){
                  miniCart(data);
                  if (window.location.pathname === '/checkout') {
                      window.location.reload();
                      return;
                  }
                  // Start Message
                  const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 3000
                  })
                  if ($.isEmptyObject(data.error)) {

                        Toast.fire({
                        type: 'success',
                        title: data.success,
                        })
                  }else{

               Toast.fire({
                        type: 'error',
                        title: data.error,
                        })
                     }
                  // End Message
               }
            })
         }
         /// Mini Cart Remove End

          /// Start Details Page Add To Cart Product
          function addToCartDetails(){
             // Validate size selection if sizeArea is visible
             var $dsizeSelect = $('.dsize');
             if ($dsizeSelect.length) {
                var $dsizeWrapper = $dsizeSelect.closest('#sizeArea, .attr-size');
                if ($dsizeWrapper.length && $dsizeWrapper.is(':visible')) {
                   var dsizeVal = $dsizeSelect.val();
                   if (!dsizeVal || dsizeVal === '' || dsizeVal.indexOf('--select') !== -1 || dsizeVal.indexOf('--Choose') !== -1) {
                      toastr.error('Please select a size first');
                      return;
                   }
                }
             }
             
             // Validate color/variant selection if colorArea is visible
             var $dcolorSelect = $('#dcolor');
             if ($dcolorSelect.length) {
                var $dcolorWrapper = $dcolorSelect.closest('#colorArea, .attr-size');
                if ($dcolorWrapper.length && $dcolorWrapper.is(':visible')) {
                   var dcolorVal = $dcolorSelect.val();
                   if (!dcolorVal || dcolorVal === '' || dcolorVal.indexOf('--select') !== -1) {
                      toastr.error('Please select a variant first');
                      return;
                   }
                }
             }

             var product_name = $('#dpname').text();
             var id = $('#dproduct_id').val();
             var vendor = $('#vproduct_id').val();
             var color = $('#dcolor option:selected').text();
             var size = $('.dsize option:selected').text();
             var quantity = parseInt($('#dqty').val(), 10);
             var maxStock = parseInt($('#dqty').attr('max'), 10);

         // Client-side stock validation
         if (maxStock && quantity > maxStock) {
            toastr.error('Requested quantity (' + quantity + ') exceeds available stock (' + maxStock + '). Please reduce your quantity.');
            $('#dqty').val(maxStock);
            return;
         }

         // $('#getPrice').val('');
         // $('#dcolor').val('');
         // $('#dqty').val(1);

         $.ajax({
         type: "POST",
         dataType : 'json',
         data:{
            color:color,
            size:size,
            quantity:quantity,
            product_name:product_name,
            vendor:vendor
         },
         url: "/details-cart/data/store/"+id,
         success:function(data){
            miniCart(data);
            if (window.location.pathname === '/checkout') {
                window.location.reload();
                return;
            }
            $('.qty-stock').html(" ");

            // console.log(data)
            // Start Message
            const Toast = Swal.mixin({
                  toast: true,
                  position: 'top-end',
                  showConfirmButton: false,
                  timer: 3000
            })
            if ($.isEmptyObject(data.error)) {

                  Toast.fire({
                  type: 'success',
                  icon: 'success',
                  title: data.success,
                  })
            }else{

         Toast.fire({
                  type: 'error',
                  icon: 'error',
                  title: data.error,
                  })
               }
            // End Message
         }
         })
         }
      </script>

      <script type="text/javascript">
         function addToWishList(product_id){
            $.ajax({
               type: "POST",
               dataType: 'json',
               url: "/add-to-wishlist/"+product_id,
               success:function(data){
                  wishlist(data);
                     // Start Message
            const Toast = Swal.mixin({
                  toast: true,
                  position: 'top-end',
                  showConfirmButton: false,
                  timer: 3000
            })
            if ($.isEmptyObject(data.error)) {

                     Toast.fire({
                     type: 'success',
                     icon: 'success',
                     title: data.success,
                     })
            }else{

            Toast.fire({
                     type: 'error',
                     icon: 'error',
                     title: data.error,
                     })
               }
               // End Message
               }
            })
         }
      </script>

      <script type="text/javascript">          
          function renderWishlist(response){
             $('#wishQty').text(response.wishQty);
             $('#wishQty-mobile, #wishQty-desk-float').text(response.wishQty).toggleClass('is-empty', (parseInt(response.wishQty, 10) || 0) <= 0);
             $('#wishCountHeader').text(response.wishQty);

             // Reset Select All checkbox and hide Bulk Delete button
             $('#selectAllWishlist').prop('checked', false);
             $('#bulkDeleteWishlistBtn').addClass('d-none');

             if (!response.wishlist || response.wishlist.length === 0) {
                $('#wishlist-table-container').addClass('d-none');
                $('#wishlist-mobile-container').addClass('d-none');
                $('#selectAllWishlist').addClass('d-none');
                $('#moveAllToCartBtn').addClass('d-none');
                $('#wishlist-empty-state').removeClass('d-none');
                $('#wishlist').html('');
                $('#wishlist-mobile-container').html('');
                return;
             } else {
                $('#wishlist-table-container').removeClass('d-none');
                $('#wishlist-mobile-container').removeClass('d-none');
                $('#selectAllWishlist').removeClass('d-none');
                $('#moveAllToCartBtn').removeClass('d-none');
                $('#wishlist-empty-state').addClass('d-none');
             }

             var rows = "";
             var mobileCards = "";
             $.each(response.wishlist, function(key,value){
                if (!value.product) return;
                var hasDiscount = value.product.discount_price != null && parseFloat(value.product.discount_price) > 0;
                var finalPrice = hasDiscount
                   ? (((100 - parseFloat(value.product.discount_price))/100) * parseFloat(value.product.selling_price)).toFixed(2)
                   : parseFloat(value.product.selling_price).toFixed(2);
                var priceHtml = hasDiscount
                   ? `<span class="sg-wish-price">Gh ${finalPrice}</span><span class="sg-wish-old-price">Gh ${parseFloat(value.product.selling_price).toFixed(2)}</span>`
                   : `<span class="sg-wish-price">Gh ${finalPrice}</span>`;

                rows += `<tr>
                             <td style="width: 52px; text-align: center;">
                                <input class="form-check-input sg-wish-check wishlist-checkbox" type="checkbox" value="${value.id}" onchange="checkWishlistSelection()">
                             </td>
                             <td>
                               <a class="sg-wish-prod-link" href="/product/details/${value.product.id}/${value.product.product_slug}">
                                <img class="sg-wish-thumb" src="/${value.product.product_thumbnail}" alt="${value.product.product_name}" />
                                <h6 class="sg-wish-prod-name">${value.product.product_name}</h6>
                               </a>
                             </td>
                             <td>${priceHtml}</td>
                             <td class="text-center">
                                <button type="button" class="sg-wish-add-one" id="${value.product.id}" data-bs-toggle="modal" data-bs-target="#quickViewModal" onclick="productView(this.id)">
                                   <i class="fi-rs-shopping-cart"></i> Add to Cart
                                </button>
                             </td>
                             <td class="text-center">
                                 <a href="javascript:void(0)" class="sg-wish-remove-btn" id="${value.id}" onclick="wishlistRemove(this.id)" aria-label="Remove"><i class="fi-rs-trash"></i></a>
                             </td>
                         </tr>`;

                mobileCards += `
                <div class="sg-wish-mobile-card">
                    <div style="flex-shrink: 0;">
                        <input class="form-check-input sg-wish-check wishlist-checkbox" type="checkbox" value="${value.id}" onchange="checkWishlistSelection()">
                    </div>
                    <a class="sg-wish-mobile-thumb" href="/product/details/${value.product.id}/${value.product.product_slug}">
                        <img src="/${value.product.product_thumbnail}" alt="${value.product.product_name}">
                    </a>
                    <div class="sg-wish-mobile-info">
                        <a href="/product/details/${value.product.id}/${value.product.product_slug}" class="sg-wish-prod-name" style="font-size: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            ${value.product.product_name}
                        </a>
                        <div class="mt-1">${priceHtml}</div>
                    </div>
                    <div class="sg-wish-mobile-actions">
                        <button type="button" class="sg-wish-add-one" style="padding: 6px 10px; font-size: 12px;" id="${value.product.id}" data-bs-toggle="modal" data-bs-target="#quickViewModal" onclick="productView(this.id)">
                            + Add
                        </button>
                        <a href="javascript:void(0)" class="sg-wish-remove-btn" id="${value.id}" onclick="wishlistRemove(this.id)" aria-label="Remove">
                            <i class="fi-rs-trash"></i>
                        </a>
                    </div>
                </div>`;
             });
             $('#wishlist').html(rows);
             $('#wishlist-mobile-container').html(mobileCards);
          }

          function moveAllWishlistToCart() {
             var $btn = $('#moveAllToCartBtn');
             var originalHtml = $btn.html();
             $btn.prop('disabled', true).html('<span>Moving to Cart...</span>');

             $.ajax({
                type: "POST",
                dataType: 'json',
                url: "/wishlist-move-all-to-cart",
                success: function(data) {
                   if ($.isEmptyObject(data.error)) {
                      if (data.carts !== undefined) { miniCart(data); }
                      if (data.wishlist !== undefined) { wishlist(data); }
                      Swal.fire({
                         toast: true,
                         position: 'top-end',
                         icon: 'success',
                         title: data.success,
                         showConfirmButton: false,
                         timer: 1800
                      });
                      setTimeout(function() {
                         window.location.href = data.redirect || '/mycart';
                      }, 500);
                   } else {
                      $btn.prop('disabled', false).html(originalHtml);
                      Swal.fire({
                         toast: true,
                         position: 'top-end',
                         icon: 'error',
                         title: data.error,
                         showConfirmButton: false,
                         timer: 3000
                      });
                   }
                },
                error: function() {
                   $btn.prop('disabled', false).html(originalHtml);
                   Swal.fire({
                      toast: true,
                      position: 'top-end',
                      icon: 'error',
                      title: 'Could not move items to cart. Please try again.',
                      showConfirmButton: false,
                      timer: 3000
                   });
                }
             });
          }

         function wishlist(data = null){
            if (data && data.wishlist !== undefined) {
               renderWishlist(data);
            } else {
               $.ajax({
                  type: "GET",
                  dataType: 'json',
                  url: "/get-wishlist-product/",
                  cache: false,
                  success:function(response){
                     renderWishlist(response);
                  }
               })
            }
         }
         // Delay wishlist load until after page renders
         setTimeout(function(){ wishlist(); }, 100);

         // Wishlist Selection Helper Functions
         function toggleSelectAllWishlist(masterCheckbox) {
            $('.wishlist-checkbox').prop('checked', $(masterCheckbox).is(':checked'));
            checkWishlistSelection();
         }

         function checkWishlistSelection() {
            var totalCheckboxes = $('.wishlist-checkbox').length;
            var checkedCheckboxes = $('.wishlist-checkbox:checked').length;

            // Update Master Select All checkbox state
            if (totalCheckboxes > 0 && checkedCheckboxes === totalCheckboxes) {
               $('#selectAllWishlist').prop('checked', true);
            } else {
               $('#selectAllWishlist').prop('checked', false);
            }

            // Show or hide Bulk Delete button
            if (checkedCheckboxes > 0) {
               $('#bulkDeleteWishlistBtn').removeClass('d-none');
            } else {
               $('#bulkDeleteWishlistBtn').addClass('d-none');
            }
         }

         function bulkDeleteWishlist() {
            var selectedIds = [];
            $('.wishlist-checkbox:checked').each(function() {
               selectedIds.push($(this).val());
            });

            if (selectedIds.length === 0) return;

            Swal.fire({
               title: 'Are you sure?',
               text: "You won't be able to revert this!",
               icon: 'warning',
               showCancelButton: true,
               confirmButtonColor: '#3085d6',
               cancelButtonColor: '#d33',
               confirmButtonText: 'Yes, delete selected!'
            }).then((result) => {
               if (result.isConfirmed) {
                  $.ajax({
                     type: "POST",
                     dataType: 'json',
                     url: "/wishlist-bulk-delete",
                     data: { ids: selectedIds },
                     success: function(data) {
                        wishlist(data);
                        // Start Message
                        const Toast = Swal.mixin({
                              toast: true,
                              position: 'top-end',
                              showConfirmButton: false,
                              timer: 3000
                        })
                        if ($.isEmptyObject(data.error)) {
                              Toast.fire({
                                 type: 'success',
                                 icon: 'success',
                                 title: data.success,
                              })
                        } else {
                              Toast.fire({
                                 type: 'error',
                                 icon: 'error',
                                 title: data.error,
                              })
                        }
                        // End Message
                     }
                  });
               }
            })
         }

         // Wishlist Remove Start
         function wishlistRemove(id){
               $.ajax({
                  type: "GET",
                  dataType: 'json',
                  url: "/wishlist-remove/"+id,
                  cache: false,
                  success:function(data){
                     wishlist(data);
                     // Start Message
                     const Toast = Swal.mixin({
                           toast: true,
                           position: 'top-end',
                           showConfirmButton: false,
                           timer: 3000
                     })
                     if ($.isEmptyObject(data.error)) {

                           Toast.fire({
                           type: 'success',
                           icon: 'success',
                           title: data.success,
                           })
                     }else{

                  Toast.fire({
                           type: 'error',
                           icon: 'error',
                           title: data.error,
                           })
                        }
                     // End Message
                  }
               })
         }
         // Wishlist Remove End
      </script>

      <!--  /// Start Compare Add (DISABLED)
      <script type="text/javascript">
         function addToCompare(product_id){
             // Disabled
         }
      </script>
      -->

      <!--  // Start Load MY Cart // -->

      <script type="text/javascript">

         function cart(force){
          if (!$('#cartPage').length) return;
          if (!force && window.__sgCartLoaded) return;
          window.__sgCartLoaded = true;
          $.ajax({
             type: 'GET',
             url: '/get-cart-product/',
             dataType: 'json',
             cache: false,
             success:function(response){

             var rows = ""
             $.each(response.carts, function(key,value){
                var pData = response.productData ? response.productData[value.rowId] : null;
                var sizeSelect = '';
                var colorSelect = '';
               
                if (pData) {
                    // Build size select if attributes are available
                    if (pData.attributes && pData.attributes.length > 0) {
                        sizeSelect = `<div class="mb-2"><span class="cart-prop-label">Size</span>
                            <select class="cart-prop-select cart-size-select" data-rowid="${value.rowId}">`;
                        $.each(pData.attributes, function(k, attr){
                            var selected = (value.options.size && value.options.size.trim() === attr.size.trim()) ? 'selected' : '';
                            sizeSelect += `<option value="${attr.size}" data-price="${attr.price}" ${selected}>${attr.size}</option>`;
                        });
                        sizeSelect += `</select></div>`;
                    } else if (value.options.size) {
                        sizeSelect = `<div class="mb-2"><span class="cart-prop-label">Size</span><span class="cart-prop-value">${value.options.size}</span></div>`;
                    }
                   
                    // Build variant/color select if colors are available
                    if (pData.colors && pData.colors.length > 0) {
                        colorSelect = `<div><span class="cart-prop-label">Variant</span>
                            <select class="cart-prop-select cart-color-select" data-rowid="${value.rowId}">`;
                        if (!value.options.color) {
                            colorSelect += `<option value="" selected disabled>--select variant--</option>`;
                        }
                        $.each(pData.colors, function(k, col){
                            var selected = (value.options.color && value.options.color.trim() === col.trim()) ? 'selected' : '';
                            colorSelect += `<option value="${col}" ${selected}>${col}</option>`;
                        });
                        colorSelect += `</select></div>`;
                    } else if (value.options.color) {
                        colorSelect = `<div><span class="cart-prop-label">Variant</span><span class="cart-prop-value">${value.options.color}</span></div>`;
                    }
                } else {
                    if (value.options.size) {
                        sizeSelect = `<div class="mb-2"><span class="cart-prop-label">Size</span><span class="cart-prop-value">${value.options.size}</span></div>`;
                    }
                    if (value.options.color) {
                        colorSelect = `<div><span class="cart-prop-label">Variant</span><span class="cart-prop-value">${value.options.color}</span></div>`;
                    }
                }

                rows += `<tr class="cart-item-row" data-rowid="${value.rowId}" data-price="${value.price}">
                 <td class="custome-checkbox start"></td>
                 <td class="image product-thumbnail pt-40" style="padding-top:15px !important; padding-bottom:15px !important;"><img src="/${value.options.image} " alt="#">
                 <h6><a class="product-name text-heading" href="">${value.name} </a></h6>
                 </td>

                 <td class="price" data-title="Price">
                     <h6 class="cart-unit-price" style="font-weight: 700; transition: all 0.3s ease;">Gh ${value.price} </h6>
                 </td>
                 <td class="price cart-properties-cell" data-title="Properties">
                     ${sizeSelect}
                     ${colorSelect}
                 </td>

                 <td class="price" data-title="Quantity">
                     <div class="detail-extralink">
                          <div class="detail-qty border radius">
                           <a href="javascript:void(0)" class="qty-up" id="${value.rowId}" onclick="cartIncrement(this.id)" aria-label="Increase quantity">+</a>
                           <input type="text" name="quantity" class="qty-val" value="${value.qty}" min="1" readonly>
                           <a href="javascript:void(0)" class="qty-down ${parseInt(value.qty, 10) <= 1 ? 'is-disabled' : ''}" id="${value.rowId}" onclick="cartDecrement(this.id)" aria-label="Decrease quantity" aria-disabled="${parseInt(value.qty, 10) <= 1 ? 'true' : 'false'}">-</a>
                          </div>
                     </div>
                 </td>

                 <td class="price" data-title="Sub total">
                     <h5 class="text-brand cart-subtotal" style="font-weight: 800; transition: all 0.3s ease;">Gh ${value.subtotal} </h5>
                 </td>

                 <td class="action text-center" data-title="Remove">
                  <a href="javascript:void(0)" class="text-body" style="cursor:pointer;" id="${value.rowId}" onclick="cartRemove(this.id)"><i class="fi-rs-trash"></i></a></td>       </tr>`
               });
                 $('#cartPage').html(rows);
             }
          })
          }
          // Fallback cart load only if cart page didn't already trigger it
          setTimeout(function(){ if ($('#cartPage').length && !window.__sgCartLoaded) { cart(); } }, 1000);

         // Handle properties changes — instant update without full re-render
         $(document).on('change', '.cart-size-select, .cart-color-select', function(){
             var $changedSelect = $(this);
             var rowId = $changedSelect.data('rowid');
             var $row = $changedSelect.closest('tr.cart-item-row');
             var size = $row.find('.cart-size-select').val() || '';
             var color = $row.find('.cart-color-select').val() || '';
             
             // Show loading state on price cells
             var $priceCell = $row.find('.cart-unit-price');
             var $subtotalCell = $row.find('.cart-subtotal');
             $priceCell.css({'opacity': '0.4'});
             $subtotalCell.css({'opacity': '0.4'});
             
             // Disable selects during update
             $row.find('.cart-prop-select').prop('disabled', true).css('opacity', '0.6');
             
             $.ajax({
                 type: 'POST',
                 url: '/cart-update-properties',
                 headers: {
                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                 },
                 data: {
                     rowId: rowId,
                     size: size,
                     color: color
                 },
                 dataType: 'json',
                 success: function(data) {
                     if (data.success) {
                         // Instant client-side update of price and subtotal
                         $priceCell.text('Gh ' + data.price);
                         $subtotalCell.text('Gh ' + data.subtotal);
                         
                         // Animate the price flash
                         $priceCell.css({'opacity': '1', 'color': '#3bb77e'});
                         $subtotalCell.css({'opacity': '1', 'color': '#3bb77e'});
                         setTimeout(function(){
                             $priceCell.css({'color': ''});
                             $subtotalCell.css({'color': ''});
                         }, 800);
                         
                         // Update data-rowid & data-price on ALL elements in this row
                         var newRowId = data.newRowId;
                         $row.attr('data-rowid', newRowId);
                         $row.attr('data-price', String(data.price).replace(/,/g, ''));
                         $row.find('.cart-size-select').attr('data-rowid', newRowId).data('rowid', newRowId);
                         $row.find('.cart-color-select').attr('data-rowid', newRowId).data('rowid', newRowId);
                         $row.find('.qty-down').attr('id', newRowId);
                         $row.find('.qty-up').attr('id', newRowId);
                         $row.find('.action a').attr('id', newRowId);
                         
                         // Re-enable selects
                         $row.find('.cart-prop-select').prop('disabled', false).css('opacity', '1');
                         
                         // Update coupon and minicart silently
                         if (typeof couponCalculation === 'function') {
                             if ($('#couponCalField').length) {
            couponCalculation();
         }
                         }
                         if (typeof miniCart === 'function') {
                             miniCart();
                         }
                         
                         toastr.success(data.success);
                     } else {
                         // Re-enable selects on error
                         $row.find('.cart-prop-select').prop('disabled', false).css('opacity', '1');
                         $priceCell.css({'opacity': '1'});
                         $subtotalCell.css({'opacity': '1'});
                         toastr.error(data.error);
                     }
                 },
                 error: function() {
                     // Re-enable selects on AJAX error
                     $row.find('.cart-prop-select').prop('disabled', false).css('opacity', '1');
                     $priceCell.css({'opacity': '1'});
                     $subtotalCell.css({'opacity': '1'});
                     toastr.error('Failed to update properties. Please try again.');
                 }
             });
         });

         function renderCouponSummaryHtml(data) {
             if (!$('#couponCalField').length) return;
             if (data.coupon) {
                 var c = data.coupon;
                 $('#couponCalField').html(
                     `<tr>
                        <td class="cart_total_label"><h6 class="text-muted">Subtotal</h6></td>
                        <td class="cart_total_amount"><h4 class="text-brand text-end">Gh ${c.subtotal}</h4></td>
                     </tr>
                     <tr>
                        <td class="cart_total_label"><h6 class="text-muted">Coupon</h6></td>
                        <td class="cart_total_amount"><h6 class="text-brand text-end">${c.coupon_name} <a href="javascript:void(0)" onclick="couponRemove()"><i class="fi-rs-trash"></i></a></h6></td>
                     </tr>
                     <tr>
                        <td class="cart_total_label"><h6 class="text-muted">Discount Amount</h6></td>
                        <td class="cart_total_amount"><h4 class="text-brand text-end">Gh ${c.discount_amount}</h4></td>
                     </tr>
                     <tr>
                        <td class="cart_total_label"><h6 class="text-muted">Grand Total</h6></td>
                        <td class="cart_total_amount"><h4 class="text-brand text-end">Gh ${c.total_amount}</h4></td>
                     </tr>`
                 );
             } else if (data.cartTotal !== undefined) {
                 $('#couponCalField').html(
                     `<tr>
                        <td class="cart_total_label"><h6 class="text-muted">Subtotal</h6></td>
                        <td class="cart_total_amount"><h4 class="text-brand text-center">Gh ${data.cartTotal}</h4></td>
                     </tr>
                     <tr>
                        <td class="cart_total_label"><h6 class="text-muted">Grand Total</h6></td>
                        <td class="cart_total_amount"><h4 class="text-brand text-center">Gh ${data.cartTotal}</h4></td>
                     </tr>`
                 );
             }
         }

         function recalculateCartSummaryOptimistically() {
             var total = 0;
             var totalQty = 0;
             $('#cartPage tr.cart-item-row').each(function(){
                 var $r = $(this);
                 var price = parseFloat($r.attr('data-price')) || parseFloat($r.find('.cart-unit-price').text().replace(/[^0-9.]/g, '')) || 0;
                 var qty = parseInt($r.find('.qty-val').val(), 10) || 0;
                 total += price * qty;
                 totalQty += qty;
             });
             var formattedTotal = total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
             $('#cartQty, #cartQty-mobile, #cartQty-desk-float').text(totalQty);
             $('#cartQty-mobile, #cartQty-desk-float').toggleClass('is-empty', totalQty <= 0);
             if ($('#couponCalField tr').length <= 2) {
                 renderCouponSummaryHtml({ cartTotal: formattedTotal });
             }
         }

         function findServerCartItem(carts, rowId) {
             if (!carts) return null;
             if (carts[rowId]) return carts[rowId];
             var found = null;
             $.each(carts, function(k, item) {
                 if (item && item.rowId === rowId) {
                     found = item;
                     return false;
                 }
             });
             return found;
         }

         function syncCartRowFromServer(rowId, data, reqSeq) {
             if (data.cartItems === 0) {
                 window.location.reload();
                 return;
             }
             var $row = $('#cartPage tr.cart-item-row[data-rowid="' + rowId + '"]');
             // Ignore stale out-of-order responses from earlier rapid clicks
             if (reqSeq !== undefined && $row.length && ($row.data('reqSeq') || 0) !== reqSeq) {
                 return;
             }
             var serverItem = findServerCartItem(data.carts, rowId);
             if (!serverItem) {
                 $row.fadeOut(180, function(){ $(this).remove(); });
             } else if ($row.length) {
                 $row.find('.qty-val').val(serverItem.qty);
                 var isMin = parseInt(serverItem.qty, 10) <= 1;
                 $row.find('.qty-down').toggleClass('is-disabled', isMin).attr('aria-disabled', isMin ? 'true' : 'false');
                 var $sub = $row.find('.cart-subtotal');
                 $sub.text('Gh ' + serverItem.subtotal);
                 $sub.css('color', '#3bb77e');
                 setTimeout(function(){ $sub.css('color', ''); }, 450);
             }
             renderCouponSummaryHtml(data);
             miniCart(data);
         }

         // Cart Remove Start
         function cartRemove(id){
                 var $row = $('#cartPage tr.cart-item-row[data-rowid="' + id + '"]');
                 $row.css('opacity', '0.5');
                 $.ajax({
                     type: "GET",
                     dataType: 'json',
                     cache: false,
                     url: "/cart-remove/"+id,
                     success:function(data){
                         if ($.isEmptyObject(data.error)) {
                             if (data.cartItems === 0) {
                                 window.location.reload();
                                 return;
                             }
                             $row.fadeOut(180, function(){ $(this).remove(); });
                             renderCouponSummaryHtml(data);
                             miniCart(data);
                         } else {
                             $row.css('opacity', '1');
                         }
                         const Toast = Swal.mixin({
                               toast: true,
                               position: 'top-end',
                               showConfirmButton: false,
                               timer: 2500
                         });
                         if ($.isEmptyObject(data.error)) {
                             Toast.fire({ type: 'success', icon: 'success', title: data.success });
                         } else {
                             Toast.fire({ type: 'error', icon: 'error', title: data.error });
                         }
                     },
                     error: function(){
                         $row.css('opacity', '1');
                     }
                 })
             }
         // Cart Remove End

         // Cart INCREMENT (Instant optimistic update + authoritative server sync)
         function cartIncrement(rowId){
            var $row = $('#cartPage tr.cart-item-row[data-rowid="' + rowId + '"]');
            var $qtyInput = $row.find('.qty-val');
            var $subCell = $row.find('.cart-subtotal');
            var prevQty = parseInt($qtyInput.val(), 10) || 1;
            var prevSubText = $subCell.text();
            var unitPrice = parseFloat($row.attr('data-price')) || parseFloat($row.find('.cart-unit-price').text().replace(/[^0-9.]/g, '')) || 0;
            var reqSeq = ($row.data('reqSeq') || 0) + 1;
            $row.data('reqSeq', reqSeq);

            if ($row.length) {
                var nextQty = prevQty + 1;
                $qtyInput.val(nextQty);
                $row.find('.qty-down').removeClass('is-disabled').attr('aria-disabled', 'false');
                $subCell.text('Gh ' + (unitPrice * nextQty));
                recalculateCartSummaryOptimistically();
            }

            $.ajax({
                type: 'GET',
                url: "/cart-increment/"+rowId,
                dataType: 'json',
                cache: false,
                success:function(data){
                    const Toast = Swal.mixin({
                              toast: true,
                              position: 'top-end',
                              icon: 'success',
                              showConfirmButton: false,
                              timer: 2500
                     });
                     if ($.isEmptyObject(data.error)){
                        syncCartRowFromServer(rowId, data, reqSeq);
                        Toast.fire({ type: 'success', icon: 'success', title: data.success });
                     } else {
                        if ($row.length && ($row.data('reqSeq') || 0) === reqSeq) {
                            $qtyInput.val(prevQty);
                            $subCell.text(prevSubText);
                            recalculateCartSummaryOptimistically();
                        }
                        Toast.fire({ type: 'error', icon: 'error', title: data.error });
                     }
                  },
                error: function(){
                    if ($row.length && ($row.data('reqSeq') || 0) === reqSeq) {
                        $qtyInput.val(prevQty);
                        $subCell.text(prevSubText);
                        recalculateCartSummaryOptimistically();
                    }
                }
            });
         }
         // Cart INCREMENT End

         // Cart Decrement Start (Instant optimistic update + authoritative server sync; minimum qty = 1)
         function cartDecrement(rowId){
            var $row = $('#cartPage tr.cart-item-row[data-rowid="' + rowId + '"]');
            var $qtyInput = $row.find('.qty-val');
            var $subCell = $row.find('.cart-subtotal');
            var prevQty = parseInt($qtyInput.val(), 10) || 1;

            // Never reduce below 1; keep "-" disabled at qty 1
            if (prevQty <= 1) {
                $row.find('.qty-down').addClass('is-disabled').attr('aria-disabled', 'true');
                return;
            }

            var prevSubText = $subCell.text();
            var unitPrice = parseFloat($row.attr('data-price')) || parseFloat($row.find('.cart-unit-price').text().replace(/[^0-9.]/g, '')) || 0;
            var reqSeq = ($row.data('reqSeq') || 0) + 1;
            $row.data('reqSeq', reqSeq);

            if ($row.length) {
                var nextQty = prevQty - 1;
                $qtyInput.val(nextQty);
                var isMin = nextQty <= 1;
                $row.find('.qty-down').toggleClass('is-disabled', isMin).attr('aria-disabled', isMin ? 'true' : 'false');
                $subCell.text('Gh ' + (unitPrice * nextQty));
                recalculateCartSummaryOptimistically();
            }

            $.ajax({
               type: 'GET',
               url: "/cart-decrement/"+rowId,
               dataType: 'json',
               cache: false,
               success:function(data){
                  const Toast = Swal.mixin({
                              toast: true,
                              position: 'top-end',
                              icon: 'success',
                              showConfirmButton: false,
                              timer: 2500
                  });
                  if ($.isEmptyObject(data.error)){
                     syncCartRowFromServer(rowId, data, reqSeq);
                     Toast.fire({ type: 'success', icon: 'success', title: data.success });
                  } else {
                     if ($row.length && ($row.data('reqSeq') || 0) === reqSeq) {
                        $qtyInput.val(prevQty);
                        $subCell.text(prevSubText);
                        recalculateCartSummaryOptimistically();
                     }
                     Toast.fire({ type: 'error', icon: 'error', title: data.error });
                  }
               },
               error: function(){
                  if ($row.length && ($row.data('reqSeq') || 0) === reqSeq) {
                     $qtyInput.val(prevQty);
                     $subCell.text(prevSubText);
                     recalculateCartSummaryOptimistically();
                  }
               }
            });
         }
         // Cart Decrement End

      </script>

      <script type="text/javascript">
         function applyCoupon(){
         var coupon_name = $('#coupon_name').val();
                  $.ajax({
                     type: "POST",
                     dataType: 'json',
                     data: {coupon_name:coupon_name},
                     url: "/coupon-apply",
                     success:function(data){
                        if ($('#couponCalField').length) {
            couponCalculation();
         }
                        if (data.validity == true) {
                           $('#couponField').hide();
                        }

                           // Start Message
                  const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',

                        showConfirmButton: false,
                        timer: 3000
                  })
                  if ($.isEmptyObject(data.error)) {

                           Toast.fire({
                           type: 'success',
                           icon: 'success',
                           title: data.success,
                           })
                  }else{

                  Toast.fire({
                           type: 'error',
                           icon: 'error',
                           title: data.error,
                           })
                     }
                     // End Message
                     }
                  })
               }

               // Start CouponCalculation Method
         function couponCalculation(){
            $.ajax({
               type: 'GET',
               url: "/coupon-calculation",
               dataType: 'json',
               success:function(data){
                     if (data.total) {
                     $('#couponCalField').html(
                        ` <tr>
                        <td class="cart_total_label">
                           <h6 class="text-muted">Subtotal</h6>
                        </td>
                        <td class="cart_total_amount">
                           <h4 class="text-brand text-center">Gh ${data.total}</h4>
                        </td>
                     </tr>

                     <tr>
                        <td class="cart_total_label">
                           <h6 class="text-muted">Grand Total</h6>
                        </td>
                        <td class="cart_total_amount">
                           <h4 class="text-brand text-center">Gh ${data.total}</h4>
                        </td>
                     </tr>
                     ` )
               }else{
                     $('#couponCalField').html(
                        `<tr>
                        <td class="cart_total_label">
                           <h6 class="text-muted">Subtotal</h6>
                        </td>
                        <td class="cart_total_amount">
                           <h4 class="text-brand text-end">Gh ${data.subtotal}</h4>
                        </td>
                     </tr>

                     <tr>
                        <td class="cart_total_label">
                           <h6 class="text-muted">Coupon </h6>
                        </td>
                        <td class="cart_total_amount">
                           <h6 class="text-brand text-end">${data.coupon_name} <a type="submit" onclick="couponRemove()"><i class="fi-rs-trash"></i> </a> </h6>
                        </td>
                     </tr>
                     <tr>
                        <td class="cart_total_label">
                           <h6 class="text-muted">Discount Amount  </h6>
                        </td>
                        <td class="cart_total_amount">
         <h4 class="text-brand text-end">Gh ${data.discount_amount}</h4>
                        </td>
                     </tr>
                     <tr>
                        <td class="cart_total_label">
                           <h6 class="text-muted">Grand Total </h6>
                        </td>
                        <td class="cart_total_amount">
               <h4 class="text-brand text-end">Gh ${data.total_amount}</h4>
                        </td>
                     </tr> `
                        )
               }


               }
            })
         }
         if ($('#couponCalField').length) {
            couponCalculation();
         }

         // Start CouponCalculation Method
      </script>

      <script type="text/javascript">
         // Coupon Remove Start
         function couponRemove(){
               $.ajax({
                     type: "GET",
                     dataType: 'json',
                     url: "/coupon-remove",
                     success:function(data){
                        if ($('#couponCalField').length) {
            couponCalculation();
         }
                        $('#couponField').show();
                        // Start Message
               const Toast = Swal.mixin({
                     toast: true,
                     position: 'top-end',

                     showConfirmButton: false,
                     timer: 3000
               })
               if ($.isEmptyObject(data.error)) {

                        Toast.fire({
                        type: 'success',
                        icon: 'success',
                        title: data.success,
                        })
               }else{

               Toast.fire({
                        type: 'error',
                        icon: 'error',
                        title: data.error,
                        })
                     }
                  // End Message
                     }
               })
            }
         // Coupon Remove End
      </script>      @if(Auth::check() && Auth::user()->role === 'user')
         @php
            $user = Auth::user();
            $showVerificationModal = false;
            if ($user->status_identity === 'student') {
                if (empty($user->institution) || empty($user->hall) || empty($user->phone)) {
                    $showVerificationModal = true;
                }
            } elseif ($user->status_identity === 'partner') {
                if (empty($user->institution) || (empty($user->hall) && empty($user->location)) || empty($user->phone)) {
                    $showVerificationModal = true;
                }
            } elseif ($user->status_identity === 'non-student') {
                if (empty($user->institution) || (empty($user->location) && empty($user->hall)) || empty($user->phone)) {
                    $showVerificationModal = true;
                }
            } else {
                if (empty($user->phone)) {
                    $showVerificationModal = true;
                }
            }
         @endphp

         @if($showVerificationModal)
            @php
               $modalInstitutions = \App\Models\DeliveryDistrict::where('district_name', '!=', '.select institution')->orderBy('district_name', 'ASC')->get();
            @endphp
            <!-- Verification Modal -->
            <div class="modal fade" id="profileVerificationModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="profileVerificationModalLabel" aria-hidden="true">
               <div class="modal-dialog modal-dialog-centered sg-pv-dialog">
                  <div class="modal-content sg-pv-card">
                     <div class="sg-pv-accent" aria-hidden="true"></div>
                     <div class="sg-pv-header">
                        <div class="sg-pv-icon-tile" aria-hidden="true">
                           <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                              <polyline points="9 12 11 14 15 10"></polyline>
                           </svg>
                        </div>
                        <div class="sg-pv-header-text">
                           <span class="sg-pv-badge">One Quick Step</span>
                           <h5 class="sg-pv-title" id="profileVerificationModalLabel">Complete Your Profile Details</h5>
                           <p class="sg-pv-subtitle">Confirm your campus &amp; phone details so your orders reach you safely.</p>
                        </div>
                     </div>

                     <form method="POST" action="{{ route('user.profile.update') }}">
                        @csrf
                        <input type="hidden" name="is_modal" value="1">
                        <!-- Retain current fields so they don't get cleared -->
                        <input type="hidden" name="username" value="{{ $user->username }}">
                        <input type="hidden" name="name" value="{{ $user->name }}">
                        <input type="hidden" name="email" value="{{ $user->email }}">
                        <input type="hidden" name="address" value="{{ $user->address ?? 'N/A' }}">

                        <div class="modal-body sg-pv-body">
                           @if($user->status_identity === 'student' || $user->status_identity === 'partner' || $user->status_identity === 'non-student')
                               <div class="sg-pv-field">
                                  <label class="sg-pv-label" for="modal_institution">Institution <span class="sg-pv-req">*</span></label>
                                  <select name="institution" id="modal_institution" class="form-control sg-pv-control" required>
                                     <option value="" disabled {{ empty($user->institution) ? 'selected' : '' }}>-- Select Institution --</option>
                                     @foreach($modalInstitutions as $inst)
                                        <option value="{{ $inst->district_name }}" data-id="{{ $inst->id }}" {{ $user->institution == $inst->district_name ? 'selected' : '' }}>{{ $inst->district_name }}</option>
                                     @endforeach
                                  </select>
                               </div>

                               @if($user->status_identity === 'non-student' || ($user->status_identity === 'partner' && $user->resident_type === 'location'))
                                  <div class="sg-pv-field" id="modal-location-select-wrapper">
                                     <label class="sg-pv-label" for="modal_hall">Location (Non-Student) <span class="sg-pv-req">*</span></label>
                                     <select name="location" id="modal_hall" class="form-control sg-pv-control" required>
                                        <option value="" disabled selected>-- Select Location --</option>
                                     </select>
                                  </div>
                               @elseif($user->resident_type === 'non-resident')
                                  <div class="sg-pv-field" id="modal-residence-select-wrapper">
                                     <label class="sg-pv-label" for="modal_hall">Name of Residence <span class="sg-pv-req">*</span></label>
                                     <select name="hall" id="modal_hall" class="form-control sg-pv-control" required>
                                        <option value="" disabled selected>-- Select Residence --</option>
                                     </select>
                                  </div>
                               @else
                                  <div class="sg-pv-field" id="modal-hall-select-wrapper">
                                     <label class="sg-pv-label" for="modal_hall">Residence Hall <span class="sg-pv-req">*</span></label>
                                     <select name="hall" id="modal_hall" class="form-control sg-pv-control" required>
                                        <option value="" disabled selected>-- Select Hall --</option>
                                     </select>
                                  </div>
                               @endif
                            @endif

                            <div class="sg-pv-field mb-0">
                               <label class="sg-pv-label" for="modal_phone">Phone Number <span class="sg-pv-req">*</span></label>
                               <div class="sg-pv-input-wrap">
                                  <span class="sg-pv-input-icon" aria-hidden="true">
                                     <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                  </span>
                                  <input type="text" name="phone" id="modal_phone" value="{{ $user->phone }}" class="form-control sg-pv-control sg-pv-phone-input" placeholder="e.g. 0243036092" required pattern="[0-9]{10}" maxlength="10" minlength="10" inputmode="numeric" title="Phone number must be exactly 10 digits (e.g. 0243036092)">
                               </div>
                               <span class="sg-pv-hint">10-digit Ghana mobile number for delivery updates</span>
                               <div id="modal_phone_feedback" class="sg-pv-feedback" style="display: none;">
                                  This phone number is already registered by another user.
                               </div>
                            </div>
                         </div>

                         <div class="modal-footer sg-pv-footer">
                            <button type="submit" class="sg-pv-submit">
                               <span>Save &amp; Continue</span>
                               <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </button>
                         </div>
                      </form>
                  </div>
               </div>
            </div>

            <style>
               .sg-pv-dialog {
                  max-width: 460px !important;
                  margin: 16px auto !important;
                  padding: 0 12px;
               }
               .sg-pv-card {
                  border-radius: 22px !important;
                  border: 1px solid rgba(15, 23, 42, 0.08) !important;
                  overflow: visible !important;
                  background: #ffffff !important;
                  box-shadow: 0 28px 65px -16px rgba(15, 23, 42, 0.34) !important;
                  font-family: 'Inter', sans-serif;
               }
               .sg-pv-accent {
                  height: 4px;
                  width: 100%;
                  border-radius: 22px 22px 0 0;
                  background: linear-gradient(90deg, #3bb77e 0%, #f59e0b 50%, #3bb77e 100%);
               }
               .sg-pv-header {
                  background: linear-gradient(145deg, #270d0d 0%, #3d1515 100%);
                  padding: 22px 24px;
                  display: flex;
                  align-items: flex-start;
                  gap: 14px;
               }
               .sg-pv-icon-tile {
                  width: 46px;
                  height: 46px;
                  border-radius: 14px;
                  background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
                  display: inline-flex;
                  align-items: center;
                  justify-content: center;
                  flex-shrink: 0;
                  box-shadow: 0 8px 20px rgba(59, 183, 126, 0.35);
                  margin-top: 2px;
               }
               .sg-pv-header-text {
                  flex: 1;
                  min-width: 0;
               }
               .sg-pv-badge {
                  display: inline-block;
                  font-size: 10.5px;
                  font-weight: 700;
                  text-transform: uppercase;
                  letter-spacing: 0.05em;
                  color: #86efac;
                  background: rgba(74, 222, 128, 0.14);
                  border: 1px solid rgba(74, 222, 128, 0.28);
                  padding: 2px 9px;
                  border-radius: 999px;
                  margin-bottom: 6px;
               }
               .sg-pv-title {
                  font-family: 'Outfit', sans-serif !important;
                  font-size: 20px !important;
                  font-weight: 800 !important;
                  color: #ffffff !important;
                  margin: 0 0 4px !important;
                  line-height: 1.25;
               }
               .sg-pv-subtitle {
                  font-size: 12.5px;
                  color: rgba(255, 255, 255, 0.72);
                  margin: 0;
                  line-height: 1.45;
               }
               .sg-pv-body {
                  padding: 22px 24px 18px !important;
               }
               .sg-pv-field {
                  margin-bottom: 16px;
               }
               .sg-pv-label {
                  display: block;
                  font-size: 12px;
                  font-weight: 700;
                  color: #334155;
                  margin-bottom: 6px;
               }
               .sg-pv-req {
                  color: #ef4444;
               }
               .sg-pv-control.form-control {
                  height: 46px !important;
                  border-radius: 12px !important;
                  border: 1.5px solid #e2e8f0 !important;
                  background: #f8fafc !important;
                  color: #1e293b !important;
                  font-size: 14px !important;
                  font-weight: 600 !important;
                  padding: 0 14px !important;
                  box-shadow: none !important;
                  transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease !important;
               }
               .sg-pv-control.form-control:focus {
                  background: #ffffff !important;
                  border-color: #3bb77e !important;
                  box-shadow: 0 0 0 3.5px rgba(59, 183, 126, 0.15) !important;
               }
               .sg-pv-input-wrap {
                  position: relative;
               }
               .sg-pv-input-icon {
                  position: absolute;
                  left: 14px;
                  top: 50%;
                  transform: translateY(-50%);
                  color: #94a3b8;
                  display: inline-flex;
                  pointer-events: none;
               }
               .sg-pv-phone-input.form-control {
                  padding-left: 40px !important;
               }
               .sg-pv-hint {
                  display: block;
                  font-size: 11.5px;
                  color: #94a3b8;
                  margin-top: 5px;
               }
               .sg-pv-feedback {
                  color: #dc2626;
                  font-size: 12px;
                  font-weight: 600;
                  margin-top: 6px;
                  background: #fef2f2;
                  border: 1px solid #fecaca;
                  padding: 6px 10px;
                  border-radius: 8px;
               }
               .sg-pv-footer {
                  border-top: 1px solid #f1f5f9 !important;
                  padding: 16px 24px 22px !important;
                  background: #ffffff !important;
                  border-radius: 0 0 22px 22px !important;
               }
               .sg-pv-submit {
                  width: 100%;
                  height: 48px;
                  border: none;
                  border-radius: 13px;
                  background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
                  color: #ffffff !important;
                  font-family: 'Outfit', sans-serif;
                  font-size: 15px;
                  font-weight: 700;
                  display: inline-flex;
                  align-items: center;
                  justify-content: center;
                  gap: 8px;
                  cursor: pointer;
                  box-shadow: 0 10px 24px rgba(59, 183, 126, 0.3);
                  transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
               }
               .sg-pv-submit:hover:not(:disabled) {
                  filter: brightness(1.05);
                  transform: translateY(-1px);
                  box-shadow: 0 14px 28px rgba(59, 183, 126, 0.4);
               }
               .sg-pv-submit:disabled {
                  opacity: 0.55;
                  cursor: not-allowed;
                  box-shadow: none;
               }
            </style>

            <script type="text/javascript">
                document.addEventListener("DOMContentLoaded", function() {
                   var myModal = new bootstrap.Modal(document.getElementById('profileVerificationModal'), {
                      backdrop: 'static',
                      keyboard: false
                   });
                   myModal.show();

                   var instSelect = document.getElementById('modal_institution');
                   var hallSelect = document.getElementById('modal_hall');
                   var statusIdentity = "{{ $user->status_identity ?? '' }}";
                   var residentType = "{{ $user->resident_type ?? 'resident' }}";
                   var isLocation = (residentType === 'location' || statusIdentity === 'non-student');
                   var currentHall = "{{ $user->hall ?? ($user->location ?? '') }}";
                   var emptyPrompt = isLocation ? '-- Select Location --' : (residentType === 'non-resident' ? '-- Select Residence --' : '-- Select Hall --');
                   var noDataPrompt = isLocation ? 'No locations available for this institution' : (residentType === 'non-resident' ? 'No residences available for this institution' : 'No halls available for this institution');

                   function loadHallsForSelectedInstitution() {
                      if (!hallSelect) return;
                      var districtId = null;
                      if (instSelect) {
                         var selectedOption = instSelect.options[instSelect.selectedIndex];
                         districtId = selectedOption ? selectedOption.getAttribute('data-id') : null;
                      }
                      
                      if (!districtId && "{{ $user->institution }}") {
                         @if($user->institution)
                            @php
                               $userDist = \App\Models\DeliveryDistrict::where('district_name', $user->institution)->first();
                            @endphp
                            districtId = "{{ $userDist ? $userDist->id : '' }}";
                         @endif
                      }

                      if (districtId) {
                         var ajaxUrl = isLocation
                            ? ("{{ url('/location-get/ajax') }}/" + districtId)
                            : ("{{ url('/hall-get/ajax') }}/" + districtId + "?type=" + residentType);

                         fetch(ajaxUrl)
                            .then(response => response.json())
                            .then(data => {
                               if (data.length > 0) {
                                  hallSelect.innerHTML = '<option value="" disabled selected>' + emptyPrompt + '</option>';
                                  data.forEach(function(item) {
                                     var opt = document.createElement('option');
                                     var val = isLocation ? item.location_name : item.city;
                                     opt.value = val;
                                     opt.textContent = val;
                                     if (currentHall && currentHall === val) {
                                        opt.selected = true;
                                     }
                                     hallSelect.appendChild(opt);
                                  });
                               } else {
                                  hallSelect.innerHTML = '<option value="" disabled selected>' + noDataPrompt + '</option>';
                               }
                            })
                            .catch(error => {
                               hallSelect.innerHTML = '<option value="" disabled selected>' + noDataPrompt + '</option>';
                            });
                      } else {
                         hallSelect.innerHTML = '<option value="" disabled selected>' + emptyPrompt + '</option>';
                      }
                   }

                   if (instSelect) {
                      instSelect.addEventListener('change', loadHallsForSelectedInstitution);
                      if (instSelect.value) {
                         loadHallsForSelectedInstitution();
                      }
                   } else if (hallSelect) {
                      loadHallsForSelectedInstitution();
                   }

                  var phoneInput = document.getElementById('modal_phone');
                  var feedback = document.getElementById('modal_phone_feedback');
                  var submitBtn = document.querySelector('#profileVerificationModal button[type="submit"]');

                  function checkPhoneUnique() {
                     var phoneVal = phoneInput.value.trim();
                     if (phoneVal.length > 0) {
                        if (!/^\d{10}$/.test(phoneVal)) {
                           phoneInput.style.borderColor = '#d9534f';
                           feedback.textContent = 'Phone number must be exactly 10 digits (e.g. 0243036092).';
                           feedback.style.display = 'block';
                           submitBtn.disabled = true;
                           return;
                        }
                        fetch("{{ url('/check-phone-unique') }}?phone=" + encodeURIComponent(phoneVal))
                           .then(response => response.json())
                           .then(data => {
                              if (data.unique) {
                                 phoneInput.style.borderColor = '';
                                 feedback.style.display = 'none';
                                 submitBtn.disabled = false;
                              } else {
                                 phoneInput.style.borderColor = '#d9534f';
                                 feedback.textContent = 'This phone number is already registered by another user.';
                                 feedback.style.display = 'block';
                                 submitBtn.disabled = true;
                              }
                           });
                     } else {
                        phoneInput.style.borderColor = '';
                        feedback.style.display = 'none';
                        submitBtn.disabled = false;
                     }
                  }

                  if (phoneInput) {
                     phoneInput.addEventListener('input', checkPhoneUnique);
                     phoneInput.addEventListener('change', checkPhoneUnique);
                  }
               });
            </script>
         @endif
      @endif

      @if(session('welcome_notice'))
         <!-- Welcome Notice Modal -->
         <div class="modal fade" id="welcomeNoticeModal" tabindex="-1" aria-labelledby="welcomeNoticeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered sg-wn-dialog">
               <div class="modal-content sg-wn-card">
                  <div class="sg-wn-accent" aria-hidden="true"></div>
                  <div class="sg-wn-hero">
                     <div class="sg-wn-icon-ring">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                           <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                           <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                     </div>
                     <span class="sg-wn-pill">Profile Verified</span>
                  </div>

                  <div class="sg-wn-body">
                     <h3 id="welcomeNoticeModalLabel" class="sg-wn-title">Welcome to Your Dashboard!</h3>
                     <p class="sg-wn-desc">
                        Your profile details are all set. You're ready to place orders, track deliveries live, and enjoy fast campus-wide doorstep delivery.
                     </p>

                     <div class="sg-wn-perks">
                        <div class="sg-wn-perk">
                           <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3bb77e" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                           <span>Fast Campus Drop</span>
                        </div>
                        <div class="sg-wn-perk">
                           <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3bb77e" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                           <span>Easy MoMo &amp; Card</span>
                        </div>
                     </div>

                     <div class="sg-wn-actions">
                        <a href="{{ route('shop.page') }}" class="sg-wn-btn-primary">
                           <span>Explore Products</span>
                           <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                        <button type="button" class="sg-wn-btn-secondary" data-bs-dismiss="modal">
                           Stay on Dashboard
                        </button>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <style>
            .sg-wn-dialog {
               max-width: 440px !important;
               margin: 16px auto !important;
               padding: 0 12px;
            }
            .sg-wn-card {
               border-radius: 24px !important;
               border: 1px solid rgba(15, 23, 42, 0.08) !important;
               overflow: hidden !important;
               background: #ffffff !important;
               box-shadow: 0 28px 65px -16px rgba(15, 23, 42, 0.34) !important;
               font-family: 'Inter', sans-serif;
            }
            .sg-wn-accent {
               height: 4px;
               width: 100%;
               background: linear-gradient(90deg, #3bb77e 0%, #f59e0b 50%, #3bb77e 100%);
            }
            .sg-wn-hero {
               background: linear-gradient(145deg, #270d0d 0%, #3d1515 100%);
               padding: 28px 24px 22px;
               text-align: center;
               position: relative;
            }
            .sg-wn-icon-ring {
               width: 72px;
               height: 72px;
               border-radius: 22px;
               background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
               display: inline-flex;
               align-items: center;
               justify-content: center;
               margin-bottom: 14px;
               box-shadow: 0 12px 28px rgba(59, 183, 126, 0.38);
               animation: sgWnFloat 2.6s ease-in-out infinite;
            }
            .sg-wn-pill {
               display: inline-flex;
               align-items: center;
               padding: 4px 12px;
               border-radius: 999px;
               background: rgba(74, 222, 128, 0.16);
               border: 1px solid rgba(74, 222, 128, 0.32);
               color: #86efac;
               font-size: 11.5px;
               font-weight: 700;
               letter-spacing: 0.04em;
               text-transform: uppercase;
            }
            .sg-wn-body {
               padding: 26px 26px 24px;
               text-align: center;
            }
            .sg-wn-title {
               font-family: 'Outfit', sans-serif !important;
               font-weight: 800 !important;
               color: #253d4e !important;
               font-size: 23px !important;
               margin: 0 0 8px !important;
               letter-spacing: -0.02em;
               line-height: 1.25;
            }
            .sg-wn-desc {
               font-size: 14px;
               color: #64748b;
               line-height: 1.6;
               margin: 0 0 18px;
            }
            .sg-wn-perks {
               display: grid;
               grid-template-columns: 1fr 1fr;
               gap: 10px;
               margin-bottom: 20px;
            }
            .sg-wn-perk {
               display: inline-flex;
               align-items: center;
               justify-content: center;
               gap: 6px;
               padding: 9px 10px;
               border-radius: 11px;
               background: #f0fdf4;
               border: 1px solid #dcfce7;
               font-size: 12px;
               font-weight: 700;
               color: #166534;
            }
            .sg-wn-actions {
               display: flex;
               flex-direction: column;
               gap: 8px;
            }
            .sg-wn-btn-primary {
               width: 100%;
               height: 48px;
               border-radius: 13px;
               background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
               color: #ffffff !important;
               font-family: 'Outfit', sans-serif;
               font-size: 15px;
               font-weight: 700;
               display: inline-flex;
               align-items: center;
               justify-content: center;
               gap: 8px;
               text-decoration: none !important;
               box-shadow: 0 10px 24px rgba(59, 183, 126, 0.3);
               transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
            }
            .sg-wn-btn-primary:hover {
               filter: brightness(1.05);
               transform: translateY(-1px);
               box-shadow: 0 14px 28px rgba(59, 183, 126, 0.4);
               color: #ffffff !important;
            }
            .sg-wn-btn-secondary {
               width: 100%;
               height: 40px;
               border-radius: 11px;
               border: none;
               background: transparent;
               color: #64748b;
               font-size: 13px;
               font-weight: 700;
               cursor: pointer;
               transition: color 0.16s ease, background-color 0.16s ease;
            }
            .sg-wn-btn-secondary:hover {
               color: #253d4e;
               background: #f8fafc;
            }
            @keyframes sgWnFloat {
               0%, 100% { transform: translateY(0); }
               50% { transform: translateY(-5px); }
            }
         </style>

         <script type="text/javascript">
            document.addEventListener("DOMContentLoaded", function() {
               var welcomeModal = new bootstrap.Modal(document.getElementById('welcomeNoticeModal'));
               welcomeModal.show();
            });
         </script>
      @endif

      @if(!request()->is('user/complaints*'))
        @php
          try {
              $sessionId = session()->getId();
              $url = request()->fullUrl();
              $visitCacheKey = 'chat_visit_' . md5($sessionId . '|' . $url);

              if (\Illuminate\Support\Facades\Cache::add($visitCacheKey, 1, 300)) {
                  \Illuminate\Support\Facades\DB::table('chat_visitor_logs')->insert([
                      'ip_address' => request()->ip(),
                      'session_id' => $sessionId,
                      'url' => $url,
                      'chat_started' => false,
                      'chat_answered' => false,
                      'created_at' => now(),
                      'updated_at' => now(),
                  ]);
              }
          } catch (\Exception $e) {}
        @endphp

        <!--Start of Tawk.to Script-->
        <script type="text/javascript">
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        Tawk_API.customStyle = {
            visibility : {
                desktop : {
                    position : 'bl',
                    xOffset : 15,
                    yOffset : 142
                },
                mobile : {
                    position : 'bl',
                    xOffset : 15,
                    yOffset : 92
                }
            }
        };
        (function(){
        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/6a4fa09ba6558f1d451fdc7b/1jt3gmors';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
        })();
        </script>
        <!--End of Tawk.to Script-->

        <script type="text/javascript">
           $(document).ready(function() {
              // Hide Tawk.to widget via JS API when any modal opens
              $(document).on('show.bs.modal', '.modal', function () {
                 if (window.Tawk_API && typeof window.Tawk_API.hideWidget === 'function') {
                    try { window.Tawk_API.hideWidget(); } catch(e) {}
                 }
              });
              // Show Tawk.to widget via JS API when any modal closes
              $(document).on('hidden.bs.modal', '.modal', function () {
                 if (window.Tawk_API && typeof window.Tawk_API.showWidget === 'function') {
                    try { window.Tawk_API.showWidget(); } catch(e) {}
                 }
              });

              // Toggle sidebar widgets collapse/expand globally (Category, Brand, New products)
              $(document).on('click', '.collapsible-widget-title', function() {
                 var $title = $(this);
                 var $widget = $title.closest('.sidebar-widget');
                 var $content = $widget.find('.collapsible-widget-content');
                 
                 if ($content.is(':visible')) {
                    $title.removeClass('active');
                    $widget.addClass('widget-collapsed');
                    $content.slideUp(300);
                 } else {
                    $title.addClass('active');
                    $widget.removeClass('widget-collapsed');
                    $content.slideDown(300);
                 }
              });
           });
        </script>

        @include('front.sections.floating_panel')
      @endif

   </body>
</html>
