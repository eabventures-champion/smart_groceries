<!-- Quick View Modal -->
<style>
   #quickViewModal .modal-dialog {
      max-width: 780px !important;
      margin: 24px auto;
   }

   #quickViewModal .sg-qv-content {
      border-radius: 24px !important;
      border: 1px solid rgba(15, 23, 42, 0.08) !important;
      box-shadow: 0 28px 65px -16px rgba(15, 23, 42, 0.25) !important;
      overflow: visible !important;
      background: #ffffff;
      position: relative;
      font-family: 'Inter', sans-serif;
   }

   .sg-qv-accent-bar {
      height: 4px;
      width: 100%;
      border-radius: 24px 24px 0 0;
      background: linear-gradient(90deg, #3bb77e 0%, #f59e0b 50%, #3bb77e 100%);
   }

   .sg-qv-drag-handle {
      display: none;
   }

   .sg-qv-close {
      position: absolute !important;
      top: 14px;
      right: 14px;
      z-index: 25;
      width: 34px;
      height: 34px;
      border-radius: 50% !important;
      background-color: #f1f5f9 !important;
      opacity: 1 !important;
      transition: background-color 0.16s ease, transform 0.16s ease;
   }

   .sg-qv-close:hover {
      background-color: #e2e8f0 !important;
      transform: rotate(90deg);
   }

   .sg-qv-body {
      padding: 24px 26px !important;
   }

   /* ===== CSS Grid Layout (Desktop 2-col, Mobile Compact Sheet) ===== */
   .sg-qv-grid {
      display: grid;
      grid-template-columns: 270px minmax(0, 1fr);
      grid-template-areas:
         "media header"
         "media controls"
         "meta  controls";
      gap: 14px 24px;
      align-items: start;
   }

   .sg-qv-media { grid-area: media; }
   .sg-qv-meta { grid-area: meta; }
   .sg-qv-header { grid-area: header; padding-right: 28px; }
   .sg-qv-controls { grid-area: controls; display: flex; flex-direction: column; align-self: stretch; height: 100%; }

   /* Left Image Stage */
   .sg-qv-stage {
      position: relative;
      height: 264px;
      border-radius: 18px;
      background: linear-gradient(145deg, #f8fafc 0%, #f0fdf4 100%);
      border: 1px solid #e6f4ec;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 18px;
      overflow: hidden;
   }

   .sg-qv-stage.is-loading::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg, transparent 25%, rgba(255, 255, 255, 0.7) 50%, transparent 75%);
      background-size: 200% 100%;
      animation: sgQvShimmer 1s infinite linear;
   }

   @keyframes sgQvShimmer {
      0% { background-position: 200% 0; }
      100% { background-position: -200% 0; }
   }

   .sg-qv-img {
      max-height: 100%;
      max-width: 100%;
      object-fit: contain;
      transition: opacity 0.18s ease, transform 0.25s ease;
   }

   .sg-qv-stage:hover .sg-qv-img {
      transform: scale(1.04);
   }

   /* Meta Strip (Single Unified Segmented Card) */
   .sg-qv-meta-strip {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 0;
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      border-radius: 13px;
      overflow: hidden;
   }

   .sg-qv-meta-box {
      background: transparent;
      border: none;
      border-radius: 0;
      padding: 10px 8px;
      text-align: center;
      min-width: 0;
   }

   .sg-qv-meta-box + .sg-qv-meta-box {
      border-left: 1px solid #e2e8f0;
   }

   .sg-qv-meta-label {
      display: block;
      font-size: 9.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #94a3b8;
      margin-bottom: 2px;
   }

   .sg-qv-meta-val {
      display: block;
      font-size: 12px;
      font-weight: 700;
      color: #253d4e;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
   }

   /* Status, Title & Price Header */
   .sg-qv-status-row {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 8px;
   }

   .sg-qv-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 10px !important;
      border-radius: 999px !important;
      font-size: 11px !important;
      font-weight: 700 !important;
   }

   .sg-qv-badge--in {
      background: #ecfdf5 !important;
      color: #15803d !important;
      border: 1px solid #bbf7d0;
   }

   .sg-qv-badge--out {
      background: #fef2f2 !important;
      color: #b91c1c !important;
      border: 1px solid #fecaca;
   }

   .sg-qv-qty-pill {
      font-size: 11.5px;
      font-weight: 600;
      color: #64748b;
   }

   .sg-qv-qty-pill strong {
      color: #253d4e;
   }

   .sg-qv-title-row {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 10px;
   }

   .sg-qv-title {
      font-family: 'Outfit', sans-serif !important;
      font-size: 22px !important;
      font-weight: 800 !important;
      color: #253d4e !important;
      line-height: 1.2 !important;
      margin: 0 !important;
      letter-spacing: -0.02em;
   }

   /* Tame dynamic variant stock pill injected into #modal-qty-stock */
   #modal-qty-stock {
      font-size: 11.5px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
   }
   #modal-qty-stock .badge,
   #modal-qty-stock span {
      font-size: 11px !important;
      padding: 3px 9px !important;
      border-radius: 999px !important;
   }

   .sg-qv-price-banner {
      background: linear-gradient(135deg, #f0fdf4 0%, #f8fafc 100%);
      border: 1px solid #dcfce7;
      border-radius: 13px;
      padding: 10px 14px;
      display: flex;
      align-items: baseline;
      flex-wrap: wrap;
      gap: 8px;
   }

   .sg-qv-current-price {
      font-family: 'Outfit', sans-serif !important;
      font-size: 25px !important;
      font-weight: 800 !important;
      color: #3bb77e !important;
      line-height: 1 !important;
   }

   .sg-qv-old-price {
      font-size: 14px !important;
      font-weight: 600 !important;
      color: #94a3b8 !important;
      text-decoration: line-through;
   }

   /* Selectors */
   .sg-qv-selectors {
      display: flex;
      gap: 10px;
      margin-bottom: 16px;
   }

   .sg-qv-select-slot {
      flex: 1 1 0;
      position: relative;
      min-width: 0;
   }

   .sg-qv-field-label {
      display: block;
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #64748b;
      margin-bottom: 5px;
   }

   /* Keep native select accessible to existing jQuery handlers while rendering custom UI */
   .sg-qv-native-select {
      position: absolute !important;
      opacity: 0 !important;
      pointer-events: none !important;
      width: 1px !important;
      height: 1px !important;
      overflow: hidden !important;
   }

   .sg-csel {
      position: relative;
      width: 100%;
   }

   .sg-csel-trigger {
      width: 100%;
      height: 42px;
      padding: 0 12px;
      border-radius: 12px !important;
      border: 1.5px solid #e2e8f0 !important;
      background: #f8fafc !important;
      color: #253d4e !important;
      font-size: 13px !important;
      font-weight: 600 !important;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
      cursor: pointer;
      text-align: left;
      transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
   }

   .sg-csel-trigger:hover {
      background: #ffffff !important;
      border-color: #3bb77e !important;
   }

   .sg-csel.is-open .sg-csel-trigger {
      background: #ffffff !important;
      border-color: #3bb77e !important;
      box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.16) !important;
   }

   .sg-csel-value {
      flex: 1;
      min-width: 0;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
   }

   .sg-csel-value.is-placeholder {
      color: #94a3b8;
      font-weight: 500;
   }

   .sg-csel-caret {
      flex-shrink: 0;
      color: #64748b;
      display: inline-flex;
      transition: transform 0.18s ease, color 0.18s ease;
   }

   .sg-csel.is-open .sg-csel-caret {
      transform: rotate(180deg);
      color: #3bb77e;
   }

   .sg-csel-menu {
      position: absolute;
      top: calc(100% + 6px);
      left: 0;
      right: 0;
      z-index: 60;
      background: #ffffff;
      border: 1px solid rgba(15, 23, 42, 0.08);
      border-radius: 13px;
      padding: 5px;
      box-shadow: 0 18px 40px -10px rgba(15, 23, 42, 0.22), 0 6px 14px -6px rgba(15, 23, 42, 0.08);
      max-height: 190px;
      overflow-y: auto;
      display: none;
      animation: sgCselPop 0.14s ease-out;
   }

   .sg-csel.is-open .sg-csel-menu {
      display: block;
   }

   @keyframes sgCselPop {
      from { opacity: 0; transform: translateY(-4px); }
      to { opacity: 1; transform: translateY(0); }
   }

   .sg-csel-option {
      width: 100%;
      border: none !important;
      background: transparent !important;
      padding: 8px 10px !important;
      border-radius: 9px !important;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      font-size: 13px !important;
      font-weight: 600 !important;
      color: #334155 !important;
      text-align: left;
      cursor: pointer;
      transition: background-color 0.14s ease, color 0.14s ease;
   }

   .sg-csel-option:hover {
      background: #f0fdf4 !important;
      color: #15803d !important;
   }

   .sg-csel-option.is-selected {
      background: #ecfdf5 !important;
      color: #15803d !important;
      font-weight: 700 !important;
   }

   .sg-csel-check {
      color: #3bb77e;
      display: inline-flex;
      opacity: 0;
      flex-shrink: 0;
   }

   .sg-csel-option.is-selected .sg-csel-check {
      opacity: 1;
   }

   /* Actions Bar */
   .sg-qv-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: auto;
   }

   .sg-qv-qty.detail-qty {
      width: 116px !important;
      max-width: 116px !important;
      height: 44px !important;
      margin: 0 !important;
      flex-shrink: 0;
      border-radius: 999px !important;
      border: 1px solid #d1fae5 !important;
      background: #f0fdf4 !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      padding: 0 6px !important;
   }

   .sg-qv-qty.detail-qty a {
      width: 28px !important;
      height: 28px !important;
      border-radius: 50% !important;
      background: #3bb77e !important;
      color: #ffffff !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-weight: 800 !important;
      font-size: 16px !important;
      line-height: 1 !important;
      text-decoration: none !important;
      position: static !important;
      transform: none !important;
   }

   .sg-qv-qty.detail-qty .qty-val {
      width: 34px !important;
      text-align: center !important;
      border: none !important;
      background: transparent !important;
      font-weight: 800 !important;
      font-size: 15px !important;
      color: #253d4e !important;
      padding: 0 !important;
      margin: 0 !important;
   }

   .sg-qv-add-btn {
      flex: 1;
      height: 44px !important;
      border: none !important;
      border-radius: 999px !important;
      background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
      color: #ffffff !important;
      font-family: 'Outfit', sans-serif !important;
      font-size: 14.5px !important;
      font-weight: 700 !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
      box-shadow: 0 8px 20px rgba(59, 183, 126, 0.28) !important;
      transition: filter 0.16s ease, transform 0.16s ease, box-shadow 0.16s ease !important;
   }

   .sg-qv-add-btn:hover {
      filter: brightness(1.05);
      transform: translateY(-1px);
      box-shadow: 0 12px 24px rgba(59, 183, 126, 0.38) !important;
   }

   .sg-qv-footer-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-top: 12px;
      padding-top: 10px;
      border-top: 1px dashed #e2e8f0;
   }

   .sg-qv-full-link {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: 12.5px;
      font-weight: 700;
      color: #3bb77e !important;
      text-decoration: none !important;
      transition: color 0.15s ease;
   }

   .sg-qv-full-link:hover {
      color: #2ca36c !important;
   }

   .sg-qv-delivery-chip {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-size: 11.5px;
      font-weight: 600;
      color: #64748b;
   }

   /* =====================================================
      Mobile Bottom-Sheet Redesign (<= 767px)
      Fits comfortably in 375x667 without cutting off CTA!
      ===================================================== */
   @media (max-width: 767px) {
      #quickViewModal.custom-modal {
         padding: 0 !important;
      }

      #quickViewModal.custom-modal .modal-dialog {
         margin: 0 !important;
         padding: 0 !important;
         width: 100% !important;
         max-width: 100% !important;
         min-height: 100% !important;
         display: flex !important;
         align-items: flex-end !important;
      }

      #quickViewModal.custom-modal .modal-content.sg-qv-content {
         width: 100% !important;
         max-width: 100% !important;
         margin: 0 !important;
         border-radius: 24px 24px 0 0 !important;
         border-left: none !important;
         border-right: none !important;
         border-bottom: none !important;
         max-height: 88vh;
         overflow-y: auto !important;
         -webkit-overflow-scrolling: touch;
      }

      .sg-qv-accent-bar {
         display: none;
      }

      .sg-qv-drag-handle {
         display: block;
         width: 38px;
         height: 4px;
         border-radius: 999px;
         background: #cbd5e1;
         margin: 10px auto 4px;
      }

      .sg-qv-close {
         top: 12px;
         right: 14px;
         width: 32px;
         height: 32px;
      }

      .sg-qv-body {
         padding: 8px 16px calc(18px + env(safe-area-inset-bottom, 0px)) !important;
      }

      /* Balanced product hero band: 96px image left + clean hierarchy right */
      .sg-qv-grid {
         grid-template-columns: 96px minmax(0, 1fr);
         grid-template-areas:
            "media    header"
            "meta     meta"
            "controls controls";
         gap: 14px 14px;
         align-items: center;
      }

      .sg-qv-stage {
         height: 96px;
         width: 96px;
         padding: 10px;
         border-radius: 16px;
         border: 1px solid #e2e8f0;
      }

      .sg-qv-header {
         display: flex;
         flex-direction: column;
         padding-right: 36px;
      }

      .sg-qv-title-row {
         order: 1;
         gap: 6px;
         margin-bottom: 4px;
      }

      .sg-qv-title {
         font-size: 18px !important;
         line-height: 1.25 !important;
      }

      .sg-qv-price-banner {
         order: 2;
         padding: 0;
         background: transparent;
         border: none;
         border-radius: 0;
         gap: 8px;
         margin-bottom: 6px;
      }

      .sg-qv-current-price {
         font-size: 21px !important;
      }

      .sg-qv-old-price {
         font-size: 13px !important;
      }

      .sg-qv-status-row {
         order: 3;
         gap: 6px;
         margin-bottom: 0;
      }

      #call_us {
         order: 4;
         margin-top: 4px !important;
      }

      .sg-qv-badge {
         padding: 2px 8px !important;
         font-size: 10.5px !important;
      }

      .sg-qv-qty-pill {
         font-size: 10.5px;
      }

      /* Sleek segmented spec bar */
      .sg-qv-meta {
         margin-bottom: 6px;
      }

      .sg-qv-meta-strip {
         display: grid;
         grid-template-columns: repeat(3, minmax(0, 1fr));
         gap: 0;
         background: #f8fafc;
         border: 1px solid #e2e8f0;
         border-radius: 12px;
         overflow: hidden;
      }

      .sg-qv-meta-box {
         background: transparent;
         border: none;
         border-radius: 0;
         padding: 8px 6px;
      }

      .sg-qv-meta-box + .sg-qv-meta-box {
         border-left: 1px solid #e2e8f0;
      }

      .sg-qv-meta-label {
         font-size: 9.5px;
         margin-bottom: 2px;
      }

      .sg-qv-meta-val {
         font-size: 12px;
      }

      /* Touch-friendly selectors */
      .sg-qv-controls {
         height: auto;
      }

      .sg-qv-selectors {
         display: flex;
         gap: 10px;
         margin-bottom: 14px;
      }

      .sg-qv-field-label {
         font-size: 10.5px;
         margin-bottom: 5px;
      }

      .sg-csel-trigger {
         height: 42px;
         padding: 0 12px;
         font-size: 13px !important;
         border-radius: 11px !important;
         border-color: #cbd5e1 !important;
         background: #ffffff !important;
      }

      .sg-csel-menu {
         top: auto;
         bottom: calc(100% + 6px);
         max-height: 165px;
      }

      .sg-qv-actions {
         gap: 10px;
         margin-top: 0;
      }

      .sg-qv-qty.detail-qty {
         width: 112px !important;
         max-width: 112px !important;
         height: 46px !important;
         border-color: #bbf7d0 !important;
      }

      .sg-qv-add-btn {
         height: 46px !important;
         font-size: 14.5px !important;
      }

      .sg-qv-footer-row {
         margin-top: 14px;
         padding-top: 12px;
         border-top: 1px solid #f1f5f9;
      }

      .sg-qv-delivery-chip {
         font-size: 11px;
      }
   }
