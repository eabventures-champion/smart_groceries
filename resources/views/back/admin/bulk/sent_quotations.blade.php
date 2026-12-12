@extends('back.admin.master')
@section('content')
@php
    $summaryStats = $summary ?? [
        'total' => $sentQuotations->total(),
        'sent' => $sentQuotations->where('email_sent', true)->count(),
        'failed' => $sentQuotations->where('email_sent', false)->count(),
        'total_value' => (float) $sentQuotations->sum('quoted_total'),
    ];
@endphp

<div class="page-content sg-absq-page">
    {{-- Executive Hero Banner --}}
    <div class="sg-absq-hero mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="sg-absq-pill sg-absq-pill--ref">
                        <i class="bx bx-history me-1"></i> AUDIT LOG &amp; EMAIL HISTORY
                    </span>
                    <span class="sg-absq-pill sg-absq-pill--count">
                        {{ $summaryStats['total'] }} Total Revisions
                    </span>
                </div>
                <h4 class="text-white fw-bold mb-1">Sent Quotations Log</h4>
                <p class="mb-0 sg-absq-hero-sub">
                    Track every bulk quotation revision emailed to customers, delivery status, and full option snapshots.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.bulk.eligible.products') }}" class="btn sg-absq-btn-ghost btn-sm">
                    <i class="bx bx-check-shield me-1"></i> Bulk Eligible Products
                </a>
                <a href="{{ route('admin.bulk.orders.index') }}" class="btn btn-light btn-sm fw-semibold">
                    <i class="bx bx-list-ul me-1"></i> All Bulk Requests
                </a>
            </div>
        </div>
    </div>

    {{-- Top 4 KPI Tiles --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="card sg-absq-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="sg-absq-kpi-icon bg-primary-subtle text-primary">
                        <i class="bx bx-send"></i>
                    </div>
                    <div>
                        <div class="sg-absq-kpi-lbl">Total Sent</div>
                        <div class="sg-absq-kpi-val">{{ $summaryStats['total'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card sg-absq-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="sg-absq-kpi-icon bg-success-subtle text-success">
                        <i class="bx bx-mail-send"></i>
                    </div>
                    <div>
                        <div class="sg-absq-kpi-lbl">Emails Delivered</div>
                        <div class="sg-absq-kpi-val text-success">{{ $summaryStats['sent'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card sg-absq-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="sg-absq-kpi-icon bg-danger-subtle text-danger">
                        <i class="bx bx-error-circle"></i>
                    </div>
                    <div>
                        <div class="sg-absq-kpi-lbl">Failed / Pending</div>
                        <div class="sg-absq-kpi-val text-danger">{{ $summaryStats['failed'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card sg-absq-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="sg-absq-kpi-icon bg-warning-subtle text-warning">
                        <i class="bx bx-wallet"></i>
                    </div>
                    <div>
                        <div class="sg-absq-kpi-lbl">Quoted Volume</div>
                        <div class="sg-absq-kpi-val text-success">Gh {{ number_format((float) $summaryStats['total_value'], 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Search & Filter + Sent Log Table Card --}}
    <div class="card sg-absq-card mb-0">
        <div class="card-header bg-white py-3">
            <form method="GET" action="{{ route('admin.bulk.sent.quotations') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bx bx-search"></i></span>
                        <input type="text" name="q" class="form-control" value="{{ $search }}" placeholder="Search quote no., customer, organisation, email, phone...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="email_status" class="form-select form-select-sm">
                        <option value="">All Email Statuses</option>
                        <option value="sent" {{ $emailFilter === 'sent' ? 'selected' : '' }}>Email Delivered</option>
                        <option value="failed" {{ $emailFilter === 'failed' ? 'selected' : '' }}>Email Failed / Pending</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-sm px-3 fw-semibold">
                        <i class="bx bx-filter-alt me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.bulk.sent.quotations') }}" class="btn btn-light btn-sm px-3 border">Reset</a>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 sg-absq-table">
                    <thead>
                        <tr>
                            <th>Quote &amp; Rev</th>
                            <th>Customer Record</th>
                            <th>Sent Date &amp; Admin</th>
                            <th>Subtotal &amp; Fee</th>
                            <th>Quoted Total</th>
                            <th>Email &amp; Stage</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sentQuotations as $sq)
                            @php
                                $opts = is_array($sq->options_snapshot) ? $sq->options_snapshot : [];
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <strong class="text-dark">{{ $sq->quote_no }}</strong>
                                        <span class="badge bg-dark">v{{ $sq->version }}</span>
                                    </div>
                                    @if($sq->quote_notes_customer)
                                        <div class="small text-muted mt-1">{{ \Illuminate\Support\Str::limit($sq->quote_notes_customer, 55) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap align-items-center gap-1">
                                        @if($sq->user_id && $sq->customer)
                                            <a href="{{ route('admin.client.detail', $sq->user_id) }}" class="fw-bold text-primary">
                                                {{ $sq->organisation_name ?: $sq->customer_name }}
                                            </a>
                                            <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 10px;">Account</span>
                                        @else
                                            <strong class="text-dark">{{ $sq->organisation_name ?: $sq->customer_name }}</strong>
                                            <span class="badge bg-light text-secondary border" style="font-size: 10px;">Guest</span>
                                        @endif
                                    </div>
                                    @if($sq->organisation_name)
                                        <div class="small text-muted">{{ $sq->customer_name }}</div>
                                    @endif
                                    <div class="small text-muted">{{ $sq->customer_phone }} &bull; {{ $sq->customer_email }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark small">{{ $sq->sent_at?->format('d M Y, h:i A') }}</div>
                                    <small class="text-muted">By: {{ $sq->sentByAdmin?->name ?? 'Admin' }}</small>
                                </td>
                                <td class="small">
                                    <div>Sub: <strong>Gh {{ number_format((float) $sq->quoted_subtotal, 2) }}</strong></div>
                                    <div class="text-muted">Fee: Gh {{ number_format((float) $sq->delivery_fee, 2) }}</div>
                                </td>
                                <td>
                                    <span class="fw-bold text-success fs-6">Gh {{ number_format((float) $sq->quoted_total, 2) }}</span>
                                </td>
                                <td>
                                    @if($sq->email_sent)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            &#10004; Email Sent
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle" title="{{ $sq->email_error }}">
                                            Email Failed
                                        </span>
                                    @endif
                                    @if($sq->bulkRequest)
                                        <div class="mt-1">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                {{ $sq->bulkRequest->statusLabel() }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#sgSentSnap{{ $sq->id }}">
                                            <i class="bx bx-spreadsheet me-1"></i>Snapshot ({{ count($opts) }})
                                        </button>
                                        <a href="{{ route('admin.bulk.orders.show', $sq->bulk_request_id) }}" class="btn btn-sm btn-success">
                                            Open Quote
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="collapse" id="sgSentSnap{{ $sq->id }}">
                                <td colspan="7" class="bg-light p-3">
                                    <div class="small fw-bold text-dark mb-2">
                                        Exact Options Sent in {{ $sq->quote_no }} (v{{ $sq->version }})
                                    </div>
                                    @if(!empty($opts))
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered bg-white mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Item</th>
                                                        <th>Option</th>
                                                        <th>Description</th>
                                                        <th>Qty</th>
                                                        <th>Unit Price</th>
                                                        <th>Supplier Cost (Private)</th>
                                                        <th>Line Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($opts as $opt)
                                                        <tr>
                                                            <td>{{ $opt['item_label'] ?? '' }}</td>
                                                            <td>Option {{ $opt['option_code'] ?? 'A' }} {{ !empty($opt['is_selected']) ? '(Default)' : '' }}</td>
                                                            <td>{{ $opt['option_title'] ?? '' }}</td>
                                                            <td>{{ $opt['quantity'] ?? 1 }} {{ $opt['unit'] ?? '' }}</td>
                                                            <td>Gh {{ number_format((float) ($opt['unit_price'] ?? 0), 2) }}</td>
                                                            <td>
                                                                @if(isset($opt['internal_unit_cost']) && $opt['internal_unit_cost'] !== null)
                                                                    Gh {{ number_format((float) $opt['internal_unit_cost'], 2) }}
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            <td class="fw-bold text-success">Gh {{ number_format((float) ($opt['line_total'] ?? 0), 2) }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="small text-muted">No line items recorded in this snapshot.</div>
                                    @endif
                                    @if($sq->admin_internal_notes)
                                        <div class="small text-danger mt-2"><strong>Private Admin Notes:</strong> {{ $sq->admin_internal_notes }}</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="sg-absq-empty-icon mb-2">
                                        <i class="bx bx-mail-send"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">No Sent Bulk Quotations Yet</h6>
                                    <p class="text-muted small mb-3">
                                        When you click <strong>Save &amp; Send Quotation to Customer</strong> on any bulk request, every sent revision and email snapshot appears here.
                                    </p>
                                    <a href="{{ route('admin.bulk.orders.index') }}" class="btn btn-sm btn-success px-3">
                                        <i class="bx bx-list-ul me-1"></i> Go to Bulk Request Queue
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($sentQuotations->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $sentQuotations->links() }}
            </div>
        @endif
    </div>
</div>

<style>
    .sg-absq-hero {
        background: linear-gradient(135deg, #064e3b 0%, #15803d 65%, #2ea46f 100%);
        border-radius: 16px;
        padding: 20px 22px;
        color: #ffffff;
        box-shadow: 0 14px 32px -14px rgba(6, 78, 59, 0.55);
    }

    .sg-absq-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .sg-absq-pill--ref { background: rgba(255, 255, 255, 0.2); color: #ffffff; }
    .sg-absq-pill--count { background: #dcfce7; color: #14532d; }

    .sg-absq-hero-sub {
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.88);
    }

    .sg-absq-btn-ghost {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-weight: 600;
    }

    .sg-absq-btn-ghost:hover { background: rgba(255, 255, 255, 0.28); }

    .sg-absq-kpi {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px -8px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .sg-absq-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px -8px rgba(15, 23, 42, 0.08);
        overflow: visible;
    }

    .sg-absq-card > .card-header {
        border-radius: 13px 13px 0 0;
    }

    .sg-absq-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex: 0 0 44px;
    }

    .sg-absq-kpi-lbl {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .sg-absq-kpi-val {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
    }

    .sg-absq-table thead th {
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

    .sg-absq-table tbody td {
        padding: 12px 14px;
        border-color: #f1f5f9;
    }

    .sg-absq-empty-icon {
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
