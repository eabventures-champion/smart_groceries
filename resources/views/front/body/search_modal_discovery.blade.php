{{-- Search Modal Discovery: Quick Categories, Frequently Searched, Discount Deals & Featured Products --}}
@php
    $smdScope = $scope ?? 'mobile';
    $smdCategories = $categories ?? collect();
    $frequentTerms = \App\Models\Product::frequentSearchTerms(6);
    $discountProducts = \App\Models\Product::searchModalDiscountProducts(8);
    $featuredProducts = \App\Models\Product::searchModalFeaturedProducts(8);
@endphp

<div class="sg-smd-wrap" data-sg-smd-wrap="{{ $smdScope }}">
    @if($smdCategories->isNotEmpty())
        <div class="sg-smd-section">
            <div class="sg-smd-head">
                <span class="sg-smd-label">Quick Categories</span>
            </div>
            <div class="sg-smd-chip-rail">
                @foreach($smdCategories as $cat)
                    <a href="{{ url('product/category/' . $cat->id . '/' . $cat->category_slug) }}" class="sg-smd-chip">
                        {{ $cat->category_name }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if(!empty($frequentTerms))
        <div class="sg-smd-section">
            <div class="sg-smd-head">
                <span class="sg-smd-label">Frequently Searched</span>
            </div>
            <div class="sg-smd-chip-rail">
                @foreach($frequentTerms as $term)
                    <a href="{{ route('product.search', ['search' => $term]) }}"
                       class="sg-smd-chip sg-smd-chip--freq"
                       data-sg-freq-term="{{ $term }}"
                       data-sg-freq-scope="{{ $smdScope }}">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                            <polyline points="17 6 23 6 23 12"></polyline>
                        </svg>
                        <span>{{ $term }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if($discountProducts->isNotEmpty())
        <div class="sg-smd-section">
            <div class="sg-smd-head">
                <div class="sg-smd-title-group">
                    <span class="sg-smd-label">Discount Deals</span>
                    <span class="sg-smd-tag is-deal">Deals</span>
                </div>
                <div class="sg-smd-arrows">
                    <button type="button" class="sg-smd-arrow" data-sg-smd-scroll="prev" aria-label="Scroll discount deals left">&lsaquo;</button>
                    <button type="button" class="sg-smd-arrow" data-sg-smd-scroll="next" aria-label="Scroll discount deals right">&rsaquo;</button>
                </div>
            </div>
            <div class="sg-smd-rail" role="list">
                @foreach($discountProducts as $product)
                    @php
                        $sellingPrice = (float) $product->selling_price;
                        $discountPct = $product->discount_price !== null ? (float) $product->discount_price : 0;
                        $hasDiscount = $discountPct > 0;
                        $newPrice = $hasDiscount ? ((100 - $discountPct) / 100) * $sellingPrice : $sellingPrice;
                        $productUrl = url('product/details/' . $product->id . '/' . $product->product_slug);
                    @endphp
                    <a href="{{ $productUrl }}" class="sg-smd-card" role="listitem">
                        <span class="sg-smd-media">
                            @if($hasDiscount)
                                <span class="sg-smd-badge">-{{ round($discountPct) }}%</span>
                            @endif
                            <img src="{{ asset($product->product_thumbnail) }}"
                                 alt="{{ $product->product_name }}"
                                 loading="lazy" />
                        </span>
                        <span class="sg-smd-name">{{ $product->product_name }}</span>
                        <span class="sg-smd-prices">
                            <span class="sg-smd-price">Gh {{ number_format($newPrice, 2) }}</span>
                            @if($hasDiscount)
                                <span class="sg-smd-old">Gh {{ number_format($sellingPrice, 2) }}</span>
                            @endif
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if($featuredProducts->isNotEmpty())
        <div class="sg-smd-section">
            <div class="sg-smd-head">
                <div class="sg-smd-title-group">
                    <span class="sg-smd-label">Featured Products</span>
                    <span class="sg-smd-tag is-featured">&#9733; Picks</span>
                </div>
                <div class="sg-smd-arrows">
                    <button type="button" class="sg-smd-arrow" data-sg-smd-scroll="prev" aria-label="Scroll featured products left">&lsaquo;</button>
                    <button type="button" class="sg-smd-arrow" data-sg-smd-scroll="next" aria-label="Scroll featured products right">&rsaquo;</button>
                </div>
            </div>
            <div class="sg-smd-rail" role="list">
                @foreach($featuredProducts as $product)
                    @php
                        $sellingPrice = (float) $product->selling_price;
                        $discountPct = $product->discount_price !== null ? (float) $product->discount_price : 0;
                        $hasDiscount = $discountPct > 0;
                        $newPrice = $hasDiscount ? ((100 - $discountPct) / 100) * $sellingPrice : $sellingPrice;
                        $productUrl = url('product/details/' . $product->id . '/' . $product->product_slug);
                    @endphp
                    <a href="{{ $productUrl }}" class="sg-smd-card" role="listitem">
                        <span class="sg-smd-media">
                            @if($hasDiscount)
                                <span class="sg-smd-badge">-{{ round($discountPct) }}%</span>
                            @endif
                            <img src="{{ asset($product->product_thumbnail) }}"
                                 alt="{{ $product->product_name }}"
                                 loading="lazy" />
                        </span>
                        <span class="sg-smd-name">{{ $product->product_name }}</span>
                        <span class="sg-smd-prices">
                            <span class="sg-smd-price">Gh {{ number_format($newPrice, 2) }}</span>
                            @if($hasDiscount)
                                <span class="sg-smd-old">Gh {{ number_format($sellingPrice, 2) }}</span>
                            @endif
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

@once
<style>
    .sg-smd-wrap.is-hidden {
        display: none !important;
    }

    .sg-smd-section {
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
    }

    .sg-smd-section:first-child {
        margin-top: 10px;
        padding-top: 0;
        border-top: none;
    }

    .sg-smd-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 7px;
    }

    .sg-smd-title-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
    }

    .sg-smd-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
    }

    .sg-smd-tag {
        display: inline-flex;
        align-items: center;
        padding: 2px 7px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        line-height: 1.2;
    }

    .sg-smd-tag.is-deal {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .sg-smd-tag.is-featured {
        background: #ecfdf5;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .sg-smd-arrows {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    button.sg-smd-arrow {
        width: 24px !important;
        height: 24px !important;
        min-height: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        border-radius: 50% !important;
        border: 1px solid #cbd5e1 !important;
        background: #f8fafc !important;
        color: #334155 !important;
        font-size: 15px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
    }

    button.sg-smd-arrow:hover {
        border-color: #3bb77e !important;
        background: #ecfdf5 !important;
        color: #15803d !important;
    }

    .sg-smd-chip-rail {
        display: flex;
        align-items: center;
        gap: 6px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scroll-snap-type: x proximity;
        padding: 1px 1px 3px;
        scrollbar-width: none;
    }

    .sg-smd-chip-rail::-webkit-scrollbar {
        display: none;
    }

    .sg-smd-chip {
        flex: 0 0 auto;
        scroll-snap-align: start;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 11px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155 !important;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        text-decoration: none !important;
        transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
    }

    .sg-smd-chip:hover {
        border-color: #3bb77e;
        background: #f0fdf4;
        color: #15803d !important;
    }

    .sg-smd-chip--freq {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #15803d !important;
    }

    .sg-smd-chip--freq svg {
        color: #16a34a;
        flex-shrink: 0;
    }

    .sg-smd-chip--freq:hover {
        background: #dcfce7;
        border-color: #3bb77e;
    }

    .sg-smd-rail {
        display: flex;
        align-items: stretch;
        gap: 9px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scroll-snap-type: x proximity;
        padding: 2px 1px 4px;
        scrollbar-width: none;
    }

    .sg-smd-rail::-webkit-scrollbar {
        display: none;
    }

    .sg-smd-card {
        flex: 0 0 124px;
        scroll-snap-align: start;
        display: flex !important;
        flex-direction: column;
        align-items: center;
        text-align: center;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 13px;
        padding: 7px;
        text-decoration: none !important;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, transform 0.14s ease;
    }

    .sg-smd-card:hover {
        border-color: #3bb77e;
        box-shadow: 0 8px 18px rgba(59, 183, 126, 0.14);
        transform: translateY(-2px);
    }

    .sg-smd-media {
        position: relative;
        width: 100%;
        aspect-ratio: 1 / 1;
        border-radius: 9px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 6px;
        margin-bottom: 6px;
    }

    .sg-smd-media img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .sg-smd-badge {
        position: absolute;
        top: 5px;
        left: 5px;
        padding: 2px 6px;
        border-radius: 999px;
        background: #ef4444;
        color: #ffffff;
        font-size: 9.5px;
        font-weight: 800;
        line-height: 1.1;
        z-index: 2;
    }

    .sg-smd-name {
        font-size: 11.5px;
        font-weight: 700;
        color: #253d4e;
        line-height: 1.25;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 4px;
        min-height: 29px;
        width: 100%;
    }

    .sg-smd-prices {
        margin-top: auto;
        display: inline-flex;
        align-items: baseline;
        justify-content: center;
        flex-wrap: wrap;
        gap: 4px;
    }

    .sg-smd-price {
        font-size: 12px;
        font-weight: 800;
        color: #3bb77e;
        line-height: 1.1;
    }

    .sg-smd-old {
        font-size: 10px;
        font-weight: 600;
        color: #94a3b8;
        text-decoration: line-through;
        line-height: 1.1;
    }

    @media (min-width: 992px) {
        .sg-smd-card {
            flex: 0 0 144px;
            padding: 8px;
        }
    }
</style>

<script>
    (function () {
        if (window.__sgSearchDiscoveryBound) return;
        window.__sgSearchDiscoveryBound = true;

        document.addEventListener('click', function (e) {
            var scrollBtn = e.target.closest('[data-sg-smd-scroll]');
            if (scrollBtn) {
                e.preventDefault();
                var section = scrollBtn.closest('.sg-smd-section');
                var rail = section ? section.querySelector('.sg-smd-rail') : null;
                if (rail) {
                    var dir = scrollBtn.getAttribute('data-sg-smd-scroll') === 'prev' ? -1 : 1;
                    rail.scrollBy({ left: dir * 240, behavior: 'smooth' });
                }
                return;
            }

            var freqBtn = e.target.closest('[data-sg-freq-term]');
            if (freqBtn) {
                e.preventDefault();
                var term = freqBtn.getAttribute('data-sg-freq-term') || '';
                var scope = freqBtn.getAttribute('data-sg-freq-scope') || 'mobile';
                var targetInput = document.getElementById(scope === 'desktop' ? 'search-floating-desktop' : 'search-mobile');
                if (targetInput && term) {
                    targetInput.value = term;
                    targetInput.dispatchEvent(new Event('input', { bubbles: true }));
                    if (typeof window.jQuery === 'function') {
                        window.jQuery(targetInput).trigger('input');
                    }
                    targetInput.focus();
                } else if (freqBtn.href) {
                    window.location.href = freqBtn.href;
                }
            }
        });
    })();
</script>
@endonce
