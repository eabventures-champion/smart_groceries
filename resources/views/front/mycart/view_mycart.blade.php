@extends('front.master')
@section('content')
@section('title')
Shopping Cart — Smart Groceries & Delivery
@endsection

<div class="sg-cart-page">
   <div class="container">

      @if (Cart::content()->count() > 0)
         @php
            $deliveryInfo = \App\Models\Order::getDeliveryEstimation();
            $deliveryDaysText = \App\Models\SiteSetting::getDeliveryDaysFormatted();
            $cutoffTimeText = \App\Models\SiteSetting::getCutoffTimeFormatted();
            $cartItemCount = Cart::content()->count();
         @endphp

         {{-- Compact Cart Header Card --}}
         <div class="sg-cart-header">
            <div class="sg-cart-header-left">
               <nav class="sg-cart-breadcrumb" aria-label="Breadcrumb">
                  <a href="/"><i class="fi-rs-home"></i> Home</a>
                  <span class="sg-bc-sep">/</span>
                  <span class="sg-bc-current">Shopping Cart</span>
               </nav>
               <div class="sg-cart-title-row">
                  <h1 class="sg-cart-title">Shopping Cart</h1>
                  <span class="sg-cart-count-pill">
                     <span id="cartCountHeader">{{ $cartItemCount }}</span> {{ $cartItemCount == 1 ? 'item' : 'items' }}
                  </span>
               </div>
               <p class="sg-cart-subtitle">Review your items, adjust quantities or options, and head to checkout.</p>
            </div>

            <div class="sg-cart-header-actions">
               <a href="#sgQuickAddSection" class="sg-btn-addmore">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  Add More Items
               </a>
               <a href="{{ route('shop.page') }}" class="sg-btn-continue">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                  Shop All
               </a>
               <a href="{{ route('cart.empty') }}" class="sg-btn-clear" onclick="return confirm('Clear all items from your cart?');">
                  <i class="fi-rs-trash"></i>
                  Clear Cart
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

         {{-- Main 2-Column Cart Grid --}}
         <div class="row g-4 align-items-start">

            {{-- Left Column: Cart Items --}}
            <div class="col-lg-8">
               <div class="sg-cart-card sg-items-card">
                  <div class="table-responsive shopping-summery">
                     <table class="table table-wishlist align-middle mb-0">
                        <thead>
                           <tr class="main-heading">
                              <th class="custome-checkbox start"></th>
                              <th scope="col">Product</th>
                              <th scope="col">Unit Price</th>
                              <th scope="col">Options</th>
                              <th scope="col">Quantity</th>
                              <th scope="col">Subtotal</th>
                              <th scope="col" class="end text-center">Action</th>
                           </tr>
                        </thead>
                        <tbody id="cartPage">
                           {{-- Shimmer placeholder until cart() AJAX populates --}}
                           <tr class="sg-cart-skeleton-row">
                              <td colspan="7">
                                 <div class="sg-cart-skeleton">
                                    <div class="sg-skel-thumb"></div>
                                    <div class="sg-skel-lines">
                                       <div class="sg-skel-line w-60"></div>
                                       <div class="sg-skel-line w-35"></div>
                                    </div>
                                    <div class="sg-skel-pill"></div>
                                 </div>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>

               {{-- Add More Items / Buy Again Shelf --}}
               @php
                  $hasBuyAgain = isset($buyAgainProducts) && $buyAgainProducts->isNotEmpty();
                  $quickShelfProducts = isset($quickAddProducts) ? $quickAddProducts : collect();
               @endphp
               @if($hasBuyAgain || $quickShelfProducts->isNotEmpty())
                  <div class="sg-cart-card sg-quickadd-card mt-4 is-mob-collapsed" id="sgQuickAddSection">
                     <div class="sg-quickadd-head">
                        <div class="sg-quickadd-head-top" id="sgQuickAddHeadToggle">
                           <div class="sg-card-head mb-0">
                              <div class="sg-card-icon">
                                 <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                              </div>
                              <div>
                                 <h4 class="sg-card-title">Add More Items</h4>
                                 <span class="sg-card-sub">Buy an item again or quickly add another size &amp; essential</span>
                              </div>
                           </div>
                           <button type="button"
                                   class="sg-qa-mob-toggle"
                                   id="sgQuickAddToggleBtn"
                                   aria-expanded="false"
                                   aria-controls="sgQuickAddGrid">
                              <span id="sgQuickAddToggleText">Show</span>
                              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                           </button>
                        </div>

                        <div class="sg-quickadd-tools">
                           <div class="sg-quickadd-search">
                              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                              <input type="text" id="sgQuickAddSearch" placeholder="Search items..." autocomplete="off">
                           </div>
                           @if($hasBuyAgain)
                              <div class="sg-quickadd-tabs" role="tablist">
                                 <button type="button" class="sg-qa-tab is-active" data-qa-tab="buy-again">Buy Again</button>
                                 <button type="button" class="sg-qa-tab" data-qa-tab="popular">Quick Picks</button>
                              </div>
                           @endif
                        </div>
                     </div>

                     <div class="sg-quickadd-grid" id="sgQuickAddGrid">
                        @if($hasBuyAgain)
                           @foreach($buyAgainProducts as $item)
                              @php
                                 $minAttrPrice = $item->attributes->where('status', 1)->min('price');
                                 $basePrice = $minAttrPrice ?? ($item->selling_price ?? 0);
                                 $disc = (float) ($item->discount_price ?? 0);
                                 $displayPrice = $disc > 0 ? round($basePrice * (100 - $disc) / 100, 2) : $basePrice;
                              @endphp
                              <div class="sg-qa-item" data-product-id="{{ $item->id }}" data-qa-group="buy-again" data-qa-name="{{ strtolower($item->product_name . ' ' . ($item->category->category_name ?? '')) }}">
                                 <a href="{{ url('product/details/' . $item->id . '/' . $item->product_slug) }}" class="sg-qa-thumb">
                                    <img src="{{ asset($item->product_thumbnail) }}" alt="{{ $item->product_name }}" loading="lazy">
                                    <span class="sg-qa-badge">Buy Again</span>
                                 </a>
                                 <div class="sg-qa-info">
                                    <span class="sg-qa-cat">{{ $item->category->category_name ?? 'Grocery' }}</span>
                                    <a href="{{ url('product/details/' . $item->id . '/' . $item->product_slug) }}" class="sg-qa-name">{{ $item->product_name }}</a>
                                    <div class="sg-qa-bottom">
                                       <span class="sg-qa-price">Gh {{ number_format((float) $displayPrice, 2) }}</span>
                                       <button type="button" class="sg-qa-add-btn" id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#quickViewModal" onclick="productView(this.id)">
                                          + Add
                                       </button>
                                    </div>
                                 </div>
                              </div>
                           @endforeach
                        @endif

                        @foreach($quickShelfProducts as $item)
                           @php
                              $minAttrPrice = $item->attributes->where('status', 1)->min('price');
                              $basePrice = $minAttrPrice ?? ($item->selling_price ?? 0);
                              $disc = (float) ($item->discount_price ?? 0);
                              $displayPrice = $disc > 0 ? round($basePrice * (100 - $disc) / 100, 2) : $basePrice;
                           @endphp
                           <div class="sg-qa-item {{ $hasBuyAgain ? 'd-none' : '' }}" data-product-id="{{ $item->id }}" data-qa-group="popular" data-qa-name="{{ strtolower($item->product_name . ' ' . ($item->category->category_name ?? '')) }}">
                              <a href="{{ url('product/details/' . $item->id . '/' . $item->product_slug) }}" class="sg-qa-thumb">
                                 <img src="{{ asset($item->product_thumbnail) }}" alt="{{ $item->product_name }}" loading="lazy">
                              </a>
                              <div class="sg-qa-info">
                                 <span class="sg-qa-cat">{{ $item->category->category_name ?? 'Grocery' }}</span>
                                 <a href="{{ url('product/details/' . $item->id . '/' . $item->product_slug) }}" class="sg-qa-name">{{ $item->product_name }}</a>
                                 <div class="sg-qa-bottom">
                                    <span class="sg-qa-price">Gh {{ number_format((float) $displayPrice, 2) }}</span>
                                    <button type="button" class="sg-qa-add-btn" id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#quickViewModal" onclick="productView(this.id)">
                                       + Add
                                    </button>
                                 </div>
                              </div>
                           </div>
                        @endforeach
                     </div>

                     <div class="sg-qa-empty d-none" id="sgQuickAddEmpty">
                        No matching items found. <a href="{{ route('shop.page') }}">Browse the full shop &rarr;</a>
                     </div>

                     <div class="sg-quickadd-footer">
                        <a href="{{ route('shop.page') }}" class="sg-qa-browse-link">
                           Browse all products in shop &rarr;
                        </a>
                     </div>
                  </div>
               @endif
            </div>

            {{-- Right Column: Sticky Order Summary + Promo Code --}}
            <div class="col-lg-4">
               <div class="sg-cart-sidebar">

                  {{-- Order Summary Card --}}
                  <div class="sg-cart-card cart-totals-card">
                     <div class="sg-card-head">
                        <div class="sg-card-icon">
                           <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        </div>
                        <div>
                           <h4 class="sg-card-title">Order Summary</h4>
                           <span class="sg-card-sub">Calculated with live cart totals</span>
                        </div>
                     </div>

                     <div class="sg-summary-table-wrap">
                        <table class="table no-border align-middle mb-0">
                           <tbody id="couponCalField">
                              <tr>
                                 <td class="cart_total_label"><h6 class="text-muted">Loading totals…</h6></td>
                                 <td class="cart_total_amount"><h4 class="text-brand">—</h4></td>
                              </tr>
                           </tbody>
                        </table>
                     </div>

                     {{-- Fused Inline Promo Code --}}
                     @if(!Session::has('coupon'))
                        <div class="sg-inline-coupon" id="couponField">
                           <div class="sg-inline-coupon-head">
                              <span class="sg-inline-coupon-badge">
                                 <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                              </span>
                              <div>
                                 <strong>Promo Code</strong>
                                 <span>Apply a student or promo coupon</span>
                              </div>
                           </div>
                           <form action="#" onsubmit="event.preventDefault(); applyCoupon();" class="sg-coupon-form">
                              <input type="text" class="sg-coupon-input" id="coupon_name" placeholder="Enter coupon code" autocomplete="off">
                              <button type="button" onclick="applyCoupon()" class="sg-coupon-btn">Apply</button>
                           </form>
                        </div>
                     @endif

                     <a href="{{ route('checkout') }}" class="sg-btn-checkout">
                        <span>Proceed to Checkout</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                     </a>

                     <div class="sg-trust-strip">
                        <div class="sg-trust-item">
                           <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                           <span>Secure MoMo &amp; Card</span>
                        </div>
                        <div class="sg-trust-item">
                           <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                           <span>Fast Campus Drop</span>
                        </div>
                     </div>
                  </div>

               </div>
            </div>

         </div>

      @else
         {{-- Empty Cart State --}}
         <div class="sg-empty-cart-wrap">
            <div class="sg-empty-cart-card">
               <div class="sg-empty-icon-ring">
                  <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#3bb77e" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                     <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                     <line x1="3" y1="6" x2="21" y2="6"></line>
                     <path d="M16 10a4 4 0 0 1-8 0"></path>
                  </svg>
               </div>
               <h2 class="sg-empty-title">Your cart is empty</h2>
               <p class="sg-empty-desc">
                  Looks like you haven't added any groceries yet. Explore fresh campus essentials, snacks, and drinks for fast doorstep delivery.
               </p>
               <div class="sg-empty-actions">
                  <a href="{{ route('shop.page') }}" class="sg-btn-checkout sg-empty-primary">
                     <span>Start Shopping</span>
                     <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                  </a>
                  <a href="/" class="sg-btn-continue">Back to Home</a>
               </div>
            </div>
         </div>
      @endif

   </div>
