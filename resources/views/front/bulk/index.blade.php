@extends('front.master')
@section('content')
@section('title')
    SG Bulk Purchase — Buy More, Save More | Smart Groceries
@endsection

@php
    $rawWa = (string) ($setting->support_phone ?? ($setting->phone_one ?? ''));
    $firstWa = trim(explode('/', $rawWa)[0] ?? $rawWa);
    $waDigits = preg_replace('/\D+/', '', $firstWa);
    if ($waDigits !== '' && str_starts_with($waDigits, '0')) {
        $waDigits = '233' . substr($waDigits, 1);
    }
    $waLink = $waDigits !== ''
        ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Hello Smart Groceries Bulk Team, I would like to inquire about a Bulk Purchase quotation.')
        : 'javascript:;';

    $defaultMode = old('request_mode', 'standard');
    $oldItems = old('items', [
        [
            'product_id' => '',
            'product_name' => '',
            'brand_preference' => '',
            'quantity_needed' => 10,
            'unit' => 'Carton',
            'quantity_range_pref' => 'My requested quantity',
            'allow_alternative' => '1',
            'special_instruction' => '',
        ],
    ]);
    $user = auth()->user();
    $cleanProfileVal = static function ($value): ?string {
        $trimmed = trim((string) ($value ?? ''));
        if ($trimmed === '' || in_array(strtolower($trimmed), ['n/a', 'na', '-', 'none', 'null'], true)) {
            return null;
        }
        return $trimmed;
    };

    $prefillName = $cleanProfileVal($user?->name);
    $prefillEmail = $cleanProfileVal($user?->email);
    $prefillPhone = $cleanProfileVal($user?->phone);
    $prefillHall = $cleanProfileVal($user?->hall);
    $prefillInstitution = $cleanProfileVal($user?->institution);
    $prefillLocation = $cleanProfileVal($user?->location);
    $prefillAddress = $cleanProfileVal($user?->address);

    $prefillOrg = $prefillHall ?: ($prefillInstitution ?: $prefillLocation);
    $deliveryParts = array_values(array_unique(array_filter([$prefillHall, $prefillLocation, $prefillInstitution])));
    $prefillDeliveryLocation = !empty($deliveryParts) ? implode(', ', $deliveryParts) : $prefillAddress;
    $prefillTrackContact = $prefillPhone ?: $prefillEmail;
@endphp

