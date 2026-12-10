@extends('back.admin.master')

@section('content')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Admin Security</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Admin 2FA (Developer)</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            {{-- Live Status Card --}}
            <div class="card border-top border-0 border-4 {{ $twoFactor['enabled'] ? 'border-success' : 'border-secondary' }} mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h5 class="mb-1 d-flex align-items-center gap-2">
                                <span>Two-Factor Authentication (2FA):</span>
                                @if($twoFactor['enabled'])
                                    <span class="badge bg-success">2FA ENABLED</span>
                                @else
                                    <span class="badge bg-secondary">2FA DISABLED</span>
                                @endif
                            </h5>
                            @if($twoFactor['enabled'])
                                <p class="text-muted mb-0 small">
                                    Admins are required to enter a 6-digit email verification code after signing in with their password.
                                    @if(!empty($twoFactor['updated_by']))
                                        <br>Last updated by <strong>{{ $twoFactor['updated_by'] }}</strong>
                                        @if(!empty($twoFactor['updated_at']))
                                            on {{ \Carbon\Carbon::parse($twoFactor['updated_at'])->format('d M Y, h:i A') }}
                                        @endif
                                    @endif
                                </p>
                            @else
                                <p class="text-muted mb-0 small">
                                    Email OTP verification on admin sign-in is currently turned off (default). Admins sign in directly with their credentials.
                                    @if(!empty($twoFactor['updated_by']))
                                        <br>Last updated by <strong>{{ $twoFactor['updated_by'] }}</strong>
                                        @if(!empty($twoFactor['updated_at']))
                                            on {{ \Carbon\Carbon::parse($twoFactor['updated_at'])->format('d M Y, h:i A') }}
                                        @endif
                                    @endif
                                </p>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('admin.security.2fa.toggle') }}" onsubmit="return confirm('{{ $twoFactor['enabled'] ? 'Disable Admin 2FA? Admins will sign in without an email OTP code, while admin sign-in alert notifications will stay active.' : 'Enable Admin 2FA? All admins will be required to verify a 6-digit email OTP code on sign-in.' }}');">
                            @csrf
                            <input type="hidden" name="action" value="{{ $twoFactor['enabled'] ? 'disable' : 'enable' }}">
                            @if($twoFactor['enabled'])
                                <button type="submit" class="btn btn-outline-danger px-4">
                                    <i class="bx bx-shield-x me-1"></i> Disable 2FA
                                </button>
                            @else
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="bx bx-shield-quarter me-1"></i> Enable 2FA
                                </button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            {{-- Companion Security Info Card --}}
            <div class="card border-top border-0 border-4 border-info">
                <div class="card-header py-3">
                    <h6 class="mb-0 d-flex align-items-center justify-content-between">
                        <span><i class="bx bx-bell me-1"></i> Admin Sign-In Alert Notifications</span>
                        <span class="badge bg-info text-dark">ALWAYS ACTIVE</span>
                    </h6>
                </div>
                <div class="card-body p-4">
                    <p class="mb-2 text-dark">
                        Regardless of whether Two-Factor Authentication (2FA) is enabled or disabled, Smart Groceries continues to monitor and report admin account logins:
                    </p>
                    <ul class="mb-0 text-muted small">
                        <li class="mb-1"><strong>Sign-In Alert Email:</strong> Every admin receives an email notification (<code>Security Alert: New Admin Dashboard Sign-In</code>) with the account name, IP address, device/browser, and sign-in time when accessing their account from an unrecognized IP.</li>
                        <li><strong>Audit Logging:</strong> All successful and failed admin login attempts continue to be recorded in the security logs.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