</div>

<script>
   document.addEventListener('DOMContentLoaded', function() {
      // Load cart items immediately on the cart page instead of waiting for the 1s global delay
      setTimeout(function() {
         if (typeof cart === 'function') { cart(); }
         if (typeof couponCalculation === 'function') { couponCalculation(); }
      }, 60);

      // Quick Add / Buy Again tabs + live search filter
      var activeQaTab = document.querySelector('.sg-qa-tab.is-active')
         ? document.querySelector('.sg-qa-tab.is-active').getAttribute('data-qa-tab')
         : 'popular';
      var qaSearch = document.getElementById('sgQuickAddSearch');
      var qaEmpty = document.getElementById('sgQuickAddEmpty');

      function filterQuickAdd() {
         var query = qaSearch ? qaSearch.value.trim().toLowerCase() : '';
         var items = document.querySelectorAll('#sgQuickAddGrid .sg-qa-item');
         var visibleCount = 0;

         items.forEach(function(item) {
            var group = item.getAttribute('data-qa-group');
            var name = item.getAttribute('data-qa-name') || '';
            // When searching, search across all items; otherwise respect active tab
            var matchesGroup = query ? true : (group === activeQaTab);
            var matchesQuery = !query || name.indexOf(query) !== -1;

            if (matchesGroup && matchesQuery) {
               item.classList.remove('d-none');
               visibleCount++;
            } else {
               item.classList.add('d-none');
            }
         });

         if (qaEmpty) {
            qaEmpty.classList.toggle('d-none', visibleCount > 0);
         }
      }

      document.querySelectorAll('.sg-qa-tab').forEach(function(btn) {
         btn.addEventListener('click', function() {
            document.querySelectorAll('.sg-qa-tab').forEach(function(b) { b.classList.remove('is-active'); });
            btn.classList.add('is-active');
            activeQaTab = btn.getAttribute('data-qa-tab');
            if (qaSearch) qaSearch.value = '';
            filterQuickAdd();
         });
      });

      if (qaSearch) {
         qaSearch.addEventListener('input', filterQuickAdd);
      }

      var qaSection = document.getElementById('sgQuickAddSection');
      var qaToggleBtn = document.getElementById('sgQuickAddToggleBtn');
      var qaHeadToggle = document.getElementById('sgQuickAddHeadToggle');
      var qaToggleText = document.getElementById('sgQuickAddToggleText');

      function setQuickAddOpen(open) {
         if (!qaSection) return;
         qaSection.classList.toggle('is-mob-collapsed', !open);
         if (qaToggleBtn) qaToggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
         if (qaToggleText) qaToggleText.textContent = open ? 'Hide' : 'Show';
      }

      if (qaHeadToggle && qaSection) {
         qaHeadToggle.addEventListener('click', function(e) {
            if (window.innerWidth > 767) return;
            var isOpen = !qaSection.classList.contains('is-mob-collapsed');
            setQuickAddOpen(!isOpen);
         });
      }

      document.querySelectorAll('a[href="#sgQuickAddSection"]').forEach(function(link) {
         link.addEventListener('click', function() {
            setQuickAddOpen(true);
         });
      });

      // Live-hide items from "Add More Items" as soon as they are added to cart
      window.syncQuickAddShelf = function(carts) {
         if (!carts) return;
         var inCartIds = {};
         Object.keys(carts).forEach(function(k) {
            if (carts[k] && carts[k].id !== undefined) {
               inCartIds[String(carts[k].id)] = true;
            }
         });
         var remaining = 0;
         document.querySelectorAll('#sgQuickAddGrid .sg-qa-item').forEach(function(item) {
            var pid = item.getAttribute('data-product-id');
            if (pid && inCartIds[String(pid)]) {
               item.setAttribute('data-in-cart', '1');
               item.classList.add('d-none');
            } else {
               item.removeAttribute('data-in-cart');
               remaining++;
            }
         });
         var section = document.getElementById('sgQuickAddSection');
         if (section && remaining === 0) {
            section.classList.add('d-none');
         } else {
            if (section) section.classList.remove('d-none');
            filterQuickAdd();
            // Keep items in cart hidden after filterQuickAdd
            document.querySelectorAll('#sgQuickAddGrid .sg-qa-item[data-in-cart="1"]').forEach(function(item) {
               item.classList.add('d-none');
            });
         }
      };
   });
