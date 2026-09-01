<!DOCTYPE html>
<html class="no-js" lang="en">
   <head>
      <meta charset="utf-8" />
      <title>Smart Groceries &amp; Delivery - Register</title>
      <meta http-equiv="x-ua-compatible" content="ie=edge" />
      <meta name="description" content="Create your Smart Groceries student account" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <meta property="og:title" content="Register - Smart Groceries" />
      <meta property="og:type" content="" />
      <meta property="og:url" content="" />
      <meta property="og:image" content="" />
      <!-- Favicon -->
      <link rel="shortcut icon" type="image/x-icon" href="{{ asset('front/assets/imgs/theme/favicon.svg') }}" />
      <!-- Template CSS -->
      <link rel="stylesheet" href="{{ asset('front/assets/css/plugins/animate.min.css') }}" />
      <link rel="stylesheet" href="{{ asset('front/assets/css/main.css?v=5.3') }}" />
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" >

      <style>
         /* ── Password Toggle ── */
         .password-wrapper {
            position: relative;
         }
         .password-wrapper input {
            padding-right: 45px !important;
         }
         .password-toggle-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #999;
            font-size: 16px;
            padding: 4px;
            z-index: 5;
            transition: color 0.2s ease;
            line-height: 1;
         }
         .password-toggle-btn:hover {
            color: #3BB77E;
         }

         /* ── Year Select Styling ── */
         .year-select-group {
            display: flex;
            gap: 12px;
         }
         .year-select-group .form-group {
            flex: 1;
         }
         .year-select-group select.form-control,
         select.institution-select,
         select.status-identity-select {
            height: 48px;
            border-radius: 10px;
            border: 1px solid #ced4da;
            color: #555;
            font-size: 14px;
            padding: 0 12px;
            appearance: none;
            background: white url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23999' d='M6 8L1 3h10z'/%3E%3C/svg%3E") no-repeat right 14px center;
            cursor: pointer;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            width: 100%;
         }
         .year-select-group select.form-control:focus,
         select.institution-select:focus,
         select.status-identity-select:focus {
            border-color: #3BB77E;
            box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.12);
            outline: none;
         }

         /* ── Form Label ── */
         .form-label-sm {
            font-size: 12px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            display: block;
         }

         /* ── Student Info Note ── */
         .student-info-note {
            background: linear-gradient(135deg, #e8f5e9, #f1f8e9);
            border-left: 4px solid #3BB77E;
            padding: 12px 16px;
            border-radius: 0 8px 8px 0;
            margin-bottom: 20px;
            font-size: 13px;
            color: #555;
         }
         .student-info-note strong {
            color: #2e7d32;
         }
      </style>
   </head>
   <body>
      @include('front.body.header')
      <main class="main pages">
         <div class="page-content pt-100 pb-20 login-register-mobile-padding">
            <div class="container">
               <div class="row">
                  <div class="col-xl-8 col-lg-10 col-md-12 m-auto">
                     <form id="myForm_type" method="post" action="{{ route('register') }}">
                        @csrf
                        <input type="hidden" name="ref" value="{{ old('ref', request()->query('ref')) }}">
                        <div class="row">
                           <div class="col-lg-6 col-md-8">
                              <div class="login_wrap widget-taber-content background-white">
                                 <div class="padding_eight_all bg-white">
                                    <div class="heading_s1">
                                       <h2 class="mb-5">Create an Account</h2>
                                       <p class="mb-30">
                                          Already have an account?
                                          <a href="{{ route('login') }}">Login</a>
                                       </p>
                                    </div>

                                       <!-- Full Name -->
                                       <div class="form-group">
                                          <input type="text" required="" id="name" name="name" value="{{ old('name') }}" placeholder="Full name" class="form-control @error('name') is-invalid @enderror" />
                                          @error('name')
                                          <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                       </div>

                                       <!-- Email -->
                                       <div class="form-group">
                                          <input type="email" required="" id="email" name="email" value="{{ old('email') }}" placeholder="Email" class="form-control @error('email') is-invalid @enderror" />
                                          @error('email')
                                          <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                          <div id="email_feedback" style="display: none; color: #d9534f; font-size: 12px; margin-top: 5px; font-weight: 500;">
                                             The email has already been taken.
                                          </div>
                                       </div>

                                       @php
                                          $siteSetting = \App\Models\SiteSetting::find(1);
                                          $showStatusIdentity = $siteSetting ? (bool)$siteSetting->show_status_identity : true;
                                          $showStudent = $siteSetting ? (bool)($siteSetting->show_status_student ?? true) : true;
                                          $showNonStudent = $siteSetting ? (bool)($siteSetting->show_status_non_student ?? false) : false;
                                          $showPartner = $siteSetting ? (bool)($siteSetting->show_status_partner ?? true) : true;
                                       @endphp

                                       <!-- Status Identity -->
                                       @if(!$showStatusIdentity)
                                          <input type="hidden" name="status_identity" id="status_identity" value="student">
                                       @else
                                          <div class="form-group">
                                             <select name="status_identity" id="status_identity" class="form-control status-identity-select @error('status_identity') is-invalid @enderror" required>
                                                <option value="" disabled {{ old('status_identity') === null ? 'selected' : '' }}>-- Status Identity --</option>
                                                @if($showStudent)
                                                   <option value="student" {{ old('status_identity') == 'student' ? 'selected' : '' }}>student</option>
                                                @endif
                                                @if($showNonStudent)
                                                   <option value="non-student" {{ old('status_identity') == 'non-student' ? 'selected' : '' }}>non-student</option>
                                                @endif
                                                @if($showPartner)
                                                   <option value="partner" {{ old('status_identity') == 'partner' ? 'selected' : '' }}>partner</option>
                                                @endif
                                             </select>
                                             @error('status_identity')
                                             <span class="text-danger">{{ $message }}</span>
                                             @enderror
                                          </div>
                                       @endif

                                       <!-- Institution Container (Student, Non-Student & Partner) -->
                                       <div id="institution-container" style="display: none;">
                                          <div class="form-group">
                                             <select name="institution" id="institution" class="form-control institution-select @error('institution') is-invalid @enderror">
                                                <option value="" disabled {{ old('institution') === null ? 'selected' : '' }}>-- Select Institution --</option>
                                                @foreach($institutions as $inst)
                                                   <option value="{{ $inst->district_name }}" data-id="{{ $inst->id }}" {{ old('institution') == $inst->district_name ? 'selected' : '' }}>{{ $inst->district_name }}</option>
                                                @endforeach
                                             </select>
                                             @error('institution')
                                             <span class="text-danger">{{ $message }}</span>
                                             @enderror
                                          </div>
                                       </div>

                                       <!-- Non-Student Options Container -->
                                       <div id="non-student-options-container" style="display: none;">
                                          <!-- Location Select -->
                                          <div class="form-group">
                                             <select name="location" id="location" class="form-control institution-select @error('location') is-invalid @enderror">
                                                <option value="" disabled {{ old('location') === null ? 'selected' : '' }}>-- Select Location --</option>
                                             </select>
                                             @error('location')
                                             <span class="text-danger">{{ $message }}</span>
                                             @enderror
                                          </div>
                                       </div>

                                       <!-- Partner Options Container -->
                                       <div id="partner-options-container" style="display: none;">
                                          <!-- Partner Location Type Select -->
                                          <div class="form-group">
                                             <select name="resident_type" id="partner_resident_type" class="form-control institution-select @error('resident_type') is-invalid @enderror">
                                                <option value="" disabled {{ old('resident_type') === null ? 'selected' : '' }}>-- Select Location Type --</option>
                                                <option value="resident" {{ old('resident_type') == 'resident' ? 'selected' : '' }}>Resident (On-Campus Hall)</option>
                                                <option value="non-resident" {{ old('resident_type') == 'non-resident' ? 'selected' : '' }}>Non-Resident (Off-Campus / Hostel / Residence)</option>
                                                <option value="location" {{ old('resident_type') == 'location' ? 'selected' : '' }}>Location for Non-Students</option>
                                             </select>
                                             @error('resident_type')
                                             <span class="text-danger">{{ $message }}</span>
                                             @enderror
                                          </div>
                                       </div>

                                       <!-- Student Options Container -->
                                       <div id="student-options-container" style="display: none;">
                                          <!-- Resident Type -->
                                          <div class="form-group">
                                             <select name="resident_type" id="resident_type" class="form-control @error('resident_type') is-invalid @enderror">
                                                <option value="" disabled {{ old('resident_type') === null ? 'selected' : '' }}>-- Select Resident Type --</option>
                                                <option value="resident" {{ old('resident_type') == 'resident' ? 'selected' : '' }}>resident</option>
                                                <option value="non-resident" {{ old('resident_type') == 'non-resident' ? 'selected' : '' }}>non-resident</option>
                                             </select>
                                             @error('resident_type')
                                             <span class="text-danger">{{ $message }}</span>
                                             @enderror
                                          </div>

                                          <!-- Student Fields Group -->
                                          <div id="student-fields-group">
                                             <!-- Year of Admission & Completion -->
                                             <div class="student-info-note">
                                                <strong>📚 Campus Student:</strong> Select your academic admission and expected completion years.
                                             </div>
                                             <div class="year-select-group">
                                                <div class="form-group">
                                                   <label class="form-label-sm">Year of Admission</label>
                                                   <select name="year_of_admission" id="year_of_admission" class="form-control @error('year_of_admission') is-invalid @enderror">
                                                      <option value="">-- Select --</option>
                                                      @for($y = date('Y'); $y >= date('Y') - 10; $y--)
                                                         <option value="{{ $y }}" {{ old('year_of_admission') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                                      @endfor
                                                   </select>
                                                   @error('year_of_admission')
                                                   <span class="text-danger">{{ $message }}</span>
                                                   @enderror
                                                </div>
                                                <div class="form-group">
                                                   <label class="form-label-sm">Year of Completion</label>
                                                   <select name="year_of_completion" id="year_of_completion" class="form-control @error('year_of_completion') is-invalid @enderror">
                                                      <option value="">-- Select --</option>
                                                      @for($y = date('Y'); $y <= date('Y') + 10; $y++)
                                                         <option value="{{ $y }}" {{ old('year_of_completion') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                                      @endfor
                                                   </select>
                                                   @error('year_of_completion')
                                                   <span class="text-danger">{{ $message }}</span>
                                                   @enderror
                                                </div>
                                             </div>
                                          </div>
                                       </div>

                                       <!-- Password -->
                                       <div class="form-group">
                                          <div class="password-wrapper">
                                             <input required="" type="password" id="password" name="password" placeholder="Password" class="form-control @error('password') is-invalid @enderror" />
                                             <button type="button" class="password-toggle-btn" onclick="togglePassword('password', this)" title="Show password">
                                                <svg class="eye-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                <svg class="eye-closed" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                                             </button>
                                          </div>
                                          @error('password')
                                          <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                       </div>

                                       <!-- Confirm Password -->
                                       <div class="form-group">
                                          <div class="password-wrapper">
                                             <input required="" type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm password" class="form-control @error('password_confirmation') is-invalid @enderror" />
                                             <button type="button" class="password-toggle-btn" onclick="togglePassword('password_confirmation', this)" title="Show password">
                                                <svg class="eye-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                <svg class="eye-closed" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                                             </button>
                                          </div>
                                          @error('password_confirmation')
                                          <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                       </div>

                                       <!-- Register Card -->
                                       <div class="card-login" style="margin-left: 0;">
                                          <p class="font-md text-muted text-center"><strong>Note: </strong>Your personal data will be used to support your experience throughout this website, to manage access to your account.</p>
                                          <div class="form-group text-center">
                                             <button type="submit" class="btn btn-fill-out btn-block hover-up font-weight-bold" name="login">Register</button>
                                          </div>
                                       </div>

                                 </div>
                              </div>
                           </div>

                           <div class="col-lg-6 d-lg-block">
                              <!-- Student Image Card -->
                              <div style="margin-top: 60px; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); border: 1px solid #f0f0f0;">
                                 <img src="{{ asset('front/assets/imgs/page/campus_students.png') }}" alt="Campus Students" style="width: 100%; height: auto; display: block;" />
                                 <div style="padding: 16px 20px; text-align: center;">
                                    <p style="margin: 0; font-size: 14px; color: #555; line-height: 1.5;">
                                       <strong style="color: #3BB77E;">🎓 Join your campus community!</strong><br>
                                       <span style="font-size: 13px; color: #888;">Smart Groceries — built for students, by students.</span>
                                    </p>
                                 </div>
                              </div>
                           </div>

                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </main>
      {{-- @include('front.body.footer') --}}
      <!-- Preloader Start -->
      <div id="preloader-active">
         <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
               <div class="text-center">
                  <img src="{{ asset('front/assets/imgs/theme/loading-3.gif') }}" alt="" />
               </div>
            </div>
         </div>
      </div>
      <!-- Vendor JS-->
      <script src="{{ asset('front/assets/js/vendor/modernizr-3.6.0.min.js') }}"></script>
      <script src="{{ asset('front/assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
      <script src="{{ asset('front/assets/js/vendor/jquery-migrate-3.3.0.min.js') }}"></script>
      <script src="{{ asset('front/assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/slick.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/jquery.syotimer.min.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/wow.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/perfect-scrollbar.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/magnific-popup.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/select2.min.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/waypoints.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/counterup.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/jquery.countdown.min.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/images-loaded.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/isotope.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/scrollup.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/jquery.vticker-min.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/jquery.theia.sticky.js') }}"></script>
      <script src="{{ asset('front/assets/js/plugins/jquery.elevatezoom.js') }}"></script>
      <!-- Template  JS -->
      <script src="{{ asset('front/assets/js/main.js?v=5.3') }}"></script>
      <script src="{{ asset('front/assets/js/shop.js?v=5.3') }}"></script>
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

      <script>
         @if(Session::has('message'))
         var type = "{{ Session::get('alert-type','info') }}"
         switch(type){
            case 'info':
            toastr.info(" {{ Session::get('message') }} ");
            break;

            case 'success':
            toastr.success(" {{ Session::get('message') }} ");
            break;

            case 'warning':
            toastr.warning(" {{ Session::get('message') }} ");
            break;

            case 'error':
            toastr.error(" {{ Session::get('message') }} ");
            break;
         }
         @endif
      </script>
      <script src="{{ asset('front/assets/js/validate.js') }}"></script>

      <script type="text/javascript">
         // ── Password Toggle ──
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

         $(document).ready(function (){
             function loadLocationsForInstitution(institutionName, selectedLocation) {
                 if (!institutionName) {
                     $('#location').html('<option value="" disabled selected>-- Select Location --</option>');
                     return;
                 }
                 $.ajax({
                     url: "{{ url('/location-by-name/ajax') }}/" + encodeURIComponent(institutionName),
                     type: "GET",
                     dataType: "json",
                     success: function(data) {
                         var locationSelect = $('#location');
                         locationSelect.empty();
                         if (data && data.length > 0) {
                             locationSelect.append('<option value="" disabled ' + (!selectedLocation ? 'selected' : '') + '>-- Select Location --</option>');
                             $.each(data, function(key, value) {
                                 var isSel = (selectedLocation && selectedLocation === value.location_name) ? 'selected' : '';
                                 locationSelect.append('<option value="' + value.location_name + '" ' + isSel + '>' + value.location_name + '</option>');
                             });
                         } else {
                             locationSelect.append('<option value="" disabled selected>No locations available for this institution</option>');
                         }
                     },
                     error: function() {
                         $('#location').html('<option value="" disabled selected>No locations available for this institution</option>');
                     }
                 });
             }

             $('#institution').on('change', function() {
                 var instName = $(this).val();
                 if ($('#status_identity').val() === 'non-student') {
                     loadLocationsForInstitution(instName, "{{ old('location') }}");
                 }
             });

             $('#status_identity').on('change', function(e, isInitial) {
                 var status = $(this).val();
                 if (status === 'student') {
                     if (isInitial) {
                         $('#institution-container').show();
                         $('#student-options-container').show();
                         $('#non-student-options-container').hide();
                         $('#partner-options-container').hide();
                     } else {
                         $('#institution-container').slideDown();
                         $('#student-options-container').slideDown();
                         $('#non-student-options-container').slideUp();
                         $('#partner-options-container').slideUp();
                     }
                     $('#institution, #resident_type, #year_of_admission, #year_of_completion').prop('disabled', false);
                     $('#location, #partner_resident_type').prop('disabled', true).val('');
                 } else if (status === 'non-student') {
                     if (isInitial) {
                         $('#institution-container').show();
                         $('#non-student-options-container').show();
                         $('#student-options-container').hide();
                         $('#partner-options-container').hide();
                     } else {
                         $('#institution-container').slideDown();
                         $('#non-student-options-container').slideDown();
                         $('#student-options-container').slideUp();
                         $('#partner-options-container').slideUp();
                     }
                     $('#institution, #location').prop('disabled', false);
                     $('#resident_type, #partner_resident_type, #year_of_admission, #year_of_completion').prop('disabled', true).val('');
                     
                     var currentInst = $('#institution').val();
                     if (currentInst) {
                         loadLocationsForInstitution(currentInst, "{{ old('location') }}");
                     }
                 } else if (status === 'partner') {
                     if (isInitial) {
                         $('#institution-container').show();
                         $('#partner-options-container').show();
                         $('#student-options-container').hide();
                         $('#non-student-options-container').hide();
                     } else {
                         $('#institution-container').slideDown();
                         $('#partner-options-container').slideDown();
                         $('#student-options-container').slideUp();
                         $('#non-student-options-container').slideUp();
                     }
                     $('#institution, #partner_resident_type').prop('disabled', false);
                     $('#location, #resident_type, #year_of_admission, #year_of_completion').prop('disabled', true).val('');
                 } else {
                     if (isInitial) {
                         $('#institution-container').hide();
                         $('#student-options-container').hide();
                         $('#non-student-options-container').hide();
                         $('#partner-options-container').hide();
                     } else {
                         $('#institution-container').slideUp();
                         $('#student-options-container').slideUp();
                         $('#non-student-options-container').slideUp();
                         $('#partner-options-container').slideUp();
                     }
                     $('#institution, #location, #resident_type, #partner_resident_type, #year_of_admission, #year_of_completion').prop('disabled', true).val('');
                 }
             });
             $('#status_identity').trigger('change', [true]);

             $.validator.addMethod("customEmail", function(value, element) {
                 return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value);
             }, "Please enter a valid email address with a domain extension (e.g. .com)");

             $('#myForm_type').validate({
                 onfocusout: function(element) {
                     this.element(element);
                 },
                 onkeyup: function(element) {
                     this.element(element);
                 },
                 onclick: function(element) {
                     this.element(element);
                 },
                 rules: {
                     name: {
                         required : true,
                     },
                     email: {
                         required : true,
                         customEmail: true
                     },
                     status_identity: {
                         required : true,
                     },
                     institution: {
                         required : function() {
                             var s = $('#status_identity').val();
                             return s === 'student' || s === 'non-student' || s === 'partner';
                         }
                     },
                     location: {
                         required : function() {
                             return $('#status_identity').val() === 'non-student';
                         }
                     },
                     resident_type: {
                         required : function() {
                             var s = $('#status_identity').val();
                             return s === 'student' || s === 'partner';
                         }
                     },
                     year_of_admission: {
                         required : function() {
                             return $('#status_identity').val() === 'student';
                         }
                     },
                     year_of_completion: {
                         required : function() {
                             return $('#status_identity').val() === 'student';
                         }
                     },
                     password: {
                         required : true,
                         minlength: 8
                     },
                     password_confirmation: {
                         required : true,
                         equalTo: "#password"
                     },
                 },
                 messages :{
                     name: {
                         required : 'Please Enter Your Name',
                     },
                     email: {
                         required : 'Please Enter Your Email',
                         customEmail: 'Please enter a valid email address (e.g. name@domain.com)'
                     },
                     status_identity: {
                         required : 'Please Select Your Status Identity',
                     },
                     institution: {
                         required : 'Please Select Your Institution',
                     },
                     location: {
                         required : 'Please Select Your Location',
                     },
                     resident_type: {
                         required : 'Please Select Your Location / Resident Type',
                     },
                     year_of_admission: {
                         required : 'Please Select Admission Year',
                     },
                     year_of_completion: {
                         required : 'Please Select Completion Year',
                     },
                     password: {
                         required : 'Please Enter Your Password',
                         minlength: 'Your password must be at least 8 characters long'
                     },
                     password_confirmation: {
                         required : 'Please Confirm Your Password',
                         equalTo: 'Passwords do not match'
                     },
                 },
                 errorElement : 'span',
                 errorPlacement: function (error,element) {
                     error.addClass('text-danger');
                     error.css({'display': 'block', 'font-size': '12px', 'margin-top': '5px'});
                     element.closest('.form-group').append(error);
                 },
                 highlight : function(element, errorClass, validClass){
                     $(element).addClass('is-invalid');
                     $(element).css('border-color', '#d9534f');
                 },
                 unhighlight : function(element, errorClass, validClass){
                     $(element).removeClass('is-invalid');
                     $(element).css('border-color', '');
                 },
             });

              var emailInput = $('#email');
              var emailFeedback = $('#email_feedback');
              var registerBtn = $('#myForm_type button[type="submit"]');

              function checkEmailUnique() {
                  var emailVal = emailInput.val().trim();
                  if (emailVal.length > 0) {
                      $.ajax({
                          url: "{{ url('/check-email-unique') }}",
                          data: { email: emailVal },
                          dataType: 'json',
                          success: function(data) {
                              if (data.unique) {
                                  emailInput.removeClass('is-invalid').css('border-color', '');
                                  emailFeedback.hide();
                                  registerBtn.prop('disabled', false);
                              } else {
                                  emailInput.addClass('is-invalid').css('border-color', '#d9534f');
                                  emailFeedback.show();
                                  registerBtn.prop('disabled', true);
                              }
                          }
                      });
                  } else {
                      emailInput.removeClass('is-invalid').css('border-color', '');
                      emailFeedback.hide();
                      registerBtn.prop('disabled', false);
                  }
              }

              emailInput.on('input change', checkEmailUnique);

              // ═══ localStorage: persist form entries across page refreshes ═══
              var STORAGE_KEY = 'sg_register_form';

              function saveFormToStorage() {
                  var formData = {};
                  // Save text and email inputs (exclude passwords)
                  $('#myForm_type input[type="text"], #myForm_type input[type="email"]').each(function() {
                      if (this.name && this.name !== '_token') {
                          formData[this.name] = $(this).val();
                      }
                  });
                  // Save select dropdowns
                  $('#myForm_type select').each(function() {
                      if (this.name) {
                          formData[this.name] = $(this).val();
                      }
                  });
                  try { localStorage.setItem(STORAGE_KEY, JSON.stringify(formData)); } catch(e) {}
              }

              function restoreFormFromStorage() {
                  var saved;
                  try { saved = JSON.parse(localStorage.getItem(STORAGE_KEY)); } catch(e) {}
                  if (!saved) return;

                  // Only restore if no old() values from server (i.e. fresh page load, not validation redirect)
                  var hasOldValues = {{ $errors->any() || old('name') ? 'true' : 'false' }};
                  if (hasOldValues) return;

                  // Restore text and email inputs
                  $.each(saved, function(fieldName, fieldValue) {
                      if (!fieldValue) return;
                      var el = $('#myForm_type [name="' + fieldName + '"]');
                      if (el.length && el.attr('type') !== 'password') {
                          el.val(fieldValue);
                      }
                  });

                  // Re-trigger status_identity change to show/hide fields
                  if (saved.status_identity) {
                      $('#status_identity').val(saved.status_identity).trigger('change', [true]);

                      // Restore selects that depend on status after a short delay
                      setTimeout(function() {
                          if (saved.institution) $('#institution').val(saved.institution).trigger('change');
                          if (saved.resident_type) {
                              $('#resident_type').val(saved.resident_type);
                              $('#partner_resident_type').val(saved.resident_type);
                          }
                          if (saved.year_of_admission) $('#year_of_admission').val(saved.year_of_admission);
                          if (saved.year_of_completion) $('#year_of_completion').val(saved.year_of_completion);

                          // For non-student: restore location after locations load
                          if (saved.status_identity === 'non-student' && saved.location && saved.institution) {
                              setTimeout(function() {
                                  $('#location').val(saved.location);
                              }, 800);
                          }
                      }, 300);
                  }
              }

              // Restore saved data on page load
              restoreFormFromStorage();

              // Save on any input/change
              $('#myForm_type').on('input change', 'input, select', function() {
                  saveFormToStorage();
              });

              // Clear storage on successful form submit
              $('#myForm_type').on('submit', function() {
                  try { localStorage.removeItem(STORAGE_KEY); } catch(e) {}
              });
          });

      </script>

      @php
          try {
              $ip = request()->ip();
              $sessionId = session()->getId();
              $url = request()->fullUrl();
              
              $recentVisitExists = \Illuminate\Support\Facades\DB::table('chat_visitor_logs')
                  ->where('session_id', $sessionId)
                  ->where('url', $url)
                  ->where('created_at', '>=', now()->subMinutes(5))
                  ->exists();
                  
              if (!$recentVisitExists) {
                  \Illuminate\Support\Facades\DB::table('chat_visitor_logs')->insert([
                      'ip_address' => $ip,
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
                desktop : {
                    position : 'br',
                    xOffset : 15,
                    yOffset : 15
                },
                mobile : {
                    position : 'br',
                    xOffset : 15,
                    yOffset : 160
                }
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
   <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius: 24px; border: none; overflow: hidden; background: #ffffff; box-shadow: 0 20px 60px rgba(59, 183, 126, 0.15);">
         <div style="padding: 40px 30px; text-align: center;">
            <div class="activation-icon-wrapper" style="margin-bottom: 24px;">
               <span style="font-size: 60px; display: inline-block; animation: pulse-email 2s infinite;">📧</span>
            </div>
            <h3 id="activationModalLabel" style="font-family: 'Outfit', sans-serif; font-weight: 800; color: #253D4E; margin-bottom: 12px; font-size: 24px;">Verify Your Email</h3>
            <p style="font-size: 15px; color: #7E7E7E; line-height: 1.6; margin-bottom: 30px; padding: 0 10px;">
               An activation link has been sent to your email address. Please check your inbox (and spam folder) and click the link to activate your account.
            </p>
            <a href="{{ route('login') }}" class="btn btn-default hover-up" style="background-color: #3BB77E; border-color: #3BB77E; color: white; padding: 12px 40px; border-radius: 12px; font-weight: 700; width: 100%; font-size: 14px; box-shadow: 0 4px 12px rgba(59, 183, 126, 0.2); display: inline-block; text-align: center; text-decoration: none;">
               Got It, Thanks!
            </a>
         </div>
      </div>
   </div>
</div>

<style>
@keyframes pulse-email {
   0% {
      transform: scale(1);
   }
   50% {
      transform: scale(1.1);
   }
   100% {
      transform: scale(1);
   }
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
