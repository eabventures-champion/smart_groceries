<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="icon" href="{{ asset('back/assets/images/favicon-32x32.png') }}" type="image/png" />
      <link href="{{ asset('back/assets/css/bootstrap.min.css') }}" rel="stylesheet">
      <link href="{{ asset('back/assets/css/icons.css') }}" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
      <title>Admin Verification — Smart Groceries</title>
      <style>
         *, *::before, *::after { box-sizing: border-box; }
         body.sg-login-body {
            margin: 0;
            padding: 16px;
            min-height: 100vh;
            min-height: 100dvh;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
         }
         .sg-login-wrapper {
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
         }
         .sg-brand-header {
            text-align: center;
            margin-bottom: 16px;
         }
         .sg-brand-header img {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.12);
         }
         .sg-brand-title {
            margin-top: 8px;
            font-size: 20px;
            font-weight: 800;
            color: #fff;
         }
         .sg-brand-title span { color: #3BB77E; }
         .sg-login-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 18px;
            padding: 26px 26px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.32);
            text-align: center;
         }
         .sg-shield {
            width: 50px;
            height: 50px;
            margin: 0 auto 12px;
            border-radius: 50%;
            background: rgba(59, 183, 126, 0.18);
            color: #4ade80;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
         }
         .sg-card-title {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 6px;
         }
         .sg-card-subtitle {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.65);
            margin-bottom: 18px;
            line-height: 1.5;
         }
         .sg-card-subtitle strong { color: #86efac; }
         .sg-otp-input {
            width: 100%;
            padding: 13px 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 1.5px solid rgba(255, 255, 255, 0.16);
            border-radius: 12px;
            color: #fff;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0.45em;
            text-align: center;
            outline: none;
            margin-bottom: 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
         }
         .sg-otp-input:focus {
            border-color: #3BB77E;
            box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.2);
         }
         .sg-submit-btn {
            width: 100%;
            padding: 12px 16px;
            background: linear-gradient(135deg, #3BB77E 0%, #27ae60 100%);
            border: none;
            border-radius: 11px;
            color: #fff;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(59, 183, 126, 0.3);
            transition: transform 0.2s, filter 0.2s;
         }
         .sg-submit-btn:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
         }
         .sg-alert-danger {
            background: rgba(231, 76, 60, 0.16);
            border: 1px solid rgba(231, 76, 60, 0.4);
            border-radius: 10px;
            color: #ff8585;
            padding: 10px 14px;
            font-size: 12.5px;
            font-weight: 500;
            margin-bottom: 14px;
            text-align: left;
         }
         .sg-alert-success {
            background: rgba(59, 183, 126, 0.16);
            border: 1px solid rgba(59, 183, 126, 0.4);
            border-radius: 10px;
            color: #86efac;
            padding: 10px 14px;
            font-size: 12.5px;
            font-weight: 500;
            margin-bottom: 14px;
         }
         .sg-resend-row {
            margin-top: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 12.5px;
         }
         .sg-link-btn {
            background: none;
            border: none;
            padding: 0;
            color: #4ade80;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
         }
         .sg-link-btn:hover { text-decoration: underline; }
         .sg-cancel-link {
            color: rgba(255, 255, 255, 0.55);
            text-decoration: none;
            font-weight: 600;
         }
         .sg-cancel-link:hover { color: #ffffff; }
      </style>
   </head>
   <body class="sg-login-body">
      <div class="sg-login-wrapper">
         <div class="sg-brand-header">
            <img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" />
            <div class="sg-brand-title">Smart <span>Groceries</span></div>
         </div>

         <div class="sg-login-card">
            <div class="sg-shield"><i class="bx bx-shield-quarter"></i></div>
            <div class="sg-card-title">Two-Factor Verification</div>
            <div class="sg-card-subtitle">
               Enter the 6-digit security code sent to <strong>{{ $maskedEmail }}</strong>.
            </div>

            @if (session('error'))
               <div class="sg-alert-danger">{{ session('error') }}</div>
            @endif
            @if (session('status'))
               <div class="sg-alert-success">{{ session('status') }}</div>
            @endif
            @error('code')
               <div class="sg-alert-danger">{{ $message }}</div>
            @enderror

            <form method="POST" action="{{ route('admin.2fa.verify') }}">
               @csrf
               <input type="text"
                      name="code"
                      class="sg-otp-input"
                      inputmode="numeric"
                      pattern="[0-9]{6}"
                      maxlength="6"
                      autocomplete="one-time-code"
                      placeholder="••••••"
                      autofocus
                      required>
               <button type="submit" class="sg-submit-btn">Verify &amp; Enter Dashboard</button>
            </form>

            <div class="sg-resend-row">
               <form method="POST" action="{{ route('admin.2fa.resend') }}" style="margin:0;">
                  @csrf
                  <button type="submit" class="sg-link-btn">Resend code</button>
               </form>
               <a href="{{ route('admin.logout') }}" class="sg-cancel-link">Sign out</a>
            </div>
         </div>
      </div>
   </body>
</html>
