@extends('mail.layout')

@section('title', 'Welcome to Smart Groceries')
@section('header_badge', 'Welcome Aboard')
@section('header_title', 'Your Account Is Active!')
@section('header_subtitle', "You're ready to shop fresh campus groceries")

@section('content')
    <p class="greeting">Hello {{ $name }},</p>
    <p class="lead-text">
        Your email has been verified and your <strong>Smart Groceries</strong> account is now active.
        Here is a summary of your account details:
    </p>

    <div class="info-card">
        <table>
            <tr>
                <td class="label">Full Name:</td>
                <td class="value">{{ $name }}</td>
            </tr>
            <tr>
                <td class="label">Email Address:</td>
                <td class="value">{{ $email }}</td>
            </tr>
            <tr>
                <td class="label">Password:</td>
                <td class="value">&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull; (as chosen by you)</td>
            </tr>
        </table>
    </div>

    <div class="cta-wrap">
        <a href="{{ route('login') }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
            Sign In &amp; Start Shopping
        </a>
    </div>

    <p style="margin: 0; font-size: 14px; color: #64748b;">
        Thank you for choosing Smart Groceries for fast and affordable delivery.
    </p>
@endsection
