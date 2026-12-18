@php
    $testimonialData = \Illuminate\Support\Facades\Cache::remember('home_student_testimonials', 600, function () {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('order_testimonials')) {
                return ['items' => collect(), 'avg' => '5.0', 'count' => 0];
            }

            $items = \App\Models\OrderTestimonial::with('user:id,name')
                ->where('status', 'approved')
                ->orderByDesc('approved_at')
                ->orderByDesc('id')
                ->limit(9)
                ->get();

            $count = \App\Models\OrderTestimonial::where('status', 'approved')->count();
            $avgRaw = $count > 0
                ? (float) \App\Models\OrderTestimonial::where('status', 'approved')->avg('rating')
                : 5.0;

            return [
                'items' => $items,
                'avg' => number_format($avgRaw, 1),
                'count' => $count,
            ];
        } catch (\Throwable $e) {
            return ['items' => collect(), 'avg' => '5.0', 'count' => 0];
        }
    });

    $studentTestimonials = $testimonialData['items'] ?? collect();
    $testimonialAvg = $testimonialData['avg'] ?? '5.0';
    $testimonialTotal = (int) ($testimonialData['count'] ?? 0);
    $showSummaryPill = \App\Models\SiteSetting::showTestimonialSummaryPill();
@endphp

@if($studentTestimonials->isNotEmpty())
<section class="sg-st-section" aria-label="Student testimonials">
    <div class="container">
        <div class="sg-st-shell">
            {{-- Header Spotlight --}}
            <div class="sg-st-header">
                <div class="sg-st-header-copy">
                    <span class="sg-st-eyebrow">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                        <span>Verified Student Testimonials</span>
                    </span>
                    <h2 class="sg-st-title">Loved by Students Across Campus</h2>
                    <p class="sg-st-subtitle">Real feedback shared by students after confirming delivery of their groceries.</p>
                </div>

                @if($showSummaryPill)
                <div class="sg-st-summary-pill">
                    <span class="sg-st-summary-stars" aria-hidden="true">&#9733;</span>
                    <strong>{{ $testimonialAvg }} / 5</strong>
                    <span class="sg-st-summary-sep">&bull;</span>
                    <span>{{ number_format($testimonialTotal) }} Verified {{ $testimonialTotal === 1 ? 'Delivery' : 'Deliveries' }}</span>
                </div>
                @endif
            </div>

            {{-- Desktop 3-Column Grid (up to 6 cards) --}}
            <div class="sg-st-desktop-grid">
                @foreach($studentTestimonials->take(6) as $testimonial)
                    @php
                        $rating = max(1, min(5, (int) ($testimonial->rating ?? 5)));
                    @endphp
                    <article class="sg-st-card">
                        <div class="sg-st-card-top">
                            <div class="sg-st-stars" aria-label="{{ $rating }} out of 5 stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="{{ $i <= $rating ? '#f59e0b' : '#e2e8f0' }}" stroke="{{ $i <= $rating ? '#f59e0b' : '#cbd5e1' }}" stroke-width="1.5">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="sg-st-quote-mark" aria-hidden="true">&ldquo;</span>
                        </div>

                        <p class="sg-st-quote">&ldquo;{{ \Illuminate\Support\Str::limit(trim((string) $testimonial->comment), 200) }}&rdquo;</p>

                        <div class="sg-st-author-row">
                            <div class="sg-st-author-left">
                                <span class="sg-st-avatar" aria-hidden="true">{{ $testimonial->initials }}</span>
                                <div class="sg-st-author-meta">
                                    <strong class="sg-st-author-name">{{ $testimonial->public_name }}</strong>
                                    <span class="sg-st-author-campus">{{ $testimonial->public_campus }}</span>
                                </div>
                            </div>
                            <span class="sg-st-verified-badge">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Verified Delivery</span>
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Mobile Horizontal Snap-Carousel --}}
            <div class="sg-st-mobile-rail" role="region" aria-label="Swipe student testimonials">
                @foreach($studentTestimonials as $testimonial)
                    @php
                        $rating = max(1, min(5, (int) ($testimonial->rating ?? 5)));
                    @endphp
                    <article class="sg-st-card sg-st-mobile-card">
                        <div class="sg-st-card-top">
                            <div class="sg-st-stars" aria-label="{{ $rating }} out of 5 stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="{{ $i <= $rating ? '#f59e0b' : '#e2e8f0' }}" stroke="{{ $i <= $rating ? '#f59e0b' : '#cbd5e1' }}" stroke-width="1.5">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="sg-st-verified-badge">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Verified</span>
                            </span>
                        </div>

                        <p class="sg-st-quote">&ldquo;{{ \Illuminate\Support\Str::limit(trim((string) $testimonial->comment), 175) }}&rdquo;</p>

                        <div class="sg-st-author-row">
                            <div class="sg-st-author-left">
                                <span class="sg-st-avatar" aria-hidden="true">{{ $testimonial->initials }}</span>
                                <div class="sg-st-author-meta">
                                    <strong class="sg-st-author-name">{{ $testimonial->public_name }}</strong>
                                    <span class="sg-st-author-campus">{{ $testimonial->public_campus }}</span>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Footer CTA Row --}}
            <div class="sg-st-footer">
                <a href="{{ route('shop.page') }}" class="sg-st-cta-primary">Shop Fresh Groceries &rarr;</a>
                <a href="{{ route('about_us') }}" class="sg-st-cta-link">About Us &amp; FAQ</a>
            </div>
        </div>
    </div>
