@php
$products = \Illuminate\Support\Facades\Cache::remember('home_new_products_v2', 3600, function() {
    return App\Models\Product::where('status', 1)
        ->with('category:id,category_name')
        ->select(App\Models\Product::searchSelectColumns())
        ->orderBy('id','DESC')
        ->limit(15)
        ->get();
});
$categories = \Illuminate\Support\Facades\Cache::remember('home_categories_all', 3600, function() {
    return App\Models\Category::select('id', 'category_name', 'category_slug')
        ->orderBy('category_name', 'ASC')
        ->get();
});
$qvProductIds = $products->pluck('id')->all();
@endphp

@if($categories)
<section class="product-tabs section-padding position-relative sg-home-products-section">
   <div class="container">
      {{-- Section Header & Pill Tabs --}}
      <div class="sg-hp-header">
         <span class="sg-hp-eyebrow">
            <span class="sg-hp-eyebrow-dot"></span>
            Fresh Campus Picks
         </span>
         <h3 class="sg-hp-title" onclick="document.getElementById('nav-tab-one').click();">Products by Category</h3>
         <p class="sg-hp-subtitle">Explore essentials, snacks, and drinks ready for fast doorstep delivery.</p>

         <ul class="nav nav-tabs links sg-hp-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
               <button class="nav-link active" id="nav-tab-one" data-bs-toggle="tab" data-bs-target="#tab-one" type="button" role="tab" aria-controls="tab-one" aria-selected="true">
                  All Items
               </button>
            </li>
            @foreach($categories as $category)
            <li class="nav-item" role="presentation">
               <a href="#category{{ $category->id }}" class="nav-link" id="nav-tab-cat-{{ $category->id }}" data-bs-toggle="tab" role="tab" aria-controls="category{{ $category->id }}" aria-selected="false">
                  {{ $category->category_name }}
               </a>
            </li>
            @endforeach
         </ul>
      </div>

      {{-- Tab Content --}}
      <div class="tab-content" id="myTabContent">

         {{-- All products --}}
         <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="nav-tab-one">
            <div class="row g-3 sg-hp-grid">
               @foreach($products as $product)
                  @php
                     $sellingPrice = (float) $product->selling_price;
                     $discountPct = $product->discount_price !== null ? (float) $product->discount_price : 0;
                     $hasDiscount = $discountPct > 0;
                     $new_price = $hasDiscount ? ((100 - $discountPct) / 100) * $sellingPrice : $sellingPrice;
                     $productUrl = url('product/details/'.$product->id.'/'.$product->product_slug);
                     $catName = optional($product->category)->category_name;
                  @endphp
                  <div class="col-xl-3 col-lg-3 col-md-4 col-6">
                     <div class="sg-home-card">
                        <div class="sg-hc-media">
                           @if($hasDiscount)
                              <span class="sg-hc-badge">-{{ round($discountPct) }}%</span>
                           @endif
                           @if($catName)
                              <span class="sg-hc-cat">{{ $catName }}</span>
                           @endif

                           <div class="sg-hc-actions">
                              <button type="button" class="sg-hc-icon-btn" title="Add to Wishlist" aria-label="Add to Wishlist" onclick="addToWishList('{{ $product->id }}')">
                                 <i class="fi-rs-heart"></i>
                              </button>
                              <button type="button" class="sg-hc-icon-btn" title="Quick View" aria-label="Quick View" data-bs-toggle="modal" data-bs-target="#quickViewModal" onclick="productView('{{ $product->id }}')">
                                 <i class="fi-rs-eye"></i>
                              </button>
                           </div>

                           <a href="{{ $productUrl }}" class="sg-hc-img-link">
                              <img src="{{ asset($product->product_thumbnail) }}" alt="{{ $product->product_name }}" class="sg-hc-img" loading="lazy" />
                           </a>
                        </div>

                        <div class="sg-hc-body">
                           <h4 class="sg-hc-title">
                              <a href="{{ $productUrl }}">{{ $product->product_name }}</a>
                           </h4>
                           <div class="sg-hc-footer">
                              <div class="sg-hc-prices">
                                 <span class="sg-hc-price">Gh {{ number_format($new_price, 2) }}</span>
                                 @if($hasDiscount)
                                    <span class="sg-hc-old-price">Gh {{ number_format($sellingPrice, 2) }}</span>
                                 @endif
                              </div>
                              <a class="sg-hc-add-btn" href="{{ $productUrl }}">
                                 <i class="fi-rs-shopping-cart"></i>
                                 <span>Add</span>
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               @endforeach
            </div>
         </div>

         {{-- Category products --}}
         @foreach($categories as $category)
         <div class="tab-pane fade" id="category{{ $category->id }}" role="tabpanel" aria-labelledby="nav-tab-cat-{{ $category->id }}">
            <div class="row g-3 sg-hp-grid">
               @php
               $catwiseProduct = \Illuminate\Support\Facades\Cache::remember('home_catwise_products_v2_'.$category->id, 3600, function() use ($category) {
                   return App\Models\Product::where('category_id', $category->id)
                       ->where('status', 1)
                       ->select(App\Models\Product::searchSelectColumns())
                       ->orderBy('id', 'DESC')
                       ->limit(15)
                       ->get();
               });
               $qvProductIds = array_merge($qvProductIds, $catwiseProduct->pluck('id')->all());
               @endphp

               @forelse ($catwiseProduct as $product)
                  @php
                     $sellingPrice = (float) $product->selling_price;
                     $discountPct = $product->discount_price !== null ? (float) $product->discount_price : 0;
                     $hasDiscount = $discountPct > 0;
                     $new_price = $hasDiscount ? ((100 - $discountPct) / 100) * $sellingPrice : $sellingPrice;
                     $productUrl = url('product/details/'.$product->id.'/'.$product->product_slug);
                  @endphp
                  <div class="col-xl-3 col-lg-3 col-md-4 col-6">
                     <div class="sg-home-card">
                        <div class="sg-hc-media">
                           @if($hasDiscount)
                              <span class="sg-hc-badge">-{{ round($discountPct) }}%</span>
                           @endif
                           <span class="sg-hc-cat">{{ $category->category_name }}</span>

                           <div class="sg-hc-actions">
                              <button type="button" class="sg-hc-icon-btn" title="Add to Wishlist" aria-label="Add to Wishlist" onclick="addToWishList('{{ $product->id }}')">
                                 <i class="fi-rs-heart"></i>
                              </button>
                              <button type="button" class="sg-hc-icon-btn" title="Quick View" aria-label="Quick View" data-bs-toggle="modal" data-bs-target="#quickViewModal" onclick="productView('{{ $product->id }}')">
                                 <i class="fi-rs-eye"></i>
                              </button>
                           </div>

                           <a href="{{ $productUrl }}" class="sg-hc-img-link">
                              <img src="{{ asset($product->product_thumbnail) }}" alt="{{ $product->product_name }}" class="sg-hc-img" loading="lazy" />
                           </a>
                        </div>

                        <div class="sg-hc-body">
                           <h4 class="sg-hc-title">
                              <a href="{{ $productUrl }}">{{ $product->product_name }}</a>
                           </h4>
                           <div class="sg-hc-footer">
                              <div class="sg-hc-prices">
                                 <span class="sg-hc-price">Gh {{ number_format($new_price, 2) }}</span>
                                 @if($hasDiscount)
                                    <span class="sg-hc-old-price">Gh {{ number_format($sellingPrice, 2) }}</span>
                                 @endif
                              </div>
                              <a class="sg-hc-add-btn" href="{{ $productUrl }}">
                                 <i class="fi-rs-shopping-cart"></i>
                                 <span>Add</span>
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               @empty
                  <div class="col-12">
                     <div class="sg-hp-empty">
                        <div class="sg-hp-empty-icon">🛒</div>
                        <h5>No products in {{ $category->category_name }} yet</h5>
                        <p>Check back soon or browse all available groceries in our shop.</p>
                     </div>
                  </div>
               @endforelse
            </div>
         </div>
         @endforeach

         {{-- Redesigned Shop For More Items CTA --}}
         <div class="sg-shop-more-wrap">
            <a href="{{ route('shop.page') }}" class="sg-shop-more-btn">
               <span class="sg-shop-more-label">Shop for More Items</span>
               <span class="sg-shop-more-circle" aria-hidden="true">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                     <line x1="5" y1="12" x2="19" y2="12"></line>
                     <polyline points="12 5 19 12 12 19"></polyline>
                  </svg>
               </span>
            </a>
         </div>

         <!-- SG Features Horizontal Promo Ads Banner -->
         <div class="container-fluid p-0 mt-25 mb-35">
             <div class="sg-hub-container">
                 <div class="sg-hub-header">
                     <div>
                         <span class="sg-hub-pill">
                             <span class="sg-hub-pill-dot"></span>
                             Student Perks &amp; Services
                         </span>
                         <h4 class="sg-hub-title">Smart Groceries Campus Hub</h4>
                     </div>
                     <p class="sg-hub-subtitle d-none d-md-block">Everything you need for campus life &mdash; tap any service to open.</p>
                 </div>

                 <div class="sg-hub-grid">
                     <button type="button" class="sg-hub-card" onclick="toggleSgDrawer('expert')">
                         <div class="sg-hub-card-top">
                             <span class="sg-hub-icon sg-hub-icon--emerald">
                                 <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                     <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                     <path d="M9 12l2 2 4-4"></path>
                                 </svg>
                             </span>
                             <span class="sg-hub-tag">Wellness</span>
                         </div>
                         <h5 class="sg-hub-card-title">Connect to Expert</h5>
                         <p class="sg-hub-card-desc">Consult verified health &amp; nutrition experts on campus.</p>
                         <span class="sg-hub-card-link">
                             <span>Book a session</span>
                             <span class="sg-hub-arrow" aria-hidden="true">&rarr;</span>
                         </span>
                     </button>

                     <button type="button" class="sg-hub-card" onclick="toggleSgDrawer('blog')">
                         <div class="sg-hub-card-top">
                             <span class="sg-hub-icon sg-hub-icon--amber">
                                 <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                     <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                     <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                 </svg>
                             </span>
                             <span class="sg-hub-tag">Guides</span>
                         </div>
                         <h5 class="sg-hub-card-title">Campus Blog</h5>
                         <p class="sg-hub-card-desc">Stay updated with campus news, lifestyle &amp; survival tips.</p>
                         <span class="sg-hub-card-link">
                             <span>Read articles</span>
                             <span class="sg-hub-arrow" aria-hidden="true">&rarr;</span>
                         </span>
                     </button>

                     @php
                         $enableAffiliate = isset($setting) ? (bool)($setting->enable_affiliate_program ?? true) : true;
                     @endphp
                     @if($enableAffiliate)
                     <button type="button" class="sg-hub-card" onclick="toggleSgDrawer('affiliate')">
                         <div class="sg-hub-card-top">
                             <span class="sg-hub-icon sg-hub-icon--rose">
                                 <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                     <polyline points="20 12 20 22 4 22 4 12"></polyline>
                                     <rect x="2" y="7" width="20" height="5"></rect>
                                     <line x1="12" y1="22" x2="12" y2="7"></line>
                                     <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path>
                                     <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path>
                                 </svg>
                             </span>
                             <span class="sg-hub-tag">Earn Cash</span>
                         </div>
                         <h5 class="sg-hub-card-title">Affiliate Program</h5>
                         <p class="sg-hub-card-desc">Share your link &amp; earn cash commissions on friends' first orders.</p>
                         <span class="sg-hub-card-link">
                             <span>Start earning</span>
                             <span class="sg-hub-arrow" aria-hidden="true">&rarr;</span>
                         </span>
                     </button>
                     @endif

                     <button type="button" class="sg-hub-card" onclick="toggleSgDrawer('request')">
                         <div class="sg-hub-card-top">
                             <span class="sg-hub-icon sg-hub-icon--sky">
                                 <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                     <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                     <line x1="3" y1="6" x2="21" y2="6"></line>
                                     <line x1="12" y1="11" x2="12" y2="17"></line>
                                     <line x1="9" y1="14" x2="15" y2="14"></line>
                                 </svg>
                             </span>
                             <span class="sg-hub-tag">Custom Order</span>
                         </div>
                         <h5 class="sg-hub-card-title">Request an Item</h5>
                         <p class="sg-hub-card-desc">Can't find a product? Tell us and we'll get it delivered.</p>
                         <span class="sg-hub-card-link">
                             <span>Make a request</span>
                             <span class="sg-hub-arrow" aria-hidden="true">&rarr;</span>
                         </span>
                     </button>
                 </div>
             </div>
         </div>

         <style>
          /* Section Header */
          .sg-home-products-section {
              padding-top: 24px !important;
          }

          .sg-hp-header {
              text-align: center;
              margin-bottom: 28px;
          }

          .sg-hp-eyebrow {
              display: inline-flex;
              align-items: center;
              gap: 7px;
              padding: 5px 13px;
              border-radius: 999px;
              background: #f0fdf4;
              border: 1px solid #dcfce7;
              color: #15803d;
              font-size: 12px;
              font-weight: 700;
              letter-spacing: 0.02em;
              margin-bottom: 10px;
          }

          .sg-hp-eyebrow-dot {
              width: 7px;
              height: 7px;
              border-radius: 50%;
              background: #3bb77e;
              box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.2);
          }

          .sg-hp-title {
              font-size: 28px !important;
              font-weight: 800 !important;
              color: #253d4e !important;
              margin: 0 0 6px 0 !important;
              letter-spacing: -0.02em;
              cursor: pointer;
          }

          .sg-hp-subtitle {
              font-size: 14px;
              color: #64748b;
              margin: 0 auto 20px;
              max-width: 460px;
          }

          .sg-hp-tabs.nav-tabs.links {
              display: flex !important;
              justify-content: center !important;
              flex-wrap: wrap !important;
              gap: 8px !important;
              border: none !important;
          }

          .sg-hp-tabs.nav-tabs.links .nav-link {
              padding: 8px 18px !important;
              border-radius: 999px !important;
              background: #ffffff !important;
              border: 1px solid #e2e8f0 !important;
              color: #475569 !important;
              font-size: 13.5px !important;
              font-weight: 600 !important;
              transition: all 0.18s ease !important;
          }

          .sg-hp-tabs.nav-tabs.links .nav-link:hover {
              border-color: #3bb77e !important;
              color: #15803d !important;
              background: #f0fdf4 !important;
              transform: translateY(-1px) !important;
          }

          .sg-hp-tabs.nav-tabs.links .nav-link.active {
              background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
              border-color: #3bb77e !important;
              color: #ffffff !important;
              box-shadow: 0 6px 16px rgba(59, 183, 126, 0.3) !important;
          }

          /* 5-Column Desktop Product Grid (3 on Tablet, 2 on Mobile) */
          .sg-hp-grid {
              display: grid !important;
              grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
              gap: 14px !important;
              margin: 0 !important;
          }
          .sg-hp-grid > div {
              width: 100% !important;
              max-width: 100% !important;
              padding: 0 !important;
              margin: 0 !important;
          }
          .sg-hp-grid > .col-12 {
              grid-column: 1 / -1;
          }
          @media (max-width: 1199px) {
              .sg-hp-grid {
                  grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
              }
          }
          @media (max-width: 991px) {
              .sg-hp-grid {
                  grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
              }
          }
          @media (max-width: 767px) {
              .sg-hp-grid {
                  grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                  gap: 10px !important;
              }
          }

          /* Elevated Home Product Cards */
          .sg-home-card {
              background: #ffffff;
              border: 1px solid #cbd5e1;
              border-radius: 16px;
              padding: 11px;
              height: 100%;
              display: flex;
              flex-direction: column;
              box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
              transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
          }

          .sg-home-card:hover {
              transform: translateY(-4px);
              border-color: #86efac;
              box-shadow: 0 16px 34px -12px rgba(15, 23, 42, 0.14);
          }

          .sg-hc-media {
              position: relative;
              height: 155px;
              border-radius: 13px;
              background: #f8fafc;
              overflow: hidden;
              margin-bottom: 10px;
              display: flex;
              align-items: center;
              justify-content: center;
          }

          .sg-hc-img-link {
              width: 100%;
              height: 100%;
              display: flex;
              align-items: center;
              justify-content: center;
              padding: 20px 14px 16px;
          }

          .sg-hc-img {
              max-width: 100%;
              max-height: 100%;
              object-fit: contain;
              transition: transform 0.28s ease;
          }

          .sg-home-card:hover .sg-hc-img {
              transform: scale(1.07);
          }

          .sg-hc-badge {
              position: absolute;
              top: 10px;
              left: 10px;
              z-index: 2;
              padding: 4px 9px;
              border-radius: 999px;
              background: #ef4444;
              color: #ffffff;
              font-size: 11px;
              font-weight: 800;
              line-height: 1;
              box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
          }

          .sg-hc-actions {
              position: absolute;
              top: auto;
              bottom: 8px;
              left: 8px;
              right: 8px;
              z-index: 2;
              display: flex;
              flex-direction: row;
              justify-content: space-between;
              align-items: center;
              gap: 0;
              opacity: 1;
              transform: none;
              pointer-events: none;
          }

          .sg-hc-icon-btn {
              width: 32px !important;
              height: 32px !important;
              padding: 0 !important;
              border-radius: 50% !important;
              border: 1px solid #e2e8f0 !important;
              background: #ffffff !important;
              color: #253d4e !important;
              display: inline-flex;
              align-items: center;
              justify-content: center;
              font-size: 13px;
              cursor: pointer;
              pointer-events: auto;
              box-shadow: 0 4px 10px rgba(15, 23, 42, 0.1);
              transition: all 0.15s ease;
          }

          .sg-hc-icon-btn:hover {
              background: #3bb77e !important;
              border-color: #3bb77e !important;
              color: #ffffff !important;
          }

          .sg-hc-body {
              display: flex;
              flex-direction: column;
              flex: 1;
          }

          .sg-hc-cat {
              position: absolute;
              top: 8px;
              right: 8px;
              z-index: 2;
              max-width: calc(100% - 68px);
              overflow: hidden;
              text-overflow: ellipsis;
              white-space: nowrap;
              font-size: 10.5px;
              font-weight: 700;
              line-height: 1.2;
              color: #334155;
              background: rgba(255, 255, 255, 0.92);
              backdrop-filter: blur(4px);
              border: 1px solid #e2e8f0;
              padding: 3px 8px;
              border-radius: 999px;
              box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
              pointer-events: none;
          }

          .sg-hc-title {
              font-size: 14.5px !important;
              font-weight: 700 !important;
              line-height: 1.35 !important;
              text-align: center;
              margin: 0 0 12px 0 !important;
              display: -webkit-box;
              -webkit-line-clamp: 2;
              -webkit-box-orient: vertical;
              overflow: hidden;
          }

          .sg-hc-title a {
              color: #253d4e !important;
              text-decoration: none;
          }

          .sg-hc-title a:hover {
              color: #3bb77e !important;
          }

          .sg-hc-footer {
              margin-top: auto;
              display: flex;
              align-items: center;
              flex-wrap: nowrap;
              justify-content: space-between;
              gap: 8px;
              padding-top: 8px;
              border-top: 1px dashed #e2e8f0;
          }

          .sg-hc-prices {
              display: flex;
              flex-direction: column;
              justify-content: center;
              min-width: 0;
              line-height: 1.15;
          }

          .sg-hc-price {
              font-size: 15.5px;
              font-weight: 800;
              color: #3bb77e;
              line-height: 1.15;
              white-space: nowrap;
          }

          .sg-hc-old-price {
              font-size: 11.5px;
              font-weight: 600;
              color: #94a3b8;
              text-decoration: line-through;
              white-space: nowrap;
          }

          .sg-hc-add-btn {
              display: inline-flex !important;
              align-items: center;
              gap: 5px;
              padding: 7px 13px;
              border-radius: 10px;
              background: #ecfdf5;
              color: #15803d !important;
              font-size: 12.5px;
              font-weight: 700;
              line-height: 1;
              flex-shrink: 0;
              text-decoration: none !important;
              white-space: nowrap;
              transition: all 0.16s ease;
          }

          .sg-hc-add-btn i {
              line-height: 1;
              display: inline-flex;
              align-items: center;
          }

          .sg-hc-add-btn:hover {
              background: #3bb77e;
              color: #ffffff !important;
              transform: translateY(-1px);
          }

          .sg-hp-empty {
              text-align: center;
              padding: 36px 20px;
              background: #f8fafc;
              border: 1px dashed #cbd5e1;
              border-radius: 16px;
          }

          .sg-hp-empty-icon {
              font-size: 32px;
              margin-bottom: 8px;
          }

          .sg-hp-empty h5 {
              font-size: 16px;
              font-weight: 700;
              color: #253d4e;
              margin-bottom: 4px;
          }

          .sg-hp-empty p {
              font-size: 13.5px;
              color: #64748b;
              margin: 0;
          }

          /* Premium Shop For More Items CTA */
          .sg-shop-more-wrap {
              text-align: center;
              margin: 34px 0 24px;
          }

          .sg-shop-more-btn {
              position: relative;
              overflow: hidden;
              display: inline-flex !important;
              align-items: center;
              gap: 12px;
              padding: 8px 8px 8px 26px;
              border-radius: 999px;
              background: linear-gradient(135deg, #2b0f0f 0%, #4a1818 100%);
              color: #ffffff !important;
              font-size: 14.5px;
              font-weight: 700;
              letter-spacing: 0.01em;
              text-decoration: none !important;
              box-shadow: 0 12px 28px -8px rgba(43, 15, 15, 0.42);
              transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
          }

          .sg-shop-more-btn::after {
              content: "";
              position: absolute;
              top: 0;
              left: -100%;
              width: 55%;
              height: 100%;
              background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
              transform: skewX(-24deg);
          }

          .sg-shop-more-btn:hover {
              transform: translateY(-2px);
              background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
              box-shadow: 0 14px 32px -8px rgba(59, 183, 126, 0.5);
              color: #ffffff !important;
          }

          .sg-shop-more-btn:hover::after {
              animation: sg-shimmer 0.75s ease-in-out;
          }

          .sg-shop-more-circle {
              width: 34px;
              height: 34px;
              border-radius: 50%;
              background: #3bb77e;
              color: #ffffff;
              display: inline-flex;
              align-items: center;
              justify-content: center;
              transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease;
          }

          .sg-shop-more-btn:hover .sg-shop-more-circle {
              background: #ffffff;
              color: #15803d;
              transform: translateX(3px);
          }

          @keyframes sg-shimmer {
              100% {
                  left: 150%;
              }
          }

         /* Redesigned Smart Groceries Campus Hub */
         .sg-hub-container {
             position: relative;
             overflow: hidden;
             background: linear-gradient(135deg, #103b2c 0%, #195941 52%, #237454 100%);
             border-radius: 22px;
             padding: 28px 30px;
             box-shadow: 0 20px 44px -16px rgba(16, 59, 44, 0.38);
         }

         .sg-hub-container::before {
             content: "";
             position: absolute;
             width: 320px;
             height: 320px;
             border-radius: 50%;
             background: radial-gradient(circle, rgba(74, 222, 128, 0.18) 0%, transparent 70%);
             top: -120px;
             right: -80px;
             pointer-events: none;
         }

         .sg-hub-header {
             display: flex;
             align-items: flex-end;
             justify-content: space-between;
             gap: 16px;
             margin-bottom: 22px;
             position: relative;
             z-index: 2;
         }

         .sg-hub-pill {
             display: inline-flex;
             align-items: center;
             gap: 7px;
             padding: 4px 11px;
             border-radius: 999px;
             background: rgba(255, 255, 255, 0.12);
             border: 1px solid rgba(255, 255, 255, 0.18);
             color: #bbf7d0;
             font-size: 11px;
             font-weight: 700;
             letter-spacing: 0.04em;
             text-transform: uppercase;
             margin-bottom: 8px;
         }

         .sg-hub-pill-dot {
             width: 6px;
             height: 6px;
             border-radius: 50%;
             background: #4ade80;
             box-shadow: 0 0 8px rgba(74, 222, 128, 0.8);
         }

         .sg-hub-title {
             color: #ffffff !important;
             font-size: 22px !important;
             font-weight: 800 !important;
             margin: 0 !important;
             letter-spacing: -0.01em;
         }

         .sg-hub-subtitle {
             color: rgba(255, 255, 255, 0.78);
             font-size: 13.5px;
             margin: 0;
             font-weight: 500;
         }

         .sg-hub-grid {
             display: grid;
             grid-template-columns: repeat(4, minmax(0, 1fr));
             gap: 16px;
             position: relative;
             z-index: 2;
         }

         .sg-hub-card {
             background: rgba(255, 255, 255, 0.96) !important;
             border: 1px solid rgba(255, 255, 255, 0.6) !important;
             border-radius: 16px !important;
             padding: 18px !important;
             text-align: left !important;
             display: flex;
             flex-direction: column;
             cursor: pointer;
             box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
             transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
         }

         .sg-hub-card:hover {
             transform: translateY(-4px);
             background: #ffffff !important;
             box-shadow: 0 18px 34px rgba(0, 0, 0, 0.2);
         }

         .sg-hub-card-top {
             display: flex;
             align-items: center;
             justify-content: space-between;
             gap: 10px;
             margin-bottom: 14px;
             width: 100%;
         }

         .sg-hub-icon {
             width: 42px;
             height: 42px;
             border-radius: 12px;
             display: inline-flex;
             align-items: center;
             justify-content: center;
             flex-shrink: 0;
         }

         .sg-hub-icon--emerald { background: #dcfce7; color: #15803d; }
         .sg-hub-icon--amber   { background: #fef3c7; color: #d97706; }
         .sg-hub-icon--rose    { background: #ffe4e6; color: #e11d48; }
         .sg-hub-icon--sky     { background: #e0f2fe; color: #0284c7; }

         .sg-hub-tag {
             font-size: 10.5px;
             font-weight: 700;
             color: #64748b;
             background: #f1f5f9;
             padding: 3px 9px;
             border-radius: 999px;
             letter-spacing: 0.02em;
         }

         .sg-hub-card-title {
             font-size: 15.5px !important;
             font-weight: 800 !important;
             color: #253d4e !important;
             margin: 0 0 6px 0 !important;
             line-height: 1.25 !important;
         }

         .sg-hub-card-desc {
             font-size: 12.5px;
             color: #64748b;
             line-height: 1.5;
             margin: 0 0 14px 0;
             flex: 1;
         }

         .sg-hub-card-link {
             display: inline-flex;
             align-items: center;
             gap: 6px;
             font-size: 12.5px;
             font-weight: 700;
             color: #15803d;
             margin-top: auto;
         }

         .sg-hub-arrow {
             display: inline-flex;
             align-items: center;
             justify-content: center;
             width: 22px;
             height: 22px;
             border-radius: 50%;
             background: #dcfce7;
             color: #15803d;
             font-size: 12px;
             transition: transform 0.18s ease, background-color 0.18s ease, color 0.18s ease;
         }

         .sg-hub-card:hover .sg-hub-arrow {
             background: #3bb77e;
             color: #ffffff;
             transform: translateX(3px);
         }

         @media (max-width: 991px) {
             .sg-hub-grid {
                 grid-template-columns: repeat(2, minmax(0, 1fr));
             }
         }

         @media (max-width: 767px) {
             .sg-home-products-section {
                 padding-top: 12px !important;
                 padding-bottom: 18px !important;
             }
             .sg-hp-header {
                 margin-bottom: 14px;
                 text-align: left;
             }
             .sg-hp-eyebrow {
                 font-size: 10.5px;
                 padding: 3px 10px;
                 margin-bottom: 6px;
             }
             .sg-hp-title {
                 font-size: 19px !important;
                 margin-bottom: 3px !important;
             }
             .sg-hp-subtitle {
                 font-size: 12px;
                 margin: 0 0 12px 0;
                 max-width: 100%;
                 line-height: 1.4;
             }
             .sg-hp-tabs.nav-tabs.links {
                 flex-wrap: nowrap !important;
                 justify-content: flex-start !important;
                 overflow-x: auto !important;
                 -webkit-overflow-scrolling: touch;
                 gap: 7px !important;
                 padding: 2px 2px 6px !important;
                 margin: 0 -4px !important;
                 scrollbar-width: none;
             }
             .sg-hp-tabs.nav-tabs.links::-webkit-scrollbar {
                 display: none;
             }
             .sg-hp-tabs.nav-tabs.links .nav-item {
                 flex: 0 0 auto !important;
                 margin-bottom: 0 !important;
             }
             .sg-hp-tabs.nav-tabs.links .nav-link {
                 padding: 6px 13px !important;
                 font-size: 12.5px !important;
                 white-space: nowrap !important;
             }
             .sg-home-card {
                 padding: 9px;
                 border-radius: 14px;
             }
             .sg-hc-media {
                 height: 125px;
                 border-radius: 11px;
                 margin-bottom: 8px;
             }
             .sg-hc-img-link {
                 padding: 14px;
             }
             .sg-hc-cat {
                 display: none !important;
             }
             .sg-hc-title {
                 font-size: 13px !important;
                 margin-bottom: 8px !important;
                 text-align: center;
             }
             .sg-hc-footer {
                 align-items: center;
                 flex-wrap: nowrap;
                 gap: 4px;
                 padding-top: 7px;
             }
             .sg-hc-price {
                 font-size: 13px;
                 line-height: 1.15;
             }
             .sg-hc-old-price {
                 font-size: 10.5px;
                 line-height: 1.1;
             }
             .sg-hc-add-btn {
                 padding: 6px 8px;
                 font-size: 11.5px;
                 gap: 4px;
                 border-radius: 8px;
                 line-height: 1;
             }
             .sg-hc-actions {
                 bottom: 6px;
                 left: 6px;
                 right: 6px;
             }
             .sg-hc-icon-btn {
                 width: 26px !important;
                 height: 26px !important;
                 font-size: 11px;
             }
             .sg-hub-container {
                 padding: 16px 14px;
                 border-radius: 18px;
             }
             .sg-hub-header {
                 margin-bottom: 14px;
             }
             .sg-hub-pill {
                 font-size: 10px;
                 padding: 3px 9px;
                 margin-bottom: 5px;
             }
             .sg-hub-title {
                 font-size: 17px !important;
             }
             .sg-hub-grid {
                 display: grid !important;
                 grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                 gap: 10px !important;
                 overflow: visible !important;
                 padding-bottom: 0 !important;
             }
             .sg-hub-card {
                 padding: 12px !important;
                 border-radius: 13px !important;
                 width: 100%;
                 min-width: 0;
             }
             .sg-hub-card-top {
                 margin-bottom: 9px;
                 gap: 6px;
             }
             .sg-hub-icon {
                 width: 34px;
                 height: 34px;
                 border-radius: 10px;
             }
             .sg-hub-icon svg {
                 width: 17px;
                 height: 17px;
             }
             .sg-hub-tag {
                 font-size: 9.5px;
                 padding: 2px 7px;
             }
             .sg-hub-card-title {
                 font-size: 13.5px !important;
                 margin-bottom: 4px !important;
             }
             .sg-hub-card-desc {
                 font-size: 11px;
                 line-height: 1.4;
                 margin-bottom: 10px;
                 display: -webkit-box;
                 -webkit-line-clamp: 2;
                 -webkit-box-orient: vertical;
                 overflow: hidden;
             }
             .sg-hub-card-link {
                 font-size: 11.5px;
                 gap: 4px;
             }
             .sg-hub-arrow {
                 width: 18px;
                 height: 18px;
                 font-size: 10px;
             }
         }
         @media (max-width: 360px) {
             .sg-hc-price { font-size: 12px; }
             .sg-hc-add-btn { padding: 5px 7px; font-size: 11px; }
         }
         </style>

      </div>
      <!--End tab-content-->
   </div>
</section>
@php
    $qvPayloads = \App\Models\Product::quickViewPayloadsForIds($qvProductIds ?? []);
@endphp
@if(!empty($qvPayloads))
<script>
(function(d){window.__sgQuickViewCache=window.__sgQuickViewCache||new Map();for(var k in d){if(Object.prototype.hasOwnProperty.call(d,k))window.__sgQuickViewCache.set(String(k),d[k]);}})(@json($qvPayloads));
</script>
@endif
@endif
