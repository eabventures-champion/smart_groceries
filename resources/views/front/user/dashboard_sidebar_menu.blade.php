@php
$route = Route::current()->getName();
$userId = Auth::id();
$user = Auth::user();
$ordersCount = \App\Models\Order::where('user_id', $userId)->count();
$returnOrdersCount = \App\Models\Order::where('user_id', $userId)->where('return_order', '>', 0)->count();
@endphp

{{-- Mobile Horizontal Dashboard Navigation --}}
<div class="col-12 d-block d-lg-none mb-3">
   <nav class="sg-mob-dash-nav" aria-label="Account navigation">
      <a class="sg-mob-dash-pill {{ ($route == 'dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
         <i class="fi fi-ss-home"></i>
         <span>Dashboard</span>
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.order.page') ? 'is-active' : '' }}" href="{{ route('user.order.page') }}">
         <i class="fi fi-rs-order-history"></i>
         <span>Orders</span>
         @if($ordersCount > 0)
            <span class="sg-mob-dash-badge">{{ $ordersCount }}</span>
         @endif
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.bookings') ? 'is-active' : '' }}" href="{{ route('user.bookings') }}">
         <i class="fi fi-rs-calendar"></i>
         <span>Bookings</span>
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'return.order.page') ? 'is-active' : '' }}" href="{{ route('return.order.page') }}">
         <i class="fi fi-rr-truck-arrow-left"></i>
         <span>Returns</span>
         @if($returnOrdersCount > 0)
            <span class="sg-mob-dash-badge is-danger">{{ $returnOrdersCount }}</span>
         @endif
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.track.order') ? 'is-active' : '' }}" href="{{ route('user.track.order') }}">
         <i class="fi fi-rs-map-location-track"></i>
         <span>Track Order</span>
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.complaints') ? 'is-active' : '' }}" href="{{ route('user.complaints') }}">
         <i class="fi fi-rs-document-signed"></i>
         <span>Complaints</span>
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.account.page') ? 'is-active' : '' }}" href="{{ route('user.account.page') }}">
         <i class="fi-rs-user"></i>
         <span>Account</span>
      </a>
      <a class="sg-mob-dash-pill {{ ($route == 'user.change.password') ? 'is-active' : '' }}" href="{{ route('user.change.password') }}">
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
         <a class="sidebar-nav-item {{ ($route == 'dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <span class="sidebar-nav-icon"><i class="fi fi-ss-home"></i></span>
            <span class="sidebar-nav-text">Dashboard</span>
         </a>
         <a class="sidebar-nav-item {{ ($route == 'user.order.page') ? 'active' : '' }}" href="{{ route('user.order.page') }}">
            <span class="sidebar-nav-icon"><i class="fi fi-rs-order-history"></i></span>
            <span class="sidebar-nav-text">Orders</span>
            <span class="sidebar-badge bg-success-subtle text-success">{{ $ordersCount }}</span>
         </a>
         <a class="sidebar-nav-item {{ ($route == 'user.bookings') ? 'active' : '' }}" href="{{ route('user.bookings') }}">
            <span class="sidebar-nav-icon"><i class="fi fi-rs-calendar"></i></span>
            <span class="sidebar-nav-text">Expert Bookings</span>
         </a>
         <a class="sidebar-nav-item {{ ($route == 'return.order.page') ? 'active' : '' }}" href="{{ route('return.order.page') }}">
            <span class="sidebar-nav-icon"><i class="fi fi-rr-truck-arrow-left"></i></span>
            <span class="sidebar-nav-text">Return Orders</span>
            @if($returnOrdersCount > 0)
               <span class="sidebar-badge bg-danger-subtle text-danger">{{ $returnOrdersCount }}</span>
            @endif
         </a>
         <a class="sidebar-nav-item {{ ($route == 'user.track.order') ? 'active' : '' }}" href="{{ route('user.track.order') }}">
            <span class="sidebar-nav-icon"><i class="fi fi-rs-map-location-track"></i></span>
            <span class="sidebar-nav-text">Track Order</span>
         </a>
         <a class="sidebar-nav-item {{ ($route == 'user.complaints') ? 'active' : '' }}" href="{{ route('user.complaints') }}">
            <span class="sidebar-nav-icon"><i class="fi fi-rs-document-signed"></i></span>
            <span class="sidebar-nav-text">Complaints & Suggestions</span>
         </a>

         <div class="sidebar-nav-divider"></div>

         <a class="sidebar-nav-item {{ ($route == 'user.account.page') ? 'active' : '' }}" href="{{ route('user.account.page') }}">
            <span class="sidebar-nav-icon"><i class="fi-rs-user"></i></span>
            <span class="sidebar-nav-text">Account Details</span>
         </a>
         <a class="sidebar-nav-item {{ ($route == 'user.change.password') ? 'active' : '' }}" href="{{ route('user.change.password') }}">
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
</style>

<script>
   document.addEventListener('DOMContentLoaded', function () {
      var activePill = document.querySelector('.sg-mob-dash-pill.is-active');
      if (activePill && activePill.scrollIntoView) {
         activePill.scrollIntoView({ behavior: 'auto', inline: 'center', block: 'nearest' });
      }
   });
</script>