</section>

<style>
    .sg-st-section {
        padding: 18px 0 26px;
        font-family: 'Inter', sans-serif;
    }
    .sg-st-shell {
        background: linear-gradient(135deg, #f0fdf4 0%, #fffdf7 55%, #f0fdf4 100%);
        border: 1px solid #d1fae5;
        border-radius: 24px;
        padding: 28px 28px 24px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.04);
    }
    .sg-st-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }
    .sg-st-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        line-height: 1.25;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #15803d;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
        padding: 5px 12px;
        border-radius: 999px;
        margin-bottom: 9px;
    }
    .sg-st-title {
        font-family: 'Outfit', sans-serif;
        font-size: 26px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 4px;
        line-height: 1.2;
    }
    .sg-st-subtitle {
        font-size: 13.5px;
        color: #475569;
        margin: 0;
        line-height: 1.45;
    }
    .sg-st-summary-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #ffffff;
        border: 1px solid #bbf7d0;
        border-radius: 999px;
        padding: 8px 16px;
        font-size: 13px;
        color: #253d4e;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        white-space: nowrap;
    }
    .sg-st-summary-stars {
        color: #f59e0b;
        font-size: 15px;
        line-height: 1;
    }
    .sg-st-summary-sep {
        color: #cbd5e1;
    }

    .sg-st-desktop-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }
    .sg-st-mobile-rail {
        display: none;
    }

    .sg-st-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.035);
    }
    .sg-st-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }
    .sg-st-stars {
        display: inline-flex;
        align-items: center;
        gap: 2px;
    }
    .sg-st-quote-mark {
        font-family: Georgia, serif;
        font-size: 28px;
        line-height: 1;
        color: #bbf7d0;
        font-weight: 700;
    }
    .sg-st-quote {
        font-size: 13.5px;
        line-height: 1.6;
        color: #334155;
        margin: 0 0 16px;
        flex: 1;
    }
    .sg-st-author-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px dashed #e2e8f0;
    }
    .sg-st-author-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .sg-st-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3bb77e 0%, #15803d 100%);
        color: #ffffff;
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .sg-st-author-meta {
        min-width: 0;
    }
    .sg-st-author-name {
        display: block;
        font-size: 13px;
        line-height: 1.25;
        font-weight: 700;
        color: #253d4e;
    }
    .sg-st-author-campus {
        display: block;
        font-size: 11.5px;
        line-height: 1.3;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .sg-st-verified-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 10.5px;
        line-height: 1.2;
        font-weight: 700;
        color: #15803d;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        padding: 3px 8px;
        border-radius: 999px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .sg-st-footer {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 20px;
    }
    .sg-st-cta-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 18px;
        border-radius: 10px;
        background: #3bb77e;
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
    }
    .sg-st-cta-primary:hover {
        background: #2ca36c;
    }
    .sg-st-cta-link {
        font-size: 13px;
        font-weight: 700;
        color: #253d4e !important;
        text-decoration: underline !important;
        text-underline-offset: 3px;
    }

    @media (max-width: 991px) {
        .sg-st-desktop-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .sg-st-section {
            padding: 12px 0 18px;
        }
        .sg-st-shell {
            padding: 18px 16px 18px;
            border-radius: 18px;
        }
        .sg-st-header {
            margin-bottom: 14px;
            gap: 10px;
        }
        .sg-st-title {
            font-size: 20px;
        }
        .sg-st-subtitle {
            font-size: 12.5px;
        }
        .sg-st-summary-pill {
            font-size: 12px;
            padding: 6px 12px;
        }
        .sg-st-desktop-grid {
            display: none;
        }
        .sg-st-mobile-rail {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 4px;
            scrollbar-width: none;
        }
        .sg-st-mobile-rail::-webkit-scrollbar {
            display: none;
        }
        .sg-st-mobile-card {
            flex: 0 0 84%;
            scroll-snap-align: start;
            padding: 16px;
        }
        .sg-st-footer {
            margin-top: 14px;
        }
    }
</style>
@endif
