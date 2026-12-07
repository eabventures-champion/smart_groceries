<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>@yield('title', 'Smart Groceries')</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 0;
            color: #334155;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }
        table {
            border-collapse: collapse;
        }
        .email-wrapper {
            width: 100%;
            background-color: #f1f5f9;
            padding: 28px 14px;
        }
        .email-card {
            width: 100%;
            max-width: 620px;
            background-color: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }
        .email-header {
            background-color: #2b0f0f;
            background: linear-gradient(135deg, #270d0d 0%, #3d1515 55%, #2b0f0f 100%);
            padding: 28px 32px 24px;
            color: #ffffff;
        }
        .brand-row {
            margin-bottom: 18px;
        }
        .brand-logo-box {
            display: inline-block;
            background-color: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 12px;
            padding: 6px;
            vertical-align: middle;
        }
        .brand-title {
            font-size: 18px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.2px;
            line-height: 1.2;
        }
        .brand-tagline {
            font-size: 11px;
            color: #cbd5e1;
            letter-spacing: 0.3px;
            margin-top: 2px;
        }
        .header-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            padding: 4px 10px;
            border-radius: 999px;
            background-color: rgba(59, 183, 126, 0.2);
            color: #86efac;
            border: 1px solid rgba(134, 239, 172, 0.35);
            margin-bottom: 10px;
        }
        .header-title {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.3;
        }
        .header-subtitle {
            margin: 6px 0 0;
            font-size: 14px;
            color: #e2e8f0;
            line-height: 1.45;
        }
        .email-body {
            padding: 32px;
            color: #334155;
            font-size: 15px;
            line-height: 1.65;
        }
        .greeting {
            margin: 0 0 12px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }
        .lead-text {
            margin: 0 0 20px;
            color: #475569;
        }
        .amount-banner {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-left: 4px solid #3bb77e;
            border-radius: 10px;
            padding: 18px 20px;
            margin: 18px 0 24px;
        }
        .amount-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #065f46;
            font-weight: 700;
        }
        .amount-value {
            font-size: 26px;
            font-weight: 800;
            color: #047857;
            margin-top: 4px;
        }
        .amount-meta {
            font-size: 13px;
            color: #065f46;
            margin-top: 4px;
        }
        .section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #0f172a;
            margin: 22px 0 10px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 6px;
        }
        .info-card {
            background-color: #f8fafc;
            border-radius: 10px;
            padding: 16px 20px;
            border: 1px solid #e2e8f0;
            margin: 16px 0;
        }
        .info-card table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-card td {
            padding: 6px 0;
            vertical-align: top;
            font-size: 14px;
        }
        .info-card td.label {
            font-weight: 600;
            color: #64748b;
            width: 38%;
        }
        .info-card td.value {
            color: #0f172a;
            font-weight: 600;
            word-break: break-word;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 14px;
        }
        .items-table th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 700;
            text-align: left;
            padding: 10px 12px;
            border-bottom: 2px solid #e2e8f0;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .items-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
        }
        .items-table th.num,
        .items-table td.num {
            text-align: right;
            white-space: nowrap;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 14px;
        }
        .totals-table td {
            padding: 6px 12px;
        }
        .totals-table td.label {
            text-align: right;
            color: #64748b;
            width: 72%;
        }
        .totals-table td.value {
            text-align: right;
            font-weight: 600;
            color: #0f172a;
            white-space: nowrap;
        }
        .totals-table tr.grand-total td {
            border-top: 2px solid #e2e8f0;
            padding-top: 10px;
            font-size: 16px;
            font-weight: 800;
            color: #047857;
        }
        .cta-wrap {
            text-align: center;
            margin: 26px 0 22px;
        }
        .btn-primary {
            display: inline-block;
            background-color: #3bb77e;
            color: #ffffff !important;
            text-decoration: none;
            padding: 13px 28px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }
        .btn-danger {
            display: inline-block;
            background-color: #dc2626;
            color: #ffffff !important;
            text-decoration: none;
            padding: 13px 28px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }
        .code-box {
            background-color: #f8fafc;
            border: 1px dashed #3bb77e;
            border-radius: 12px;
            padding: 18px 20px;
            text-align: center;
            margin: 20px 0;
        }
        .code-value {
            font-family: 'Courier New', Courier, monospace;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 8px;
            color: #0f172a;
        }
        .fallback-link {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 12px;
            color: #64748b;
            word-break: break-all;
            margin-top: 16px;
        }
        .fallback-link a {
            color: #15803d;
            text-decoration: underline;
        }
        .notice-box {
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 4px solid #f59e0b;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 13px;
            color: #92400e;
            margin-top: 18px;
        }
        .email-footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 20px 32px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            line-height: 1.6;
        }
        .email-footer a {
            color: #15803d;
            text-decoration: none;
            font-weight: 600;
        }
        @media only screen and (max-width: 600px) {
            .email-header {
                padding: 24px 20px 20px !important;
            }
            .email-body {
                padding: 24px 20px !important;
            }
            .email-footer {
                padding: 18px 20px !important;
            }
            .code-value {
                font-size: 26px !important;
                letter-spacing: 5px !important;
            }
        }
    </style>
