@extends('mail.layout')

@section('title', 'Security Alert: New Admin Sign-In')
@section('accent_color', '#dc2626')
@section('header_badge', 'Security Alert')
@section('header_title', 'New Admin Sign-In Detected')
@section('header_subtitle', 'Sign-in from an unrecognized IP address')

@section('content')
    <p class="greeting">Hello {{ $name }},</p>
    <p class="lead-text">
        Your Smart Groceries Admin account was just accessed from a new IP address. Please review the sign-in details below:
    </p>

    <div class="info-card">
        <table>
            <tr>
                <td class="label">Account:</td>
                <td class="value">{{ $name }} ({{ $email }})</td>
            </tr>
            <tr>
                <td class="label">IP Address:</td>
                <td class="value">{{ $ip }}</td>
            </tr>
            <tr>
                <td class="label">Device / Browser:</td>
                <td class="value">{{ $ua ?: 'Unknown' }}</td>
            </tr>
            <tr>
                <td class="label">Time:</td>
                <td class="value">{{ $time }}</td>
            </tr>
        </table>
    </div>

    <div class="notice-box">
        If this was you, no further action is needed. If you do not recognize this activity, reset your admin password immediately.
    </div>
@endsection
