<!DOCTYPE html>
<html class="no-js" lang="en">
   <head>
      <meta charset="utf-8" />
      <title>Create Account — Smart Groceries &amp; Delivery</title>
      <meta http-equiv="x-ua-compatible" content="ie=edge" />
      <meta name="description" content="Create your Smart Groceries student account" />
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

         .sg-reg-stage {
            min-height: calc(100vh - 185px);
            padding: 30px 0 46px;
            background: linear-gradient(135deg, #f3fbf7 0%, #f8fafc 52%, #fdf7f4 100%);
            display: flex;
            align-items: center;
         }

         .sg-reg-card {
            max-width: 980px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid rgba(15, 23, 42, 0.07);
            box-shadow: 0 24px 60px -18px rgba(15, 23, 42, 0.16), 0 6px 20px -6px rgba(15, 23, 42, 0.06);
            overflow: hidden;
         }

         /* Left Form Panel */
         .sg-reg-form-pane {
            padding: 32px 36px;
            background: #ffffff;
         }

         .sg-reg-badge {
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
            margin-bottom: 10px;
         }

         .sg-reg-title {
            font-size: 25px !important;
            font-weight: 800 !important;
            color: #253d4e !important;
            margin: 0 0 5px 0 !important;
            letter-spacing: -0.02em;
         }

         .sg-reg-subtitle {
            font-size: 13.5px;
            color: #64748b;
            margin: 0 0 22px 0;
         }

         .sg-reg-subtitle a {
            color: #3bb77e !important;
            font-weight: 700;
            text-decoration: none;
         }

         .sg-reg-subtitle a:hover {
            color: #15803d !important;
            text-decoration: underline;
         }

         .sg-reg-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
         }

         .sg-field-group.form-group {
            margin-bottom: 14px !important;
         }

         .sg-field-label,
         .form-label-sm {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
            letter-spacing: 0.01em;
         }

         .sg-reg-input.form-control,
         .sg-reg-select.form-control,
         select.institution-select,
         select.status-identity-select {
            height: 45px !important;
            border-radius: 11px !important;
            border: 1.5px solid #e2e8f0 !important;
            background-color: #f8fafc !important;
            color: #1e293b !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            padding: 0 14px !important;
            box-shadow: none !important;
            width: 100%;
            transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease !important;
         }

         .sg-reg-select.form-control,
         select.institution-select,
         select.status-identity-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            padding-right: 36px !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 12px center !important;
            background-size: 14px !important;
            cursor: pointer;
         }

         .sg-reg-input.form-control:focus,
         .sg-reg-select.form-control:focus,
         select.institution-select:focus,
         select.status-identity-select:focus {
            background-color: #ffffff !important;
            border-color: #3bb77e !important;
            box-shadow: 0 0 0 3.5px rgba(59, 183, 126, 0.15) !important;
            outline: none !important;
         }

         .sg-reg-input.is-invalid,
         .sg-reg-select.is-invalid {
            border-color: #ef4444 !important;
            background-color: #fef2f2 !important;
         }

         /* Password Toggle */
         .password-wrapper {
            position: relative;
         }
         .password-wrapper input {
            padding-right: 44px !important;
         }
         .password-wrapper input.is-invalid,
         .password-wrapper input.is-valid {
            background-image: none !important;
            padding-right: 44px !important;
         }
         .password-toggle-btn {
            position: absolute;
            right: 10px;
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

         /* Year Select Group & Info Note */
         .year-select-group {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
         }

         .student-info-note {
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            border-left: 3.5px solid #3bb77e;
            padding: 10px 13px;
            border-radius: 10px;
            margin-bottom: 12px;
            font-size: 12.5px;
            color: #334155;
            line-height: 1.45;
         }
         .student-info-note strong {
            color: #15803d;
         }

         .sg-reg-privacy {
            font-size: 12px;
            color: #64748b;
            margin: 6px 0 16px;
            line-height: 1.5;
         }

         .sg-reg-submit {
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

         .sg-reg-submit:hover:not(:disabled) {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(59, 183, 126, 0.42) !important;
         }

         .sg-reg-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
         }

         /* Right Showcase Panel */
         .sg-reg-side {
            background: linear-gradient(155deg, #270d0d 0%, #3d1515 58%, #220b0b 100%);
            color: #ffffff;
            padding: 34px 28px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
         }

         .sg-reg-side::after {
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

         .sg-side-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            position: relative;
            z-index: 2;
         }

         .sg-side-tile {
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

         .sg-side-tile img {
            width: 100%;
            height: 100%;
            object-fit: contain;
         }

         .sg-side-brand-name {
            font-size: 16px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
         }

         .sg-side-brand-name span {
            color: #4ade80;
         }

         .sg-side-brand-sub {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.65);
            font-weight: 600;
         }

         .sg-side-heading {
            font-size: 21px !important;
            font-weight: 800 !important;
            color: #ffffff !important;
            line-height: 1.3 !important;
            margin: 0 0 16px 0 !important;
            position: relative;
            z-index: 2;
         }

         .sg-side-visual {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.28);
            margin-bottom: 18px;
            position: relative;
            z-index: 2;
         }

         .sg-side-visual img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
         }

         .sg-side-perks {
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
            display: flex;
            flex-direction: column;
            gap: 9px;
            position: relative;
            z-index: 2;
         }

         .sg-side-perks li {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.86);
         }

         .sg-perk-dot {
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

         @media (max-width: 991px) {
            html, body {
               overflow-x: hidden;
            }
            .sg-reg-stage {
               overflow-x: hidden;
            }
            .sg-reg-card,
            .sg-reg-form-pane,
            .sg-field-group {
               min-width: 0;
               max-width: 100%;
            }
            input:not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="file"]):not([type="hidden"]):not([type="submit"]):not([type="button"]),
            select,
            textarea {
               font-size: 16px !important;
               line-height: 1.4 !important;
               touch-action: manipulation;
            }
            .sg-reg-input.form-control,
            .sg-reg-select.form-control,
            select.institution-select,
            select.status-identity-select {
               height: 45px !important;
               box-sizing: border-box !important;
            }
            .sg-reg-input.form-control::placeholder {
               font-size: 13.5px !important;
            }
         }

         @media (max-width: 767px) {
            .sg-reg-stage {
               padding: 18px 0 36px;
            }
            .sg-reg-form-pane {
               padding: 24px 18px;
            }
            .sg-reg-grid-2,
            .year-select-group {
               grid-template-columns: 1fr;
               gap: 0;
            }
         }
      </style>
   </head>
   <body>
      @include('front.body.pre_loader')
      @include('front.body.header')

      @php
         $siteSetting = \App\Models\SiteSetting::cached();
         $showStatusIdentity = $siteSetting ? (bool)$siteSetting->show_status_identity : true;
         $showStudent = $siteSetting ? (bool)($siteSetting->show_status_student ?? true) : true;
         $showNonStudent = $siteSetting ? (bool)($siteSetting->show_status_non_student ?? false) : false;
         $showPartner = $siteSetting ? (bool)($siteSetting->show_status_partner ?? true) : true;
         $turnstileService = app(\App\Services\TurnstileService::class);
         $turnstileActive = $turnstileService->isActive();
         $turnstileSiteKey = $turnstileService->siteKey();
      @endphp

      <main class="main sg-reg-stage">
         <div class="container">
            <div class="sg-reg-card">
               <form id="myForm_type" method="post" action="{{ route('register') }}">
                  @csrf
                  <input type="hidden" name="ref" value="{{ old('ref', request()->query('ref')) }}">
                  <input type="hidden" name="{{ \App\Services\RegistrationGuard::timestampFieldName() }}" value="{{ \App\Services\RegistrationGuard::generateTimestampToken() }}">
                  <div style="position:absolute;left:-9999px;top:-9999px;width:1px;height:1px;overflow:hidden;opacity:0;pointer-events:none;" aria-hidden="true">
                     <label for="sg_hp_website">Website</label>
                     <input type="text" id="sg_hp_website" name="{{ \App\Services\RegistrationGuard::honeypotFieldName() }}" value="" tabindex="-1" autocomplete="off" data-honeypot="1">
                  </div>

                  <div class="row g-0 align-items-stretch">
                     {{-- Left Form Pane --}}
                     <div class="col-lg-7 col-12">
                        <div class="sg-reg-form-pane">
                           <span class="sg-reg-badge">🎓 Join Smart Groceries</span>
                           <h1 class="sg-reg-title">Create your account</h1>
                           <p class="sg-reg-subtitle">
                              Already have an account? <a href="{{ route('login') }}">Sign in here</a>
                           </p>

                           {{-- Name & Email Row --}}
                           <div class="sg-reg-grid-2">
                              <div class="form-group sg-field-group">
                                 <label for="name" class="sg-field-label">Full Name</label>
                                 <input type="text" required maxlength="80" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Kwame Mensah" class="form-control sg-reg-input @error('name') is-invalid @enderror" />
                                 @error('name')
                                    <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                 @enderror
                              </div>

                              <div class="form-group sg-field-group">
                                 <label for="email" class="sg-field-label">Email Address</label>
                                 <input type="email" required id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" class="form-control sg-reg-input @error('email') is-invalid @enderror" />
                                 @error('email')
                                    <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                 @enderror
                                 <div id="email_feedback" style="display: none; color: #dc2626; font-size: 12px; margin-top: 5px; font-weight: 600;">
                                    This email has already been taken.
                                 </div>
                              </div>
                           </div>

                           {{-- Status Identity --}}
                           @if(!$showStatusIdentity)
                              <input type="hidden" name="status_identity" id="status_identity" value="student">
                           @else
                              <div class="form-group sg-field-group">
                                 <label for="status_identity" class="sg-field-label">Who are you?</label>
                                 <select name="status_identity" id="status_identity" class="form-control sg-reg-select status-identity-select @error('status_identity') is-invalid @enderror" required>
                                    <option value="" disabled {{ old('status_identity') === null ? 'selected' : '' }}>-- Select Status Identity --</option>
                                    @if($showStudent)
                                       <option value="student" {{ old('status_identity') == 'student' ? 'selected' : '' }}>Student</option>
                                    @endif
                                    @if($showNonStudent)
                                       <option value="non-student" {{ old('status_identity') == 'non-student' ? 'selected' : '' }}>Non-Student</option>
                                    @endif
                                    @if($showPartner)
                                       <option value="partner" {{ old('status_identity') == 'partner' ? 'selected' : '' }}>Partner</option>
                                    @endif
                                 </select>
                                 @error('status_identity')
                                    <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                 @enderror
                              </div>
                           @endif

                           {{-- Institution Container --}}
                           <div id="institution-container" style="display: none;">
                              <div class="form-group sg-field-group">
                                 <label for="institution" class="sg-field-label">Institution / Campus</label>
                                 <select name="institution" id="institution" class="form-control sg-reg-select institution-select @error('institution') is-invalid @enderror">
                                    <option value="" disabled {{ old('institution') === null ? 'selected' : '' }}>-- Select Institution --</option>
                                    @foreach($institutions as $inst)
                                       <option value="{{ $inst->district_name }}" data-id="{{ $inst->id }}" {{ old('institution') == $inst->district_name ? 'selected' : '' }}>{{ $inst->district_name }}</option>
                                    @endforeach
                                 </select>
                                 @error('institution')
                                    <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                 @enderror
                              </div>
                           </div>

                           {{-- Non-Student Options --}}
                           <div id="non-student-options-container" style="display: none;">
                              <div class="form-group sg-field-group">
                                 <label for="location" class="sg-field-label">Delivery Location</label>
                                 <select name="location" id="location" class="form-control sg-reg-select institution-select @error('location') is-invalid @enderror">
                                    <option value="" disabled {{ old('location') === null ? 'selected' : '' }}>-- Select Location --</option>
                                 </select>
                                 @error('location')
                                    <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                 @enderror
                              </div>
                           </div>

                           {{-- Partner Options --}}
                           <div id="partner-options-container" style="display: none;">
                              <div class="form-group sg-field-group">
                                 <label for="partner_resident_type" class="sg-field-label">Location Type</label>
                                 <select name="resident_type" id="partner_resident_type" class="form-control sg-reg-select institution-select @error('resident_type') is-invalid @enderror">
                                    <option value="" disabled {{ old('resident_type') === null ? 'selected' : '' }}>-- Select Location Type --</option>
                                    <option value="resident" {{ old('resident_type') == 'resident' ? 'selected' : '' }}>Resident (On-Campus Hall)</option>
                                    <option value="non-resident" {{ old('resident_type') == 'non-resident' ? 'selected' : '' }}>Non-Resident (Off-Campus / Hostel / Residence)</option>
                                    <option value="location" {{ old('resident_type') == 'location' ? 'selected' : '' }}>Location for Non-Students</option>
                                 </select>
                                 @error('resident_type')
                                    <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                 @enderror
                              </div>
                           </div>

                           {{-- Student Options --}}
                           <div id="student-options-container" style="display: none;">
                              <div class="form-group sg-field-group">
                                 <label for="resident_type" class="sg-field-label">Residence Type</label>
                                 <select name="resident_type" id="resident_type" class="form-control sg-reg-select @error('resident_type') is-invalid @enderror">
                                    <option value="" disabled {{ old('resident_type') === null ? 'selected' : '' }}>-- Select Resident Type --</option>
                                    <option value="resident" {{ old('resident_type') == 'resident' ? 'selected' : '' }}>Resident (On-Campus Hall)</option>
                                    <option value="non-resident" {{ old('resident_type') == 'non-resident' ? 'selected' : '' }}>Non-Resident (Off-Campus Hostel)</option>
                                 </select>
                                 @error('resident_type')
                                    <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                 @enderror
                              </div>

                              <div id="student-fields-group">
                                 <div class="student-info-note">
                                    <strong>📚 Campus Student:</strong> Select your academic admission and expected completion years.
                                 </div>
                                 <div class="year-select-group">
                                    <div class="form-group sg-field-group">
                                       <label for="year_of_admission" class="form-label-sm">Year of Admission</label>
                                       <select name="year_of_admission" id="year_of_admission" class="form-control sg-reg-select @error('year_of_admission') is-invalid @enderror">
                                          <option value="">-- Select --</option>
                                          @for($y = date('Y'); $y >= date('Y') - 10; $y--)
                                             <option value="{{ $y }}" {{ old('year_of_admission') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                          @endfor
                                       </select>
                                       @error('year_of_admission')
                                          <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                       @enderror
                                    </div>
                                    <div class="form-group sg-field-group">
                                       <label for="year_of_completion" class="form-label-sm">Year of Completion</label>
                                       <select name="year_of_completion" id="year_of_completion" class="form-control sg-reg-select @error('year_of_completion') is-invalid @enderror">
                                          <option value="">-- Select --</option>
                                          @for($y = date('Y'); $y <= date('Y') + 10; $y++)
                                             <option value="{{ $y }}" {{ old('year_of_completion') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                          @endfor
                                       </select>
                                       @error('year_of_completion')
                                          <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                       @enderror
                                    </div>
                                 </div>
                              </div>
                           </div>

                           {{-- Passwords Row --}}
                           <div class="sg-reg-grid-2">
                              <div class="form-group sg-field-group">
                                 <label for="password" class="sg-field-label">Password</label>
                                 <div class="password-wrapper">
                                    <input required type="password" id="password" name="password" autocomplete="new-password" placeholder="Min. 8 characters" class="form-control sg-reg-input @error('password') is-invalid @enderror" />
                                    <button type="button" class="password-toggle-btn" onclick="togglePassword('password', this)" title="Show password" aria-label="Toggle password visibility">
                                       <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                       <svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                                    </button>
                                 </div>
                                 @error('password')
                                    <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                 @enderror
                              </div>

                              <div class="form-group sg-field-group">
                                 <label for="password_confirmation" class="sg-field-label">Confirm Password</label>
                                 <div class="password-wrapper">
                                    <input required type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="Re-enter password" class="form-control sg-reg-input @error('password_confirmation') is-invalid @enderror" />
                                    <button type="button" class="password-toggle-btn" onclick="togglePassword('password_confirmation', this)" title="Show password" aria-label="Toggle confirm password visibility">
                                       <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                       <svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                                    </button>
                                 </div>
                                 @error('password_confirmation')
                                    <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                 @enderror
                              </div>
                           </div>

                           <p class="sg-reg-privacy">
                              By creating an account, your details will be used to manage your orders and deliver fresh groceries directly to your campus location.
                           </p>

                           @if($turnstileActive && $turnstileSiteKey)
                              <div class="form-group sg-field-group">
                                 <div id="sgPageTurnstile"></div>
                                 @error('cf-turnstile-response')
                                    <span class="text-danger" style="font-size:12px;display:block;margin-top:5px;font-weight:600;">{{ $message }}</span>
                                 @enderror
                              </div>
                           @endif

                           <button type="submit" class="sg-reg-submit" name="login">
                              <span>Create Account</span>
                              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                 <line x1="5" y1="12" x2="19" y2="12"></line>
                                 <polyline points="12 5 19 12 12 19"></polyline>
                              </svg>
                           </button>
                        </div>
                     </div>

                     {{-- Right Campus Showcase Pane --}}
                     <div class="col-lg-5 d-none d-lg-block">
                        <div class="sg-reg-side">
                           <div>
                              <div class="sg-side-brand">
                                 <span class="sg-side-tile">
                                    <img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" />
                                 </span>
                                 <div>
                                    <div class="sg-side-brand-name">Smart <span>Groceries</span></div>
                                    <div class="sg-side-brand-sub">Built for Campus Life</div>
                                 </div>
                              </div>

                              <h2 class="sg-side-heading">Join your campus grocery community!</h2>

                              <div class="sg-side-visual">
                                 <img src="{{ asset('front/assets/imgs/page/campus_students.png') }}" alt="Campus Students" loading="lazy" />
                              </div>
                           </div>

                           <ul class="sg-side-perks">
                              <li>
                                 <span class="sg-perk-dot">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                 </span>
                                 <span>Fast delivery straight to halls &amp; hostels</span>
                              </li>
                              <li>
                                 <span class="sg-perk-dot">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                 </span>
                                 <span>Budget-friendly prices tailored for students</span>
                              </li>
                              <li>
                                 <span class="sg-perk-dot">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                 </span>
                                 <span>Earn rewards by inviting campus friends</span>
                              </li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </main>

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
      @include('components.turnstile-script')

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
            @if($turnstileActive && $turnstileSiteKey)
               (function initPageTurnstile() {
                  var container = document.getElementById('sgPageTurnstile');
                  if (!container) return;
                  var attempts = 0;
                  function tryRender() {
                     if (window.turnstile && typeof window.turnstile.render === 'function') {
                        if (!container.dataset.rendered) {
                           container.dataset.rendered = '1';
                           window.turnstile.render('#sgPageTurnstile', {
                              sitekey: @json($turnstileSiteKey),
                              theme: 'light'
                           });
                        }
                     } else if (attempts < 40) {
                        attempts++;
                        setTimeout(tryRender, 150);
                     }
                  }
                  tryRender();
               })();
            @endif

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

            jQuery(function ($) {
               function loadLocationsForInstitution(institutionName, selectedLocation) {
                  if (!institutionName) {
                     $('#location').html('<option value="" disabled selected>-- Select Location --</option>');
                     return;
                  }
                  $.ajax({
                     url: "{{ url('/location-by-name/ajax') }}/" + encodeURIComponent(institutionName),
                     type: "GET",
                     dataType: "json",
                     success: function (data) {
                        var locationSelect = $('#location');
                        locationSelect.empty();
                        if (data && data.length > 0) {
                           locationSelect.append('<option value="" disabled ' + (!selectedLocation ? 'selected' : '') + '>-- Select Location --</option>');
                           $.each(data, function (key, value) {
                              var isSel = (selectedLocation && selectedLocation === value.location_name) ? 'selected' : '';
                              locationSelect.append('<option value="' + value.location_name + '" ' + isSel + '>' + value.location_name + '</option>');
                           });
                        } else {
                           locationSelect.append('<option value="" disabled selected>No locations available for this institution</option>');
                        }
                     },
                     error: function () {
                        $('#location').html('<option value="" disabled selected>No locations available for this institution</option>');
                     }
                  });
               }

               $('#institution').on('change', function () {
                  var instName = $(this).val();
                  if ($('#status_identity').val() === 'non-student') {
                     loadLocationsForInstitution(instName, "{{ old('location') }}");
                  }
               });

               $('#status_identity').on('change', function (e, isInitial) {
                  var status = $(this).val();
                  if (status === 'student') {
                     if (isInitial) {
                        $('#institution-container, #student-options-container').show();
                        $('#non-student-options-container, #partner-options-container').hide();
                     } else {
                        $('#institution-container, #student-options-container').slideDown();
                        $('#non-student-options-container, #partner-options-container').slideUp();
                     }
                     $('#institution, #resident_type, #year_of_admission, #year_of_completion').prop('disabled', false);
                     $('#location, #partner_resident_type').prop('disabled', true).val('');
                  } else if (status === 'non-student') {
                     if (isInitial) {
                        $('#institution-container, #non-student-options-container').show();
                        $('#student-options-container, #partner-options-container').hide();
                     } else {
                        $('#institution-container, #non-student-options-container').slideDown();
                        $('#student-options-container, #partner-options-container').slideUp();
                     }
                     $('#institution, #location').prop('disabled', false);
                     $('#resident_type, #partner_resident_type, #year_of_admission, #year_of_completion').prop('disabled', true).val('');

                     var currentInst = $('#institution').val();
                     if (currentInst) {
                        loadLocationsForInstitution(currentInst, "{{ old('location') }}");
                     }
                  } else if (status === 'partner') {
                     if (isInitial) {
                        $('#institution-container, #partner-options-container').show();
                        $('#student-options-container, #non-student-options-container').hide();
                     } else {
                        $('#institution-container, #partner-options-container').slideDown();
                        $('#student-options-container, #non-student-options-container').slideUp();
                     }
                     $('#institution, #partner_resident_type').prop('disabled', false);
                     $('#location, #resident_type, #year_of_admission, #year_of_completion').prop('disabled', true).val('');
                  } else {
                     if (isInitial) {
                        $('#institution-container, #student-options-container, #non-student-options-container, #partner-options-container').hide();
                     } else {
                        $('#institution-container, #student-options-container, #non-student-options-container, #partner-options-container').slideUp();
                     }
                     $('#institution, #location, #resident_type, #partner_resident_type, #year_of_admission, #year_of_completion').prop('disabled', true).val('');
                  }
               });
               $('#status_identity').trigger('change', [true]);

               if ($.validator) {
                  $.validator.addMethod("customEmail", function (value, element) {
                     return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value);
                  }, "Please enter a valid email address with a domain extension (e.g. .com)");

                  $.validator.addMethod("validPersonName", function (value, element) {
                     if (this.optional(element)) return true;
                     var normalized = value.trim().replace(/\s+/g, ' ');
                     if (normalized.length < 2 || normalized.length > 80) return false;
                     if (normalized.split(' ').length > 6) return false;
                     if (/(https?:\/\/|www\.|:\/\/|\.[a-zA-Z]{2,}|@|\$|[*+=<>\/\\?\[\]{}])/.test(normalized)) return false;
                     if (/[0-9]/.test(normalized)) return false;
                     return true;
                  }, "Please enter a valid full name (letters only, no links or symbols)");

                  $('#myForm_type').validate({
                     ignore: ':hidden, [data-honeypot="1"]',
                     onfocusout: function (element) { this.element(element); },
                     onkeyup: function (element) { this.element(element); },
                     onclick: function (element) { this.element(element); },
                     rules: {
                        name: { required: true, minlength: 2, maxlength: 80, validPersonName: true },
                        email: { required: true, customEmail: true },
                        status_identity: { required: true },
                        institution: {
                           required: function () {
                              var s = $('#status_identity').val();
                              return s === 'student' || s === 'non-student' || s === 'partner';
                           }
                        },
                        location: {
                           required: function () { return $('#status_identity').val() === 'non-student'; }
                        },
                        resident_type: {
                           required: function () {
                              var s = $('#status_identity').val();
                              return s === 'student' || s === 'partner';
                           }
                        },
                        year_of_admission: {
                           required: function () { return $('#status_identity').val() === 'student'; }
                        },
                        year_of_completion: {
                           required: function () { return $('#status_identity').val() === 'student'; }
                        },
                        password: { required: true, minlength: 8 },
                        password_confirmation: { required: true, equalTo: "#password" }
                     },
                     messages: {
                        name: { required: 'Please enter your full name' },
                        email: {
                           required: 'Please enter your email',
                           customEmail: 'Please enter a valid email address (e.g. name@domain.com)'
                        },
                        status_identity: { required: 'Please select your status identity' },
                        institution: { required: 'Please select your institution' },
                        location: { required: 'Please select your location' },
                        resident_type: { required: 'Please select your location / resident type' },
                        year_of_admission: { required: 'Please select admission year' },
                        year_of_completion: { required: 'Please select completion year' },
                        password: {
                           required: 'Please enter a password',
                           minlength: 'Password must be at least 8 characters'
                        },
                        password_confirmation: {
                           required: 'Please confirm your password',
                           equalTo: 'Passwords do not match'
                        }
                     },
                     errorElement: 'span',
                     errorPlacement: function (error, element) {
                        error.addClass('text-danger');
                        error.css({ display: 'block', 'font-size': '12px', 'margin-top': '5px', 'font-weight': '600' });
                        element.closest('.form-group').append(error);
                     },
                     highlight: function (element) { $(element).addClass('is-invalid'); },
                     unhighlight: function (element) { $(element).removeClass('is-invalid'); }
                  });
               }

               var emailInput = $('#email');
               var emailFeedback = $('#email_feedback');
               var registerBtn = $('#myForm_type button[type="submit"]');
               var emailDebounceTimer = null;

               function checkEmailUnique() {
                  clearTimeout(emailDebounceTimer);
                  var emailVal = emailInput.val().trim();
                  if (emailVal.length === 0) {
                     emailInput.removeClass('is-invalid');
                     emailFeedback.hide();
                     registerBtn.prop('disabled', false);
                     return;
                  }
                  emailDebounceTimer = setTimeout(function () {
                     $.ajax({
                        url: "{{ url('/check-email-unique') }}",
                        data: { email: emailVal },
                        dataType: 'json',
                        success: function (data) {
                           if (data.unique) {
                              emailInput.removeClass('is-invalid');
                              emailFeedback.hide();
                              registerBtn.prop('disabled', false);
                           } else {
                              emailInput.addClass('is-invalid');
                              emailFeedback.show();
                              registerBtn.prop('disabled', true);
                           }
                        }
                     });
                  }, 300);
               }

               emailInput.on('input change', checkEmailUnique);

               // Persist form entries across refreshes
               var STORAGE_KEY = 'sg_register_form';

               function saveFormToStorage() {
                  var formData = {};
                  $('#myForm_type input[type="text"], #myForm_type input[type="email"]').each(function () {
                     if (this.name && this.name !== '_token' && !this.hasAttribute('data-honeypot') && this.name !== '{{ \App\Services\RegistrationGuard::timestampFieldName() }}') {
                        formData[this.name] = $(this).val();
                     }
                  });
                  $('#myForm_type select').each(function () {
                     if (this.name) {
                        formData[this.name] = $(this).val();
                     }
                  });
                  try { localStorage.setItem(STORAGE_KEY, JSON.stringify(formData)); } catch (e) {}
               }

               function restoreFormFromStorage() {
                  var saved;
                  try { saved = JSON.parse(localStorage.getItem(STORAGE_KEY)); } catch (e) {}
                  if (!saved) return;

                  var hasOldValues = {{ $errors->any() || old('name') ? 'true' : 'false' }};
                  if (hasOldValues) return;

                  $.each(saved, function (fieldName, fieldValue) {
                     if (!fieldValue) return;
                     if (fieldName === '{{ \App\Services\RegistrationGuard::honeypotFieldName() }}' || fieldName === '{{ \App\Services\RegistrationGuard::timestampFieldName() }}' || fieldName === 'cf-turnstile-response') return;
                     var el = $('#myForm_type [name="' + fieldName + '"]');
                     if (el.length && el.attr('type') !== 'password' && !el.is('[data-honeypot="1"]')) {
                        el.val(fieldValue);
                     }
                  });

                  if (saved.status_identity) {
                     $('#status_identity').val(saved.status_identity).trigger('change', [true]);
                     setTimeout(function () {
                        if (saved.institution) $('#institution').val(saved.institution).trigger('change');
                        if (saved.resident_type) {
                           $('#resident_type').val(saved.resident_type);
                           $('#partner_resident_type').val(saved.resident_type);
                        }
                        if (saved.year_of_admission) $('#year_of_admission').val(saved.year_of_admission);
                        if (saved.year_of_completion) $('#year_of_completion').val(saved.year_of_completion);

                        if (saved.status_identity === 'non-student' && saved.location && saved.institution) {
                           setTimeout(function () {
                              $('#location').val(saved.location);
                           }, 800);
                        }
                     }, 300);
                  }
               }

               restoreFormFromStorage();
               $('#myForm_type').on('input change', 'input, select', saveFormToStorage);
               $('#myForm_type').on('submit', function () {
                  try { localStorage.removeItem(STORAGE_KEY); } catch (e) {}
               });
            });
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

      @if(session('show_activation_modal'))
      <!-- Email Activation Premium Modal -->
      <div class="modal fade" id="activationModal" tabindex="-1" aria-labelledby="activationModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
         <div class="modal-dialog modal-dialog-centered sg-act-dialog">
            <div class="modal-content sg-act-card">
               <div class="sg-act-accent" aria-hidden="true"></div>
               <div class="sg-act-hero">
                  <div class="sg-act-icon-ring">
                     <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                     </svg>
                     <span class="sg-act-check-dot" aria-hidden="true">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                     </span>
                  </div>
                  <span class="sg-act-pill">Account Created</span>
               </div>

               <div class="sg-act-body">
                  <h3 id="activationModalLabel" class="sg-act-title">Verify Your Email</h3>
                  <p class="sg-act-desc">
                     We've sent an activation link to your email address. Activate your account to start ordering fresh groceries on campus.
                  </p>

                  <div class="sg-act-steps">
                     <div class="sg-act-step">
                        <span class="sg-act-step-num">1</span>
                        <span>Open your inbox (or check your <strong>Spam / Junk</strong> folder).</span>
                     </div>
                     <div class="sg-act-step">
                        <span class="sg-act-step-num">2</span>
                        <span>Click the <strong>verification link</strong> to activate your account instantly.</span>
                     </div>
                  </div>

                  <a href="{{ route('login') }}" class="sg-act-btn">
                     <span>Got It, Go to Sign In</span>
                     <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                  </a>
               </div>
            </div>
         </div>
      </div>

      <style>
      .sg-act-dialog {
         max-width: 440px !important;
         margin: 16px auto !important;
         padding: 0 12px;
      }
      .sg-act-card {
         border-radius: 24px !important;
         border: 1px solid rgba(15, 23, 42, 0.08) !important;
         overflow: hidden !important;
         background: #ffffff !important;
         box-shadow: 0 28px 65px -15px rgba(15, 23, 42, 0.35) !important;
         font-family: 'Inter', sans-serif;
      }
      .sg-act-accent {
         height: 4px;
         width: 100%;
         background: linear-gradient(90deg, #3bb77e 0%, #f59e0b 50%, #3bb77e 100%);
      }
      .sg-act-hero {
         background: linear-gradient(145deg, #270d0d 0%, #3d1515 100%);
         padding: 28px 24px 22px;
         text-align: center;
         position: relative;
      }
      .sg-act-icon-ring {
         width: 72px;
         height: 72px;
         border-radius: 22px;
         background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%);
         display: inline-flex;
         align-items: center;
         justify-content: center;
         position: relative;
         margin-bottom: 14px;
         box-shadow: 0 12px 28px rgba(59, 183, 126, 0.38);
         animation: sgActFloat 2.6s ease-in-out infinite;
      }
      .sg-act-check-dot {
         position: absolute;
         right: -5px;
         bottom: -5px;
         width: 24px;
         height: 24px;
         border-radius: 50%;
         background: #16a34a;
         border: 3px solid #2b0f0f;
         display: inline-flex;
         align-items: center;
         justify-content: center;
      }
      .sg-act-pill {
         display: inline-flex;
         align-items: center;
         padding: 4px 12px;
         border-radius: 999px;
         background: rgba(74, 222, 128, 0.16);
         border: 1px solid rgba(74, 222, 128, 0.32);
         color: #86efac;
         font-size: 11.5px;
         font-weight: 700;
         letter-spacing: 0.04em;
         text-transform: uppercase;
      }
      .sg-act-body {
         padding: 26px 26px 28px;
         text-align: center;
      }
      .sg-act-title {
         font-family: 'Outfit', sans-serif !important;
         font-weight: 800 !important;
         color: #253d4e !important;
         font-size: 23px !important;
         margin: 0 0 8px !important;
         letter-spacing: -0.02em;
      }
      .sg-act-desc {
         font-size: 14px;
         color: #64748b;
         line-height: 1.55;
         margin: 0 0 20px;
      }
      .sg-act-steps {
         background: #f8fafc;
         border: 1px solid #eef2f6;
         border-radius: 14px;
         padding: 14px 16px;
         margin-bottom: 22px;
         display: flex;
         flex-direction: column;
         gap: 10px;
         text-align: left;
      }
      .sg-act-step {
         display: flex;
         align-items: flex-start;
         gap: 10px;
         font-size: 13px;
         color: #475569;
         line-height: 1.45;
      }
      .sg-act-step strong {
         color: #253d4e;
      }
      .sg-act-step-num {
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
         flex-shrink: 0;
         margin-top: 1px;
      }
      .sg-act-btn {
         width: 100%;
         height: 48px;
         border-radius: 13px;
         background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
         color: #ffffff !important;
         font-family: 'Outfit', sans-serif;
         font-size: 15px;
         font-weight: 700;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 8px;
         text-decoration: none !important;
         box-shadow: 0 10px 24px rgba(59, 183, 126, 0.3);
         transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
      }
      .sg-act-btn:hover {
         filter: brightness(1.05);
         transform: translateY(-1px);
         box-shadow: 0 14px 28px rgba(59, 183, 126, 0.4);
         color: #ffffff !important;
      }
      @keyframes sgActFloat {
         0%, 100% { transform: translateY(0); }
         50% { transform: translateY(-5px); }
      }
      </style>

      <script type="text/javascript">
         document.addEventListener("DOMContentLoaded", function() {
            var actModalEl = document.getElementById('activationModal');
            if (actModalEl) {
               var actModal = new bootstrap.Modal(actModalEl);
               actModal.show();
               actModalEl.addEventListener('hidden.bs.modal', function () {
                  window.location.href = "{{ route('login') }}";
               });
            }
         });
      </script>
      @endif
   </body>
</html>
