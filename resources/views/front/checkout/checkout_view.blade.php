@extends('front.master')
@section('needs_stripe', true)
@section('content')
<script>
    window.checkoutCartQty = {{ (int)Cart::count() }};
    window.checkoutCartTotal = {{ (float)str_replace(',', '', Cart::total()) }};
</script>
@section('title')
   Secure Checkout — Smart Groceries & Delivery
@endsection

@php
   $deliveryInfo = \App\Models\Order::getDeliveryEstimation();
   $deliveryDaysText = \App\Models\SiteSetting::getDeliveryDaysFormatted();
   $cutoffTimeText = \App\Models\SiteSetting::getCutoffTimeFormatted();

   $subtotal_val = (float)str_replace(',', '', $cartTotal);
   $orderAmount_val = Session::has('coupon') ? (float)session()->get('coupon')['total_amount'] : $subtotal_val;
   $minOrderAmount = \App\Models\SiteSetting::getMinOrderAmount();

   $isStudent = Auth::check() && Auth::user()->status_identity === 'student';
   $subtotal = $subtotal_val;
   $orderAmount = $orderAmount_val;
   $deliveryFee = \App\Models\SiteSetting::calculateDeliveryFee($orderAmount, $isStudent);
   $grandTotal = $orderAmount + $deliveryFee;
@endphp

