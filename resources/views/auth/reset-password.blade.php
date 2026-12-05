<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Reset Password — Smart Groceries &amp; Delivery</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="Set a new password for your Smart Groceries account" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="Reset Password — Smart Groceries" />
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

        .sg-rp-stage {
            padding: 40px 0 64px;
            background: radial-gradient(circle at 12% 18%, rgba(59, 183, 126, 0.08), transparent 45%),
                        radial-gradient(circle at 88% 82%, rgba(39, 13, 13, 0.06), transparent 45%),
                        #f8fafc;
            min-height: 68vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
        }

        .sg-rp-card {
            max-width: 880px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #eef2f6;
            box-shadow: 0 24px 60px -20px rgba(15, 23, 42, 0.16);
            overflow: hidden;
        }

        /* Left Branded Panel */
        .sg-rp-left {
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

        .sg-rp-left::after {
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

        .sg-rp-brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 24px;
            position: relative;
            z-index: 2;
        }

        .sg-rp-logo-tile {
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

        .sg-rp-logo-tile img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sg-rp-brand-name {
            font-family: 'Outfit', sans-serif;
            font-size: 17px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
        }

        .sg-rp-brand-name span {
            color: #4ade80;
        }

        .sg-rp-brand-sub {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.65);
            font-weight: 600;
        }

        .sg-rp-hero-title {
            font-family: 'Outfit', sans-serif !important;
            font-size: 24px !important;
            font-weight: 800 !important;
            color: #ffffff !important;
            line-height: 1.25 !important;
            margin: 0 0 10px !important;
            position: relative;
            z-index: 2;
        }

        .sg-rp-hero-desc {
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.74);
            line-height: 1.55;
            margin: 0 0 22px;
            position: relative;
            z-index: 2;
        }

        .sg-rp-rules {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            padding: 16px;
            position: relative;
            z-index: 2;
        }

        .sg-rp-rules-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #86efac;
            margin-bottom: 10px;
            display: block;
        }

        .sg-rp-rule {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 8px;
            transition: color 0.18s ease;
        }

        .sg-rp-rule:last-child {
            margin-bottom: 0;
        }

        .sg-rp-rule-dot {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, 0.28);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.18s ease;
        }

        .sg-rp-rule.is-met {
            color: #ffffff;
            font-weight: 600;
        }

        .sg-rp-rule.is-met .sg-rp-rule-dot {
            background: #3bb77e;
            border-color: #3bb77e;
            color: #ffffff;
        }

        /* Right Form Panel */
        .sg-rp-right {
            padding: 36px 40px;
            background: #ffffff;
        }

        .sg-rp-badge {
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

        .sg-rp-title {
            font-family: 'Outfit', sans-serif !important;
            font-size: 26px !important;
            font-weight: 800 !important;
            color: #253d4e !important;
            margin: 0 0 6px !important;
            letter-spacing: -0.02em;
        }

        .sg-rp-subtitle {
            font-size: 14px;
            color: #64748b;
            line-height: 1.55;
            margin: 0 0 22px;
        }

        .sg-rp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13.5px;
            line-height: 1.5;
            font-weight: 600;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        .sg-rp-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .sg-rp-field {
            margin-bottom: 16px;
        }

        .sg-rp-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .sg-rp-input-wrap {
            position: relative;
        }

        .sg-rp-input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            display: inline-flex;
            pointer-events: none;
            z-index: 2;
        }

        .sg-rp-input.form-control {
            height: 48px !important;
            padding: 0 44px 0 42px !important;
            border-radius: 12px !important;
            border: 1.5px solid #e2e8f0 !important;
            background: #f8fafc !important;
            color: #1e293b !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            box-shadow: none !important;
            transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease !important;
        }

        .sg-rp-input.form-control[readonly] {
            background: #f1f5f9 !important;
            color: #475569 !important;
            font-weight: 600 !important;
            cursor: not-allowed;
        }

        .sg-rp-input.form-control:focus:not([readonly]) {
            background: #ffffff !important;
            border-color: #3bb77e !important;
            box-shadow: 0 0 0 3.5px rgba(59, 183, 126, 0.15) !important;
        }

        .sg-rp-input.is-invalid,
        .sg-rp-input.is-valid {
            background-image: none !important;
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

        .sg-rp-submit {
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
            margin-top: 6px;
            box-shadow: 0 10px 24px rgba(59, 183, 126, 0.3);
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        }

        .sg-rp-submit:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(59, 183, 126, 0.4);
        }

        .sg-rp-footer {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px dashed #e2e8f0;
            text-align: center;
            font-size: 13px;
        }

        .sg-rp-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #3bb77e !important;
            font-weight: 700;
            text-decoration: none !important;
        }

        .sg-rp-back:hover {
            color: #15803d !important;
        }

        @media (max-width: 991px) {
            html, body {
                overflow-x: hidden;
            }
            .sg-rp-stage {
                overflow-x: hidden;
            }
            .sg-rp-card,
            .sg-rp-right,
            .sg-rp-input-wrap {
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
            .sg-rp-input.form-control {
                height: 48px !important;
                padding: 0 44px 0 42px !important;
                box-sizing: border-box !important;
            }
            .sg-rp-input.form-control::placeholder {
                font-size: 14px !important;
            }
        }

        @media (max-width: 767px) {
            .sg-rp-stage {
                padding: 20px 0 44px;
            }
            .sg-rp-card {
                border-radius: 18px;
            }
            .sg-rp-left {
                padding: 22px 20px;
            }
            .sg-rp-brand {
                margin-bottom: 14px;
            }
            .sg-rp-hero-title {
                font-size: 20px !important;
            }
            .sg-rp-hero-desc {
                margin-bottom: 14px;
                font-size: 12.5px;
            }
            .sg-rp-right {
                padding: 24px 20px;
            }
            .sg-rp-title {
                font-size: 22px !important;
            }
        }
    </style>
</head>

<body>
    @include('front.body.pre_loader')
    @include('front.body.header')

    <main class="main pages">
        <section class="sg-rp-stage">
            <div class="container">
                <div class="sg-rp-card">
                    <div class="row g-0">
                        {{-- Left Branded Security Checklist --}}
                        <div class="col-lg-5">
                            <div class="sg-rp-left">
                                <div>
                                    <div class="sg-rp-brand">
                                        <span class="sg-rp-logo-tile">
                                            <img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" />
                                        </span>
                                        <div>
                                            <div class="sg-rp-brand-name">Smart <span>Groceries</span></div>
                                            <div class="sg-rp-brand-sub">Account Security</div>
                                        </div>
                                    </div>

                                    <h2 class="sg-rp-hero-title">Create a strong new password.</h2>
                                    <p class="sg-rp-hero-desc">
                                        Choose a secure password you haven't used before to keep your campus account protected.
                                    </p>
                                </div>

                                <div class="sg-rp-rules">
                                    <span class="sg-rp-rules-title">Password Checklist</span>
                                    <div class="sg-rp-rule" id="rule-length">
                                        <span class="sg-rp-rule-dot">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        </span>
                                        <span>At least 8 characters</span>
                                    </div>
                                    <div class="sg-rp-rule" id="rule-upper">
                                        <span class="sg-rp-rule-dot">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        </span>
                                        <span>An uppercase letter (A–Z)</span>
                                    </div>
                                    <div class="sg-rp-rule" id="rule-lower">
                                        <span class="sg-rp-rule-dot">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        </span>
                                        <span>A lowercase letter (a–z)</span>
                                    </div>
                                    <div class="sg-rp-rule" id="rule-numsym">
                                        <span class="sg-rp-rule-dot">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        </span>
                                        <span>A number or special character</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Right Form Panel --}}
                        <div class="col-lg-7">
                            <div class="sg-rp-right">
                                <span class="sg-rp-badge">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                    Reset Password
                                </span>

                                <h1 class="sg-rp-title">Set new password</h1>
                                <p class="sg-rp-subtitle">
                                    Enter and confirm your new password below to regain access to your account.
                                </p>

                                {{-- Error Messages --}}
                                @if ($errors->any())
                                    <div class="sg-rp-alert">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 2px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="post" action="{{ route('password.store') }}">
                                    @csrf
                                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                                    <div class="sg-rp-field">
                                        <label class="sg-rp-label" for="email">Account Email</label>
                                        <div class="sg-rp-input-wrap">
                                            <span class="sg-rp-input-icon" aria-hidden="true">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                            </span>
                                            <input type="email" required id="email" name="email" value="{{ $request->email }}" class="form-control sg-rp-input" readonly />
                                        </div>
                                    </div>

                                    <div class="sg-rp-field">
                                        <label class="sg-rp-label" for="password">New Password</label>
                                        <div class="sg-rp-input-wrap password-wrapper">
                                            <span class="sg-rp-input-icon" aria-hidden="true">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                            </span>
                                            <input type="password" required id="password" name="password" class="form-control sg-rp-input" placeholder="Enter new password" autocomplete="new-password" autofocus />
                                            <button type="button" class="password-toggle-btn" onclick="togglePassword('password', this)" title="Show password">
                                                <svg class="eye-open" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                <svg class="eye-closed" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="sg-rp-field">
                                        <label class="sg-rp-label" for="password_confirmation">Confirm New Password</label>
                                        <div class="sg-rp-input-wrap password-wrapper">
                                            <span class="sg-rp-input-icon" aria-hidden="true">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                            </span>
                                            <input type="password" required id="password_confirmation" name="password_confirmation" class="form-control sg-rp-input" placeholder="Re-enter new password" autocomplete="new-password" />
                                            <button type="button" class="password-toggle-btn" onclick="togglePassword('password_confirmation', this)" title="Show password">
                                                <svg class="eye-open" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                <svg class="eye-closed" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <button type="submit" class="sg-rp-submit" name="login">
                                        <span>Reset Password</span>
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                    </button>
                                </form>

                                <div class="sg-rp-footer">
                                    <a href="{{ route('login') }}" class="sg-rp-back">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                                        Back to Sign In
                                    </a>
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

        document.addEventListener('DOMContentLoaded', function() {
            var pw = document.getElementById('password');
            if (!pw) return;
            pw.addEventListener('input', function() {
                var val = pw.value || '';
                document.getElementById('rule-length').classList.toggle('is-met', val.length >= 8);
                document.getElementById('rule-upper').classList.toggle('is-met', /[A-Z]/.test(val));
                document.getElementById('rule-lower').classList.toggle('is-met', /[a-z]/.test(val));
                document.getElementById('rule-numsym').classList.toggle('is-met', /[0-9!@#$%^&*(),.?":{}|<>_\-]/.test(val));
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
</body>
</html>