</style>

<div class="modal fade custom-modal" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content sg-qv-content">
         <div class="sg-qv-accent-bar" aria-hidden="true"></div>
         <div class="sg-qv-drag-handle" aria-hidden="true"></div>
         <button type="button" class="btn-close sg-qv-close" data-bs-dismiss="modal" aria-label="Close" id="closeModal"></button>

         <div class="modal-body sg-qv-body">
            <div class="sg-qv-grid">

               {{-- Product Image Stage --}}
               <div class="sg-qv-media">
                  <div class="sg-qv-stage" id="sgQvStage">
                     <img src="" alt="Product image" id="pimage" class="sg-qv-img" decoding="async" />
                  </div>
               </div>

               {{-- Compact Brand / Category / Code Strip --}}
               <div class="sg-qv-meta">
                  <div class="sg-qv-meta-strip">
                     <div class="sg-qv-meta-box">
                        <span class="sg-qv-meta-label">Brand</span>
                        <span class="sg-qv-meta-val" id="pbrand">&mdash;</span>
                     </div>
                     <div class="sg-qv-meta-box">
                        <span class="sg-qv-meta-label">Category</span>
                        <span class="sg-qv-meta-val" id="pcategory">&mdash;</span>
                     </div>
                     <div class="sg-qv-meta-box">
                        <span class="sg-qv-meta-label">Code</span>
                        <span class="sg-qv-meta-val" id="pcode">&mdash;</span>
                     </div>
                  </div>
               </div>

               {{-- Product Status, Name & Price --}}
               <div class="sg-qv-header detail-info">
                  <div class="sg-qv-status-row">
                     <span class="badge sg-qv-badge sg-qv-badge--in" id="available" style="display: none;"></span>
                     <span class="badge sg-qv-badge sg-qv-badge--out" id="stockout" style="display: none;"></span>
                     <span class="sg-qv-qty-pill">
                        Qty: <strong id="quantity_stock"></strong><strong id="total_stock" class="text-brand"></strong>
                     </span>
                  </div>

                  <p id="call_us" style="font-size: 11.5px; font-weight: 600; color: #dc2626; margin: 0 0 4px 0;"></p>

                  <div class="sg-qv-title-row">
                     <h3 class="title-detail sg-qv-title"><span id="pname"></span></h3>
                     <div id="modal-qty-stock"></div>
                  </div>

                  <div class="sg-qv-price-banner">
                     <span class="current-price sg-qv-current-price">Gh&nbsp;<span id="pprice"></span></span>
                     <span class="old-price sg-qv-old-price" id="qvOldPriceWrap" style="display: none;"><span id="hide_curreny">Gh</span> <span id="oldprice"></span></span>
                  </div>
               </div>

               {{-- Options, Quantity & Add to Cart --}}
               <div class="sg-qv-controls">
                  <input type="hidden" id="product_id">
                  <span id="pvendor_id" style="display: none;"></span>

                  <div class="sg-qv-selectors quickview-attributes-col">
                     <div id="sizeArea" class="sg-qv-select-slot">
                        <span class="sg-qv-field-label">Size / Pack</span>
                        <select class="form-control unicase-form-control size sg-qv-native-select" id="getPrice_modal" name="size"></select>
                        <div class="sg-csel" data-for="getPrice_modal" data-placeholder="Select size">
                           <button type="button" class="sg-csel-trigger" aria-haspopup="listbox" aria-expanded="false">
                              <span class="sg-csel-value is-placeholder">Select size</span>
                              <span class="sg-csel-caret" aria-hidden="true">
                                 <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                              </span>
                           </button>
                           <div class="sg-csel-menu" role="listbox"></div>
                        </div>
                     </div>

                     <div id="colorArea" class="sg-qv-select-slot">
                        <span class="sg-qv-field-label">Variant</span>
                        <select class="form-control unicase-form-control sg-qv-native-select" id="color" name="color"></select>
                        <div class="sg-csel" data-for="color" data-placeholder="Select variant">
                           <button type="button" class="sg-csel-trigger" aria-haspopup="listbox" aria-expanded="false">
                              <span class="sg-csel-value is-placeholder">Select variant</span>
                              <span class="sg-csel-caret" aria-hidden="true">
                                 <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                              </span>
                           </button>
                           <div class="sg-csel-menu" role="listbox"></div>
                        </div>
                     </div>
                  </div>

                  <div class="sg-qv-actions">
                     <div class="detail-qty sg-qv-qty">
                        <a href="#" class="qty-down" aria-label="Decrease quantity">-</a>
                        <input type="text" name="qty" id="qty" class="qty-val" value="1" min="1">
                        <a href="#" class="qty-up" aria-label="Increase quantity">+</a>
                     </div>
                     <button type="button" class="sg-qv-add-btn" onclick="addToCart()">
                        <i class="fi-rs-shopping-cart"></i>
                        <span>Add to Cart</span>
                     </button>
                  </div>

                  <div class="sg-qv-footer-row">
                     <a href="{{ route('shop.page') }}" id="qvFullDetailsLink" class="sg-qv-full-link">
                        <span>Full product details</span> &rarr;
                     </a>
                     <span class="sg-qv-delivery-chip">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#3bb77e" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        Fast Campus Drop
                     </span>
                  </div>
               </div>

            </div>
         </div>
      </div>
   </div>
