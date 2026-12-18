@extends('back.admin.master')
@section('content')
<style>
    @keyframes pulse-alarming {
        0% {
            box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7);
            transform: scale(1);
        }
        50% {
            box-shadow: 0 0 0 15px rgba(245, 158, 11, 0);
            transform: scale(1.03);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(245, 158, 11, 0);
            transform: scale(1);
        }
    }
    .alarming-card {
        animation: pulse-alarming 1.6s infinite ease-in-out;
        border: 2px solid #ffffff !important;
    }
    @keyframes pulse-alarming-danger {
        0% {
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
            transform: scale(1);
        }
        50% {
            box-shadow: 0 0 0 15px rgba(239, 68, 68, 0);
            transform: scale(1.03);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
            transform: scale(1);
        }
    }
    .alarming-card-danger {
        animation: pulse-alarming-danger 1.6s infinite ease-in-out;
        border: 2px solid #ffffff !important;
    }
    @media (min-width: 1200px) {
        .row-cols-xl-5 > * {
            flex: 0 0 auto;
            width: 20%;
        }
    }
    .clickable-sales-card {
        cursor: pointer;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        position: relative;
    }
    .clickable-sales-card:hover {
        transform: translateY(-4px) scale(1.015);
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.2) !important;
    }
    .clickable-sales-card .click-badge {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.3px;
        background: rgba(255, 255, 255, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(4px);
        color: #fff;
        padding: 3px 8px;
        border-radius: 20px;
        transition: background 0.2s;
    }
    .clickable-sales-card:hover .click-badge {
        background: #ffffff;
        color: #111827;
    }
    .current-month-highlight {
        border: 2px solid #f97316 !important;
        background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%) !important;
        box-shadow: 0 4px 18px rgba(249, 115, 22, 0.22) !important;
        position: relative;
    }
    .current-year-highlight {
        border: 2px solid #10b981 !important;
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%) !important;
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.22) !important;
        position: relative;
    }
    .year-card-selectable {
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }
    .year-card-selectable:hover {
        transform: translateY(-3px);
        border-color: #0d6efd !important;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12) !important;
    }
    .month-stat-card {
        border-radius: 12px;
        transition: all 0.2s ease-in-out;
    }
    .month-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(0,0,0,0.08);
    }
</style>

