@extends('front.master')
@section('title')
 Dashboard
@endsection
@section('content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>

<style>
/* ── Fonts ── */
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap');

.dashboard-page-bg {
   background: #f8fafb;
   font-family: 'Inter', sans-serif;
}

/* ── Premium Card Containers ── */
.premium-dashboard-card {
   background: #ffffff;
   border-radius: 20px;
   border: 1px solid #f1f2f4;
   box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03);
   padding: 28px;
   margin-bottom: 24px;
   overflow: hidden;
}

.premium-card-title {
   font-family: 'Outfit', sans-serif;
   font-weight: 700;
   font-size: 15px;
   text-transform: uppercase;
   letter-spacing: 0.8px;
   color: #94a3b8;
   margin-bottom: 20px;
   display: flex;
   align-items: center;
   gap: 8px;
}

/* ── Hero Banner ── */
.student-dashboard-hero {
   border-radius: 20px;
   padding: 24px 28px;
   margin-bottom: 20px;
   position: relative;
   overflow: hidden;
}

.student-dashboard-hero.existing {
   background: linear-gradient(135deg, #1b8a4a 0%, #3bb77e 100%);
   color: white;
   box-shadow: 0 10px 30px rgba(59, 183, 126, 0.15);
}

.student-dashboard-hero.completed {
   background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
   color: white;
   box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
}

.student-dashboard-hero.partner {
   background: linear-gradient(135deg, #0f172a 0%, #1e293b 45%, #0284c7 100%);
   color: white;
   box-shadow: 0 12px 35px rgba(15, 23, 42, 0.35);
   border: 1.5px solid rgba(245, 158, 11, 0.4);
}

.student-dashboard-hero::before {
   content: '';
   position: absolute;
   top: -55%;
   right: -12%;
   width: 340px;
   height: 340px;
   background: rgba(255, 255, 255, 0.08);
   border-radius: 50%;
   pointer-events: none;
}

.student-dashboard-hero::after {
   content: '';
   position: absolute;
   bottom: -45%;
   left: -8%;
   width: 240px;
   height: 240px;
   background: rgba(255, 255, 255, 0.05);
   border-radius: 50%;
   pointer-events: none;
}

.hero-content {
   position: relative;
   z-index: 2;
}

.hero-layout {
   display: flex;
   align-items: center;
   justify-content: space-between;
   gap: 22px;
   flex-wrap: wrap;
}

.hero-identity {
   display: flex;
   align-items: center;
   gap: 16px;
   min-width: 0;
   flex: 1 1 300px;
}

.dashboard-avatar {
   position: relative;
   display: inline-block;
   flex-shrink: 0;
}

.dashboard-avatar img {
   width: 68px;
   height: 68px;
   object-fit: cover;
   border: 3px solid rgba(255, 255, 255, 0.48);
   background: rgba(255, 255, 255, 0.16);
   padding: 2px;
   box-shadow: 0 4px 14px rgba(0, 0, 0, 0.14);
}

.hero-identity-text {
   min-width: 0;
   flex: 1;
}

.hero-greeting {
   font-size: 11px;
   opacity: 0.88;
   text-transform: uppercase;
   letter-spacing: 1.4px;
   margin-bottom: 3px;
   font-weight: 700;
}

.hero-name {
   font-family: 'Outfit', sans-serif;
   font-size: 26px;
   font-weight: 800;
   margin: 0 0 10px;
   line-height: 1.15;
   letter-spacing: -0.2px;
}

.hero-badges-wrap {
   display: flex;
   flex-wrap: wrap;
   gap: 7px;
   align-items: center;
}

.status-pill {
   display: inline-flex;
   align-items: center;
   gap: 6px;
   padding: 5px 12px;
   border-radius: 999px;
   font-size: 12px;
   font-weight: 600;
   letter-spacing: 0.2px;
   background: rgba(255, 255, 255, 0.18);
   border: 1px solid rgba(255, 255, 255, 0.28);
   color: #ffffff;
   line-height: 1.2;
}

.status-pill.partner-pill {
   background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
   border-color: rgba(255, 255, 255, 0.35);
   font-weight: 700;
   box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
}

.hero-meta-panel {
   display: flex;
   flex-direction: column;
   align-items: flex-end;
   gap: 10px;
   flex-shrink: 0;
}

.hero-id-card {
   background: rgba(255, 255, 255, 0.15);
   backdrop-filter: blur(10px);
   border: 1px solid rgba(255, 255, 255, 0.25);
   border-radius: 14px;
   padding: 10px 16px;
   min-width: 210px;
   text-align: left;
}

.hero-id-card.is-partner {
   background: rgba(245, 158, 11, 0.18);
   border-color: rgba(245, 158, 11, 0.42);
}

.hero-id-label {
   font-size: 10px;
   font-weight: 700;
   text-transform: uppercase;
   letter-spacing: 1px;
   opacity: 0.85;
   margin-bottom: 3px;
   display: flex;
   align-items: center;
   gap: 6px;
}

.hero-id-value {
   font-family: 'SFMono-Regular', 'Consolas', 'Courier New', monospace;
   font-size: 14.5px;
   font-weight: 800;
   letter-spacing: 0.8px;
   color: #ffffff;
   line-height: 1.25;
}

.hero-id-card.is-partner .hero-id-value {
   color: #fef08a;
}

.hero-actions-row {
   display: flex;
   align-items: center;
   gap: 8px;
}

.hero-action-btn {
   display: inline-flex;
   align-items: center;
   justify-content: center;
   gap: 6px;
   padding: 7px 14px;
   border-radius: 10px;
   font-size: 12.5px;
   font-weight: 700;
   text-decoration: none !important;
   transition: all 0.18s ease;
   line-height: 1.2;
   white-space: nowrap;
}

.hero-action-primary {
   background: #ffffff;
   color: #166534 !important;
   box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
}

.hero-action-primary:hover {
   transform: translateY(-1px);
   background: #f0fdf4;
}

.student-dashboard-hero.completed .hero-action-primary {
   color: #1e40af !important;
}

.student-dashboard-hero.partner .hero-action-primary {
   color: #0f172a !important;
}

.hero-action-ghost {
   background: rgba(255, 255, 255, 0.16);
   border: 1px solid rgba(255, 255, 255, 0.28);
   color: #ffffff !important;
}

.hero-action-ghost:hover {
   background: rgba(255, 255, 255, 0.25);
   transform: translateY(-1px);
}

/* ── Academic Details ── */
.academic-row {
   display: flex;
   justify-content: space-between;
   align-items: center;
   gap: 16px;
   flex-wrap: wrap;
   margin-top: 15px;
}

.academic-item {
   text-align: center;
   flex: 1;
   min-width: 100px;
}

.academic-item .value {
   font-family: 'Outfit', sans-serif;
   font-size: 26px;
   font-weight: 800;
   color: #253D4E;
   margin-bottom: 4px;
}

.academic-item .label {
   font-size: 12px;
   color: #94a3b8;
   font-weight: 600;
   text-transform: uppercase;
   letter-spacing: 0.5px;
}

.academic-divider {
   width: 1px;
   height: 45px;
   background: #f1f2f4;
}

/* Progress bar */
.progress-section {
   margin-top: 24px;
}
.progress-label {
   display: flex;
   justify-content: space-between;
   margin-bottom: 8px;
   font-size: 13px;
   color: #64748b;
   font-weight: 600;
}
.progress-bar-track {
   width: 100%;
   height: 8px;
   background: #f1f2f4;
   border-radius: 20px;
   overflow: hidden;
}
.progress-bar-fill {
   height: 100%;
   border-radius: 20px;
   transition: width 1.5s ease-in-out;
}
.progress-bar-fill.green {
   background: linear-gradient(90deg, #16a34a, #3bb77e);
}
.progress-bar-fill.blue {
   background: linear-gradient(90deg, #2563eb, #3b82f6);
}

.completion-badge {
   display: flex;
   align-items: center;
   gap: 14px;
   background: #f0fdf4;
   border: 1px solid #bbf7d0;
   padding: 16px 20px;
   border-radius: 14px;
   margin-top: 20px;
}
.completion-badge.alumni-badge {
   background: #eff6ff;
   border: 1px solid #bfdbfe;
}
.completion-badge .badge-icon {
   font-size: 26px;
}
.completion-badge .badge-text {
   font-size: 13.5px;
   color: #475569;
   line-height: 1.5;
}
.completion-badge .badge-text strong {
   display: block;
   font-family: 'Outfit', sans-serif;
   font-size: 15px;
   color: #253D4E;
   margin-bottom: 2px;
}

/* ── Stats Grid ── */
.stats-grid {
   display: grid;
   grid-template-columns: repeat(3, 1fr);
   gap: 20px;
   margin-bottom: 24px;
}

.stat-card {
   background: white;
   border-radius: 20px;
   padding: 24px;
   text-align: center;
   box-shadow: 0 10px 40px rgba(0, 0, 0, 0.02);
   border: 1px solid #f1f2f4;
   transition: all 0.25s ease;
}

.stat-card:hover {
   transform: translateY(-3px);
   box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
   border-color: #3bb77e;
}

.stat-card .stat-icon {
   font-size: 32px;
   margin-bottom: 10px;
   display: inline-block;
}

.stat-card .stat-value {
   font-family: 'Outfit', sans-serif;
   font-size: 30px;
   font-weight: 800;
   color: #253D4E;
   line-height: 1.1;
}

.stat-card .stat-label {
   font-size: 13px;
   color: #94a3b8;
   margin-top: 6px;
   font-weight: 600;
}

/* ── Quick Links ── */
.quick-links-grid {
   display: grid;
   grid-template-columns: repeat(5, 1fr);
   gap: 15px;
}

.quick-link-item {
   display: flex;
   align-items: center;
   gap: 12px;
   padding: 14px 16px;
   border-radius: 12px;
   color: #475569;
   text-decoration: none;
   transition: all 0.25s ease;
   font-weight: 600;
   font-size: 14px;
   border: 1px solid #f1f2f4;
   background: #ffffff;
}

.quick-link-item:hover {
   background: #fafbfc;
   border-color: #3BB77E;
   color: #3BB77E;
   text-decoration: none;
   transform: translateY(-3px);
   box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

@media (max-width: 1200px) {
   .quick-links-grid {
      grid-template-columns: repeat(3, 1fr);
   }
}

@media (max-width: 768px) {
   .quick-links-grid {
      grid-template-columns: repeat(2, 1fr);
   }
}

@media (max-width: 480px) {
   .quick-links-grid {
      grid-template-columns: 1fr;
   }
}


.quick-link-item .link-icon {
   width: 38px;
   height: 38px;
   border-radius: 10px;
   display: flex;
   align-items: center;
   justify-content: center;
   font-size: 18px;
   flex-shrink: 0;
}

.quick-link-item .link-icon.green { background: #f0fdf4; color: #16a34a; }
.quick-link-item .link-icon.blue { background: #eff6ff; color: #2563eb; }
.quick-link-item .link-icon.orange { background: #fff7ed; color: #ea580c; }
.quick-link-item .link-icon.purple { background: #faf5ff; color: #7c3aed; }
.quick-link-item .link-icon.red { background: #fdf2f8; color: #db2777; }

/* ── Responsive ── */
@media (max-width: 991px) {
   .dashboard-page-bg.account-mobile-padding {
      padding-top: 16px !important;
      padding-bottom: 36px !important;
   }
}

@media (max-width: 767px) {
   .student-dashboard-hero {
      padding: 18px 16px;
      border-radius: 18px;
      margin-bottom: 14px;
   }
   .hero-layout {
      flex-direction: column;
      align-items: stretch;
      gap: 14px;
   }
   .hero-identity {
      gap: 12px;
      flex: none;
   }
   .dashboard-avatar img {
      width: 54px;
      height: 54px;
      border-width: 2.5px;
   }
   .hero-greeting {
      font-size: 10px;
      letter-spacing: 1px;
   }
   .hero-name {
      font-size: 20px;
      margin-bottom: 7px;
   }
   .status-pill {
      padding: 4px 10px;
      font-size: 11px;
   }
   .hero-meta-panel {
      width: 100%;
      align-items: stretch;
      gap: 8px;
      padding-top: 12px;
      border-top: 1px solid rgba(255, 255, 255, 0.18);
   }
   .hero-id-card {
      min-width: 0;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 9px 12px;
   }
   .hero-id-label {
      margin-bottom: 0;
   }
   .hero-id-value {
      font-size: 13px;
   }
   .hero-actions-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      width: 100%;
   }
   .premium-dashboard-card {
      padding: 16px;
      border-radius: 16px;
      margin-bottom: 14px;
   }
   .premium-card-title {
      font-size: 12.5px;
      margin-bottom: 12px;
   }
   .stats-grid {
      grid-template-columns: repeat(3, 1fr) !important;
      gap: 8px !important;
      margin-bottom: 14px !important;
   }
   .stat-card {
      padding: 13px 6px !important;
      border-radius: 14px !important;
   }
   .stat-card .stat-icon {
      font-size: 20px !important;
      margin-bottom: 5px !important;
   }
   .stat-card .stat-value {
      font-size: 20px !important;
   }
   .stat-card .stat-label {
      font-size: 10.5px !important;
      margin-top: 3px !important;
   }
   .academic-row {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 8px;
      background: #f8fafc;
      border-radius: 12px;
      padding: 10px 8px;
      margin-top: 10px;
   }
   .academic-item {
      min-width: 0;
   }
   .academic-item .value {
      font-size: 18px;
   }
   .academic-item .label {
      font-size: 9.5px;
      letter-spacing: 0.3px;
   }
   .academic-divider {
      display: none;
   }
   .progress-section {
      margin-top: 16px;
   }
   .completion-badge {
      padding: 12px 14px;
      gap: 10px;
      margin-top: 14px;
      border-radius: 12px;
   }
   .completion-badge .badge-icon {
      font-size: 22px;
   }
   .completion-badge .badge-text {
      font-size: 12px;
   }
   .completion-badge .badge-text strong {
      font-size: 13.5px;
   }
   .quick-links-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 9px !important;
   }
   .quick-link-item {
      padding: 11px 10px;
      gap: 9px;
      font-size: 12.5px;
      border-radius: 12px;
   }
   .quick-link-item:last-child:nth-child(odd) {
      grid-column: span 2;
   }
   .quick-link-item .link-icon {
      width: 32px;
      height: 32px;
      border-radius: 9px;
      font-size: 15px;
   }
   .sg-partner-banner,
   .sg-partner-code-row {
      flex-wrap: wrap !important;
      gap: 10px !important;
      padding: 12px 14px !important;
   }
   .sg-partner-banner .ms-auto-mob {
      margin-left: 0 !important;
   }
}
</style>

<div class="page-content pt-50 pb-50 account-mobile-padding dashboard-page-bg">
   <div class="container">
      <div class="row">
         <div class="col-lg-12 m-auto">
            <div class="row">
               @include('front.user.dashboard_sidebar_menu')
               <div class="col-12 col-lg-9">
                  <div class="tab-content account dashboard-content pl-50 mobile-pl-50">
                     <div class="tab-pane fade active show" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab">

                        {{-- ═══ HERO BANNER ═══ --}}
                        @php
                           $isExisting = $user->isExistingStudent();
                           $isCompleted = $user->isCompletedStudent();
                           $studentStatus = $user->student_status;
                           $isPartner = ($user->status_identity === 'partner');
                           $heroClass = $isPartner ? 'partner' : ($isCompleted ? 'completed' : 'existing');

                           // Calculate progress
                           if ($user->year_of_admission && $user->year_of_completion) {
                              $totalYears = max(1, $user->year_of_completion - $user->year_of_admission);
                              $elapsed = max(0, min($totalYears, date('Y') - $user->year_of_admission));
                              $progress = round(($elapsed / $totalYears) * 100);
                           } else {
                              $totalYears = 0;
                              $elapsed = 0;
                              $progress = 0;
                           }
                        @endphp

                        <div class="student-dashboard-hero {{ $heroClass }}">
                           <div class="hero-content">
                              <div class="hero-layout">
                                 {{-- Left Zone: Avatar + Greeting + Name + Status Pills --}}
                                 <div class="hero-identity">
                                    <div class="dashboard-avatar">
                                       <img class="rounded-circle" src="{{ (!empty($user->photo)) ? url('front/assets/imgs/users/'.$user->photo) : url('front/assets/imgs/users/no_image.jpg') }}" alt="{{ $user->name }}">
                                       @if($isPartner)
                                       <span style="position: absolute; bottom: -2px; right: -2px; background: #f59e0b; color: #fff; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; border: 2px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.25);" title="Partner Account">
                                          <i class="fa-solid fa-crown"></i>
                                       </span>
                                       @endif
                                    </div>

                                    <div class="hero-identity-text">
                                       <div class="hero-greeting">
                                          @if($isPartner)
                                             Welcome back, Partner
                                          @elseif($user->status_identity === 'non-student')
                                             Welcome back, Non-Student
                                          @elseif($isCompleted)
                                             Welcome back, Alumni
                                          @else
                                             Welcome back, Student
                                          @endif
                                       </div>
                                       <div class="hero-name">{{ $user->name }}</div>

                                       <div class="hero-badges-wrap">
                                          @if($isPartner)
                                             <span class="status-pill partner-pill">
                                                <i class="fa-solid fa-handshake"></i> Verified Partner Institution
                                             </span>
                                             @if(!empty($user->institution))
                                             <span class="status-pill">
                                                <i class="fa-solid fa-building-columns"></i> {{ $user->institution }}
                                             </span>
                                             @endif
                                          @elseif($user->status_identity === 'non-student')
                                             <span class="status-pill">
                                                <i class="fa-solid fa-user"></i> Non-Student
                                             </span>
                                          @else
                                             @if($isCompleted)
                                                <span class="status-pill"><i class="fa-solid fa-graduation-cap"></i> Alumni &mdash; Completed</span>
                                             @elseif($isExisting)
                                                <span class="status-pill"><i class="fa-solid fa-graduation-cap"></i> Active Student</span>
                                             @else
                                                <span class="status-pill"><i class="fa-solid fa-user"></i> Member</span>
                                             @endif

                                             @if($user->resident_type === 'resident')
                                                <span class="status-pill">
                                                   <i class="fa-solid fa-building"></i> Resident Student
                                                </span>
                                             @elseif($user->resident_type === 'non-resident')
                                                <span class="status-pill">
                                                   <i class="fa-solid fa-house-user"></i> Non-Resident Student
                                                </span>
                                             @endif
                                          @endif
                                       </div>
                                    </div>
                                 </div>

                                 {{-- Right Zone: Frosted ID / Credential Card + Compact Quick Actions --}}
                                 <div class="hero-meta-panel">
                                    @if($isPartner)
                                       <div class="hero-id-card is-partner">
                                          <div class="hero-id-label"><i class="fa-solid fa-crown"></i> Partner Status</div>
                                          <div class="hero-id-value">PARTNER ACCREDITED</div>
                                       </div>
                                    @elseif($user->student_id)
                                       <div class="hero-id-card">
                                          <div class="hero-id-label"><i class="fa-solid fa-id-card"></i> {{ $isCompleted ? 'Alumni ID' : 'Student ID' }}</div>
                                          <div class="hero-id-value">{{ $user->student_id }}</div>
                                       </div>
                                    @else
                                       <div class="hero-id-card">
                                          <div class="hero-id-label"><i class="fa-solid fa-calendar-check"></i> Member Since</div>
                                          <div class="hero-id-value">{{ $user->created_at ? $user->created_at->format('M Y') : 'Active Member' }}</div>
                                       </div>
                                    @endif

                                    <div class="hero-actions-row">
                                       <a href="{{ route('shop.page') }}" class="hero-action-btn hero-action-primary">
                                          <i class="fa-solid fa-basket-shopping"></i> Shop Now
                                       </a>
                                       <a href="{{ route('user.account.page') }}" class="hero-action-btn hero-action-ghost">
                                          <i class="fa-solid fa-pen"></i> Edit Profile
                                       </a>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>

                        {{-- ═══ PARTNER OVERVIEW CARD ═══ --}}
                        @if($isPartner)
                        <div class="premium-dashboard-card" style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%); border-left: 5px solid #0284c7;">
                           <div class="premium-card-title" style="color: #0284c7;">
                              <i class="fa-solid fa-handshake" style="color: #0284c7; font-size: 18px;"></i> Partner Account Overview
                           </div>
                           <div class="sg-partner-banner" style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px; padding: 16px 20px; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 14px; border: 1px solid #bae6fd;">
                              <span style="font-size: 28px;">🤝</span>
                              <div>
                                 <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; color: #0284c7; font-weight: 800;">Account Status</div>
                                 <div style="font-size: 16px; font-weight: 800; color: #0f172a;">Official Institutional Partner</div>
                              </div>
                              <div class="ms-auto-mob" style="margin-left: auto;">
                                 <span class="badge bg-success text-white px-3 py-2" style="font-size: 12px; font-weight: 700; border-radius: 20px;">
                                    <i class="fa-solid fa-circle-check me-1"></i> Active Partner
                                 </span>
                              </div>
                           </div>
                           @if(!empty($user->institution))
                           <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px; padding: 14px 18px; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 4px solid #0284c7;">
                              <span style="font-size: 24px;">🏫</span>
                              <div>
                                 <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 700;">Partner Institution</div>
                                 <div style="font-size: 15px; font-weight: 800; color: #0f172a;">{{ $user->institution }}</div>
                              </div>
                           </div>
                           @endif
                           @if($user->referral_code)
                           <div class="sg-partner-code-row" style="display: flex; align-items: center; justify-content: space-between; padding: 14px 18px; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0;">
                              <div>
                                 <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700;">Partner Code</div>
                                 <div style="font-family: 'Courier New', monospace; font-size: 16px; font-weight: 800; color: #0284c7;">{{ $user->referral_code }}</div>
                              </div>
                              <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1" style="font-size: 12px; font-weight: 600; background: #e0f2fe; color: #0369a1;">
                                 Premium Partner Tier
                              </span>
                           </div>
                           @endif
                        </div>
                        @endif

                        {{-- ═══ ACADEMIC INFO CARD ═══ --}}
                        @if($user->year_of_admission && $user->year_of_completion)
                        <div class="premium-dashboard-card">
                           <div class="premium-card-title">
                              <i class="fa-solid fa-graduation-cap" style="color: #3bb77e;"></i> Academic Information
                           </div>
                           @if($user->institution || $user->hall)
                           <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-bottom: 18px;">
                              @if($user->institution)
                              <div style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; background: #f0fdf4; border-radius: 12px; border-left: 4px solid #16a34a;">
                                 <span style="font-size: 20px;">🏫</span>
                                 <div>
                                    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #94a3b8; font-weight: 700;">Institution</div>
                                    <div style="font-size: 14px; font-weight: 700; color: #253D4E;">{{ $user->institution }}</div>
                                 </div>
                              </div>
                              @endif

                              @if($user->hall)
                              <div style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; background: #f8fafc; border-radius: 12px; border-left: 4px solid #0284c7;">
                                 <span style="font-size: 20px;">{{ $user->resident_type === 'non-resident' ? '🏡' : '🏢' }}</span>
                                 <div>
                                    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #94a3b8; font-weight: 700;">
                                       {{ $user->resident_type === 'non-resident' ? 'Residence / Hostel' : 'Hall of Residence' }}
                                    </div>
                                    <div style="font-size: 14px; font-weight: 700; color: #253D4E;">{{ $user->hall }}</div>
                                 </div>
                              </div>
                              @endif
                           </div>
                           @endif
                           <div class="academic-row">
                              <div class="academic-item">
                                 <div class="value">{{ $user->year_of_admission }}</div>
                                 <div class="label">Admission Year</div>
                              </div>
                              <div class="academic-divider"></div>
                              <div class="academic-item">
                                 <div class="value">{{ $user->year_of_completion }}</div>
                                 <div class="label">Completion Year</div>
                              </div>
                              <div class="academic-divider"></div>
                              <div class="academic-item">
                                 <div class="value">{{ $totalYears }} <span style="font-size:14px;font-weight:400;color:#94a3b8;">yrs</span></div>
                                 <div class="label">Duration</div>
                              </div>
                           </div>

                           @if($isExisting)
                              {{-- Progress bar for existing students --}}
                              <div class="progress-section">
                                 <div class="progress-label">
                                    <span>Academic Progress</span>
                                    <span><strong>{{ $progress }}%</strong></span>
                                 </div>
                                 <div class="progress-bar-track">
                                    <div class="progress-bar-fill green" style="width: {{ $progress }}%;"></div>
                                 </div>
                              </div>

                              <div class="completion-badge">
                                 <span class="badge-icon">⏳</span>
                                 <div class="badge-text">
                                    <strong>Expected completion in {{ $user->year_of_completion }}</strong>
                                    {{ $user->year_of_completion - date('Y') }} year(s) remaining in your academic journey.
                                 </div>
                              </div>
                           @else
                              {{-- Completed bar for alumni --}}
                              <div class="progress-section">
                                 <div class="progress-label">
                                    <span>Academic Journey</span>
                                    <span><strong>100% Complete</strong></span>
                                 </div>
                                 <div class="progress-bar-track">
                                    <div class="progress-bar-fill blue" style="width: 100%;"></div>
                                 </div>
                              </div>

                              <div class="completion-badge alumni-badge">
                                 <span class="badge-icon">🎉</span>
                                 <div class="badge-text">
                                    <strong>Congratulations, Alumni!</strong>
                                    You completed your studies in {{ $user->year_of_completion }}. Your student ID has been updated to Alumni status.
                                 </div>
                              </div>
                           @endif
                        </div>
                        @endif

                        {{-- ═══ NON-STUDENT LOCATION INFO CARD ═══ --}}
                        @if($user->status_identity === 'non-student' && ($user->institution || $user->location || $user->hall))
                        <div class="premium-dashboard-card">
                           <div class="premium-card-title">
                              <i class="fa-solid fa-location-dot" style="color: #3bb77e;"></i> Delivery Location Details
                           </div>
                           <div style="display: flex; flex-direction: column; gap: 12px;">
                              @if($user->institution)
                              <div style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; background: #f0fdf4; border-radius: 12px; border-left: 4px solid #16a34a;">
                                 <span style="font-size: 20px;">🏫</span>
                                 <div>
                                    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #94a3b8; font-weight: 700;">Institution</div>
                                    <div style="font-size: 14.5px; font-weight: 700; color: #253D4E;">{{ $user->institution }}</div>
                                 </div>
                              </div>
                              @endif
                              @if($user->location || $user->hall)
                              <div style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; background: #f8fafc; border-radius: 12px; border-left: 4px solid #3b82f6;">
                                 <span style="font-size: 20px;">📍</span>
                                 <div>
                                    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #94a3b8; font-weight: 700;">Delivery Location / Office</div>
                                    <div style="font-size: 14.5px; font-weight: 700; color: #253D4E;">{{ $user->location ?? $user->hall }}</div>
                                 </div>
                              </div>
                              @endif
                           </div>
                        </div>
                        @endif

                        {{-- Coupons --}}
                        @php
                            $userCoupons = \App\Models\Coupon::where('user_id', Auth::id())
                                ->where('status', 1)
                                ->whereDate('coupon_validity', '>=', date('Y-m-d'))
                                ->get();
                        @endphp

                        @if($userCoupons->count() > 0)
                        <div class="card mb-4" style="border: 2px dashed #3BB77E; background-color: #f6fdf9; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 40px rgba(59, 183, 126, 0.04);">
                            <div class="card-body" style="padding: 24px;">
                                <div class="d-flex align-items-center" style="margin-bottom: 12px;">
                                    <span style="font-size: 24px; margin-right: 12px;">🎁</span>
                                    <div>
                                        <h5 style="color: #16a34a; font-weight: 700; margin-bottom: 2px; font-size: 16px; font-family: 'Outfit', sans-serif;">Your Personal Discount Coupon!</h5>
                                        <p class="text-muted mb-0" style="font-size: 12px;">Use this coupon code at checkout to apply your discount.</p>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap align-items-center mt-3" style="gap: 15px;">
                                    @foreach($userCoupons as $coupon)
                                    <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 12px 18px; display: inline-flex; align-items: center; gap: 12px; flex-wrap: wrap; box-shadow: 0 4px 12px rgba(0,0,0,0.02);">
                                        <span class="badge bg-success" style="font-size: 11px; font-weight: bold; padding: 6px 12px; color: #fff; border-radius: 20px;">{{ $coupon->coupon_discount }}% OFF</span>
                                        <code style="font-size: 14px; font-weight: 700; color: #16a34a; background: #f0fdf4; padding: 4px 10px; border-radius: 6px; border: 1px dashed #3BB77E; font-family: monospace;">{{ $coupon->coupon_name }}</code>
                                        <small class="text-muted" style="font-size: 11.5px; font-weight: 500;">Expires: {{ date('d M Y', strtotime($coupon->coupon_validity)) }}</small>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- ═══ ORDER STATS ═══ --}}
                        <div class="stats-grid">
                           <div class="stat-card">
                              <div class="stat-icon">📦</div>
                              <div class="stat-value">{{ $totalOrders ?? 0 }}</div>
                              <div class="stat-label">Total Orders</div>
                           </div>
                           <div class="stat-card">
                              <div class="stat-icon">⏳</div>
                              <div class="stat-value">{{ $pendingOrders ?? 0 }}</div>
                              <div class="stat-label">Pending</div>
                           </div>
                           <div class="stat-card">
                              <div class="stat-icon">✅</div>
                              <div class="stat-value">{{ $completedOrders ?? 0 }}</div>
                              <div class="stat-label">Delivered</div>
                           </div>
                        </div>

                        {{-- ═══ QUICK LINKS ═══ --}}
                        <div class="premium-dashboard-card">
                           <div class="premium-card-title">
                              <i class="fi fi-rs-lightning" style="color: #eab308;"></i> Quick Actions
                           </div>
                           <div class="quick-links-grid">
                              <a href="{{ route('user.order.page') }}" class="quick-link-item">
                                 <div class="link-icon green"><i class="fi fi-rs-order-history"></i></div>
                                 <span>View My Orders</span>
                              </a>
                              <a href="{{ route('user.track.order') }}" class="quick-link-item">
                                 <div class="link-icon blue"><i class="fi fi-rs-map-location-track"></i></div>
                                 <span>Track an Order</span>
                              </a>
                              <a href="{{ route('user.account.page') }}" class="quick-link-item">
                                 <div class="link-icon orange"><i class="fi-rs-user"></i></div>
                                 <span>Account Details</span>
                              </a>
                              <a href="{{ route('user.change.password') }}" class="quick-link-item">
                                 <div class="link-icon purple"><i class="fi fi-rr-lock"></i></div>
                                 <span>Change Password</span>
                              </a>
                              <a href="{{ route('return.order.page') }}" class="quick-link-item">
                                 <div class="link-icon red"><i class="fi fi-rr-truck-arrow-left"></i></div>
                                 <span>Return Orders</span>
                              </a>
                           </div>
                        </div>

                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection
