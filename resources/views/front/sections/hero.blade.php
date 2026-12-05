@php
    $slider = \Illuminate\Support\Facades\Cache::remember('home_hero_sliders', 3600, function () {
        return App\Models\Slider::orderBy('slider_title', 'ASC')->get();
    });

    $campuses = \Illuminate\Support\Facades\Cache::remember('home_hero_campuses', 3600, function () {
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

    $visibleCampuses = $campuses->take(4);
    $extraCampusCount = max(0, $campuses->count() - $visibleCampuses->count());

    $defaultSlideBadges = [
        'Campus Express Delivery',
        'Student-Friendly Prices',
        'Fresh Daily Restocks',
        'Direct to Your Hostel',
    ];
@endphp

@if ($slider && $slider->isNotEmpty())
    <section class="home-slider position-relative mb-40 d-none d-lg-block sg-hero-section">
        <div class="container">
            <div class="home-slide-cover mt-15 sg-hero-frame">
                <div class="hero-slider-1 style-4 dot-style-1 dot-style-1-position-1 sg-hero-slick">
                    @foreach ($slider as $index => $item)
                        @php
                            $badgeLabel = !empty(trim((string) $item->slider_title))
                                ? trim((string) $item->slider_title)
                                : $defaultSlideBadges[$index % count($defaultSlideBadges)];
                            $subCaption = !empty(trim((string) $item->short_title))
                                ? trim((string) $item->short_title)
                                : 'Fast doorstep & hostel delivery across campus';
                        @endphp
                        <div class="single-hero-slider single-animation-wrap sg-hero-slide"
                            style="background-image: url({{ asset($item->slider_image) }})">

                            {{-- Subtle top & bottom vignette for guaranteed overlay legibility --}}
                            <div class="sg-hero-vignette" aria-hidden="true"></div>

                            {{-- Top Floating Clickable Labels --}}
                            <div class="sg-hero-top-bar">
                                <a href="{{ route('shop.page') }}" class="sg-hero-label-pill">
                                    <span class="sg-hero-live-dot"></span>
                                    <span>{{ $badgeLabel }}</span>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </a>

                                <a href="{{ route('user.track.order') }}" class="sg-hero-info-pill">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="1" y="3" width="15" height="13"></rect>
                                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                                    </svg>
                                    <span>Track Campus Order</span>
                                </a>
                            </div>

                            {{-- Bottom Floating Glassmorphic Campus & Action Bar --}}
                            <div class="sg-hero-bottom-bar">
                                <div class="sg-hero-campus-group">
                                    <span class="sg-hero-campus-heading">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                            <circle cx="12" cy="10" r="3"></circle>
                                        </svg>
                                        <span>Delivering to:</span>
                                    </span>

                                    <div class="sg-hero-campus-pills">
                                        @if ($visibleCampuses->isNotEmpty())
                                            @foreach ($visibleCampuses as $campusName)
                                                <a href="{{ route('shop.page', ['campus' => $campusName]) }}"
                                                   class="sg-campus-chip"
                                                   title="Shop for delivery to {{ $campusName }}">
                                                    {{ $campusName }}
                                                </a>
                                            @endforeach
                                            @if ($extraCampusCount > 0)
                                                <a href="{{ route('shop.page') }}" class="sg-campus-chip sg-campus-chip--more">
                                                    +{{ $extraCampusCount }} more
                                                </a>
                                            @endif
                                        @else
                                            <a href="{{ route('shop.page') }}" class="sg-campus-chip">Campus Hostels</a>
                                            <a href="{{ route('shop.page') }}" class="sg-campus-chip">Halls of Residence</a>
                                            <a href="{{ route('shop.page') }}" class="sg-campus-chip">Same-Day Delivery</a>
                                        @endif
                                    </div>
                                </div>

                                <div class="sg-hero-cta-group">
                                    <span class="sg-hero-short-note d-none d-xl-inline-block">{{ \Illuminate\Support\Str::limit($subCaption, 42) }}</span>
                                    <a href="{{ route('shop.page') }}" class="sg-hero-cta-btn">
                                        <span>Shop Now</span>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                            <polyline points="12 5 19 12 12 19"></polyline>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="slider-arrow hero-slider-1-arrow"></div>
            </div>
        </div>
    </section>

    <style>
        .sg-hero-section {
            padding-bottom: 18px;
        }

        .sg-hero-frame {
            position: relative;
            border-radius: 22px !important;
            overflow: visible !important;
            box-shadow: 0 20px 46px -14px rgba(15, 23, 42, 0.22), 0 6px 18px -6px rgba(15, 23, 42, 0.1);
        }

        /* Prevent stacked hero slides flashing before Slick initializes */
        .sg-hero-slick:not(.slick-initialized) .sg-hero-slide:not(:first-child) {
            display: none !important;
        }

        .sg-hero-frame .slick-list {
            border-radius: 22px !important;
            overflow: hidden !important;
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        .sg-hero-slide.single-hero-slider {
            position: relative !important;
            border-radius: 22px !important;
            overflow: hidden !important;
            background-size: cover !important;
            background-position: center center !important;
            min-height: 460px;
        }

        .sg-hero-vignette {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(15, 23, 42, 0.28) 0%,
                rgba(15, 23, 42, 0.0) 26%,
                rgba(15, 23, 42, 0.0) 64%,
                rgba(15, 23, 42, 0.55) 100%
            );
            pointer-events: none;
            z-index: 1;
        }

        /* Top Bar */
        .sg-hero-top-bar {
            position: absolute;
            top: 18px;
            left: 20px;
            right: 20px;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            pointer-events: none;
        }

        .sg-hero-label-pill,
        .sg-hero-info-pill {
            pointer-events: auto;
            display: inline-flex !important;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.01em;
            text-decoration: none !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: transform 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
        }

        .sg-hero-label-pill {
            background: rgba(255, 255, 255, 0.92);
            color: #253d4e !important;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.16);
        }

        .sg-hero-label-pill:hover {
            background: #ffffff;
            color: #15803d !important;
            transform: translateY(-1px);
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.22);
        }

        .sg-hero-live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #3bb77e;
            box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.25);
            flex-shrink: 0;
        }

        .sg-hero-info-pill {
            background: rgba(24, 24, 34, 0.72);
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.2);
        }

        .sg-hero-info-pill:hover {
            background: rgba(59, 183, 126, 0.95);
            border-color: transparent;
            color: #ffffff !important;
            transform: translateY(-1px);
        }

        /* Bottom Campus & CTA Bar */
        .sg-hero-bottom-bar {
            position: absolute;
            left: 20px;
            right: 20px;
            bottom: 18px;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 11px 16px;
            border-radius: 16px;
            background: rgba(20, 22, 32, 0.76);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.28);
        }

        .sg-hero-campus-group {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            min-width: 0;
        }

        .sg-hero-campus-heading {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 700;
            color: #86efac;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .sg-hero-campus-pills {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .sg-campus-chip {
            display: inline-flex !important;
            align-items: center;
            padding: 5px 11px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #ffffff !important;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none !important;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
        }

        .sg-campus-chip:hover {
            background: #3bb77e;
            border-color: #3bb77e;
            color: #ffffff !important;
            transform: translateY(-1px);
        }

        .sg-campus-chip--more {
            background: rgba(59, 183, 126, 0.22);
            border-color: rgba(134, 239, 172, 0.4);
            color: #bbf7d0 !important;
        }

        .sg-hero-cta-group {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .sg-hero-short-note {
            font-size: 12px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.78);
            white-space: nowrap;
        }

        .sg-hero-cta-btn {
            display: inline-flex !important;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 999px;
            background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            white-space: nowrap;
            box-shadow: 0 4px 14px rgba(59, 183, 126, 0.4);
            transition: filter 0.16s ease, transform 0.15s ease, box-shadow 0.16s ease;
        }

        .sg-hero-cta-btn:hover {
            filter: brightness(1.07);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(59, 183, 126, 0.55);
            color: #ffffff !important;
        }

        /* Premium Frosted Slider Arrows */
        .sg-hero-section .slider-arrow .slider-btn {
            width: 44px !important;
            height: 44px !important;
            line-height: 44px !important;
            border-radius: 50% !important;
            background: rgba(255, 255, 255, 0.92) !important;
            color: #253d4e !important;
            border: 1px solid rgba(15, 23, 42, 0.08) !important;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.18) !important;
            transition: all 0.18s ease !important;
            opacity: 0.92;
        }

        .sg-hero-section .slider-arrow .slider-btn:hover {
            background: #3bb77e !important;
            color: #ffffff !important;
            border-color: #3bb77e !important;
            transform: scale(1.06);
        }

        .sg-hero-section .slider-arrow .slider-btn.slider-prev {
            left: 14px !important;
        }

        .sg-hero-section .slider-arrow .slider-btn.slider-next {
            right: 14px !important;
        }

        /* Sleek Pill Dots Below Slider */
        .sg-hero-section .dot-style-1 ul {
            bottom: -28px !important;
            gap: 6px;
        }

        .sg-hero-section .dot-style-1 ul li button {
            width: 9px !important;
            height: 9px !important;
            border-radius: 999px !important;
            border: none !important;
            background: #cbd5e1 !important;
            transition: width 0.25s ease, background-color 0.25s ease !important;
        }

        .sg-hero-section .dot-style-1 ul li.slick-active button {
            width: 28px !important;
            background: #3bb77e !important;
        }
    </style>
@endif
<!--End hero slider-->
