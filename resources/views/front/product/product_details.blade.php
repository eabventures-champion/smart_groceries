@extends('front.master')
@section('content')
@section('title')
    {{ $product->product_name }} — Smart Groceries & Delivery
@endsection

@php
    $sellingPrice = (float) $product->selling_price;
    $discountPct = $product->discount_price !== null ? (float) $product->discount_price : 0;
    $hasDiscount = $discountPct > 0;
    $new_price = $hasDiscount ? ((100 - $discountPct) / 100) * $sellingPrice : $sellingPrice;

    $valid_colors = [];
    if (!empty($product->product_color)) {
        foreach (explode(',', $product->product_color) as $c) {
            $trimmed_c = trim($c);
            if ($trimmed_c !== '' && strtolower($trimmed_c) !== 'none' && strtolower($trimmed_c) !== 'color or type') {
                $valid_colors[] = $trimmed_c;
            }
        }
    }

    $tagsList = !empty($product->product_tags)
        ? array_values(array_filter(array_map('trim', explode(',', $product->product_tags))))
        : [];
@endphp

{{-- Breadcrumb Bar --}}
<div class="sg-pd-breadcrumb-bar">
    <div class="container">
        <div class="sg-pd-bc-inner">
            <nav class="sg-pd-bc" aria-label="Breadcrumb">
                <a href="{{ url('/') }}"><i class="fi-rs-home"></i> Home</a>
                <span class="sg-pd-bc-sep">/</span>
                @if($product->category)
                    <a href="{{ url('product/category/' . $cat_id . '/' . $product->category->category_slug) }}">
                        {{ $product->category->category_name }}
                    </a>
                    <span class="sg-pd-bc-sep">/</span>
                @endif
                @if($product->subcategory)
                    <a href="{{ url('product/subcategory/' . $product->subcategory->id . '/' . $product->subcategory->subcategory_slug) }}">
                        {{ $product->subcategory->subcategory_name }}
                    </a>
                    <span class="sg-pd-bc-sep">/</span>
                @endif
                <span class="sg-pd-bc-current">{{ $product->product_name }}</span>
            </nav>
            <a href="{{ route('shop.page') }}" class="sg-pd-back-link d-none d-md-inline-flex">
                &larr; Back to Shop
            </a>
        </div>
    </div>
</div>

