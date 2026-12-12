@extends('front.master')
@section('content')
@section('title')
    Search: {{ $item }} — Smart Groceries & Delivery
@endsection

@php
    $currentSort = $sort ?? request('sort', 'relevance');
    $activeCatSlug = $selectedCategory ?? trim((string) request('category', ''));
    $totalMatches = $products->total();
    $allMatchesCount = array_sum($matchingCategoryCounts ?? []);
    $matchedCategories = $categories->filter(fn ($c) => ($matchingCategoryCounts[$c->id] ?? 0) > 0);
    $activeCategoryObj = $activeCatSlug !== '' ? $categories->firstWhere('category_slug', $activeCatSlug) : null;
    $hasActiveFilters = $activeCatSlug !== '' || $currentSort !== 'relevance';

    $buildSearchUrl = function (?string $catSlug = null, ?string $sortVal = null) use ($item) {
        $params = ['search' => $item];
        if (!empty($catSlug)) {
            $params['category'] = $catSlug;
        }
        if (!empty($sortVal) && $sortVal !== 'relevance') {
            $params['sort'] = $sortVal;
        }
        return route('product.search', $params);
    };
@endphp

{{-- Sleek Search Hero Header --}}
<section class="sg-shop-hero">
    <div class="container">
        <div class="sg-shop-hero-card">
            <div class="sg-shop-hero-top">
                <nav class="sg-shop-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}"><i class="fi-rs-home"></i> Home</a>
                    <span class="sg-bc-sep">/</span>
                    @if($activeCategoryObj)
                        <a href="{{ $buildSearchUrl(null, $currentSort) }}">Search</a>
                        <span class="sg-bc-sep">/</span>
                        <span class="sg-bc-current">{{ $activeCategoryObj->category_name }}</span>
                    @else
                        <span class="sg-bc-current">Search</span>
                    @endif
                </nav>

                <span class="sg-campus-active-pill">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    {{ $totalMatches }} {{ $totalMatches === 1 ? 'item' : 'items' }} found
                </span>
            </div>

            <div class="sg-shop-hero-main">
                <div>
                    <h1 class="sg-shop-hero-title">Results for <span class="sg-search-query">&ldquo;{{ $item }}&rdquo;</span></h1>
                    <p class="sg-shop-hero-sub">
                        @if($totalMatches > 0)
                            Fresh matching items ready for fast doorstep delivery.
                        @else
                            No matching items found &mdash; try a different keyword or explore our categories below.
                        @endif
                    </p>
                </div>
            </div>

            {{-- Matching Category Quick Filter Pills --}}
            @if($matchedCategories->count() > 1 || $activeCatSlug !== '')
                <div class="sg-quick-pills" role="navigation" aria-label="Filter search results by category">
                    <a href="{{ $buildSearchUrl(null, $currentSort) }}"
                       class="sg-quick-pill {{ $activeCatSlug === '' ? 'is-active' : '' }}">
                        <span>All Results</span>
                        <span class="sg-quick-pill-count">{{ $allMatchesCount }}</span>
                    </a>
                    @foreach($matchedCategories as $cat)
                        <a href="{{ $buildSearchUrl($cat->category_slug, $currentSort) }}"
                           class="sg-quick-pill {{ $activeCatSlug === $cat->category_slug ? 'is-active' : '' }}">
                            <span>{{ $cat->category_name }}</span>
                            <span class="sg-quick-pill-count">{{ $matchingCategoryCounts[$cat->id] ?? 0 }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

{{-- Main Search Layout --}}
<div class="container sg-shop-layout sg-search-layout mb-50">
    <div class="row g-4 flex-row-reverse">
        {{-- Product Grid Column --}}
        <div class="col-lg-9" id="search-product-container">
            @if($totalMatches > 0 || $hasActiveFilters)
                <div class="sg-shop-toolbar">
                    <div class="sg-toolbar-count">
                        <span class="sg-count-dot"></span>
                        <span>Showing <strong>{{ $products->count() }}</strong> of <strong class="sg-count-accent">{{ $totalMatches }}</strong> {{ $totalMatches === 1 ? 'item' : 'items' }}</span>
                        @if($activeCategoryObj)
                            <a href="{{ $buildSearchUrl(null, $currentSort) }}" class="sg-search-active-chip" title="Clear category filter">
                                <span>in {{ $activeCategoryObj->category_name }}</span>
                                <span aria-hidden="true">&times;</span>
                            </a>
                        @endif
                    </div>

                    <div class="sg-toolbar-controls">
                        <form method="GET" action="{{ route('product.search') }}" id="sgSearchSortForm" class="sg-search-sort-form">
                            <input type="hidden" name="search" value="{{ $item }}" />
                            @if($activeCatSlug !== '')
                                <input type="hidden" name="category" value="{{ $activeCatSlug }}" />
                            @endif
                            <div class="sg-sort-wrap">
                                <label for="search-sort-select" class="sg-sort-label">Sort:</label>
                                <select id="search-sort-select" name="sort" class="sg-sort-select" aria-label="Sort search results">
                                    <option value="relevance" {{ $currentSort === 'relevance' ? 'selected' : '' }}>Best Match</option>
                                    <option value="latest" {{ $currentSort === 'latest' ? 'selected' : '' }}>Newest First</option>
                                    <option value="price_asc" {{ $currentSort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_desc" {{ $currentSort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                    <option value="discount" {{ $currentSort === 'discount' ? 'selected' : '' }}>Biggest Discounts</option>
                                </select>
                            </div>
                        </form>

                        @if($hasActiveFilters)
                            <a href="{{ route('product.search', ['search' => $item]) }}" class="sg-reset-btn">
                                <i class="fi fi-rs-refresh"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <div class="row g-3 sg-shop-grid">
                @forelse($products as $product)
                    @php
                        $sellingPrice = (float) $product->selling_price;
                        $discountPct = $product->discount_price !== null ? (float) $product->discount_price : 0;
                        $hasDiscount = $discountPct > 0;
                        $finalPrice = $hasDiscount ? ((100 - $discountPct) / 100) * $sellingPrice : $sellingPrice;
                        $productUrl = url('product/details/' . $product->id . '/' . $product->product_slug);
                        $categoryName = optional($product->category)->category_name;
                    @endphp
                    <div class="col-xl-3 col-lg-4 col-md-4 col-6">
                        <div class="sg-product-card">
                            <div class="sg-card-media">
                                @if($hasDiscount)
                                    <span class="sg-card-badge">-{{ round($discountPct) }}%</span>
                                @endif
                                @if($categoryName)
                                    <span class="sg-card-cat">{{ $categoryName }}</span>
                                @endif

                                <div class="sg-card-quick-actions">
                                    <button type="button"
                                            class="sg-card-icon-btn"
                                            title="Add to Wishlist"
                                            aria-label="Add to Wishlist"
                                            onclick="addToWishList('{{ $product->id }}')">
                                        <i class="fi-rs-heart"></i>
                                    </button>
                                    <button type="button"
                                            class="sg-card-icon-btn"
                                            title="Quick View"
                                            aria-label="Quick View"
                                            data-bs-toggle="modal"
                                            data-bs-target="#quickViewModal"
                                            onclick="productView('{{ $product->id }}')">
                                        <i class="fi-rs-eye"></i>
                                    </button>
                                </div>

                                <a href="{{ $productUrl }}" class="sg-card-img-link">
                                    <img src="{{ asset($product->product_thumbnail) }}"
                                         alt="{{ $product->product_name }}"
                                         class="sg-card-img"
                                         loading="lazy" />
                                </a>
                            </div>

                            <div class="sg-card-body">
                                <h3 class="sg-card-title">
                                    <a href="{{ $productUrl }}">{{ $product->product_name }}</a>
                                </h3>

                                <div class="sg-card-footer">
                                    <div class="sg-card-pricing">
                                        <span class="sg-card-price">Gh {{ number_format($finalPrice, 2) }}</span>
                                        @if($hasDiscount)
                                            <span class="sg-card-old-price">Gh {{ number_format($sellingPrice, 2) }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ $productUrl }}" class="sg-card-add-btn">
                                        <i class="fi-rs-shopping-cart"></i>
                                        <span>Add</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="sg-shop-empty">
                            <div class="sg-shop-empty-icon">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    <line x1="8" y1="11" x2="14" y2="11"></line>
                                </svg>
                            </div>
                            @if($activeCategoryObj)
                                <h4>No &ldquo;{{ $item }}&rdquo; items in {{ $activeCategoryObj->category_name }}</h4>
                                <p>Try viewing all matching results across every category or browse our full catalog.</p>
                            @else
                                <h4>No results for &ldquo;{{ $item }}&rdquo;</h4>
                                <p>We couldn&rsquo;t find any matching products. Check your spelling, try a shorter keyword, or browse our categories.</p>
                            @endif

                            <div class="sg-search-empty-actions">
                                @if($activeCatSlug !== '')
                                    <a href="{{ route('product.search', ['search' => $item]) }}" class="sg-empty-reset-btn">
                                        <i class="fi fi-rs-refresh"></i> Show All Matches
                                    </a>
                                @endif
                                <a href="{{ route('shop.page') }}" class="sg-empty-reset-btn">
                                    <i class="fi-rs-shopping-bag"></i> Browse Full Shop
                                </a>
                                <button type="button" class="sg-search-empty-secondary" onclick="if (typeof toggleSgDrawer === 'function') { toggleSgDrawer('request'); }">
                                    <i class="fi-rs-plus"></i> Request an Item
                                </button>
                            </div>

                            @php
                                $suggestedCategories = $categories->filter(fn ($c) => ($c->products_count ?? 0) > 0)->take(6);
                            @endphp
                            @if($suggestedCategories->isNotEmpty())
                                <div class="sg-search-empty-cats">
                                    <span class="sg-search-empty-cats-label">Popular Aisles:</span>
                                    <div class="sg-search-empty-cats-list">
                                        @foreach($suggestedCategories as $cat)
                                            <a href="{{ url('product/category/' . $cat->id . '/' . $cat->category_slug) }}" class="sg-search-empty-cat-chip">
                                                {{ $cat->category_name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>

            @if($products->hasPages())
                <div class="pagination-area mt-25">
                    <nav aria-label="Search results pagination">
                        {{ $products->links('vendor.pagination.custom') }}
                    </nav>
                </div>
            @endif
        </div>

        {{-- Desktop Sidebar Column --}}
        <aside class="col-lg-3 primary-sidebar sticky-sidebar d-none d-lg-block">
            @if($categories->isNotEmpty())
                <div class="sg-filter-card mb-20">
                    <div class="sg-filter-card-header">
                        <span class="sg-filter-card-title">Categories</span>
                    </div>
                    <div class="sg-filter-list">
                        @foreach($categories as $category)
                            @php
                                $matchCount = $matchingCategoryCounts[$category->id] ?? 0;
                                $isCatActive = $activeCatSlug === $category->category_slug;
                                $catTargetUrl = $matchCount > 0
                                    ? $buildSearchUrl($category->category_slug, $currentSort)
                                    : url('product/category/' . $category->id . '/' . $category->category_slug);
                            @endphp
                            <a href="{{ $catTargetUrl }}" class="sg-search-cat-row {{ $isCatActive ? 'is-active' : '' }}">
                                <span class="sg-search-cat-left">
                                    @if(!empty($category->category_photo))
                                        <span class="sg-search-cat-thumb">
                                            <img src="{{ asset($category->category_photo) }}" alt="{{ $category->category_name }}" loading="lazy" />
                                        </span>
                                    @endif
                                    <span class="sg-search-cat-name">{{ $category->category_name }}</span>
                                </span>
                                <span class="sg-check-count">
                                    {{ $matchCount > 0 ? $matchCount : ($category->products_count ?? 0) }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($newProduct->isNotEmpty())
                <div class="sg-filter-card">
                    <div class="sg-filter-card-header">
                        <span class="sg-filter-card-title">New Arrivals</span>
                    </div>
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
            @endif
        </aside>
    </div>
</div>

@include('front.product.shop_styles')

<style>
    .sg-search-query {
        color: #3bb77e;
    }

    .sg-quick-pills a.sg-quick-pill {
        text-decoration: none !important;
    }

    .sg-search-active-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 999px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #15803d !important;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none !important;
        line-height: 1.2;
    }

    .sg-search-active-chip:hover {
        background: #dcfce7;
    }

    .sg-search-sort-form {
        display: inline-flex;
        align-items: center;
        margin: 0;
    }

    .sg-toolbar-controls .sg-reset-btn {
        text-decoration: none !important;
    }

    .sg-search-cat-row {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 7px 9px;
        border-radius: 10px;
        text-decoration: none !important;
        transition: background-color 0.14s ease;
    }

    .sg-search-cat-row:hover {
        background: #f0fdf4;
    }

    .sg-search-cat-row.is-active {
        background: #ecfdf5;
    }

    .sg-search-cat-left {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }

    .sg-search-cat-thumb {
        width: 26px;
        height: 26px;
        border-radius: 7px;
        background: #f8fafc;
        border: 1px solid #eef2f6;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 3px;
        flex-shrink: 0;
    }

    .sg-search-cat-thumb img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .sg-search-cat-name {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sg-search-cat-row.is-active .sg-search-cat-name {
        color: #15803d;
        font-weight: 700;
    }

    .sg-search-cat-row.is-active .sg-check-count {
        background: #dcfce7;
        color: #15803d;
    }

    .sg-search-empty-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .sg-search-empty-actions a.sg-empty-reset-btn {
        text-decoration: none !important;
    }

    .sg-search-empty-secondary {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 18px !important;
        border-radius: 999px !important;
        background: #f8fafc !important;
        color: #253d4e !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        cursor: pointer;
        transition: all 0.16s ease;
    }

    .sg-search-empty-secondary:hover {
        border-color: #3bb77e !important;
        color: #15803d !important;
        background: #f0fdf4 !important;
    }

    .sg-search-empty-cats {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px dashed #e2e8f0;
    }

    .sg-search-empty-cats-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .sg-search-empty-cats-list {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .sg-search-empty-cat-chip {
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
        transition: all 0.16s ease;
    }

    .sg-search-empty-cat-chip:hover {
        border-color: #3bb77e;
        background: #f0fdf4;
        color: #15803d !important;
    }

    @media (max-width: 767px) {
        .sg-search-layout {
            padding-bottom: 24px;
        }
        .sg-search-sort-form {
            flex: 1;
            min-width: 0;
        }
        .sg-toolbar-count {
            flex-wrap: wrap;
        }
    }
</style>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function () {
        var form = document.getElementById("sgSearchSortForm");
        var selectEl = document.getElementById("search-sort-select");
        if (!form || !selectEl) return;

        if (window.jQuery) {
            window.jQuery(document).on("change", "#search-sort-select", function () {
                form.submit();
            });
        } else {
            selectEl.addEventListener("change", function () {
                form.submit();
            });
        }
    });
</script>
@php
    $qvSearchPayloads = \App\Models\Product::quickViewPayloadsForIds($products->pluck('id')->all());
@endphp
@if(!empty($qvSearchPayloads))
<script>
(function(d){window.__sgQuickViewCache=window.__sgQuickViewCache||new Map();for(var k in d){if(Object.prototype.hasOwnProperty.call(d,k))window.__sgQuickViewCache.set(String(k),d[k]);}})(@json($qvSearchPayloads));
</script>
@endif
@endsection
