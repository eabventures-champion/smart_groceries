@php
    $banner = \Illuminate\Support\Facades\Cache::remember('home_mobile_banners', 3600, function () {
        return App\Models\Banner::select('id', 'banner_title', 'banner_image', 'banner_url')->latest()->get();
    });

    $categories = \Illuminate\Support\Facades\Cache::remember('home_featured_categories', 3600, function () {
        return App\Models\Category::select('id', 'category_name', 'category_slug', 'category_photo')
            ->withCount(['products' => function ($q) {
                $q->where('status', 1);
            }])
            ->orderBy('category_name', 'ASC')
            ->get();
    });

    $mobCampuses = \Illuminate\Support\Facades\Cache::remember('home_hero_campuses', 3600, function () {
        try {
            return \App\Models\DeliveryDistrict::where('district_name', '!=', '.select institution')
                ->orderBy('district_name', 'ASC')
                ->pluck('district_name')
                ->filter()
                ->values();
        } catch (\Throwable $e) {
            return collect();
        }
    });

    try {
        $mobDeliveryDays = \App\Models\SiteSetting::getDeliveryDaysFormatted();
    } catch (\Throwable $e) {
        $mobDeliveryDays = 'Scheduled Days';
    }
    $mobVisibleCampuses = $mobCampuses->take(3);
    $mobExtraCampuses = max(0, $mobCampuses->count() - $mobVisibleCampuses->count());
@endphp

{{-- Mobile Hero Banner Slider --}}
@if($banner->isNotEmpty())
<section class="d-block d-lg-none sg-mob-hero">
    <div class="container">
        <div class="sg-mob-slider-frame">
            <div class="mobile-banner-slick">
                @foreach($banner as $item)
                    <div class="sg-mob-slide">
                        <a href="{{ route('shop.page') }}" class="sg-mob-slide-link">
                            <img src="{{ asset($item->banner_image) }}"
                                 alt="{{ $item->banner_title ?? 'Smart Groceries' }}"
                                 class="sg-mob-slide-img"
                                 loading="lazy" />
                            <div class="sg-mob-slide-vignette" aria-hidden="true"></div>
                            <span class="sg-mob-slide-badge">
                                <span class="sg-mob-live-dot"></span>
                                Campus Delivery
                            </span>
                            <span class="sg-mob-slide-cta">
                                Shop Now &rarr;
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<script>
   document.addEventListener("DOMContentLoaded", function() {
       var checkSlick = setInterval(function() {
           if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
               clearInterval(checkSlick);
               var $slider = jQuery(".mobile-banner-slick");
               if ($slider.length > 0 && !$slider.hasClass('slick-initialized')) {
                   $slider.slick({
                       slidesToShow: 1,
                       slidesToScroll: 1,
                       autoplay: true,
                       autoplaySpeed: 3500,
                       dots: true,
                       arrows: false,
                       fade: false,
                       infinite: true
                   });
               }
           }
       }, 100);
   });
</script>
@endif

{{-- Mobile Trust & Campus Delivery Strip --}}
<section class="d-block d-lg-none sg-mob-trust-strip" aria-label="Delivery schedule and payment security">
    <div class="container">
        <div class="sg-mob-trust-card">
            <div class="sg-mob-trust-pills">
                <span class="sg-mob-trust-pill is-verified">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>Paystack Verified</span>
                </span>
                <span class="sg-mob-trust-pill">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span>Deliveries: {{ $mobDeliveryDays }}</span>
                </span>
                <a href="{{ route('user.track.order') }}" class="sg-mob-trust-pill is-link">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    <span>Track Order</span>
                </a>
            </div>
            @if($mobCampuses->isNotEmpty())
                <div class="sg-mob-campus-row">
                    <span class="sg-mob-campus-label">Delivering to:</span>
                    <div class="sg-mob-campus-list">
                        @foreach($mobVisibleCampuses as $campusName)
                            <a href="{{ route('shop.page', ['campus' => $campusName]) }}" class="sg-mob-campus-chip">{{ $campusName }}</a>
                        @endforeach
                        @if($mobExtraCampuses > 0)
                            <a href="{{ route('shop.page') }}" class="sg-mob-campus-chip is-more">+{{ $mobExtraCampuses }} more</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- Mobile Swipeable Categories Strip --}}
