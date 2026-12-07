@extends('mail.layout')

@section('title', 'Admin Verification Code - Smart Groceries')
@section('header_badge', 'Admin Security')
@section('header_title', 'Verification Code')
@section('header_subtitle', 'Two-factor authentication for Admin Dashboard')

@section('content')
    <p class="greeting">Hello {{ $name }},</p>
    <p class="lead-text">
        Use the 6-digit verification code below to complete your sign-in to the Smart Groceries Admin Dashboard:
    </p>

    <div class="code-box">
        <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; color: #64748b; font-weight: 700; margin-bottom: 6px;">One-Time Passcode</div>
        <div class="code-value">{{ $code }}</div>
    </div>

    <div class="info-card">
        <table>
            <tr>
                <td class="label">Expires In:</td>
                <td class="value">5 minutes</td>
            </tr>
            <tr>
                <td class="label">Login IP:</td>
                <td class="value">{{ $ip }}</td>
            </tr>
        </table>
    </div>

    <div class="notice-box">
        If you did not attempt to sign in, please change your admin password immediately.
    </div>
@endsection
