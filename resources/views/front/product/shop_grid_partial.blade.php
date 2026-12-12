@php
    $currentSort = $sort ?? request('sort', 'latest');
@endphp

<div class="sg-shop-toolbar">
    <div class="sg-toolbar-count">
        <span class="sg-count-dot"></span>
        <span>Showing <strong>{{ $products->count() }}</strong> of <strong class="sg-count-accent">{{ $products->total() }}</strong> {{ $products->total() === 1 ? 'item' : 'items' }}</span>
    </div>

    <div class="sg-toolbar-controls">
        <div class="sg-sort-wrap">
            <label for="shop-sort-select" class="sg-sort-label">Sort:</label>
            <select id="shop-sort-select" class="sg-sort-select">
                <option value="latest" {{ $currentSort === 'latest' ? 'selected' : '' }}>Newest First</option>
                <option value="price_asc" {{ $currentSort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_desc" {{ $currentSort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="discount" {{ $currentSort === 'discount' ? 'selected' : '' }}>Biggest Discounts</option>
            </select>
        </div>
        <button type="button" class="sg-reset-btn" onclick="resetFilters()">
            <i class="fi fi-rs-refresh"></i>
            <span>Reset</span>
        </button>
    </div>
</div>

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
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                </div>
                <h4>No products match your filters</h4>
                <p>Try clearing some category or brand filters to explore more items in our catalog.</p>
                <button type="button" class="sg-empty-reset-btn" onclick="resetFilters()">
                    <i class="fi fi-rs-refresh"></i> Show All Products
                </button>
            </div>
        </div>
    @endforelse
</div>

@if($products->hasPages())
    <div class="pagination-area mt-25">
        <nav aria-label="Shop pagination">
            {{ $products->links('vendor.pagination.custom') }}
        </nav>
    </div>
@endif
@php
    $qvShopPayloads = \App\Models\Product::quickViewPayloadsForIds($products->pluck('id')->all());
@endphp
@if(!empty($qvShopPayloads))
<script>
(function(d){window.__sgQuickViewCache=window.__sgQuickViewCache||new Map();for(var k in d){if(Object.prototype.hasOwnProperty.call(d,k))window.__sgQuickViewCache.set(String(k),d[k]);}})(@json($qvShopPayloads));
</script>
@endif
