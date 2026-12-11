@extends('front.master')
@section('content')
@section('title')
   Review &amp; Pay — Smart Groceries &amp; Delivery
@endsection

@php
   $deliveryDaysFormatted = \App\Models\SiteSetting::getDeliveryDaysFormatted();
   $cutoffTimeFormatted = \App\Models\SiteSetting::getCutoffTimeFormatted();
@endphp

<div class="sg-pay-page">
   <div class="container">

      {{-- Compact Review & Pay Header Card --}}
      <div class="sg-pay-header">
         <div class="sg-pay-header-left">
            <nav class="sg-pay-breadcrumb" aria-label="Breadcrumb">
               <a href="/"><i class="fi-rs-home"></i> Home</a>
               <span class="sg-bc-sep">/</span>
               <a href="{{ route('mycart') }}">Cart</a>
               <span class="sg-bc-sep">/</span>
               <a href="{{ route('checkout') }}">Checkout</a>
               <span class="sg-bc-sep">/</span>
               <span class="sg-bc-current">Review &amp; Pay</span>
            </nav>
            <div class="sg-pay-title-row">
               <h1 class="sg-pay-title">Review &amp; Pay</h1>
               <span class="sg-pay-step-pill">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                  Final Step
               </span>
            </div>
            <p class="sg-pay-subtitle">Double-check your delivery details and total amount before completing payment.</p>
         </div>

         <div class="sg-pay-header-actions">
            <a href="javascript:history.back();" class="sg-pay-btn-back">
               <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
               Edit Details
            </a>
         </div>
      </div>

      {{-- Delivery Schedule Notice --}}
      @if(isset($deliveryInfo))
         @if($deliveryInfo['is_queued'])
            <div class="sg-delivery-banner is-queued">
               <div class="sg-delivery-icon">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
               </div>
               <div class="sg-delivery-body">
                  <div class="sg-delivery-heading">
                     <span>Order Will Be Queued</span>
                     <span class="sg-delivery-tag is-queued">Queued Order</span>
                  </div>
                  <p class="sg-delivery-text">
                     @if($deliveryInfo['is_delivery_day'])
                        Today is a delivery day ({{ $deliveryDaysFormatted }}), past the <strong>{{ $cutoffTimeFormatted }}</strong> cutoff.
                     @else
                        Deliveries run on <strong>{{ $deliveryDaysFormatted }}</strong> ({{ $cutoffTimeFormatted }} cutoff).
                     @endif
                     Your order will be scheduled for the next campus delivery.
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
                     <span>Estimated Delivery Scheduled</span>
                     <span class="sg-delivery-tag">On Schedule</span>
                  </div>
                  <p class="sg-delivery-text">
                     Deliveries run on <strong>{{ $deliveryDaysFormatted }}</strong> with an <strong>{{ $cutoffTimeFormatted }}</strong> cutoff time.
                  </p>
               </div>
               <div class="sg-delivery-date-pill">
                  <span class="sg-dd-label">Estimated Delivery</span>
                  <span class="sg-dd-value">{{ $deliveryInfo['next_delivery_date_formatted'] }}</span>
                  <span class="sg-dd-sub">{{ $deliveryInfo['proximity_days'] == 0 ? 'Today' : 'In ' . $deliveryInfo['proximity_days'] . ' ' . ($deliveryInfo['proximity_days'] == 1 ? 'day' : 'days') }}</span>
               </div>
            </div>
         @endif
      @endif

      {{-- Main 2-Column Layout --}}
      <div class="row g-4 align-items-start">

         {{-- Left Column: Delivery & Contact Details Review --}}
         <div class="col-lg-7">
            <div class="sg-pay-card">
               <div class="sg-card-head justify-content-between">
                  <div class="d-flex align-items-center gap-3">
                     <div class="sg-card-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                     </div>
                     <div>
                        <h4 class="sg-card-title">Delivery &amp; Contact Details</h4>
                        <span class="sg-card-sub">Verify where your order will be delivered</span>
                     </div>
                  </div>
                  <a href="javascript:history.back();" class="sg-edit-chip">Edit</a>
               </div>

               <div class="row g-3">
                  <div class="col-md-6">
                     <div class="sg-info-tile">
                        <span class="sg-info-label">Customer Name</span>
                        <div class="sg-info-value">
                           <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3bb77e" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                           <span>{{ $data['delivery_name'] }}</span>
                        </div>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="sg-info-tile">
                        <span class="sg-info-label">Contact Phone</span>
                        <div class="sg-info-value">
                           <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3bb77e" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                           <span>{{ $data['delivery_phone'] }}</span>
                        </div>
                     </div>
                  </div>

                  <div class="col-md-12">
                     <div class="sg-info-tile">
                        <span class="sg-info-label">Email Address</span>
                        <div class="sg-info-value">
                           <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3bb77e" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                           <span>{{ $data['delivery_email'] }}</span>
                        </div>
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="sg-info-tile">
                        <span class="sg-info-label">Region</span>
                        <div class="sg-info-value"><span>{{ $data['region'] }}</span></div>
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="sg-info-tile">
                        <span class="sg-info-label">Institution</span>
                        <div class="sg-info-value"><span>{{ $data['district'] }}</span></div>
                     </div>
                  </div>

                  <div class="col-md-4">
                     <div class="sg-info-tile">
                        <span class="sg-info-label">
                           @if(Auth::check() && (Auth::user()->status_identity === 'non-student' || (Auth::user()->status_identity === 'partner' && Auth::user()->resident_type === 'location')))
                              Location
                           @elseif(Auth::check() && Auth::user()->resident_type === 'non-resident')
                              Residence
                           @elseif(Auth::check() && Auth::user()->resident_type === 'resident')
                              Hall
                           @else
                              Hall / Residence / Location
                           @endif
                        </span>
                        <div class="sg-info-value"><span>{{ $data['city'] }}</span></div>
                     </div>
                  </div>

                  @if($data['delivery_address'] && $data['delivery_address'] !== 'N/A' && empty(Auth::user()->institution))
                     <div class="col-md-12">
                        <div class="sg-info-tile">
                           <span class="sg-info-label">Specific Address / Location Details</span>
                           <div class="sg-info-value">
                              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3bb77e" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                              <span>{{ $data['delivery_address'] }}</span>
                           </div>
                        </div>
                     </div>
                  @endif

                  @if($data['notes'])
                     <div class="col-md-12">
                        <div class="sg-info-tile is-note">
                           <span class="sg-info-label">Order Note</span>
                           <div class="sg-info-value">
                              <span>{{ $data['notes'] }}</span>
                           </div>
                        </div>
                     </div>
                  @endif
               </div>
            </div>
         </div>

         {{-- Right Column: Order Summary & Pay Action --}}
         <div class="col-lg-5">
            <div class="sg-pay-sidebar">
               <div class="sg-pay-card">
                  <div class="sg-card-head">
                     <div class="sg-card-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                     </div>
                     <div>
                        <h4 class="sg-card-title">Order Summary</h4>
                        <span class="sg-card-sub">Final amount due for this order</span>
                     </div>
                  </div>

                  <div class="sg-pay-totals">
                     <div class="sg-pay-row">
                        <span>Subtotal</span>
                        <strong>Gh {{ number_format($subtotal, 2) }}</strong>
                     </div>

                     @if(Session::has('coupon'))
                        <div class="sg-pay-row is-discount">
                           <span>Coupon ({{ session()->get('coupon')['coupon_name'] }} - {{ session()->get('coupon')['coupon_discount'] }}%)</span>
                           <strong>- Gh {{ number_format(session()->get('coupon')['discount_amount'], 2) }}</strong>
                        </div>
                     @endif

                     <div class="sg-pay-row">
                        <span>Delivery Fee</span>
                        <strong>Gh {{ number_format($deliveryFee, 2) }}</strong>
                     </div>

                     <div class="sg-pay-grand">
                        <span>Grand Total</span>
                        <strong>Gh {{ number_format($cartTotal, 2) }}</strong>
                     </div>
                  </div>

                  {{-- Payment Form (all hidden fields preserved) --}}
                  <form id="sgPayOrderForm" action="{{ route('store.order') }}" method="post">
                     @csrf
                     <input type="hidden" name="name" value="{{ $data['delivery_name'] }}">
                     <input type="hidden" name="email" value="{{ $data['delivery_email'] }}">
                     <input type="hidden" name="phone" value="{{ $data['delivery_phone'] }}">
                     <input type="hidden" name="region_id" value="{{ $data['region_id'] }}">
                     <input type="hidden" name="district_id" value="{{ $data['district_id'] }}">
                     <input type="hidden" name="city_id" value="{{ $data['city_id'] }}">
                     <input type="hidden" name="amount" value="{{ $cartTotal }}">
                     <input type="hidden" name="institution_region" value="{{ $data['region'] }}">
                     <input type="hidden" name="institution" value="{{ $data['district'] }}">
                     <input type="hidden" name="hall" value="{{ $data['city'] }}">
                     <input type="hidden" name="address" value="{{ $data['delivery_address'] }}">
                     <input type="hidden" name="notes" value="{{ $data['notes'] }}">

                     <button type="submit" class="sg-pay-submit">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        <span>Pay Now &bull; Gh {{ number_format($cartTotal, 2) }}</span>
                     </button>

                     <a href="javascript:history.back();" class="sg-pay-cancel">
                        Cancel &amp; Go Back
                     </a>
                  </form>

                  @php
                     $paySupportRaw = (string) ($setting->support_phone ?? '');
                     $paySupportFirst = trim(explode('/', $paySupportRaw)[0] ?? '');
                     $paySupportTel = preg_replace('/[^0-9+]/', '', $paySupportFirst);
                     $payWhatsappUrl = !empty($setting->twitter ?? null) ? trim((string) $setting->twitter) : '';
                  @endphp

                  <div class="sg-pay-protection">
                     <div class="sg-pay-prot-head">
                        <span class="sg-pay-prot-brand">
                           <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                           <span>Secured by <strong>Paystack</strong></span>
                        </span>
                        <span class="sg-pay-prot-enc">256-bit Encrypted</span>
                     </div>

                     <div class="sg-pay-methods" aria-label="Accepted payment methods">
                        <span class="sg-pay-method-pill">MTN MoMo</span>
                        <span class="sg-pay-method-pill">Telecel Cash</span>
                        <span class="sg-pay-method-pill">AT Money</span>
                        <span class="sg-pay-method-pill">Visa / Mastercard</span>
                     </div>

                     <ul class="sg-pay-prot-list">
                        <li>
                           <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                           <span><strong>Instant Official Receipt</strong> — Automatic email &amp; downloadable PDF invoice upon payment.</span>
                        </li>
                        <li>
                           <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                           <span><strong>Live Tracking &amp; Delivery Confirmation</strong> — Follow every order step and confirm receipt in your dashboard.</span>
                        </li>
                        <li>
                           <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                           <span><strong>Delivery &amp; Refund Guarantee</strong> — Missing, damaged, or undelivered item? Fast replacement or MoMo refund.</span>
                        </li>
                     </ul>

                     <div class="sg-pay-prot-foot">
                        <a href="{{ route('terms_conditions') }}#refund-policy" class="sg-pay-prot-link">Refund Policy</a>
                        @if($paySupportTel)
                           <a href="tel:{{ $paySupportTel }}" class="sg-pay-prot-link">Call {{ $paySupportFirst }}</a>
                        @endif
                        @if($payWhatsappUrl !== '')
                           <a href="{{ $payWhatsappUrl }}" target="_blank" rel="noopener noreferrer" class="sg-pay-prot-link">WhatsApp Support</a>
                        @endif
                     </div>
                  </div>
               </div>
            </div>
         </div>

      </div>
   </div>