<div class="sg-bulk-page">
    {{-- Hero Banner --}}
    <section class="sg-bulk-hero">
        <div class="container">
            <div class="sg-bulk-hero-card">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="sg-bulk-eyebrow">
                            <span class="sg-bulk-dot"></span>
                            SG BULK PURCHASE
                        </span>
                        <h1 class="sg-bulk-hero-title">Buy More. Save More. Order Together. Let SG Handle the Rest.</h1>
                        <p class="sg-bulk-hero-lead">
                            <strong>Ordering for a Hall, Hostel, Association, Department, Event or Institution?</strong><br>
                            Tell us what you need, your preferred quantities and delivery requirements. SG will review your request and provide available bulk quantity options and a quotation.
                        </p>
                        <div class="sg-bulk-hero-ctas">
                            <a href="#sgBulkFormSection" class="sg-bulk-btn sg-bulk-btn--primary">
                                Request a Bulk Quote &darr;
                            </a>
                            <a href="#sgBulkGuide" class="sg-bulk-btn sg-bulk-btn--glass">
                                View Bulk Order Guide
                            </a>
                            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="sg-bulk-btn sg-bulk-btn--wa">
                                Contact Bulk Order Team
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="sg-bulk-track-box">
                            <div class="sg-bulk-track-head">
                                <strong>Already submitted a request?</strong>
                                <span>Check status or review your SG Bulk Quote using your Quote No. and phone/email.</span>
                            </div>
                            <form action="{{ route('bulk.order.track.lookup') }}" method="POST" class="sg-bulk-track-form">
                                @csrf
                                <div class="sg-btf-row">
                                    <input type="text"
                                           name="quote_no"
                                           placeholder="Quote No. (e.g. SG-BQ-0001)"
                                           required
                                           style="text-transform: uppercase;" />
                                </div>
                                <div class="sg-btf-row">
                                    <input type="text"
                                           name="contact"
                                           value="{{ old('contact', $prefillTrackContact) }}"
                                           placeholder="Phone number or email used"
                                           required />
                                </div>
                                <button type="submit" class="sg-bulk-track-submit">View My Quotation &amp; Track Status</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5-Step How It Works Guide --}}
    <section id="sgBulkGuide" class="sg-bulk-section">
        <div class="container">
            <div class="sg-bulk-sec-head">
                <span class="sg-bulk-sec-pill">How It Works (Bulk Order Guide)</span>
                <h2>5 Simple Steps From Request to Delivery</h2>
            </div>

            <div class="sg-bulk-steps-grid">
                <div class="sg-bulk-step-card">
                    <span class="sg-bulk-step-num">01</span>
                    <h3>Tell us what you need</h3>
                    <p>Select your products, quantities and preferred delivery details.</p>
                </div>
                <div class="sg-bulk-step-card">
                    <span class="sg-bulk-step-num">02</span>
                    <h3>SG checks availability &amp; minimum quantities</h3>
                    <p>We check product availability, minimum quantities, supplier availability and delivery requirements.</p>
                </div>
                <div class="sg-bulk-step-card">
                    <span class="sg-bulk-step-num">03</span>
                    <h3>Receive quotation options</h3>
                    <p>SG may provide different quantity options so you can compare the price and choose the option that works best for you.</p>
                </div>
                <div class="sg-bulk-step-card">
                    <span class="sg-bulk-step-num">04</span>
                    <h3>Confirm &amp; pay</h3>
                    <p>Choose <strong>Accept Quotation</strong> or request a change.</p>
                </div>
                <div class="sg-bulk-step-card">
                    <span class="sg-bulk-step-num">05</span>
                    <h3>Receive your order</h3>
                    <p>After confirmation and payment or agreed payment arrangements, SG prepares and delivers your order.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Bulk Purchase Levels + Quote Options A-D --}}
    <section class="sg-bulk-section sg-bulk-section--tinted">
        <div class="container">
            <div class="sg-bulk-sec-head">
                <span class="sg-bulk-sec-pill">Bulk Purchase Levels</span>
                <h2>Flexible Tiers For Groups, Events &amp; Institutions</h2>
                <p>Final prices depend on the selected products, available quantities, supplier pricing and stock.</p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="sg-bulk-tier-card">
                        <span class="sg-tier-badge">Tier 1</span>
                        <h3>BULK SAVER</h3>
                        <div class="sg-tier-amount">GHS 500+</div>
                        <p>For smaller group and bulk purchases.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="sg-bulk-tier-card is-featured">
                        <span class="sg-tier-badge">Popular</span>
                        <h3>BULK PLUS</h3>
                        <div class="sg-tier-amount">GHS 1,000+</div>
                        <p>For larger group and organisational purchases.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="sg-bulk-tier-card">
                        <span class="sg-tier-badge">Best Value</span>
                        <h3>BULK MAX</h3>
                        <div class="sg-tier-amount">GHS 2,000+</div>
                        <p>For large orders and the best available bulk purchasing opportunities.</p>
                    </div>
                </div>
            </div>

            <div class="sg-bulk-options-strip">
                <div class="sg-bulk-options-title">Your Quotation May Include Quantity vs. Price Options:</div>
                <div class="sg-bulk-options-grid">
                    <div><strong>Option A:</strong> Minimum available bulk quantity</div>
                    <div><strong>Option B:</strong> Medium bulk quantity</div>
                    <div><strong>Option C:</strong> Your requested quantity</div>
                    <div><strong>Option D:</strong> Higher quantity with a better available unit rate</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Start Your Bulk Order: View Bulk Products --}}
    @if($bulkProducts->isNotEmpty())
    <section id="sgBulkProducts" class="sg-bulk-section">
        <div class="container">
            <div class="sg-bulk-prod-top">
                <div>
                    <span class="sg-bulk-sec-pill">Selected Products</span>
                    <h2 class="mb-1">Start Your Bulk Order — View Bulk Products</h2>
                    <p class="text-muted mb-0" style="font-size: 13px;">Selected products only. Availability and quotation terms apply. Tap any item to add it straight into your request below.</p>
                </div>
                <div class="sg-bulk-prod-search">
                    <input type="text" id="sgBulkProdFilter" placeholder="Filter bulk products..." />
                </div>
            </div>

            <div class="sg-bulk-prod-rail" id="sgBulkProdRail">
                @foreach($bulkProducts as $bp)
                    @php
                        $bpPrice = ($bp->discount_price !== null && $bp->discount_price > 0)
                            ? ((100 - (float)$bp->discount_price) / 100) * (float)$bp->selling_price
                            : (float)$bp->selling_price;
                        $bpUnits = $bp->bulkUnitsList();
                        $bpUnit = $bpUnits[0] ?? 'Carton';
                    @endphp
                    <div class="sg-bp-card" data-bp-name="{{ strtolower($bp->product_name . ' ' . ($bp->category?->category_name ?? '')) }}">
                        <div class="sg-bp-media">
                            @if($bp->category)
                                <span class="sg-bp-cat">{{ $bp->category->category_name }}</span>
                            @endif
                            <img src="{{ asset($bp->product_thumbnail) }}" alt="{{ $bp->product_name }}" loading="lazy" />
                        </div>
                        <div class="sg-bp-name">{{ $bp->product_name }}</div>
                        <div class="sg-bp-price">Ref: Gh {{ number_format($bpPrice, 2) }} <small>/ unit</small></div>
                        <div class="sg-bp-units">{{ implode(' · ', $bpUnits) }}</div>
                        <button type="button"
                                class="sg-bp-add-btn"
                                data-add-bulk-id="{{ $bp->id }}"
                                data-add-bulk-name="{{ $bp->product_name }}"
                                data-add-bulk-unit="{{ $bpUnit }}"
                                data-add-bulk-units='@json($bpUnits)'>
                            + Add to Bulk Request
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Main Dynamic Bulk Request Builder --}}
    <section id="sgBulkFormSection" class="sg-bulk-section sg-bulk-section--tinted">
        <div class="container">
            <div class="sg-bulk-form-shell">
                <div class="sg-bulk-form-header">
                    <div>
                        <span class="sg-bulk-sec-pill">SG Bulk Purchase Request</span>
                        <h2>Request Your Custom Bulk Quotation</h2>
                        <p>Need groceries in larger quantities? Tell us what you need, how much you need and where you want it delivered. Our team handles Halls, Hostels, Departments, Associations, Monthly Essentials &amp; Event Refreshments.</p>
                    </div>
                    <div class="sg-bulk-mode-tabs" role="tablist" aria-label="Bulk Request Mode">
                        <button type="button"
                                class="sg-bulk-mode-tab {{ $defaultMode === 'standard' ? 'is-active' : '' }}"
                                data-bulk-mode-tab="standard">
                            Standard Bulk Products
                        </button>
                        <button type="button"
                                class="sg-bulk-mode-tab {{ $defaultMode === 'event' ? 'is-active' : '' }}"
                                data-bulk-mode-tab="event">
                            Event Package Request
                        </button>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 mb-4">
                        <strong>Please review the highlighted fields below:</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('bulk.order.store') }}" method="POST" id="sgBulkRequestForm">
                    @csrf
                    <input type="hidden" name="request_mode" id="sgBulkModeInput" value="{{ $defaultMode }}">

                    {{-- Section A: Customer & Group Info --}}
                    <div class="sg-bf-block">
                        <div class="sg-bf-block-head">
                            <span class="sg-bf-step">Section A</span>
                            <h3>Contact &amp; Organisation Details</h3>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="sg-bf-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name" class="sg-bf-control" required
                                       value="{{ old('customer_name', $prefillName) }}"
                                       placeholder="Your full name">
                            </div>
                            <div class="col-md-6">
                                <label class="sg-bf-label">Hall / Hostel / Organisation / Department</label>
                                <input type="text" name="organisation_name" class="sg-bf-control"
                                       value="{{ old('organisation_name', $prefillOrg) }}"
                                       placeholder="e.g. Commonwealth Hall, SRC, Computer Science Dept">
                            </div>
                            <div class="col-md-4">
                                <label class="sg-bf-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="customer_email" class="sg-bf-control" required
                                       value="{{ old('customer_email', $prefillEmail) }}"
                                       placeholder="Used to receive &amp; track quote">
                            </div>
                            <div class="col-md-4">
                                <label class="sg-bf-label">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                                <input type="text" name="customer_phone" class="sg-bf-control" required
                                       value="{{ old('customer_phone', $prefillPhone) }}"
                                       placeholder="e.g. 0548795583">
                            </div>
                            <div class="col-md-4">
                                <label class="sg-bf-label">Bulk Order Type <span class="text-danger">*</span></label>
                                <select name="bulk_order_type" id="sgBulkOrderTypeSelect" class="sg-bf-control" required>
                                    @foreach($orderTypes as $typeOption)
                                        <option value="{{ $typeOption }}" {{ old('bulk_order_type') === $typeOption ? 'selected' : '' }}>
                                            {{ $typeOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- STANDARD MODE: Section B + Section C --}}
                    <div id="sgBulkStandardSection" class="{{ $defaultMode === 'standard' ? '' : 'd-none' }}">
                        {{-- Section B: Estimated Bulk Value --}}
                        <div class="sg-bf-block">
                            <div class="sg-bf-block-head">
                                <span class="sg-bf-step">Section B</span>
                                <h3>What Is Your Estimated Bulk Purchase Value?</h3>
                            </div>
                            <div class="sg-bf-tier-radios">
                                @foreach($valueTiers as $tierVal => $tierLabel)
                                    <label class="sg-bf-radio-card">
                                        <input type="radio"
                                               name="estimated_value_tier"
                                               value="{{ $tierVal }}"
                                               class="sg-std-input"
                                               {{ old('estimated_value_tier', 'GHS 500 – GHS 999') === $tierVal ? 'checked' : '' }}>
                                        <span>
                                            <strong>{{ $tierVal }}</strong>
                                            <small>{{ $tierLabel }}</small>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Section C: Dynamic Product Request Blocks --}}
                        <div class="sg-bf-block">
                            <div class="sg-bf-block-head">
                                <span class="sg-bf-step">Section C</span>
                                <h3 class="mb-0">Products Needed</h3>
                                <small class="text-muted">Fill in Product #1 below, and use the card button below whenever you need to add Product #2, #3 or more.</small>
                            </div>

                            <div id="sgBulkItemsContainer" class="sg-bf-items-list">
                                @foreach($oldItems as $idx => $oldRow)
                                    <div class="sg-bf-item-card" data-item-index="{{ $idx }}">
                                        <div class="sg-bf-item-head">
                                            <strong class="sg-bf-item-title">Product #{{ $idx + 1 }}</strong>
                                            <button type="button" class="sg-bf-remove-item {{ count($oldItems) <= 1 ? 'd-none' : '' }}">Remove</button>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-md-5">
                                                <label class="sg-bf-label">Product <span class="text-danger">*</span></label>
                                                <select name="items[{{ $idx }}][product_id]" class="sg-bf-control sg-std-input sg-item-product-select">
                                                    <option value="">-- Select SG bulk product or enter custom below --</option>
                                                    @foreach($bulkProducts as $bp)
                                                        @php $bpUnitsList = $bp->bulkUnitsList(); @endphp
                                                        <option value="{{ $bp->id }}"
                                                                data-unit="{{ $bpUnitsList[0] ?? 'Carton' }}"
                                                                data-units='@json($bpUnitsList)'
                                                                {{ (string) ($oldRow['product_id'] ?? '') === (string) $bp->id ? 'selected' : '' }}>
                                                            {{ $bp->product_name }}
                                                        </option>
                                                    @endforeach
                                                    <option value="" {{ empty($oldRow['product_id']) && !empty($oldRow['product_name']) ? 'selected' : '' }}>Other / Custom Product Name</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="sg-bf-label">Custom Name / Spec (if not listed)</label>
                                                <input type="text"
                                                       name="items[{{ $idx }}][product_name]"
                                                       class="sg-bf-control sg-std-input sg-item-name-input"
                                                       value="{{ $oldRow['product_name'] ?? '' }}"
                                                       placeholder="Auto-filled from selection or type item">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="sg-bf-label">Brand / Preference <small class="text-muted">(Optional)</small></label>
                                                <input type="text"
                                                       name="items[{{ $idx }}][brand_preference]"
                                                       class="sg-bf-control sg-std-input"
                                                       value="{{ $oldRow['brand_preference'] ?? '' }}"
                                                       placeholder="e.g. Royal Aroma, Bel Aqua">
                                            </div>
                                            <div class="col-6 col-md-2">
                                                <label class="sg-bf-label">Quantity <span class="text-danger">*</span></label>
                                                <input type="number"
                                                       min="1"
                                                       name="items[{{ $idx }}][quantity_needed]"
                                                       class="sg-bf-control sg-std-input"
                                                       value="{{ $oldRow['quantity_needed'] ?? 10 }}"
                                                       required>
                                            </div>
                                            <div class="col-6 col-md-2">
                                                <label class="sg-bf-label">Unit <span class="text-danger">*</span></label>
                                                @php
                                                    $rowProduct = !empty($oldRow['product_id']) ? $bulkProducts->firstWhere('id', (int) $oldRow['product_id']) : null;
                                                    $rowUnits = $rowProduct ? $rowProduct->bulkUnitsList() : $units;
                                                    $rowDefaultUnit = $oldRow['unit'] ?? ($rowUnits[0] ?? 'Carton');
                                                @endphp
                                                <select name="items[{{ $idx }}][unit]" class="sg-bf-control sg-std-input sg-item-unit-select" required>
                                                    @foreach($rowUnits as $u)
                                                        <option value="{{ $u }}" {{ $rowDefaultUnit === $u ? 'selected' : '' }}>{{ $u }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="sg-bf-label">Quantity Range Consideration <span class="text-danger">*</span></label>
                                                <select name="items[{{ $idx }}][quantity_range_pref]" class="sg-bf-control sg-std-input" required>
                                                    @foreach($quantityRanges as $qr)
                                                        <option value="{{ $qr }}" {{ ($oldRow['quantity_range_pref'] ?? 'My requested quantity') === $qr ? 'selected' : '' }}>{{ $qr }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="sg-bf-label">Alternative Brand Acceptable?</label>
                                                <select name="items[{{ $idx }}][allow_alternative]" class="sg-bf-control sg-std-input">
                                                    <option value="1" {{ ($oldRow['allow_alternative'] ?? '1') === '1' ? 'selected' : '' }}>Yes</option>
                                                    <option value="0" {{ ($oldRow['allow_alternative'] ?? '1') === '0' ? 'selected' : '' }}>No</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <input type="text"
                                                       name="items[{{ $idx }}][special_instruction]"
                                                       class="sg-bf-control sg-std-input"
                                                       value="{{ $oldRow['special_instruction'] ?? '' }}"
                                                       placeholder="Special instruction for this product (optional)">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" id="sgAddBulkItemRow" class="sg-bf-add-card-btn">
                                <span class="sg-bf-add-card-plus">+</span>
                                <span id="sgAddBulkItemLabel">Add Product #{{ count($oldItems) + 1 }}</span>
                            </button>

                            <div class="sg-bf-wa-tip">
                                <span>Have a very large spreadsheet or 15+ lines?</span>
                                <a href="{{ $waLink }}" target="_blank" rel="noopener">Chat with the SG Bulk Team on WhatsApp &rarr;</a>
                            </div>
                        </div>
                    </div>

                    {{-- EVENT MODE: Event Package Builder --}}
                    <div id="sgBulkEventSection" class="{{ $defaultMode === 'event' ? '' : 'd-none' }}">
                        <div class="sg-bf-block">
                            <div class="sg-bf-block-head d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <span class="sg-bf-step">Event Package</span>
                                    <h3 class="mb-0">Seminars, Workshops, Programmes &amp; Conferences</h3>
                                    <small class="text-muted">Instead of sourcing everything separately, let SG become your procurement partner.</small>
                                </div>
                                <button type="button" id="sgFill100EventBtn" class="sg-bf-add-row-btn">
                                    Fill 100-Person Refreshment Sample
                                </button>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="sg-bf-label">Expected Attendance <span class="text-danger">*</span></label>
                                    <input type="number" min="5" name="expected_attendance" id="sgEventAttendance"
                                           class="sg-bf-control sg-evt-input"
                                           value="{{ old('expected_attendance') }}"
                                           placeholder="e.g. 100">
                                </div>
                                <div class="col-md-6">
                                    <label class="sg-bf-label">Estimated Event Budget <span class="text-danger">*</span></label>
                                    <input type="text" name="event_budget" id="sgEventBudget"
                                           class="sg-bf-control sg-evt-input"
                                           value="{{ old('event_budget') }}"
                                           placeholder="e.g. GHS 2,500">
                                </div>
                                <div class="col-md-6">
                                    <label class="sg-bf-label">Food / Staples Required</label>
                                    <textarea name="event_food_required" id="sgEventFood" rows="2" class="sg-bf-control sg-evt-input" placeholder="e.g. Rice, cooking oil, noodles, chicken...">{{ old('event_food_required') }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="sg-bf-label">Water &amp; Soft Drinks Required</label>
                                    <textarea name="event_drinks_required" id="sgEventDrinks" rows="2" class="sg-bf-control sg-evt-input" placeholder="e.g. Bottled water (packs), malt, soda...">{{ old('event_drinks_required') }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="sg-bf-label">Biscuits &amp; Snacks Required</label>
                                    <textarea name="event_snacks_required" id="sgEventSnacks" rows="2" class="sg-bf-control sg-evt-input" placeholder="e.g. Assorted biscuits, pastries, chips...">{{ old('event_snacks_required') }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="sg-bf-label">Other Event Requirements</label>
                                    <textarea name="event_other_requirements" id="sgEventOther" rows="2" class="sg-bf-control sg-evt-input" placeholder="Cups, napkins, packs, branding or timing instructions...">{{ old('event_other_requirements') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section D: Delivery --}}
                    <div class="sg-bf-block">
                        <div class="sg-bf-block-head">
                            <span class="sg-bf-step">Section D</span>
                            <h3>Delivery Details</h3>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="sg-bf-label">Preferred Delivery Date <span class="text-danger">*</span></label>
                                <input type="date" name="preferred_delivery_date" class="sg-bf-control"
                                       min="{{ date('Y-m-d') }}"
                                       value="{{ old('preferred_delivery_date', date('Y-m-d', strtotime('+2 days'))) }}"
                                       required>
                            </div>
                            <div class="col-md-4">
                                <label class="sg-bf-label">Delivery Location <span class="text-danger">*</span></label>
                                <input type="text" name="delivery_location" id="sgBulkDeliveryLocation" list="sgBulkCampusList" class="sg-bf-control"
                                       value="{{ old('delivery_location', $prefillDeliveryLocation) }}"
                                       placeholder="Campus / Hall / Event venue" required>
                                <datalist id="sgBulkCampusList">
                                    @foreach($campuses as $campusName)
                                        <option value="{{ $campusName }}"></option>
                                    @endforeach
                                </datalist>
                                @if($campuses->isNotEmpty())
                                    <div class="sg-bf-campus-chips mt-2">
                                        @foreach($campuses->take(5) as $campusName)
                                            <button type="button" class="sg-bf-campus-btn" data-pick-location="{{ $campusName }}">{{ $campusName }}</button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <label class="sg-bf-label">Preferred Delivery Method <span class="text-danger">*</span></label>
                                <select name="delivery_method" class="sg-bf-control" required>
                                    @foreach($deliveryMethods as $dm)
                                        <option value="{{ $dm }}" {{ old('delivery_method', 'SG Delivery') === $dm ? 'selected' : '' }}>{{ $dm }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="sg-bf-label">Special Delivery Instructions <small class="text-muted">(Optional)</small></label>
                                <textarea name="delivery_instructions" rows="2" class="sg-bf-control" placeholder="Gate directions, contact person at drop-off, unload notes...">{{ old('delivery_instructions') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Section E: Final Confirmation --}}
                    <div class="sg-bf-block mb-0">
                        <div class="sg-bf-block-head">
                            <span class="sg-bf-step">Section E</span>
                            <h3>Confirmation &amp; Turnaround</h3>
                        </div>
                        <div class="mb-3">
                            <label class="sg-bf-label">When would you like to receive the quotation? <span class="text-danger">*</span></label>
                            <div class="sg-bf-turnaround-row">
                                @foreach($turnarounds as $ta)
                                    <label class="sg-bf-pill-radio">
                                        <input type="radio" name="quote_turnaround" value="{{ $ta }}" {{ old('quote_turnaround', 'Within 24 hours') === $ta ? 'checked' : '' }}>
                                        <span>{{ $ta }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <label class="sg-bf-ack">
                            <input type="checkbox" name="acknowledged" value="1" required {{ old('acknowledged') ? 'checked' : '' }}>
                            <span>
                                I understand that submitting this form is a request for a quotation and does not automatically confirm my order. SG will first confirm availability, quantities, pricing and delivery arrangements.
                            </span>
                        </label>

                        <div class="mt-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <span class="text-muted" style="font-size: 12.5px;">
                                You'll receive a unique <strong>SG-BQ-XXXX</strong> tracking number immediately after submission.
                            </span>
                            <button type="submit" class="sg-bulk-submit-btn">
                                Submit Bulk Quote Request &rarr;
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<style>
    .sg-bulk-page {
        background: #f8fafc;
        padding-bottom: 48px;
    }

    .sg-bulk-hero {
        padding: 20px 0 12px;
    }

    .sg-bulk-hero-card {
        background: linear-gradient(135deg, #064e3b 0%, #15803d 55%, #3bb77e 100%);
        border-radius: 24px;
        padding: 28px 26px;
        color: #ffffff;
        box-shadow: 0 22px 50px -16px rgba(6, 78, 59, 0.4);
    }

    .sg-bulk-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.25);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        margin-bottom: 12px;
    }

    .sg-bulk-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #86efac;
        box-shadow: 0 0 0 3px rgba(134, 239, 172, 0.25);
    }

    .sg-bulk-hero-title {
        font-size: clamp(24px, 3.2vw, 36px);
        font-weight: 900;
        line-height: 1.15;
        color: #ffffff !important;
        margin: 0 0 12px;
    }

    .sg-bulk-hero-lead {
        font-size: 14.5px;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.92);
        margin-bottom: 18px;
    }

    .sg-bulk-hero-ctas {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .sg-bulk-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none !important;
        transition: transform 0.15s ease, filter 0.15s ease;
    }

    .sg-bulk-btn:hover {
        transform: translateY(-1px);
        filter: brightness(1.04);
    }

    .sg-bulk-btn--primary {
        background: #ffffff;
        color: #15803d !important;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
    }

    .sg-bulk-btn--glass {
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.34);
        color: #ffffff !important;
    }

    .sg-bulk-btn--wa {
        background: #dcfce7;
        color: #065f46 !important;
    }

    .sg-bulk-track-box {
        background: rgba(255, 255, 255, 0.97);
        border-radius: 18px;
        padding: 18px;
        color: #253d4e;
        box-shadow: 0 18px 40px -12px rgba(15, 23, 42, 0.28);
    }

    .sg-bulk-track-head strong {
        display: block;
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }

    .sg-bulk-track-head span {
        display: block;
        font-size: 12px;
        color: #64748b;
        margin: 4px 0 12px;
        line-height: 1.4;
    }

    .sg-bulk-track-form .sg-btf-row {
        margin-bottom: 8px;
    }

    .sg-bulk-track-form input {
        width: 100%;
        height: 40px !important;
        padding: 0 12px !important;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 13px;
        font-weight: 600;
        color: #253d4e;
    }

    button.sg-bulk-track-submit {
        width: 100%;
        height: 40px !important;
        min-height: 0 !important;
        padding: 0 14px !important;
        margin: 0 !important;
        line-height: 1 !important;
        border: none !important;
        border-radius: 10px !important;
        background: linear-gradient(135deg, #351313 0%, #6d2121 100%) !important;
        color: #ffffff !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        cursor: pointer;
    }

    @media (max-width: 767.98px) {
        .sg-bulk-hero {
            padding: 10px 0 8px;
        }
        .sg-bulk-hero-card {
            padding: 18px 15px;
            border-radius: 20px;
        }
        .sg-bulk-hero-card > .row {
            --bs-gutter-y: 1rem;
        }
        .sg-bulk-eyebrow {
            font-size: 10px;
            padding: 4px 10px;
            margin-bottom: 8px;
        }
        .sg-bulk-hero-title {
            font-size: 21px;
            line-height: 1.22;
            margin-bottom: 8px;
        }
        .sg-bulk-hero-lead {
            font-size: 12.5px;
            line-height: 1.48;
            margin-bottom: 14px;
        }
        .sg-bulk-hero-ctas {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }
        .sg-bulk-hero-ctas .sg-bulk-btn--primary {
            grid-column: 1 / -1;
            width: 100%;
            height: 42px;
            padding: 0 14px;
            font-size: 13.5px;
        }
        .sg-bulk-hero-ctas .sg-bulk-btn--glass,
        .sg-bulk-hero-ctas .sg-bulk-btn--wa {
            width: 100%;
            min-height: 38px;
            padding: 6px 8px;
            font-size: 11.5px;
            line-height: 1.2;
            text-align: center;
        }
        .sg-bulk-track-box {
            padding: 14px;
            border-radius: 15px;
        }
        .sg-bulk-track-head strong {
            font-size: 13.5px;
        }
        .sg-bulk-track-head span {
            font-size: 11.5px;
            margin: 3px 0 10px;
        }
        .sg-bulk-track-form input {
            height: 38px;
            font-size: 12.5px;
            padding: 0 11px;
        }
        button.sg-bulk-track-submit {
            height: 38px !important;
            font-size: 12.5px !important;
        }
    }

    .sg-bulk-section {
        padding: 28px 0;
    }

    .sg-bulk-section--tinted {
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }

    .sg-bulk-sec-head {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 22px;
    }

    .sg-bulk-sec-pill {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #15803d;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
    }

    .sg-bulk-sec-head h2,
    .sg-bulk-prod-top h2,
    .sg-bulk-form-header h2 {
        font-size: clamp(20px, 2.2vw, 26px);
        font-weight: 800;
        color: #253d4e;
        margin-bottom: 6px;
    }

    .sg-bulk-sec-head p {
        font-size: 13.5px;
        color: #64748b;
        margin: 0;
    }

    .sg-bulk-steps-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
    }

    @media (max-width: 991.98px) {
        .sg-bulk-steps-grid {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x proximity;
            padding-bottom: 6px;
        }
        .sg-bulk-step-card {
            flex: 0 0 220px;
            scroll-snap-align: start;
        }
    }

    .sg-bulk-step-card {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 16px;
        padding: 16px 14px;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.04);
    }

    .sg-bulk-step-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #ecfdf5;
        color: #15803d;
        font-size: 13px;
        font-weight: 900;
        margin-bottom: 10px;
    }

    .sg-bulk-step-card h3 {
        font-size: 14px;
        font-weight: 800;
        color: #253d4e;
        margin: 0 0 6px;
        line-height: 1.3;
    }

    .sg-bulk-step-card p {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.45;
        margin: 0;
    }

    .sg-bulk-tier-card {
        height: 100%;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 18px;
        padding: 20px;
        text-align: center;
    }

    .sg-bulk-tier-card.is-featured {
        background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
        border-color: #3bb77e;
        box-shadow: 0 12px 26px rgba(59, 183, 126, 0.14);
    }

    .sg-tier-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        background: #e2e8f0;
        color: #334155;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .sg-bulk-tier-card.is-featured .sg-tier-badge {
        background: #3bb77e;
        color: #ffffff;
    }

    .sg-bulk-tier-card h3 {
        font-size: 15px;
        font-weight: 900;
        color: #253d4e;
        margin: 0 0 4px;
    }

    .sg-tier-amount {
        font-size: 24px;
        font-weight: 900;
        color: #15803d;
        margin-bottom: 6px;
    }

    .sg-bulk-tier-card p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .sg-bulk-options-strip {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        padding: 14px 18px;
    }

    .sg-bulk-options-title {
        font-size: 12.5px;
        font-weight: 800;
        color: #253d4e;
        margin-bottom: 8px;
    }

    .sg-bulk-options-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 8px;
        font-size: 12.5px;
        color: #475569;
    }

    .sg-bulk-prod-top {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .sg-bulk-prod-search input {
        width: 240px;
        max-width: 100%;
        height: 40px !important;
        padding: 0 14px !important;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 13px;
    }

    .sg-bulk-prod-rail {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        scroll-snap-type: x proximity;
        padding-bottom: 8px;
    }

    .sg-bp-card {
        flex: 0 0 185px;
        scroll-snap-align: start;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 16px;
        padding: 10px;
        display: flex;
        flex-direction: column;
        text-align: center;
    }

    .sg-bp-media {
        position: relative;
        aspect-ratio: 1 / 1;
        background: #f8fafc;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        margin-bottom: 8px;
        overflow: hidden;
    }

    .sg-bp-media img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .sg-bp-cat {
        position: absolute;
        top: 6px;
        right: 6px;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 2px 7px;
        font-size: 10px;
        font-weight: 700;
        color: #475569;
    }

    .sg-bp-name {
        font-size: 13px;
        font-weight: 700;
        color: #253d4e;
        line-height: 1.3;
        min-height: 34px;
        margin-bottom: 4px;
    }

    .sg-bp-price {
        font-size: 12.5px;
        font-weight: 800;
        color: #15803d;
        margin-bottom: 4px;
    }

    .sg-bp-units {
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .sg-bp-price small {
        font-weight: 600;
        color: #64748b;
    }

    button.sg-bp-add-btn {
        margin-top: auto;
        width: 100%;
        height: 34px !important;
        min-height: 0 !important;
        padding: 0 10px !important;
        border: none !important;
        border-radius: 999px !important;
        background: #ecfdf5 !important;
        color: #15803d !important;
        font-size: 11.5px !important;
        font-weight: 800 !important;
        line-height: 1 !important;
        cursor: pointer;
    }

    button.sg-bp-add-btn:hover {
        background: #3bb77e !important;
        color: #ffffff !important;
    }

    .sg-bulk-form-shell {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 22px;
        padding: 22px;
        box-shadow: 0 16px 36px -14px rgba(15, 23, 42, 0.1);
    }

    .sg-bulk-form-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 20px;
    }

    .sg-bulk-form-header p {
        font-size: 13.5px;
        color: #64748b;
        max-width: 640px;
        margin: 0;
    }

    .sg-bulk-mode-tabs {
        display: inline-flex;
        padding: 4px;
        border-radius: 12px;
        background: #e2e8f0;
        gap: 4px;
    }

    button.sg-bulk-mode-tab {
        height: 38px !important;
        min-height: 0 !important;
        padding: 0 14px !important;
        margin: 0 !important;
        border: none !important;
        border-radius: 9px !important;
        background: transparent !important;
        color: #475569 !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        cursor: pointer;
    }

    button.sg-bulk-mode-tab.is-active {
        background: #ffffff !important;
        color: #15803d !important;
        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.1);
    }

    .sg-bf-block {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
        margin-bottom: 16px;
    }

    .sg-bf-block-head {
        margin-bottom: 12px;
    }

    .sg-bf-step {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #15803d;
        background: #ecfdf5;
        padding: 2px 8px;
        border-radius: 999px;
        margin-bottom: 4px;
    }

    .sg-bf-block-head h3 {
        font-size: 16px;
        font-weight: 800;
        color: #253d4e;
        margin: 0;
    }

    .sg-bf-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 5px;
    }

    .sg-bf-control {
        width: 100%;
        min-height: 42px !important;
        height: auto !important;
        padding: 8px 12px !important;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        background: #f8fafc;
        color: #253d4e;
        font-size: 13.5px;
        font-weight: 600;
    }

    input.sg-bf-control,
    select.sg-bf-control {
        height: 42px !important;
    }

    .sg-bf-control:focus {
        outline: none;
        background: #ffffff;
        border-color: #3bb77e;
        box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.14);
    }

    .sg-bf-tier-radios {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    @media (max-width: 767.98px) {
        .sg-bf-tier-radios {
            grid-template-columns: 1fr;
        }
        .sg-bulk-form-shell {
            padding: 14px;
        }
    }

    .sg-bf-radio-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        border-radius: 12px;
        border: 1.5px solid #cbd5e1;
        background: #f8fafc;
        cursor: pointer;
        margin: 0;
    }

    .sg-bf-radio-card input {
        width: 18px !important;
        height: 18px !important;
        min-width: 18px !important;
        min-height: 18px !important;
        padding: 0 !important;
        margin: 0 !important;
        flex: 0 0 18px !important;
        box-shadow: none !important;
        accent-color: #3bb77e;
        cursor: pointer;
    }

    .sg-bf-radio-card strong {
        display: block;
        font-size: 13.5px;
        color: #253d4e;
    }

    .sg-bf-radio-card small {
        display: block;
        font-size: 11.5px;
        color: #64748b;
    }

    .sg-bf-items-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .sg-bf-item-card {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 14px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .sg-bf-item-card.is-flash {
        border-color: #3bb77e;
        box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.22);
    }

    .sg-bf-item-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .sg-bf-item-title {
        font-size: 13.5px;
        font-weight: 800;
        color: #15803d;
    }

    button.sg-bf-add-row-btn {
        height: 36px !important;
        min-height: 0 !important;
        padding: 0 14px !important;
        margin: 0 !important;
        border-radius: 999px !important;
        border: 1px solid #86efac !important;
        background: #ecfdf5 !important;
        color: #15803d !important;
        font-size: 12.5px !important;
        font-weight: 800 !important;
        line-height: 1 !important;
        cursor: pointer;
    }

    button.sg-bf-add-card-btn {
        width: 100% !important;
        height: 48px !important;
        min-height: 0 !important;
        padding: 0 16px !important;
        margin: 12px 0 0 0 !important;
        border-radius: 14px !important;
        border: 2px dashed #86efac !important;
        background: #f0fdf4 !important;
        color: #15803d !important;
        font-size: 13.5px !important;
        font-weight: 800 !important;
        line-height: 1 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    button.sg-bf-add-card-btn:hover {
        background: #dcfce7 !important;
        border-color: #3bb77e !important;
        color: #065f46 !important;
    }

    .sg-bf-add-card-plus {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #15803d;
        color: #ffffff;
        font-size: 15px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    button.sg-bf-remove-item {
        height: 28px !important;
        min-height: 0 !important;
        padding: 0 10px !important;
        margin: 0 !important;
        border-radius: 999px !important;
        border: 1px solid #fecaca !important;
        background: #fef2f2 !important;
        color: #dc2626 !important;
        font-size: 11.5px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        cursor: pointer;
    }

    .sg-bf-wa-tip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: 12px;
        padding: 10px 12px;
        border-radius: 10px;
        background: #f0fdf4;
        border: 1px dashed #86efac;
        font-size: 12.5px;
        color: #334155;
    }

    .sg-bf-wa-tip a {
        font-weight: 800;
        color: #15803d !important;
        text-decoration: none !important;
    }

    .sg-bf-campus-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    button.sg-bf-campus-btn {
        height: auto !important;
        min-height: 0 !important;
        padding: 3px 9px !important;
        margin: 0 !important;
        border-radius: 999px !important;
        border: 1px solid #cbd5e1 !important;
        background: #f1f5f9 !important;
        color: #334155 !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
        cursor: pointer;
    }

    .sg-bf-turnaround-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .sg-bf-pill-radio {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 999px;
        border: 1.5px solid #cbd5e1;
        background: #f8fafc;
        font-size: 13px;
        font-weight: 700;
        color: #253d4e;
        cursor: pointer;
        margin: 0;
    }

    .sg-bf-pill-radio input {
        width: 18px !important;
        height: 18px !important;
        min-width: 18px !important;
        min-height: 18px !important;
        padding: 0 !important;
        margin: 0 !important;
        flex: 0 0 18px !important;
        box-shadow: none !important;
        accent-color: #3bb77e;
        cursor: pointer;
    }

    .sg-bf-ack {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #fefce8;
        border: 1px solid #fde047;
        font-size: 12.5px;
        font-weight: 600;
        color: #713f12;
        line-height: 1.45;
        cursor: pointer;
        margin: 0;
    }

    .sg-bf-ack input {
        width: 18px !important;
        height: 18px !important;
        min-width: 18px !important;
        min-height: 18px !important;
        padding: 0 !important;
        margin: 2px 0 0 0 !important;
        flex: 0 0 18px !important;
        box-shadow: none !important;
        accent-color: #15803d;
        cursor: pointer;
    }

    button.sg-bulk-submit-btn {
        height: 46px !important;
        min-height: 0 !important;
        padding: 0 24px !important;
        margin: 0 !important;
        border: none !important;
        border-radius: 12px !important;
        background: linear-gradient(135deg, #15803d 0%, #3bb77e 100%) !important;
        color: #ffffff !important;
        font-size: 14.5px !important;
        font-weight: 800 !important;
        line-height: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-shadow: 0 10px 22px rgba(21, 128, 61, 0.28) !important;
        cursor: pointer;
    }

    button.sg-bulk-submit-btn:hover {
        filter: brightness(1.06);
        background: linear-gradient(135deg, #15803d 0%, #3bb77e 100%) !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modeInput = document.getElementById('sgBulkModeInput');
    var stdSection = document.getElementById('sgBulkStandardSection');
    var evtSection = document.getElementById('sgBulkEventSection');
    var modeTabs = document.querySelectorAll('[data-bulk-mode-tab]');
    var container = document.getElementById('sgBulkItemsContainer');
    var addRowBtn = document.getElementById('sgAddBulkItemRow');
    var orderTypeSelect = document.getElementById('sgBulkOrderTypeSelect');

    function setMode(mode) {
        if (!modeInput || !stdSection || !evtSection) return;
        modeInput.value = mode;
        var isEvent = mode === 'event';

        stdSection.classList.toggle('d-none', isEvent);
        evtSection.classList.toggle('d-none', !isEvent);

        modeTabs.forEach(function (tab) {
            tab.classList.toggle('is-active', tab.getAttribute('data-bulk-mode-tab') === mode);
        });

        stdSection.querySelectorAll('.sg-std-input').forEach(function (el) {
            el.disabled = isEvent;
        });
        evtSection.querySelectorAll('.sg-evt-input').forEach(function (el) {
            el.disabled = !isEvent;
        });

        var evtAttendance = document.getElementById('sgEventAttendance');
        var evtBudget = document.getElementById('sgEventBudget');
        if (evtAttendance) evtAttendance.required = isEvent;
        if (evtBudget) evtBudget.required = isEvent;

        if (isEvent && orderTypeSelect && orderTypeSelect.value !== 'Event') {
            orderTypeSelect.value = 'Event';
        }
    }

    modeTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            setMode(tab.getAttribute('data-bulk-mode-tab'));
        });
    });
    setMode(modeInput ? modeInput.value : 'standard');

    function renumberRows() {
        if (!container) return;
        var cards = container.querySelectorAll('.sg-bf-item-card');
        cards.forEach(function (card, idx) {
            card.setAttribute('data-item-index', String(idx));
            var title = card.querySelector('.sg-bf-item-title');
            if (title) title.textContent = 'Product #' + (idx + 1);
            card.querySelectorAll('[name]').forEach(function (field) {
                field.name = field.name.replace(/items\[\d+\]/, 'items[' + idx + ']');
            });
            var rmBtn = card.querySelector('.sg-bf-remove-item');
            if (rmBtn) rmBtn.classList.toggle('d-none', cards.length <= 1);
        });

        var addLabel = document.getElementById('sgAddBulkItemLabel');
        if (addLabel) {
            addLabel.textContent = 'Add Product #' + (cards.length + 1);
        }
    }

    function syncRowUnits(card, unitsArray, preferredUnit) {
        if (!card) return;
        var unitSel = card.querySelector('.sg-item-unit-select');
        if (!unitSel) return;

        var allBulkUnits = @json($units);
        var list = (Array.isArray(unitsArray) && unitsArray.length) ? unitsArray : allBulkUnits;
        var currentVal = preferredUnit || unitSel.value;

        unitSel.innerHTML = '';
        list.forEach(function (u) {
            var opt = document.createElement('option');
            opt.value = u;
            opt.textContent = u;
            unitSel.appendChild(opt);
        });

        if (currentVal && list.indexOf(currentVal) !== -1) {
            unitSel.value = currentVal;
        } else if (list.length) {
            unitSel.value = list[0];
        }
    }

    function addProductRow(preset) {
        if (!container) return null;
        var first = container.querySelector('.sg-bf-item-card');
        if (!first) return null;

        var clone = first.cloneNode(true);
        clone.querySelectorAll('input, textarea').forEach(function (inp) {
            if (inp.type === 'number') {
                inp.value = preset && preset.qty ? preset.qty : 10;
            } else {
                inp.value = '';
            }
        });
        clone.querySelectorAll('select').forEach(function (sel) {
            sel.selectedIndex = 0;
        });
        container.appendChild(clone);
        renumberRows();

        if (preset) {
            var prodSel = clone.querySelector('.sg-item-product-select');
            var nameInp = clone.querySelector('.sg-item-name-input');
            if (prodSel && preset.id) prodSel.value = String(preset.id);
            if (nameInp && preset.name) nameInp.value = preset.name;
            syncRowUnits(clone, preset.units, preset.unit);
            clone.classList.add('is-flash');
            setTimeout(function () { clone.classList.remove('is-flash'); }, 1400);
        } else {
            syncRowUnits(clone, null, null);
        }

        return clone;
    }

    if (addRowBtn) {
        addRowBtn.addEventListener('click', function () {
            var created = addProductRow(null);
            if (created) {
                created.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    }

    if (container) {
        container.addEventListener('click', function (e) {
            var rm = e.target.closest('.sg-bf-remove-item');
            if (rm && container.querySelectorAll('.sg-bf-item-card').length > 1) {
                rm.closest('.sg-bf-item-card').remove();
                renumberRows();
            }
        });

        container.addEventListener('change', function (e) {
            var sel = e.target.closest('.sg-item-product-select');
            if (!sel) return;
            var card = sel.closest('.sg-bf-item-card');
            var chosen = sel.options[sel.selectedIndex];
            var nameInp = card.querySelector('.sg-item-name-input');
            if (sel.value && chosen) {
                if (nameInp) nameInp.value = chosen.textContent.trim();
                var unitsJson = chosen.getAttribute('data-units');
                var parsedUnits = null;
                if (unitsJson) {
                    try { parsedUnits = JSON.parse(unitsJson); } catch (err) {}
                }
                var defUnit = chosen.getAttribute('data-unit');
                syncRowUnits(card, parsedUnits, defUnit);
            } else {
                syncRowUnits(card, null, null);
            }
        });
    }

    document.querySelectorAll('[data-add-bulk-id]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            setMode('standard');
            var id = btn.getAttribute('data-add-bulk-id');
            var name = btn.getAttribute('data-add-bulk-name');
            var unit = btn.getAttribute('data-add-bulk-unit');
            var unitsAttr = btn.getAttribute('data-add-bulk-units');
            var parsedUnits = null;
            if (unitsAttr) {
                try { parsedUnits = JSON.parse(unitsAttr); } catch (err) {}
            }

            var targetCard = null;
            var matchedExisting = false;
            if (container) {
                var cards = container.querySelectorAll('.sg-bf-item-card');
                for (var i = 0; i < cards.length; i++) {
                    var sel = cards[i].querySelector('.sg-item-product-select');
                    if (sel && sel.value && String(sel.value) === String(id)) {
                        targetCard = cards[i];
                        matchedExisting = true;
                        break;
                    }
                }
                if (!targetCard) {
                    for (var j = 0; j < cards.length; j++) {
                        var selEmpty = cards[j].querySelector('.sg-item-product-select');
                        var inpEmpty = cards[j].querySelector('.sg-item-name-input');
                        if (selEmpty && !selEmpty.value && inpEmpty && !inpEmpty.value.trim()) {
                            targetCard = cards[j];
                            break;
                        }
                    }
                }
            }

            if (targetCard) {
                if (!matchedExisting) {
                    var pSel = targetCard.querySelector('.sg-item-product-select');
                    var nInp = targetCard.querySelector('.sg-item-name-input');
                    if (pSel) pSel.value = String(id);
                    if (nInp) nInp.value = name;
                    syncRowUnits(targetCard, parsedUnits, unit);
                }
                targetCard.classList.add('is-flash');
                setTimeout(function () { targetCard.classList.remove('is-flash'); }, 1400);
                targetCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                targetCard = addProductRow({ id: id, name: name, unit: unit, units: parsedUnits, qty: 10 });
                if (targetCard) {
                    targetCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    });

    var filterInput = document.getElementById('sgBulkProdFilter');
    if (filterInput) {
        filterInput.addEventListener('input', function () {
            var q = filterInput.value.trim().toLowerCase();
            document.querySelectorAll('.sg-bp-card').forEach(function (card) {
                var hay = card.getAttribute('data-bp-name') || '';
                card.style.display = (!q || hay.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }

    var fill100Btn = document.getElementById('sgFill100EventBtn');
    if (fill100Btn) {
        fill100Btn.addEventListener('click', function () {
            setMode('event');
            document.getElementById('sgEventAttendance').value = '100';
            document.getElementById('sgEventBudget').value = 'GHS 2,500';
            document.getElementById('sgEventFood').value = 'Other approved staple/refreshment items';
            document.getElementById('sgEventDrinks').value = 'Bottled Water (8+ packs), Soft drinks (assorted cartons)';
            document.getElementById('sgEventSnacks').value = 'Biscuits and assorted event snacks for 100 attendees';
        });
    }

    var locInput = document.getElementById('sgBulkDeliveryLocation');
    document.querySelectorAll('[data-pick-location]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (locInput) locInput.value = btn.getAttribute('data-pick-location');
        });
    });
});
</script>
@endsection
