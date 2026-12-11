@extends('mail.layout')

@section('title', 'Security Alert: Failed Admin Sign-In Attempt')
@section('accent_color', '#dc2626')
@section('header_badge', 'Security Warning')
@section('header_title', 'Failed Admin Sign-In Detected')
@section('header_subtitle', 'Unsuccessful attempt to access the Admin Control Panel')

@section('content')
    <p class="greeting">Hello {{ $recipient_name ?? 'Admin' }},</p>
    <p class="lead-text">
        A failed or blocked sign-in attempt was detected on the Smart Groceries Admin login page. Please review the event details below:
    </p>

    <div class="info-card">
        <table>
            <tr>
                <td class="label">Attempted Email / Username:</td>
                <td class="value">{{ $input ?: 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Reason:</td>
                <td class="value">{{ $reason_label }}</td>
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
        If this was a mistyped password by an authorized admin, you can ignore this notice. Otherwise, review the <strong>Admin Security Logs</strong> in the dashboard and verify your account credentials.
    </div>
@endsection
