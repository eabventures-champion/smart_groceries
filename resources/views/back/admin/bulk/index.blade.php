@extends('back.admin.master')
@section('content')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">SG Bulk Orders</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Bulk Quotation Queue</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto d-flex flex-wrap gap-2">
            <a href="{{ route('admin.bulk.sent.quotations') }}" class="btn btn-outline-primary btn-sm">
                <i class="bx bx-history me-1"></i> Sent Quotations Log
            </a>
            <a href="{{ route('admin.bulk.eligible.products') }}" class="btn btn-outline-success btn-sm">
                <i class="bx bx-check-shield me-1"></i> Manage Bulk Eligible Products
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-md">
            <div class="card border-start border-4 border-primary mb-0">
                <div class="card-body py-2 px-3">
                    <small class="text-muted">All Requests</small>
                    <h4 class="mb-0 fw-bold">{{ $counts['all'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="card border-start border-4 border-warning mb-0">
                <div class="card-body py-2 px-3">
                    <small class="text-muted">New / Reviewing</small>
                    <h4 class="mb-0 fw-bold text-warning">{{ $counts['new'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="card border-start border-4 border-info mb-0">
                <div class="card-body py-2 px-3">
                    <small class="text-muted">Quoted / Awaiting</small>
                    <h4 class="mb-0 fw-bold text-info">{{ $counts['quoted'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="card border-start border-4 border-success mb-0">
                <div class="card-body py-2 px-3">
                    <small class="text-muted">Active / Paid</small>
                    <h4 class="mb-0 fw-bold text-success">{{ $counts['active'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-12 col-md">
            <div class="card border-start border-4 border-dark mb-0">
                <div class="card-body py-2 px-3">
                    <small class="text-muted">Delivered</small>
                    <h4 class="mb-0 fw-bold">{{ $counts['delivered'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.bulk.orders.index') }}" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control form-control-sm" value="{{ $search }}" placeholder="Search quote no., customer, org, phone...">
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
                    <button type="submit" class="btn btn-primary btn-sm px-3">Filter</button>
                    <a href="{{ route('admin.bulk.orders.index') }}" class="btn btn-light btn-sm px-3">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Quote No.</th>
                            <th>Customer &amp; Organisation</th>
                            <th>Mode / Type</th>
                            <th>Delivery</th>
                            <th>Items</th>
                            <th>Quoted Total</th>
                            <th>Status &amp; Payment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->quote_no }}</strong><br>
                                    <small class="text-muted">{{ $item->created_at?->format('d M Y H:i') }}</small>
                                </td>
                                <td>
                                    <strong>{{ $item->organisation_name ?: $item->customer_name }}</strong>
                                    @if($item->organisation_name)
                                        <div class="small text-muted">{{ $item->customer_name }}</div>
                                    @endif
                                    <div class="small">{{ $item->customer_phone }} &bull; {{ $item->customer_email }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $item->request_mode === 'event' ? 'info text-dark' : 'secondary' }}">{{ ucfirst($item->request_mode) }}</span>
                                    <div class="small mt-1">{{ $item->bulk_order_type }}</div>
                                    @if($item->estimated_value_tier)
                                        <small class="text-muted">{{ $item->estimated_value_tier }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $item->delivery_location }}</div>
                                    <small class="text-muted">{{ $item->preferred_delivery_date?->format('d M Y') }} ({{ $item->delivery_method }})</small>
                                </td>
                                <td class="text-center">
                                    {{ $item->request_mode === 'event' ? ($item->expected_attendance ? $item->expected_attendance . ' guests' : 'Event') : ($item->items_count . ' lines') }}
                                </td>
                                <td>
                                    @if($item->quoted_total !== null)
                                        <strong class="text-success">Gh {{ number_format((float)$item->quoted_total, 2) }}</strong>
                                    @else
                                        <span class="text-muted">Not quoted</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $item->statusLabel() }}</span><br>
                                    <span class="badge bg-{{ $item->payment_status === 'paid' ? 'success' : ($item->payment_status === 'arranged' ? 'info text-dark' : 'light text-dark border') }} mt-1">
                                        {{ ucfirst($item->payment_status) }}
                                    </span>
                                    @if($item->delivery_rating)
                                        <br>
                                        <span class="badge bg-warning text-dark mt-1" title="{{ $item->delivery_feedback }}">
                                            &#9733; {{ $item->delivery_rating }}/5
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.bulk.orders.show', $item->id) }}" class="btn btn-sm btn-success">
                                        Review &amp; Quote
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No bulk quotation requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $requests->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