<div class="container sg-pd-container mb-50">
    {{-- Main Product Hero Card --}}
    <div class="sg-pd-card">
        <div class="row g-4 align-items-start">
            {{-- Left Column: Image Gallery --}}
            <div class="col-lg-5 col-md-5 col-12">
                <div class="detail-gallery sg-pd-gallery">
                    <div class="sg-pd-gallery-stage">
                        @if($hasDiscount)
                            <span class="sg-pd-discount-ribbon">-{{ round($discountPct) }}% OFF</span>
                        @endif
                        <div class="product-image-slider">
                            @if($multiImage->isEmpty())
                                <figure class="sg-pd-figure">
                                    <span class="sg-pd-figure-inner">
                                        <img src="{{ asset($product->product_thumbnail) }}" alt="{{ $product->product_name }}" />
                                    </span>
                                </figure>
                            @else
                                @foreach($multiImage as $img)
                                    <figure class="sg-pd-figure">
                                        <span class="sg-pd-figure-inner">
                                            <img src="{{ asset($img->photo_name) }}" alt="{{ $product->product_name }}" />
                                        </span>
                                    </figure>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    @if($multiImage->count() > 1)
                        <div class="slider-nav-thumbnails sg-pd-thumbs">
                            @foreach($multiImage as $img)
                                <div><img src="{{ asset($img->photo_name) }}" alt="{{ $product->product_name }}" /></div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column: Product Summary & Controls --}}
            <div class="col-lg-7 col-md-7 col-12">
                <div class="detail-info sg-pd-info">
                    {{-- Top Meta & Stock Badges --}}
                    <div class="sg-pd-top-row">
                        <div class="sg-pd-brand-pills">
                            @if($product->category)
                                <a href="{{ url('product/category/' . $cat_id . '/' . $product->category->category_slug) }}" class="sg-pd-cat-pill">
                                    {{ $product->category->category_name }}
                                </a>
                            @endif
                            @if($product->brand)
                                <span class="sg-pd-brand-pill">{{ $product->brand->brand_name }}</span>
                            @endif
                        </div>

                        @if($total_stock > 0)
                            <span class="stock-status in-stock sg-pd-stock sg-pd-stock--in">
                                <span class="sg-pd-stock-dot"></span>
                                <span>In Stock</span>
                                <span class="total-qty-stock sg-pd-stock-qty">({{ $total_stock }} available)</span>
                            </span>
                        @else
                            <span class="stock-status out-stock sg-pd-stock sg-pd-stock--out">
                                <span class="sg-pd-stock-dot"></span>
                                <span>Out of Stock</span>
                            </span>
                        @endif
                    </div>

                    {{-- Product Title --}}
                    <div class="sg-pd-title-wrap">
                        <h1 class="title-detail sg-pd-title" id="dpname">{{ $product->product_name }}</h1>
                        <div class="qty-stock sg-pd-selected-stock"></div>
                    </div>

                    @if(!empty($product->short_descp))
                        <p class="sg-pd-short-desc">{{ $product->short_descp }}</p>
                    @endif

                    {{-- Price Banner --}}
                    <div class="product-price-cover sg-pd-price-box">
                        <span class="get_attribute_price">
                            @if(!$hasDiscount)
                                <div class="product-price sg-pd-price-row">
                                    <span class="current-price sg-pd-current-price" id="detail-current-price" data-base-price="{{ $sellingPrice }}">
                                        Gh {{ number_format($sellingPrice, 2) }}
                                    </span>
                                </div>
                            @else
                                <div class="product-price sg-pd-price-row">
                                    <span class="current-price sg-pd-current-price" id="detail-current-price" data-base-price="{{ $new_price }}">
                                        Gh {{ number_format($new_price, 2) }}
                                    </span>
                                    <span class="old-price sg-pd-old-price" id="detail-old-price" data-base-price="{{ $sellingPrice }}">
                                        Gh {{ number_format($sellingPrice, 2) }}
                                    </span>
                                    <span class="save-price sg-pd-save-badge">Save {{ round($discountPct) }}%</span>
                                </div>
                            @endif
                        </span>
                        @if($total_stock <= 0)
                            <div class="sg-pd-out-call">Call for restock: <strong>0548795583 / 0555700931</strong></div>
                        @endif
                    </div>

                    {{-- Variant & Size Selectors --}}
                    <div class="sg-pd-selectors">
                        <div class="sg-pd-field">
                            <label for="getPrice" class="sg-pd-label">Size / Pack</label>
                            <select name="size" id="getPrice" product-id="{{ $product['id'] }}"
                                    class="sg-pd-select dsize"
                                    @if($total_stock <= 0) disabled @endif>
                                <option selected disabled>-- Select size --</option>
                                @foreach($product['attributes'] as $attribute)
                                    <option value="{{ $attribute['size'] }}">{{ $attribute['size'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if(count($valid_colors) > 0)
                            <div class="sg-pd-field">
                                <label for="dcolor" class="sg-pd-label">Variant</label>
                                <select id="dcolor" class="sg-pd-select" @if($total_stock <= 0) disabled @endif>
                                    <option selected disabled>-- Select variant --</option>
                                    @foreach($valid_colors as $color)
                                        <option value="{{ $color }}">{{ ucwords($color) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>

                    {{-- Quantity & Primary Action Row --}}
                    <div class="sg-pd-actions-row">
                        <div class="detail-qty sg-pd-qty" @if($total_stock <= 0) style="opacity: 0.5; pointer-events: none;" @endif>
                            <a href="#" class="qty-down" aria-label="Decrease quantity">-</a>
                            <input type="text"
                                   name="quantity"
                                   id="dqty"
                                   class="qty-val"
                                   value="{{ $total_stock > 0 ? 1 : 0 }}"
                                   min="{{ $total_stock > 0 ? 1 : 0 }}"
                                   max="{{ $total_stock }}"
                                   data-stock="{{ $total_stock }}"
                                   @if($total_stock <= 0) disabled readonly @endif>
                            <a href="#" class="qty-up" aria-label="Increase quantity">+</a>
                        </div>

                        <input type="hidden" id="dproduct_id" value="{{ $product->id }}">
                        <input type="hidden" id="vproduct_id" value="{{ $product->vendor_id }}">

                        <button type="button"
                                class="button button-add-to-cart sg-pd-add-btn"
                                onclick="addToCartDetails()"
                                @if($total_stock <= 0) disabled @endif>
                            <i class="fi-rs-shopping-cart"></i>
                            <span>{{ $total_stock > 0 ? 'Add to Cart' : 'Out of Stock' }}</span>
                        </button>

                        <a href="javascript:;"
                           aria-label="Add To Wishlist"
                           title="Add to Wishlist"
                           class="action-btn sg-pd-wish-btn"
                           id="{{ $product->id }}"
                           onclick="addToWishList(this.id)">
                            <i class="fi-rs-heart"></i>
                        </a>
                    </div>

                    {{-- Student-Friendly Trust Strip --}}
                    <div class="sg-pd-trust-strip">
                        <div class="sg-pd-trust-item">
                            <span class="sg-pd-trust-icon">⚡</span>
                            <span>Fast Campus Delivery</span>
                        </div>
                        <div class="sg-pd-trust-item">
                            <span class="sg-pd-trust-icon">🛡️</span>
                            <span>Fresh &amp; Verified Stock</span>
                        </div>
                        <div class="sg-pd-trust-item">
                            <span class="sg-pd-trust-icon">💳</span>
                            <span>Easy MoMo &amp; Card Pay</span>
                        </div>
                    </div>

                    {{-- Structured Product Metadata --}}
                    <div class="sg-pd-meta-grid">
                        @if($product->product_code)
                            <div class="sg-pd-meta-chip">
                                <span class="sg-pd-meta-key">Code:</span>
                                <span class="sg-pd-meta-val">{{ $product->product_code }}</span>
                            </div>
                        @endif
                        @if($product->subcategory)
                            <div class="sg-pd-meta-chip">
                                <span class="sg-pd-meta-key">Subcategory:</span>
                                <span class="sg-pd-meta-val">{{ $product->subcategory->subcategory_name }}</span>
                            </div>
                        @endif
                        @if(!empty($tagsList))
                            <div class="sg-pd-meta-chip">
                                <span class="sg-pd-meta-key">Tags:</span>
                                <span class="sg-pd-meta-val">{{ implode(', ', array_slice($tagsList, 0, 3)) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Product Description Card --}}
    @if(!empty(trim(strip_tags((string) $product->long_descp))))
        <div class="sg-pd-desc-card mt-30">
            <div class="sg-pd-desc-header">
                <span class="sg-pd-desc-tab">Product Description</span>
            </div>
            <div class="sg-pd-desc-body entry-main-content">
                {!! $product->long_descp !!}
            </div>
        </div>
    @endif

    {{-- Related Products --}}
    @if($relatedProduct && $relatedProduct->isNotEmpty())
        <section class="sg-pd-related mt-40">
            <div class="sg-pd-related-header">
                <div>
                    <h2 class="sg-pd-related-title">You May Also Like</h2>
                    <p class="sg-pd-related-sub">More items from {{ optional($product->category)->category_name ?? 'our catalog' }}</p>
                </div>
                <a href="{{ route('shop.page') }}" class="sg-pd-related-all">View All Shop &rarr;</a>
            </div>

            <div class="row g-3 sg-rel-grid">
                @foreach($relatedProduct as $rel)
                    @php
                        $relSell = (float) $rel->selling_price;
                        $relDisc = $rel->discount_price !== null ? (float) $rel->discount_price : 0;
                        $relHasDisc = $relDisc > 0;
                        $relFinal = $relHasDisc ? ((100 - $relDisc) / 100) * $relSell : $relSell;
                        $relUrl = url('product/details/' . $rel->id . '/' . $rel->product_slug);
                        $relCatName = optional($rel->category)->category_name;
                    @endphp
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="sg-rel-card">
                            <div class="sg-rel-media">
                                @if($relHasDisc)
                                    <span class="sg-rel-badge">-{{ round($relDisc) }}%</span>
                                @endif
                                @if($relCatName)
                                    <span class="sg-rel-cat">{{ $relCatName }}</span>
                                @endif
                                <div class="sg-rel-actions">
                                    <button type="button" class="sg-rel-icon-btn" title="Add to Wishlist" aria-label="Add to Wishlist" onclick="addToWishList('{{ $rel->id }}')">
                                        <i class="fi-rs-heart"></i>
                                    </button>
                                    <button type="button" class="sg-rel-icon-btn" title="Quick View" aria-label="Quick View" data-bs-toggle="modal" data-bs-target="#quickViewModal" onclick="productView('{{ $rel->id }}')">
                                        <i class="fi-rs-eye"></i>
                                    </button>
                                </div>
                                <a href="{{ $relUrl }}" class="sg-rel-img-link">
                                    <img src="{{ asset($rel->product_thumbnail) }}" alt="{{ $rel->product_name }}" loading="lazy" />
                                </a>
                            </div>
                            <div class="sg-rel-body">
                                <h3 class="sg-rel-title"><a href="{{ $relUrl }}">{{ $rel->product_name }}</a></h3>
                                <div class="sg-rel-footer">
                                    <div class="sg-rel-prices">
                                        <span class="sg-rel-price">Gh {{ number_format($relFinal, 2) }}</span>
                                        @if($relHasDisc)
                                            <span class="sg-rel-old">Gh {{ number_format($relSell, 2) }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ $relUrl }}" class="sg-rel-add"><i class="fi-rs-shopping-cart"></i><span>Add</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        @php
            $qvRelPayloads = \App\Models\Product::quickViewPayloadsForIds($relatedProduct->pluck('id')->all());
        @endphp
        @if(!empty($qvRelPayloads))
        <script>
        (function(d){window.__sgQuickViewCache=window.__sgQuickViewCache||new Map();for(var k in d){if(Object.prototype.hasOwnProperty.call(d,k))window.__sgQuickViewCache.set(String(k),d[k]);}})(@json($qvRelPayloads));
        </script>
        @endif
    @endif
</div>

<style>
    /* Breadcrumb Bar */
    .sg-pd-breadcrumb-bar {
        background: #f8fafc;
        border-bottom: 1px solid #eef2f6;
        padding: 12px 0;
        margin-bottom: 22px;
    }

    .sg-pd-bc-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .sg-pd-bc {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }

    .sg-pd-bc a {
        color: #3bb77e;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .sg-pd-bc a:hover {
        color: #15803d;
    }

    .sg-pd-bc-sep {
        color: #cbd5e1;
    }

    .sg-pd-bc-current {
        color: #253d4e;
    }

    .sg-pd-back-link {
        font-size: 13px;
        font-weight: 700;
        color: #475569 !important;
        text-decoration: none !important;
        padding: 5px 12px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        transition: all 0.16s ease;
    }

    .sg-pd-back-link:hover {
        border-color: #3bb77e;
        color: #15803d !important;
        background: #f0fdf4;
    }

    /* Main Product Card */
    .sg-pd-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 22px;
        padding: 28px 32px;
        box-shadow: 0 14px 40px -18px rgba(15, 23, 42, 0.12);
    }

    /* Gallery */
    .sg-pd-gallery-stage {
        position: relative;
        background: #f8fafc;
        border: 1px solid #eef2f6;
        border-radius: 18px;
        overflow: hidden;
        padding: 18px;
    }

    .sg-pd-discount-ribbon {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 3;
        padding: 5px 11px;
        border-radius: 999px;
        background: #ef4444;
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .sg-pd-gallery .product-image-slider {
        background: transparent !important;
        border: none !important;
        margin: 0 !important;
        max-width: 100% !important;
        width: 100% !important;
    }

    .sg-pd-figure {
        margin: 0 !important;
        padding: 0 !important;
        background: transparent !important;
    }

    .sg-pd-figure-inner {
        height: 320px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sg-pd-figure img {
        max-height: 290px !important;
        max-width: 100% !important;
        width: auto !important;
        height: auto !important;
        object-fit: contain;
        margin: 0 auto;
        display: block;
    }

    .sg-pd-thumbs {
        margin-top: 12px !important;
        padding: 0 !important;
    }

    /* Reset Slick internal wrappers so they don't render nested boxes */
    .sg-pd-thumbs .slick-list,
    .sg-pd-thumbs .slick-track {
        border: none !important;
        background: transparent !important;
        padding: 0 !important;
        margin: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }

    .sg-pd-thumbs .slick-track {
        display: flex !important;
        align-items: center;
        gap: 8px;
    }

    .sg-pd-thumbs .slick-slide {
        border-radius: 12px !important;
        overflow: hidden;
        border: 2px solid #e2e8f0 !important;
        background: #ffffff !important;
        padding: 5px !important;
        margin: 0 !important;
        cursor: pointer;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.16s ease;
    }

    .sg-pd-thumbs .slick-slide > div {
        border: none !important;
        background: transparent !important;
        padding: 0 !important;
        border-radius: 0 !important;
    }

    .sg-pd-thumbs .slick-slide.slick-current {
        border-color: #3bb77e !important;
        box-shadow: 0 4px 12px rgba(59, 183, 126, 0.2) !important;
    }

    .sg-pd-thumbs img {
        height: 56px !important;
        width: 100% !important;
        object-fit: contain;
        display: block;
        border-radius: 7px;
    }

    /* Product Info Column */
    .sg-pd-info {
        padding: 0 4px;
    }

    .sg-pd-top-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }

    .sg-pd-brand-pills {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .sg-pd-cat-pill,
    .sg-pd-brand-pill {
        font-size: 11.5px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        text-decoration: none !important;
    }

    .sg-pd-cat-pill {
        background: #f0fdf4;
        color: #15803d !important;
        border: 1px solid #dcfce7;
    }

    .sg-pd-brand-pill {
        background: #f1f5f9;
        color: #475569;
    }

    .sg-pd-stock {
        display: inline-flex !important;
        align-items: center;
        gap: 6px;
        padding: 5px 12px !important;
        border-radius: 999px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        margin: 0 !important;
        height: auto !important;
    }

    .sg-pd-stock--in {
        background: #ecfdf5 !important;
        color: #15803d !important;
        border: 1px solid #bbf7d0;
    }

    .sg-pd-stock--out {
        background: #fef2f2 !important;
        color: #b91c1c !important;
        border: 1px solid #fecaca;
    }

    .sg-pd-stock-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .sg-pd-stock-qty {
        font-weight: 600;
        opacity: 0.85;
    }

    .sg-pd-title-wrap {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 6px;
    }

    .sg-pd-title {
        font-size: 28px !important;
        font-weight: 800 !important;
        color: #253d4e !important;
        margin: 0 !important;
        line-height: 1.2 !important;
        letter-spacing: -0.02em;
    }

    .sg-pd-selected-stock:empty {
        display: none;
    }

    .sg-pd-short-desc {
        font-size: 14.5px;
        color: #64748b;
        line-height: 1.55;
        margin: 0 0 16px 0;
    }

    /* Price Box */
    .sg-pd-price-box {
        background: linear-gradient(135deg, #f0fdf4 0%, #f8fafc 100%);
        border: 1px solid #dcfce7;
        border-radius: 16px;
        padding: 14px 20px;
        margin-bottom: 18px;
    }

    .sg-pd-price-row {
        display: flex !important;
        align-items: baseline;
        flex-wrap: wrap;
        gap: 12px;
        margin: 0 !important;
    }

    .sg-pd-current-price {
        font-size: 32px !important;
        font-weight: 800 !important;
        color: #3bb77e !important;
        line-height: 1 !important;
    }

    .sg-pd-old-price {
        font-size: 17px !important;
        color: #94a3b8 !important;
        text-decoration: line-through;
        font-weight: 600;
    }

    .sg-pd-save-badge {
        padding: 4px 10px;
        border-radius: 999px;
        background: #ef4444;
        color: #ffffff !important;
        font-size: 11.5px;
        font-weight: 800;
    }

    .sg-pd-out-call {
        margin-top: 8px;
        font-size: 12.5px;
        color: #b91c1c;
    }

    /* Selectors */
    .sg-pd-selectors {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .sg-pd-label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 6px;
    }

    .sg-pd-select {
        width: 100%;
        height: 44px;
        padding: 0 36px 0 14px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background-color: #f8fafc;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23253D4E' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 14px;
        appearance: none;
        -webkit-appearance: none;
        font-size: 14px;
        font-weight: 600;
        color: #253d4e;
        cursor: pointer;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
    }

    .sg-pd-select:hover,
    .sg-pd-select:focus {
        background-color: #ffffff;
        border-color: #3bb77e;
        box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.16);
        outline: none;
    }

    .sg-pd-select:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    /* Actions Row */
    .sg-pd-actions-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .sg-pd-qty.detail-qty {
        max-width: 132px !important;
        width: 132px !important;
        height: 48px !important;
        margin: 0 !important;
        flex-shrink: 0;
    }

    .sg-pd-add-btn.button-add-to-cart {
        flex: 1 1 180px;
        height: 48px !important;
        padding: 0 26px !important;
        border: none !important;
        border-radius: 999px !important;
        background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
        color: #ffffff !important;
        font-size: 15px !important;
        font-weight: 700 !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(59, 183, 126, 0.3) !important;
        transition: filter 0.16s ease, transform 0.16s ease, box-shadow 0.16s ease !important;
    }

    .sg-pd-add-btn.button-add-to-cart:hover:not(:disabled) {
        filter: brightness(1.06);
        transform: translateY(-1px);
        box-shadow: 0 10px 24px rgba(59, 183, 126, 0.42) !important;
    }

    .sg-pd-add-btn.button-add-to-cart:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .sg-pd-wish-btn.action-btn {
        width: 48px !important;
        height: 48px !important;
        border-radius: 50% !important;
        border: 1.5px solid #e2e8f0 !important;
        background: #ffffff !important;
        color: #253d4e !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        font-size: 18px !important;
        flex-shrink: 0;
        transition: all 0.16s ease !important;
    }

    .sg-pd-wish-btn.action-btn:hover {
        background: #fef2f2 !important;
        border-color: #fca5a5 !important;
        color: #ef4444 !important;
        transform: translateY(-1px);
    }

    /* Trust Strip */
    .sg-pd-trust-strip {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        padding: 12px 14px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #eef2f6;
        margin-bottom: 14px;
    }

    .sg-pd-trust-item {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
    }

    .sg-pd-trust-icon {
        font-size: 15px;
        flex-shrink: 0;
    }

    /* Metadata Chips */
    .sg-pd-meta-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .sg-pd-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 11px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #eef2f6;
        font-size: 12px;
    }

    .sg-pd-meta-key {
        color: #64748b;
        font-weight: 600;
    }

    .sg-pd-meta-val {
        color: #253d4e;
        font-weight: 700;
    }

    /* Description Card */
    .sg-pd-desc-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 20px;
        padding: 24px 28px;
        box-shadow: 0 8px 24px -12px rgba(15, 23, 42, 0.08);
    }

    .sg-pd-desc-header {
        border-bottom: 1px solid #eef2f6;
        padding-bottom: 12px;
        margin-bottom: 16px;
    }

    .sg-pd-desc-tab {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 999px;
        background: #f0fdf4;
        color: #15803d;
        font-size: 13px;
        font-weight: 700;
    }

    .sg-pd-desc-body {
        font-size: 14.5px;
        line-height: 1.7;
        color: #475569;
    }

    /* Related Products */
    .sg-pd-related-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .sg-pd-related-title {
        font-size: 22px !important;
        font-weight: 800 !important;
        color: #253d4e !important;
        margin: 0 !important;
    }

    .sg-pd-related-sub {
        font-size: 13px;
        color: #64748b;
        margin: 3px 0 0 0;
    }

    .sg-pd-related-all {
        font-size: 13px;
        font-weight: 700;
        color: #3bb77e !important;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .sg-rel-grid {
        display: grid !important;
        grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        gap: 14px !important;
        margin: 0 !important;
    }
    .sg-rel-grid > div {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    @media (max-width: 991px) {
        .sg-rel-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        }
    }
    @media (max-width: 767px) {
        .sg-rel-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 10px !important;
        }
    }

    .sg-rel-card {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 16px;
        padding: 11px;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .sg-rel-card:hover {
        transform: translateY(-4px);
        border-color: #86efac;
        box-shadow: 0 16px 34px -12px rgba(15, 23, 42, 0.14);
    }

    .sg-rel-media {
        position: relative;
        height: 155px;
        border-radius: 13px;
        background: #f8fafc;
        overflow: hidden;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sg-rel-img-link {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 14px 16px;
    }

    .sg-rel-img-link img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.28s ease;
    }

    .sg-rel-card:hover .sg-rel-img-link img {
        transform: scale(1.07);
    }

    .sg-rel-badge {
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

    .sg-rel-actions {
        position: absolute;
        top: auto;
        bottom: 8px;
        left: 8px;
        right: 8px;
        z-index: 2;
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        gap: 0;
        opacity: 1;
        transform: none;
        pointer-events: none;
    }

    .sg-rel-icon-btn {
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
        pointer-events: auto;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.1);
        transition: all 0.15s ease;
    }

    .sg-rel-icon-btn:hover {
        background: #3bb77e !important;
        border-color: #3bb77e !important;
        color: #ffffff !important;
    }

    .sg-rel-body {
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .sg-rel-cat {
        position: absolute;
        top: 8px;
        right: 8px;
        z-index: 2;
        max-width: calc(100% - 68px);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 10.5px;
        font-weight: 700;
        line-height: 1.2;
        color: #334155;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(4px);
        border: 1px solid #e2e8f0;
        padding: 3px 8px;
        border-radius: 999px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        pointer-events: none;
    }

    .sg-rel-title {
        font-size: 14.5px !important;
        font-weight: 700 !important;
        line-height: 1.35 !important;
        text-align: center;
        margin: 0 0 12px 0 !important;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .sg-rel-title a {
        color: #253d4e !important;
        text-decoration: none;
    }

    .sg-rel-title a:hover {
        color: #3bb77e !important;
    }

    .sg-rel-footer {
        margin-top: auto;
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        justify-content: space-between;
        gap: 8px;
        padding-top: 8px;
        border-top: 1px dashed #e2e8f0;
    }

    .sg-rel-prices {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        line-height: 1.15;
    }

    .sg-rel-price {
        font-size: 15.5px;
        font-weight: 800;
        color: #3bb77e;
        line-height: 1.15;
        white-space: nowrap;
    }

    .sg-rel-old {
        font-size: 11.5px;
        font-weight: 600;
        color: #94a3b8;
        text-decoration: line-through;
        white-space: nowrap;
    }

    .sg-rel-add {
        display: inline-flex !important;
        align-items: center;
        gap: 5px;
        padding: 7px 13px;
        border-radius: 10px;
        background: #ecfdf5;
        color: #15803d !important;
        font-size: 12.5px;
        font-weight: 700;
        line-height: 1;
        flex-shrink: 0;
        white-space: nowrap;
        text-decoration: none !important;
        transition: all 0.16s ease;
    }

    .sg-rel-add i {
        line-height: 1;
        display: inline-flex;
        align-items: center;
    }

    .sg-rel-add:hover {
        background: #3bb77e;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    /* Prevent stacked gallery slides flashing before Slick initializes */
    .product-image-slider:not(.slick-initialized) .sg-pd-figure:not(:first-child) {
        display: none !important;
    }

    /* Mobile Optimizations (<= 767px) */
    @media (max-width: 767px) {
        .sg-pd-breadcrumb-bar {
            padding: 8px 0;
            margin-bottom: 12px;
        }
        .sg-pd-bc {
            font-size: 12px;
            gap: 5px;
            flex-wrap: nowrap;
            overflow-x: auto;
            white-space: nowrap;
            scrollbar-width: none;
        }
        .sg-pd-bc::-webkit-scrollbar {
            display: none;
        }
        .sg-pd-back-link {
            font-size: 11.5px;
            padding: 4px 10px;
            flex-shrink: 0;
        }
        .sg-pd-card {
            padding: 14px 14px 18px;
            border-radius: 16px;
        }
        .sg-pd-gallery-stage {
            padding: 12px;
            border-radius: 16px;
            background: linear-gradient(145deg, #f8fafc 0%, #f0fdf4 100%);
            border: 1px solid #e6f4ec;
            text-align: center;
        }
        .detail-gallery .product-image-slider,
        .sg-pd-gallery .product-image-slider {
            max-width: 100% !important;
            width: 100% !important;
            margin: 0 auto !important;
            border: none !important;
            background: transparent !important;
        }
        .sg-pd-gallery .product-image-slider .slick-list {
            background: transparent !important;
            border-radius: 12px !important;
            margin: 0 auto !important;
            width: 100% !important;
        }
        .sg-pd-figure-inner {
            height: 155px !important;
            width: 100%;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            background: transparent !important;
        }
        .sg-pd-figure img {
            max-height: 138px !important;
            max-width: 138px !important;
            width: auto !important;
            height: auto !important;
            margin: 0 auto !important;
            display: block !important;
            border-radius: 12px;
            filter: drop-shadow(0 6px 14px rgba(15, 23, 42, 0.08));
        }
        .sg-pd-thumbs {
            margin-top: 10px !important;
            width: 100% !important;
            text-align: center !important;
        }
        .sg-pd-thumbs .slick-list {
            display: flex !important;
            justify-content: center !important;
            margin: 0 auto !important;
        }
        .sg-pd-thumbs .slick-track {
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 10px !important;
            width: auto !important;
            margin: 0 auto !important;
            transform: none !important;
        }
        .sg-pd-thumbs .slick-slide {
            float: none !important;
            width: 54px !important;
            height: 54px !important;
            flex: 0 0 54px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 4px !important;
            border-radius: 12px !important;
        }
        .sg-pd-thumbs img {
            height: 42px !important;
            width: 42px !important;
            margin: 0 auto !important;
        }
        .sg-pd-top-meta {
            gap: 6px;
            margin-bottom: 8px;
        }
        .sg-pd-cat-pill,
        .sg-pd-brand-pill,
        .sg-pd-stock-pill {
            font-size: 11px !important;
            padding: 3px 9px !important;
        }
        .sg-pd-title {
            font-size: 20px !important;
            line-height: 1.25 !important;
            margin-bottom: 4px !important;
        }
        .sg-pd-short-desc {
            font-size: 13px !important;
            margin-bottom: 12px !important;
        }
        .sg-pd-price-box {
            padding: 10px 14px !important;
            border-radius: 13px !important;
            margin-bottom: 14px !important;
        }
        .sg-pd-current-price {
            font-size: 24px !important;
        }
        .sg-pd-old-price {
            font-size: 13.5px !important;
        }
        .sg-pd-options-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            margin-bottom: 14px !important;
        }
        .sg-pd-options-grid > :only-child {
            grid-column: 1 / -1;
        }
        .sg-pd-field-label {
            font-size: 10.5px !important;
            margin-bottom: 4px !important;
        }
        .sg-pd-actions-row {
            display: flex !important;
            align-items: center !important;
            flex-wrap: nowrap !important;
            gap: 8px !important;
            margin-bottom: 14px !important;
        }
        .sg-pd-qty.detail-qty {
            width: 104px !important;
            max-width: 104px !important;
            height: 44px !important;
            flex-shrink: 0;
        }
        .sg-pd-add-btn {
            flex: 1 !important;
            height: 44px !important;
            padding: 0 14px !important;
            font-size: 14px !important;
            white-space: nowrap;
        }
        .sg-pd-wish-btn.action-btn {
            width: 44px !important;
            height: 44px !important;
            flex-shrink: 0;
        }
        /* Compact 3-column horizontal trust bar instead of 3 tall rows */
        .sg-pd-trust-strip {
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 6px;
            padding: 10px 8px;
            border-radius: 12px;
        }
        .sg-pd-trust-item {
            flex-direction: column;
            text-align: center;
            gap: 4px;
            font-size: 10.5px;
            line-height: 1.25;
        }
        .sg-pd-meta-grid {
            gap: 6px;
        }
        .sg-pd-meta-chip {
            font-size: 11px;
            padding: 4px 9px;
        }
        .sg-pd-desc-card {
            padding: 16px;
            border-radius: 16px;
            margin-top: 18px !important;
        }
        .sg-pd-desc-body {
            font-size: 13.5px;
        }
        .sg-pd-related {
            margin-top: 24px !important;
        }
        .sg-pd-related-title {
            font-size: 18px !important;
        }
        .sg-rel-card {
            padding: 9px;
            border-radius: 14px;
        }
        .sg-rel-media {
            height: 125px;
            border-radius: 11px;
            margin-bottom: 8px;
        }
        .sg-rel-img-link {
            padding: 14px;
        }
        .sg-rel-cat {
            display: none !important;
        }
        .sg-rel-title {
            font-size: 13px !important;
            margin-bottom: 8px !important;
            text-align: center;
        }
        .sg-rel-footer {
            gap: 4px;
            padding-top: 7px;
        }
        .sg-rel-price {
            font-size: 13px;
        }
        .sg-rel-old {
            font-size: 10.5px;
            line-height: 1.1;
        }
        .sg-rel-add {
            padding: 6px 8px;
            font-size: 11.5px;
            gap: 4px;
            border-radius: 8px;
            line-height: 1;
        }
        .sg-rel-actions {
            bottom: 6px;
            left: 6px;
            right: 6px;
        }
        .sg-rel-icon-btn {
            width: 26px !important;
            height: 26px !important;
            font-size: 11px;
        }
        .zoomContainer,
        .zoomLens,
        .zoomWindow {
            display: none !important;
            pointer-events: none !important;
            visibility: hidden !important;
        }
    }
    @media (max-width: 360px) {
        .sg-rel-price { font-size: 12px; }
        .sg-rel-add { padding: 5px 7px; font-size: 11px; }
    }
</style>
@endsection
