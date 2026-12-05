<!DOCTYPE html>
<html class="no-js" lang="en">
   <head>
      <meta charset="utf-8" />
      <title>Sign In — Smart Groceries &amp; Delivery</title>
      <meta http-equiv="x-ua-compatible" content="ie=edge" />
      <meta name="description" content="Login to your Smart Groceries student account" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <!-- Favicon -->
      <link rel="shortcut icon" type="image/x-icon" href="{{ asset('front/assets/imgs/theme/favicon.svg') }}" />
      <!-- Template CSS -->
      <link rel="stylesheet" href="{{ asset('front/assets/css/main.css?v=5.3') }}" />
      <link rel="stylesheet" href="{{ asset('front/assets/css/premium-select.css?v=' . (file_exists(public_path('front/assets/css/premium-select.css')) ? filemtime(public_path('front/assets/css/premium-select.css')) : '1.0')) }}" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" media="print" onload="this.media='all'" />

      <style>
         /* Prevent sticky-bar layout jump on short auth pages */
         .sticky-bar.stick {
            position: relative !important;
            top: auto !important;
            animation: none !important;
         }

         /* ── Redesigned Login Page ── */
         .sg-auth-stage {
            min-height: calc(100vh - 185px);
            padding: 34px 0 46px;
            background: linear-gradient(135deg, #f3fbf7 0%, #f8fafc 52%, #fdf7f4 100%);
            display: flex;
            align-items: center;
         }

         .sg-auth-card {
            max-width: 880px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid rgba(15, 23, 42, 0.07);
            box-shadow: 0 24px 60px -18px rgba(15, 23, 42, 0.16), 0 6px 20px -6px rgba(15, 23, 42, 0.06);
            overflow: hidden;
         }

         /* Left Brand Showcase Panel */
         .sg-auth-left {
            background: linear-gradient(155deg, #270d0d 0%, #3d1515 58%, #220b0b 100%);
            color: #ffffff;
            padding: 34px 30px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
         }

         .sg-auth-left::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 183, 126, 0.22) 0%, transparent 70%);
            bottom: -70px;
            right: -60px;
            pointer-events: none;
         }

         .sg-auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            position: relative;
            z-index: 2;
         }

         .sg-auth-brand-tile {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            padding: 5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
         }

         .sg-auth-brand-tile img {
            width: 100%;
            height: 100%;
            object-fit: contain;
         }

         .sg-auth-brand-name {
            font-size: 16px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
         }

         .sg-auth-brand-name span {
            color: #4ade80;
         }

         .sg-auth-brand-sub {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.65);
            font-weight: 600;
         }

         .sg-auth-pitch {
            font-size: 21px !important;
            font-weight: 800 !important;
            color: #ffffff !important;
            line-height: 1.3 !important;
            margin: 0 0 16px 0 !important;
            position: relative;
            z-index: 2;
         }

         .sg-auth-visual {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.28);
            margin-bottom: 18px;
            background: #ffffff;
            position: relative;
            z-index: 2;
         }

         .sg-auth-visual img {
            width: 100%;
            height: 138px;
            object-fit: cover;
            display: block;
         }

         .sg-auth-perks {
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
            display: flex;
            flex-direction: column;
            gap: 9px;
            position: relative;
            z-index: 2;
         }

         .sg-auth-perks li {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.85);
         }

         .sg-perk-check {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(59, 183, 126, 0.22);
            color: #4ade80;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
         }

         /* Right Form Panel */
         .sg-auth-right {
            padding: 36px 40px;
            background: #ffffff;
         }

         .sg-auth-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            color: #15803d;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
         }

         .sg-auth-title {
            font-size: 26px !important;
            font-weight: 800 !important;
            color: #253d4e !important;
            margin: 0 0 6px 0 !important;
            letter-spacing: -0.02em;
         }

         .sg-auth-subtitle {
            font-size: 14px;
            color: #64748b;
            margin: 0 0 24px 0;
         }

         .sg-auth-subtitle a {
            color: #3bb77e !important;
            font-weight: 700;
            text-decoration: none;
         }

         .sg-auth-subtitle a:hover {
            color: #15803d !important;
            text-decoration: underline;
         }

         .sg-field-group {
            margin-bottom: 16px;
         }

         .sg-field-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
         }

         .sg-input-wrap {
            position: relative;
         }

         .sg-input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            display: inline-flex;
            align-items: center;
            pointer-events: none;
            z-index: 2;
         }

         .sg-auth-input.form-control {
            height: 48px !important;
            padding: 0 14px 0 42px !important;
            border-radius: 12px !important;
            border: 1.5px solid #e2e8f0 !important;
            background: #f8fafc !important;
            color: #1e293b !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            box-shadow: none !important;
            transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease !important;
         }

         .sg-auth-input.form-control:focus {
            background: #ffffff !important;
            border-color: #3bb77e !important;
            box-shadow: 0 0 0 4px rgba(59, 183, 126, 0.15) !important;
         }

         .sg-auth-input.is-invalid {
            border-color: #ef4444 !important;
            background: #fef2f2 !important;
         }

         .password-wrapper input {
            padding-right: 46px !important;
         }

         .password-wrapper input.is-invalid,
         .password-wrapper input.is-valid {
            background-image: none !important;
            padding-right: 46px !important;
         }

         .password-toggle-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none !important;
            border: none !important;
            cursor: pointer;
            color: #64748b !important;
            padding: 4px !important;
            z-index: 5;
            display: inline-flex;
            align-items: center;
            transition: color 0.16s ease;
         }

         .password-toggle-btn:hover {
            color: #3bb77e !important;
         }

         .sg-auth-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 6px 0 22px;
         }

         .sg-remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            margin: 0;
         }

         .sg-remember-label input {
            width: 16px;
            height: 16px;
            accent-color: #3bb77e;
            cursor: pointer;
         }

         .sg-forgot-link {
            font-size: 13px;
            font-weight: 700;
            color: #3bb77e !important;
            text-decoration: none;
         }

         .sg-forgot-link:hover {
            color: #15803d !important;
            text-decoration: underline;
         }

         .sg-auth-submit {
            width: 100%;
            height: 48px !important;
            padding: 0 24px !important;
            border: none !important;
            border-radius: 12px !important;
            background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
            color: #ffffff !important;
            font-size: 15px !important;
            font-weight: 700 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(59, 183, 126, 0.3) !important;
            transition: filter 0.16s ease, transform 0.16s ease, box-shadow 0.16s ease !important;
         }

         .sg-auth-submit:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(59, 183, 126, 0.42) !important;
         }

         .sg-auth-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 12px;
            padding: 11px 14px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
         }

         .sg-field-error {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #dc2626;
            margin-top: 5px;
         }

         .sg-auth-footer-note {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 12.5px;
            color: #64748b;
         }

         .sg-auth-footer-note a {
            color: #253d4e;
            font-weight: 700;
            text-decoration: none;
         }

         .sg-auth-footer-note a:hover {
            color: #3bb77e;
         }

         @media (max-width: 991px) {
            html, body {
               overflow-x: hidden;
            }
            .sg-auth-stage {
               padding: 20px 0 36px;
               overflow-x: hidden;
            }
            .sg-auth-card,
            .sg-auth-right,
            .sg-input-wrap {
               min-width: 0;
               max-width: 100%;
            }
            .sg-auth-right {
               padding: 28px 22px;
            }
            input:not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="file"]):not([type="hidden"]):not([type="submit"]):not([type="button"]),
            select,
            textarea {
               font-size: 16px !important;
               line-height: 1.4 !important;
               touch-action: manipulation;
            }
            .sg-auth-input.form-control {
               height: 48px !important;
               padding: 0 14px 0 42px !important;
               box-sizing: border-box !important;
            }
            .password-wrapper input {
               padding-right: 46px !important;
            }
            .sg-auth-input.form-control::placeholder {
               font-size: 14px !important;
            }
         }

         /* ── Account Status Modal ── */
         .account-status-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            animation: fadeInOverlay 0.4s ease forwards;
         }
         @keyframes fadeInOverlay { to { opacity: 1; } }
         .account-status-modal {
            background: #ffffff;
            border-radius: 20px;
            width: 90%;
            max-width: 460px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            transform: scale(0.85) translateY(24px);
            opacity: 0;
            animation: popInModal 0.45s cubic-bezier(0.34, 1.56, 0.64, 1) 0.1s forwards;
         }
         @keyframes popInModal { to { transform: scale(1) translateY(0); opacity: 1; } }
         .account-status-modal .modal-accent { height: 6px; width: 100%; }
         .account-status-modal .modal-accent.suspended { background: linear-gradient(90deg, #f59e0b, #f97316, #ef4444); }
         .account-status-modal .modal-accent.disabled { background: linear-gradient(90deg, #ef4444, #dc2626, #991b1b); }
         .account-status-modal .modal-body-content { padding: 36px 32px 28px; text-align: center; }
         .account-status-modal .status-icon-wrap {
            width: 76px; height: 76px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; position: relative;
         }
         .account-status-modal .status-icon-wrap.suspended { background: linear-gradient(135deg, #fef3c7, #fde68a); }
         .account-status-modal .status-icon-wrap.disabled { background: linear-gradient(135deg, #fee2e2, #fecaca); }
         .account-status-modal .status-icon-wrap svg { width: 34px; height: 34px; }
         .account-status-modal .status-icon-wrap.suspended svg { color: #d97706; }
         .account-status-modal .status-icon-wrap.disabled svg { color: #dc2626; }
         .status-icon-wrap .pulse-ring {
            position: absolute; width: 100%; height: 100%; border-radius: 50%;
            animation: pulseRing 2s ease-out infinite;
         }
         .status-icon-wrap.suspended .pulse-ring { border: 2px solid rgba(245, 158, 11, 0.4); }
         .status-icon-wrap.disabled .pulse-ring { border: 2px solid rgba(239, 68, 68, 0.4); }
         @keyframes pulseRing { 0% { transform: scale(1); opacity: 1; } 100% { transform: scale(1.5); opacity: 0; } }
         .account-status-modal h3 { font-size: 22px; font-weight: 700; color: #1f2937; margin-bottom: 10px; }
         .account-status-modal .status-message { font-size: 14.5px; color: #6b7280; line-height: 1.6; margin-bottom: 22px; }
         .account-status-modal .info-card {
            border-radius: 12px; padding: 14px 18px; margin-bottom: 24px;
            display: flex; align-items: flex-start; gap: 12px; text-align: left;
         }
         .account-status-modal .info-card.suspended { background: #fffbeb; border: 1px solid #fde68a; }
         .account-status-modal .info-card.disabled { background: #fef2f2; border: 1px solid #fecaca; }
         .account-status-modal .info-card svg { width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px; }
         .account-status-modal .info-card.suspended svg { color: #d97706; }
         .account-status-modal .info-card.disabled svg { color: #dc2626; }
         .account-status-modal .info-card p { font-size: 13px; color: #4b5563; margin: 0; line-height: 1.5; }
         .account-status-modal .modal-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; padding: 13px 22px; border: none; border-radius: 12px;
            font-size: 15px; font-weight: 600; color: #fff; text-decoration: none;
         }
         .account-status-modal .modal-btn.suspended { background: linear-gradient(135deg, #f59e0b, #d97706); }
         .account-status-modal .modal-btn.disabled { background: linear-gradient(135deg, #ef4444, #dc2626); }
         .account-status-modal .contact-link { display: block; margin-top: 14px; font-size: 13px; color: #9ca3af; text-decoration: none; }
      </style>
   </head>
   <body>
      @include('front.body.pre_loader')
      @include('front.body.header')

      <main class="main sg-auth-stage">
         <div class="container">
            <div class="sg-auth-card">
               <div class="row g-0 align-items-stretch">
                  {{-- Left Brand & Campus Showcase --}}
                  <div class="col-lg-5 d-none d-lg-block">
                     <div class="sg-auth-left">
                        <div>
                           <div class="sg-auth-brand">
                              <span class="sg-auth-brand-tile">
                                 <img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" />
                              </span>
                              <div>
                                 <div class="sg-auth-brand-name">Smart <span>Groceries</span></div>
                                 <div class="sg-auth-brand-sub">Campus Express Delivery</div>
                              </div>
                           </div>

                           <h2 class="sg-auth-pitch">Fresh groceries, delivered right to your hostel.</h2>

                           <div class="sg-auth-visual">
                              <img src="{{ asset('front/assets/imgs/page/login-m.jpg') }}" alt="Smart Groceries Delivery" loading="lazy" />
                           </div>
                        </div>

                        <ul class="sg-auth-perks">
                           <li>
                              <span class="sg-perk-check">
                                 <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                              </span>
                              <span>Fast campus &amp; hostel doorstep delivery</span>
                           </li>
                           <li>
                              <span class="sg-perk-check">
                                 <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                              </span>
                              <span>Student-friendly prices &amp; daily deals</span>
                           </li>
                           <li>
                              <span class="sg-perk-check">
                                 <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                              </span>
                              <span>Easy Mobile Money &amp; live order tracking</span>
                           </li>
                        </ul>
                     </div>
                  </div>

                  {{-- Right Sign-In Form --}}
                  <div class="col-lg-7 col-12">
                     <div class="sg-auth-right">
                        <span class="sg-auth-badge">Welcome back 👋</span>
                        <h1 class="sg-auth-title">Sign in to your account</h1>
                        <p class="sg-auth-subtitle">
                           Don’t have an account yet? <a href="{{ route('register') }}">Create one free</a>
                        </p>

                        <form id="myForm_type" method="post" action="{{ route('login') }}">
                           @csrf

                           @if (session('status'))
                              <div class="sg-auth-alert" style="background:#f0fdf4; border-color:#bbf7d0; color:#15803d;">
                                 <i class="fi-rs-check"></i>
                                 <span>{{ session('status') }}</span>
                              </div>
                           @endif

                           @if (session('error'))
                              <div class="sg-auth-alert">
                                 <i class="fi-rs-info"></i>
                                 <span>{{ session('error') }}</span>
                              </div>
                           @endif

                           <div class="form-group sg-field-group">
                              <label for="email" class="sg-field-label">Username or Email</label>
                              <div class="sg-input-wrap">
                                 <span class="sg-input-icon" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                       <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                       <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                 </span>
                                 <input type="text"
                                        id="email"
                                        required
                                        name="email"
                                        value="{{ old('email') }}"
                                        autocomplete="username"
                                        placeholder="Enter your username or email"
                                        class="form-control sg-auth-input @error('email') is-invalid @enderror" />
                              </div>
                              @error('email')
                                 <span class="sg-field-error">{{ $message }}</span>
                              @enderror
                           </div>

                           <div class="form-group sg-field-group">
                              <label for="password" class="sg-field-label">Password</label>
                              <div class="sg-input-wrap password-wrapper">
                                 <span class="sg-input-icon" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                       <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                       <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                    </svg>
                                 </span>
                                 <input required
                                        type="password"
                                        id="password"
                                        name="password"
                                        autocomplete="current-password"
                                        placeholder="Enter your password"
                                        class="form-control sg-auth-input @error('password') is-invalid @enderror" />
                                 <button type="button" class="password-toggle-btn" onclick="togglePassword('password', this)" title="Show password" aria-label="Toggle password visibility">
                                    <svg class="eye-open" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <svg class="eye-closed" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                                 </button>
                              </div>
                              @error('password')
                                 <span class="sg-field-error">{{ $message }}</span>
                              @enderror
                           </div>

                           <div class="sg-auth-options">
                              <label class="sg-remember-label">
                                 <input type="checkbox" name="remember" checked />
                                 <span>Keep me signed in</span>
                              </label>
                              <a class="sg-forgot-link" href="{{ route('password.request') }}">Forgot password?</a>
                           </div>

                           <button type="submit" class="sg-auth-submit" name="login">
                              <span>Sign In</span>
                              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                 <line x1="5" y1="12" x2="19" y2="12"></line>
                                 <polyline points="12 5 19 12 12 19"></polyline>
                              </svg>
                           </button>
                        </form>

                        <div class="sg-auth-footer-note">
                           Need help signing in? Call <a href="tel:0548795583">{{ optional($setting)->support_phone ?? '0548795583' }}</a> or <a href="{{ url('/') }}">return to store</a>.
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </main>

      {{-- ── Premium Account Status Modal ── --}}
      @if(Session::has('account_status'))
      @php $accountStatus = Session::get('account_status'); @endphp
      <div class="account-status-overlay" id="accountStatusOverlay">
         <div class="account-status-modal">
            <div class="modal-accent {{ $accountStatus }}"></div>
            <div class="modal-body-content">
               <div class="status-icon-wrap {{ $accountStatus }}">
                  <div class="pulse-ring"></div>
                  @if($accountStatus === 'suspended')
                     <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="10" y1="15" x2="10" y2="9"></line>
                        <line x1="14" y1="15" x2="14" y2="9"></line>
                     </svg>
                  @else
                     <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                     </svg>
                  @endif
               </div>

               <h3>{{ $accountStatus === 'suspended' ? 'Account Suspended' : 'Account Disabled' }}</h3>

               <p class="status-message">
                  @if($accountStatus === 'suspended')
                     Your account has been temporarily suspended by an administrator. Access to all services is currently restricted.
                  @else
                     Your account has been permanently disabled by an administrator. You no longer have access to this platform.
                  @endif
               </p>

               <div class="info-card {{ $accountStatus }}">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                     <circle cx="12" cy="12" r="10"></circle>
                     <line x1="12" y1="8" x2="12" y2="12"></line>
                     <line x1="12" y1="16" x2="12.01" y2="16"></line>
                  </svg>
                  <p>
                     @if($accountStatus === 'suspended')
                        This may be due to a policy violation or security concern. Please reach out to our support team to resolve this and restore your account access.
                     @else
                        This action is permanent unless reversed by an administrator. If you believe this was done in error, please contact our support team immediately.
                     @endif
                  </p>
               </div>

               <a href="mailto:{{ optional($setting)->email ?? 'info@smartgroceries.org' }}" class="modal-btn {{ $accountStatus }}">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                     <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                     <polyline points="22,6 12,13 2,6"></polyline>
                  </svg>
                  Contact Support
               </a>

               <a href="{{ url('/') }}" class="contact-link">&larr; Return to Homepage</a>
            </div>
         </div>
      </div>
      @endif

      <!-- Core JS -->
      <script src="{{ asset('front/assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
      <script src="{{ asset('front/assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/jquery.vticker-min.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/plugins/scrollup.js') }}" defer></script>
      <script src="{{ asset('front/assets/js/main.js?v=' . (file_exists(public_path('front/assets/js/main.js')) ? filemtime(public_path('front/assets/js/main.js')) : '5.7')) }}" defer></script>
      <script src="{{ asset('front/assets/js/script.js?v=' . (file_exists(public_path('front/assets/js/script.js')) ? filemtime(public_path('front/assets/js/script.js')) : '2.1')) }}" defer></script>
      <script src="{{ asset('front/assets/js/premium-select.js?v=' . (file_exists(public_path('front/assets/js/premium-select.js')) ? filemtime(public_path('front/assets/js/premium-select.js')) : '1.0')) }}" defer></script>
      <script src="{{ asset('front/assets/js/validate.js') }}" defer></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" defer></script>

      <script type="text/javascript">
         function togglePassword(inputId, btn) {
            var input = document.getElementById(inputId);
            var eyeOpen = btn.querySelector('.eye-open');
            var eyeClosed = btn.querySelector('.eye-closed');

            if (input.type === 'password') {
               input.type = 'text';
               eyeOpen.style.display = 'none';
               eyeClosed.style.display = 'inline';
            } else {
               input.type = 'password';
               eyeOpen.style.display = 'inline';
               eyeClosed.style.display = 'none';
            }
         }

         document.addEventListener("DOMContentLoaded", function () {
            @if(Session::has('message'))
               if (typeof toastr !== 'undefined') {
                  var type = "{{ Session::get('alert-type','info') }}";
                  switch(type){
                     case 'info': toastr.info("{{ Session::get('message') }}"); break;
                     case 'success': toastr.success("{{ Session::get('message') }}"); break;
                     case 'warning': toastr.warning("{{ Session::get('message') }}"); break;
                     case 'error': toastr.error("{{ Session::get('message') }}"); break;
                  }
               }
            @endif

            if (typeof jQuery !== 'undefined' && jQuery.fn.validate) {
               jQuery('#myForm_type').validate({
                  rules: {
                     email: { required: true },
                     password: { required: true }
                  },
                  messages: {
                     email: { required: 'Please enter your email or username' },
                     password: { required: 'Please enter your password' }
                  },
                  errorElement: 'span',
                  errorPlacement: function (error, element) {
                     error.addClass('sg-field-error');
                     element.closest('.sg-field-group').append(error);
                  },
                  highlight: function (element) { jQuery(element).addClass('is-invalid'); },
                  unhighlight: function (element) { jQuery(element).removeClass('is-invalid'); }
               });
            }
         });
      </script>

      @php
          try {
              $sessionId = session()->getId();
              $url = request()->fullUrl();
              $visitCacheKey = 'chat_visit_' . md5($sessionId . '|' . $url);

              if (\Illuminate\Support\Facades\Cache::add($visitCacheKey, 1, 300)) {
                  \Illuminate\Support\Facades\DB::table('chat_visitor_logs')->insert([
                      'ip_address' => request()->ip(),
                      'session_id' => $sessionId,
                      'url' => $url,
                      'chat_started' => false,
                      'chat_answered' => false,
                      'created_at' => now(),
                      'updated_at' => now(),
                  ]);
              }
          } catch (\Exception $e) {}
      @endphp

      <!--Start of Tawk.to Script-->
      <script type="text/javascript">
      var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
      Tawk_API.customStyle = {
          visibility : {
              desktop : { position : 'br', xOffset : 15, yOffset : 15 },
              mobile : { position : 'br', xOffset : 15, yOffset : 160 }
          }
      };
      (function(){
      var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
      s1.async=true;
      s1.src='https://embed.tawk.to/6a4fa09ba6558f1d451fdc7b/1jt3gmors';
      s1.charset='UTF-8';
      s1.setAttribute('crossorigin','*');
      s0.parentNode.insertBefore(s1,s0);
      })();
      </script>
      <!--End of Tawk.to Script-->
   </body>
</html>
