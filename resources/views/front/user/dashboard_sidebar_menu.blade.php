@php
$route = Route::current()->getName();
$userId = Auth::id();
$user = Auth::user();
$ordersCount = \App\Models\Order::where('user_id', $userId)->count();
$returnOrdersCount = \App\Models\Order::where('user_id', $userId)->where('return_order', '>', 0)->count();
$bulkOrdersCount = \App\Models\BulkRequest::where(function ($q) use ($userId, $user) {
    $q->where('user_id', $userId)->orWhere('customer_email', $user->email);
})->count();
@endphp

{{-- Mobile Horizontal Dashboard Navigation --}}
<div class="col-12 d-block d-lg-none mb-3">
   <nav class="sg-mob-dash-nav" aria-label="Account navigation">
      <a class="sg-mob-dash-pill {{ ($route == 'dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}" data-sg-dash-tab="1">
         <i class="fi fi-ss-home"></i>
         <span>Dashboard</span>
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.order.page') ? 'is-active' : '' }}" href="{{ route('user.order.page') }}" data-sg-dash-tab="1">
         <i class="fi fi-rs-order-history"></i>
         <span>Orders</span>
         @if($ordersCount > 0)
            <span class="sg-mob-dash-badge">{{ $ordersCount }}</span>
         @endif
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.bulk.orders') ? 'is-active' : '' }}" href="{{ route('user.bulk.orders') }}" data-sg-dash-tab="1">
         <i class="fi fi-rs-box-alt"></i>
         <span>Bulk Orders</span>
         @if($bulkOrdersCount > 0)
            <span class="sg-mob-dash-badge">{{ $bulkOrdersCount }}</span>
         @endif
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.bookings') ? 'is-active' : '' }}" href="{{ route('user.bookings') }}" data-sg-dash-tab="1">
         <i class="fi fi-rs-calendar"></i>
         <span>Bookings</span>
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'return.order.page') ? 'is-active' : '' }}" href="{{ route('return.order.page') }}" data-sg-dash-tab="1">
         <i class="fi fi-rr-truck-arrow-left"></i>
         <span>Returns</span>
         @if($returnOrdersCount > 0)
            <span class="sg-mob-dash-badge is-danger">{{ $returnOrdersCount }}</span>
         @endif
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.track.order') ? 'is-active' : '' }}" href="{{ route('user.track.order') }}" data-sg-dash-tab="1">
         <i class="fi fi-rs-map-location-track"></i>
         <span>Track Order</span>
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.complaints') ? 'is-active' : '' }}" href="{{ route('user.complaints') }}" data-sg-dash-tab="1">
         <i class="fi fi-rs-document-signed"></i>
         <span>Complaints</span>
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.account.page') ? 'is-active' : '' }}" href="{{ route('user.account.page') }}" data-sg-dash-tab="1">
         <i class="fi-rs-user"></i>
         <span>Account</span>
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.change.password') ? 'is-active' : '' }}" href="{{ route('user.change.password') }}" data-sg-dash-tab="1">
         <i class="fi fi-rr-lock"></i>
         <span>Password</span>
      </a>
      <a class="sg-mob-dash-pill is-logout" href="{{ route('user.logout') }}">
         <i class="fi-rs-sign-out"></i>
         <span>Logout</span>
      </a>
   </nav>
</div>

