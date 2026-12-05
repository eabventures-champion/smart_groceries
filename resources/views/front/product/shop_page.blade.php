@extends('front.master')
@section('content')
@section('title')
    Shop — Smart Groceries & Delivery
@endsection

@php
    $filter_category = !empty(request('category')) ? explode(',', (string) request('category')) : [];
    $filter_brand = !empty(request('brand')) ? explode(',', (string) request('brand')) : [];
    $selectedCampus = request('campus');
@endphp

{{-- Sleek Shop Hero Header --}}
<section class="sg-shop-hero">
    <div class="container">
        <div class="sg-shop-hero-card">
            <div class="sg-shop-hero-top">
                <nav class="sg-shop-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}"><i class="fi-rs-home"></i> Home</a>
                    <span class="sg-bc-sep">/</span>
                    <span class="sg-bc-current">Shop</span>
                </nav>
                @if(!empty($selectedCampus))
                    <span class="sg-campus-active-pill">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        Delivering to {{ $selectedCampus }}
                    </span>
                @endif
            </div>

            <div class="sg-shop-hero-main">
                <div>
                    <h1 class="sg-shop-hero-title">Smart Groceries Shop</h1>
                    <p class="sg-shop-hero-sub">Fresh campus essentials, snacks, and drinks delivered fast to your doorstep.</p>
                </div>
            </div>

            {{-- 1-Click Quick Category Pills --}}
            <div class="sg-quick-pills" role="navigation" aria-label="Quick category filter">
                <button type="button"
                        class="sg-quick-pill {{ empty($filter_category) ? 'is-active' : '' }}"
                        data-quick-cat="">
                    All Items
                </button>
                @foreach($categories as $category)
                    @php
                        $isCatSelected = in_array($category->category_slug, $filter_category, true);
                    @endphp
                    <button type="button"
                            class="sg-quick-pill {{ $isCatSelected ? 'is-active' : '' }}"
                            data-quick-cat="{{ $category->category_slug }}">
                        <span>{{ $category->category_name }}</span>
                        <span class="sg-quick-pill-count">{{ $category->products_count ?? 0 }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Main Shop Layout --}}
<div class="container sg-shop-layout mb-50">
    <div class="row g-4 flex-row-reverse">
        {{-- Product Grid Column --}}
        <div class="col-lg-9" id="shop-product-container">
            @include('front.product.shop_grid_partial')
        </div>

        {{-- Sidebar Column --}}
        <aside class="col-lg-3 primary-sidebar sticky-sidebar d-none d-lg-block">
            {{-- Category Filter Card --}}
            <div class="sg-filter-card mb-20">
                <div class="sg-filter-card-header collapsible-widget-title">
                    <span class="sg-filter-card-title">Categories</span>
                    <i class="fi-rs-angle-down toggle-icon"></i>
                </div>
                <div class="collapsible-widget-content">
                    <div class="sg-filter-list">
                        @foreach($categories as $category)
                            <label class="sg-check-row">
                                <input class="filter-input" type="checkbox" name="category[]"
                                       id="catCheck{{ $category->id }}"
                                       value="{{ $category->category_slug }}"
                                       {{ in_array($category->category_slug, $filter_category, true) ? 'checked' : '' }} />
                                <span class="sg-check-box"></span>
                                <span class="sg-check-text">{{ $category->category_name }}</span>
                                <span class="sg-check-count">{{ $category->products_count ?? 0 }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Brand Filter Card --}}
            <div class="sg-filter-card mb-20 widget-collapsed">
                <div class="sg-filter-card-header collapsible-widget-title">
                    <span class="sg-filter-card-title">Brands</span>
                    <i class="fi-rs-angle-down toggle-icon"></i>
                </div>
                <div class="collapsible-widget-content" style="display: none;">
                    <div class="sg-filter-list">
                        @foreach($brands as $brand)
                            <label class="sg-check-row">
                                <input class="filter-input" type="checkbox" name="brand[]"
                                       id="brandCheck{{ $brand->id }}"
                                       value="{{ $brand->brand_slug }}"
                                       {{ in_array($brand->brand_slug, $filter_brand, true) ? 'checked' : '' }} />
                                <span class="sg-check-box"></span>
                                <span class="sg-check-text">{{ $brand->brand_name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- New Arrivals Card --}}
            @if($newProduct->isNotEmpty())
                <div class="sg-filter-card">
                    <div class="sg-filter-card-header collapsible-widget-title">
                        <span class="sg-filter-card-title">New Arrivals</span>
                        <i class="fi-rs-angle-down toggle-icon"></i>
                    </div>
                    <div class="collapsible-widget-content">
                        <div class="sg-new-arrivals">
                            @foreach($newProduct as $product)
                                @php
                                    $selling = (float) $product->selling_price;
                                    $disc = $product->discount_price !== null ? (float) $product->discount_price : 0;
                                    $final = $disc > 0 ? ((100 - $disc) / 100) * $selling : $selling;
                                @endphp
                                <a href="{{ url('product/details/' . $product->id . '/' . $product->product_slug) }}" class="sg-mini-item">
                                    <span class="sg-mini-thumb">
                                        <img src="{{ asset($product->product_thumbnail) }}" alt="{{ $product->product_name }}" loading="lazy" />
                                    </span>
                                    <span class="sg-mini-info">
                                        <span class="sg-mini-name">{{ $product->product_name }}</span>
                                        <span class="sg-mini-price">
                                            Gh {{ number_format($final, 2) }}
                                            @if($disc > 0)
                                                <small class="sg-mini-old">Gh {{ number_format($selling, 2) }}</small>
                                            @endif
                                        </span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </aside>
    </div>
