@extends('front.master')
@section('content')
@section('title')
    Track Bulk Quotation — Smart Groceries
@endsection

<div class="sg-bulk-track-page">
    <div class="container">
        <div class="sg-btp-card">
            <span class="sg-btp-pill">Bulk Order Tracking</span>
            <h1>Track Your SG Bulk Quotation</h1>
            <p class="sg-btp-sub">
                Enter your Quote Reference Number (e.g. <strong>SG-BQ-0001</strong>) together with the phone number or email address used on your request.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger rounded-3 mb-3">
                    @foreach ($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('bulk.order.track.lookup') }}" method="POST" class="sg-btp-form">
                @csrf
                <div class="mb-3">
                    <label class="sg-btp-label">Quote Reference No. <span class="text-danger">*</span></label>
                    <input type="text"
                           name="quote_no"
                           value="{{ old('quote_no', $prefillQuoteNo ?? '') }}"
                           placeholder="e.g. SG-BQ-0001"
                           required
                           style="text-transform: uppercase;" />
                </div>
                <div class="mb-4">
                    <label class="sg-btp-label">Phone Number or Email Address <span class="text-danger">*</span></label>
                    <input type="text"
                           name="contact"
                           value="{{ old('contact', auth()->user()?->phone ?: auth()->user()?->email) }}"
                           placeholder="e.g. 0548795583 or name@example.com"
                           required />
                </div>
                <button type="submit" class="sg-btp-submit">View Quotation &amp; Track Progress</button>
            </form>

            <div class="sg-btp-footer">
                <span>Need to start a new bulk request?</span>
                <a href="{{ route('bulk.order.index') }}">Go to Bulk Order Hub &rarr;</a>
            </div>
        </div>
    </div>
</div>

<style>
    .sg-bulk-track-page {
        background: #f8fafc;
        padding: 46px 12px 72px;
    }

    .sg-btp-card {
        max-width: 500px;
        margin: 0 auto;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 22px;
        padding: 28px 24px;
        box-shadow: 0 20px 44px -16px rgba(15, 23, 42, 0.14);
    }

    .sg-btp-pill {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 999px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #15803d;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .sg-btp-card h1 {
        font-size: 24px;
        font-weight: 900;
        color: #253d4e;
        margin: 0 0 8px;
    }

    .sg-btp-sub {
        font-size: 13.5px;
        color: #64748b;
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .sg-btp-label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .sg-btp-form input {
        width: 100%;
        height: 44px !important;
        padding: 0 14px !important;
        border-radius: 12px;
        border: 1.5px solid #cbd5e1;
        background: #f8fafc;
        font-size: 14px;
        font-weight: 600;
        color: #253d4e;
    }

    .sg-btp-form input:focus {
        outline: none;
        background: #ffffff;
        border-color: #3bb77e;
        box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.14);
    }

    button.sg-btp-submit {
        width: 100%;
        height: 46px !important;
        min-height: 0 !important;
        padding: 0 20px !important;
        margin: 0 !important;
        line-height: 1 !important;
        border: none !important;
        border-radius: 12px !important;
        background: linear-gradient(135deg, #15803d 0%, #3bb77e 100%) !important;
        color: #ffffff !important;
        font-size: 14px !important;
        font-weight: 800 !important;
        cursor: pointer;
    }

    .sg-btp-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 8px;
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px dashed #e2e8f0;
        font-size: 13px;
        color: #64748b;
    }

    .sg-btp-footer a {
        font-weight: 800;
        color: #15803d !important;
        text-decoration: none !important;
    }
</style>
@endsection