<div class="col-lg-3 d-none d-lg-block">
   <div class="premium-sidebar-card">
      <!-- User Avatar Header -->
      <div class="sidebar-user-header">
         <div class="sidebar-avatar-wrap">
            <img src="{{ (!empty($user->photo)) ? url('front/assets/imgs/users/'.$user->photo) : url('front/assets/imgs/users/no_image.jpg') }}" alt="{{ $user->name }}">
            <span class="sidebar-online-dot"></span>
         </div>
         <h6 class="sidebar-user-name">{{ $user->name }}</h6>
         <span class="sidebar-user-email">{{ $user->email }}</span>
         @if($user->status_identity === 'partner')
         <div class="mt-2" style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
            <span class="badge" style="background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%); color: #fff; font-size: 10px; font-weight: 700; padding: 4px 12px; border-radius: 20px; letter-spacing: 0.5px; box-shadow: 0 2px 8px rgba(2, 132, 199, 0.25);">
               <i class="fa-solid fa-handshake me-1"></i> Partner Institution
            </span>
            @if(!empty($user->institution))
            <span class="badge" style="background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 12px;">
               <i class="fa-solid fa-building-columns me-1"></i> {{ $user->institution }}
            </span>
            @endif
         </div>
         @endif
      </div>

      <!-- Navigation -->
      <nav class="sidebar-nav">
         <a class="sidebar-nav-item {{ ($route == 'dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" data-sg-dash-tab="1">
            <span class="sidebar-nav-icon"><i class="fi fi-ss-home"></i></span>
            <span class="sidebar-nav-text">Dashboard</span>
         </a>
         <a class="sidebar-nav-item {{ ($route == 'user.order.page') ? 'active' : '' }}" href="{{ route('user.order.page') }}" data-sg-dash-tab="1">
            <span class="sidebar-nav-icon"><i class="fi fi-rs-order-history"></i></span>
            <span class="sidebar-nav-text">Orders</span>
            <span class="sidebar-badge bg-success-subtle text-success">{{ $ordersCount }}</span>
         </a>
         <a class="sidebar-nav-item {{ ($route == 'user.bulk.orders') ? 'active' : '' }}" href="{{ route('user.bulk.orders') }}" data-sg-dash-tab="1">
            <span class="sidebar-nav-icon"><i class="fi fi-rs-box-alt"></i></span>
            <span class="sidebar-nav-text">Bulk Orders</span>
            @if($bulkOrdersCount > 0)
               <span class="sidebar-badge bg-success-subtle text-success">{{ $bulkOrdersCount }}</span>
            @endif
         </a>
         <a class="sidebar-nav-item {{ ($route == 'user.bookings') ? 'active' : '' }}" href="{{ route('user.bookings') }}" data-sg-dash-tab="1">
            <span class="sidebar-nav-icon"><i class="fi fi-rs-calendar"></i></span>
            <span class="sidebar-nav-text">Expert Bookings</span>
         </a>
         <a class="sidebar-nav-item {{ ($route == 'return.order.page') ? 'active' : '' }}" href="{{ route('return.order.page') }}" data-sg-dash-tab="1">
            <span class="sidebar-nav-icon"><i class="fi fi-rr-truck-arrow-left"></i></span>
            <span class="sidebar-nav-text">Return Orders</span>
            @if($returnOrdersCount > 0)
               <span class="sidebar-badge bg-danger-subtle text-danger">{{ $returnOrdersCount }}</span>
            @endif
         </a>
         <a class="sidebar-nav-item {{ ($route == 'user.track.order') ? 'active' : '' }}" href="{{ route('user.track.order') }}" data-sg-dash-tab="1">
            <span class="sidebar-nav-icon"><i class="fi fi-rs-map-location-track"></i></span>
            <span class="sidebar-nav-text">Track Order</span>
         </a>
         <a class="sidebar-nav-item {{ ($route == 'user.complaints') ? 'active' : '' }}" href="{{ route('user.complaints') }}" data-sg-dash-tab="1">
            <span class="sidebar-nav-icon"><i class="fi fi-rs-document-signed"></i></span>
            <span class="sidebar-nav-text">Complaints & Suggestions</span>
         </a>

         <div class="sidebar-nav-divider"></div>

         <a class="sidebar-nav-item {{ ($route == 'user.account.page') ? 'active' : '' }}" href="{{ route('user.account.page') }}" data-sg-dash-tab="1">
            <span class="sidebar-nav-icon"><i class="fi-rs-user"></i></span>
            <span class="sidebar-nav-text">Account Details</span>
         </a>
         <a class="sidebar-nav-item {{ ($route == 'user.change.password') ? 'active' : '' }}" href="{{ route('user.change.password') }}" data-sg-dash-tab="1">
            <span class="sidebar-nav-icon"><i class="fi fi-rr-lock"></i></span>
            <span class="sidebar-nav-text">Change Password</span>
         </a>
         <a class="sidebar-nav-item sidebar-logout" href="{{ route('user.logout') }}">
            <span class="sidebar-nav-icon"><i class="fi-rs-sign-out"></i></span>
            <span class="sidebar-nav-text">Logout</span>
         </a>
      </nav>
   </div>
