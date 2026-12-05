@php
    $filter_brand = !empty(request('brand')) ? explode(',', (string) request('brand')) : [];
    $selectedCampus = request('campus');
    $defaultCatSlug = $heroParentCat->category_slug;
    $defaultSubcatSlug = $defaultSubcatSlug ?? '';
@endphp

{{-- Sleek Category / Subcategory Hero Header --}}
<section class="sg-shop-hero">
    <div class="container">
        <div class="sg-shop-hero-card">
            <div class="sg-shop-hero-top">
                <nav class="sg-shop-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}"><i class="fi-rs-home"></i> Home</a>
                    <span class="sg-bc-sep">/</span>
                    @if(!empty($breadsubcat))
                        <a href="{{ url('product/category/' . $heroParentCat->id . '/' . $heroParentCat->category_slug) }}">{{ $heroParentCat->category_name }}</a>
                        <span class="sg-bc-sep">/</span>
                        <span class="sg-bc-current">{{ $breadsubcat->subcategory_name }}</span>
                    @else
                        <span class="sg-bc-current">{{ $heroParentCat->category_name }}</span>
                    @endif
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
                    <h1 class="sg-shop-hero-title">{{ $heroTitle }}</h1>
                    <p class="sg-shop-hero-sub">{{ $heroSubtitle }}</p>
                </div>
            </div>

            {{-- 1-Click Quick Subcategory Pills --}}
            <div class="sg-quick-pills" role="navigation" aria-label="Quick subcategory filter">
                <button type="button"
                        class="sg-quick-pill {{ empty($activeSubcats) ? 'is-active' : '' }}"
                        data-quick-subcat="">
                    <span>{{ $allPillLabel }}</span>
                    <span class="sg-quick-pill-count">{{ $parentProductCount }}</span>
                </button>
                @foreach($subcategories as $subcat)
                    @if(($subcat->products_count ?? 0) > 0)
                        @php
                            $isSubActive = in_array($subcat->subcategory_slug, $activeSubcats, true);
                        @endphp
                        <button type="button"
                                class="sg-quick-pill {{ $isSubActive ? 'is-active' : '' }}"
                                data-quick-subcat="{{ $subcat->subcategory_slug }}">
                            <span>{{ $subcat->subcategory_name }}</span>
                            <span class="sg-quick-pill-count">{{ $subcat->products_count }}</span>
                        </button>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Main Catalog Layout --}}
