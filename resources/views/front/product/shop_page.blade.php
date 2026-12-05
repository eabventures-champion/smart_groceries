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

@include('front.product.shop_styles')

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