</head>
<body style="background-color: #f1f5f9; margin: 0; padding: 0;">
    @php
        $accentColor = trim($__env->yieldContent('accent_color', '#3bb77e'));
        $logoPath = public_path('front/assets/imgs/theme/smart_5.png');
        $logoSrc = (isset($message) && file_exists($logoPath))
            ? $message->embed($logoPath)
            : asset('front/assets/imgs/theme/smart_5.png');
    @endphp
    <table class="email-wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color: #f1f5f9; width: 100%;">
        <tr>
            <td align="center" style="padding: 28px 14px;">
                <table class="email-card" width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width: 620px; background-color: #ffffff; border-radius: 14px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <tr>
                        <td class="email-header" bgcolor="#2b0f0f" style="background-color: #2b0f0f; background: linear-gradient(135deg, #270d0d 0%, #3d1515 55%, #2b0f0f 100%); padding: 28px 32px 24px; border-bottom: 4px solid {{ $accentColor }};">
                            <table class="brand-row" width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin-bottom: 18px;">
                                <tr>
                                    <td style="width: 58px; vertical-align: middle;">
                                        <span class="brand-logo-box" style="display: inline-block; background-color: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.22); border-radius: 12px; padding: 6px;">
                                            <img src="{{ $logoSrc }}" alt="Smart Groceries" width="44" height="44" style="display: block; width: 44px; height: 44px; border: 0; border-radius: 8px;">
                                        </span>
                                    </td>
                                    <td style="padding-left: 12px; vertical-align: middle;">
                                        <div class="brand-title" style="font-size: 18px; font-weight: 800; color: #ffffff; line-height: 1.2;">Smart Groceries</div>
                                        <div class="brand-tagline" style="font-size: 11px; color: #cbd5e1; margin-top: 2px;">Campus Groceries &bull; Fast Delivery</div>
                                    </td>
                                </tr>
                            </table>

                            @hasSection('header_badge')
                                <div class="header-badge" style="display: inline-block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.7px; padding: 4px 10px; border-radius: 999px; background-color: rgba(255, 255, 255, 0.14); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.24); margin-bottom: 10px;">@yield('header_badge')</div>
                            @endif

                            <h1 class="header-title" style="margin: 0; font-size: 22px; font-weight: 800; color: #ffffff; line-height: 1.3;">@yield('header_title', 'Smart Groceries')</h1>

                            @hasSection('header_subtitle')
                                <p class="header-subtitle" style="margin: 6px 0 0; font-size: 14px; color: #e2e8f0; line-height: 1.45;">@yield('header_subtitle')</p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="email-body" style="padding: 32px; background-color: #ffffff; color: #334155; font-size: 15px; line-height: 1.65;">
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td class="email-footer" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 20px 32px; text-align: center; font-size: 12px; color: #64748b;">
                            <p style="margin: 0 0 6px;">
                                <a href="{{ url('/') }}" style="color: #15803d; text-decoration: none; font-weight: 600;">Smart Groceries</a> &middot; Fresh Campus Groceries Delivered Fast
                            </p>
                            <p style="margin: 0;">&copy; {{ date('Y') }} Smart Groceries. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
