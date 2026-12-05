<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $maintenance['title'] ?? 'Scheduled Maintenance' }} — Smart Groceries</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #f4faf6 0%, #e7f5ec 100%);
            color: #1f2937;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: max(16px, env(safe-area-inset-top)) 16px max(16px, env(safe-area-inset-bottom));
            -webkit-font-smoothing: antialiased;
        }
        .card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(16, 185, 129, 0.12);
            max-width: 500px;
            width: 100%;
            padding: 32px 30px;
            text-align: center;
            border: 1px solid #d1fae5;
        }
        .logo {
            max-width: 96px;
            height: auto;
            margin-bottom: 14px;
        }
        .badge {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            font-weight: 700;
            font-size: 11.5px;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            padding: 5px 13px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        h1 {
            font-size: 25px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 10px;
            line-height: 1.25;
        }
        p {
            font-size: 15px;
            line-height: 1.6;
            color: #4b5563;
            margin-bottom: 18px;
        }
        .eta {
            background: #f3f4f6;
            border-radius: 12px;
            padding: 10px 16px;
            font-size: 13.5px;
            color: #374151;
            margin-bottom: 18px;
            display: inline-block;
            max-width: 100%;
        }
        .eta strong { color: #059669; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #10b981;
            color: #ffffff;
            font-weight: 700;
            font-size: 15px;
            min-height: 46px;
            padding: 10px 28px;
            border-radius: 12px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease;
            -webkit-tap-highlight-color: transparent;
        }
        .btn:hover { background: #059669; transform: translateY(-1px); }
        .contact-box {
            margin-top: 18px;
            padding: 14px 16px;
            border-radius: 14px;
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            width: 100%;
        }
        .contact-label {
            font-size: 12.5px;
            font-weight: 600;
            color: #4b5563;
            line-height: 1.4;
        }
        .contact-phones {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            width: 100%;
        }
        .contact-phone-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 40px;
            padding: 7px 14px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #bbf7d0;
            color: #15803d;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.16s ease, color 0.16s ease, border-color 0.16s ease;
            -webkit-tap-highlight-color: transparent;
        }
        .contact-phone-link:hover {
            background: #10b981;
            border-color: #10b981;
            color: #ffffff;
        }
        .footer {
            margin-top: 18px;
            font-size: 12.5px;
            color: #9ca3af;
            line-height: 1.4;
        }

        @media (max-width: 576px) {
            body {
                padding: max(12px, env(safe-area-inset-top)) 12px max(12px, env(safe-area-inset-bottom));
            }
            .card {
                padding: 24px 18px;
                border-radius: 18px;
            }
            .logo {
                max-width: 78px;
                margin-bottom: 12px;
            }
            h1 {
                font-size: 21px;
            }
            p {
                font-size: 14px;
                margin-bottom: 16px;
            }
            .btn {
                width: 100%;
            }
            .contact-box {
                padding: 12px;
                margin-top: 16px;
            }
            .contact-phone-link {
                width: 100%;
                min-height: 44px;
                font-size: 14.5px;
            }
            .footer {
                margin-top: 16px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="card">
        <img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" class="logo" onerror="this.style.display='none'">
        <div><span class="badge">Scheduled Maintenance</span></div>
        <h1>{{ $maintenance['title'] ?? "We'll Be Right Back!" }}</h1>
        <p>{{ $maintenance['message'] ?? 'Smart Groceries is currently undergoing scheduled maintenance. Please check back shortly.' }}</p>

        @if(!empty($maintenance['retry_after']))
            <div class="eta">
                Expected back online: <strong>{{ $maintenance['retry_after'] }}</strong>
            </div>
            <br>
        @endif

        <button class="btn" onclick="window.location.reload()">Check Again</button>

        @php
            $supportPhone = '';
            try {
                $siteSetting = \App\Models\SiteSetting::cached();
                $supportPhone = trim((string) optional($siteSetting)->support_phone);
            } catch (\Throwable $e) {
                $supportPhone = '';
            }
            $phoneNumbers = array_values(array_filter(array_map('trim', explode('/', $supportPhone))));
        @endphp

        @if(!empty($phoneNumbers))
            <div class="contact-box">
                <span class="contact-label">Need urgent assistance? Reach out to our support team:</span>
                <div class="contact-phones">
                    @foreach($phoneNumbers as $phone)
                        @php
                            $telHref = preg_replace('/[^0-9+]/', '', $phone);
                        @endphp
                        <a href="{{ $telHref ? 'tel:' . $telHref : 'javascript:;' }}" class="contact-phone-link">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <span>{{ $phone }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="footer">
            &copy; {{ date('Y') }} Smart Groceries. Thank you for your patience.
        </div>
    </div>
</body>
</html>
