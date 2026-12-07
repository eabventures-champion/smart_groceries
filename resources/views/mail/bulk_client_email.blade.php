@extends('mail.layout')

@section('title', $emailSubject)
@section('header_badge', 'Smart Groceries Update')
@section('header_title', $emailSubject)

@section('content')
    <p class="greeting">Hello {{ $recipientName }},</p>

    @if(!empty($imagePath) && file_exists($imagePath))
        @php
            $embeddedImageSrc = isset($message)
                ? $message->embed($imagePath)
                : '';
        @endphp
        @if($embeddedImageSrc !== '')
            <div style="margin: 18px 0 22px; text-align: center;">
                <img src="{{ $embeddedImageSrc }}"
                     alt="{{ $imageName ?: $emailSubject }}"
                     style="display: block; max-width: 100%; width: 100%; height: auto; border-radius: 12px; border: 1px solid #e2e8f0;">
            </div>
        @endif
    @endif

    <div class="info-card" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #3bb77e; border-radius: 10px; padding: 20px 22px; margin: 16px 0 22px;">
        <div class="lead-text" style="margin: 0; color: #1e293b; font-size: 15px; line-height: 1.75;">
            {!! nl2br(e(str_replace('{name}', $recipientName, $messageBody))) !!}
        </div>
    </div>

    @if(!empty($ctaText) && !empty($ctaUrl))
        <div class="cta-wrap">
            <a href="{{ $ctaUrl }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
                {{ $ctaText }}
            </a>
        </div>
    @endif

    <p style="margin: 22px 0 0; font-size: 14px; color: #64748b;">
        Thank you for shopping with <strong>Smart Groceries</strong> &mdash; your trusted campus grocery partner.
    </p>
@endsection