<div class="sg-co-page">
   <div class="container">

      {{-- Compact Checkout Header Card --}}
      <div class="sg-co-header">
         <div class="sg-co-header-left">
            <nav class="sg-co-breadcrumb" aria-label="Breadcrumb">
               <a href="/"><i class="fi-rs-home"></i> Home</a>
               <span class="sg-bc-sep">/</span>
               <a href="{{ route('mycart') }}">Cart</a>
               <span class="sg-bc-sep">/</span>
               <span class="sg-bc-current">Checkout</span>
            </nav>
            <div class="sg-co-title-row">
               <h1 class="sg-co-title">Secure Checkout</h1>
               <span class="sg-co-step-pill">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                  Delivery &amp; Payment
               </span>
            </div>
            <p class="sg-co-subtitle">Confirm your campus delivery details and review your order before placing it.</p>
         </div>

         <div class="sg-co-header-actions">
            <a href="{{ route('mycart') }}" class="sg-co-btn-back">
               <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
               Edit Cart
            </a>
         </div>
      </div>

      {{-- Delivery Schedule Notice --}}
      @if($deliveryInfo['is_queued'])
         <div class="sg-delivery-banner is-queued">
            <div class="sg-delivery-icon">
               <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="sg-delivery-body">
               <div class="sg-delivery-heading">
                  <span>Delivery Schedule Notice</span>
                  <span class="sg-delivery-tag is-queued">Queued Order</span>
               </div>
               <p class="sg-delivery-text">
                  @if($deliveryInfo['is_delivery_day'])
                     Today is a delivery day ({{ $deliveryDaysText }}), past the <strong>{{ $cutoffTimeText }}</strong> cutoff.
                  @else
                     Deliveries run on <strong>{{ $deliveryDaysText }}</strong> ({{ $cutoffTimeText }} cutoff).
                  @endif
                  Your order will be queued for the next campus drop.
               </p>
            </div>
            <div class="sg-delivery-date-pill is-queued">
               <span class="sg-dd-label">Estimated Delivery</span>
               <span class="sg-dd-value">{{ $deliveryInfo['next_delivery_date_formatted'] }}</span>
               <span class="sg-dd-sub">{{ $deliveryInfo['proximity_days'] == 0 ? 'Today' : 'In ' . $deliveryInfo['proximity_days'] . ' ' . ($deliveryInfo['proximity_days'] == 1 ? 'day' : 'days') }}</span>
            </div>
         </div>
      @else
         <div class="sg-delivery-banner">
            <div class="sg-delivery-icon">
               <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
            </div>
            <div class="sg-delivery-body">
               <div class="sg-delivery-heading">
                  <span>Campus Delivery Schedule</span>
                  <span class="sg-delivery-tag">On Schedule</span>
               </div>
               <p class="sg-delivery-text">
                  Deliveries run on <strong>{{ $deliveryDaysText }}</strong> with an <strong>{{ $cutoffTimeText }}</strong> cutoff time.
               </p>
            </div>
            <div class="sg-delivery-date-pill">
               <span class="sg-dd-label">Estimated Delivery</span>
               <span class="sg-dd-value">{{ $deliveryInfo['next_delivery_date_formatted'] }}</span>
               <span class="sg-dd-sub">{{ $deliveryInfo['proximity_days'] == 0 ? 'Today' : 'In ' . $deliveryInfo['proximity_days'] . ' ' . ($deliveryInfo['proximity_days'] == 1 ? 'day' : 'days') }}</span>
            </div>
         </div>
      @endif

      {{-- Minimum Order Threshold Notice --}}
      @if($orderAmount_val < $minOrderAmount)
         <div class="sg-co-threshold alert alert-dismissible fade show" role="alert">
            <div class="sg-co-threshold-icon">
               <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <div class="sg-co-threshold-body">
               <h6>Minimum Order Threshold Required</h6>
               <p>
                  Orders below <strong>GH¢ {{ number_format($minOrderAmount, 2) }}</strong> are not eligible for delivery. Your current order is <strong>GH¢ {{ number_format($orderAmount_val, 2) }}</strong> — add at least <strong>GH¢ {{ number_format($minOrderAmount - $orderAmount_val, 2) }}</strong> more to proceed.
               </p>
            </div>
            <a href="{{ route('shop.page') }}" class="sg-co-threshold-btn">+ Add Items</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
         </div>
      @endif

      <form id="checkout-form" method="post" action="{{ route('checkout.store') }}">
         @csrf

         <div class="row g-4 align-items-start">
            {{-- Left Column: Delivery & Billing Details --}}
            <div class="col-lg-7">
               <div class="sg-co-card">
                  <div class="sg-card-head">
                     <div class="sg-card-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                     </div>
                     <div>
                        <h4 class="sg-card-title">Delivery &amp; Billing Details</h4>
                        <span class="sg-card-sub">Where should we deliver your groceries?</span>
                     </div>
                  </div>

                  {{-- Section 1: Contact Information --}}
                  <div class="sg-co-section-label">
                     <span class="sg-co-sec-num">1</span>
                     <span>Contact Information</span>
                  </div>

                  <div class="row g-3 mb-4">
                     <div class="col-md-6">
                        <label class="sg-co-label">Full Name <span class="sg-req">*</span></label>
                        <input type="text" required name="delivery_name" value="{{ Auth::user()->name }}" class="form-control sg-co-input" placeholder="Your full name">
                     </div>
                     <div class="col-md-6">
                        <label class="sg-co-label">Email Address <span class="sg-req">*</span></label>
                        <input type="email" required name="delivery_email" value="{{ Auth::user()->email }}" class="form-control sg-co-input" placeholder="you@example.com">
                     </div>
                     <div class="col-md-6">
                        <label class="sg-co-label">Phone Number <span class="sg-req">*</span></label>
                        <input required type="text" name="delivery_phone" value="{{ Auth::user()->phone }}" class="form-control sg-co-input" placeholder="e.g. 0243036092" pattern="[0-9]{10}" maxlength="10" minlength="10" inputmode="numeric" title="Phone number must be exactly 10 digits (e.g. 0243036092)">
                     </div>
                     @if(empty(Auth::user()->institution))
                        <div class="col-md-6">
                           <label class="sg-co-label">Specific Address <span class="sg-req">*</span></label>
                           <input required type="text" name="delivery_address" value="{{ Auth::user()->address }}" class="form-control sg-co-input" placeholder="e.g. Adenta, Block A Room 204">
                        </div>
                     @else
                        <input type="hidden" name="delivery_address" value="N/A">
                     @endif
                  </div>

                  {{-- Section 2: Delivery Location --}}
                  <div class="sg-co-section-label">
                     <span class="sg-co-sec-num">2</span>
                     <span>Campus &amp; Drop-off Location</span>
                  </div>

                  <div class="row g-3">
                     <div class="col-md-4">
                        <label class="sg-co-label">Region <span class="sg-req">*</span></label>
                        <div class="custom_select">
                           <select required name="region_id" class="form-control sg-co-input">
                              <option value="">Select Region...</option>
                              @foreach($regions as $item)
                                 <option value="{{ $item->id }}" {{ isset($userRegionId) && $userRegionId == $item->id ? 'selected' : '' }}>{{ $item->region_name }}</option>
                              @endforeach
                           </select>
                        </div>
                     </div>

                     <div class="col-md-4">
                        <label class="sg-co-label">Institution <span class="sg-req">*</span></label>
                        <div class="custom_select">
                           <select required name="district_id" class="form-control sg-co-input"></select>
                        </div>
                     </div>

                     <div class="col-md-4">
                        <label class="sg-co-label">
                           @if(Auth::check() && (Auth::user()->status_identity === 'non-student' || (Auth::user()->status_identity === 'partner' && Auth::user()->resident_type === 'location')))
                              Location
                           @elseif(Auth::check() && Auth::user()->resident_type === 'non-resident')
                              Name of Residence
                           @elseif(Auth::check() && Auth::user()->resident_type === 'resident')
                              Hall
                           @else
                              Hall / Residence / Location
                           @endif
                           <span class="sg-req">*</span>
                        </label>
                        <div class="custom_select">
                           <select required name="city_id" class="form-control sg-co-input"></select>
                        </div>
                     </div>

                     <div class="col-md-12">
                        <label class="sg-co-label">Delivery Notes <span class="sg-opt">(Optional)</span></label>
                        <textarea rows="3" placeholder="Specify room number, hostel gate, or landmark instructions if helpful..." name="notes" class="form-control sg-co-textarea"></textarea>
                     </div>
                  </div>
               </div>
            </div>

            {{-- Right Column: Sticky Order Summary & Payment --}}
            <div class="col-lg-5">
               <div class="sg-co-sidebar">

                  {{-- Your Order Card --}}
                  <div class="sg-co-card">
                     <div class="sg-card-head justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                           <div class="sg-card-icon">
                              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                           </div>
                           <div>
                              <h4 class="sg-card-title">Your Order</h4>
                              <span class="sg-card-sub">Review items &amp; totals</span>
                           </div>
                        </div>
                        <span class="sg-co-count-badge">{{ count($carts) }} {{ count($carts) == 1 ? 'item' : 'items' }}</span>
                     </div>

                     <ul class="sg-co-items">
                        @foreach($carts as $item)
                           <li class="sg-co-item">
                              <div class="sg-co-thumb">
                                 <img src="{{ asset($item->options->image) }}" alt="{{ $item->name }}" />
                              </div>
                              <div class="sg-co-item-info">
                                 <div class="sg-co-item-name">{{ $item->name }}</div>
                                 <span class="sg-co-item-meta">
                                    {{ $item->options->size }}@if($item->options->color) &bull; {{ $item->options->color }}@endif
                                 </span>
                              </div>
                              <div class="sg-co-item-price">
                                 <span class="sg-co-unit">{{ number_format($item->price, 2) }} &times; {{ $item->qty }}</span>
                                 <span class="sg-co-line-sub">Gh {{ number_format($item->price * $item->qty, 2) }}</span>
                              </div>
                           </li>
                        @endforeach
                     </ul>

                     <div class="sg-co-totals">
                        <div class="sg-co-total-row">
                           <span>Subtotal</span>
                           <strong>Gh {{ number_format($subtotal, 2) }}</strong>
                        </div>

                        @if(Session::has('coupon'))
                           <div class="sg-co-total-row is-discount">
                              <span>Coupon ({{ session()->get('coupon')['coupon_name'] }} - {{ session()->get('coupon')['coupon_discount'] }}%)</span>
                              <strong>- Gh {{ number_format(session()->get('coupon')['discount_amount'], 2) }}</strong>
                           </div>
                        @endif

                        <div class="sg-co-total-row">
                           <span>Delivery Fee</span>
                           <strong>Gh {{ number_format($deliveryFee, 2) }}</strong>
                        </div>

                        <div class="sg-co-grand-row">
                           <span>Grand Total</span>
                           <strong>Gh {{ number_format($grandTotal, 2) }}</strong>
                        </div>
                     </div>
                  </div>

                  {{-- Payment Method & Place Order Card --}}
                  <div class="sg-co-card">
                     <div class="sg-card-head">
                        <div class="sg-card-icon is-amber">
                           <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        </div>
                        <div>
                           <h4 class="sg-card-title">Payment Method</h4>
                           <span class="sg-card-sub">Fast &amp; convenient campus checkout</span>
                        </div>
                     </div>

                     <label class="sg-pay-option is-selected" for="exampleRadios4">
                        <input class="form-check-input sg-pay-radio" required type="radio" name="payment_option" value="cash" id="exampleRadios4" checked>
                        <div class="sg-pay-text">
                           <strong>Paystack Secure Payment (MoMo &amp; Cards)</strong>
                           <span>Pay safely via MTN MoMo, Telecel Cash, AT Money, or Visa/Mastercard on the next step</span>
                        </div>
                        <span class="sg-pay-check" aria-hidden="true">
                           <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                     </label>

                     @if($orderAmount_val < $minOrderAmount)
                        <button type="button" class="sg-co-submit is-disabled" onclick="Swal.fire({ icon: 'warning', title: 'Minimum Order Threshold Required', text: 'Orders below GH¢ {{ number_format($minOrderAmount, 2) }} are not eligible for delivery. Please add GH¢ {{ number_format($minOrderAmount - $orderAmount_val, 2) }} more worth of items to your cart to proceed.', confirmButtonColor: '#3bb77e' });">
                           <span>Place Order &bull; Gh {{ number_format($grandTotal, 2) }}</span>
                        </button>
                     @else
                        <button type="submit" class="sg-co-submit">
                           <span>Place Order &bull; Gh {{ number_format($grandTotal, 2) }}</span>
                           <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </button>
                     @endif

                     <div class="sg-co-trust">
                        <div class="sg-co-trust-item">
                           <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#3bb77e" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                           <span>Secured by Paystack</span>
                        </div>
                        <div class="sg-co-trust-item">
                           <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#3bb77e" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                           <span>Instant PDF Receipt</span>
                        </div>
                        <div class="sg-co-trust-item">
                           <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#3bb77e" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                           <span>Refund Guarantee</span>
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </div>
      </form>
   </div>
