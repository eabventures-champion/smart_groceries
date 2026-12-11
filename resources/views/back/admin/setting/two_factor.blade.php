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
        <div class="ms-auto">
            <a href="{{ route('admin.security.logs.index') }}" class="btn btn-outline-primary btn-sm px-3">
                <i class="bx bx-list-check me-1"></i> View All Security Logs
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-10 mx-auto">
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
            <div class="card border-top border-0 border-4 border-info mb-4">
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
                        <li class="mb-1"><strong>Sign-In Alert Email:</strong> Every admin receives an email notification (<code>Security Alert: New Admin Dashboard Sign-In</code>) on every successful sign-in (marking New vs. Recognized IP) with the account name, IP address, device/browser, and sign-in time.</li>
                        <li class="mb-1"><strong>Failed &amp; Rate-Limited Alerts:</strong> Failed password attempts, rate-limit lockouts, and 2FA lockouts trigger <code>Security Alert: Failed Admin Sign-In Attempt</code> emails to the targeted admin or Super Admin / Developer accounts.</li>
                        <li><strong>Audit Logging:</strong> All successful, failed, rate-limited, and 2FA events are recorded in the <strong>Admin Security Logs</strong> below as well as <code>storage/logs/laravel.log</code>.</li>
                    </ul>
                </div>
            </div>

            {{-- Recent Admin Security Logs Card --}}
            <div class="card border-top border-0 border-4 border-primary">
                <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h6 class="mb-0"><i class="bx bx-history me-1"></i> Recent Security Activity</h6>
                        <small class="text-muted">
                            {{ number_format($logStats['total'] ?? 0) }} total events &bull;
                            <span class="text-success">{{ number_format($logStats['success'] ?? 0) }} successful</span> &bull;
                            <span class="text-danger">{{ number_format($logStats['failed'] ?? 0) }} failed / blocked</span>
                        </small>
                    </div>
                    <a href="{{ route('admin.security.logs.index') }}" class="btn btn-sm btn-primary px-3">
                        View All Security Logs &rarr;
                    </a>
                </div>
                <div class="card-body p-0">
                    @if(!($logsTableReady ?? false))
                        <div class="p-4 text-center text-muted small">
                            The <code>admin_security_logs</code> database table has not been migrated yet. Run <code>php artisan migrate</code> to enable dashboard security log history.
                        </div>
                    @elseif(($recentLogs ?? collect())->isEmpty())
                        <div class="p-4 text-center text-muted small">
                            No admin security events recorded yet. Future successful and failed login attempts will appear here automatically.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Time</th>
                                        <th>Event</th>
                                        <th>Account / Email</th>
                                        <th>IP Address</th>
                                        <th>Device / Browser</th>
                                        <th>Reason / Details</th>
                                        <th>Email Alert</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentLogs as $log)
                                        @php
                                            $badgeClass = match($log->status) {
                                                'success' => 'bg-success',
                                                'failed' => 'bg-danger',
                                                'warning' => 'bg-warning text-dark',
                                                default => 'bg-info text-dark',
                                            };
                                        @endphp
                                        <tr>
                                            <td class="small text-nowrap">
                                                {{ $log->created_at ? $log->created_at->format('d M Y, h:i A') : '—' }}
                                            </td>
                                            <td>
                                                <span class="badge {{ $badgeClass }}">{{ $log->event_label }}</span>
                                            </td>
                                            <td class="small">
                                                @if($log->user)
                                                    <strong>{{ $log->user->name }}</strong><br>
                                                    <span class="text-muted">{{ $log->email_input ?: $log->user->email }}</span>
                                                @else
                                                    <span class="text-dark">{{ $log->email_input ?: '—' }}</span>
                                                @endif
                                            </td>
                                            <td class="small font-monospace">{{ $log->ip_address ?: '—' }}</td>
                                            <td class="small" title="{{ $log->user_agent }}">
                                                {{ $log->device_summary }}
                                            </td>
                                            <td class="small text-muted">{{ $log->reason_label }}</td>
                                            <td class="small">
                                                @if($log->alert_sent)
                                                    <span class="badge bg-light text-success border border-success">Sent</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
