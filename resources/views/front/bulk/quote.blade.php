@extends('front.master')
@section('content')
@section('title')
    Bulk Quote {{ $bulkRequest->quote_no }} — Smart Groceries
@endsection

@php
    $statusKeys = array_keys($statuses);
    $rawWa = (string) ($setting->support_phone ?? ($setting->phone_one ?? ''));
    $firstWa = trim(explode('/', $rawWa)[0] ?? $rawWa);
    $waDigits = preg_replace('/\D+/', '', $firstWa);
    if ($waDigits !== '' && str_starts_with($waDigits, '0')) {
        $waDigits = '233' . substr($waDigits, 1);
    }
    $waLink = $waDigits !== ''
        ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Hello Smart Groceries Bulk Team, following up on Quote ' . $bulkRequest->quote_no . '.')
        : 'javascript:;';

    $deliveryFee = (float) ($bulkRequest->delivery_fee ?? 0);
@endphp

<div class="sg-quote-page">
    <div class="container">
        {{-- Top Quote Header Card --}}
        <div class="sg-qp-card sg-qp-hero">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="sg-qp-badges">
                        <span class="sg-qp-no">SG BULK QUOTE &bull; {{ $bulkRequest->quote_no }}</span>
                        <span class="sg-qp-status">{{ $bulkRequest->statusLabel() }}</span>
                        <span class="sg-qp-mode">{{ ucfirst($bulkRequest->request_mode) }} Request</span>
                    </div>
                    <h1 class="sg-qp-heading">
                        {{ $bulkRequest->organisation_name ?: $bulkRequest->customer_name }}
                    </h1>
                    <p class="sg-qp-meta">
                        Submitted {{ $bulkRequest->created_at?->format('d M Y, h:i A') }}
                        &bull; Delivery: {{ $bulkRequest->delivery_location }} ({{ $bulkRequest->preferred_delivery_date?->format('d M Y') }})
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="sg-qp-btn sg-qp-btn--light">WhatsApp Bulk Team</a>
                    <a href="{{ route('bulk.order.index') }}" class="sg-qp-btn sg-qp-btn--outline">New Bulk Request</a>
                </div>
            </div>
        </div>

        {{-- 9-Stage Status Progress Tracker --}}
        <div class="sg-qp-card">
            <div class="sg-qp-sec-title">Order &amp; Quotation Progress</div>
            <div class="sg-qp-stepper">
                @foreach($statuses as $sKey => $sLabel)
                    @php
                        $idx = array_search($sKey, $statusKeys, true);
                        $isDone = $idx < $currentStepIndex;
                        $isCurrent = $idx === $currentStepIndex;
                    @endphp
                    <div class="sg-qp-step {{ $isDone ? 'is-done' : ($isCurrent ? 'is-current' : '') }}">
                        <span class="sg-qp-step-dot">{{ $idx + 1 }}</span>
                        <span class="sg-qp-step-label">{{ $sLabel }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        @if($bulkRequest->status === 'ready_for_delivery')
            <div class="sg-qp-card sg-qp-delivery-card">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div>
                        <span class="sg-qp-delivery-pill">Action Required &bull; Ready for Delivery</span>
                        <h3 class="sg-qp-delivery-title">Have You Received Your Bulk Order?</h3>
                        <p class="sg-qp-delivery-sub">
                            Only you can move this order to <strong>Delivered</strong>. Once you receive your items, confirm delivery and share a quick rating &amp; review for our team.
                        </p>
                    </div>
                </div>

                @if($errors->has('delivery_rating') || $errors->has('delivery_feedback'))
                    <div class="alert alert-danger rounded-3 mb-3" style="font-size: 13px;">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->get('delivery_rating') as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                            @foreach($errors->get('delivery_feedback') as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @guest
                    <div class="sg-qp-auth-gate mt-2">
                        <div>
                            <strong>Log in or create an account to confirm delivery &amp; submit feedback</strong>
                            <p>Sign in with your account so your confirmation and review for <strong>{{ $bulkRequest->quote_no }}</strong> are securely recorded.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('login') }}" class="sg-qp-btn sg-qp-btn--primary" data-sg-auth-modal="login">Log In to Confirm</a>
                            <a href="{{ route('register') }}" class="sg-qp-btn sg-qp-btn--outline-dark" data-sg-auth-modal="register">Create Account</a>
                        </div>
                    </div>
                @else
                    <form action="{{ route('bulk.order.quote.confirm_delivery', $bulkRequest->quote_no) }}" method="POST" class="sg-qp-delivery-form">
                        @csrf
                        <input type="hidden" name="delivery_rating" id="sgDeliveryRatingInput" value="{{ old('delivery_rating', 5) }}">

                        <div class="mb-3">
                            <label class="sg-qp-del-label">Rate Your Delivery Experience <span class="text-danger">*</span></label>
                            <div class="sg-qp-star-row" id="sgDeliveryStarRow" role="group" aria-label="Delivery rating">
                                @for($star = 1; $star <= 5; $star++)
                                    <button type="button"
                                            class="sg-qp-star-btn {{ (int) old('delivery_rating', 5) >= $star ? 'is-on' : '' }}"
                                            data-star="{{ $star }}"
                                            aria-label="{{ $star }} out of 5 stars">&#9733;</button>
                                @endfor
                                <span class="sg-qp-star-label" id="sgDeliveryStarLabel">5 / 5 &mdash; Excellent</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="sgDeliveryFeedbackInput" class="sg-qp-del-label">Review &amp; Feedback <span class="text-danger">*</span></label>
                            <textarea name="delivery_feedback"
                                      id="sgDeliveryFeedbackInput"
                                      rows="3"
                                      class="form-control sg-qp-del-textarea"
                                      required
                                      minlength="3"
                                      maxlength="1500"
                                      placeholder="Tell us about your delivery experience, timing, packaging, and product quality...">{{ old('delivery_feedback') }}</textarea>
                        </div>

                        <button type="submit" class="sg-qp-confirm-delivery-btn">
                            &#10004; Confirm Delivered &amp; Submit Feedback
                        </button>
                    </form>
                @endguest
            </div>
        @elseif($bulkRequest->status === 'delivered')
            @php
                $confirmedRating = max(1, min(5, (int) ($bulkRequest->delivery_rating ?? 5)));
            @endphp
            <div class="sg-qp-card sg-qp-delivered-summary">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <span class="sg-qp-delivery-pill is-done">&#10004; Order Delivered &mdash; Confirmed by You</span>
                        <h3 class="sg-qp-delivery-title mb-0">Thank You For Your Feedback!</h3>
                    </div>
                    <div class="sg-qp-delivered-stars" aria-label="{{ $confirmedRating }} out of 5 stars">
                        <span>{!! str_repeat('&#9733;', $confirmedRating) . str_repeat('&#9734;', 5 - $confirmedRating) !!}</span>
                        <small>{{ $confirmedRating }} / 5</small>
                    </div>
                </div>
                @if($bulkRequest->delivery_feedback)
                    <div class="sg-qp-delivered-comment">
                        "{{ $bulkRequest->delivery_feedback }}"
                    </div>
                @endif
                @if($bulkRequest->delivered_at)
                    <div class="sg-qp-delivered-date">
                        Confirmed delivered on {{ $bulkRequest->delivered_at->format('d M Y, h:i A') }}
                    </div>
                @endif
            </div>
        @endif

        <div class="row g-3">
            {{-- Left Column: Request Summary --}}
            <div class="col-lg-5">
                <div class="sg-qp-card h-100">
                    <div class="sg-qp-sec-title">Request Details</div>
                    <dl class="sg-qp-dl">
                        <div><dt>Customer</dt><dd>{{ $bulkRequest->customer_name }}</dd></div>
                        @if($bulkRequest->organisation_name)
                            <div><dt>Organisation</dt><dd>{{ $bulkRequest->organisation_name }}</dd></div>
                        @endif
                        <div><dt>Category</dt><dd>{{ $bulkRequest->bulk_order_type }}</dd></div>
                        <div><dt>Contact</dt><dd>{{ $bulkRequest->customer_phone }} &bull; {{ $bulkRequest->customer_email }}</dd></div>
                        <div><dt>Delivery Date</dt><dd>{{ $bulkRequest->preferred_delivery_date?->format('d M Y') }}</dd></div>
                        <div><dt>Location</dt><dd>{{ $bulkRequest->delivery_location }}</dd></div>
                        <div><dt>Method</dt><dd>{{ $bulkRequest->delivery_method }}</dd></div>
                        @if($bulkRequest->estimated_value_tier)
                            <div><dt>Estimated Tier</dt><dd>{{ $bulkRequest->estimated_value_tier }}</dd></div>
                        @endif
                        @if($bulkRequest->delivery_instructions)
                            <div><dt>Instructions</dt><dd>{{ $bulkRequest->delivery_instructions }}</dd></div>
                        @endif
                    </dl>

                    @if($bulkRequest->request_mode === 'event')
                        <div class="sg-qp-subbox">
                            <strong>Event Package Brief</strong>
                            <div>Attendance: {{ $bulkRequest->expected_attendance ?? 'N/A' }} &bull; Budget: {{ $bulkRequest->event_budget ?? 'N/A' }}</div>
                            @if($bulkRequest->event_food_required)<div><strong>Food:</strong> {{ $bulkRequest->event_food_required }}</div>@endif
                            @if($bulkRequest->event_drinks_required)<div><strong>Drinks:</strong> {{ $bulkRequest->event_drinks_required }}</div>@endif
                            @if($bulkRequest->event_snacks_required)<div><strong>Snacks:</strong> {{ $bulkRequest->event_snacks_required }}</div>@endif
                            @if($bulkRequest->event_other_requirements)<div><strong>Other:</strong> {{ $bulkRequest->event_other_requirements }}</div>@endif
                        </div>
                    @elseif($bulkRequest->items->isNotEmpty())
                        <div class="sg-qp-subbox">
                            <strong>Requested Product Lines ({{ $bulkRequest->items->count() }})</strong>
                            @foreach($bulkRequest->items as $rItem)
                                <div class="sg-qp-req-item">
                                    <span>
                                        <strong>{{ $rItem->product_name }}</strong>
                                        @if($rItem->brand_preference) ({{ $rItem->brand_preference }}) @endif
                                    </span>
                                    <small>{{ $rItem->quantity_needed }} {{ $rItem->unit }} &bull; {{ $rItem->quantity_range_pref }}</small>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($bulkRequest->customer_change_request)
                        <div class="alert alert-warning rounded-3 mt-3 mb-0" style="font-size: 12.5px;">
                            <strong>Your Change Request:</strong><br>
                            {{ $bulkRequest->customer_change_request }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column: Official Quotation Options & Order Acceptance --}}
            <div class="col-lg-7">
                <div class="sg-qp-card h-100">
                    <div class="sg-qp-sec-title">Official Quotation &amp; Quantity Options</div>

                    @if($optionGroups->isEmpty() && $bulkRequest->quoted_total === null)
                        <div class="sg-qp-pending">
                            <div class="sg-qp-pending-icon">&#9203;</div>
                            <h3>Quotation In Preparation</h3>
                            <p>
                                Thank you! Our procurement team is checking supplier availability, minimum bulk quantities, and best unit rates for your request.<br>
                                Target turnaround: <strong>{{ $bulkRequest->quote_turnaround }}</strong>.
                            </p>
                            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="sg-qp-btn sg-qp-btn--primary">
                                Message Bulk Team on WhatsApp
                            </a>
                        </div>
                    @else
                        @if($bulkRequest->quote_notes_customer)
                            <div class="alert alert-success rounded-3 mb-3" style="font-size: 13px;">
                                <strong>Note from Smart Groceries:</strong> {{ $bulkRequest->quote_notes_customer }}
                            </div>
                        @endif

                        <form action="{{ route('bulk.order.quote.accept', $bulkRequest->quote_no) }}" method="POST" id="sgAcceptQuoteForm">
                            @csrf

                            @foreach($optionGroups as $groupKey => $groupOptions)
                                @php
                                    $groupTitle = $groupOptions->first()->item_label;
                                    $hasSelected = $groupOptions->contains('is_selected', true);
                                @endphp
                                <div class="sg-qp-opt-group" data-opt-group="{{ $groupKey }}">
                                    <div class="sg-qp-opt-head">{{ $groupTitle }}</div>
                                    <div class="sg-qp-opt-grid">
                                        @foreach($groupOptions as $optIdx => $opt)
                                            @php
                                                $checked = $opt->is_selected || (!$hasSelected && $optIdx === 0);
                                            @endphp
                                            <label class="sg-qp-opt-card {{ $checked ? 'is-checked' : '' }}">
                                                <input type="radio"
                                                       name="selected_options[{{ $groupKey }}]"
                                                       value="{{ $opt->id }}"
                                                       class="sg-qp-opt-radio"
                                                       data-line-total="{{ (float) $opt->line_total }}"
                                                       {{ $checked ? 'checked' : '' }}
                                                       {{ $bulkRequest->payment_status === 'paid' ? 'disabled' : '' }}>
                                                <div class="sg-qp-opt-body">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="sg-qp-opt-code">Option {{ $opt->option_code }}</span>
                                                        <span class="sg-qp-opt-qty">{{ $opt->quantity }} {{ $opt->unit }}</span>
                                                    </div>
                                                    @if($opt->option_title)
                                                        <div class="sg-qp-opt-desc">{{ $opt->option_title }}</div>
                                                    @endif
                                                    <div class="sg-qp-opt-pricing">
                                                        <span>Unit: Gh {{ number_format((float)$opt->unit_price, 2) }}</span>
                                                        <strong>Gh {{ number_format((float)$opt->line_total, 2) }}</strong>
                                                    </div>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach

                            <div class="sg-qp-totals">
                                <div>
                                    <span>Selected Subtotal</span>
                                    <strong id="sgQuoteSubtotalDisplay">Gh {{ number_format((float)($bulkRequest->quoted_subtotal ?? 0), 2) }}</strong>
                                </div>
                                <div>
                                    <span>Delivery Fee</span>
                                    <strong>Gh {{ number_format($deliveryFee, 2) }}</strong>
                                </div>
                                <div class="is-grand">
                                    <span>Quotation Total</span>
                                    <strong id="sgQuoteTotalDisplay">Gh {{ number_format((float)($bulkRequest->quoted_total ?? 0), 2) }}</strong>
                                </div>
                            </div>

                            @if($bulkRequest->payment_status === 'paid')
                                <div class="alert alert-success rounded-3 mt-3 mb-0">
                                    <strong>&#10004; Payment Confirmed</strong>
                                    &bull; Ref: {{ $bulkRequest->payment_reference ?? 'Confirmed' }}
                                    @if($bulkRequest->paid_at) ({{ $bulkRequest->paid_at->format('d M Y, h:i A') }}) @endif
                                </div>
                            @elseif($bulkRequest->payment_status === 'arranged')
                                <div class="alert alert-info rounded-3 mt-3 mb-3">
                                    <strong>Quotation Accepted (Payment Arrangement)</strong> — Our bulk team will contact you to finalize payment &amp; delivery, or you can still pay online below.
                                </div>
                            @endif

                            @if($bulkRequest->payment_status !== 'paid')
                                @guest
                                    <div class="sg-qp-auth-gate">
                                        <div>
                                            <strong>Create an account or log in to place your order</strong>
                                            <p>As a guest you can view and track this quotation anytime. To accept this quotation and proceed with order placement/payment, sign in or register below — your quote <strong>{{ $bulkRequest->quote_no }}</strong> will automatically be linked to your account.</p>
                                        </div>
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="{{ route('register') }}" class="sg-qp-btn sg-qp-btn--primary" data-sg-auth-modal="register">Create Account &amp; Place Order</a>
                                            <a href="{{ route('login') }}" class="sg-qp-btn sg-qp-btn--outline-dark" data-sg-auth-modal="login">Log In</a>
                                        </div>
                                    </div>
                                @else
                                    <div class="sg-qp-actions">
                                        <button type="submit" name="payment_action" value="paystack" class="sg-qp-action-btn is-paystack">
                                            Accept Quote &amp; Pay with Paystack &rarr;
                                        </button>
                                        <button type="submit" name="payment_action" value="arrangement" class="sg-qp-action-btn is-arrange">
                                            Accept Quote (Payment Arrangement)
                                        </button>
                                    </div>
                                @endguest
                            @endif
                        </form>

                        @if($bulkRequest->payment_status !== 'paid')
                            <div class="sg-qp-change-wrap">
                                <button type="button" class="sg-qp-change-toggle" id="sgToggleChangeReqBtn">
                                    Request Changes to This Quotation &darr;
                                </button>
                                <form action="{{ route('bulk.order.quote.changes', $bulkRequest->quote_no) }}" method="POST" id="sgChangeReqForm" class="d-none mt-2">
                                    @csrf
                                    <textarea name="customer_change_request" rows="2" class="form-control mb-2" placeholder="Tell us what quantity, item or delivery detail you want adjusted..." required></textarea>
                                    <button type="submit" class="sg-qp-btn sg-qp-btn--outline-dark">Send Change Request</button>
                                </form>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .sg-quote-page {
        background: #f8fafc;
        padding: 24px 0 60px;
    }

    .sg-qp-card {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 18px;
        padding: 18px 20px;
        margin-bottom: 16px;
        box-shadow: 0 8px 22px -12px rgba(15, 23, 42, 0.1);
    }

    .sg-qp-hero {
        background: linear-gradient(135deg, #064e3b 0%, #15803d 65%, #3bb77e 100%);
        color: #ffffff;
        border: none;
    }

    .sg-qp-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 8px;
    }

    .sg-qp-no, .sg-qp-status, .sg-qp-mode {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
    }

    .sg-qp-no { background: rgba(255, 255, 255, 0.18); color: #ffffff; }
    .sg-qp-status { background: #dcfce7; color: #15803d; }
    .sg-qp-mode { background: rgba(15, 23, 42, 0.25); color: #ffffff; }

    .sg-qp-heading {
        font-size: clamp(20px, 2.5vw, 28px);
        font-weight: 900;
        color: #ffffff !important;
        margin: 0 0 4px;
    }

    .sg-qp-meta {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.88);
        margin: 0;
    }

    .sg-qp-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 800;
        text-decoration: none !important;
        border: none;
        cursor: pointer;
    }

    .sg-qp-btn--light { background: #ffffff; color: #15803d !important; }
    .sg-qp-btn--outline { background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.35); color: #ffffff !important; }
    .sg-qp-btn--primary { background: #15803d; color: #ffffff !important; }
    .sg-qp-btn--outline-dark { background: #f1f5f9; border: 1px solid #cbd5e1; color: #253d4e !important; }

    .sg-qp-sec-title {
        font-size: 14px;
        font-weight: 800;
        color: #253d4e;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 14px;
    }

    .sg-qp-stepper {
        display: grid;
        grid-template-columns: repeat(9, minmax(0, 1fr));
        gap: 6px;
    }

    @media (max-width: 991.98px) {
        .sg-qp-stepper {
            display: flex;
            overflow-x: auto;
            padding-bottom: 6px;
        }
        .sg-qp-step {
            flex: 0 0 92px;
        }
    }

    .sg-qp-step {
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
    }

    .sg-qp-step-dot {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .sg-qp-step.is-done .sg-qp-step-dot {
        background: #dcfce7;
        color: #15803d;
        border: 1.5px solid #86efac;
    }

    .sg-qp-step.is-current .sg-qp-step-dot {
        background: #15803d;
        color: #ffffff;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.25);
    }

    .sg-qp-step-label {
        font-size: 10.5px;
        font-weight: 700;
        color: #64748b;
        line-height: 1.2;
    }

    .sg-qp-step.is-current .sg-qp-step-label,
    .sg-qp-step.is-done .sg-qp-step-label {
        color: #15803d;
    }

    .sg-qp-dl {
        margin: 0;
        font-size: 13px;
    }

    .sg-qp-dl > div {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 6px 0;
        border-bottom: 1px dashed #e2e8f0;
    }

    .sg-qp-dl dt {
        color: #64748b;
        font-weight: 700;
    }

    .sg-qp-dl dd {
        margin: 0;
        color: #253d4e;
        font-weight: 700;
        text-align: right;
    }

    .sg-qp-subbox {
        margin-top: 14px;
        padding: 12px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        font-size: 12.5px;
    }

    .sg-qp-subbox > strong {
        display: block;
        color: #253d4e;
        margin-bottom: 6px;
    }

    .sg-qp-req-item {
        padding: 6px 0;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .sg-qp-req-item small {
        color: #64748b;
    }

    .sg-qp-pending {
        text-align: center;
        padding: 28px 14px;
    }

    .sg-qp-pending-icon {
        font-size: 36px;
        margin-bottom: 8px;
    }

    .sg-qp-pending h3 {
        font-size: 18px;
        font-weight: 800;
        color: #253d4e;
        margin-bottom: 6px;
    }

    .sg-qp-pending p {
        font-size: 13.5px;
        color: #64748b;
        margin-bottom: 16px;
    }

    .sg-qp-opt-group {
        margin-bottom: 14px;
        padding: 12px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .sg-qp-opt-head {
        font-size: 13.5px;
        font-weight: 800;
        color: #253d4e;
        margin-bottom: 8px;
    }

    .sg-qp-opt-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 10px;
    }

    .sg-qp-opt-card {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding: 14px 16px;
        border-radius: 12px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        cursor: pointer;
        margin: 0;
        transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    }

    .sg-qp-opt-card.is-checked {
        border-color: #3bb77e;
        background: #f0fdf4;
        box-shadow: 0 4px 12px rgba(59, 183, 126, 0.12);
    }

    .sg-qp-opt-card input[type="radio"] {
        width: 18px !important;
        height: 18px !important;
        min-width: 18px !important;
        min-height: 18px !important;
        padding: 0 !important;
        margin: 2px 0 0 0 !important;
        flex: 0 0 18px !important;
        border-radius: 50% !important;
        box-shadow: none !important;
        accent-color: #15803d;
        cursor: pointer;
    }

    .sg-qp-opt-body {
        flex: 1;
        min-width: 0;
    }

    .sg-qp-opt-code {
        display: inline-flex;
        align-items: center;
        padding: 2px 9px;
        border-radius: 999px;
        background: #dcfce7;
        font-size: 11.5px;
        font-weight: 800;
        color: #15803d;
    }

    .sg-qp-opt-qty {
        font-size: 13px;
        font-weight: 800;
        color: #253d4e;
    }

    .sg-qp-opt-desc {
        font-size: 12px;
        color: #64748b;
        margin: 5px 0 8px;
        line-height: 1.35;
    }

    .sg-qp-opt-pricing {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-top: 6px;
        padding-top: 8px;
        border-top: 1px dashed #e2e8f0;
        font-size: 12px;
        color: #475569;
    }

    .sg-qp-opt-pricing strong {
        color: #15803d;
        font-size: 15px;
        font-weight: 900;
    }

    .sg-qp-totals {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 12px 14px;
        margin-top: 12px;
    }

    .sg-qp-totals > div {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: #475569;
        padding: 3px 0;
    }

    .sg-qp-totals > div.is-grand {
        margin-top: 6px;
        padding-top: 8px;
        border-top: 1px dashed #cbd5e1;
        font-size: 16px;
        font-weight: 900;
        color: #15803d;
    }

    .sg-qp-auth-gate {
        margin-top: 14px;
        padding: 14px;
        border-radius: 14px;
        background: #f0fdf4;
        border: 1.5px solid #86efac;
    }

    .sg-qp-auth-gate strong {
        display: block;
        font-size: 14px;
        color: #15803d;
        margin-bottom: 4px;
    }

    .sg-qp-auth-gate p {
        font-size: 12.5px;
        color: #334155;
        margin-bottom: 10px;
        line-height: 1.45;
    }

    .sg-qp-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 14px;
    }

    button.sg-qp-action-btn {
        flex: 1 1 210px;
        height: 44px !important;
        min-height: 0 !important;
        padding: 0 16px !important;
        margin: 0 !important;
        line-height: 1 !important;
        border: none !important;
        border-radius: 12px !important;
        font-size: 13px !important;
        font-weight: 800 !important;
        cursor: pointer;
    }

    button.sg-qp-action-btn.is-paystack {
        background: linear-gradient(135deg, #15803d 0%, #3bb77e 100%) !important;
        color: #ffffff !important;
    }

    button.sg-qp-action-btn.is-arrange {
        background: #f1f5f9 !important;
        border: 1px solid #cbd5e1 !important;
        color: #253d4e !important;
    }

    .sg-qp-change-wrap {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed #e2e8f0;
    }

    button.sg-qp-change-toggle {
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
        height: auto !important;
        min-height: 0 !important;
        color: #b45309 !important;
        font-size: 12.5px !important;
        font-weight: 800 !important;
        cursor: pointer;
    }

    .sg-qp-delivery-card {
        background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
        border: 2px solid #3bb77e;
    }

    .sg-qp-delivered-summary {
        background: linear-gradient(135deg, #ecfdf5 0%, #f8fafc 100%);
        border: 1.5px solid #86efac;
    }

    .sg-qp-delivery-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 6px;
    }

    .sg-qp-delivery-pill.is-done {
        background: #15803d;
        color: #ffffff;
    }

    .sg-qp-delivery-title {
        font-size: 18px;
        font-weight: 900;
        color: #064e3b;
        margin: 0 0 4px;
    }

    .sg-qp-delivery-sub {
        font-size: 13px;
        color: #334155;
        margin: 0 0 10px;
        line-height: 1.45;
    }

    .sg-qp-del-label {
        display: block;
        font-size: 12.5px;
        font-weight: 800;
        color: #253d4e;
        margin-bottom: 6px;
    }

    .sg-qp-star-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    button.sg-qp-star-btn {
        width: 38px !important;
        height: 38px !important;
        min-height: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        border-radius: 10px !important;
        border: 1.5px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #cbd5e1 !important;
        font-size: 20px !important;
        line-height: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer;
        transition: transform 0.12s ease, border-color 0.12s ease, background-color 0.12s ease, color 0.12s ease;
    }

    button.sg-qp-star-btn:hover {
        background: #fffbeb !important;
        border-color: #f59e0b !important;
        color: #f59e0b !important;
        transform: translateY(-1px);
    }

    button.sg-qp-star-btn.is-on {
        background: #fef3c7 !important;
        border-color: #f59e0b !important;
        color: #d97706 !important;
    }

    .sg-qp-star-label {
        font-size: 13px;
        font-weight: 800;
        color: #15803d;
        margin-left: 6px;
    }

    .sg-qp-del-textarea {
        border-radius: 12px !important;
        border: 1.5px solid #cbd5e1 !important;
        background: #ffffff !important;
        padding: 10px 14px !important;
        font-size: 13.5px !important;
        min-height: 84px !important;
    }

    .sg-qp-del-textarea:focus {
        border-color: #3bb77e !important;
        box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.14) !important;
    }

    button.sg-qp-confirm-delivery-btn {
        height: 46px !important;
        min-height: 0 !important;
        padding: 0 22px !important;
        margin: 0 !important;
        border: none !important;
        border-radius: 12px !important;
        background: linear-gradient(135deg, #15803d 0%, #3bb77e 100%) !important;
        color: #ffffff !important;
        font-size: 13.5px !important;
        font-weight: 800 !important;
        line-height: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer;
        box-shadow: 0 8px 18px -6px rgba(21, 128, 61, 0.45);
    }

    button.sg-qp-confirm-delivery-btn:hover {
        background: linear-gradient(135deg, #166534 0%, #15803d 100%) !important;
        color: #ffffff !important;
    }

    .sg-qp-delivered-stars {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fef3c7;
        border: 1px solid #fcd34d;
        color: #d97706;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 15px;
        font-weight: 800;
    }

    .sg-qp-delivered-stars small {
        font-size: 12px;
        color: #92400e;
    }

    .sg-qp-delivered-comment {
        background: #ffffff;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 13.5px;
        color: #1e293b;
        line-height: 1.5;
        white-space: pre-line;
    }

    .sg-qp-delivered-date {
        margin-top: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #15803d;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var deliveryFee = {{ json_encode($deliveryFee) }};
    var subEl = document.getElementById('sgQuoteSubtotalDisplay');
    var totEl = document.getElementById('sgQuoteTotalDisplay');
    var radios = document.querySelectorAll('.sg-qp-opt-radio');

    function recalcQuote() {
        if (!radios.length) return;
        var sum = 0;
        radios.forEach(function (r) {
            var card = r.closest('.sg-qp-opt-card');
            if (card) card.classList.toggle('is-checked', r.checked);
            if (r.checked) {
                sum += parseFloat(r.getAttribute('data-line-total') || '0') || 0;
            }
        });
        if (subEl) subEl.textContent = 'Gh ' + sum.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (totEl) totEl.textContent = 'Gh ' + (sum + deliveryFee).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    radios.forEach(function (r) {
        r.addEventListener('change', recalcQuote);
    });
    if (radios.length) recalcQuote();

    var chBtn = document.getElementById('sgToggleChangeReqBtn');
    var chForm = document.getElementById('sgChangeReqForm');
    if (chBtn && chForm) {
        chBtn.addEventListener('click', function () {
            chForm.classList.toggle('d-none');
        });
    }

    var starInput = document.getElementById('sgDeliveryRatingInput');
    var starLabel = document.getElementById('sgDeliveryStarLabel');
    var starBtns = document.querySelectorAll('#sgDeliveryStarRow .sg-qp-star-btn');
    var ratingTexts = {
        1: '1 / 5 — Poor',
        2: '2 / 5 — Fair',
        3: '3 / 5 — Good',
        4: '4 / 5 — Very Good',
        5: '5 / 5 — Excellent'
    };

    function paintStars(val) {
        var num = parseInt(val || '5', 10) || 5;
        if (starInput) starInput.value = String(num);
        if (starLabel) starLabel.textContent = ratingTexts[num] || (num + ' / 5');
        starBtns.forEach(function (btn) {
            var s = parseInt(btn.getAttribute('data-star') || '0', 10);
            btn.classList.toggle('is-on', s <= num);
        });
    }

    if (starBtns.length) {
        paintStars(starInput ? starInput.value : 5);
        starBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                paintStars(btn.getAttribute('data-star'));
            });
        });
    }
});
</script>
@endsection
