@extends('front.master')
@section('content')
@section('title')
    My Bulk Orders — Smart Groceries
@endsection

<div class="page-content pt-40 pb-60">
    <div class="container">
        <div class="row">
            @include('front.user.dashboard_sidebar_menu')

            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h3 class="mb-1" style="font-size: 20px; font-weight: 800; color: #253d4e;">My Bulk Quotations &amp; Orders</h3>
                            <p class="text-muted mb-0" style="font-size: 13px;">Track your submitted bulk quote requests, compare options, and confirm payments.</p>
                        </div>
                        <a href="{{ route('bulk.order.index') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-bold">
                            + New Bulk Request
                        </a>
                    </div>

                    @if($requests->isEmpty())
                        <div class="text-center py-5">
                            <p class="text-muted mb-3">You have not submitted any bulk quote requests yet.</p>
                            <a href="{{ route('bulk.order.index') }}" class="btn btn-success rounded-pill px-4 fw-bold">
                                Request a Bulk Quote
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Quote No.</th>
                                        <th>Organisation / Type</th>
                                        <th>Date</th>
                                        <th>Quoted Total</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($requests as $req)
                                        <tr>
                                            <td><strong>{{ $req->quote_no }}</strong></td>
                                            <td>
                                                <div>{{ $req->organisation_name ?: $req->customer_name }}</div>
                                                <small class="text-muted">{{ ucfirst($req->request_mode) }} &bull; {{ $req->bulk_order_type }}</small>
                                            </td>
                                            <td>{{ $req->created_at?->format('d M Y') }}</td>
                                            <td>
                                                @if($req->quoted_total !== null)
                                                    <strong class="text-success">Gh {{ number_format((float)$req->quoted_total, 2) }}</strong>
                                                @else
                                                    <span class="text-muted">Pending quote</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                                    {{ $req->statusLabel() }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('bulk.order.quote.show', $req->quote_no) }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold">
                                                    View Quote
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $requests->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
