@extends('mail.layout')

@section('title', $emailSubject)
@section('header_badge', 'Smart Groceries Update')
@section('header_title', $emailSubject)

@section('content')
    <p class="greeting">Hello {{ $recipientName }},</p>

    <div class="lead-text" style="color: #334155; font-size: 15px; line-height: 1.7;">
        {!! nl2br(e(str_replace('{name}', $recipientName, $messageBody))) !!}
    </div>

    @if(!empty($ctaText) && !empty($ctaUrl))
        <div class="cta-wrap">
            <a href="{{ $ctaUrl }}" class="btn-primary" style="display: inline-block; background-color: #3bb77e; color: #ffffff !important; text-decoration: none; padding: 13px 28px; border-radius: 10px; font-size: 15px; font-weight: 700;">
                {{ $ctaText }}
            </a>
        </div>
    @endif
@endsection
