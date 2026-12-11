@extends('back.admin.master')

@section('content')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Admin Security</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.security.2fa.index') }}">Admin 2FA</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Security Logs</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('admin.security.2fa.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                <i class="bx bx-shield-quarter me-1"></i> Admin 2FA Settings
            </a>
        </div>
    </div>

    {{-- Summary Stat Cards --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-info mb-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Total Security Events</p>
                            <h4 class="my-1 text-info">{{ number_format($stats['total'] ?? 0) }}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto">
                            <i class='bx bx-shield'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-success mb-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Successful Sign-Ins</p>
                            <h4 class="my-1 text-success">{{ number_format($stats['successCount'] ?? 0) }}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                            <i class='bx bx-check-shield'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-danger mb-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Failed / Blocked Attempts</p>
                            <h4 class="my-1 text-danger">{{ number_format($stats['failedCount'] ?? 0) }}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto">
                            <i class='bx bx-error-circle'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 border-start border-0 border-3 border-warning mb-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Alert Emails Sent</p>
                            <h4 class="my-1 text-warning">{{ number_format($stats['alertsSentCount'] ?? 0) }}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto">
                            <i class='bx bx-envelope'></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Logs Table Card --}}
    <div class="card border-top border-0 border-4 border-primary">
        <div class="card-header py-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h5 class="mb-0"><i class="bx bx-list-ul me-1"></i> Admin Security Audit Logs</h5>
                    <small class="text-muted">Tracks all successful, failed, rate-limited, and 2FA admin authentication events.</small>
                </div>

                <form method="GET" action="{{ route('admin.security.logs.index') }}" class="d-flex flex-wrap align-items-center gap-2">
                    <select name="filter" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                        <option value="all" {{ ($filter ?? 'all') === 'all' ? 'selected' : '' }}>All Events</option>
                        <option value="login_success" {{ ($filter ?? '') === 'login_success' ? 'selected' : '' }}>Successful Sign-Ins</option>
                        <option value="login_failed" {{ ($filter ?? '') === 'login_failed' ? 'selected' : '' }}>Failed Logins / IP Blocked</option>
                        <option value="rate_limited" {{ ($filter ?? '') === 'rate_limited' ? 'selected' : '' }}>Rate Limited</option>
                        <option value="two_factor" {{ ($filter ?? '') === 'two_factor' ? 'selected' : '' }}>2FA Events</option>
                    </select>

                    <div class="input-group input-group-sm" style="width: 240px;">
                        <input type="text" name="search" class="form-control" value="{{ $search ?? '' }}" placeholder="Search email or IP...">
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </div>

                    @if(($filter ?? 'all') !== 'all' || ($search ?? '') !== '')
                        <a href="{{ route('admin.security.logs.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        <div class="card-body p-0">
            @if(!($logsTableReady ?? false))
                <div class="p-4 text-center text-muted">
                    The <code>admin_security_logs</code> table is not created yet. Run <code>php artisan migrate</code> to start storing admin security logs.
                </div>
            @elseif($logs->isEmpty())
                <div class="p-5 text-center text-muted">
                    <i class="bx bx-shield-alt-2 font-30 d-block mb-2"></i>
                    No security log entries match your current filter.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Timestamp</th>
                                <th>Event</th>
                                <th>Account / Attempted Email</th>
                                <th>IP Address</th>
                                <th>Device / Browser</th>
                                <th>Reason / Details</th>
                                <th>Email Alert</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                                @php
                                    $badgeClass = match($log->status) {
                                        'success' => 'bg-success',
                                        'failed' => 'bg-danger',
                                        'warning' => 'bg-warning text-dark',
                                        default => 'bg-info text-dark',
                                    };
                                @endphp
                                <tr>
                                    <td class="small text-muted">{{ $log->id }}</td>
                                    <td class="small text-nowrap">
                                        {{ $log->created_at ? $log->created_at->format('d M Y, h:i:s A') : '—' }}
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
                                    <td class="small">
                                        <div>{{ $log->device_summary }}</div>
                                        @if(!empty($log->user_agent))
                                            <small class="text-muted d-inline-block text-truncate" style="max-width: 240px;" title="{{ $log->user_agent }}">
                                                {{ $log->user_agent }}
                                            </small>
                                        @endif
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

                @if($logs->hasPages())
                    <div class="p-3 border-top">
                        {{ $logs->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
