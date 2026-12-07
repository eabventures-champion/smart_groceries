@extends('mail.layout')

@section('title', 'Activate Your Account - Smart Groceries')
@section('header_badge', 'Account Activation')
@section('header_title', 'Verify Your Email Address')
@section('header_subtitle', 'One quick step to activate your Smart Groceries account')

@section('content')
    <p class="greeting">Hello {{ $name }},</p>
    <p class="lead-text">
        Welcome to <strong>Smart Groceries</strong>! Thank you for creating an account with us.
        Please confirm your email address by clicking the button below to activate your account and start shopping.
    </p>

    <div class="cta-wrap">
        <a href="{{ $confirmationUrl }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
            Activate My Account
        </a>
    </div>

    <p style="margin: 0 0 12px; font-size: 14px; color: #475569;">
        This activation link will expire in <strong>24 hours</strong> for your security.
    </p>

    <div class="fallback-link">
        <strong>Button not working?</strong> Copy and paste this link into your browser:<br>
        <a href="{{ $confirmationUrl }}">{{ $confirmationUrl }}</a>
    </div>

    <div class="notice-box">
        If you did not create a Smart Groceries account, you can safely ignore this email.
    </div>
@endsection
