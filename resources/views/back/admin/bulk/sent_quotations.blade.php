@extends('back.admin.master')
@section('content')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Sent Quotations Log</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.bulk.orders.index') }}">Bulk Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Sent Quotations</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('admin.bulk.orders.index') }}" class="btn btn-primary btn-sm">
                <i class="bx bx-list-ul me-1"></i> All Bulk Requests
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.bulk.sent.quotations') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="q" class="form-control form-control-sm" value="{{ $search }}" placeholder="Search quote no., customer, organisation, email, phone...">
                </div>
                <div class="col-md-3">
                    <select name="email_status" class="form-select form-select-sm">
                        <option value="">All Email Statuses</option>
                        <option value="sent" {{ $emailFilter === 'sent' ? 'selected' : '' }}>Email Delivered</option>
                        <option value="failed" {{ $emailFilter === 'failed' ? 'selected' : '' }}>Email Failed / Pending</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">Filter</button>
                    <a href="{{ route('admin.bulk.sent.quotations') }}" class="btn btn-light btn-sm px-3">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Quote &amp; Rev</th>
                            <th>Customer Record</th>
                            <th>Sent Date &amp; By</th>
                            <th>Subtotal &amp; Fee</th>
                            <th>Quoted Total</th>
                            <th>Email &amp; Stage</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sentQuotations as $sq)
                            @php
                                $opts = is_array($sq->options_snapshot) ? $sq->options_snapshot : [];
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $sq->quote_no }}</strong>
                                    <span class="badge bg-dark ms-1">v{{ $sq->version }}</span>
                                    @if($sq->quote_notes_customer)
                                        <div class="small text-muted mt-1">{{ \Illuminate\Support\Str::limit($sq->quote_notes_customer, 55) }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($sq->user_id && $sq->customer)
                                        <a href="{{ route('admin.client.detail', $sq->user_id) }}" class="fw-bold text-primary">
                                            {{ $sq->organisation_name ?: $sq->customer_name }}
                                        </a>
                                        <span class="badge bg-info text-dark ms-1" style="font-size: 10px;">Account</span>
                                    @else
                                        <strong>{{ $sq->organisation_name ?: $sq->customer_name }}</strong>
                                        <span class="badge bg-secondary ms-1" style="font-size: 10px;">Guest</span>
                                    @endif
                                    @if($sq->organisation_name)
                                        <div class="small text-muted">{{ $sq->customer_name }}</div>
                                    @endif
                                    <div class="small">{{ $sq->customer_phone }} &bull; {{ $sq->customer_email }}</div>
                                </td>
                                <td>
                                    <div>{{ $sq->sent_at?->format('d M Y, h:i A') }}</div>
                                    <small class="text-muted">By: {{ $sq->sentByAdmin?->name ?? 'Admin' }}</small>
                                </td>
                                <td class="small">
                                    <div>Sub: Gh {{ number_format((float)$sq->quoted_subtotal, 2) }}</div>
                                    <div class="text-muted">Fee: Gh {{ number_format((float)$sq->delivery_fee, 2) }}</div>
                                </td>
                                <td>
                                    <strong class="text-success">Gh {{ number_format((float)$sq->quoted_total, 2) }}</strong>
                                </td>
                                <td>
                                    @if($sq->email_sent)
                                        <span class="badge bg-success">Email Sent</span>
                                    @else
                                        <span class="badge bg-danger" title="{{ $sq->email_error }}">Email Failed</span>
                                    @endif
                                    @if($sq->bulkRequest)
                                        <div class="mt-1">
                                            <span class="badge bg-primary">{{ $sq->bulkRequest->statusLabel() }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#sgSentSnap{{ $sq->id }}">
                                            Snapshot ({{ count($opts) }})
                                        </button>
                                        <a href="{{ route('admin.bulk.orders.show', $sq->bulk_request_id) }}" class="btn btn-sm btn-outline-success">
                                            Open Quote
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="collapse" id="sgSentSnap{{ $sq->id }}">
                                <td colspan="7" class="bg-light p-3">
                                    <div class="small fw-bold mb-2">Exact Options Sent in {{ $sq->quote_no }} (v{{ $sq->version }})</div>
                                    @if(!empty($opts))
                                        <table class="table table-sm table-bordered bg-white mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Item</th>
                                                    <th>Option</th>
                                                    <th>Title</th>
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
                                                        <td>Gh {{ number_format((float)($opt['unit_price'] ?? 0), 2) }}</td>
                                                        <td>
                                                            @if(isset($opt['internal_unit_cost']) && $opt['internal_unit_cost'] !== null)
                                                                Gh {{ number_format((float)$opt['internal_unit_cost'], 2) }}
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td class="fw-bold">Gh {{ number_format((float)($opt['line_total'] ?? 0), 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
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
                                <td colspan="7" class="text-center py-4 text-muted">No sent bulk quotations recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $sentQuotations->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