</div>

<style>
   .sg-pay-page {
      padding: 28px 0 72px;
      background: #f8fafc;
      min-height: 65vh;
      font-family: 'Inter', sans-serif;
   }

   /* Header Card */
   .sg-pay-header {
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
   .sg-pay-breadcrumb {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 8px;
      flex-wrap: wrap;
   }
   .sg-pay-breadcrumb a {
      color: #3bb77e;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 5px;
   }
   .sg-bc-sep { color: #cbd5e1; }
   .sg-bc-current { color: #64748b; }
   .sg-pay-title-row {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
   }
   .sg-pay-title {
      font-family: 'Outfit', sans-serif;
      font-size: 28px;
      font-weight: 800;
      color: #253d4e;
      margin: 0;
      letter-spacing: -0.02em;
      line-height: 1.2;
   }
   .sg-pay-step-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 12px;
      border-radius: 999px;
      background: #dcfce7;
      color: #15803d;
      font-size: 12px;
      font-weight: 700;
      border: 1px solid #bbf7d0;
   }
   .sg-pay-subtitle {
      margin: 6px 0 0;
      font-size: 13.5px;
      color: #64748b;
   }
   .sg-pay-btn-back {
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
   .sg-pay-btn-back:hover {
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
      margin-bottom: 22px;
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

   /* Cards */
   .sg-pay-card {
      background: #ffffff;
      border: 1px solid #eef2f6;
      border-radius: 20px;
      padding: 24px;
      box-shadow: 0 8px 30px rgba(15, 23, 42, 0.035);
   }
   .sg-pay-sidebar {
      position: sticky;
      top: 96px;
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
   .sg-edit-chip {
      font-size: 12.5px;
      font-weight: 700;
      color: #3bb77e !important;
      background: #f0fdf4;
      border: 1px solid #bbf7d0;
      padding: 5px 12px;
      border-radius: 999px;
      text-decoration: none !important;
      transition: all 0.16s ease;
   }
   .sg-edit-chip:hover {
      background: #3bb77e;
      border-color: #3bb77e;
      color: #ffffff !important;
   }

   /* Info Tiles */
   .sg-info-tile {
      background: #f8fafc;
      border: 1px solid #eef2f6;
      border-radius: 13px;
      padding: 13px 15px;
      height: 100%;
   }
   .sg-info-tile.is-note {
      background: #fffbeb;
      border-color: #fde68a;
   }
   .sg-info-label {
      display: block;
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #94a3b8;
      margin-bottom: 6px;
   }
   .sg-info-tile.is-note .sg-info-label {
      color: #b45309;
   }
   .sg-info-value {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
      font-weight: 700;
      color: #253d4e;
      word-break: break-word;
   }
   .sg-info-tile.is-note .sg-info-value {
      color: #78350f;
      font-weight: 600;
   }
   .sg-info-value svg { flex-shrink: 0; }

   /* Order Summary Totals */
   .sg-pay-totals {
      background: #f8fafc;
      border: 1px solid #eef2f6;
      border-radius: 14px;
      padding: 6px 16px;
      margin-bottom: 20px;
   }
   .sg-pay-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 11px 0;
      border-bottom: 1px dashed #e2e8f0;
      font-size: 13.5px;
      color: #64748b;
      font-weight: 600;
   }
   .sg-pay-row strong {
      color: #253d4e;
      font-weight: 700;
   }
   .sg-pay-row.is-discount strong {
      color: #ef4444;
   }
   .sg-pay-grand {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 0 8px;
   }
   .sg-pay-grand span {
      font-family: 'Outfit', sans-serif;
      font-size: 15.5px;
      font-weight: 800;
      color: #253d4e;
   }
   .sg-pay-grand strong {
      font-family: 'Outfit', sans-serif;
      font-size: 25px;
      font-weight: 800;
      color: #3bb77e;
   }

   /* Pay Submit Button */
   .sg-pay-submit {
      width: 100%;
      height: 50px;
      border: none;
      border-radius: 14px;
      background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
      color: #ffffff !important;
      font-family: 'Outfit', sans-serif;
      font-size: 16px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      cursor: pointer;
      box-shadow: 0 10px 24px rgba(59, 183, 126, 0.3);
      transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
   }
   .sg-pay-submit:hover {
      filter: brightness(1.05);
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(59, 183, 126, 0.4);
   }
   .sg-pay-cancel {
      display: block;
      text-align: center;
      margin-top: 10px;
      padding: 8px;
      border-radius: 10px;
      font-size: 13px;
      font-weight: 700;
      color: #64748b !important;
      text-decoration: none !important;
      transition: color 0.16s ease, background-color 0.16s ease;
   }
   .sg-pay-cancel:hover {
      color: #dc2626 !important;
      background: #fef2f2;
   }
   .sg-pay-protection {
      margin-top: 16px;
      padding: 14px 15px;
      border-radius: 14px;
      background: #f0fdf4;
      border: 1px solid #bbf7d0;
   }
   .sg-pay-prot-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 10px;
   }
   .sg-pay-prot-brand {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 700;
      color: #166534;
   }
   .sg-pay-prot-enc {
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #15803d;
      background: #dcfce7;
      border: 1px solid #86efac;
      padding: 2px 8px;
      border-radius: 999px;
   }
   .sg-pay-methods {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      margin-bottom: 12px;
   }
   .sg-pay-method-pill {
      font-size: 11px;
      font-weight: 700;
      color: #253d4e;
      background: #ffffff;
      border: 1px solid #dcfce7;
      padding: 3px 9px;
      border-radius: 999px;
   }
   .sg-pay-prot-list {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      gap: 8px;
   }
   .sg-pay-prot-list li {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      font-size: 12px;
      line-height: 1.45;
      color: #166534;
   }
   .sg-pay-prot-list li svg {
      flex-shrink: 0;
      margin-top: 2px;
   }
   .sg-pay-prot-list li strong {
      color: #14532d;
   }
   .sg-pay-prot-foot {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 12px;
      padding-top: 10px;
      border-top: 1px dashed #bbf7d0;
   }
   .sg-pay-prot-link {
      font-size: 12px;
      font-weight: 700;
      color: #15803d !important;
      text-decoration: underline !important;
      text-underline-offset: 2px;
   }
   .sg-pay-prot-link:hover {
      color: #14532d !important;
   }

   @media (max-width: 991px) {
      .sg-pay-sidebar { position: static; }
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
      .sg-pay-page { padding: 16px 0 48px; }
      .sg-pay-header { padding: 16px 18px; border-radius: 16px; }
      .sg-pay-title { font-size: 22px; }
      .sg-pay-card { padding: 18px; border-radius: 16px; }
      .sg-pay-header-actions { width: 100%; }
      .sg-pay-btn-back { width: 100%; justify-content: center; }
   }
</style>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        $('#sgPayOrderForm').on('submit', function(e) {
            var skipModal = localStorage.getItem('skip_delivery_conditions_modal');
            if (skipModal === 'true') {
                return true;
            }

            e.preventDefault();
            var formEl = this;

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '<h4 style="color: #253D4E; font-weight: 800; font-family: \'Outfit\', sans-serif; margin: 0;">Delivery Conditions</h4>',
                    html: `
                        <div style="text-align: left; font-family: 'Inter', sans-serif; font-size: 13.5px; color: #475569; line-height: 1.6;">
                            <p class="mb-3">Please note our delivery schedule before completing payment:</p>
                            <ul style="list-style-type: none; padding-left: 0; margin-bottom: 14px;">
                                <li style="margin-bottom: 7px;"><strong>Delivery Days:</strong> {{ $deliveryDaysFormatted }}.</li>
                                <li style="margin-bottom: 7px;"><strong>Cutoff Hour:</strong> Orders on delivery days must be placed <strong>before {{ $cutoffTimeFormatted }}</strong> for same-day delivery.</li>
                                <li style="margin-bottom: 7px;"><strong>Queued Orders:</strong> Orders placed after {{ $cutoffTimeFormatted }} (or on non-delivery days) are queued for the next delivery day.</li>
                            </ul>
                            <div style="background-color: #f0fdf4; padding: 12px 14px; border-radius: 12px; border: 1px solid #bbf7d0; margin-bottom: 14px;">
                                <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; display: block;">Estimated Delivery Date</span>
                                <span style="color: #15803d; font-weight: 800; font-size: 15px;">{{ $deliveryInfo['next_delivery_date_formatted'] }}</span>
                                <span style="color: #64748b; font-size: 12.5px;">({{ $deliveryInfo['proximity_days'] == 0 ? 'Today' : 'in ' . $deliveryInfo['proximity_days'] . ' days' }})</span>
                                @if($deliveryInfo['is_queued'])
                                    <br><span style="color: #b45309; font-size: 12px; font-weight: 700;">Queued order</span>
                                @endif
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px; justify-content: flex-start;">
                                <input type="checkbox" id="dont_show_again" style="width: 17px; height: 17px; cursor: pointer; margin: 0; accent-color: #3bb77e;">
                                <label for="dont_show_again" style="cursor: pointer; font-weight: 600; color: #253D4E; margin: 0; font-size: 13px;">Don't show this notification again</label>
                            </div>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonColor: '#3bb77e',
                    cancelButtonColor: '#94a3b8',
                    confirmButtonText: 'Proceed to Payment',
                    cancelButtonText: 'Cancel',
                    focusConfirm: false,
                    preConfirm: () => {
                        const checked = document.getElementById('dont_show_again').checked;
                        return { dontShowAgain: checked };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (result.value.dontShowAgain) {
                            localStorage.setItem('skip_delivery_conditions_modal', 'true');
                        }
                        $('#sgPayOrderForm').off('submit');
                        formEl.submit();
                    }
                });
            } else {
                if (confirm("Delivery days are {{ $deliveryDaysFormatted }}. Estimated delivery: {{ $deliveryInfo['next_delivery_date_formatted'] }}. Proceed to payment?")) {
                    $('#sgPayOrderForm').off('submit');
                    formEl.submit();
                }
            }
        });
    });
</script>
@endsection
