<!doctype html>
<html lang="en">
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <!--favicon-->
      <link rel="icon" href="{{ asset('back/') }}assets/images/favicon-32x32.png" type="image/png" />
      <!--plugins-->
      <link href="{{ asset('back/assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
      <link href="{{ asset('back/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
      <link href="{{ asset('back/assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
      <!-- loader-->
      <link href="{{ asset('back/assets/css/pace.min.css') }}" rel="stylesheet" />
      <script src="{{ asset('back/assets/js/pace.min.js') }}"></script>
      <!-- Bootstrap CSS -->
      <link href="{{ asset('back/assets/css/bootstrap.min.css') }}" rel="stylesheet">
      <link href="{{ asset('back/assets/css/app.css') }}" rel="stylesheet">
      <link href="{{ asset('back/assets/css/icons.css') }}" rel="stylesheet">
      <!-- Google Fonts -->
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
      <title>Admin login</title>
      <style>
         *, *::before, *::after { box-sizing: border-box; }

         body.sg-login-body {
            margin: 0;
            padding: 12px 16px;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            overflow-y: auto;
            position: relative;
         }

         /* Floating decorative circles */
         .sg-bg-circle {
            position: fixed; border-radius: 50%;
            opacity: 0.06; pointer-events: none;
         }
         .sg-bg-circle-1 {
            width: 500px; height: 500px; top: -150px; right: -100px;
            background: #3BB77E;
         }
         .sg-bg-circle-2 {
            width: 350px; height: 350px; bottom: -100px; left: -80px;
            background: #e74c3c;
         }
         .sg-bg-circle-3 {
            width: 200px; height: 200px; top: 40%; left: 15%;
            background: #f39c12;
         }

         /* Login Container */
         .sg-login-wrapper {
            width: 100%; max-width: 410px;
            padding: 0;
            position: relative; z-index: 2;
            margin: 0 auto;
         }

         /* Brand Header */
         .sg-brand-header {
            text-align: center;
            margin: 0 0 14px 0;
         }
         .sg-brand-header img {
            width: 62px; height: 62px;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            border: 2px solid rgba(255,255,255,0.12);
         }
         .sg-brand-title {
            margin-top: 8px;
            font-size: 20px; font-weight: 800;
            color: #fff; letter-spacing: -0.4px;
            line-height: 1.2;
         }
         .sg-brand-title span { color: #3BB77E; }
         .sg-brand-sub {
            font-size: 12px; color: rgba(255,255,255,0.55);
            margin-top: 2px; font-weight: 500;
         }

         /* Card */
         .sg-login-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 18px;
            padding: 24px 26px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
         }

         .sg-card-title {
            font-size: 18px; font-weight: 700; color: #fff;
            text-align: center; margin-bottom: 3px;
         }
         .sg-card-subtitle {
            font-size: 12.5px; color: rgba(255,255,255,0.5);
            text-align: center; margin-bottom: 18px; font-weight: 500;
         }

         /* Form Labels */
         .sg-form-label {
            display: block; font-size: 12px; font-weight: 600;
            color: rgba(255,255,255,0.6);
            margin-bottom: 6px; text-transform: uppercase;
            letter-spacing: 0.5px;
         }

         /* Inputs */
         .sg-input-group {
            margin-bottom: 13px; position: relative;
         }
         .sg-input {
            width: 100%; padding: 11px 14px; padding-left: 40px;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.14);
            border-radius: 11px; color: #fff;
            font-size: 13.5px; font-weight: 500;
            transition: all 0.25s ease;
            outline: none;
         }
         .sg-input::placeholder {
            color: rgba(255,255,255,0.45);
         }
         .sg-input:focus {
            border-color: #3BB77E;
            background: rgba(59,183,126,0.08);
            box-shadow: 0 0 0 3px rgba(59,183,126,0.15);
         }
         .sg-input-icon {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.45); font-size: 17px;
            pointer-events: none;
         }
         .sg-input-icon-right {
            position: absolute; right: 13px; top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.45); font-size: 17px;
            cursor: pointer; background: none; border: none;
            transition: color 0.2s;
         }
         .sg-input-icon-right:hover { color: #3BB77E; }

         /* Remember / Forgot Row */
         .sg-options-row {
            display: flex; align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
         }
         .sg-remember {
            display: flex; align-items: center; gap: 7px;
            cursor: pointer;
         }
         .sg-remember input[type="checkbox"] {
            width: 15px; height: 15px; accent-color: #3BB77E;
            cursor: pointer;
         }
         .sg-remember-text {
            font-size: 12.5px; color: rgba(255,255,255,0.6); font-weight: 500;
         }
         .sg-forgot {
            font-size: 12.5px; color: #3BB77E; font-weight: 600;
            text-decoration: none; transition: color 0.2s;
         }
         .sg-forgot:hover { color: #2ecc71; }

         /* Submit Button */
         .sg-submit-btn {
            width: 100%; padding: 11px 14px;
            background: linear-gradient(135deg, #3BB77E 0%, #27ae60 100%);
            border: none; border-radius: 11px;
            color: #fff; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: all 0.25s ease;
            display: flex; align-items: center;
            justify-content: center; gap: 8px;
            letter-spacing: 0.2px;
            box-shadow: 0 4px 15px rgba(59,183,126,0.3);
         }
         .sg-submit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(59,183,126,0.4);
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
         }
         .sg-submit-btn:active { transform: translateY(0); }
         .sg-submit-btn i { font-size: 17px; }

         /* Footer */
         .sg-login-footer {
            text-align: center; margin-top: 14px;
         }
         .sg-home-link {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 12.5px; color: rgba(255,255,255,0.48);
            font-weight: 600; text-decoration: none;
            transition: color 0.2s;
         }
         .sg-home-link:hover { color: #3BB77E; }
         .sg-home-link i { font-size: 15px; }

         /* Validation error & Alert styling */
         .sg-error {
            color: #ff6b6b;
            font-size: 11.5px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
            font-weight: 500;
         }
         .sg-alert-danger {
            background: rgba(231, 76, 60, 0.15);
            border: 1px solid rgba(231, 76, 60, 0.4);
            border-radius: 10px;
            color: #ff6b6b;
            padding: 10px 14px;
            font-size: 12.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            line-height: 1.35;
         }
         .sg-alert-danger i { font-size: 18px; flex-shrink: 0; }
         .sg-input.is-invalid {
            border-color: #ff6b6b !important;
            background: rgba(231, 76, 60, 0.12) !important;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.2) !important;
         }

         /* Compact height / small viewport safeguards */
         @media (max-height: 620px) {
            .sg-brand-header { margin-bottom: 10px; }
            .sg-brand-header img { width: 52px; height: 52px; border-radius: 13px; }
            .sg-brand-title { font-size: 18px; margin-top: 6px; }
            .sg-login-card { padding: 18px 22px; }
            .sg-card-subtitle { margin-bottom: 14px; }
            .sg-input-group { margin-bottom: 10px; }
            .sg-options-row { margin-bottom: 12px; }
            .sg-login-footer { margin-top: 10px; }
         }

         /* Responsive */
         @media (max-width: 480px) {
            .sg-login-card { padding: 20px 18px; }
            .sg-brand-header img { width: 56px; height: 56px; }
            .sg-brand-title { font-size: 19px; }
         }
      </style>
      <!-- Toastr CSS -->
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">
   </head>
   <body class="sg-login-body">
      <!-- Background Circles -->
      <div class="sg-bg-circle sg-bg-circle-1"></div>
      <div class="sg-bg-circle sg-bg-circle-2"></div>
      <div class="sg-bg-circle sg-bg-circle-3"></div>

      <div class="sg-login-wrapper">
         <!-- Brand -->
         <div class="sg-brand-header">
            <a href="/"><img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" /></a>
            <div class="sg-brand-title">Smart <span>Groceries</span></div>
            <div class="sg-brand-sub">Admin Control Panel</div>
         </div>

         <!-- Card -->
         <div class="sg-login-card">
            <div class="sg-card-title">Welcome Back</div>
            <div class="sg-card-subtitle">Sign in to your admin dashboard</div>

            @if (session('error'))
               <div class="sg-alert-danger">
                  <i class="bx bx-error-circle"></i>
                  <div>{{ session('error') }}</div>
               </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
               @csrf

               <!-- Email -->
               <div class="sg-input-group">
                  <i class="bx bx-envelope sg-input-icon"></i>
                  <input type="text" name="email" class="sg-input @error('email') is-invalid @enderror" id="email" placeholder="Email Address or Username" value="{{ old('email') }}" autocomplete="username" required>
                  @error('email')
                     <div class="sg-error"><i class="bx bx-error-circle"></i> {{ $message }}</div>
                  @enderror
               </div>

               <!-- Password -->
               <div class="sg-input-group" id="show_hide_password">
                  <i class="bx bx-lock-alt sg-input-icon"></i>
                  <input type="password" name="password" class="sg-input @error('password') is-invalid @enderror" id="password" placeholder="Password" style="padding-right: 44px;" autocomplete="current-password" required>
                  <a href="javascript:;" class="sg-input-icon-right"><i class="bx bx-hide"></i></a>
                  @error('password')
                     <div class="sg-error"><i class="bx bx-error-circle"></i> {{ $message }}</div>
                  @enderror
               </div>

               <!-- Options -->
               <div class="sg-options-row" style="justify-content: flex-end;">
                  <a href="{{ route('password.request') }}" class="sg-forgot">Forgot password?</a>
               </div>

               <!-- Submit -->
               <button type="submit" class="sg-submit-btn">
                  <i class="bx bxs-lock-open"></i> Sign In
               </button>
            </form>
         </div>

         <!-- Footer -->
         <div class="sg-login-footer">
            <a href="/" class="sg-home-link">
               <i class="bx bx-home-alt"></i> Back to Smart Groceries
            </a>
         </div>
      </div>

      <!-- Bootstrap JS -->
      <script src="{{ asset('back/assets/js/bootstrap.bundle.min.js') }}"></script>
      <!--plugins-->
      <script src="{{ asset('back/assets/js/jquery.min.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
      <script src="{{ asset('back/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
      <!--Password show & hide js -->
      <script>
         $(document).ready(function () {
         	$("#show_hide_password a").on('click', function (event) {
         		event.preventDefault();
         		if ($('#show_hide_password input').attr("type") == "text") {
         			$('#show_hide_password input').attr('type', 'password');
         			$('#show_hide_password a i').addClass("bx-hide");
         			$('#show_hide_password a i').removeClass("bx-show");
         		} else if ($('#show_hide_password input').attr("type") == "password") {
         			$('#show_hide_password input').attr('type', 'text');
         			$('#show_hide_password a i').removeClass("bx-hide");
         			$('#show_hide_password a i').addClass("bx-show");
         		}
         	});
         });
      </script>
      <!--app JS-->
      <script src="{{ asset('back/assets/js/app.js') }}"></script>
      <!-- Toastr JS -->
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
      <script>
         @if(Session::has('message'))
         var type = "{{ Session::get('alert-type','info') }}";
         switch(type){
            case 'info': toastr.info(" {{ Session::get('message') }} "); break;
            case 'success': toastr.success(" {{ Session::get('message') }} "); break;
            case 'warning': toastr.warning(" {{ Session::get('message') }} "); break;
            case 'error': toastr.error(" {{ Session::get('message') }} "); break;
         }
         @endif
      </script>
   </body>
</html>