@if(!$categories->isEmpty())
<section class="d-block d-lg-none sg-mob-cats">
    <div class="container">
        <div class="sg-mob-cats-header">
            <h4 class="sg-mob-cats-title">Shop by Category</h4>
            <a href="{{ route('shop.page') }}" class="sg-mob-cats-all">See all &rarr;</a>
        </div>

        <div class="sg-mob-cats-rail" role="navigation" aria-label="Product categories">
            @foreach($categories as $category)
                <a href="{{ url('product/category/' . $category->id . '/' . $category->category_slug) }}" class="sg-mob-cat-item">
                    <span class="sg-mob-cat-ring">
                        <img src="{{ asset($category->category_photo) }}"
                             alt="{{ $category->category_name }}"
                             class="sg-mob-cat-img"
                             loading="lazy" />
                    </span>
                    <span class="sg-mob-cat-name">{{ $category->category_name }}</span>
                    <span class="sg-mob-cat-count {{ $category->products_count > 0 ? 'has-items' : '' }}">
                        {{ $category->products_count }} {{ $category->products_count === 1 ? 'item' : 'items' }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<style>
    /* Mobile Banner Slider */
    .sg-mob-hero {
        padding: 10px 0 6px;
    }

    .sg-mob-slider-frame {
        position: relative;
        border-radius: 18px;
        overflow: visible;
        padding-bottom: 18px;
    }

    /* Prevent stacked-banner flash before Slick initializes */
    .mobile-banner-slick:not(.slick-initialized) .sg-mob-slide:not(:first-child) {
        display: none !important;
    }
    .mobile-banner-slick:not(.slick-initialized) .sg-mob-slide:first-child .sg-mob-slide-link {
        border-radius: 18px;
        box-shadow: 0 12px 28px -10px rgba(15, 23, 42, 0.22);
    }

    .sg-mob-slider-frame .slick-list {
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 12px 28px -10px rgba(15, 23, 42, 0.22);
        border: 1px solid rgba(15, 23, 42, 0.06);
    }

    .sg-mob-slide-link {
        position: relative;
        display: block;
        height: 182px;
        overflow: hidden;
        background: #f8fafc;
        text-decoration: none !important;
    }

    .sg-mob-slide-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .sg-mob-slide-vignette {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.22) 0%, transparent 40%, rgba(15, 23, 42, 0.45) 100%);
        pointer-events: none;
    }

    .sg-mob-slide-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(8px);
        color: #253d4e;
        font-size: 10.5px;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.14);
    }

    .sg-mob-live-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #3bb77e;
    }

    .sg-mob-slide-cta {
        position: absolute;
        right: 10px;
        bottom: 10px;
        z-index: 2;
        padding: 6px 13px;
        border-radius: 999px;
        background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(59, 183, 126, 0.4);
    }

    /* Mobile Slider Dots */
    .sg-mob-slider-frame .slick-dots {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        display: flex !important;
        align-items: center;
        justify-content: center;
        gap: 6px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .sg-mob-slider-frame .slick-dots li {
        margin: 0;
        line-height: 0;
    }

    .sg-mob-slider-frame .slick-dots li button {
        font-size: 0;
        line-height: 0;
        width: 7px;
        height: 7px;
        padding: 0;
        border: none;
        border-radius: 999px;
        background: #cbd5e1;
        transition: width 0.22s ease, background-color 0.22s ease;
    }

    .sg-mob-slider-frame .slick-dots li.slick-active button {
        width: 22px;
        background: #3bb77e;
    }

    /* Mobile Swipeable Categories Strip */
    .sg-mob-cats {
        padding: 6px 0 12px;
    }

    .sg-mob-cats-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .sg-mob-cats-title {
        font-size: 15.5px !important;
        font-weight: 800 !important;
        color: #253d4e !important;
        margin: 0 !important;
    }

    .sg-mob-cats-all {
        font-size: 12px;
        font-weight: 700;
        color: #3bb77e !important;
        text-decoration: none !important;
    }

    .sg-mob-cats-rail {
        display: flex;
        align-items: stretch;
        gap: 10px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scroll-snap-type: x proximity;
        padding: 2px 2px 6px;
        margin: 0 -2px;
        scrollbar-width: none;
    }

    .sg-mob-cats-rail::-webkit-scrollbar {
        display: none;
    }

    .sg-mob-cat-item {
        flex: 0 0 86px;
        scroll-snap-align: start;
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 15px;
        padding: 10px 6px 9px;
        display: flex !important;
        flex-direction: column;
        align-items: center;
        text-align: center;
        text-decoration: none !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        transition: border-color 0.16s ease, transform 0.16s ease, background-color 0.16s ease;
    }

    .sg-mob-cat-item:active {
        transform: scale(0.96);
        border-color: #3bb77e;
        background: #f0fdf4;
    }

    .sg-mob-cat-ring {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        padding: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 7px;
    }

    .sg-mob-cat-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .sg-mob-cat-name {
        font-size: 11px;
        font-weight: 700;
        color: #253d4e;
        line-height: 1.25;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 3px;
    }

    .sg-mob-cat-count {
        font-size: 10px;
        font-weight: 600;
        color: #94a3b8;
    }

    .sg-mob-cat-count.has-items {
        color: #3bb77e;
    }

    /* Mobile Trust & Campus Strip */
    .sg-mob-trust-strip {
        padding: 4px 0 8px;
    }
    .sg-mob-trust-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 10px 12px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }
    .sg-mob-trust-pills {
        display: flex;
        align-items: center;
        gap: 6px;
        overflow-x: auto;
        scrollbar-width: none;
        padding-bottom: 2px;
    }
    .sg-mob-trust-pills::-webkit-scrollbar {
        display: none;
    }
    .sg-mob-trust-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex: 0 0 auto;
        font-size: 11px;
        font-weight: 700;
        color: #253d4e;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 5px 10px;
        text-decoration: none !important;
        white-space: nowrap;
    }
    .sg-mob-trust-pill.is-verified {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #15803d;
    }
    .sg-mob-trust-pill.is-link {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #047857 !important;
    }
    .sg-mob-campus-row {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px dashed #e2e8f0;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .sg-mob-campus-row::-webkit-scrollbar {
        display: none;
    }
    .sg-mob-campus-label {
        font-size: 10.5px;
        font-weight: 700;
        color: #64748b;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .sg-mob-campus-list {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-wrap: nowrap;
    }
    .sg-mob-campus-chip {
        font-size: 10.5px;
        font-weight: 700;
        color: #253d4e !important;
        background: #f1f5f9;
        border-radius: 999px;
        padding: 3px 9px;
        white-space: nowrap;
        text-decoration: none !important;
    }
    .sg-mob-campus-chip.is-more {
        background: #dcfce7;
        color: #15803d !important;
    }
</style>
