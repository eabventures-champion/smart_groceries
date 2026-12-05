<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Forgot Password — Smart Groceries &amp; Delivery</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="Reset your Smart Groceries account password" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="Forgot Password — Smart Groceries" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('front/assets/imgs/theme/favicon.svg') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('front/assets/css/plugins/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/assets/css/main.css?v=5.3') }}" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" />

    <style>
        /* Prevent sticky sub-navbar jump on scroll */
        .sticky-bar.stick {
            position: relative !important;
            top: auto !important;
            animation: none !important;
            box-shadow: none !important;
        }

        .sg-fp-stage {
            padding: 40px 0 64px;
            background: radial-gradient(circle at 12% 18%, rgba(59, 183, 126, 0.08), transparent 45%),
                        radial-gradient(circle at 88% 82%, rgba(39, 13, 13, 0.06), transparent 45%),
                        #f8fafc;
            min-height: 68vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
        }

        .sg-fp-card {
            max-width: 880px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #eef2f6;
            box-shadow: 0 24px 60px -20px rgba(15, 23, 42, 0.16);
            overflow: hidden;
        }

        /* Left Branded Panel */
        .sg-fp-left {
            background: linear-gradient(155deg, #270d0d 0%, #3d1515 58%, #220b0b 100%);
            color: #ffffff;
            padding: 36px 32px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .sg-fp-left::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 183, 126, 0.24) 0%, transparent 70%);
            bottom: -70px;
            right: -60px;
            pointer-events: none;
        }

        .sg-fp-brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 24px;
            position: relative;
            z-index: 2;
        }

        .sg-fp-logo-tile {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            padding: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sg-fp-logo-tile img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sg-fp-brand-name {
            font-family: 'Outfit', sans-serif;
            font-size: 17px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
        }

        .sg-fp-brand-name span {
            color: #4ade80;
        }

        .sg-fp-brand-sub {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.65);
            font-weight: 600;
        }

        .sg-fp-hero-title {
            font-family: 'Outfit', sans-serif !important;
            font-size: 24px !important;
            font-weight: 800 !important;
            color: #ffffff !important;
            line-height: 1.25 !important;
            margin: 0 0 10px !important;
            position: relative;
            z-index: 2;
        }

        .sg-fp-hero-desc {
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.74);
            line-height: 1.55;
            margin: 0 0 24px;
            position: relative;
            z-index: 2;
        }

        .sg-fp-steps {
            display: flex;
            flex-direction: column;
            gap: 12px;
            position: relative;
            z-index: 2;
        }

        .sg-fp-step {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.88);
            font-weight: 500;
        }

        .sg-fp-step-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(74, 222, 128, 0.2);
            border: 1px solid rgba(74, 222, 128, 0.4);
            color: #86efac;
            font-size: 11.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Right Form Panel */
        .sg-fp-right {
            padding: 38px 40px;
            background: #ffffff;
        }

        .sg-fp-badge {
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
            margin-bottom: 14px;
        }

        .sg-fp-title {
            font-family: 'Outfit', sans-serif !important;
            font-size: 26px !important;
            font-weight: 800 !important;
            color: #253d4e !important;
            margin: 0 0 8px !important;
            letter-spacing: -0.02em;
        }

        .sg-fp-subtitle {
            font-size: 14px;
            color: #64748b;
            line-height: 1.55;
            margin: 0 0 24px;
        }

        .sg-fp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13.5px;
            line-height: 1.5;
            font-weight: 600;
        }

        .sg-fp-alert.is-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .sg-fp-alert.is-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        .sg-fp-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .sg-fp-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .sg-fp-input-wrap {
            position: relative;
            margin-bottom: 18px;
        }

        .sg-fp-input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            display: inline-flex;
            pointer-events: none;
        }

        .sg-fp-input.form-control {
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

        .sg-fp-input.form-control:focus {
            background: #ffffff !important;
            border-color: #3bb77e !important;
            box-shadow: 0 0 0 3.5px rgba(59, 183, 126, 0.15) !important;
        }

        .sg-fp-submit {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
            color: #ffffff !important;
            font-family: 'Outfit', sans-serif;
            font-size: 15px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(59, 183, 126, 0.3);
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        }

        .sg-fp-submit:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(59, 183, 126, 0.4);
        }

        .sg-fp-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px dashed #e2e8f0;
            font-size: 13px;
            flex-wrap: wrap;
        }

        .sg-fp-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #3bb77e !important;
            font-weight: 700;
            text-decoration: none !important;
        }

        .sg-fp-back:hover {
            color: #15803d !important;
        }

        .sg-fp-register {
            color: #64748b;
            font-weight: 500;
        }

        .sg-fp-register a {
            color: #253d4e !important;
            font-weight: 700;
            text-decoration: none !important;
        }

        .sg-fp-register a:hover {
            color: #3bb77e !important;
        }

        @media (max-width: 991px) {
            html, body {
                overflow-x: hidden;
            }
            .sg-fp-stage {
                overflow-x: hidden;
            }
            .sg-fp-card,
            .sg-fp-right,
            .sg-fp-input-wrap {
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
            .sg-fp-input.form-control {
                height: 48px !important;
                padding: 0 14px 0 42px !important;
                box-sizing: border-box !important;
            }
            .sg-fp-input.form-control::placeholder {
                font-size: 14px !important;
            }
        }

        @media (max-width: 767px) {
            .sg-fp-stage {
                padding: 20px 0 44px;
            }
            .sg-fp-card {
                border-radius: 18px;
            }
            .sg-fp-left {
                padding: 22px 20px;
            }
            .sg-fp-brand {
                margin-bottom: 14px;
            }
            .sg-fp-hero-title {
                font-size: 20px !important;
            }
            .sg-fp-hero-desc {
                margin-bottom: 14px;
                font-size: 12.5px;
            }
            .sg-fp-steps {
                gap: 8px;
            }
            .sg-fp-right {
                padding: 24px 20px;
            }
            .sg-fp-title {
                font-size: 22px !important;
            }
        }
    </style>
</head>

<body>
    @include('front.body.pre_loader')
    @include('front.body.header')

    <main class="main pages">
        <section class="sg-fp-stage">
            <div class="container">
                <div class="sg-fp-card">
                    <div class="row g-0">
                        {{-- Left Branded Recovery Guide --}}
                        <div class="col-lg-5">
                            <div class="sg-fp-left">
                                <div>
                                    <div class="sg-fp-brand">
                                        <span class="sg-fp-logo-tile">
                                            <img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" />
                                        </span>
                                        <div>
                                            <div class="sg-fp-brand-name">Smart <span>Groceries</span></div>
                                            <div class="sg-fp-brand-sub">Account Recovery</div>
                                        </div>
                                    </div>

                                    <h2 class="sg-fp-hero-title">Locked out? We'll get you back in fast.</h2>
                                    <p class="sg-fp-hero-desc">
                                        Reset your password securely in seconds and get right back to ordering your campus essentials.
                                    </p>
                                </div>

                                <div class="sg-fp-steps">
                                    <div class="sg-fp-step">
                                        <span class="sg-fp-step-num">1</span>
                                        <span>Enter your registered email address</span>
                                    </div>
                                    <div class="sg-fp-step">
                                        <span class="sg-fp-step-num">2</span>
                                        <span>Open the reset link sent to your inbox</span>
                                    </div>
                                    <div class="sg-fp-step">
                                        <span class="sg-fp-step-num">3</span>
                                        <span>Create a new password &amp; sign in</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Right Form Panel --}}
                        <div class="col-lg-7">
                            <div class="sg-fp-right">
                                <span class="sg-fp-badge">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    Password Recovery
                                </span>

                                <h1 class="sg-fp-title">Forgot your password?</h1>
                                <p class="sg-fp-subtitle">
                                    No problem. Enter the email address linked to your account and we'll send you a secure password reset link.
                                </p>

                                {{-- Success Message --}}
                                @if (session('status'))
                                    <div class="sg-fp-alert is-success">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 2px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                        <span>{{ session('status') }}</span>
                                    </div>
                                @endif

                                {{-- Error Messages --}}
                                @if ($errors->any())
                                    <div class="sg-fp-alert is-error">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 2px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="post" action="{{ route('password.email') }}">
                                    @csrf
                                    <label class="sg-fp-label" for="email">Email Address</label>
                                    <div class="sg-fp-input-wrap">
                                        <span class="sg-fp-input-icon" aria-hidden="true">
                                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                        </span>
                                        <input type="email" required id="email" name="email" value="{{ old('email') }}" class="form-control sg-fp-input" placeholder="you@example.com" autocomplete="email" autofocus />
                                    </div>

                                    <button type="submit" class="sg-fp-submit" name="login">
                                        <span>Email Password Reset Link</span>
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                    </button>
                                </form>

                                <div class="sg-fp-footer">
                                    <a href="{{ route('login') }}" class="sg-fp-back">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                                        Back to Sign In
                                    </a>
                                    <span class="sg-fp-register">
                                        New here? <a href="{{ route('register') }}">Create account</a>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('front.body.footer')

    <!-- Core JS -->
    <script src="{{ asset('front/assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/vendor/modernizr-3.6.0.min.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/vendor/jquery-migrate-3.3.0.min.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/plugins/slick.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/plugins/scrollup.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/main.js?v=' . (file_exists(public_path('front/assets/js/main.js')) ? filemtime(public_path('front/assets/js/main.js')) : '5.7')) }}" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" defer></script>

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