@php
    $date = date('d F Y');
    $today = App\Models\Order::where('order_date', $date)->sum('amount');

    $currentMonthName = date('F');
    $currentYear = date('Y');

    $month = App\Models\Order::where('order_month', $currentMonthName)->where('order_year', $currentYear)->sum('amount');
    if ($month == 0) {
        $fallbackMonth = App\Models\Order::where('order_month', $currentMonthName)->sum('amount');
        if ($fallbackMonth > 0) {
            $month = $fallbackMonth;
        }
    }

    $year = App\Models\Order::where('order_year', $currentYear)->sum('amount');

    $allMonthsList = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
    ];

    $currentYearOrders = App\Models\Order::select('id', 'invoice_no', 'order_date', 'order_month', 'name', 'phone', 'amount', 'status')
        ->where('order_year', $currentYear)
        ->orderBy('id', 'desc')
        ->get();
    $currentYearOrdersCount = $currentYearOrders->count();
    $currentYearSalesTotal = (float) $currentYearOrders->sum('amount');

    $currentYearMonthlyData = [];
    $currentYearMonthlyOrdersGrouped = [];
    $maxMonthSalesInYear = 0;
    foreach ($allMonthsList as $mName) {
        $mOrders = $currentYearOrders->where('order_month', $mName);
        $mSales = (float) $mOrders->sum('amount');
        if ($mSales > $maxMonthSalesInYear) {
            $maxMonthSalesInYear = $mSales;
        }
        $currentYearMonthlyData[$mName] = [
            'sales' => $mSales,
            'count' => $mOrders->count(),
            'is_current' => ($mName === $currentMonthName),
        ];

        $orderRecords = [];
        foreach ($mOrders as $ord) {
            $orderRecords[] = [
                'id' => $ord->id,
                'invoice_no' => $ord->invoice_no,
                'order_date' => $ord->order_date,
                'customer_name' => $ord->name ?? 'N/A',
                'customer_phone' => $ord->phone ?? 'N/A',
                'amount' => number_format((float)$ord->amount, 2),
                'status' => $ord->status,
                'details_url' => route('admin.order.details', $ord->id),
                'invoice_url' => route('admin.invoice.download', $ord->id),
            ];
        }
        $currentYearMonthlyOrdersGrouped[$mName] = $orderRecords;
    }

    $availableYears = App\Models\Order::select('order_year', \Illuminate\Support\Facades\DB::raw('SUM(amount) as total_sales'), \Illuminate\Support\Facades\DB::raw('COUNT(*) as total_orders'))
        ->groupBy('order_year')
        ->orderBy('order_year', 'desc')
        ->get();

    if (!$availableYears->contains('order_year', $currentYear)) {
        $availableYears->prepend((object)[
            'order_year' => $currentYear,
            'total_sales' => $year,
            'total_orders' => $currentYearOrdersCount,
        ]);
    }

    $orderStats = \Illuminate\Support\Facades\DB::table('orders')
        ->selectRaw("
            COUNT(*) as total_orders,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
            SUM(CASE WHEN status = 'queued' THEN 1 ELSE 0 END) as queued_count,
            SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered_count
        ")
        ->first();

    $pending_count = (int) ($orderStats->pending_count ?? 0);
    $queued_count = (int) ($orderStats->queued_count ?? 0);
    $total_orders_count = (int) ($orderStats->total_orders ?? 0);
    $total_delivered_count = (int) ($orderStats->delivered_count ?? 0);

    $userStats = \Illuminate\Support\Facades\DB::table('users')
        ->selectRaw("
            SUM(CASE WHEN status = 'active' AND role = 'vendor' THEN 1 ELSE 0 END) as vendor_count,
            SUM(CASE WHEN status = 'active' AND role = 'user' THEN 1 ELSE 0 END) as customer_count,
            SUM(CASE WHEN status_identity = 'partner' THEN 1 ELSE 0 END) as partner_count
        ")
        ->first();

    $vendor_count = (int) ($userStats->vendor_count ?? 0);
    $customer_count = (int) ($userStats->customer_count ?? 0);
    $partner_count = (int) ($userStats->partner_count ?? 0);

    $total_experts_count = App\Models\Expert::count();
    $pending_payouts_count = App\Models\AffiliatePayout::where('status', 'pending')->count();
    $pending_complaints_count = App\Models\Complaint::where('status', 'pending')->count();
    $pending_item_requests_count = \App\Models\ItemRequest::where('status', 'submitted')->count();
    $latest_submitted_request = \App\Models\ItemRequest::where('status', 'submitted')->latest()->first();
@endphp

<!--start page wrapper -->
<div class="page-content">
   @if($pending_item_requests_count > 0)
   <style>
       @keyframes alarm-ring {
           0% { transform: rotate(0deg) scale(1); }
           10% { transform: rotate(15deg) scale(1.15); }
           20% { transform: rotate(-15deg) scale(1.15); }
           30% { transform: rotate(12deg) scale(1.15); }
           40% { transform: rotate(-12deg) scale(1.15); }
           50% { transform: rotate(0deg) scale(1); }
           100% { transform: rotate(0deg) scale(1); }
       }
       @keyframes alarm-glow {
           0% { box-shadow: 0 0 12px rgba(220, 38, 38, 0.7), 0 0 25px rgba(239, 68, 68, 0.4); transform: scale(1); }
           50% { box-shadow: 0 0 30px rgba(220, 38, 38, 1), 0 0 45px rgba(239, 68, 68, 0.8); transform: scale(1.01); }
           100% { box-shadow: 0 0 12px rgba(220, 38, 38, 0.7), 0 0 25px rgba(239, 68, 68, 0.4); transform: scale(1); }
       }
       .animated-alarm-banner {
           animation: alarm-glow 1.4s infinite ease-in-out;
           background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%) !important;
           border: 2px solid #f87171 !important;
       }
       .animated-alarm-bell {
           display: inline-block;
           animation: alarm-ring 1.1s infinite ease-in-out;
       }
   </style>

   <div class="alert animated-alarm-banner text-white border-0 alert-dismissible fade show py-3 mb-4" style="border-radius: 12px;">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 text-white">
         <div class="d-flex align-items-center">
            <div class="font-35 text-white me-3" style="font-size: 34px; line-height: 1;">
               <span class="animated-alarm-bell">🚨</span>
            </div>
            <div>
               <h5 class="mb-1 text-white fw-bold" style="font-size: 16px; letter-spacing: 0.3px;">
                  SG PANEL ALARM: {{ $pending_item_requests_count }} New Custom Item {{ Str::plural('Request', $pending_item_requests_count) }} Submitted!
               </h5>
               <div class="text-white" style="font-size: 13.5px; opacity: 0.95;">
                  @if($latest_submitted_request)
                     <strong>{{ $latest_submitted_request->user ? $latest_submitted_request->user->name : 'Guest User' }}</strong> requested:
                     <span class="badge bg-warning text-dark px-2 py-1 mx-1" style="font-size: 12px; font-weight: 700;">
                        {{ $latest_submitted_request->product_name }} (Qty: {{ $latest_submitted_request->quantity }})
                     </span>
                     @if($latest_submitted_request->special_note)
                        <em>"{{ Str::limit($latest_submitted_request->special_note, 60) }}"</em>
                     @endif
                  @else
                     Users have requested items from the Floating SG Panel that need sourcing or response.
                  @endif
               </div>
            </div>
         </div>
         <div>
            <a href="{{ route('admin.lifestyle.requests') }}" class="btn btn-light btn-sm font-weight-bold px-3 py-2 text-danger fw-bold" style="border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); font-size: 13px;">
               <i class="fa fa-bell me-1"></i> Respond to Request Now →
            </a>
         </div>
      </div>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
   </div>
   @endif
   @if($pending_complaints_count > 0)
   <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-3 mb-4" style="border-radius: 12px; box-shadow: 0 4px 12px rgba(220, 53, 69, 0.15);">
      <div class="d-flex align-items-center text-white">
         <div class="font-35 text-white" style="font-size: 28px; line-height: 1;"><i class='bx bx-message-rounded-error me-2' style='color: #ffffff;'></i></div>
         <div class="ms-2">
            <h6 class="mb-1 text-white" style="font-weight: 700; font-size: 15px;">New Feedback: You have {{ $pending_complaints_count }} Pending {{ Str::plural('Complaint/Suggestion', $pending_complaints_count) }}</h6>
            <div class="text-white" style="font-size: 13px; font-weight: 500; opacity: 0.9;">
               Users have submitted new complaints or suggestions that require review.
               <a href="{{ route('admin.complaints') }}" class="text-white alert-link text-decoration-underline" style="font-weight: 700; margin-left: 5px;">View and respond to submissions here →</a>
            </div>
         </div>
      </div>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
   </div>
   @endif

   @if($queued_count > 0)
   <div class="alert alert-warning border-0 bg-warning alert-dismissible fade show py-3 mb-4" style="border-radius: 12px; box-shadow: 0 4px 12px rgba(217, 119, 6, 0.15);">
      <div class="d-flex align-items-center">
         <div class="font-35 text-dark" style="font-size: 28px; line-height: 1;"><i class='bx bx-time-five me-2' style='color: #d97706;'></i></div>
         <div class="ms-2">
            <h6 class="mb-1 text-dark" style="font-weight: 700; font-size: 15px;">Reminder: You have {{ $queued_count }} Queued {{ Str::plural('Order', $queued_count) }}</h6>
            <div class="text-dark" style="font-size: 13px; font-weight: 500; opacity: 0.9;">
               These orders were placed past the {{ \App\Models\SiteSetting::getCutoffTimeFormatted() }} cutoff time on delivery days (or on non-delivery days) and are scheduled for the next delivery day.
               <a href="{{ route('admin.queued.order') }}" class="text-dark alert-link text-decoration-underline" style="font-weight: 700; margin-left: 5px;">View and manage queued orders here →</a>
            </div>
         </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
   </div>
   @endif

   @if($pending_count > 0)
   <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-3 mb-4" style="border-radius: 12px; box-shadow: 0 4px 12px rgba(220, 53, 69, 0.15);">
      <div class="d-flex align-items-center text-white">
         <div class="font-35 text-white" style="font-size: 28px; line-height: 1;"><i class='bx bx-envelope me-2' style='color: #ffffff;'></i></div>
         <div class="ms-2">
            <h6 class="mb-1 text-white" style="font-weight: 700; font-size: 15px;">Reminder: You have {{ $pending_count }} Pending {{ Str::plural('Order', $pending_count) }}</h6>
            <div class="text-white" style="font-size: 13px; font-weight: 500; opacity: 0.9;">
               These orders were placed before the {{ \App\Models\SiteSetting::getCutoffTimeFormatted() }} cutoff time on delivery days and require confirmation.
               <a href="{{ route('pending.order') }}" class="text-white alert-link text-decoration-underline" style="font-weight: 700; margin-left: 5px;">View and manage pending orders here →</a>
            </div>
         </div>
      </div>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
   </div>
   @endif

   @if($pending_payouts_count > 0)
   <div class="alert alert-info border-0 bg-info alert-dismissible fade show py-3 mb-4" style="border-radius: 12px; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);">
      <div class="d-flex align-items-center">
         <div class="font-35 text-dark" style="font-size: 28px; line-height: 1;"><i class='bx bx-wallet me-2' style='color: #0d6efd;'></i></div>
         <div class="ms-2">
            <h6 class="mb-1 text-dark" style="font-weight: 700; font-size: 15px;">Affiliate Request: You have {{ $pending_payouts_count }} Pending Payout {{ Str::plural('Request', $pending_payouts_count) }}</h6>
            <div class="text-dark" style="font-size: 13px; font-weight: 500; opacity: 0.9;">
               Affiliate partners have requested to redraw their referral earnings balance.
               <a href="{{ route('admin.all.payouts') }}" class="text-dark alert-link text-decoration-underline" style="font-weight: 700; margin-left: 5px;">View and process payout requests here →</a>
            </div>
         </div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
   </div>
   @endif
   <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5">
      <div class="col" style="cursor: pointer;" onclick="window.location.href='{{ route('admin.queued.order') }}'">
         <div class="card radius-10 @if($queued_count > 0) alarming-card @endif" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none;">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">{{ $queued_count }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-time-five fs-3 text-white'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
               </div>
               <div class="d-flex align-items-center text-white">
                  <p class="mb-0">Queued Orders</p>
               </div>
            </div>
         </div>
      </div>
      <div class="col" style="cursor: pointer;" onclick="window.location.href='{{ route('pending.order') }}'">
         <div class="card radius-10 bg-gradient-ibiza @if($pending_count > 0) alarming-card-danger @endif">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">{{ $pending_count }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-envelope fs-3 text-white'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
               </div>
               <div class="d-flex align-items-center text-white">
                  <p class="mb-0">Pending Orders</p>
               </div>
            </div>
         </div>
      </div>
      <div class="col">
         <div class="card radius-10 bg-gradient-deepblue">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">Gh {{ number_format($today, 2) }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-cart fs-3 text-white'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
               </div>
               <div class="d-flex align-items-center text-white">
                  <p class="mb-0">Today's Sale</p>
                  {{-- <p class="mb-0 ms-auto">+4.2%<span><i class='bx bx-up-arrow-alt'></i></span></p> --}}
               </div>
            </div>
         </div>
      </div>
      <div class="col">
         <div class="card radius-10 bg-gradient-orange clickable-sales-card" data-bs-toggle="modal" data-bs-target="#monthlySalesModal" title="Click to view all monthly sales in {{ $currentYear }}">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">Gh {{ number_format($month, 2) }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-dollar fs-3 text-white'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: {{ $currentYearSalesTotal > 0 ? min(100, round(($month / $currentYearSalesTotal) * 100)) : 0 }}%"></div>
               </div>
               <div class="d-flex align-items-center text-white">
                  <p class="mb-0">Monthly Sale</p>
                  <span class="click-badge ms-auto"><i class='bx bx-bar-chart-alt-2 me-1'></i>All Months</span>
               </div>
            </div>
         </div>
      </div>
      <div class="col">
         <div class="card radius-10 bg-gradient-ohhappiness clickable-sales-card" data-bs-toggle="modal" data-bs-target="#yearlySalesModal" title="Click to view all years and monthly records">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">Gh {{ number_format($year, 2) }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-group fs-3 text-white'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: 100%"></div>
               </div>
               <div class="d-flex align-items-center text-white">
                  <p class="mb-0">Yearly Sale</p>
                  <span class="click-badge ms-auto"><i class='bx bx-calendar me-1'></i>All Years</span>
               </div>
            </div>
         </div>
      </div>
      {{-- <div class="col">
         <div class="card radius-10 bg-gradient-ibiza">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">{{ count($vendor) }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-envelope fs-3 text-white'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
               </div>
               <div class="d-flex align-items-center text-white">
                  <p class="mb-0">Total Vendor </p>
                  <p class="mb-0 ms-auto">+2.2%<span><i class='bx bx-up-arrow-alt'></i></span></p>
               </div>
            </div>
         </div>
      </div> --}}
      <div class="col">
         <div class="card radius-10 bg-gradient-cosmic">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">{{ $customer_count }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-group fs-3 text-white'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
               </div>
               <div class="d-flex align-items-center text-white">
                  <p class="mb-0">Total Users</p>
               </div>
            </div>
         </div>
      </div>
      <div class="col" style="cursor: pointer;" onclick="window.location.href='{{ route('all.users') }}'">
         <div class="card radius-10" style="background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%); border: none;">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">{{ $partner_count }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-user-check fs-3 text-white'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
               </div>
               <div class="d-flex align-items-center text-white">
                  <p class="mb-0">Total Partners</p>
               </div>
            </div>
         </div>
      </div>
      <div class="col" style="cursor: pointer;" onclick="window.location.href='{{ route('admin.lifestyle.requests') }}'">
         <div class="card radius-10 @if($pending_item_requests_count > 0) alarming-card-danger @endif" style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); border: none;">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">{{ $pending_item_requests_count }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-bell-plus fs-3 text-white @if($pending_item_requests_count > 0) animated-alarm-bell @endif'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: 100%"></div>
               </div>
               <div class="d-flex align-items-center text-white">
                  <p class="mb-0">Item Requests (SG Panel)</p>
               </div>
            </div>
         </div>
      </div>
      <div class="col">
         <div class="card radius-10 bg-gradient-burning">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">{{ $total_orders_count }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-shopping-bag fs-3 text-white'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
               </div>
               <div class="d-flex align-items-center text-white">
                  <p class="mb-0">Total Orders</p>
               </div>
            </div>
         </div>
      </div>
      <div class="col">
         <div class="card radius-10 bg-gradient-lush clickable-sales-card" id="totalDeliveredCard" data-bs-toggle="modal" data-bs-target="#deliveredOrdersModal" role="button" tabindex="0" title="Click to view all delivered orders and delivery details">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">{{ $total_delivered_count }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-check-circle fs-3 text-white'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
               </div>
               <div class="d-flex align-items-center text-white gap-1">
                  <p class="mb-0 text-nowrap">Total Delivered</p>
                  <span class="click-badge ms-auto text-nowrap"><i class='bx bx-show me-1'></i>View</span>
               </div>
            </div>
         </div>
      </div>
      <div class="col">
         <div class="card radius-10 bg-gradient-moonlit">
            <div class="card-body">
               <div class="d-flex align-items-center">
                  <h5 class="mb-0 text-white">{{ $total_experts_count }}</h5>
                  <div class="ms-auto">
                     <i class='bx bx-support fs-3 text-white'></i>
                  </div>
               </div>
               <div class="progress my-3 bg-light-transparent" style="height:3px;">
                  <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
               </div>
               <div class="d-flex align-items-center text-white">
                  <p class="mb-0">Total Experts</p>
               </div>
            </div>
         </div>
      </div>
   </div>

   @php
   // Query orders by institution (district)
   $institution_stats = App\Models\Order::select('district_id', DB::raw('count(id) as order_count'), DB::raw('sum(amount) as total_amount'))
       ->groupBy('district_id')
       ->with('district')
       ->get();

   $inst_labels = [];
   $inst_data = [];
   foreach ($institution_stats as $stat) {
       $inst_labels[] = $stat->district ? $stat->district->district_name : 'Direct/Other';
       $inst_data[] = $stat->order_count;
   }

    // Query top booked experts
    $expert_bookings = App\Models\ExpertBooking::select('expert_name', 'expert_category', DB::raw('count(id) as booking_count'))
        ->groupBy('expert_name', 'expert_category')
        ->orderBy('booking_count', 'desc')
        ->limit(5)
        ->get();

   // Query top customers by total amount spent and total order count
   $top_customers = App\Models\Order::select('user_id', DB::raw('count(id) as order_count'), DB::raw('sum(amount) as total_spent'))
       ->groupBy('user_id')
       ->orderBy('total_spent', 'desc')
       ->orderBy('order_count', 'desc')
       ->limit(5)
       ->with('user')
       ->get();

   // Recalculate customer tiers based on dynamic database recognition tiers
   if (\Illuminate\Support\Facades\Schema::hasTable('recognition_tiers')) {
       $tiers = App\Models\RecognitionTier::orderBy('min_spent', 'desc')->get();
   } else {
       $tiers = collect([
           (object)['name' => 'VIP Platinum', 'min_spent' => 500.00, 'discount_percent' => 20.00, 'badge_style' => 'warning'],
           (object)['name' => 'Gold Tier', 'min_spent' => 300.00, 'discount_percent' => 10.00, 'badge_style' => 'secondary'],
           (object)['name' => 'Silver Tier', 'min_spent' => 100.00, 'discount_percent' => 5.00, 'badge_style' => 'light'],
       ]);
   }

   foreach ($top_customers as $cust) {
       if ($cust->user) {
           $spent = (float)$cust->total_spent;
           $new_tier = 'Regular Customer';
           foreach ($tiers as $t) {
               if ($spent >= (float)$t->min_spent) {
                   $new_tier = $t->name;
                   break;
               }
           }

           if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'recognition_tier')) {
               if ($cust->user->recognition_tier !== $new_tier) {
                   $cust->user->recognition_tier = $new_tier;
                   $cust->user->save();
               }
           }
       }
   }
   @endphp

    <div class="row">
        <!-- Institution Orders Chart & Table -->
        <div class="col-12 col-lg-6 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div>
                            <h6 class="mb-0">Orders by Institution</h6>
                        </div>
                    </div>
                    <div class="chart-container" style="position: relative; height: 180px; margin-bottom: 20px;">
                        <canvas id="institutionOrdersChart"></canvas>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 table-sm" style="font-size: 12px;">
                            <thead class="table-light">
                                <tr>
                                    <th>Institution</th>
                                    <th>Total Orders</th>
                                    <th>Revenue Generated</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($institution_stats as $stat)
                                <tr>
                                    <td><strong>{{ $stat->district ? $stat->district->district_name : 'Direct/Other' }}</strong></td>
                                    <td>{{ $stat->order_count }} Orders</td>
                                    <td style="font-weight: 600; color: #2e8b5e;">Gh {{ number_format($stat->total_amount, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No institutional orders found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Booked Experts -->
        <div class="col-12 col-lg-6 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-body text-center d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center mb-3">
                            <div>
                                <h6 class="mb-0">Most Booked Experts</h6>
                            </div>
                        </div>
                        <ul class="list-group list-group-flush w-100">
                            @forelse($expert_bookings as $expert)
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent py-3">
                                <div>
                                    <i class="bx bx-support text-primary fs-4 me-2"></i>
                                    <strong>{{ $expert->expert_name }}</strong>
                                    <span class="badge text-primary ms-2" style="font-size: 10px; font-weight: 700; background-color: rgba(13, 110, 253, 0.08); border: 1px solid rgba(13, 110, 253, 0.15); padding: 4px 8px; border-radius: 6px;">{{ $expert->expert_category }}</span>
                                </div>
                                <span class="badge bg-gradient-deepblue text-white rounded-pill px-3 py-2" style="font-size: 11px;">{{ $expert->booking_count }} Bookings</span>
                            </li>
                            @empty
                            <li class="list-group-item text-muted bg-transparent">No bookings recorded yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Customers for Recognition & Discounts -->
    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex align-items-center mb-3">
                <div>
                    <h6 class="mb-0">Top Customers for Recognition & Discount Packages</h6>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Customer</th>
                            <th>Total Orders</th>
                            <th>Total Spent</th>
                            <th>Recognition Tier</th>
                            <th>Discount Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($top_customers as $key => $cust)
                            @if($cust->user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-center justify-content-center text-white" style="width: 35px; height: 35px; border-radius: 50%; font-weight: bold; background: #3bb77e;">
                                            {{ strtoupper(substr($cust->user->name, 0, 1)) }}
                                        </div>
                                        <div class="ms-2">
                                            <h6 class="mb-0" style="font-size: 13px;">
                                                <a href="{{ route('admin.client.detail', $cust->user->id) }}" class="text-primary fw-bold" style="text-decoration: none;">
                                                    {{ $cust->user->name }}
                                                </a>
                                            </h6>
                                            <p class="mb-0 text-muted" style="font-size: 11px;">{{ $cust->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span style="font-weight: 600;">{{ $cust->order_count }}</span> Orders</td>
                                <td style="font-weight: 600; color: #2e8b5e;">Gh {{ number_format($cust->total_spent, 2) }}</td>
                                <td>
                                    @php
                                        $userTierObj = null;
                                        $recTier = Schema::hasColumn('users', 'recognition_tier') ? ($cust->user->recognition_tier ?? null) : null;
                                        if (\Illuminate\Support\Facades\Schema::hasTable('recognition_tiers')) {
                                            $userTierObj = \App\Models\RecognitionTier::where('name', $recTier)->first();
                                        }
                                        $badgeStyle = $userTierObj ? $userTierObj->badge_style : 'light';
                                        $discountPct = $userTierObj ? $userTierObj->discount_percent : 0;
                                        $slugName = strtoupper(Str::slug($cust->user->name));
                                        $tierPrefix = $userTierObj ? strtoupper(Str::slug($userTierObj->name)) . '-' : 'REGULAR-';

                                        // Fallbacks if table/tier doesn't exist
                                        if (!$userTierObj && $recTier) {
                                            if ($recTier === 'VIP Platinum') { $badgeStyle = 'warning'; $discountPct = 20; $tierPrefix = 'VIP-PLATINUM-'; }
                                            elseif ($recTier === 'Gold Tier') { $badgeStyle = 'secondary'; $discountPct = 10; $tierPrefix = 'GOLD-TIER-'; }
                                            elseif ($recTier === 'Silver Tier') { $badgeStyle = 'light'; $discountPct = 5; $tierPrefix = 'SILVER-TIER-'; }
                                        }
                                    @endphp
                                    <span class="badge 
                                        @if($badgeStyle === 'warning') bg-warning text-dark
                                        @elseif($badgeStyle === 'secondary') bg-secondary text-white
                                        @elseif($badgeStyle === 'light') bg-light text-dark border
                                        @elseif($badgeStyle === 'success') bg-success text-white
                                        @elseif($badgeStyle === 'danger') bg-danger text-white
                                        @else bg-primary text-white
                                        @endif">
                                        <i class="bx 
                                            @if($badgeStyle === 'warning') bxs-crown
                                            @elseif($badgeStyle === 'secondary') bxs-medal
                                            @elseif($badgeStyle === 'light') bx-award
                                            @elseif($badgeStyle === 'success') bx-check-shield
                                            @elseif($badgeStyle === 'danger') bx-star
                                            @else bx-medal
                                            @endif me-1"></i>{{ $cust->user->recognition_tier ?? 'Regular' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('add.coupon') }}?code={{ $tierPrefix }}{{ $slugName }}&discount={{ $discountPct }}&user_id={{ $cust->user->id }}" 
                                       class="btn btn-sm text-white" 
                                       style="background: #3bb77e; font-size: 11px; padding: 5px 10px; font-weight: 700; border-radius: 8px;">
                                        <i class="bx bx-check-circle me-1"></i>Approve & Set Discount
                                    </a></td>
                            </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No order data available yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top Affiliate Partners -->
    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex align-items-center mb-3">
                <div>
                    <h6 class="mb-0">Top Affiliate Partners</h6>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Affiliate</th>
                            <th>Referral Code</th>
                            <th>Total Referrals</th>
                            <th>Total Commission Earned</th>
                            <th>Current Balance</th>
                            <th>Profile</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(App\Models\User::where('role', 'user')->whereNotNull('referral_code')->get()->map(function($user) {
                            $user->active_referrals = App\Models\User::where('referred_by', $user->id)->where('status', 'active')->count();
                            $user->total_referrals = App\Models\User::where('referred_by', $user->id)->count();
                            $user->total_earned = $user->getAffiliateTotalEarned();
                            $user->displayed_balance = $user->getAffiliateCurrentBalance();
                            $user->referrals_count = $user->active_referrals;
                            return $user;
                        })->sortByDesc('referrals_count')->take(5) as $affiliate)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="d-flex align-items-center justify-content-center text-white" style="width: 35px; height: 35px; border-radius: 50%; font-weight: bold; background: #7B2828;">
                                        {{ strtoupper(substr($affiliate->name, 0, 1)) }}
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="mb-0" style="font-size: 13px;">{{ $affiliate->name }}</h6>
                                        <p class="mb-0 text-muted" style="font-size: 11px;">{{ $affiliate->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td><code style="font-size: 12px; font-weight: bold; color: #7B2828;">{{ $affiliate->referral_code }}</code></td>
                            <td><span class="badge bg-info text-dark" style="font-size: 11px; font-weight: 600;">{{ $affiliate->active_referrals }}/{{ $affiliate->total_referrals }} referrals</span></td>
                            <td style="font-weight: 600; color: #2e8b5e;">Gh {{ number_format($affiliate->total_earned, 2) }}</td>
                            <td style="font-weight: 600; color: #7B2828;">Gh {{ number_format($affiliate->displayed_balance ?? 0, 2) }}</td>
                            <td>
                                <a href="{{ route('admin.client.detail', $affiliate->id) }}" class="btn btn-sm text-white" style="background-color: #3bb77e; border-color: #3bb77e; border-radius: 6px; font-size: 11px; padding: 4px 8px;">
                                    View Details
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                           <td colspan="6" class="text-center text-muted">No affiliate data available yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ChartJS Initialization Script -->
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        var ctx = document.getElementById('institutionOrdersChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($inst_labels) !!},
                datasets: [{
                    label: 'Orders',
                    data: {!! json_encode($inst_data) !!},
                    backgroundColor: 'rgba(59, 183, 126, 0.75)',
                    borderColor: 'rgba(59, 183, 126, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                maintainAspectRatio: false,
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            stepSize: 1
                        }
                    }],
                    xAxes: [{
                        gridLines: {
                            display: false
                        }
                    }]
                }
            }
        });
    });
    </script>

   @php
   $orders = App\Models\Order::whereIn('status', ['pending', 'queued'])->orderBy('id','DESC')->limit(10)->get();
   @endphp

   <div class="card radius-10">
      <div class="card-body">
         <div class="d-flex align-items-center">
            <div>
               <h5 class="mb-0">Recent Pending & Queued Orders Summary</h5>
            </div>
            <div class="font-22 ms-auto"><i class="bx bx-dots-horizontal-rounded"></i>
            </div>
         </div>
         <hr>
         <div class="table-responsive">
            <table class="table align-middle mb-0">
               <thead class="table-light">
                  <tr>
                     <th>S/N</th>
                     <th>Date</th>
                     <th>Invoice</th>
                     <th>Amount</th>
                     {{-- <th>Payment</th> --}}
                     <th>Status</th>
                     <th>Time</th>
                  </tr>
               </thead>
               <tbody>
                  @foreach($orders as $key => $order)
                  <tr>
                     <td>{{ $key+1 }}</td>
                     <td>{{ $order->order_date }}</td>
                     <td>{{ $order->invoice_no }}</td>
                     <td>Gh {{ number_format($order->amount, 2) }}</td>
                     {{-- <td>{{ $order->payment_method }}</td> --}}
                     <td>
                        @if($order->status == 'queued')
                        <div class="badge rounded-pill bg-light-danger text-danger w-100"> 
                           Queued
                        </div>
                        @else
                        <div class="badge rounded-pill bg-light-primary text-primary w-100"> 
                           {{ $order->status  }}
                        </div>
                        @endif
                     </td>
                     <td>{{ ($order->created_at)->diffForHumans() }}</td>
                  </tr>
                  @endforeach
               </tbody>
            </table>
         </div>
      </div>
   </div>
 </div>
 <!--end page wrapper -->

 <!-- ============================================================== -->
 <!-- MODAL 1: MONTHLY SALES BREAKDOWN (CURRENT YEAR)                -->
 <!-- ============================================================== -->
 <div class="modal fade" id="monthlySalesModal" tabindex="-1" aria-labelledby="monthlySalesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
       <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.15);">
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; background: #ffffff; border-radius: 16px 16px 0 0; padding: 18px 24px;">
             <div class="d-flex align-items-center">
                <div class="p-2 rounded-circle me-3" style="background: rgba(249, 115, 22, 0.12); color: #ea580c;">
                   <i class="bx bx-calendar-star fs-3"></i>
                </div>
                <div>
                   <h5 class="modal-title fw-bold text-dark mb-0" id="monthlySalesModalLabel">Monthly Sales Breakdown — {{ $currentYear }}</h5>
                   <p class="text-muted mb-0 font-13">All 12 monthly sales in {{ $currentYear }}, with focus on current month ({{ $currentMonthName }})</p>
                </div>
             </div>
             <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body" style="padding: 24px; background: #fafafa;">
             <!-- Current Month Spotlight Card -->
             <div class="current-month-highlight p-3 mb-4 rounded-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                   <div class="d-flex align-items-center">
                      <div class="me-3 p-3 rounded-circle bg-warning text-dark font-24 shadow-sm" style="width: 54px; height: 54px; display: flex; align-items: center; justify-content: center;">
                         <i class="bx bxs-star"></i>
                      </div>
                      <div>
                         <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-warning text-dark font-11 fw-bold text-uppercase px-2 py-1"><i class="bx bxs-star me-1"></i>Current Month</span>
                            <span class="text-muted font-13 fw-semibold">Year {{ $currentYear }}</span>
                         </div>
                         <h4 class="fw-bold text-dark mb-0">{{ $currentMonthName }} {{ $currentYear }} Sales</h4>
                      </div>
                   </div>

                   <div class="text-end">
                      <div class="font-12 text-muted text-uppercase fw-bold">Current Month Total</div>
                      <h3 class="fw-bold text-dark mb-0">Gh {{ number_format($currentYearMonthlyData[$currentMonthName]['sales'], 2) }}</h3>
                      <div class="font-12 text-muted mt-1">
                         <span class="badge bg-light text-dark border me-1">{{ $currentYearMonthlyData[$currentMonthName]['count'] }} Orders</span>
                         <span>{{ $currentYearSalesTotal > 0 ? number_format(($currentYearMonthlyData[$currentMonthName]['sales'] / $currentYearSalesTotal) * 100, 1) : 0 }}% of {{ $currentYear }} Sales</span>
                      </div>
                   </div>
                </div>

                <hr class="my-3" style="opacity: 0.15;">

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                   <div class="font-13 text-secondary">
                      Showing sales records for current ongoing month. Click below to inspect individual orders.
                   </div>
                   <div class="d-flex gap-2">
                      @if($currentYearMonthlyData[$currentMonthName]['count'] > 0)
                      <button type="button" class="btn btn-sm btn-dark rounded-pill px-3" onclick="toggleMonthlyOrderDetails('{{ $currentMonthName }}')">
                         <i class="bx bx-list-ul me-1"></i>Inspect {{ $currentMonthName }} Orders ({{ $currentYearMonthlyData[$currentMonthName]['count'] }})
                      </button>
                      @endif
                      <a href="{{ route('search-by-month', ['month' => $currentMonthName, 'year_name' => $currentYear]) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                         <i class="bx bx-export me-1"></i>Open Full Report Page
                      </a>
                   </div>
                </div>
             </div>

             <!-- Year Stats Summary Row -->
             <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
                <div class="col">
                   <div class="card border shadow-none mb-0 rounded-3 bg-white">
                      <div class="card-body p-3 d-flex align-items-center">
                         <div class="p-2 rounded-3 bg-light-primary text-primary me-3 font-22">
                            <i class="bx bx-wallet"></i>
                         </div>
                         <div>
                            <div class="text-muted font-12 text-uppercase fw-semibold">{{ $currentYear }} Total Sales</div>
                            <h5 class="fw-bold text-dark mb-0">Gh {{ number_format($currentYearSalesTotal, 2) }}</h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="card border shadow-none mb-0 rounded-3 bg-white">
                      <div class="card-body p-3 d-flex align-items-center">
                         <div class="p-2 rounded-3 bg-light-success text-success me-3 font-22">
                            <i class="bx bx-shopping-bag"></i>
                         </div>
                         <div>
                            <div class="text-muted font-12 text-uppercase fw-semibold">{{ $currentYear }} Total Orders</div>
                            <h5 class="fw-bold text-dark mb-0">{{ $currentYearOrdersCount }} Orders</h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="card border shadow-none mb-0 rounded-3 bg-white">
                      <div class="card-body p-3 d-flex align-items-center">
                         <div class="p-2 rounded-3 bg-light-info text-info me-3 font-22">
                            <i class="bx bx-calendar-check"></i>
                         </div>
                         <div>
                            <div class="text-muted font-12 text-uppercase fw-semibold">Active Sales Months</div>
                            <h5 class="fw-bold text-dark mb-0">{{ count(array_filter($currentYearMonthlyData, fn($d) => $d['count'] > 0)) }} / 12 Months</h5>
                         </div>
                      </div>
                   </div>
                </div>
             </div>

             <!-- All 12 Months Grid -->
             <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="fw-bold text-dark mb-0"><i class="bx bx-grid-alt me-1 text-primary"></i> All Months of {{ $currentYear }}</h6>
                <span class="text-muted font-12">Click "View Orders" on any month to inspect details</span>
             </div>

             <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3 mb-4">
                @foreach($allMonthsList as $mName)
                   @php
                      $mData = $currentYearMonthlyData[$mName];
                      $isCurrent = $mData['is_current'];
                      $hasOrders = $mData['count'] > 0;
                      $pctOfMax = $maxMonthSalesInYear > 0 ? round(($mData['sales'] / $maxMonthSalesInYear) * 100) : 0;
                   @endphp
                   <div class="col">
                      <div class="card month-stat-card mb-0 h-100 @if($isCurrent) current-month-highlight @else bg-white border @endif">
                         <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                               <h6 class="fw-bold mb-0 @if($isCurrent) text-dark @else text-secondary @endif">{{ $mName }}</h6>
                               @if($isCurrent)
                                  <span class="badge bg-warning text-dark font-10 fw-bold"><i class="bx bxs-star me-1"></i>Current</span>
                               @elseif($hasOrders)
                                  <span class="badge bg-light-success text-success font-10">{{ $mData['count'] }} Orders</span>
                               @else
                                  <span class="badge bg-light-secondary text-secondary font-10">0 Orders</span>
                               @endif
                            </div>

                            <h5 class="fw-bold mb-2 @if($hasOrders) text-dark @else text-muted @endif">Gh {{ number_format($mData['sales'], 2) }}</h5>

                            <div class="progress my-2" style="height: 4px;">
                               <div class="progress-bar @if($isCurrent) bg-warning @else bg-primary @endif" role="progressbar" style="width: {{ $pctOfMax }}%"></div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center font-12 text-muted mb-2">
                               <span>{{ $mData['count'] }} {{ Str::plural('order', $mData['count']) }}</span>
                               <span>{{ $currentYearSalesTotal > 0 ? number_format(($mData['sales'] / $currentYearSalesTotal) * 100, 1) : 0 }}% of year</span>
                            </div>

                            @if($hasOrders)
                            <div class="d-flex gap-1 mt-2">
                               <button type="button" class="btn btn-sm btn-outline-primary w-100 rounded-pill font-11 py-1" onclick="toggleMonthlyOrderDetails('{{ $mName }}')">
                                  <i class="bx bx-list-ul me-1"></i>View Orders
                               </button>
                               <a href="{{ route('search-by-month', ['month' => $mName, 'year_name' => $currentYear]) }}" class="btn btn-sm btn-light border rounded-circle" title="Full Report Page" style="width: 28px; height: 28px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                  <i class="bx bx-link-external font-12"></i>
                               </a>
                            </div>
                            @endif
                         </div>
                      </div>
                   </div>
                @endforeach
             </div>

             <!-- Expandable Orders Inspector Container -->
             <div id="monthlyOrdersInspectorCard" class="card border rounded-4 shadow-sm" style="display: none; background: #ffffff;">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #f1f5f9;">
                   <div class="d-flex align-items-center">
                      <div class="p-2 rounded-circle bg-light-primary text-primary me-2 font-18">
                         <i class="bx bx-receipt"></i>
                      </div>
                      <div>
                         <h6 id="inspectorMonthTitle" class="fw-bold mb-0 text-dark">Monthly Sales Orders</h6>
                         <span id="inspectorOrdersCountBadge" class="badge bg-primary rounded-pill font-11">0 Orders</span>
                      </div>
                   </div>
                   <div class="d-flex align-items-center gap-2">
                      <a id="inspectorMonthReportLink" href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                         <i class="bx bx-export me-1"></i>Full Report Page
                      </a>
                      <button type="button" class="btn btn-sm btn-light rounded-circle" onclick="closeMonthlyOrderDetails()" title="Close Inspector">
                         <i class="bx bx-x fs-5"></i>
                      </button>
                   </div>
                </div>
                <div class="card-body p-0">
                   <div class="table-responsive">
                      <table class="table table-hover align-middle mb-0 font-13">
                         <thead class="table-light">
                            <tr>
                               <th>S/N</th>
                               <th>Date</th>
                               <th>Invoice No</th>
                               <th>Customer</th>
                               <th>Amount</th>
                               <th>Status</th>
                               <th>Action</th>
                            </tr>
                         </thead>
                         <tbody id="inspectorOrdersTbody">
                            <!-- Populated dynamically via JS -->
                         </tbody>
                      </table>
                   </div>
                </div>
             </div>
          </div>

          <div class="modal-footer bg-white" style="border-top: 1px solid #f1f5f9; border-radius: 0 0 16px 16px;">
             <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
          </div>
       </div>
    </div>
 </div>

 <!-- ============================================================== -->
 <!-- MODAL 3: DELIVERED ORDERS & DELIVERY DETAILS                   -->
 <!-- ============================================================== -->
 <div class="modal fade" id="deliveredOrdersModal" tabindex="-1" aria-labelledby="deliveredOrdersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
       <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.15);">
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; background: #ffffff; border-radius: 16px 16px 0 0; padding: 18px 24px;">
             <div class="d-flex align-items-center">
                <div class="p-2 rounded-circle me-3" style="background: rgba(16, 185, 129, 0.14); color: #059669;">
                   <i class="bx bx-check-circle fs-3"></i>
                </div>
                <div>
                   <h5 class="modal-title fw-bold text-dark mb-0" id="deliveredOrdersModalLabel">Delivered Orders &amp; Delivery Details</h5>
                   <p class="text-muted mb-0 font-13">Recipient details, delivery location, ordered items, and order-to-delivery timeline</p>
                </div>
             </div>
             <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body" style="padding: 24px; background: #fafafa;">
             <!-- Summary Stats Row -->
             <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
                <div class="col">
                   <div class="card border shadow-none mb-0 rounded-3 bg-white">
                      <div class="card-body p-3 d-flex align-items-center">
                         <div class="p-2 rounded-3 bg-light-success text-success me-3 font-22">
                            <i class="bx bx-check-double"></i>
                         </div>
                         <div>
                            <div class="text-muted font-12 text-uppercase fw-semibold">Total Delivered</div>
                            <h5 class="fw-bold text-dark mb-0" id="delStatCount">{{ $total_delivered_count }}</h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="card border shadow-none mb-0 rounded-3 bg-white">
                      <div class="card-body p-3 d-flex align-items-center">
                         <div class="p-2 rounded-3 bg-light-primary text-primary me-3 font-22">
                            <i class="bx bx-wallet"></i>
                         </div>
                         <div>
                            <div class="text-muted font-12 text-uppercase fw-semibold">Delivered Revenue</div>
                            <h5 class="fw-bold text-dark mb-0" id="delStatRevenue">Gh 0.00</h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="card border shadow-none mb-0 rounded-3 bg-white">
                      <div class="card-body p-3 d-flex align-items-center">
                         <div class="p-2 rounded-3 bg-light-info text-info me-3 font-22">
                            <i class="bx bx-package"></i>
                         </div>
                         <div>
                            <div class="text-muted font-12 text-uppercase fw-semibold">Total Items Delivered</div>
                            <h5 class="fw-bold text-dark mb-0" id="delStatItems">0</h5>
                         </div>
                      </div>
                   </div>
                </div>
             </div>

             <!-- Toolbar -->
             <div class="card border shadow-none rounded-3 bg-white mb-3">
                <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                   <div class="flex-grow-1" style="min-width: 240px; max-width: 440px;">
                      <div class="input-group input-group-sm">
                         <span class="input-group-text bg-light border-end-0"><i class="bx bx-search text-muted"></i></span>
                         <input type="text" id="deliveredOrdersSearch" class="form-control border-start-0" placeholder="Search customer, phone, invoice, institution, hall, or item...">
                      </div>
                   </div>
                   <div class="d-flex flex-wrap align-items-center gap-2">
                      <button type="button" id="btnToggleAllDelivered" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-expanded="false">
                         <i class="bx bx-expand-vertical me-1"></i>Expand All
                      </button>
                      <button type="button" id="btnRefreshDelivered" class="btn btn-sm btn-outline-success rounded-pill px-3">
                         <i class="bx bx-refresh me-1"></i>Refresh
                      </button>
                      <a href="{{ route('admin.delivered.order') }}" class="btn btn-sm btn-success rounded-pill px-3">
                         <i class="bx bx-list-check me-1"></i>Full Delivered Page
                      </a>
                   </div>
                </div>
             </div>

             <!-- Loading Spinner -->
             <div id="deliveredLoadingSpinner" class="text-center py-5" style="display: none;">
                <div class="spinner-border text-success" style="width: 3rem; height: 3rem;" role="status">
                   <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted fw-semibold font-14">Loading delivered orders and delivery details...</p>
             </div>

             <!-- Error Box -->
             <div id="deliveredErrorBox" class="alert alert-danger" style="display: none;"></div>

             <!-- Empty State -->
             <div id="deliveredEmptyState" class="text-center py-5 bg-white rounded-4 border" style="display: none;">
                <i class="bx bx-package fs-1 text-muted"></i>
                <h6 class="mt-2 text-muted fw-bold">No matching delivered orders found</h6>
                <p class="font-13 text-muted mb-0">Try adjusting your search or check back once orders are delivered.</p>
             </div>

             <!-- Orders Container -->
             <div id="deliveredOrdersContainer"></div>
          </div>

          <div class="modal-footer bg-white" style="border-top: 1px solid #f1f5f9; border-radius: 0 0 16px 16px;">
             <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
          </div>
       </div>
    </div>
 </div>

 <!-- ============================================================== -->
 <!-- MODAL 2: YEARLY SALES OVERVIEW & MONTHLY RECORDS DRILLDOWN     -->
 <!-- ============================================================== -->
 <div class="modal fade" id="yearlySalesModal" tabindex="-1" aria-labelledby="yearlySalesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
       <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.15);">
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; background: #ffffff; border-radius: 16px 16px 0 0; padding: 18px 24px;">
             <div class="d-flex align-items-center">
                <div class="p-2 rounded-circle me-3" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                   <i class="bx bx-trending-up fs-3"></i>
                </div>
                <div>
                   <h5 class="modal-title fw-bold text-dark mb-0" id="yearlySalesModalLabel">Yearly Sales & Monthly Records</h5>
                   <p class="text-muted mb-0 font-13">Overview of all recorded years. Click any year to pull all its monthly sales and order records.</p>
                </div>
             </div>
             <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body" style="padding: 24px; background: #fafafa;">
             <!-- VIEW 1: ALL YEARS OVERVIEW -->
             <div id="yearlyAllYearsView">
                <!-- Current Year Spotlight -->
                <div class="current-year-highlight p-3 mb-4 rounded-4">
                   <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                      <div class="d-flex align-items-center">
                         <div class="me-3 p-3 rounded-circle bg-success text-white font-24 shadow-sm" style="width: 54px; height: 54px; display: flex; align-items: center; justify-content: center;">
                            <i class="bx bxs-calendar-star"></i>
                         </div>
                         <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                               <span class="badge bg-success px-2 py-1 font-11 fw-bold text-uppercase"><i class="bx bxs-star me-1"></i>Current Year</span>
                               <span class="text-muted font-13 fw-semibold">Active Period</span>
                            </div>
                            <h4 class="fw-bold text-dark mb-0">Year {{ $currentYear }} Sales</h4>
                         </div>
                      </div>

                      <div class="text-end">
                         <div class="font-12 text-muted text-uppercase fw-bold">{{ $currentYear }} Total Revenue</div>
                         <h3 class="fw-bold text-dark mb-0">Gh {{ number_format($year, 2) }}</h3>
                         <div class="font-12 text-muted mt-1">
                            <span class="badge bg-light text-dark border me-1">{{ $currentYearOrdersCount }} Orders Recorded</span>
                         </div>
                      </div>
                   </div>

                   <hr class="my-3" style="opacity: 0.15;">

                   <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                      <div class="font-13 text-secondary">
                         Click to pull and explore records for all months in Year {{ $currentYear }}.
                      </div>
                      <div>
                         <button type="button" class="btn btn-success rounded-pill px-4" onclick="loadYearSalesDetails('{{ $currentYear }}')">
                            <i class="bx bx-folder-open me-1"></i>Pull {{ $currentYear }} Monthly Records & Sales →
                         </button>
                      </div>
                   </div>
                </div>

                <!-- All Recorded Years Grid -->
                <div class="d-flex align-items-center justify-content-between mb-3">
                   <h6 class="fw-bold text-dark mb-0"><i class="bx bx-history me-1 text-primary"></i> All Recorded Years (Click any year to view records)</h6>
                   <span class="text-muted font-12">{{ count($availableYears) }} {{ Str::plural('Year', count($availableYears)) }} Available</span>
                </div>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                   @foreach($availableYears as $yItem)
                      @php
                         $isCurrY = ($yItem->order_year == $currentYear);
                      @endphp
                      <div class="col">
                         <div class="card year-card-selectable mb-0 h-100 rounded-3 @if($isCurrY) current-year-highlight @else bg-white border @endif" onclick="loadYearSalesDetails('{{ $yItem->order_year }}')">
                            <div class="card-body p-3">
                               <div class="d-flex align-items-center justify-content-between mb-2">
                                  <h5 class="fw-bold mb-0 text-dark">Year {{ $yItem->order_year }}</h5>
                                  @if($isCurrY)
                                     <span class="badge bg-success font-11 px-2 py-1"><i class="bx bxs-star me-1"></i>Current</span>
                                  @else
                                     <span class="badge bg-light-primary text-primary font-11">Recorded Year</span>
                                  @endif
                               </div>

                               <div class="d-flex align-items-baseline justify-content-between my-2">
                                  <div>
                                     <div class="font-11 text-muted text-uppercase fw-semibold">Annual Sales</div>
                                     <h4 class="fw-bold text-dark mb-0">Gh {{ number_format($yItem->total_sales, 2) }}</h4>
                                  </div>
                                  <div class="text-end">
                                     <div class="font-11 text-muted text-uppercase fw-semibold">Orders</div>
                                     <span class="badge bg-light text-dark border font-12 fw-bold">{{ $yItem->total_orders }} Orders</span>
                                  </div>
                               </div>

                               <hr class="my-2" style="opacity: 0.1;">

                               <div class="d-flex align-items-center justify-content-between font-12 text-primary fw-semibold pt-1">
                                  <span><i class="bx bx-folder-open me-1"></i>Pull Monthly Records</span>
                                  <i class="bx bx-chevron-right font-18"></i>
                               </div>
                            </div>
                         </div>
                      </div>
                   @endforeach
                </div>
             </div>

             <!-- VIEW 2: SELECTED YEAR DRILLDOWN (MONTHLY BREAKDOWN & ORDER RECORDS) -->
             <div id="yearlySelectedYearView" style="display: none;">
                <!-- Top Navigation & Summary Bar -->
                <div class="card border rounded-3 shadow-none mb-3 bg-white">
                   <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
                      <div class="d-flex align-items-center">
                         <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill me-3 px-3" onclick="backToAllYears()">
                            <i class="bx bx-arrow-back me-1"></i>Back to All Years
                         </button>
                         <div>
                            <h5 class="fw-bold text-dark mb-0">Sales Records for Year <span id="dynYearTitle" class="text-primary"></span></h5>
                            <span class="text-muted font-12">Monthly breakdown & orders for selected calendar year</span>
                         </div>
                      </div>

                      <div class="d-flex flex-wrap align-items-center gap-3">
                         <div class="text-end">
                            <span class="font-12 text-muted">Year Total:</span>
                            <strong id="dynYearTotalSales" class="font-16 text-dark ms-1">Gh 0.00</strong>
                            <span class="badge bg-light text-dark border ms-2" id="dynYearTotalOrders">0 Orders</span>
                         </div>
                         <a id="dynYearReportLink" href="#" class="btn btn-sm btn-primary rounded-pill px-3">
                            <i class="bx bx-file me-1"></i>Open Year Report Page
                         </a>
                      </div>
                   </div>
                </div>

                <!-- Loading Spinner -->
                <div id="yearLoadingSpinner" class="text-center py-5">
                   <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                      <span class="visually-hidden">Loading...</span>
                   </div>
                   <p class="mt-3 text-muted fw-semibold font-14">Pulling monthly sales and order records...</p>
                </div>

                <!-- Loaded Dynamic Year Content -->
                <div id="yearLoadedContent" style="display: none;">
                   <!-- 12 Months Summary Grid -->
                   <h6 class="fw-bold text-dark mb-2"><i class="bx bx-calendar me-1 text-primary"></i> 12 Months Breakdown</h6>
                   <div id="dynYearMonthsGrid" class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-2 mb-4">
                      <!-- Populated dynamically via JS -->
                   </div>

                   <!-- Monthly Sales Order Records -->
                   <div class="d-flex align-items-center justify-content-between mb-2">
                      <h6 class="fw-bold text-dark mb-0"><i class="bx bx-list-check me-1 text-primary"></i> Detailed Order Records by Month</h6>
                      <span class="text-muted font-12">Expand a month to view individual sales records</span>
                   </div>

                   <div id="dynYearMonthlyRecords">
                      <!-- Populated dynamically via JS -->
                   </div>
                </div>
             </div>
          </div>

          <div class="modal-footer bg-white" style="border-top: 1px solid #f1f5f9; border-radius: 0 0 16px 16px;">
             <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
          </div>
       </div>
    </div>
 </div>

 <!-- ============================================================== -->
 <!-- MODAL 3: DELIVERED ORDERS & DELIVERY DETAILS                   -->
 <!-- ============================================================== -->
 <div class="modal fade" id="deliveredOrdersModal" tabindex="-1" aria-labelledby="deliveredOrdersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
       <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.15);">
          <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; background: #ffffff; border-radius: 16px 16px 0 0; padding: 18px 24px;">
             <div class="d-flex align-items-center">
                <div class="p-2 rounded-circle me-3" style="background: rgba(16, 185, 129, 0.14); color: #059669;">
                   <i class="bx bx-check-circle fs-3"></i>
                </div>
                <div>
                   <h5 class="modal-title fw-bold text-dark mb-0" id="deliveredOrdersModalLabel">Delivered Orders &amp; Delivery Details</h5>
                   <p class="text-muted mb-0 font-13">Recipient details, delivery location, ordered items, and order-to-delivery timeline</p>
                </div>
             </div>
             <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body" style="padding: 24px; background: #fafafa;">
             <!-- Summary Stats Row -->
             <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
                <div class="col">
                   <div class="card border shadow-none mb-0 rounded-3 bg-white">
                      <div class="card-body p-3 d-flex align-items-center">
                         <div class="p-2 rounded-3 bg-light-success text-success me-3 font-22">
                            <i class="bx bx-check-double"></i>
                         </div>
                         <div>
                            <div class="text-muted font-12 text-uppercase fw-semibold">Total Delivered</div>
                            <h5 class="fw-bold text-dark mb-0" id="delStatCount">{{ $total_delivered_count }}</h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="card border shadow-none mb-0 rounded-3 bg-white">
                      <div class="card-body p-3 d-flex align-items-center">
                         <div class="p-2 rounded-3 bg-light-primary text-primary me-3 font-22">
                            <i class="bx bx-wallet"></i>
                         </div>
                         <div>
                            <div class="text-muted font-12 text-uppercase fw-semibold">Delivered Revenue</div>
                            <h5 class="fw-bold text-dark mb-0" id="delStatRevenue">Gh 0.00</h5>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col">
                   <div class="card border shadow-none mb-0 rounded-3 bg-white">
                      <div class="card-body p-3 d-flex align-items-center">
                         <div class="p-2 rounded-3 bg-light-info text-info me-3 font-22">
                            <i class="bx bx-package"></i>
                         </div>
                         <div>
                            <div class="text-muted font-12 text-uppercase fw-semibold">Total Items Delivered</div>
                            <h5 class="fw-bold text-dark mb-0" id="delStatItems">0</h5>
                         </div>
                      </div>
                   </div>
                </div>
             </div>

             <!-- Toolbar -->
             <div class="card border shadow-none rounded-3 bg-white mb-3">
                <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                   <div class="flex-grow-1" style="min-width: 240px; max-width: 440px;">
                      <div class="input-group input-group-sm">
                         <span class="input-group-text bg-light border-end-0"><i class="bx bx-search text-muted"></i></span>
                         <input type="text" id="deliveredOrdersSearch" class="form-control border-start-0" placeholder="Search customer, phone, invoice, institution, hall, or item...">
                      </div>
                   </div>
                   <div class="d-flex flex-wrap align-items-center gap-2">
                      <button type="button" id="btnToggleAllDelivered" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-expanded="false">
                         <i class="bx bx-expand-vertical me-1"></i>Expand All
                      </button>
                      <button type="button" id="btnRefreshDelivered" class="btn btn-sm btn-outline-success rounded-pill px-3">
                         <i class="bx bx-refresh me-1"></i>Refresh
                      </button>
                      <a href="{{ route('admin.delivered.order') }}" class="btn btn-sm btn-success rounded-pill px-3">
                         <i class="bx bx-list-check me-1"></i>Full Delivered Page
                      </a>
                   </div>
                </div>
             </div>

             <!-- Loading Spinner -->
             <div id="deliveredLoadingSpinner" class="text-center py-5" style="display: none;">
                <div class="spinner-border text-success" style="width: 3rem; height: 3rem;" role="status">
                   <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted fw-semibold font-14">Loading delivered orders and delivery details...</p>
             </div>

             <!-- Error Box -->
             <div id="deliveredErrorBox" class="alert alert-danger" style="display: none;"></div>

             <!-- Empty State -->
             <div id="deliveredEmptyState" class="text-center py-5 bg-white rounded-4 border" style="display: none;">
                <i class="bx bx-package fs-1 text-muted"></i>
                <h6 class="mt-2 text-muted fw-bold">No matching delivered orders found</h6>
                <p class="font-13 text-muted mb-0">Try adjusting your search or check back once orders are delivered.</p>
             </div>

             <!-- Orders Container -->
             <div id="deliveredOrdersContainer"></div>
          </div>

          <div class="modal-footer bg-white" style="border-top: 1px solid #f1f5f9; border-radius: 0 0 16px 16px;">
             <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
          </div>
       </div>
    </div>
 </div>

 <!-- SCRIPT FOR INTERACTIVE SALES MODALS -->
 <script>
    const currentYearMonthlyOrders = @json($currentYearMonthlyOrdersGrouped);

    function toggleMonthlyOrderDetails(monthName) {
        const inspector = document.getElementById('monthlyOrdersInspectorCard');
        const titleEl = document.getElementById('inspectorMonthTitle');
        const tableBody = document.getElementById('inspectorOrdersTbody');
        const countEl = document.getElementById('inspectorOrdersCountBadge');
        const reportLink = document.getElementById('inspectorMonthReportLink');

        const orders = currentYearMonthlyOrders[monthName] || [];
        titleEl.textContent = `${monthName} {{ $currentYear }} Sales Orders`;
        countEl.textContent = `${orders.length} ${orders.length === 1 ? 'Order' : 'Orders'}`;
        reportLink.href = `{{ route('search-by-month') }}?month=${encodeURIComponent(monthName)}&year_name={{ $currentYear }}`;

        if (orders.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted"><i class="bx bx-info-circle fs-3 d-block mb-1"></i>No order records recorded for ${monthName} {{ $currentYear }}</td></tr>`;
        } else {
            let html = '';
            orders.forEach((ord, index) => {
                let statusBadge = '<span class="badge bg-primary text-uppercase font-11">' + ord.status + '</span>';
                if (ord.status === 'delivered') {
                    statusBadge = '<span class="badge bg-success text-uppercase font-11">Delivered</span>';
                } else if (ord.status === 'queued') {
                    statusBadge = '<span class="badge bg-warning text-dark text-uppercase font-11">Queued</span>';
                } else if (ord.status === 'pending') {
                    statusBadge = '<span class="badge bg-danger text-uppercase font-11">Pending</span>';
                }

                html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${ord.order_date}</td>
                        <td class="fw-bold text-dark">${ord.invoice_no}</td>
                        <td>
                            <div class="fw-semibold">${ord.customer_name}</div>
                            <small class="text-muted">${ord.customer_phone}</small>
                        </td>
                        <td class="fw-bold text-dark">Gh ${ord.amount}</td>
                        <td>${statusBadge}</td>
                        <td>
                            <a href="${ord.details_url}" class="btn btn-sm btn-info text-white me-1" title="View Order Details"><i class="fa fa-eye"></i></a>
                            <a href="${ord.invoice_url}" class="btn btn-sm btn-danger" title="Download Invoice"><i class="fa fa-download"></i></a>
                        </td>
                    </tr>
                `;
            });
            tableBody.innerHTML = html;
        }

        inspector.style.display = 'block';
        inspector.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function closeMonthlyOrderDetails() {
        document.getElementById('monthlyOrdersInspectorCard').style.display = 'none';
    }

    function loadYearSalesDetails(year) {
        document.getElementById('yearlyAllYearsView').style.display = 'none';
        document.getElementById('yearlySelectedYearView').style.display = 'block';
        document.getElementById('yearLoadingSpinner').style.display = 'block';
        document.getElementById('yearLoadedContent').style.display = 'none';

        document.getElementById('dynYearTitle').textContent = year;

        fetch(`{{ url('/admin/sales/year-records') }}/${year}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('yearLoadingSpinner').style.display = 'none';
                document.getElementById('yearLoadedContent').style.display = 'block';

                document.getElementById('dynYearTotalSales').textContent = 'Gh ' + data.total_sales;
                document.getElementById('dynYearTotalOrders').textContent = data.total_orders + ' Orders';
                document.getElementById('dynYearReportLink').href = data.full_report_url;

                // Render 12 months summary grid
                let monthsGridHtml = '';
                let maxSales = 0;
                data.months.forEach(m => {
                    if (m.sales_raw > maxSales) maxSales = m.sales_raw;
                });

                data.months.forEach(m => {
                    const isCurrent = m.is_current_month;
                    const highlightClass = isCurrent ? 'current-month-highlight' : (m.orders_count > 0 ? 'bg-white border' : 'bg-white border text-muted');
                    const badge = isCurrent ? '<span class="badge bg-warning text-dark font-10">Current</span>' : (m.orders_count > 0 ? `<span class="badge bg-light-primary text-primary font-10">${m.orders_count} Orders</span>` : '<span class="badge bg-light-secondary text-secondary font-10">0 Orders</span>');
                    const pct = maxSales > 0 ? Math.min(100, Math.round((m.sales_raw / maxSales) * 100)) : 0;

                    monthsGridHtml += `
                        <div class="col">
                            <div class="card month-stat-card mb-0 h-100 ${highlightClass}">
                                <div class="card-body p-2">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold font-12 ${isCurrent ? 'text-dark' : 'text-secondary'}">${m.short_month}</span>
                                        ${badge}
                                    </div>
                                    <h6 class="fw-bold mb-1 font-13 ${m.orders_count > 0 ? 'text-dark' : 'text-muted'}">Gh ${m.sales}</h6>
                                    <div class="progress my-1" style="height: 3px;">
                                        <div class="progress-bar ${isCurrent ? 'bg-warning' : 'bg-primary'}" role="progressbar" style="width: ${pct}%"></div>
                                    </div>
                                    ${m.orders_count > 0 ? `
                                        <button type="button" class="btn btn-sm btn-outline-primary w-100 mt-2 py-0 font-10 rounded-pill" onclick="scrollToYearMonthOrders('${m.month}')">
                                            <i class="bx bx-list-ul me-1"></i>Orders (${m.orders_count})
                                        </button>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    `;
                });
                document.getElementById('dynYearMonthsGrid').innerHTML = monthsGridHtml;

                // Render monthly orders records
                let recordsHtml = '';
                let activeMonths = data.months.filter(m => m.orders_count > 0);

                if (activeMonths.length === 0) {
                    recordsHtml = `
                        <div class="text-center py-5 bg-light rounded-4 border">
                            <i class="bx bx-calendar-x fs-1 text-muted"></i>
                            <h6 class="mt-2 text-muted fw-bold">No sales records found for Year ${year}</h6>
                            <p class="font-13 text-muted mb-0">There are no recorded customer orders for this calendar year.</p>
                        </div>
                    `;
                } else {
                    activeMonths.forEach((m, idx) => {
                        const isFirst = idx === 0;
                        let tableRows = '';
                        m.orders.forEach((ord, oIdx) => {
                            let statusBadge = '<span class="badge bg-primary text-uppercase font-11">' + ord.status + '</span>';
                            if (ord.status === 'delivered') {
                                statusBadge = '<span class="badge bg-success text-uppercase font-11">Delivered</span>';
                            } else if (ord.status === 'queued') {
                                statusBadge = '<span class="badge bg-warning text-dark text-uppercase font-11">Queued</span>';
                            } else if (ord.status === 'pending') {
                                statusBadge = '<span class="badge bg-danger text-uppercase font-11">Pending</span>';
                            }

                            tableRows += `
                                <tr>
                                    <td>${oIdx + 1}</td>
                                    <td>${ord.order_date}</td>
                                    <td class="fw-bold text-dark">${ord.invoice_no}</td>
                                    <td>
                                        <div class="fw-semibold">${ord.customer_name}</div>
                                        <small class="text-muted">${ord.customer_phone}</small>
                                    </td>
                                    <td class="fw-bold text-dark">Gh ${ord.amount}</td>
                                    <td>${statusBadge}</td>
                                    <td>
                                        <a href="${ord.details_url}" class="btn btn-sm btn-info text-white me-1" title="View Order Details"><i class="fa fa-eye"></i></a>
                                        <a href="${ord.invoice_url}" class="btn btn-sm btn-danger" title="Download Invoice"><i class="fa fa-download"></i></a>
                                    </td>
                                </tr>
                            `;
                        });

                        recordsHtml += `
                            <div class="card mb-3 border rounded-3 overflow-hidden" id="month-records-${m.month}">
                                <div class="card-header bg-white d-flex justify-content-between align-items-center py-2 px-3" style="cursor: pointer; border-bottom: 1px solid #f1f5f9;" data-bs-toggle="collapse" data-bs-target="#collapseMonth${m.month}">
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <i class="bx bx-calendar-event font-20 text-primary"></i>
                                        <h6 class="mb-0 fw-bold text-dark">${m.month} ${year}</h6>
                                        <span class="badge bg-primary rounded-pill font-11">${m.orders_count} Orders</span>
                                        <span class="badge bg-light-success text-success fw-bold rounded-pill font-12">Total: Gh ${m.sales}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="${m.report_url}" class="btn btn-sm btn-outline-secondary rounded-pill py-0 font-11" onclick="event.stopPropagation();">
                                            <i class="bx bx-export me-1"></i>Month Report
                                        </a>
                                        <i class="bx bx-chevron-down font-18 text-muted"></i>
                                    </div>
                                </div>
                                <div id="collapseMonth${m.month}" class="collapse ${isFirst ? 'show' : ''}">
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0 font-13">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>S/N</th>
                                                        <th>Date</th>
                                                        <th>Invoice No</th>
                                                        <th>Customer</th>
                                                        <th>Amount</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    ${tableRows}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                }
                document.getElementById('dynYearMonthlyRecords').innerHTML = recordsHtml;
            })
            .catch(err => {
                console.error(err);
                document.getElementById('yearLoadingSpinner').style.display = 'none';
                document.getElementById('yearLoadedContent').style.display = 'block';
                document.getElementById('dynYearMonthlyRecords').innerHTML = `
                    <div class="alert alert-danger">Failed to load sales records for year ${year}. Please try again.</div>
                `;
            });
    }

    function backToAllYears() {
        document.getElementById('yearlySelectedYearView').style.display = 'none';
        document.getElementById('yearlyAllYearsView').style.display = 'block';
    }

    function scrollToYearMonthOrders(monthName) {
        const el = document.getElementById(`month-records-${monthName}`);
        if (el) {
            const collapseEl = document.getElementById(`collapseMonth${monthName}`);
            if (collapseEl && !collapseEl.classList.contains('show')) {
                const bsCollapse = new bootstrap.Collapse(collapseEl, { toggle: true });
            }
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    window.toggleMonthlyOrderDetails = toggleMonthlyOrderDetails;
    window.closeMonthlyOrderDetails = closeMonthlyOrderDetails;
    window.loadYearSalesDetails = loadYearSalesDetails;
    window.backToAllYears = backToAllYears;
    window.scrollToYearMonthOrders = scrollToYearMonthOrders;

    // ==============================================================
    // DELIVERED ORDERS MODAL LOGIC
    // ==============================================================
    let cachedDeliveredPayload = null;
    let deliveredOrdersFetching = false;

    function escapeHtml(val) {
        if (val === null || val === undefined) return '';
        return String(val)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function renderDeliveredOrders(filterText) {
        const container = document.getElementById('deliveredOrdersContainer');
        const emptyState = document.getElementById('deliveredEmptyState');
        const toggleBtn = document.getElementById('btnToggleAllDelivered');
        if (!container || !cachedDeliveredPayload) return;

        const query = (filterText || '').trim().toLowerCase();
        const orders = (cachedDeliveredPayload.orders || []).filter(ord => {
            if (!query) return true;
            const itemNames = (ord.items || []).map(it => it.product_name || '').join(' ');
            const haystack = [
                ord.invoice_no,
                ord.customer_name,
                ord.customer_email,
                ord.customer_phone,
                ord.institution,
                ord.delivery_place_name,
                ord.payment_method,
                ord.address,
                itemNames
            ].join(' ').toLowerCase();
            return haystack.includes(query);
        });

        if (orders.length === 0) {
            container.innerHTML = '';
            if (emptyState) emptyState.style.display = 'block';
            return;
        }

        if (emptyState) emptyState.style.display = 'none';

        let html = '';
        orders.forEach((ord, idx) => {
            const isFirst = idx === 0;
            const collapseId = `deliveredOrderCollapse-${ord.id}`;
            const items = ord.items || [];

            let itemRowsHtml = '';
            if (items.length === 0) {
                itemRowsHtml = `<tr><td colspan="5" class="text-center text-muted py-3">No item line details recorded.</td></tr>`;
            } else {
                items.forEach(item => {
                    const thumbHtml = item.thumbnail_url
                        ? `<img src="${escapeHtml(item.thumbnail_url)}" alt="${escapeHtml(item.product_name)}" style="width: 38px; height: 38px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">`
                        : `<div class="d-inline-flex align-items-center justify-content-center bg-light text-muted border" style="width: 38px; height: 38px; border-radius: 8px;"><i class="bx bx-package"></i></div>`;

                    const variants = [];
                    if (item.size) variants.push(`Size: ${escapeHtml(item.size)}`);
                    if (item.color) variants.push(`Color: ${escapeHtml(item.color)}`);
                    const variantHtml = variants.length > 0
                        ? `<div class="text-muted font-11">${variants.join(' · ')}</div>`
                        : '';

                    itemRowsHtml += `
                        <tr>
                            <td style="width: 50px;">${thumbHtml}</td>
                            <td>
                                <div class="fw-semibold text-dark">${escapeHtml(item.product_name)}</div>
                                ${variantHtml}
                            </td>
                            <td class="text-center"><span class="badge bg-light text-dark border">${escapeHtml(item.qty)}</span></td>
                            <td class="text-end">Gh ${escapeHtml(item.unit_price)}</td>
                            <td class="text-end fw-semibold text-dark">Gh ${escapeHtml(item.line_total)}</td>
                        </tr>
                    `;
                });
            }

            const customerDisplay = ord.profile_url
                ? `<a href="${escapeHtml(ord.profile_url)}" class="text-primary fw-bold text-decoration-none">${escapeHtml(ord.customer_name)}</a>`
                : `<span class="fw-bold text-dark">${escapeHtml(ord.customer_name)}</span>`;

            const durationBadge = ord.duration
                ? `<span class="badge bg-light-info text-info border border-info font-11"><i class="bx bx-timer me-1"></i>Turnaround: ${escapeHtml(ord.duration)}</span>`
                : '';

            const shippedRow = ord.shipped_at
                ? `<div class="d-flex justify-content-between py-1 border-bottom border-light">
                        <span class="text-muted">Out for Delivery</span>
                        <span class="fw-semibold text-dark">${escapeHtml(ord.shipped_at)}</span>
                   </div>`
                : '';

            const deliveredFallbackNote = ord.delivered_time_source === 'fallback'
                ? ` <span class="text-muted font-11">(status updated)</span>`
                : '';

            html += `
                <div class="card border rounded-3 mb-3 overflow-hidden shadow-none bg-white delivered-order-card">
                    <div class="card-header bg-white py-3 px-3"
                         style="cursor: pointer; border-bottom: 1px solid #f1f5f9;"
                         data-bs-toggle="collapse"
                         data-bs-target="#${collapseId}"
                         aria-expanded="${isFirst ? 'true' : 'false'}">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="badge bg-success font-12 px-2 py-1">${escapeHtml(ord.invoice_no)}</span>
                                <span class="fw-bold text-dark font-14">${escapeHtml(ord.customer_name)}</span>
                                <span class="text-muted font-12"><i class="bx bx-phone me-1"></i>${escapeHtml(ord.customer_phone)}</span>
                                <span class="badge bg-info text-dark font-11"><i class="bx bx-buildings me-1"></i>${escapeHtml(ord.institution)}</span>
                                <span class="badge bg-light text-dark border font-11">${escapeHtml(ord.delivery_place_type)}: ${escapeHtml(ord.delivery_place_name)}</span>
                                <span class="badge bg-light text-dark border font-11"><i class="bx bx-credit-card me-1 text-primary"></i>Payment: ${escapeHtml(ord.payment_method)}</span>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="badge bg-light-success text-success fw-bold font-12">Gh ${escapeHtml(ord.amount)}</span>
                                <span class="badge bg-light text-secondary border font-11">${escapeHtml(ord.items_count)} ${ord.items_count === 1 ? 'item' : 'items'}</span>
                                <i class="bx bx-chevron-down font-18 text-muted"></i>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                            <span class="badge bg-light text-dark border font-11"><i class="bx bx-time-five me-1 text-primary"></i>Ordered: ${escapeHtml(ord.ordered_at)}</span>
                            <span class="badge bg-light-success text-success border border-success font-11"><i class="bx bx-check-circle me-1"></i>Delivered: ${escapeHtml(ord.delivered_at)}</span>
                            ${durationBadge}
                        </div>
                    </div>
                    <div id="${collapseId}" class="collapse delivered-order-collapse ${isFirst ? 'show' : ''}">
                        <div class="card-body p-3">
                            <div class="row g-3 mb-3">
                                <div class="col-12 col-lg-7">
                                    <div class="p-3 rounded-3 bg-light border h-100 font-13">
                                        <h6 class="fw-bold text-dark mb-2 font-13"><i class="bx bx-user-pin me-1 text-success"></i>Recipient &amp; Delivery Info</h6>
                                        <div class="row g-2">
                                            <div class="col-sm-6">
                                                <div class="text-muted font-11">Customer</div>
                                                <div>${customerDisplay} <span class="badge bg-white text-secondary border font-10 ms-1">${escapeHtml(ord.account_type)}</span></div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted font-11">Phone / Email</div>
                                                <div class="text-dark fw-semibold">${escapeHtml(ord.customer_phone)}</div>
                                                <div class="text-muted font-11">${escapeHtml(ord.customer_email)}</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted font-11">Institution / Campus</div>
                                                <div class="fw-semibold text-dark">${escapeHtml(ord.institution)}</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted font-11">${escapeHtml(ord.delivery_place_type)}</div>
                                                <div class="fw-semibold text-dark">${escapeHtml(ord.delivery_place_name)}</div>
                                            </div>
                                            ${ord.address ? `<div class="col-12"><div class="text-muted font-11">Address</div><div class="text-dark">${escapeHtml(ord.address)}</div></div>` : ''}
                                            ${ord.notes ? `<div class="col-12"><div class="text-muted font-11">Delivery Notes</div><div class="text-dark fst-italic">${escapeHtml(ord.notes)}</div></div>` : ''}
                                            <div class="col-12">
                                                <div class="text-muted font-11">Payment Method</div>
                                                <div class="text-dark fw-semibold">${escapeHtml(ord.payment_method)}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-5">
                                    <div class="p-3 rounded-3 bg-light border h-100 font-13">
                                        <h6 class="fw-bold text-dark mb-2 font-13"><i class="bx bx-time me-1 text-primary"></i>Order &amp; Delivery Timeline</h6>
                                        <div class="d-flex justify-content-between py-1 border-bottom border-light">
                                            <span class="text-muted">Time Ordered</span>
                                            <span class="fw-semibold text-dark text-end">
                                                ${escapeHtml(ord.ordered_at)}
                                                ${ord.ordered_relative ? `<div class="text-muted font-11 fw-normal">${escapeHtml(ord.ordered_relative)}</div>` : ''}
                                            </span>
                                        </div>
                                        ${shippedRow}
                                        <div class="d-flex justify-content-between py-1 border-bottom border-light">
                                            <span class="text-muted">Time Delivered</span>
                                            <span class="fw-semibold text-success text-end">
                                                ${escapeHtml(ord.delivered_at)}${deliveredFallbackNote}
                                                ${ord.delivered_relative ? `<div class="text-muted font-11 fw-normal">${escapeHtml(ord.delivered_relative)}</div>` : ''}
                                            </span>
                                        </div>
                                        ${ord.duration ? `
                                        <div class="d-flex justify-content-between py-1">
                                            <span class="text-muted">Delivery Duration</span>
                                            <span class="fw-bold text-info">${escapeHtml(ord.duration)}</span>
                                        </div>` : ''}
                                    </div>
                                </div>
                            </div>

                            <h6 class="fw-bold text-dark mb-2 font-13"><i class="bx bx-cart-alt me-1 text-success"></i>Items Ordered (${escapeHtml(ord.items_count)})</h6>
                            <div class="table-responsive border rounded-3 mb-3">
                                <table class="table table-sm align-middle mb-0 font-13">
                                    <thead class="table-light">
                                        <tr>
                                            <th></th>
                                            <th>Product</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-end">Unit Price</th>
                                            <th class="text-end">Line Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${itemRowsHtml}
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="4" class="text-end">Order Total:</th>
                                            <th class="text-end text-success">Gh ${escapeHtml(ord.amount)}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="d-flex flex-wrap justify-content-end gap-2">
                                <a href="${escapeHtml(ord.details_url)}" class="btn btn-sm btn-info text-white rounded-pill px-3">
                                    <i class="fa fa-eye me-1"></i>View Full Order
                                </a>
                                <a href="${escapeHtml(ord.invoice_url)}" class="btn btn-sm btn-danger rounded-pill px-3">
                                    <i class="fa fa-download me-1"></i>Download Invoice
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
        if (toggleBtn) {
            toggleBtn.setAttribute('data-expanded', 'false');
            toggleBtn.innerHTML = '<i class="bx bx-expand-vertical me-1"></i>Expand All';
        }
    }

    function loadDeliveredOrders(forceRefresh) {
        if (deliveredOrdersFetching) return;
        if (cachedDeliveredPayload && !forceRefresh) {
            const searchInput = document.getElementById('deliveredOrdersSearch');
            renderDeliveredOrders(searchInput ? searchInput.value : '');
            return;
        }

        const spinner = document.getElementById('deliveredLoadingSpinner');
        const errorBox = document.getElementById('deliveredErrorBox');
        const emptyState = document.getElementById('deliveredEmptyState');
        const container = document.getElementById('deliveredOrdersContainer');

        if (spinner) spinner.style.display = 'block';
        if (errorBox) { errorBox.style.display = 'none'; errorBox.textContent = ''; }
        if (emptyState) emptyState.style.display = 'none';
        if (container) container.innerHTML = '';

        deliveredOrdersFetching = true;
        fetch(`{{ route('admin.orders.delivered.summary') }}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('HTTP ' + response.status);
            return response.json();
        })
        .then(data => {
            deliveredOrdersFetching = false;
            if (spinner) spinner.style.display = 'none';
            cachedDeliveredPayload = data;

            if (data && data.summary) {
                const countEl = document.getElementById('delStatCount');
                const revEl = document.getElementById('delStatRevenue');
                const itemsEl = document.getElementById('delStatItems');
                if (countEl) countEl.textContent = data.summary.total_delivered ?? 0;
                if (revEl) revEl.textContent = 'Gh ' + (data.summary.total_revenue ?? '0.00');
                if (itemsEl) itemsEl.textContent = data.summary.total_items_delivered ?? 0;
            }

            const searchInput = document.getElementById('deliveredOrdersSearch');
            renderDeliveredOrders(searchInput ? searchInput.value : '');
        })
        .catch(err => {
            deliveredOrdersFetching = false;
            if (spinner) spinner.style.display = 'none';
            if (errorBox) {
                errorBox.textContent = 'Failed to load delivered order details. Please click Refresh to try again.';
                errorBox.style.display = 'block';
            }
            console.error(err);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const deliveredModalEl = document.getElementById('deliveredOrdersModal');
        if (deliveredModalEl) {
            deliveredModalEl.addEventListener('show.bs.modal', function() {
                loadDeliveredOrders(false);
            });
        }

        const totalDeliveredCard = document.getElementById('totalDeliveredCard');
        if (totalDeliveredCard) {
            totalDeliveredCard.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    totalDeliveredCard.click();
                }
            });
        }

        const deliveredSearch = document.getElementById('deliveredOrdersSearch');
        if (deliveredSearch) {
            deliveredSearch.addEventListener('input', function() {
                renderDeliveredOrders(deliveredSearch.value);
            });
        }

        const btnRefresh = document.getElementById('btnRefreshDelivered');
        if (btnRefresh) {
            btnRefresh.addEventListener('click', function() {
                loadDeliveredOrders(true);
            });
        }

        const btnToggleAll = document.getElementById('btnToggleAllDelivered');
        if (btnToggleAll) {
            btnToggleAll.addEventListener('click', function() {
                const isExpanded = btnToggleAll.getAttribute('data-expanded') === 'true';
                const nextExpanded = !isExpanded;
                document.querySelectorAll('.delivered-order-collapse').forEach(el => {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
                        const instance = bootstrap.Collapse.getOrCreateInstance(el, { toggle: false });
                        if (nextExpanded) instance.show();
                        else instance.hide();
                    } else {
                        el.classList.toggle('show', nextExpanded);
                    }
                });
                btnToggleAll.setAttribute('data-expanded', nextExpanded ? 'true' : 'false');
                btnToggleAll.innerHTML = nextExpanded
                    ? '<i class="bx bx-collapse-vertical me-1"></i>Collapse All'
                    : '<i class="bx bx-expand-vertical me-1"></i>Expand All';
            });
        }
    });
 </script>
 @endsection