</script>

<style>
   /* =====================================================
      Smart Groceries — Redesigned Shopping Cart Page
      ===================================================== */
   .sg-cart-page {
      padding: 28px 0 72px;
      background: #f8fafc;
      min-height: 62vh;
      font-family: 'Inter', sans-serif;
   }

   /* ----- Header Card ----- */
   .sg-cart-header {
      background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 22px 26px;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      flex-wrap: wrap;
      box-shadow: 0 6px 24px rgba(15, 23, 42, 0.03);
   }
   .sg-cart-breadcrumb {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 8px;
   }
   .sg-cart-breadcrumb a {
      color: #3bb77e;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 5px;
   }
   .sg-cart-breadcrumb a:hover {
      color: #2ca36c;
   }
   .sg-bc-sep {
      color: #cbd5e1;
   }
   .sg-bc-current {
      color: #64748b;
   }
   .sg-cart-title-row {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
   }
   .sg-cart-title {
      font-family: 'Outfit', sans-serif;
      font-size: 28px;
      font-weight: 800;
      color: #253d4e;
      margin: 0;
      letter-spacing: -0.02em;
      line-height: 1.2;
   }
   .sg-cart-count-pill {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 4px 12px;
      border-radius: 999px;
      background: #dcfce7;
      color: #15803d;
      font-size: 12.5px;
      font-weight: 700;
      border: 1px solid #bbf7d0;
   }
   .sg-cart-subtitle {
      margin: 6px 0 0;
      font-size: 13.5px;
      color: #64748b;
      line-height: 1.5;
   }
   .sg-cart-header-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
   }
   .sg-btn-addmore {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 10px 16px;
      border-radius: 12px;
      background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
      border: none;
      color: #ffffff !important;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none;
      box-shadow: 0 4px 14px rgba(59, 183, 126, 0.25);
      transition: all 0.2s ease;
   }
   .sg-btn-addmore:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(59, 183, 126, 0.35);
      color: #ffffff !important;
   }
   .sg-btn-continue {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 10px 16px;
      border-radius: 12px;
      background: #ffffff;
      border: 1px solid #dbe4ee;
      color: #253d4e;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.2s ease;
   }
   .sg-btn-continue:hover {
      border-color: #3bb77e;
      color: #3bb77e;
      background: #f0fdf4;
      transform: translateY(-1px);
   }
   .sg-btn-clear {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 10px 14px;
      border-radius: 12px;
      background: #fff5f5;
      border: 1px solid #fecaca;
      color: #dc2626;
      font-size: 13px;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.2s ease;
   }
   .sg-btn-clear:hover {
      background: #dc2626;
      border-color: #dc2626;
      color: #ffffff;
   }

   /* ----- Delivery Schedule Banner ----- */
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
   .sg-delivery-body {
      flex: 1;
      min-width: 0;
   }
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
   .sg-delivery-text strong {
      color: #253d4e;
   }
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
   .sg-delivery-date-pill.is-queued .sg-dd-value {
      color: #b45309;
   }
   .sg-dd-sub {
      font-size: 11.5px;
      font-weight: 600;
      color: #64748b;
   }

   /* ----- Cards ----- */
   .sg-cart-card {
      background: #ffffff;
      border: 1px solid #eef2f6;
      border-radius: 20px;
      padding: 22px;
      box-shadow: 0 8px 30px rgba(15, 23, 42, 0.035);
   }
   .sg-items-card {
      padding: 0;
      overflow: visible;
   }
   .sg-cart-sidebar {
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
      margin-bottom: 16px;
   }
   .sg-card-icon {
      width: 40px;
      height: 40px;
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

   /* ----- Cart Items Table ----- */
   .sg-items-card .shopping-summery {
      overflow-x: auto;
      border-radius: 20px;
   }
   .shopping-summery table.table-wishlist {
      border: none !important;
      margin-bottom: 0 !important;
      width: 100%;
   }
   .shopping-summery table.table-wishlist th.custome-checkbox,
   .shopping-summery table.table-wishlist td.custome-checkbox {
      display: none !important;
   }
   .shopping-summery table.table-wishlist thead tr {
      background: #f8fafc !important;
      border-bottom: 1px solid #eef2f6 !important;
   }
   .shopping-summery table.table-wishlist thead th {
      background: transparent !important;
      border: none !important;
      font-family: 'Inter', sans-serif;
      font-weight: 700;
      color: #64748b;
      padding: 14px 16px !important;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      font-size: 11.5px;
      white-space: nowrap;
   }
   .shopping-summery table.table-wishlist tbody tr.cart-item-row {
      border-bottom: 1px solid #f1f5f9 !important;
      transition: background 0.18s ease;
   }
   .shopping-summery table.table-wishlist tbody tr.cart-item-row:last-child {
      border-bottom: none !important;
   }
   .shopping-summery table.table-wishlist tbody tr.cart-item-row:hover {
      background-color: #fafcfb !important;
   }
   .shopping-summery table.table-wishlist tbody td {
      border: none !important;
      background: transparent !important;
      padding: 16px !important;
      vertical-align: middle !important;
   }
   /* Product cell: flex image + title */
   .shopping-summery table.table-wishlist tbody td.product-thumbnail {
      display: flex !important;
      align-items: center;
      gap: 14px;
      min-width: 210px;
   }
   .shopping-summery table.table-wishlist tbody td.product-thumbnail img {
      width: 66px;
      height: 66px;
      object-fit: cover;
      border-radius: 14px;
      border: 1px solid #eef2f6;
      background: #f8fafc;
      padding: 3px;
      flex-shrink: 0;
      margin: 0 !important;
   }
   .shopping-summery table.table-wishlist tbody td.product-thumbnail h6 {
      margin: 0;
      font-weight: 700;
      font-family: 'Outfit', sans-serif;
      font-size: 15px;
      line-height: 1.35;
   }
   .shopping-summery table.table-wishlist tbody td.product-thumbnail h6 a {
      color: #253d4e;
      text-decoration: none;
   }
   .shopping-summery table.table-wishlist tbody td.product-thumbnail h6 a:hover {
      color: #3bb77e;
   }

   /* Unit price & subtotal */
   .shopping-summery .cart-unit-price {
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      font-weight: 700;
      color: #475569;
      margin: 0;
      white-space: nowrap;
      transition: color 0.35s ease, opacity 0.25s ease;
   }
   .shopping-summery .cart-subtotal {
      font-family: 'Outfit', sans-serif;
      font-size: 16px;
      font-weight: 800;
      color: #253d4e !important;
      margin: 0;
      white-space: nowrap;
      transition: color 0.35s ease, opacity 0.25s ease;
   }

   /* Quantity Stepper */
   .shopping-summery .detail-qty {
      border-radius: 999px !important;
      border: 1px solid #d1fae5 !important;
      padding: 3px 6px !important;
      background: #f0fdf4 !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      height: 36px !important;
      min-width: 100px !important;
      box-shadow: none !important;
      flex-direction: row-reverse;
   }
   .shopping-summery .detail-qty .qty-val {
      border: none !important;
      font-weight: 800 !important;
      color: #1e293b !important;
      width: 30px !important;
      text-align: center !important;
      background: transparent !important;
      font-size: 14px !important;
      margin: 0 !important;
      padding: 0 !important;
      box-shadow: none !important;
      outline: none !important;
   }
   .shopping-summery .detail-qty a {
      color: #ffffff !important;
      background-color: #3bb77e !important;
      width: 26px !important;
      height: 26px !important;
      border-radius: 50% !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-weight: 800 !important;
      font-size: 15px !important;
      line-height: 1 !important;
      text-decoration: none !important;
      cursor: pointer !important;
      transition: background 0.18s ease, transform 0.15s ease !important;
      box-shadow: 0 2px 6px rgba(59, 183, 126, 0.25) !important;
   }
   .shopping-summery .detail-qty a:hover {
      background-color: #2ca36c !important;
      transform: scale(1.06) !important;
   }
   .shopping-summery .detail-qty a.is-disabled {
      background-color: #cbd5e1 !important;
      color: #ffffff !important;
      opacity: 0.65 !important;
      cursor: not-allowed !important;
      box-shadow: none !important;
      transform: none !important;
   }
   .shopping-summery .detail-qty a.is-disabled:hover {
      background-color: #cbd5e1 !important;
      transform: none !important;
   }

   /* Properties / Options */
   .cart-properties-cell {
      min-width: 145px;
   }
   .cart-prop-label {
      font-size: 10.5px;
      color: #94a3b8;
      display: block;
      margin-bottom: 4px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      font-family: 'Inter', sans-serif;
   }
   .cart-prop-value {
      font-size: 12.5px;
      font-weight: 700;
      color: #166534;
      font-family: 'Inter', sans-serif;
      background: #f0fdf4;
      padding: 4px 10px;
      border-radius: 8px;
      display: inline-block;
      border: 1px solid #bbf7d0;
   }
   .cart-prop-select {
      border-radius: 10px !important;
      padding: 6px 28px 6px 10px !important;
      font-size: 12.5px !important;
      font-weight: 600 !important;
      min-width: 126px !important;
      border: 1px solid #e2e8f0 !important;
      background-color: #f8fafc !important;
      color: #253d4e !important;
      cursor: pointer;
   }
   .cart-properties-cell .sg-select-wrap {
      min-width: 126px;
   }
   .cart-properties-cell .sg-select-trigger {
      min-height: 34px !important;
      padding: 5px 10px !important;
      font-size: 12.5px !important;
      border-radius: 10px !important;
   }

   /* Remove Button */
   .shopping-summery table.table-wishlist tbody td.action a {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      background: #f8fafc;
      border: 1px solid #eef2f6;
      color: #94a3b8 !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s ease;
   }
   .shopping-summery table.table-wishlist tbody td.action a:hover {
      background: #fef2f2;
      border-color: #fecaca;
      color: #ef4444 !important;
      transform: translateY(-1px);
   }

   /* Skeleton Loader */
   .sg-cart-skeleton {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 12px 6px;
   }
   .sg-skel-thumb,
   .sg-skel-line,
   .sg-skel-pill {
      background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
      background-size: 200% 100%;
      animation: sgShimmer 1.3s infinite linear;
      border-radius: 10px;
   }
   .sg-skel-thumb { width: 64px; height: 64px; flex-shrink: 0; }
   .sg-skel-lines { flex: 1; display: flex; flex-direction: column; gap: 8px; }
   .sg-skel-line { height: 14px; }
   .sg-skel-line.w-60 { width: 60%; }
   .sg-skel-line.w-35 { width: 35%; }
   .sg-skel-pill { width: 92px; height: 32px; border-radius: 999px; }
   @keyframes sgShimmer {
      0% { background-position: 200% 0; }
      100% { background-position: -200% 0; }
   }

   /* ----- Order Summary Card ----- */
   .sg-summary-table-wrap {
      background: #f8fafc;
      border: 1px solid #eef2f6;
      border-radius: 14px;
      padding: 4px 16px;
      margin-bottom: 18px;
   }
   .cart-totals-card table {
      margin-bottom: 0;
      width: 100%;
   }
   .cart-totals-card table tbody {
      display: block;
      width: 100%;
   }
   .cart-totals-card table tr {
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      gap: 10px;
      width: 100%;
      border-bottom: 1px dashed #e2e8f0 !important;
   }
   .cart-totals-card table tr:last-child {
      border-bottom: none !important;
   }
   .cart-totals-card table td {
      display: block !important;
      width: auto !important;
      background: transparent !important;
      padding: 11px 0 !important;
      border: none !important;
   }
   .cart-totals-card table td::before {
      display: none !important;
      content: none !important;
   }
   .cart-totals-card table td.cart_total_amount {
      text-align: right !important;
      flex-shrink: 0;
   }
   .cart-totals-card table td.cart_total_amount h4,
   .cart-totals-card table td.cart_total_amount h6 {
      text-align: right !important;
   }
   .cart-totals-card table td h6.text-muted {
      font-family: 'Inter', sans-serif;
      font-weight: 600;
      color: #64748b !important;
      margin: 0;
      font-size: 13.5px;
   }
   .cart-totals-card table td h4.text-brand {
      font-family: 'Inter', sans-serif;
      font-weight: 700;
      color: #253d4e !important;
      margin: 0;
      font-size: 14.5px;
   }
   .cart-totals-card table tr:last-child td h6.text-muted {
      color: #253d4e !important;
      font-weight: 700;
      font-size: 14.5px;
   }
   .cart-totals-card table tr:last-child td h4.text-brand {
      color: #3bb77e !important;
      font-size: 24px !important;
      font-weight: 800 !important;
      font-family: 'Outfit', sans-serif !important;
   }
   .cart-totals-card table td h6.text-brand a {
      color: #ef4444 !important;
      margin-left: 8px;
      font-size: 13px;
      cursor: pointer;
   }

   /* Checkout Button */
   .sg-btn-checkout {
      background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
      border: none;
      color: #ffffff !important;
      padding: 14px 24px;
      font-family: 'Outfit', sans-serif;
      font-weight: 700;
      border-radius: 14px;
      font-size: 15.5px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      width: 100%;
      text-decoration: none;
      transition: all 0.22s ease;
      box-shadow: 0 8px 22px rgba(59, 183, 126, 0.28);
      cursor: pointer;
   }
   .sg-btn-checkout:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 26px rgba(59, 183, 126, 0.38);
      color: #ffffff !important;
   }

   /* Trust Strip */
   .sg-trust-strip {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      margin-top: 14px;
      padding-top: 14px;
      border-top: 1px solid #f1f5f9;
   }
   .sg-trust-item {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      font-size: 12px;
      font-weight: 600;
      color: #64748b;
      background: #f8fafc;
      padding: 7px 8px;
      border-radius: 10px;
   }
   .sg-trust-item svg {
      color: #3bb77e;
      flex-shrink: 0;
   }

   /* Fused Inline Coupon Form */
   .sg-inline-coupon {
      margin-bottom: 14px;
      padding-top: 12px;
      border-top: 1px dashed #e2e8f0;
   }
   .sg-inline-coupon-head {
      display: flex;
      align-items: center;
      gap: 9px;
      margin-bottom: 8px;
   }
   .sg-inline-coupon-badge {
      width: 28px;
      height: 28px;
      border-radius: 8px;
      background: #fffbeb;
      color: #d97706;
      border: 1px solid #fde68a;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
   }
   .sg-inline-coupon-head strong {
      display: block;
      font-family: 'Outfit', sans-serif;
      font-size: 13px;
      font-weight: 800;
      color: #253d4e;
      line-height: 1.15;
   }
   .sg-inline-coupon-head span {
      display: block;
      font-size: 11px;
      color: #64748b;
      line-height: 1.2;
   }
   .sg-coupon-form {
      display: flex;
      gap: 8px;
      align-items: stretch;
   }
   .sg-coupon-input {
      flex: 1;
      min-width: 0;
      height: 42px !important;
      border-radius: 11px !important;
      border: 1.5px solid #e2e8f0 !important;
      background: #f8fafc !important;
      padding: 0 13px !important;
      font-size: 13.5px !important;
      color: #253d4e !important;
      font-weight: 600 !important;
      outline: none;
      transition: all 0.2s ease;
   }
   .sg-coupon-input:focus {
      border-color: #3bb77e !important;
      background: #ffffff !important;
      box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.12) !important;
   }
   button.sg-coupon-btn {
      background: #270d0d !important;
      color: #ffffff !important;
      border: none !important;
      border-radius: 11px !important;
      height: 42px !important;
      min-height: 0 !important;
      padding: 0 18px !important;
      margin: 0 !important;
      line-height: 1 !important;
      font-family: 'Outfit', sans-serif !important;
      font-weight: 700 !important;
      font-size: 13px !important;
      cursor: pointer;
      white-space: nowrap;
      transition: all 0.2s ease;
   }
   button.sg-coupon-btn:hover {
      background: #3bb77e !important;
      transform: translateY(-1px);
   }

   /* ----- Add More Items / Buy Again Card ----- */
   .sg-qa-mob-toggle {
      display: none !important;
   }
   .sg-quickadd-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      flex-wrap: wrap;
      margin-bottom: 18px;
   }
   .sg-quickadd-head-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      min-width: 0;
   }
   .sg-quickadd-tools {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
   }
   .sg-quickadd-search {
      display: flex;
      align-items: center;
      gap: 8px;
      background: #f8fafc;
      border: 1.5px solid #e2e8f0;
      border-radius: 11px;
      padding: 7px 12px;
      color: #94a3b8;
      min-width: 190px;
      transition: border-color 0.2s ease, background 0.2s ease;
   }
   .sg-quickadd-search:focus-within {
      border-color: #3bb77e;
      background: #ffffff;
      color: #3bb77e;
   }
   .sg-quickadd-search input {
      border: none;
      background: transparent;
      outline: none;
      font-size: 13px;
      font-weight: 600;
      color: #253d4e;
      width: 100%;
      padding: 0;
      height: auto;
   }
   .sg-quickadd-tabs {
      display: inline-flex;
      background: #f1f5f9;
      padding: 3px;
      border-radius: 11px;
      gap: 3px;
   }
   .sg-qa-tab {
      border: none;
      background: transparent;
      color: #64748b;
      font-size: 12px;
      font-weight: 700;
      padding: 6px 12px;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.18s ease;
   }
   .sg-qa-tab.is-active {
      background: #ffffff;
      color: #253d4e;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
   }
   .sg-quickadd-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 12px;
   }
   .sg-qa-item {
      border: 1px solid #eef2f6;
      border-radius: 15px;
      background: #ffffff;
      padding: 10px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
   }
   .sg-qa-item:hover {
      border-color: #bbf7d0;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
   }
   .sg-qa-thumb {
      position: relative;
      height: 112px;
      border-radius: 11px;
      background: #f8fafc;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 10px;
      overflow: hidden;
   }
   .sg-qa-thumb img {
      max-height: 100%;
      max-width: 100%;
      object-fit: contain;
   }
   .sg-qa-badge {
      position: absolute;
      top: 6px;
      left: 6px;
      background: #270d0d;
      color: #ffffff;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
   }
   .sg-qa-info {
      display: flex;
      flex-direction: column;
      flex: 1;
      gap: 3px;
   }
   .sg-qa-cat {
      font-size: 10.5px;
      font-weight: 600;
      color: #94a3b8;
      text-transform: uppercase;
      letter-spacing: 0.03em;
   }
   .sg-qa-name {
      font-family: 'Outfit', sans-serif;
      font-size: 14px;
      font-weight: 700;
      color: #253d4e;
      text-decoration: none;
      line-height: 1.3;
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
      overflow: hidden;
   }
   .sg-qa-name:hover {
      color: #3bb77e;
   }
   .sg-qa-bottom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-top: auto;
      padding-top: 6px;
   }
   .sg-qa-price {
      font-family: 'Outfit', sans-serif;
      font-size: 14px;
      font-weight: 800;
      color: #3bb77e;
      white-space: nowrap;
   }
   .sg-qa-add-btn {
      border: 1px solid #bbf7d0;
      background: #ecfdf5;
      color: #15803d;
      font-size: 12px;
      font-weight: 700;
      padding: 5px 11px;
      border-radius: 9px;
      cursor: pointer;
      white-space: nowrap;
      transition: all 0.18s ease;
   }
   .sg-qa-add-btn:hover {
      background: #3bb77e;
      border-color: #3bb77e;
      color: #ffffff;
   }
   .sg-qa-empty {
      text-align: center;
      padding: 22px 12px;
      font-size: 13.5px;
      color: #64748b;
   }
   .sg-qa-empty a {
      color: #3bb77e;
      font-weight: 700;
   }
   .sg-quickadd-footer {
      margin-top: 14px;
      padding-top: 12px;
      border-top: 1px dashed #e2e8f0;
      text-align: right;
   }
   .sg-qa-browse-link {
      font-size: 13px;
      font-weight: 700;
      color: #3bb77e;
      text-decoration: none;
   }
   .sg-qa-browse-link:hover {
      color: #2ca36c;
   }

   /* ----- Empty Cart State ----- */
   .sg-empty-cart-wrap {
      display: flex;
      justify-content: center;
      padding: 28px 0 12px;
   }
   .sg-empty-cart-card {
      width: 100%;
      max-width: 520px;
      background: #ffffff;
      border: 1px solid #eef2f6;
      border-radius: 24px;
      padding: 46px 32px;
      text-align: center;
      box-shadow: 0 12px 36px rgba(15, 23, 42, 0.04);
   }
   .sg-empty-icon-ring {
      width: 92px;
      height: 92px;
      border-radius: 50%;
      background: linear-gradient(135deg, #ecfdf5 0%, #dcfce7 100%);
      border: 1px solid #bbf7d0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
   }
   .sg-empty-title {
      font-family: 'Outfit', sans-serif;
      font-size: 24px;
      font-weight: 800;
      color: #253d4e;
      margin: 0 0 10px;
   }
   .sg-empty-desc {
      font-size: 14.5px;
      color: #64748b;
      line-height: 1.6;
      max-width: 390px;
      margin: 0 auto 24px;
   }
   .sg-empty-actions {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      flex-wrap: wrap;
   }
   .sg-empty-primary {
      width: auto;
      padding: 12px 26px;
   }

   /* =====================================================
      Mobile Responsive Layout (<= 767px)
      Turns cart rows into clean stacked cards!
      ===================================================== */
   @media (max-width: 991px) {
      .sg-cart-sidebar {
         position: static;
      }
      .sg-delivery-banner {
         flex-wrap: wrap;
      }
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
      .sg-cart-page {
         padding: 14px 0 48px;
      }
      .sg-cart-header {
         flex-direction: column;
         align-items: stretch;
         padding: 14px 14px;
         border-radius: 16px;
         gap: 12px;
         margin-bottom: 14px;
      }
      .sg-cart-header-left {
         width: 100%;
      }
      .sg-cart-breadcrumb {
         font-size: 11.5px;
         gap: 6px;
         margin-bottom: 5px;
      }
      .sg-cart-title-row {
         justify-content: space-between;
         gap: 8px;
         width: 100%;
      }
      .sg-cart-title {
         font-size: 20px;
      }
      .sg-cart-count-pill {
         padding: 3px 10px;
         font-size: 11.5px;
      }
      .sg-cart-subtitle {
         margin: 4px 0 0;
         font-size: 12.5px;
         line-height: 1.4;
      }
      .sg-cart-header-actions {
         width: 100%;
         display: grid;
         grid-template-columns: repeat(2, minmax(0, 1fr));
         gap: 8px;
      }
      .sg-btn-addmore {
         grid-column: 1 / -1;
         width: 100%;
         height: 40px;
         justify-content: center;
         padding: 0 14px;
         font-size: 13px;
         border-radius: 11px;
      }
      .sg-btn-continue,
      .sg-btn-clear {
         width: 100%;
         height: 38px;
         justify-content: center;
         padding: 0 10px;
         font-size: 12.5px;
         border-radius: 11px;
         white-space: nowrap;
      }
      .sg-delivery-banner {
         padding: 14px 16px;
         gap: 12px;
      }
      .sg-items-card {
         background: transparent;
         border: none;
         box-shadow: none;
      }
      .sg-items-card .shopping-summery {
         overflow: visible;
      }
      .shopping-summery table.table-wishlist thead {
         display: none;
      }
      .shopping-summery table.table-wishlist,
      .shopping-summery table.table-wishlist tbody {
         display: block;
         width: 100%;
      }
      .shopping-summery table.table-wishlist tbody tr.cart-item-row {
         display: grid;
         grid-template-columns: minmax(0, 1fr) auto;
         gap: 10px 12px;
         background: #ffffff;
         border: 1px solid #eef2f6 !important;
         border-radius: 16px;
         padding: 14px;
         margin-bottom: 12px;
         box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
         position: relative;
         overflow: hidden;
         box-sizing: border-box;
      }
      .shopping-summery table.table-wishlist tbody td {
         padding: 0 !important;
         display: block;
         width: auto !important;
         min-width: 0 !important;
         text-align: left !important;
         border: none !important;
      }
      .shopping-summery table.table-wishlist tbody td::before {
         float: none !important;
         margin-right: 0 !important;
         display: block;
      }
      /* Product thumbnail + title spans full top width minus remove button */
      .shopping-summery table.table-wishlist tbody td.product-thumbnail {
         grid-column: 1 / 2;
         min-width: 0;
         padding-right: 6px !important;
         text-align: left !important;
      }
      .shopping-summery table.table-wishlist tbody td.product-thumbnail::before {
         content: none !important;
         display: none !important;
      }
      .shopping-summery table.table-wishlist tbody td.product-thumbnail img {
         width: 58px;
         height: 58px;
         border-radius: 12px;
      }
      /* Remove button top-right */
      .shopping-summery table.table-wishlist tbody td.action {
         grid-column: 2 / 3;
         grid-row: 1 / 2;
         align-self: start;
         text-align: right !important;
      }
      .shopping-summery table.table-wishlist tbody td.action::before {
         content: none !important;
         display: none !important;
      }
      /* Unit price */
      .shopping-summery table.table-wishlist tbody td[data-title="Price"] {
         grid-column: 1 / 3;
         display: flex !important;
         align-items: center;
         justify-content: space-between;
         gap: 10px;
         width: 100% !important;
         padding-top: 8px !important;
         border-top: 1px dashed #f1f5f9 !important;
      }
      .shopping-summery table.table-wishlist tbody td[data-title="Price"]::before {
         content: "Unit Price";
         float: none !important;
         margin-right: 0 !important;
         font-size: 12px;
         font-weight: 600;
         color: #94a3b8;
      }
      /* Properties */
      .shopping-summery table.table-wishlist tbody td.cart-properties-cell {
         grid-column: 1 / 3;
         min-width: 0;
         width: 100% !important;
         text-align: left !important;
      }
      .shopping-summery table.table-wishlist tbody td.cart-properties-cell::before {
         content: none !important;
         display: none !important;
      }
      .shopping-summery table.table-wishlist tbody td.cart-properties-cell:empty {
         display: none;
      }
      /* Quantity + Subtotal row */
      .shopping-summery table.table-wishlist tbody td[data-title="Quantity"] {
         grid-column: 1 / 2;
         display: flex !important;
         flex-direction: column;
         align-items: flex-start;
         justify-content: center;
         gap: 6px;
         min-width: 0;
         padding-top: 10px !important;
         border-top: 1px dashed #f1f5f9 !important;
      }
      .shopping-summery table.table-wishlist tbody td[data-title="Quantity"]::before {
         content: "Quantity";
         float: none !important;
         margin-right: 0 !important;
         display: block !important;
         font-size: 11px;
         font-weight: 600;
         color: #94a3b8;
         text-transform: uppercase;
         letter-spacing: 0.04em;
         line-height: 1;
      }
      .shopping-summery table.table-wishlist tbody td[data-title="Quantity"] .detail-extralink {
         margin: 0 !important;
         padding: 0 !important;
      }
      .shopping-summery table.table-wishlist tbody td[data-title="Sub total"] {
         grid-column: 2 / 3;
         display: flex !important;
         flex-direction: column;
         align-items: flex-end;
         justify-content: center;
         gap: 6px;
         min-width: 0;
         text-align: right !important;
         padding-top: 10px !important;
         padding-left: 8px !important;
         border-top: 1px dashed #f1f5f9 !important;
      }
      .shopping-summery table.table-wishlist tbody td[data-title="Sub total"]::before {
         content: "Subtotal";
         float: none !important;
         margin-right: 0 !important;
         display: block !important;
         font-size: 11px;
         font-weight: 600;
         color: #94a3b8;
         text-transform: uppercase;
         letter-spacing: 0.04em;
         line-height: 1;
      }
      .shopping-summery table.table-wishlist tbody td[data-title="Sub total"] .cart-subtotal {
         margin: 0 !important;
         font-size: 16px !important;
         font-weight: 800 !important;
         line-height: 1.2 !important;
         color: #253d4e !important;
         white-space: nowrap;
      }
      .sg-cart-card {
         padding: 16px;
         border-radius: 16px;
      }
      .cart-totals-card {
         padding: 14px;
      }
      .cart-totals-card .sg-card-head {
         margin-bottom: 10px;
      }
      .sg-summary-table-wrap {
         padding: 2px 12px;
         margin-bottom: 12px;
         border-radius: 12px;
      }
      .cart-totals-card table td {
         padding: 9px 0 !important;
      }
      .cart-totals-card table tr:last-child td h4.text-brand {
         font-size: 20px !important;
      }
      .sg-btn-checkout {
         padding: 12px 18px;
         font-size: 14.5px;
         border-radius: 12px;
      }
      .sg-trust-strip {
         gap: 6px;
         margin-top: 12px;
         padding-top: 12px;
      }
      .sg-trust-item {
         font-size: 11px;
         padding: 6px 6px;
      }
      #sgQuickAddSection.sg-quickadd-card {
         margin-top: 10px !important;
         padding: 12px 13px !important;
         border-radius: 14px;
      }
      #sgQuickAddSection .sg-quickadd-head {
         gap: 10px;
         margin-bottom: 12px;
      }
      .sg-quickadd-head-top {
         width: 100%;
         gap: 10px;
         cursor: pointer;
      }
      #sgQuickAddSection .sg-card-head {
         gap: 9px;
         min-width: 0;
         flex: 1;
      }
      #sgQuickAddSection .sg-card-head > div:last-child {
         min-width: 0;
         flex: 1;
      }
      #sgQuickAddSection .sg-card-icon {
         width: 34px;
         height: 34px;
         border-radius: 10px;
      }
      #sgQuickAddSection .sg-card-title {
         font-size: 15px;
         line-height: 1.2;
      }
      #sgQuickAddSection .sg-card-sub {
         font-size: 11px;
         white-space: nowrap;
         overflow: hidden;
         text-overflow: ellipsis;
      }
      .sg-qa-mob-toggle {
         display: inline-flex !important;
         align-items: center;
         justify-content: center;
         gap: 5px;
         height: 29px !important;
         min-height: 0 !important;
         padding: 0 10px !important;
         margin: 0 !important;
         border-radius: 999px !important;
         border: 1px solid #bbf7d0 !important;
         background: #ecfdf5 !important;
         color: #15803d !important;
         font-size: 11.5px !important;
         font-weight: 800 !important;
         line-height: 1 !important;
         flex-shrink: 0;
         cursor: pointer;
      }
      .sg-qa-mob-toggle svg {
         transition: transform 0.2s ease;
      }
      #sgQuickAddSection:not(.is-mob-collapsed) .sg-qa-mob-toggle svg {
         transform: rotate(180deg);
      }
      #sgQuickAddSection.is-mob-collapsed .sg-quickadd-head {
         margin-bottom: 0;
      }
      #sgQuickAddSection.is-mob-collapsed .sg-quickadd-tools,
      #sgQuickAddSection.is-mob-collapsed #sgQuickAddGrid,
      #sgQuickAddSection.is-mob-collapsed #sgQuickAddEmpty,
      #sgQuickAddSection.is-mob-collapsed .sg-quickadd-footer {
         display: none !important;
      }
      .sg-quickadd-tools {
         width: 100%;
         display: flex;
         flex-direction: column;
         align-items: stretch;
         gap: 8px;
      }
      .sg-quickadd-search {
         width: 100%;
         min-width: 0;
         height: 38px;
         padding: 0 12px;
         border-radius: 10px;
      }
      .sg-quickadd-search input {
         height: 34px !important;
         padding: 0 !important;
         font-size: 13px !important;
      }
      .sg-quickadd-tabs {
         width: 100%;
         display: grid;
         grid-template-columns: repeat(2, minmax(0, 1fr));
      }
      .sg-qa-tab {
         text-align: center;
         padding: 7px 8px;
         font-size: 12px;
      }
      .sg-quickadd-grid {
         grid-template-columns: repeat(2, minmax(0, 1fr));
         gap: 8px;
      }
      .sg-qa-item {
         padding: 8px;
         gap: 6px;
         border-radius: 13px;
         border-color: #cbd5e1;
      }
      .sg-qa-thumb {
         height: 82px;
         padding: 6px;
      }
      .sg-qa-cat {
         display: none;
      }
      .sg-qa-name {
         text-align: center;
         font-size: 12.5px;
      }
      .sg-qa-bottom {
         padding-top: 4px;
         gap: 4px;
      }
      .sg-qa-price {
         font-size: 12.5px;
      }
      .sg-qa-add-btn {
         padding: 4px 9px !important;
         font-size: 11.5px !important;
         height: auto !important;
         min-height: 0 !important;
      }
      .sg-quickadd-footer {
         margin-top: 10px;
         padding-top: 10px;
         text-align: center;
      }
      .sg-empty-cart-card {
         padding: 32px 20px;
      }
      .sg-empty-actions a {
         width: 100%;
         justify-content: center;
      }
   }
</style>

@endsection