</div>

<script>
   (function () {
      function syncOneCustomSelect(wrapper) {
         var selectId = wrapper.getAttribute('data-for');
         var nativeSelect = document.getElementById(selectId);
         if (!nativeSelect) return;

         var placeholder = wrapper.getAttribute('data-placeholder') || 'Select option';
         var valueEl = wrapper.querySelector('.sg-csel-value');
         var menuEl = wrapper.querySelector('.sg-csel-menu');
         var options = Array.prototype.slice.call(nativeSelect.options);

         menuEl.innerHTML = '';
         var selectedText = '';

         options.forEach(function (opt) {
            if (opt.disabled) return;
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'sg-csel-option' + (opt.selected ? ' is-selected' : '');
            btn.setAttribute('role', 'option');
            btn.setAttribute('data-val', opt.value);
            btn.innerHTML =
               '<span>' + opt.text + '</span>' +
               '<span class="sg-csel-check" aria-hidden="true">' +
                  '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>' +
               '</span>';

            if (opt.selected) {
               selectedText = opt.text;
            }

            btn.addEventListener('click', function () {
               nativeSelect.value = opt.value;
               if (window.jQuery) {
                  window.jQuery(nativeSelect).trigger('change');
               } else {
                  nativeSelect.dispatchEvent(new Event('change', { bubbles: true }));
               }
               syncOneCustomSelect(wrapper);
               wrapper.classList.remove('is-open');
               wrapper.querySelector('.sg-csel-trigger').setAttribute('aria-expanded', 'false');
            });

            menuEl.appendChild(btn);
         });

         if (selectedText) {
            valueEl.textContent = selectedText;
            valueEl.classList.remove('is-placeholder');
         } else {
            valueEl.textContent = placeholder;
            valueEl.classList.add('is-placeholder');
         }
      }

      window.refreshQuickViewDropdowns = function () {
         document.querySelectorAll('#quickViewModal .sg-csel').forEach(function (wrapper) {
            wrapper.classList.remove('is-open');
            syncOneCustomSelect(wrapper);
         });
      };

      document.addEventListener('click', function (e) {
         var trigger = e.target.closest('#quickViewModal .sg-csel-trigger');
         if (trigger) {
            e.preventDefault();
            var wrapper = trigger.closest('.sg-csel');
            var willOpen = !wrapper.classList.contains('is-open');
            document.querySelectorAll('#quickViewModal .sg-csel.is-open').forEach(function (openEl) {
               openEl.classList.remove('is-open');
               openEl.querySelector('.sg-csel-trigger').setAttribute('aria-expanded', 'false');
            });
            if (willOpen) {
               wrapper.classList.add('is-open');
               trigger.setAttribute('aria-expanded', 'true');
            }
            return;
         }

         if (!e.target.closest('#quickViewModal .sg-csel')) {
            document.querySelectorAll('#quickViewModal .sg-csel.is-open').forEach(function (openEl) {
               openEl.classList.remove('is-open');
               openEl.querySelector('.sg-csel-trigger').setAttribute('aria-expanded', 'false');
            });
         }
      });

      document.addEventListener('keydown', function (e) {
         if (e.key === 'Escape') {
            document.querySelectorAll('#quickViewModal .sg-csel.is-open').forEach(function (openEl) {
               openEl.classList.remove('is-open');
               openEl.querySelector('.sg-csel-trigger').setAttribute('aria-expanded', 'false');
            });
         }
      });
   })();
</script>
