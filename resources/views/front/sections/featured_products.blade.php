@php
    $featured = \Illuminate\Support\Facades\Cache::remember('home_featured_products', 3600, function () {
        return App\Models\Product::where(['featured' => 1, 'status' => 1])
            ->with('category:id,category_name')
            ->select(App\Models\Product::searchSelectColumns())
            ->orderBy('id', 'DESC')
            ->limit(8)
            ->get();
    });
@endphp

@if (!$featured->isEmpty())
    <section class="d-block d-lg-none sg-mob-featured">
        <div class="container">
            <div class="sg-mf-header">
                <div>
                    <span class="sg-mf-eyebrow">★ Top Picks</span>
                    <h3 class="sg-mf-title">Featured Products</h3>
                </div>
                <a href="{{ route('shop.page') }}" class="sg-mf-all">View all &rarr;</a>
            </div>

            @if ($featured->count() === 1)
                @php
                    $product = $featured->first();
                    $sellingPrice = (float) $product->selling_price;
                    $discountPct = $product->discount_price !== null ? (float) $product->discount_price : 0;
                    $hasDiscount = $discountPct > 0;
                    $new_price = $hasDiscount ? ((100 - $discountPct) / 100) * $sellingPrice : $sellingPrice;
                    $productUrl = url('product/details/' . $product->id . '/' . $product->product_slug);
                    $catName = optional($product->category)->category_name;
                @endphp
                <div class="sg-mf-spotlight">
                    <a href="{{ $productUrl }}" class="sg-mf-spot-media">
                        @if($hasDiscount)
                            <span class="sg-mf-badge">-{{ round($discountPct) }}%</span>
                        @endif
                        <img src="{{ asset($product->product_thumbnail) }}" alt="{{ $product->product_name }}" loading="lazy" />
                    </a>
                    <div class="sg-mf-spot-body">
                        @if($catName)
                            <span class="sg-mf-cat">{{ $catName }}</span>
                        @endif
                        <h4 class="sg-mf-spot-title">
                            <a href="{{ $productUrl }}">{{ $product->product_name }}</a>
                        </h4>
                        <div class="sg-mf-spot-prices">
                            <span class="sg-mf-price">Gh {{ number_format($new_price, 2) }}</span>
                            @if($hasDiscount)
                                <span class="sg-mf-old-price">Gh {{ number_format($sellingPrice, 2) }}</span>
                            @endif
                        </div>
                        <div class="sg-mf-spot-actions">
                            <a href="{{ $productUrl }}" class="sg-mf-add-btn">
                                <i class="fi-rs-shopping-cart"></i>
                                <span>Add to Cart</span>
                            </a>
                            <button type="button" class="sg-mf-icon-btn" title="Quick View" data-bs-toggle="modal" data-bs-target="#quickViewModal" onclick="productView('{{ $product->id }}')">
                                <i class="fi-rs-eye"></i>
                            </button>
                            <button type="button" class="sg-mf-icon-btn" title="Add to Wishlist" onclick="addToWishList('{{ $product->id }}')">
                                <i class="fi-rs-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <div class="sg-mf-rail">
                    @foreach ($featured as $product)
                        @php
                            $sellingPrice = (float) $product->selling_price;
                            $discountPct = $product->discount_price !== null ? (float) $product->discount_price : 0;
                            $hasDiscount = $discountPct > 0;
                            $new_price = $hasDiscount ? ((100 - $discountPct) / 100) * $sellingPrice : $sellingPrice;
                            $productUrl = url('product/details/' . $product->id . '/' . $product->product_slug);
                            $catName = optional($product->category)->category_name;
                        @endphp
                        <div class="sg-mf-card">
                            <div class="sg-mf-media">
                                @if($hasDiscount)
                                    <span class="sg-mf-badge">-{{ round($discountPct) }}%</span>
                                @endif
                                @if($catName)
                                    <span class="sg-mf-cat">{{ $catName }}</span>
                                @endif
                                <div class="sg-mf-quick">
                                    <button type="button" class="sg-mf-mini-icon" title="Wishlist" onclick="addToWishList('{{ $product->id }}')">
                                        <i class="fi-rs-heart"></i>
                                    </button>
                                    <button type="button" class="sg-mf-mini-icon" title="Quick View" data-bs-toggle="modal" data-bs-target="#quickViewModal" onclick="productView('{{ $product->id }}')">
                                        <i class="fi-rs-eye"></i>
                                    </button>
                                </div>
                                <a href="{{ $productUrl }}" class="sg-mf-img-link">
                                    <img src="{{ asset($product->product_thumbnail) }}" alt="{{ $product->product_name }}" loading="lazy" />
                                </a>
                            </div>
                            <div class="sg-mf-body">
                                <h4 class="sg-mf-card-title">
                                    <a href="{{ $productUrl }}">{{ $product->product_name }}</a>
                                </h4>
                                <div class="sg-mf-footer">
                                    <div class="sg-mf-prices">
                                        <span class="sg-mf-price">Gh {{ number_format($new_price, 2) }}</span>
                                        @if($hasDiscount)
                                            <span class="sg-mf-old-price">Gh {{ number_format($sellingPrice, 2) }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ $productUrl }}" class="sg-mf-add-sm">
                                        <i class="fi-rs-shopping-cart"></i> Add
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <style>
        .sg-mob-featured {
            padding: 8px 0 18px;
        }

        .sg-mf-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .sg-mf-eyebrow {
            display: inline-block;
            font-size: 10.5px;
            font-weight: 700;
            color: #d97706;
            background: #fef3c7;
            padding: 2px 9px;
            border-radius: 999px;
            margin-bottom: 4px;
        }

        .sg-mf-title {
            font-size: 18px !important;
            font-weight: 800 !important;
            color: #253d4e !important;
            margin: 0 !important;
            line-height: 1.2 !important;
        }

        .sg-mf-all {
            font-size: 12px;
            font-weight: 700;
            color: #3bb77e !important;
            text-decoration: none !important;
            white-space: nowrap;
        }

        /* Single Featured Item Spotlight Card */
        .sg-mf-spotlight {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 18px;
            padding: 12px;
            box-shadow: 0 8px 24px -10px rgba(15, 23, 42, 0.12);
        }

        .sg-mf-spot-media {
            position: relative;
            width: 112px;
            height: 112px;
            flex-shrink: 0;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #eef2f6;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            overflow: hidden;
        }

        .sg-mf-spot-media img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .sg-mf-spot-body {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .sg-mf-spot-title {
            font-size: 15.5px !important;
            font-weight: 800 !important;
            margin: 0 0 6px 0 !important;
            line-height: 1.25 !important;
        }

        .sg-mf-spot-title a {
            color: #253d4e !important;
            text-decoration: none;
        }

        .sg-mf-spot-prices {
            display: flex;
            align-items: baseline;
            gap: 8px;
            margin-bottom: 10px;
        }

        .sg-mf-spot-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .sg-mf-add-btn {
            flex: 1;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0 12px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
            color: #ffffff !important;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 4px 12px rgba(59, 183, 126, 0.28);
        }

        .sg-mf-icon-btn {
            width: 36px !important;
            height: 36px !important;
            padding: 0 !important;
            border-radius: 10px !important;
            border: 1px solid #e2e8f0 !important;
            background: #f8fafc !important;
            color: #253d4e !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        /* Multi-Item Horizontal Swipe Rail */
        .sg-mf-rail {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scroll-snap-type: x proximity;
            padding: 2px 2px 6px;
            scrollbar-width: none;
        }

        .sg-mf-rail::-webkit-scrollbar {
            display: none;
        }

        .sg-mf-card {
            flex: 0 0 164px;
            scroll-snap-align: start;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            padding: 9px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
        }

        .sg-mf-media {
            position: relative;
            height: 120px;
            border-radius: 12px;
            background: #f8fafc;
            margin-bottom: 8px;
            overflow: hidden;
        }

        .sg-mf-img-link {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
        }

        .sg-mf-img-link img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .sg-mf-badge {
            position: absolute;
            top: 7px;
            left: 7px;
            z-index: 2;
            padding: 2px 7px;
            border-radius: 999px;
            background: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
        }

        .sg-mf-quick {
            position: absolute;
            top: auto;
            bottom: 6px;
            left: 6px;
            right: 6px;
            z-index: 2;
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            pointer-events: none;
        }

        .sg-mf-mini-icon {
            width: 26px !important;
            height: 26px !important;
            padding: 0 !important;
            border-radius: 50% !important;
            border: 1px solid #e2e8f0 !important;
            background: #ffffff !important;
            color: #253d4e !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            cursor: pointer;
            pointer-events: auto;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.1);
            transition: all 0.15s ease;
        }

        .sg-mf-mini-icon:hover {
            background: #3bb77e !important;
            border-color: #3bb77e !important;
            color: #ffffff !important;
        }

        .sg-mf-cat {
            display: inline-block;
            align-self: flex-start;
            font-size: 10px;
            font-weight: 600;
            color: #64748b;
            background: #f1f5f9;
            padding: 2px 7px;
            border-radius: 6px;
            margin-bottom: 5px;
        }

        .sg-mf-media .sg-mf-cat {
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
            margin-bottom: 0;
            pointer-events: none;
        }

        .sg-mf-body {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .sg-mf-card-title {
            font-size: 13px !important;
            font-weight: 700 !important;
            text-align: center;
            margin: 0 0 8px 0 !important;
            line-height: 1.3 !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .sg-mf-card-title a {
            color: #253d4e !important;
            text-decoration: none;
        }

        .sg-mf-footer {
            margin-top: auto;
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            justify-content: space-between;
            gap: 4px;
            padding-top: 6px;
            border-top: 1px dashed #e2e8f0;
        }

        .sg-mf-prices {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
            line-height: 1.15;
        }

        .sg-mf-price {
            font-size: 14px;
            font-weight: 800;
            color: #3bb77e;
            line-height: 1.15;
            white-space: nowrap;
        }

        .sg-mf-old-price {
            font-size: 11px;
            color: #94a3b8;
            text-decoration: line-through;
            white-space: nowrap;
        }

        .sg-mf-add-sm {
            display: inline-flex !important;
            align-items: center;
            gap: 4px;
            padding: 6px 8px;
            border-radius: 8px;
            background: #ecfdf5;
            color: #15803d !important;
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1;
            flex-shrink: 0;
            text-decoration: none !important;
            white-space: nowrap;
        }

        .sg-mf-add-sm i {
            line-height: 1;
            display: inline-flex;
            align-items: center;
        }

        @media (max-width: 767px) {
            .sg-mf-cat {
                display: none !important;
            }
            .sg-mf-card-title {
                text-align: center;
            }
            .sg-mf-price {
                font-size: 13px;
            }
            .sg-mf-old-price {
                font-size: 10.5px;
                line-height: 1.1;
            }
        }
    </style>
    @php
        $qvFeaturedPayloads = \App\Models\Product::quickViewPayloadsForIds($featured->pluck('id')->all());
    @endphp
    @if(!empty($qvFeaturedPayloads))
    <script>
    (function(d){window.__sgQuickViewCache=window.__sgQuickViewCache||new Map();for(var k in d){if(Object.prototype.hasOwnProperty.call(d,k))window.__sgQuickViewCache.set(String(k),d[k]);}})(@json($qvFeaturedPayloads));
    </script>
    @endif
@endif
