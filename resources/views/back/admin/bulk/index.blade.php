@extends('back.admin.master')
@section('content')
<div class="page-content sg-abi-page">
    {{-- Executive Hero Banner --}}
    <div class="sg-abi-hero mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="sg-abi-pill sg-abi-pill--ref">
                        <i class="bx bx-package me-1"></i> SG BULK QUOTATION QUEUE
                    </span>
                    <span class="sg-abi-pill sg-abi-pill--count">
                        {{ $counts['all'] }} Total {{ $counts['all'] === 1 ? 'Request' : 'Requests' }}
                    </span>
                </div>
                <h4 class="text-white fw-bold mb-1">SG Bulk Orders</h4>
                <p class="mb-0 sg-abi-hero-sub">
                    Review incoming hall, hostel, department, and event bulk quotation requests, manage pricing options, and monitor delivery progress.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.bulk.sent.quotations') }}" class="btn sg-abi-btn-ghost btn-sm">
                    <i class="bx bx-history me-1"></i> Sent Quotations Log
                </a>
                <a href="{{ route('admin.bulk.eligible.products') }}" class="btn btn-light btn-sm fw-semibold">
                    <i class="bx bx-check-shield me-1"></i> Manage Bulk Eligible Products
                </a>
            </div>
        </div>
    </div>

    {{-- Top 5 KPI Summary Cards --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-md">
            <div class="card sg-abi-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3 px-3">
                    <div class="sg-abi-kpi-icon bg-primary-subtle text-primary">
                        <i class="bx bx-collection"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="sg-abi-kpi-lbl">All Requests</div>
                        <div class="sg-abi-kpi-val">{{ $counts['all'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="card sg-abi-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3 px-3">
                    <div class="sg-abi-kpi-icon bg-warning-subtle text-warning">
                        <i class="bx bx-time-five"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="sg-abi-kpi-lbl">New / Reviewing</div>
                        <div class="sg-abi-kpi-val text-warning">{{ $counts['new'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="card sg-abi-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3 px-3">
                    <div class="sg-abi-kpi-icon bg-info-subtle text-info">
                        <i class="bx bx-file"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="sg-abi-kpi-lbl">Quoted / Awaiting</div>
                        <div class="sg-abi-kpi-val text-info">{{ $counts['quoted'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="card sg-abi-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3 px-3">
                    <div class="sg-abi-kpi-icon bg-success-subtle text-success">
                        <i class="bx bx-check-circle"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="sg-abi-kpi-lbl">Active / Paid</div>
                        <div class="sg-abi-kpi-val text-success">{{ $counts['active'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md">
            <div class="card sg-abi-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3 px-3">
                    <div class="sg-abi-kpi-icon bg-dark-subtle text-dark">
                        <i class="bx bx-trophy"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="sg-abi-kpi-lbl">Delivered</div>
                        <div class="sg-abi-kpi-val">{{ $counts['delivered'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar & Bulk Request Queue Table --}}
    <div class="card sg-abi-card mb-0">
        <div class="card-header bg-white py-3 sg-abi-filter-bar">
            <form method="GET" action="{{ route('admin.bulk.orders.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bx bx-search"></i></span>
                        <input type="text" name="q" class="form-control" value="{{ $search }}" placeholder="Search quote no., customer, org, phone...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All 9 Stages</option>
                        @foreach($statuses as $sKey => $sLabel)
                            <option value="{{ $sKey }}" {{ $statusFilter === $sKey ? 'selected' : '' }}>{{ $sLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="mode" class="form-select form-select-sm">
                        <option value="">All Modes</option>
                        <option value="standard" {{ $modeFilter === 'standard' ? 'selected' : '' }}>Standard Bulk</option>
                        <option value="event" {{ $modeFilter === 'event' ? 'selected' : '' }}>Event Package</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-sm px-3 fw-semibold">
                        <i class="bx bx-filter-alt me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.bulk.orders.index') }}" class="btn btn-light btn-sm px-3 border">Reset</a>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 sg-abi-table">
                    <thead>
                        <tr>
                            <th>Quote &amp; Scope</th>
                            <th>Customer &amp; Organisation</th>
                            <th>Delivery &amp; Type</th>
                            <th>Quoted Total</th>
                            <th>Stage &amp; Payment</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $item)
                            <tr>
                                <td>
                                    <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                        <strong class="text-dark">{{ $item->quote_no }}</strong>
                                        <span class="badge bg-{{ $item->request_mode === 'event' ? 'info-subtle text-info border border-info-subtle' : 'light text-dark border' }}" style="font-size: 10px;">
                                            {{ ucfirst($item->request_mode) }}
                                        </span>
                                    </div>
                                    <div class="small text-muted">{{ $item->created_at?->format('d M Y, H:i') }}</div>
                                    <div class="small fw-semibold text-success mt-1">
                                        {{ $item->request_mode === 'event' ? ($item->expected_attendance ? $item->expected_attendance . ' guests' : 'Event Package') : ($item->items_count . ' ' . ($item->items_count === 1 ? 'line' : 'lines')) }}
                                    </div>
                                </td>
                                <td>
                                    <strong class="text-dark d-block">{{ $item->organisation_name ?: $item->customer_name }}</strong>
                                    @if($item->organisation_name)
                                        <div class="small text-muted">{{ $item->customer_name }}</div>
                                    @endif
                                    <div class="small text-muted text-break">{{ $item->customer_phone }} &bull; {{ $item->customer_email }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark small">{{ $item->delivery_location }}</div>
                                    <div class="small text-muted">{{ $item->preferred_delivery_date?->format('d M Y') }} &bull; {{ $item->delivery_method }}</div>
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        <span class="badge bg-light text-dark border" style="font-size: 10.5px;">{{ $item->bulk_order_type }}</span>
                                        @if($item->estimated_value_tier)
                                            <span class="badge bg-light text-secondary border" style="font-size: 10.5px;">{{ $item->estimated_value_tier }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($item->quoted_total !== null)
                                        <span class="fw-bold text-success fs-6" style="white-space: nowrap;">Gh {{ number_format((float) $item->quoted_total, 2) }}</span>
                                    @else
                                        <span class="badge bg-light text-muted border">Not quoted</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $item->status === 'delivered' ? 'success' : ($item->status === 'ready_for_delivery' ? 'info text-dark' : 'primary-subtle text-primary border border-primary-subtle') }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                    <div class="d-flex flex-wrap align-items-center gap-1 mt-1">
                                        <span class="badge bg-{{ $item->payment_status === 'paid' ? 'success-subtle text-success border border-success-subtle' : ($item->payment_status === 'arranged' ? 'info-subtle text-info border border-info-subtle' : 'light text-dark border') }}">
                                            {{ ucfirst($item->payment_status) }}
                                        </span>
                                        @if($item->delivery_rating)
                                            <span class="badge bg-warning text-dark" title="{{ $item->delivery_feedback }}">
                                                &#9733; {{ $item->delivery_rating }}/5
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-end" style="white-space: nowrap;">
                                    <a href="{{ route('admin.bulk.orders.show', $item->id) }}" class="btn btn-sm btn-success fw-semibold px-3">
                                        Review
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="sg-abi-empty-icon mb-2">
                                        <i class="bx bx-package"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">No Bulk Quotation Requests Found</h6>
                                    <p class="text-muted small mb-0">Try adjusting your filters or wait for new customer bulk requests.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($requests->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
</div>

<style>
    .sg-abi-hero {
        background: linear-gradient(135deg, #064e3b 0%, #15803d 65%, #2ea46f 100%);
        border-radius: 16px;
        padding: 20px 22px;
        color: #ffffff;
        box-shadow: 0 14px 32px -14px rgba(6, 78, 59, 0.55);
    }

    .sg-abi-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .sg-abi-pill--ref { background: rgba(255, 255, 255, 0.2); color: #ffffff; }
    .sg-abi-pill--count { background: #dcfce7; color: #14532d; }

    .sg-abi-hero-sub {
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.88);
        max-width: 720px;
    }

    .sg-abi-btn-ghost {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-weight: 600;
    }

    .sg-abi-btn-ghost:hover { background: rgba(255, 255, 255, 0.28); }

    .sg-abi-kpi {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px -8px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .sg-abi-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px -8px rgba(15, 23, 42, 0.08);
        overflow: visible;
    }

    .sg-abi-card > .card-header {
        border-radius: 13px 13px 0 0;
    }

    .sg-abi-filter-bar {
        position: relative;
        z-index: 20;
    }

    .sg-abi-kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex: 0 0 42px;
    }

    .sg-abi-kpi-lbl {
        font-size: 10.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        white-space: nowrap;
    }

    .sg-abi-kpi-val {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
    }

    .sg-abi-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom: 1px solid #e2e8f0;
        padding: 11px 14px;
        white-space: nowrap;
    }

    .sg-abi-table tbody td {
        padding: 12px 14px;
        border-color: #f1f5f9;
    }

    .sg-abi-empty-icon {
        width: 52px;
        height: 52px;
        margin: 0 auto;
        border-radius: 14px;
        background: #ecfdf5;
        color: #15803d;
        font-size: 26px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endsection