</div>

<style>
   .premium-sidebar-card {
      background: #ffffff;
      border-radius: 20px;
      border: 1px solid #f1f2f4;
      box-shadow: 0 10px 40px rgba(0,0,0,0.03);
      overflow: hidden;
      position: sticky;
      top: 20px;
   }
   /* User Header */
   .sidebar-user-header {
      padding: 30px 24px 24px;
      text-align: center;
      background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 50%, #f0f9ff 100%);
      border-bottom: 1px solid #f1f2f4;
   }
   .sidebar-avatar-wrap {
      position: relative;
      display: inline-block;
      margin-bottom: 12px;
   }
   .sidebar-avatar-wrap img {
      width: 72px;
      height: 72px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #fff;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
   }
   .sidebar-online-dot {
      position: absolute;
      bottom: 4px;
      right: 4px;
      width: 14px;
      height: 14px;
      background: #22c55e;
      border-radius: 50%;
      border: 2.5px solid #fff;
   }
   .sidebar-user-name {
      font-family: 'Outfit', sans-serif;
      font-weight: 700;
      font-size: 16px;
      color: #253D4E;
      margin: 0 0 3px;
   }
   .sidebar-user-email {
      font-family: 'Inter', sans-serif;
      font-size: 12px;
      color: #9ca3af;
      font-weight: 500;
   }
   /* Navigation */
   .sidebar-nav {
      padding: 12px;
   }
   .sidebar-nav-item {
      display: flex;
      align-items: center;
      padding: 11px 16px;
      border-radius: 12px;
      color: #64748b;
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      font-weight: 500;
      text-decoration: none;
      transition: all 0.2s ease;
      margin-bottom: 2px;
      position: relative;
   }
   .sidebar-nav-item:hover {
      background: #f8fafc;
      color: #253D4E;
      transform: translateX(3px);
   }
   .sidebar-nav-item.active {
      background: rgba(59, 183, 126, 0.08);
      color: #3bb77e;
      font-weight: 600;
   }
   .sidebar-nav-item.active .sidebar-nav-icon {
      color: #3bb77e;
   }
   .sidebar-nav-icon {
      width: 22px;
      margin-right: 12px;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #94a3b8;
      transition: color 0.2s ease;
   }
   .sidebar-nav-text {
      flex: 1;
   }
   .sidebar-badge {
      font-size: 11px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 20px;
      font-family: 'Inter', sans-serif;
   }
   .bg-success-subtle { background: #dcfce7; }
   .text-success { color: #16a34a !important; }
   .bg-danger-subtle { background: #fee2e2; }
   .text-danger { color: #dc2626 !important; }
   .sidebar-nav-divider {
      height: 1px;
      background: #f1f2f4;
      margin: 8px 16px;
   }
   .sidebar-logout {
      color: #ef4444 !important;
   }
   .sidebar-logout:hover {
      background: #fef2f2 !important;
      color: #dc2626 !important;
   }
   .sidebar-logout .sidebar-nav-icon {
      color: #ef4444;
   }

   /* Mobile Horizontal Dashboard Nav */
   .sg-mob-dash-nav {
      display: flex;
      align-items: center;
      gap: 8px;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      padding: 2px 2px 4px;
      scrollbar-width: none;
   }
   .sg-mob-dash-nav::-webkit-scrollbar {
      display: none;
   }
   .sg-mob-dash-pill {
      flex: 0 0 auto;
      display: inline-flex !important;
      align-items: center;
      gap: 6px;
      padding: 7px 13px;
      border-radius: 999px;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      color: #475569 !important;
      font-family: 'Inter', sans-serif;
      font-size: 12.5px;
      font-weight: 600;
      text-decoration: none !important;
      white-space: nowrap;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
      transition: all 0.16s ease;
   }
   .sg-mob-dash-pill i {
      font-size: 13px;
      line-height: 1;
   }
   .sg-mob-dash-pill.is-active {
      background: linear-gradient(135deg, #1b8a4a 0%, #3bb77e 100%);
      border-color: #3bb77e;
      color: #ffffff !important;
      box-shadow: 0 4px 12px rgba(59, 183, 126, 0.28);
   }
   .sg-mob-dash-pill.is-logout {
      color: #dc2626 !important;
      border-color: #fecaca;
      background: #fef2f2;
   }
   .sg-mob-dash-badge {
      font-size: 10.5px;
      font-weight: 700;
      padding: 1px 6px;
      border-radius: 999px;
      background: #dcfce7;
      color: #15803d;
   }
   .sg-mob-dash-pill.is-active .sg-mob-dash-badge {
      background: rgba(255, 255, 255, 0.24);
      color: #ffffff;
   }
   .sg-mob-dash-badge.is-danger {
      background: #fee2e2;
      color: #dc2626;
   }

   /* Seamless Tab Progress & Transition */
   #sg-dash-progress {
      position: fixed;
      top: 0;
      left: 0;
      height: 3px;
      width: 0;
      background: linear-gradient(90deg, #3bb77e, #10b981);
      z-index: 99999;
      opacity: 0;
      transition: width 0.25s ease, opacity 0.2s ease;
      pointer-events: none;
   }
   main.main.sg-dash-loading {
      opacity: 0.72;
      transition: opacity 0.14s ease;
   }
</style>

<script data-sg-pjax-script="1">
   (function () {
      if (window.__sgDashPjaxInit) return;
      window.__sgDashPjaxInit = true;

      var TAB_URLS = [
         @json(route('dashboard')),
         @json(route('user.order.page')),
         @json(route('user.bookings')),
         @json(route('return.order.page')),
         @json(route('user.track.order')),
         @json(route('user.complaints')),
         @json(route('user.account.page')),
         @json(route('user.change.password'))
      ];

      function normalizePath(url) {
         try {
            var u = new URL(url, window.location.origin);
            if (u.origin !== window.location.origin) return null;
            return u.pathname.replace(/\/+$/, '') || '/';
         } catch (e) {
            return null;
         }
      }

      var ALLOWED_PATHS = new Set(TAB_URLS.map(normalizePath).filter(Boolean));
      var CACHE_TTL_MS = 45000;
      window.__sgDashTabCache = window.__sgDashTabCache || new Map();
      var inFlight = new Map();
      var activeNavToken = 0;

      function getProgressBar() {
         var bar = document.getElementById('sg-dash-progress');
         if (!bar && document.body) {
            bar = document.createElement('div');
            bar.id = 'sg-dash-progress';
            document.body.appendChild(bar);
         }
         return bar;
      }

      function startProgress() {
         var bar = getProgressBar();
         if (!bar) return;
         bar.style.transition = 'none';
         bar.style.width = '0%';
         bar.style.opacity = '1';
         bar.offsetWidth;
         bar.style.transition = 'width 0.25s ease, opacity 0.2s ease';
         bar.style.width = '72%';
      }

      function finishProgress() {
         var bar = document.getElementById('sg-dash-progress');
         if (!bar) return;
         bar.style.width = '100%';
         setTimeout(function () {
            bar.style.opacity = '0';
            setTimeout(function () { bar.style.width = '0%'; }, 200);
         }, 120);
      }

      function highlightActiveTabs(targetUrl) {
         var targetPath = normalizePath(targetUrl);
         if (!targetPath) return;

         document.querySelectorAll('.sg-mob-dash-pill').forEach(function (el) {
            var p = normalizePath(el.getAttribute('href') || '');
            el.classList.toggle('is-active', p === targetPath);
         });

         document.querySelectorAll('.sidebar-nav-item').forEach(function (el) {
            var p = normalizePath(el.getAttribute('href') || '');
            el.classList.toggle('active', p === targetPath);
         });
      }

      function centerActivePill(smooth) {
         var activePill = document.querySelector('.sg-mob-dash-pill.is-active');
         if (activePill && activePill.scrollIntoView) {
            try {
               activePill.scrollIntoView({
                  behavior: smooth ? 'smooth' : 'auto',
                  inline: 'center',
                  block: 'nearest'
               });
            } catch (e) {}
         }
      }

      function cleanupOpenModals() {
         if (typeof bootstrap !== 'undefined') {
            document.querySelectorAll('.modal.show').forEach(function (modalEl) {
               try {
                  var inst = bootstrap.Modal.getInstance(modalEl);
                  if (inst) inst.hide();
               } catch (e) {}
            });
         }
         document.querySelectorAll('.modal-backdrop').forEach(function (bd) { bd.remove(); });
         document.body.classList.remove('modal-open');
         document.body.style.overflow = '';
         document.body.style.paddingRight = '';
      }

      function syncTawkVisibility(targetUrl) {
         var path = normalizePath(targetUrl) || '';
         if (!window.Tawk_API) return;
         try {
            if (path.indexOf('/user/complaints') === 0 && typeof window.Tawk_API.hideWidget === 'function') {
               window.Tawk_API.hideWidget();
            } else if (typeof window.Tawk_API.showWidget === 'function') {
               window.Tawk_API.showWidget();
            }
         } catch (e) {}
      }

      function fetchTabHtml(url, useCache) {
         var pathKey = normalizePath(url);
         if (!pathKey) return Promise.reject(new Error('Invalid URL'));

         if (useCache) {
            var cached = window.__sgDashTabCache.get(pathKey);
            if (cached && (Date.now() - cached.ts) < CACHE_TTL_MS) {
               return Promise.resolve(cached.data);
            }
         }

         if (inFlight.has(pathKey)) {
            return inFlight.get(pathKey);
         }

         var reqPromise = fetch(url, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
               'X-Requested-With': 'XMLHttpRequest',
               'Accept': 'text/html'
            }
         }).then(function (res) {
            if (!res.ok || (res.url && res.url.indexOf('/login') !== -1)) {
               throw new Error('Auth or HTTP error');
            }
            return res.text().then(function (text) {
               var parser = new DOMParser();
               var doc = parser.parseFromString(text, 'text/html');
               var newMain = doc.querySelector('main.main');
               var hasDashNav = !!(newMain && (newMain.querySelector('.sg-mob-dash-nav') || newMain.querySelector('.sidebar-nav')));
               if (!newMain || !hasDashNav) {
                  throw new Error('Unexpected dashboard response');
               }
               var payload = {
                  html: newMain.innerHTML,
                  title: doc.title || document.title,
                  finalUrl: res.url || url
               };
               window.__sgDashTabCache.set(pathKey, { ts: Date.now(), data: payload });
               return payload;
            });
         }).finally(function () {
            inFlight.delete(pathKey);
         });

         inFlight.set(pathKey, reqPromise);
         return reqPromise;
      }

      function executeInlineScripts(container) {
         var scripts = Array.prototype.slice.call(container.querySelectorAll('script'));
         scripts.forEach(function (oldScript) {
            if (oldScript.src || oldScript.hasAttribute('data-sg-pjax-script')) {
               return;
            }
            var code = oldScript.textContent || '';
            if (!code.trim()) return;
            var newScript = document.createElement('script');
            if (oldScript.type) newScript.type = oldScript.type;
            newScript.textContent = code;
            oldScript.parentNode.replaceChild(newScript, oldScript);
         });
      }

      function navigateToTab(url, pushHistory) {
         var targetUrl = new URL(url, window.location.origin).href;
         var targetFull = new URL(targetUrl).pathname + new URL(targetUrl).search;
         var currentFull = window.location.pathname + window.location.search;

         if (pushHistory && targetFull === currentFull) {
            return;
         }

         var mainEl = document.querySelector('main.main');
         if (!mainEl) {
            window.location.href = targetUrl;
            return;
         }

         var navToken = ++activeNavToken;
         var pathKey = normalizePath(targetUrl);
         var cached = pathKey ? window.__sgDashTabCache.get(pathKey) : null;
         var isFreshCached = !!(cached && (Date.now() - cached.ts) < CACHE_TTL_MS);

         var mobNavBefore = document.querySelector('.sg-mob-dash-nav');
         var savedScrollLeft = mobNavBefore ? mobNavBefore.scrollLeft : 0;

         highlightActiveTabs(targetUrl);

         if (!isFreshCached) {
            startProgress();
            mainEl.classList.add('sg-dash-loading');
         }

         fetchTabHtml(targetUrl, true).then(function (payload) {
            if (navToken !== activeNavToken) return;

            cleanupOpenModals();
            mainEl.classList.remove('sg-dash-loading');
            mainEl.innerHTML = payload.html;
            document.title = payload.title;

            var mobNavAfter = mainEl.querySelector('.sg-mob-dash-nav');
            if (mobNavAfter) {
               mobNavAfter.scrollLeft = savedScrollLeft;
            }

            if (pushHistory) {
               history.pushState({ sgDashUrl: targetUrl }, payload.title, targetUrl);
            }

            executeInlineScripts(mainEl);
            centerActivePill(true);
            syncTawkVisibility(targetUrl);

            if (!isFreshCached) {
               finishProgress();
            }
         }).catch(function () {
            if (navToken !== activeNavToken) return;
            window.location.href = targetUrl;
         });
      }

      function isEligibleTabLink(anchor) {
         if (!anchor || anchor.target === '_blank' || anchor.hasAttribute('download')) {
            return false;
         }
         var href = anchor.getAttribute('href') || '';
         if (!href || href.charAt(0) === '#' || href.indexOf('javascript:') === 0) {
            return false;
         }
         if (anchor.hasAttribute('data-sg-dash-tab')) {
            return true;
         }
         if (anchor.closest('main.main')) {
            var p = normalizePath(anchor.href);
            return !!(p && ALLOWED_PATHS.has(p));
         }
         return false;
      }

      // Intercept clicks on dashboard tabs and dashboard quick-action tab links
      document.addEventListener('click', function (e) {
         if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
            return;
         }
         var anchor = e.target.closest('a[href]');
         if (!isEligibleTabLink(anchor)) return;

         e.preventDefault();
         navigateToTab(anchor.href, true);
      });

      // Warm cache on hover/touch
      function handlePrefetchEvent(e) {
         var anchor = e.target.closest('a[data-sg-dash-tab]');
         if (!anchor) return;
         var p = normalizePath(anchor.href);
         if (!p || p === normalizePath(window.location.href)) return;
         fetchTabHtml(anchor.href, true).catch(function () {});
      }
      document.addEventListener('pointerenter', handlePrefetchEvent, true);
      document.addEventListener('touchstart', handlePrefetchEvent, { capture: true, passive: true });

      // Invalidate cached dashboard tabs whenever any dashboard form submits
      document.addEventListener('submit', function (e) {
         if (e.target && e.target.closest('main.main')) {
            window.__sgDashTabCache.clear();
         }
      }, true);

      // Handle browser Back / Forward smoothly
      window.addEventListener('popstate', function () {
         var currentPath = normalizePath(window.location.href);
         if (currentPath && ALLOWED_PATHS.has(currentPath)) {
            navigateToTab(window.location.href, false);
         }
      });

      // Idle prefetch sibling dashboard tabs for instant switching
      function startIdlePrefetch() {
         if (window.location.pathname && ALLOWED_PATHS.has(normalizePath(window.location.href))) {
            try {
               history.replaceState({ sgDashUrl: window.location.href }, document.title, window.location.href);
            } catch (e) {}
         }

         var currentPath = normalizePath(window.location.href);
         var queue = TAB_URLS.filter(function (u) { return normalizePath(u) !== currentPath; });
         var idx = 0;

         function runBatch() {
            var batch = queue.slice(idx, idx + 2);
            idx += 2;
            if (!batch.length) return;
            Promise.all(batch.map(function (u) {
               return fetchTabHtml(u, true).catch(function () {});
            })).then(function () {
               if (idx < queue.length) {
                  setTimeout(runBatch, 180);
               }
            });
         }

         setTimeout(runBatch, 400);
      }

      if (document.readyState === 'loading') {
         document.addEventListener('DOMContentLoaded', function () {
            centerActivePill(false);
            startIdlePrefetch();
         });
      } else {
         centerActivePill(false);
         startIdlePrefetch();
      }
   })();
</script>