@extends('mail.layout')

@php
    $identityLabel = ucfirst((string) ($registeredUser->status_identity ?: 'customer'));
@endphp

@section('title', 'New User Account Created')
@section('header_badge', 'New Registration')
@section('header_title', 'New User Account Created')
@section('header_subtitle', 'A new ' . $identityLabel . ' just registered on Smart Groceries')

@section('content')
    <p class="greeting">Hello Admin,</p>
    <p class="lead-text">
        A new user has just created an account on <strong>Smart Groceries</strong>. Here are their registration details:
    </p>

    <div class="info-card">
        <table>
            <tr>
                <td class="label">Full Name:</td>
                <td class="value">{{ $registeredUser->name }}</td>
            </tr>
            <tr>
                <td class="label">Email Address:</td>
                <td class="value">{{ $registeredUser->email }}</td>
            </tr>
            <tr>
                <td class="label">Account Type:</td>
                <td class="value">{{ $identityLabel }}</td>
            </tr>
            @if(!empty($registeredUser->student_id))
                <tr>
                    <td class="label">Student / Customer ID:</td>
                    <td class="value">{{ $registeredUser->student_id }}</td>
                </tr>
            @endif
            @if(!empty($registeredUser->institution))
                <tr>
                    <td class="label">Institution:</td>
                    <td class="value">{{ $registeredUser->institution }}</td>
                </tr>
            @endif
            @if(!empty($registeredUser->resident_type) || !empty($registeredUser->location))
                <tr>
                    <td class="label">Residence / Location:</td>
                    <td class="value">
                        {{ trim(implode(' · ', array_filter([
                            $registeredUser->resident_type ? ucfirst((string) $registeredUser->resident_type) : null,
                            $registeredUser->location ?: null,
                        ]))) }}
                    </td>
                </tr>
            @endif
            @if(!empty($registeredUser->year_of_admission) || !empty($registeredUser->year_of_completion))
                <tr>
                    <td class="label">Study Period:</td>
                    <td class="value">{{ $registeredUser->year_of_admission ?: '—' }} &ndash; {{ $registeredUser->year_of_completion ?: '—' }}</td>
                </tr>
            @endif
            @if($referrer)
                <tr>
                    <td class="label">Referred By:</td>
                    <td class="value">{{ $referrer->name }} ({{ $referrer->email }})</td>
                </tr>
            @endif
            <tr>
                <td class="label">Account Status:</td>
                <td class="value">{{ $registeredUser->status === 'active' ? 'Active (Email Verified)' : 'Pending Email Activation' }}</td>
            </tr>
            <tr>
                <td class="label">Registered At:</td>
                <td class="value">{{ $registeredUser->created_at ? $registeredUser->created_at->toDayDateTimeString() : now()->toDayDateTimeString() }}</td>
            </tr>
        </table>
    </div>

    <div class="cta-wrap">
        <a href="{{ route('admin.client.detail', $registeredUser->id) }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
            View Client Profile
        </a>
    </div>

    <p style="margin: 0; font-size: 13px; color: #64748b;">
        This is an automated notification from Smart Groceries admin monitoring.
    </p>
@endsection
