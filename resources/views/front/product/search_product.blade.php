@php
    $searchQuery = isset($item) ? trim((string) $item) : '';
    $highlightName = function (string $name) use ($searchQuery): string {
        $escapedName = e($name);
        if ($searchQuery === '') {
            return $escapedName;
        }
        $tokens = array_values(array_filter(
            preg_split('/\s+/', $searchQuery),
            fn ($t) => mb_strlen($t) >= 1
        ));
        if (empty($tokens)) {
            return $escapedName;
        }
        $pattern = '/' . implode('|', array_map(fn ($t) => preg_quote(e($t), '/'), $tokens)) . '/iu';
        return preg_replace($pattern, '<mark class="sg-sd-mark">$0</mark>', $escapedName) ?? $escapedName;
    };
@endphp

<div class="sg-sd-panel" role="listbox" aria-label="Search suggestions">
    @if($products->isEmpty())
        <div class="sg-sd-empty">
            <div class="sg-sd-empty-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    <line x1="8" y1="11" x2="14" y2="11"></line>
                </svg>
            </div>
            <div class="sg-sd-empty-title">
                No items found{{ $searchQuery !== '' ? ' for “' . $searchQuery . '”' : '' }}
            </div>
            <p class="sg-sd-empty-sub">
                Try a different spelling, product brand, or browse our fresh catalog.
            </p>
            <a href="{{ route('shop.page') }}" class="sg-sd-empty-btn">
                Browse All Items
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>
    @else
        <div class="sg-sd-header">
            <span class="sg-sd-header-label">
                Top matches{{ $searchQuery !== '' ? ' for “' . $searchQuery . '”' : '' }}
            </span>
            <span class="sg-sd-count-pill">
                {{ $products->count() }} {{ $products->count() === 1 ? 'item' : 'items' }}
            </span>
        </div>

        <div class="sg-sd-list">
            @foreach($products as $product)
                @php
                    $sellingPrice = (float) $product->selling_price;
                    $discountPercent = $product->discount_price !== null ? (float) $product->discount_price : 0;
                    $hasDiscount = $discountPercent > 0;
                    $displayPrice = $hasDiscount ? ((100 - $discountPercent) / 100) * $sellingPrice : $sellingPrice;
                    $categoryName = optional($product->category)->category_name;
                @endphp
                <a href="{{ url('product/details/' . $product->id . '/' . $product->product_slug) }}"
                   class="sg-sd-item"
                   role="option">
                    <div class="sg-sd-thumb-wrap">
                        <img src="{{ asset($product->product_thumbnail) }}"
                             alt="{{ $product->product_name }}"
                             class="sg-sd-thumb"
                             loading="lazy">
                        @if($hasDiscount)
                            <span class="sg-sd-discount-tag">-{{ round($discountPercent) }}%</span>
                        @endif
                    </div>

                    <div class="sg-sd-info">
                        <div class="sg-sd-name">{!! $highlightName($product->product_name) !!}</div>
                        @if($categoryName)
                            <div class="sg-sd-meta">
                                <span class="sg-sd-cat">{{ $categoryName }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="sg-sd-right">
                        <div class="sg-sd-prices">
                            <span class="sg-sd-price">Gh {{ number_format($displayPrice, 2) }}</span>
                            @if($hasDiscount)
                                <span class="sg-sd-old-price">Gh {{ number_format($sellingPrice, 2) }}</span>
                            @endif
                        </div>
                        <span class="sg-sd-arrow" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>

        @if($searchQuery !== '')
            <div class="sg-sd-footer">
                <a href="{{ route('product.search', ['search' => $searchQuery]) }}" class="sg-sd-view-all">
                    <span>View all results for <strong>“{{ $searchQuery }}”</strong></span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>
        @endif
    @endif
</div>