</div>

<style>
    /* Shop Hero Header */
    .sg-shop-hero {
        padding: 20px 0 22px;
    }

    .sg-shop-hero-card {
        background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 55%, #fef9f5 100%);
        border: 1px solid #dcfce7;
        border-radius: 20px;
        padding: 20px 26px;
        box-shadow: 0 10px 30px -15px rgba(15, 23, 42, 0.1);
    }

    .sg-shop-hero-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }

    .sg-shop-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 12.5px;
        font-weight: 600;
        color: #64748b;
    }

    .sg-shop-breadcrumb a {
        color: #3bb77e;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .sg-shop-breadcrumb a:hover {
        color: #15803d;
    }

    .sg-bc-sep {
        color: #cbd5e1;
    }

    .sg-campus-active-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #dcfce7;
        color: #15803d;
        font-size: 12px;
        font-weight: 700;
    }

    .sg-shop-hero-title {
        font-size: 26px !important;
        font-weight: 800 !important;
        color: #253d4e !important;
        margin: 0 0 4px 0 !important;
        letter-spacing: -0.02em;
    }

    .sg-shop-hero-sub {
        font-size: 14px;
        color: #64748b;
        margin: 0 0 16px 0;
    }

    .sg-quick-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .sg-quick-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: 999px;
        border: 1px solid #e2e8f0 !important;
        background: #ffffff !important;
        color: #334155 !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        cursor: pointer;
        transition: all 0.16s ease;
    }

    .sg-quick-pill:hover {
        border-color: #3bb77e !important;
        color: #15803d !important;
        background: #f0fdf4 !important;
    }

    .sg-quick-pill.is-active {
        background: #3bb77e !important;
        border-color: #3bb77e !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(59, 183, 126, 0.28);
    }

    .sg-quick-pill-count {
        font-size: 11px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #64748b;
    }

    .sg-quick-pill.is-active .sg-quick-pill-count {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }

    /* Toolbar */
    .sg-shop-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 13px 18px;
        margin-bottom: 18px;
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .sg-toolbar-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        color: #475569;
    }

    .sg-count-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #3bb77e;
    }

    .sg-count-accent {
        color: #3bb77e;
    }

    .sg-toolbar-controls {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .sg-sort-wrap {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .sg-sort-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #64748b;
        margin: 0;
    }

    .sg-sort-select {
        height: 36px;
        padding: 0 28px 0 12px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #253d4e;
        font-size: 13px;
        font-weight: 600;
        outline: none;
        cursor: pointer;
    }

    .sg-sort-select:focus {
        border-color: #3bb77e;
    }

    .sg-reset-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 36px;
        padding: 0 14px !important;
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        background: #ffffff !important;
        color: #475569 !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        cursor: pointer;
        transition: all 0.16s ease;
    }

    .sg-reset-btn:hover {
        border-color: #3bb77e !important;
        color: #15803d !important;
        background: #f0fdf4 !important;
    }

    /* Product Cards */
    .sg-product-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 18px;
        padding: 12px;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    }

    .sg-product-card:hover {
        transform: translateY(-4px);
        border-color: #bbf7d0;
        box-shadow: 0 16px 34px -12px rgba(15, 23, 42, 0.14);
    }

    .sg-card-media {
        position: relative;
        height: 170px;
        border-radius: 14px;
        background: #f8fafc;
        overflow: hidden;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sg-card-img-link {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 14px;
    }

    .sg-card-img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.28s ease;
    }

    .sg-product-card:hover .sg-card-img {
        transform: scale(1.07);
    }

    .sg-card-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 2;
        padding: 4px 9px;
        border-radius: 999px;
        background: #ef4444;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        line-height: 1;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
    }

    .sg-card-quick-actions {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 2;
        display: flex;
        flex-direction: column;
        gap: 6px;
        opacity: 0;
        transform: translateX(6px);
        transition: opacity 0.18s ease, transform 0.18s ease;
    }

    .sg-product-card:hover .sg-card-quick-actions {
        opacity: 1;
        transform: translateX(0);
    }

    .sg-card-icon-btn {
        width: 32px !important;
        height: 32px !important;
        padding: 0 !important;
        border-radius: 50% !important;
        border: 1px solid #e2e8f0 !important;
        background: #ffffff !important;
        color: #253d4e !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.1);
        transition: all 0.15s ease;
    }

    .sg-card-icon-btn:hover {
        background: #3bb77e !important;
        border-color: #3bb77e !important;
        color: #ffffff !important;
    }

    .sg-card-body {
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .sg-card-cat {
        display: inline-block;
        align-self: flex-start;
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 6px;
        margin-bottom: 6px;
    }

    .sg-card-title {
        font-size: 14.5px !important;
        font-weight: 700 !important;
        line-height: 1.35 !important;
        margin: 0 0 12px 0 !important;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .sg-card-title a {
        color: #253d4e !important;
        text-decoration: none;
    }

    .sg-card-title a:hover {
        color: #3bb77e !important;
    }

    .sg-card-footer {
        margin-top: auto;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 8px;
        padding-top: 8px;
        border-top: 1px dashed #eef2f6;
    }

    .sg-card-pricing {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .sg-card-price {
        font-size: 15.5px;
        font-weight: 800;
        color: #3bb77e;
        white-space: nowrap;
    }

    .sg-card-old-price {
        font-size: 11.5px;
        font-weight: 600;
        color: #94a3b8;
        text-decoration: line-through;
        white-space: nowrap;
    }

    .sg-card-add-btn {
        display: inline-flex !important;
        align-items: center;
        gap: 5px;
        padding: 7px 13px;
        border-radius: 10px;
        background: #ecfdf5;
        color: #15803d !important;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
        transition: all 0.16s ease;
    }

    .sg-card-add-btn:hover {
        background: #3bb77e;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    /* Sidebar Filter Cards */
    .sg-filter-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 18px;
        padding: 18px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .sg-filter-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 12px;
    }

    .sg-filter-card.widget-collapsed .sg-filter-card-header {
        padding-bottom: 0;
        border-bottom: none;
        margin-bottom: 0;
    }

    .sg-filter-card-title {
        font-size: 15px;
        font-weight: 800;
        color: #253d4e;
    }

    .sg-filter-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
        max-height: 280px;
        overflow-y: auto;
    }

    .sg-check-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 7px 9px;
        border-radius: 10px;
        cursor: pointer;
        transition: background-color 0.14s ease;
        margin: 0;
    }

    .sg-check-row:hover {
        background: #f8fafc;
    }

    .sg-check-row input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .sg-check-box {
        width: 18px;
        height: 18px;
        border-radius: 6px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        flex-shrink: 0;
        position: relative;
        transition: all 0.15s ease;
    }

    .sg-check-row input:checked + .sg-check-box {
        background: #3bb77e;
        border-color: #3bb77e;
    }

    .sg-check-row input:checked + .sg-check-box::after {
        content: "";
        position: absolute;
        left: 5px;
        top: 2px;
        width: 5px;
        height: 9px;
        border: solid #ffffff;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    .sg-check-text {
        flex: 1;
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
    }

    .sg-check-row input:checked ~ .sg-check-text {
        color: #15803d;
        font-weight: 700;
    }

    .sg-check-count {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 999px;
    }

    .sg-check-row input:checked ~ .sg-check-count {
        background: #dcfce7;
        color: #15803d;
    }

    /* New Arrivals Mini List */
    .sg-new-arrivals {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .sg-mini-item {
        display: flex !important;
        align-items: center;
        gap: 11px;
        padding: 7px;
        border-radius: 12px;
        text-decoration: none !important;
        transition: background-color 0.15s ease;
    }

    .sg-mini-item:hover {
        background: #f0fdf4;
    }

    .sg-mini-thumb {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #eef2f6;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px;
        flex-shrink: 0;
    }

    .sg-mini-thumb img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .sg-mini-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .sg-mini-name {
        font-size: 13px;
        font-weight: 700;
        color: #253d4e;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sg-mini-price {
        font-size: 13px;
        font-weight: 800;
        color: #3bb77e;
        margin-top: 2px;
    }

    .sg-mini-old {
        font-size: 11px;
        color: #94a3b8;
        text-decoration: line-through;
        margin-left: 5px;
        font-weight: 600;
    }

    /* Mobile Filter */
    .sg-mobile-filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px !important;
        border-radius: 12px !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        color: #253d4e !important;
        font-size: 13.5px !important;
        font-weight: 700 !important;
    }

    .sg-mobile-filter-menu {
        padding: 16px !important;
        min-width: 270px;
        border-radius: 16px !important;
        border: 1px solid #eef2f6 !important;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16) !important;
    }

    .sg-filter-heading {
        font-size: 13px;
        font-weight: 800;
        color: #253d4e;
        margin-bottom: 8px;
    }

    .sg-sidebar-reset-btn {
        width: 100%;
        padding: 9px 14px !important;
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        background: #f8fafc !important;
        color: #334155 !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        cursor: pointer;
    }

    /* Empty State */
    .sg-shop-empty {
        text-align: center;
        padding: 50px 24px;
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 18px;
    }

    .sg-shop-empty-icon {
        width: 66px;
        height: 66px;
        margin: 0 auto 14px;
        border-radius: 50%;
        background: #f0fdf4;
        color: #3bb77e;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sg-shop-empty h4 {
        font-size: 18px;
        font-weight: 800;
        color: #253d4e;
        margin-bottom: 6px;
    }

    .sg-shop-empty p {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 18px;
    }

    .sg-empty-reset-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 20px !important;
        border-radius: 999px !important;
        background: #3bb77e !important;
        color: #ffffff !important;
        border: none !important;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        cursor: pointer;
    }

    /* Loading Overlay */
    .shop-overlay-loader {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.72);
        backdrop-filter: blur(2px);
        z-index: 20;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
    }

    .shop-spinner {
        width: 36px;
        height: 36px;
        border: 3px solid #dcfce7;
        border-top-color: #3bb77e;
        border-radius: 50%;
        animation: sgShopSpin 0.75s linear infinite;
    }

    @keyframes sgShopSpin {
        to { transform: rotate(360deg); }
    }

    @media (max-width: 767px) {
        .sg-shop-hero {
            padding: 10px 0 12px;
        }
        .sg-shop-hero-card {
            padding: 13px 14px;
            border-radius: 16px;
        }
        .sg-shop-hero-top {
            margin-bottom: 6px;
        }
        .sg-shop-breadcrumb {
            font-size: 11.5px;
        }
        .sg-shop-hero-title {
            font-size: 19px !important;
            margin-bottom: 3px !important;
        }
        .sg-shop-hero-sub {
            font-size: 12px;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .sg-quick-pills {
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            gap: 6px;
            padding-bottom: 4px;
            margin: 0 -2px;
            scrollbar-width: none;
        }
        .sg-quick-pills::-webkit-scrollbar {
            display: none;
        }
        .sg-quick-pill {
            flex: 0 0 auto;
            padding: 5px 11px;
            font-size: 12px !important;
            white-space: nowrap;
        }
        .sg-mobile-filter-btn {
            padding: 7px 13px !important;
            font-size: 12.5px !important;
            border-radius: 10px !important;
        }
        .sg-shop-toolbar {
            padding: 10px 12px;
            border-radius: 13px;
            gap: 8px;
            margin-bottom: 12px;
        }
        .sg-toolbar-count {
            font-size: 12.5px;
            width: 100%;
        }
        .sg-toolbar-controls {
            width: 100%;
            justify-content: space-between;
            gap: 8px;
        }
        .sg-sort-wrap {
            flex: 1;
            min-width: 0;
        }
        .sg-sort-wrap .sg-psel {
            min-width: 0;
            flex: 1;
        }
        .sg-sort-label {
            display: none;
        }
        .sg-reset-btn {
            height: 36px;
            padding: 0 11px !important;
            font-size: 12px !important;
            flex-shrink: 0;
        }
        .sg-product-card {
            padding: 9px;
            border-radius: 14px;
        }
        .sg-card-media {
            height: 125px;
            border-radius: 11px;
            margin-bottom: 8px;
        }
        .sg-card-img-link {
            padding: 10px;
        }
        .sg-card-badge {
            top: 7px;
            left: 7px;
            font-size: 10px;
            padding: 3px 7px;
        }
        .sg-card-quick-actions {
            opacity: 1;
            transform: none;
            top: 6px;
            right: 6px;
            gap: 4px;
        }
        .sg-card-icon-btn {
            width: 26px !important;
            height: 26px !important;
            font-size: 11px;
        }
        .sg-card-cat {
            font-size: 10px;
            padding: 2px 6px;
            margin-bottom: 4px;
        }
        .sg-card-title {
            font-size: 13px !important;
            margin-bottom: 8px !important;
        }
        .sg-card-price {
            font-size: 13.5px;
        }
        .sg-card-old-price {
            font-size: 10.5px;
        }
        .sg-card-add-btn {
            padding: 5px 9px;
            font-size: 11.5px;
            border-radius: 8px;
        }
    }
</style>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function () {
        $(function () {
            function syncQuickPills() {
                var selected = [];
                $('input[name="category[]"]:checked').each(function () {
                    var v = $(this).val();
                    if (selected.indexOf(v) === -1) selected.push(v);
                });

                $('.sg-quick-pill').removeClass('is-active');
                if (selected.length === 0) {
                    $('.sg-quick-pill[data-quick-cat=""]').addClass('is-active');
                } else {
                    selected.forEach(function (slug) {
                        $('.sg-quick-pill[data-quick-cat="' + slug + '"]').addClass('is-active');
                    });
                }
            }

            window.applyFilters = function (page) {
                page = page || 1;
                var $container = $('#shop-product-container');
                if ($container.find('.shop-overlay-loader').length === 0) {
                    $container.css('position', 'relative');
                    $container.append('<div class="shop-overlay-loader"><div class="shop-spinner"></div></div>');
                }

                var categories = [];
                $('input[name="category[]"]:checked').each(function () {
                    var val = $(this).val();
                    if (categories.indexOf(val) === -1) categories.push(val);
                });

                var brands = [];
                $('input[name="brand[]"]:checked').each(function () {
                    var val = $(this).val();
                    if (brands.indexOf(val) === -1) brands.push(val);
                });

                var sort = $('#shop-sort-select').val() || 'latest';

                var params = {};
                if (categories.length > 0) params.category = categories.join(',');
                if (brands.length > 0) params.brand = brands.join(',');
                if (sort && sort !== 'latest') params.sort = sort;
                if (page > 1) params.page = page;

                syncQuickPills();

                $.ajax({
                    url: "{{ route('shop.page') }}",
                    type: 'GET',
                    data: $.extend({ ajax: 1 }, params),
                    success: function (response) {
                        if (response.indexOf('<!DOCTYPE html>') !== -1 || response.indexOf('<html') !== -1 || response.indexOf('id="preloader-active"') !== -1) {
                            var $temp = $('<div>').html(response);
                            var partialHtml = $temp.find('#shop-product-container').html();
                            if (partialHtml) {
                                $container.html(partialHtml);
                            } else {
                                window.location.reload();
                            }
                        } else {
                            $container.html(response);
                        }

                        var queryString = $.param(params);
                        var newUrl = "{{ route('shop.page') }}" + (queryString ? '?' + queryString : '');
                        history.pushState(null, '', newUrl);
                    },
                    error: function () {
                        $container.find('.shop-overlay-loader').remove();
                    }
                });
            };

            window.resetFilters = function () {
                $('.filter-input').prop('checked', false);
                $('#shop-sort-select').val('latest');
                window.applyFilters(1);
            };

            $(document).on('change', '.filter-input', function () {
                var val = $(this).val();
                var name = $(this).attr('name');
                var isChecked = $(this).prop('checked');
                $('input[name="' + name + '"][value="' + val + '"]').not(this).prop('checked', isChecked);
                window.applyFilters(1);
            });

            $(document).on('click', '.sg-quick-pill', function () {
                var slug = $(this).data('quick-cat');
                $('input[name="category[]"]').prop('checked', false);
                if (slug) {
                    $('input[name="category[]"][value="' + slug + '"]').prop('checked', true);
                }
                window.applyFilters(1);
            });

            $(document).on('change', '#shop-sort-select', function () {
                window.applyFilters(1);
            });

            $(document).on('click', '#shop-product-container .pagination-area a', function (e) {
                e.preventDefault();
                var url = $(this).attr('href');
                if (url) {
                    var match = url.match(/page=(\d+)/);
                    var page = match ? parseInt(match[1], 10) : 1;
                    window.applyFilters(page);
                    $('html, body').animate({ scrollTop: $('#shop-product-container').offset().top - 100 }, 280);
                }
            });
        });
    });
</script>
@endsection
