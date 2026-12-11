@extends('mail.layout')

@section('title', 'Security Alert: Admin Dashboard Sign-In')
@section('accent_color', ($is_new_ip ?? true) ? '#dc2626' : '#3bb77e')
@section('header_badge', ($is_new_ip ?? true) ? 'Security Alert' : 'Sign-In Activity')
@section('header_title', ($is_new_ip ?? true) ? 'New Admin Sign-In Detected' : 'Admin Dashboard Sign-In')
@section('header_subtitle', ($is_new_ip ?? true) ? 'Sign-in from an unrecognized IP address' : 'Admin dashboard sign-in activity')

@section('content')
    <p class="greeting">Hello {{ $name }},</p>
    <p class="lead-text">
        @if($is_new_ip ?? true)
            Your Smart Groceries Admin account was just accessed from a new or unrecognized IP address. Please review the sign-in details below:
        @else
            Your Smart Groceries Admin account was just signed into from a recognized IP address. Here are the sign-in details for your records:
        @endif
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
                <td class="label">IP Status:</td>
                <td class="value">{{ ($is_new_ip ?? true) ? 'New / Unrecognized IP' : 'Recognized IP' }}</td>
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
        If this was you, no further action is needed. If you do not recognize this activity, reset your admin password immediately and review the Admin Security Logs.
    </div>
@endsection
