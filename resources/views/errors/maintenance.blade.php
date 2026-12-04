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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(16, 185, 129, 0.12);
            max-width: 540px;
            width: 100%;
            padding: 44px 36px;
            text-align: center;
            border: 1px solid #d1fae5;
        }
        .logo {
            max-width: 130px;
            margin-bottom: 20px;
        }
        .badge {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            font-weight: 600;
            font-size: 12px;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 18px;
        }
        h1 {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 14px;
        }
        p {
            font-size: 16px;
            line-height: 1.65;
            color: #4b5563;
            margin-bottom: 22px;
        }
        .eta {
            background: #f3f4f6;
            border-radius: 12px;
            padding: 12px 18px;
            font-size: 14px;
            color: #374151;
            margin-bottom: 26px;
            display: inline-block;
        }
        .eta strong { color: #059669; }
        .btn {
            display: inline-block;
            background: #10b981;
            color: #ffffff;
            font-weight: 600;
            font-size: 15px;
            padding: 12px 26px;
            border-radius: 10px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .btn:hover { background: #059669; }
        .footer {
            margin-top: 28px;
            font-size: 13px;
            color: #9ca3af;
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

        <div class="footer">
            &copy; {{ date('Y') }} Smart Groceries. Thank you for your patience.
        </div>
    </div>
</body>
</html>
