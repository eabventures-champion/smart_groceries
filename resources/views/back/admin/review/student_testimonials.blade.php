@extends('back.admin.master')

@section('content')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Review Manage</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Student Testimonials</li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="card mb-4">
        <div class="card-body py-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h5 class="mb-0">Student Delivery Testimonials</h5>
                    <small class="text-muted">Approve student order feedback below to publish it on the homepage testimonials showcase.</small>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.testimonials.index', ['status' => 'all']) }}"
                       class="btn btn-sm {{ ($statusFilter ?? 'all') === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                        All ({{ $counts['all'] ?? 0 }})
                    </a>
                    <a href="{{ route('admin.testimonials.index', ['status' => 'pending']) }}"
                       class="btn btn-sm {{ ($statusFilter ?? '') === 'pending' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }}">
                        Pending Approval ({{ $counts['pending'] ?? 0 }})
                    </a>
                    <a href="{{ route('admin.testimonials.index', ['status' => 'approved']) }}"
                       class="btn btn-sm {{ ($statusFilter ?? '') === 'approved' ? 'btn-success' : 'btn-outline-success' }}">
                        Approved / Homepage ({{ $counts['approved'] ?? 0 }})
                    </a>
                    <a href="{{ route('admin.testimonials.index', ['status' => 'rejected']) }}"
                       class="btn btn-sm {{ ($statusFilter ?? '') === 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">
                        Rejected ({{ $counts['rejected'] ?? 0 }})
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Homepage Rating & Verified Deliveries Summary Pill Visibility --}}
    @php
        $isSummaryPillVisible = $showSummaryPill ?? true;
        $isSummaryPillReady = $summaryPillReady ?? true;
        $approvedCount = (int) ($counts['approved'] ?? 0);
    @endphp
    <div class="card mb-4">
        <div class="card-body py-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h6 class="mb-0 fw-bold">Homepage Rating &amp; Verified Deliveries Badge</h6>
                            @if($isSummaryPillVisible)
                                <span class="badge bg-success">Visible on Homepage</span>
                            @else
                                <span class="badge bg-secondary">Hidden on Homepage</span>
                            @endif
                        </div>
                        <small class="text-muted">Controls the summary badge shown beside &ldquo;Loved by Students Across Campus&rdquo; on the storefront.</small>
                    </div>

                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill border bg-light small {{ $isSummaryPillVisible ? '' : 'text-muted text-decoration-line-through opacity-75' }}">
                        <span style="color: #f59e0b;">&#9733;</span>
                        <strong>5.0 / 5</strong>
                        <span class="text-muted">&bull;</span>
                        <span>{{ number_format($approvedCount) }} Verified {{ $approvedCount === 1 ? 'Delivery' : 'Deliveries' }}</span>
                    </span>
                </div>

                <form action="{{ route('admin.testimonials.toggle_summary_pill') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="action" value="{{ $isSummaryPillVisible ? 'hide' : 'show' }}">
                    @if($isSummaryPillVisible)
                        <button type="submit" class="btn btn-sm btn-outline-danger" @if(!$isSummaryPillReady) disabled title="Run php artisan migrate first" @endif>
                            <i class="bx bx-hide me-1"></i>Hide Badge on Homepage
                        </button>
                    @else
                        <button type="submit" class="btn btn-sm btn-success" @if(!$isSummaryPillReady) disabled title="Run php artisan migrate first" @endif>
                            <i class="bx bx-show me-1"></i>Show Badge on Homepage
                        </button>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if(!($tableReady ?? false))
                <div class="p-4 text-center text-muted">
                    The <code>order_testimonials</code> table has not been migrated yet. Run <code>php artisan migrate</code> first.
                </div>
            @elseif($testimonials->isEmpty())
                <div class="p-5 text-center text-muted">
                    <i class="bx bx-message-square-dots font-30 d-block mb-2"></i>
                    No student testimonials found for this filter.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Student &amp; Campus</th>
                                <th>Order</th>
                                <th>Rating</th>
                                <th>Testimonial Comment</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($testimonials as $key => $item)
                                <tr>
                                    <td class="small text-muted">{{ $testimonials->firstItem() + $key }}</td>
                                    <td class="small">
                                        <strong>{{ $item->public_name }}</strong>
                                        @if($item->user)
                                            <span class="text-muted">({{ $item->user->name }})</span>
                                        @endif
                                        <div class="text-muted">{{ $item->public_campus }}</div>
                                    </td>
                                    <td class="small">
                                        @if($item->order)
                                            <span class="badge bg-light text-dark border">#{{ $item->order->invoice_no }}</span>
                                            <div class="text-muted mt-1">Gh {{ number_format($item->order->amount, 2) }}</div>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bx bxs-star {{ $i <= $item->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                        @endfor
                                    </td>
                                    <td class="small" style="max-width: 340px; white-space: normal;">
                                        {{ $item->comment }}
                                    </td>
                                    <td>
                                        @if($item->status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($item->status === 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                    <td class="small text-nowrap text-muted">
                                        {{ $item->created_at ? $item->created_at->format('d M Y, h:i A') : '—' }}
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <div class="d-inline-flex gap-1">
                                            @if($item->status !== 'approved')
                                                <form action="{{ route('admin.testimonials.approve', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                                </form>
                                            @endif
                                            @if($item->status !== 'rejected')
                                                <form action="{{ route('admin.testimonials.reject', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-warning text-dark">
                                                        {{ $item->status === 'approved' ? 'Unpublish' : 'Reject' }}
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.testimonials.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this testimonial permanently?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($testimonials->hasPages())
                    <div class="p-3 border-top">
                        {{ $testimonials->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