</div>

<style>
   .sg-co-page {
      padding: 28px 0 72px;
      background: #f8fafc;
      min-height: 65vh;
      font-family: 'Inter', sans-serif;
   }

   /* Header Card */
   .sg-co-header {
      background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 22px 26px;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
      flex-wrap: wrap;
      box-shadow: 0 6px 24px rgba(15, 23, 42, 0.03);
   }
   .sg-co-breadcrumb {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 8px;
   }
   .sg-co-breadcrumb a {
      color: #3bb77e;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 5px;
   }
   .sg-bc-sep { color: #cbd5e1; }
   .sg-bc-current { color: #64748b; }
   .sg-co-title-row {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
   }
   .sg-co-title {
      font-family: 'Outfit', sans-serif;
      font-size: 28px;
      font-weight: 800;
      color: #253d4e;
      margin: 0;
      letter-spacing: -0.02em;
      line-height: 1.2;
   }
   .sg-co-step-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 12px;
      border-radius: 999px;
      background: #dcfce7;
      color: #15803d;
      font-size: 12px;
      font-weight: 700;
      border: 1px solid #bbf7d0;
   }
   .sg-co-subtitle {
      margin: 6px 0 0;
      font-size: 13.5px;
      color: #64748b;
   }
   .sg-co-btn-back {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 10px 16px;
      border-radius: 12px;
      background: #ffffff;
      border: 1px solid #dbe4ee;
      color: #253d4e !important;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none !important;
      transition: all 0.2s ease;
   }
   .sg-co-btn-back:hover {
      border-color: #3bb77e;
      color: #3bb77e !important;
      background: #f0fdf4;
   }

   /* Delivery Banner */
   .sg-delivery-banner {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 15px 20px;
      margin-bottom: 20px;
      border-radius: 16px;
      background: #ffffff;
      border: 1px solid #d1fae5;
      border-left: 4px solid #3bb77e;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.025);
   }
   .sg-delivery-banner.is-queued {
      border-color: #fde68a;
      border-left-color: #f59e0b;
      background: #fffdf7;
   }
   .sg-delivery-icon {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: #ecfdf5;
      color: #16a34a;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
   }
   .sg-delivery-banner.is-queued .sg-delivery-icon {
      background: #fef3c7;
      color: #d97706;
   }
   .sg-delivery-body { flex: 1; min-width: 0; }
   .sg-delivery-heading {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
      font-family: 'Outfit', sans-serif;
      font-size: 15px;
      font-weight: 700;
      color: #253d4e;
      margin-bottom: 3px;
   }
   .sg-delivery-tag {
      font-family: 'Inter', sans-serif;
      font-size: 11px;
      font-weight: 700;
      padding: 2px 9px;
      border-radius: 999px;
      background: #dcfce7;
      color: #15803d;
   }
   .sg-delivery-tag.is-queued {
      background: #fef3c7;
      color: #b45309;
   }
   .sg-delivery-text {
      margin: 0;
      font-size: 13px;
      color: #64748b;
      line-height: 1.5;
   }
   .sg-delivery-text strong { color: #253d4e; }
   .sg-delivery-date-pill {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      padding: 8px 14px;
      border-radius: 12px;
      background: #f0fdf4;
      border: 1px solid #bbf7d0;
      flex-shrink: 0;
      text-align: right;
   }
   .sg-delivery-date-pill.is-queued {
      background: #fffbeb;
      border-color: #fde68a;
   }
   .sg-dd-label {
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #64748b;
   }
   .sg-dd-value {
      font-family: 'Outfit', sans-serif;
      font-size: 14px;
      font-weight: 800;
      color: #15803d;
      line-height: 1.3;
   }
   .sg-delivery-date-pill.is-queued .sg-dd-value { color: #b45309; }
   .sg-dd-sub { font-size: 11.5px; font-weight: 600; color: #64748b; }

   /* Threshold Notice */
   .sg-co-threshold {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 15px 18px;
      margin-bottom: 20px;
      border-radius: 16px;
      background: #fffbeb;
      border: 1.5px solid #fcd34d;
      color: #92400e;
      flex-wrap: wrap;
   }
   .sg-co-threshold-icon {
      width: 38px;
      height: 38px;
      border-radius: 11px;
      background: #fef3c7;
      color: #d97706;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
   }
   .sg-co-threshold-body { flex: 1; min-width: 220px; }
   .sg-co-threshold-body h6 {
      margin: 0 0 2px;
      font-family: 'Outfit', sans-serif;
      font-size: 14.5px;
      font-weight: 800;
      color: #92400e;
   }
   .sg-co-threshold-body p {
      margin: 0;
      font-size: 13px;
      line-height: 1.45;
   }
   .sg-co-threshold-btn {
      padding: 8px 14px;
      border-radius: 10px;
      background: #d97706;
      color: #ffffff !important;
      font-size: 12.5px;
      font-weight: 700;
      text-decoration: none !important;
      white-space: nowrap;
   }

   /* Cards & Sidebar */
   .sg-co-card {
      background: #ffffff;
      border: 1px solid #eef2f6;
      border-radius: 20px;
      padding: 24px;
      box-shadow: 0 8px 30px rgba(15, 23, 42, 0.035);
   }
   .sg-co-sidebar {
      position: sticky;
      top: 96px;
      display: flex;
      flex-direction: column;
      gap: 18px;
   }
   .sg-card-head {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 20px;
   }
   .sg-card-icon {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: #ecfdf5;
      color: #3bb77e;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
   }
   .sg-card-icon.is-amber {
      background: #fffbeb;
      color: #d97706;
   }
   .sg-card-title {
      font-family: 'Outfit', sans-serif;
      font-size: 18px;
      font-weight: 800;
      color: #253d4e;
      margin: 0;
      line-height: 1.2;
   }
   .sg-card-sub {
      font-size: 12.5px;
      color: #94a3b8;
      display: block;
      margin-top: 2px;
   }

   /* Form Sections */
   .sg-co-section-label {
      display: flex;
      align-items: center;
      gap: 9px;
      font-family: 'Outfit', sans-serif;
      font-size: 14px;
      font-weight: 800;
      color: #253d4e;
      margin-bottom: 14px;
      padding-bottom: 8px;
      border-bottom: 1px dashed #e2e8f0;
   }
   .sg-co-sec-num {
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: #dcfce7;
      color: #15803d;
      font-size: 11.5px;
      font-weight: 800;
      display: inline-flex;
      align-items: center;
      justify-content: center;
   }
   .sg-co-label {
      display: block;
      font-size: 12.5px;
      font-weight: 700;
      color: #334155;
      margin-bottom: 6px;
   }
   .sg-req { color: #ef4444; }
   .sg-opt { color: #94a3b8; font-weight: 500; }
   .sg-co-input.form-control {
      height: 46px !important;
      border-radius: 12px !important;
      border: 1.5px solid #e2e8f0 !important;
      background: #f8fafc !important;
      color: #1e293b !important;
      font-size: 14px !important;
      font-weight: 500 !important;
      padding: 0 14px !important;
      box-shadow: none !important;
      transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease !important;
   }
   .sg-co-textarea.form-control {
      border-radius: 12px !important;
      border: 1.5px solid #e2e8f0 !important;
      background: #f8fafc !important;
      color: #1e293b !important;
      font-size: 14px !important;
      padding: 12px 14px !important;
      min-height: 88px;
      box-shadow: none !important;
   }
   .sg-co-input.form-control:focus,
   .sg-co-textarea.form-control:focus {
      background: #ffffff !important;
      border-color: #3bb77e !important;
      box-shadow: 0 0 0 3.5px rgba(59, 183, 126, 0.14) !important;
   }

   /* Order Items List */
   .sg-co-count-badge {
      font-size: 11.5px;
      font-weight: 700;
      color: #15803d;
      background: #dcfce7;
      border: 1px solid #bbf7d0;
      padding: 3px 10px;
      border-radius: 999px;
      white-space: nowrap;
   }
   .sg-co-items {
      list-style: none;
      margin: 0 0 16px;
      padding: 0;
      max-height: 280px;
      overflow-y: auto;
      scrollbar-width: thin;
   }
   .sg-co-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 0;
      border-bottom: 1px solid #f1f5f9;
   }
   .sg-co-item:last-child { border-bottom: none; }
   .sg-co-thumb {
      width: 52px;
      height: 52px;
      border-radius: 12px;
      background: #f8fafc;
      border: 1px solid #eef2f6;
      padding: 4px;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
   }
   .sg-co-thumb img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
   }
   .sg-co-item-info { flex: 1; min-width: 0; }
   .sg-co-item-name {
      font-family: 'Outfit', sans-serif;
      font-size: 14px;
      font-weight: 700;
      color: #253d4e;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
   }
   .sg-co-item-meta {
      display: inline-block;
      font-size: 11px;
      font-weight: 600;
      color: #64748b;
      background: #f1f5f9;
      padding: 1px 7px;
      border-radius: 6px;
      margin-top: 3px;
   }
   .sg-co-item-price {
      text-align: right;
      flex-shrink: 0;
   }
   .sg-co-unit {
      display: block;
      font-size: 11.5px;
      color: #94a3b8;
      font-weight: 600;
   }
   .sg-co-line-sub {
      font-family: 'Outfit', sans-serif;
      font-size: 14px;
      font-weight: 800;
      color: #3bb77e;
      white-space: nowrap;
   }

   /* Totals Box */
   .sg-co-totals {
      background: #f8fafc;
      border: 1px solid #eef2f6;
      border-radius: 14px;
      padding: 6px 16px;
   }
   .sg-co-total-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px dashed #e2e8f0;
      font-size: 13.5px;
      color: #64748b;
      font-weight: 600;
   }
   .sg-co-total-row strong {
      color: #253d4e;
      font-weight: 700;
   }
   .sg-co-total-row.is-discount strong {
      color: #ef4444;
   }
   .sg-co-grand-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 0 8px;
   }
   .sg-co-grand-row span {
      font-family: 'Outfit', sans-serif;
      font-size: 15.5px;
      font-weight: 800;
      color: #253d4e;
   }
   .sg-co-grand-row strong {
      font-family: 'Outfit', sans-serif;
      font-size: 24px;
      font-weight: 800;
      color: #3bb77e;
   }

   /* Payment Option */
   .sg-pay-option {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 14px 16px;
      border-radius: 14px;
      background: #f0fdf4;
      border: 1.5px solid #3bb77e;
      cursor: pointer;
      margin-bottom: 18px;
   }
   .sg-pay-radio {
      width: 18px !important;
      height: 18px !important;
      margin: 0 !important;
      flex-shrink: 0;
      accent-color: #3bb77e;
   }
   .sg-pay-radio:checked {
      background-color: #3bb77e !important;
      border-color: #3bb77e !important;
   }
   .sg-pay-text {
      flex: 1;
      min-width: 0;
   }
   .sg-pay-text strong {
      display: block;
      font-size: 13.5px;
      font-weight: 700;
      color: #253d4e;
   }
   .sg-pay-text span {
      display: block;
      font-size: 12px;
      color: #64748b;
      margin-top: 2px;
   }
   .sg-pay-check {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: #3bb77e;
      color: #ffffff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
   }

   /* Submit Button */
   .sg-co-submit {
      width: 100%;
      height: 50px;
      border: none;
      border-radius: 14px;
      background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
      color: #ffffff !important;
      font-family: 'Outfit', sans-serif;
      font-size: 15.5px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      cursor: pointer;
      box-shadow: 0 10px 24px rgba(59, 183, 126, 0.3);
      transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
   }
   .sg-co-submit:hover:not(.is-disabled) {
      filter: brightness(1.05);
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(59, 183, 126, 0.4);
   }
   .sg-co-submit.is-disabled {
      background: #94a3b8 !important;
      box-shadow: none;
   }

   .sg-co-trust {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 8px;
      margin-top: 14px;
      padding-top: 14px;
      border-top: 1px solid #f1f5f9;
   }
   .sg-co-trust-item {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      font-size: 11.5px;
      font-weight: 600;
      color: #475569;
      background: #f8fafc;
      padding: 7px 6px;
      border-radius: 10px;
      text-align: center;
      line-height: 1.25;
   }
   @media (max-width: 575px) {
      .sg-co-trust {
         grid-template-columns: 1fr;
      }
   }

   @media (max-width: 991px) {
      .sg-co-sidebar { position: static; }
      .sg-delivery-banner { flex-wrap: wrap; }
      .sg-delivery-date-pill {
         width: 100%;
         flex-direction: row;
         align-items: center;
         justify-content: space-between;
         text-align: left;
      }
   }
   @media (max-width: 767px) {
      .sg-delivery-banner {
         align-items: flex-start;
         gap: 12px;
         padding: 14px;
         border-radius: 14px;
      }
      .sg-delivery-icon {
         width: 36px;
         height: 36px;
         border-radius: 10px;
         margin-top: 2px;
      }
      .sg-delivery-body {
         flex: 1 1 calc(100% - 52px);
         min-width: 0;
      }
      .sg-delivery-heading {
         justify-content: space-between;
         gap: 6px;
         font-size: 14px;
         line-height: 1.3;
         margin-bottom: 5px;
      }
      .sg-delivery-text {
         font-size: 12.5px;
         line-height: 1.5;
      }
      .sg-delivery-date-pill {
         width: 100%;
         display: grid;
         grid-template-columns: 1fr auto;
         align-items: center;
         gap: 4px 10px;
         padding: 10px 12px;
         text-align: left;
      }
      .sg-dd-label {
         grid-column: 1;
         grid-row: 1;
         line-height: 1.2;
      }
      .sg-dd-sub {
         grid-column: 2;
         grid-row: 1;
         font-size: 11px;
         font-weight: 700;
         padding: 2px 8px;
         border-radius: 999px;
         background: #ffffff;
         border: 1px solid #bbf7d0;
         color: #15803d;
         white-space: nowrap;
         line-height: 1.3;
      }
      .sg-delivery-date-pill.is-queued .sg-dd-sub {
         border-color: #fde68a;
         color: #b45309;
      }
      .sg-dd-value {
         grid-column: 1 / -1;
         grid-row: 2;
         font-size: 14.5px;
         line-height: 1.3;
      }
      .sg-co-page { padding: 16px 0 48px; }
      .sg-co-header { padding: 16px 18px; border-radius: 16px; }
      .sg-co-title { font-size: 22px; }
      .sg-co-card { padding: 18px; border-radius: 16px; }
      .sg-co-header-actions { width: 100%; }
      .sg-co-btn-back { width: 100%; justify-content: center; }
   }
</style>

<script src="{{ asset('front/assets/js/validate.js') }}"></script>
<script type="text/javascript">
   document.addEventListener("DOMContentLoaded", function() {
       $(document).ready(function(){
           $('select[name="region_id"]').on('change', function(){
               var region_id = $(this).val();
               if (region_id) {
                   $.ajax({
                       url: "{{ url('/institution-get/ajax') }}/"+region_id,
                       type: "GET",
                       dataType:"json",
                       success:function(data){
                           $('select[name="city_id"]').html('');
                           var d =$('select[name="district_id"]').empty();
                           $.each(data, function(key, value){
                               $('select[name="district_id"]').append('<option value="'+ value.id + '">' + value.district_name + '</option>');
                           });
                           $('select[name="district_id"]').trigger('change');
                       },
                   });
               } else {
                   alert('danger');
               }
           });

           // Auto-load matching district on page load if region is pre-selected
           var region_id = $('select[name="region_id"]').val();
           if (region_id) {
               $.ajax({
                   url: "{{ url('/institution-get/ajax') }}/"+region_id,
                   type: "GET",
                   dataType:"json",
                   success:function(data){
                       $('select[name="city_id"]').html('');
                       var d =$('select[name="district_id"]').empty();
                       $.each(data, function(key, value){
                           var selected = '';
                           @if(isset($userDistrict))
                               if (value.id == {{ $userDistrict->id }}) {
                                   selected = 'selected';
                               }
                           @endif
                           $('select[name="district_id"]').append('<option value="'+ value.id + '" ' + selected + '>' + value.district_name + '</option>');
                       });
                       $('select[name="district_id"]').trigger('change');
                   },
               });
           }
       });

       // Show Hall or Location Data
       $(document).ready(function(){
           $('select[name="district_id"]').on('change', function(){
               var institution_id = $(this).val();
               if (institution_id) {
                     var isNonStudent = {{ (Auth::check() && Auth::user()->status_identity === 'non-student') ? 'true' : 'false' }};
                     var isPartner = {{ (Auth::check() && Auth::user()->status_identity === 'partner') ? 'true' : 'false' }};
                     var residentType = "{{ (Auth::check() && Auth::user()->resident_type) ? Auth::user()->resident_type : 'resident' }}";
                     var isLocationType = isNonStudent || (isPartner && residentType === 'location');
                     var ajaxUrl;
                     if (isLocationType) {
                         ajaxUrl = "{{ url('/location-get/ajax') }}/" + institution_id;
                     } else if (isPartner) {
                         if (residentType === 'resident' || residentType === 'non-resident') {
                             ajaxUrl = "{{ url('/hall-get/ajax') }}/" + institution_id + "?type=" + residentType;
                         } else {
                             ajaxUrl = "{{ url('/hall-get/ajax') }}/" + institution_id;
                         }
                     } else {
                         ajaxUrl = "{{ url('/hall-get/ajax') }}/" + institution_id + "?type=" + residentType;
                     }

                    $.ajax({
                        url: ajaxUrl,
                        type: "GET",
                        dataType:"json",
                        success:function(data){
                            $('select[name="city_id"]').html('');
                            var d = $('select[name="city_id"]').empty();
                            var userSavedPlace = "{{ Auth::check() ? (Auth::user()->location ?? Auth::user()->hall) : '' }}";
                            
                            $.each(data, function(key, value){
                                var placeName = isLocationType ? value.location_name : value.city;
                                var selected = (userSavedPlace && userSavedPlace === placeName) ? 'selected' : '';
                                $('select[name="city_id"]').append('<option value="'+ value.id + '" ' + selected + '>' + placeName + '</option>');
                            });
                        },
                    });
               }
           });
       });

       $(document).ready(function(){
             $.validator.addMethod("customEmail", function(value, element) {
                 return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value);
             }, "Please enter a valid email address with a domain extension (e.g. .com)");

             $('#checkout-form').validate({
                 rules: {
                     delivery_name: { required: true },
                     delivery_email: { required: true, customEmail: true },
                     delivery_phone: { required: true, digits: true, minlength: 10, maxlength: 10 },
                     delivery_address: { required: true },
                     region_id: { required: true },
                     district_id: { required: true },
                     city_id: { required: true },
                     city_name: { required: true }
                 },
                 messages: {
                     delivery_name: { required: "Please enter your full name" },
                     delivery_email: {
                         required: "Please enter your email address",
                         customEmail: "Please enter a valid email address (e.g. name@domain.com)"
                     },
                     delivery_phone: {
                         required: "Please enter your phone number",
                         digits: "Phone number must contain only numbers",
                         minlength: "Phone number must be exactly 10 digits (e.g. 0243036092)",
                         maxlength: "Phone number must be exactly 10 digits (e.g. 0243036092)"
                     },
                     delivery_address: { required: "Please enter your address" },
                     region_id: { required: "Please select your region" },
                     district_id: { required: "Please select your institution" },
                     city_id: { required: "Please select your hall" },
                     city_name: { required: "Please enter your residence name" }
                 },
                 errorElement: 'span',
                 errorPlacement: function (error, element) {
                     error.addClass('text-danger');
                     error.css({'display': 'block', 'font-size': '12px', 'margin-top': '5px'});
                     if (element.parent('.custom_select').length) {
                         element.parent('.custom_select').after(error);
                     } else {
                         element.after(error);
                     }
                 },
                 highlight: function(element){
                     $(element).addClass('is-invalid');
                 },
                 unhighlight: function(element){
                     $(element).removeClass('is-invalid');
                 },
                 onfocusout: function(element) { this.element(element); },
                 onkeyup: function(element) { this.element(element); },
                 onclick: function(element) { this.element(element); },
                 submitHandler: function(form) {
                     var orderAmount = {{ $orderAmount }};
                     if (orderAmount < {{ $minOrderAmount }}) {
                         if (typeof Swal !== 'undefined') {
                             Swal.fire({
                                 icon: 'warning',
                                 title: '<span style="color: #b45309; font-family: \'Outfit\', sans-serif; font-weight: 700;">Minimum Order Required</span>',
                                 html: '<div style="font-family: \'Inter\', sans-serif; font-size: 14.5px; color: #555; line-height: 1.6;">Orders below <strong style="color: #b45309;">GH¢ {{ number_format($minOrderAmount, 2) }}</strong> are not eligible for delivery.<br>Please add more items to your cart to proceed.</div>',
                                 confirmButtonColor: '#3bb77e',
                                 confirmButtonText: 'Go Back to Shop',
                             }).then((result) => {
                                 if (result.isConfirmed) {
                                     window.location.href = "{{ route('shop.page') }}";
                                 }
                             });
                         } else {
                             alert('Orders below GH¢ {{ number_format($minOrderAmount, 2) }} are not eligible for delivery.');
                         }
                         return false;
                     }

                     @php
                        $activeDeliveryDaysJs = json_encode(\App\Models\SiteSetting::getDeliveryDays());
                        list($cHour, $cMin) = \App\Models\SiteSetting::getDeliveryCutoffTime();
                        $cutoffFormatted = \App\Models\SiteSetting::getCutoffTimeFormatted();
                        $deliveryDaysText = \App\Models\SiteSetting::getDeliveryDaysFormatted();
                     @endphp
                     var activeDeliveryDays = {{ $activeDeliveryDaysJs }};
                     var cutoffHour = {{ $cHour }};
                     var cutoffMinute = {{ $cMin }};

                     var now = new Date();
                     var day = now.getDay();
                     var carbonDay = (day === 0) ? 7 : day;
                     var hour = now.getHours();
                     var minutes = now.getMinutes();

                     var isDeliveryDay = activeDeliveryDays.includes(carbonDay);
                     var isPastCutoff = isDeliveryDay && (hour > cutoffHour || (hour === cutoffHour && minutes > cutoffMinute));
                     var isNotDeliveryDay = !isDeliveryDay;

                     if (isPastCutoff || isNotDeliveryDay) {
                         var messageHtml = isPastCutoff 
                             ? 'Today is a delivery day but it is past <strong style="color: #dc2626;">{{ $cutoffFormatted }}</strong>.<br>Orders placed now will be <strong>queued</strong> for the next delivery day.'
                             : 'Today is not a delivery day (Delivery days are {{ $deliveryDaysText }}).<br>Orders placed now will be <strong>queued</strong> for the next delivery day.';

                         var messageText = isPastCutoff
                             ? 'Today is a delivery day but it is past {{ $cutoffFormatted }}. Your order will be queued for the next delivery day.'
                             : 'Today is not a delivery day (Delivery days are {{ $deliveryDaysText }}). Your order will be queued for the next delivery day.';

                         if (typeof Swal !== 'undefined') {
                             Swal.fire({
                                 title: '<span style="color: #253d4e; font-family: \'Outfit\', sans-serif; font-weight: 800;">Delivery Schedule Notice</span>',
                                 html: '<div style="font-family: \'Inter\', sans-serif; font-size: 14.5px; color: #555; line-height: 1.6;">' + messageHtml + '<br><br>Do you wish to proceed?</div>',
                                 icon: 'warning',
                                 showCancelButton: true,
                                 confirmButtonColor: '#3bb77e',
                                 cancelButtonColor: '#94a3b8',
                                 confirmButtonText: 'Yes, proceed',
                                 cancelButtonText: 'Cancel'
                             }).then((result) => {
                                 if (result.isConfirmed) {
                                     form.submit();
                                 }
                             });
                         } else {
                             if (confirm(messageText + " Do you want to proceed?")) {
                                 form.submit();
                             }
                         }
                         return false;
                     }

                     form.submit();
                 }
             });
       });
   });
</script>
@endsection