<div class="container sg-shop-layout mb-50">
    {{-- Mobile Filter Trigger --}}
    <div class="d-block d-lg-none mb-3">
        <div class="dropdown">
            <button type="button" class="sg-mobile-filter-btn dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                <i class="fi fi-br-settings-sliders"></i>
                <span>Filters</span>
            </button>
            <div class="dropdown-menu sg-mobile-filter-menu">
                <div class="sg-filter-heading">Category &amp; Subcategories</div>
                <div class="sg-filter-list mb-3">
                    <label class="sg-check-row">
                        <input class="filter-input" type="checkbox" name="category[]"
                               id="catCheckMobile{{ $heroParentCat->id }}"
                               value="{{ $heroParentCat->category_slug }}"
                               {{ in_array($heroParentCat->category_slug, $filter_category, true) ? 'checked' : '' }} />
                        <span class="sg-check-box"></span>
                        <span class="sg-check-text" style="font-weight: 700;">{{ $heroParentCat->category_name }}</span>
                        <span class="sg-check-count">{{ $parentProductCount }}</span>
                    </label>
                    @if($subcategories->where('products_count', '>', 0)->isNotEmpty())
                        <div class="sg-subcat-list">
                            @foreach($subcategories as $subcat)
                                @if(($subcat->products_count ?? 0) > 0)
                                    <label class="sg-check-row">
                                        <input class="filter-input subcategory-filter-input" type="checkbox" name="subcategory[]"
                                               id="subCheckMobile{{ $subcat->id }}"
                                               value="{{ $subcat->subcategory_slug }}"
                                               {{ in_array($subcat->subcategory_slug, $activeSubcats, true) ? 'checked' : '' }} />
                                        <span class="sg-check-box"></span>
                                        <span class="sg-check-text">{{ $subcat->subcategory_name }}</span>
                                        <span class="sg-check-count">{{ $subcat->products_count }}</span>
                                    </label>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>

                @if($brands->isNotEmpty())
                    <div class="sg-filter-heading">Brands</div>
                    <div class="sg-filter-list mb-3">
                        @foreach($brands as $brand)
                            <label class="sg-check-row">
                                <input class="filter-input" type="checkbox" name="brand[]"
                                       id="brandCheckMobile{{ $brand->id }}"
                                       value="{{ $brand->brand_slug }}"
                                       {{ in_array($brand->brand_slug, $filter_brand, true) ? 'checked' : '' }} />
                                <span class="sg-check-box"></span>
                                <span class="sg-check-text">{{ $brand->brand_name }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif

                <button type="button" class="sg-sidebar-reset-btn" onclick="resetFilters()">
                    <i class="fi fi-rs-refresh"></i> Reset Filters
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4 flex-row-reverse">
        {{-- Product Grid Column --}}
        <div class="col-lg-9" id="shop-product-container">
            @include('front.product.shop_grid_partial')
        </div>

        {{-- Sidebar Column --}}
        <aside class="col-lg-3 primary-sidebar sticky-sidebar d-none d-lg-block">
            {{-- Category & Subcategory Filter Card --}}
            <div class="sg-filter-card mb-20">
                <div class="sg-filter-card-header collapsible-widget-title">
                    <span class="sg-filter-card-title">Category</span>
                    <i class="fi-rs-angle-down toggle-icon"></i>
                </div>
                <div class="collapsible-widget-content">
                    <div class="sg-filter-list">
                        <label class="sg-check-row">
                            <input class="filter-input" type="checkbox" name="category[]"
                                   id="catCheck{{ $heroParentCat->id }}"
                                   value="{{ $heroParentCat->category_slug }}"
                                   {{ in_array($heroParentCat->category_slug, $filter_category, true) ? 'checked' : '' }} />
                            <span class="sg-check-box"></span>
                            <span class="sg-check-text" style="font-weight: 700;">{{ $heroParentCat->category_name }}</span>
                            <span class="sg-check-count">{{ $parentProductCount }}</span>
                        </label>

                        @if($subcategories->where('products_count', '>', 0)->isNotEmpty())
                            <div class="sg-subcat-list">
                                @foreach($subcategories as $subcat)
                                    @if(($subcat->products_count ?? 0) > 0)
                                        <label class="sg-check-row">
                                            <input class="filter-input subcategory-filter-input" type="checkbox" name="subcategory[]"
                                                   id="subCheck{{ $subcat->id }}"
                                                   value="{{ $subcat->subcategory_slug }}"
                                                   {{ in_array($subcat->subcategory_slug, $activeSubcats, true) ? 'checked' : '' }} />
                                            <span class="sg-check-box"></span>
                                            <span class="sg-check-text">{{ $subcat->subcategory_name }}</span>
                                            <span class="sg-check-count">{{ $subcat->products_count }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        @endif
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
            var defaultCatSlug = @json($defaultCatSlug);
            var defaultSubcatSlug = @json($defaultSubcatSlug);

            function syncQuickPills() {
                var selectedSubs = [];
                $('input[name="subcategory[]"]:checked').each(function () {
                    var v = $(this).val();
                    if (selectedSubs.indexOf(v) === -1) selectedSubs.push(v);
                });

                $('.sg-quick-pill').removeClass('is-active');
                if (selectedSubs.length === 0) {
                    $('.sg-quick-pill[data-quick-subcat=""]').addClass('is-active');
                } else {
                    selectedSubs.forEach(function (slug) {
                        $('.sg-quick-pill[data-quick-subcat="' + slug + '"]').addClass('is-active');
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

                var subcategories = [];
                $('input[name="subcategory[]"]:checked').each(function () {
                    var val = $(this).val();
                    if (subcategories.indexOf(val) === -1) subcategories.push(val);
                });

                var brands = [];
                $('input[name="brand[]"]:checked').each(function () {
                    var val = $(this).val();
                    if (brands.indexOf(val) === -1) brands.push(val);
                });

                var sort = $('#shop-sort-select').val() || 'latest';

                var params = {};
                if (categories.length > 0) params.category = categories.join(',');
                if (subcategories.length > 0) params.subcategory = subcategories.join(',');
                if (brands.length > 0) params.brand = brands.join(',');
                if (sort && sort !== 'latest') params.sort = sort;
                if (page > 1) params.page = page;

                syncQuickPills();

                $.ajax({
                    url: window.location.pathname,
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
                        var newUrl = window.location.pathname + (queryString ? '?' + queryString : '');
                        history.pushState(null, '', newUrl);
                    },
                    error: function () {
                        $container.find('.shop-overlay-loader').remove();
                    }
                });
            };

            window.resetFilters = function () {
                $('.filter-input').prop('checked', false);
                if (defaultCatSlug) {
                    $('input[name="category[]"][value="' + defaultCatSlug + '"]').prop('checked', true);
                }
                if (defaultSubcatSlug) {
                    $('input[name="subcategory[]"][value="' + defaultSubcatSlug + '"]').prop('checked', true);
                }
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
                var slug = $(this).data('quick-subcat');
                $('input[name="subcategory[]"]').prop('checked', false);
                if (defaultCatSlug) {
                    $('input[name="category[]"][value="' + defaultCatSlug + '"]').prop('checked', true);
                }
                if (slug) {
                    $('input[name="subcategory[]"][value="' + slug + '"]').prop('checked', true);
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
