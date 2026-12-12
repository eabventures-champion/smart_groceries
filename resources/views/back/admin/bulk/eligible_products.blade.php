@extends('back.admin.master')
@section('content')
@php
    $totalProducts = $products->count();
    $eligibleCount = $products->where('is_bulk_eligible', true)->count();
    $disabledCount = max(0, $totalProducts - $eligibleCount);
@endphp

<div class="page-content sg-abep-page">
    {{-- Executive Hero Banner --}}
    <div class="sg-abep-hero mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="sg-abep-pill sg-abep-pill--ref">
                        <i class="bx bx-check-shield me-1"></i> BULK CATALOG CURATION
                    </span>
                    <span class="sg-abep-pill sg-abep-pill--count">
                        {{ $eligibleCount }} / {{ $totalProducts }} Bulk Eligible
                    </span>
                </div>
                <h4 class="text-white fw-bold mb-1">Bulk Eligible Products</h4>
                <p class="mb-0 sg-abep-hero-sub">
                    Select one or more bulk units per item and enable products to feature in the customer "Start Your Bulk Order" rail (falls back to featured items if none marked).
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.bulk.sent.quotations') }}" class="btn sg-abep-btn-ghost btn-sm">
                    <i class="bx bx-history me-1"></i> Sent Quotations Log
                </a>
                <a href="{{ route('admin.bulk.orders.index') }}" class="btn btn-light btn-sm fw-semibold">
                    <i class="bx bx-arrow-back me-1"></i> Back to Bulk Requests
                </a>
            </div>
        </div>
    </div>

    {{-- Top 3 KPI Tiles --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card sg-abep-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="sg-abep-kpi-icon bg-primary-subtle text-primary">
                        <i class="bx bx-box"></i>
                    </div>
                    <div>
                        <div class="sg-abep-kpi-lbl">Active Store Products</div>
                        <div class="sg-abep-kpi-val">{{ $totalProducts }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card sg-abep-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="sg-abep-kpi-icon bg-success-subtle text-success">
                        <i class="bx bx-check-circle"></i>
                    </div>
                    <div>
                        <div class="sg-abep-kpi-lbl">Enabled for Bulk</div>
                        <div class="sg-abep-kpi-val text-success">{{ $eligibleCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card sg-abep-kpi mb-0 h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="sg-abep-kpi-icon bg-secondary-subtle text-secondary">
                        <i class="bx bx-minus-circle"></i>
                    </div>
                    <div>
                        <div class="sg-abep-kpi-lbl">Not Yet Enabled</div>
                        <div class="sg-abep-kpi-val text-secondary">{{ $disabledCount }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Products Management Card --}}
    <div class="card sg-abep-card mb-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="input-group input-group-sm" style="max-width: 340px;">
                <span class="input-group-text bg-light"><i class="bx bx-search"></i></span>
                <input type="text" id="sgAbepSearchInput" class="form-control" placeholder="Search product name or category...">
            </div>
            <div class="btn-group btn-group-sm" role="group" aria-label="Filter bulk status">
                <button type="button" class="btn btn-success sg-abep-filter-btn active" data-filter="all">All ({{ $totalProducts }})</button>
                <button type="button" class="btn btn-outline-success sg-abep-filter-btn" data-filter="eligible">Eligible ({{ $eligibleCount }})</button>
                <button type="button" class="btn btn-outline-secondary sg-abep-filter-btn" data-filter="disabled">Not Enabled ({{ $disabledCount }})</button>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 sg-abep-table">
                    <thead>
                        <tr>
                            <th style="width: 56px;">S/N</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Retail Price</th>
                            <th>Bulk Units (Select One or More) &amp; Status Action</th>
                        </tr>
                    </thead>
                    <tbody id="sgAbepTableBody">
                        @forelse($products as $key => $item)
                            @php
                                $selectedUnits = $item->bulkUnitsList();
                            @endphp
                            <tr class="sg-abep-row {{ $item->is_bulk_eligible ? 'is-eligible' : '' }}"
                                data-search="{{ strtolower($item->product_name . ' ' . ($item->category?->category_name ?? '')) }}"
                                data-eligible="{{ $item->is_bulk_eligible ? '1' : '0' }}">
                                <td class="text-muted fw-semibold">{{ $key + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="sg-abep-thumb">
                                            <img src="{{ asset($item->product_thumbnail) }}" alt="{{ $item->product_name }}">
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $item->product_name }}</div>
                                            @if($item->is_bulk_eligible)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">
                                                    &#10004; Bulk Active
                                                </span>
                                            @else
                                                <span class="badge bg-light text-muted border" style="font-size: 10px;">
                                                    Standard Only
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $item->category?->category_name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <strong class="text-success">Gh {{ number_format((float) $item->selling_price, 2) }}</strong>
                                </td>
                                <td>
                                    <form action="{{ route('admin.bulk.eligible.toggle', $item->id) }}" method="POST" class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        @csrf
                                        <div class="d-flex flex-wrap gap-1 sg-abep-unit-group">
                                            @foreach($units as $uIdx => $u)
                                                @php
                                                    $chkId = 'sgUnitChk_' . $item->id . '_' . $uIdx;
                                                    $isChecked = in_array($u, $selectedUnits, true);
                                                @endphp
                                                <input type="checkbox"
                                                       class="btn-check"
                                                       id="{{ $chkId }}"
                                                       name="bulk_units[]"
                                                       value="{{ $u }}"
                                                       autocomplete="off"
                                                       {{ $isChecked ? 'checked' : '' }}>
                                                <label class="btn btn-outline-success btn-sm sg-abep-unit-pill" for="{{ $chkId }}">
                                                    {{ $u }}
                                                </label>
                                            @endforeach
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center gap-1">
                                            @if($item->is_bulk_eligible)
                                                <button type="submit" name="action" value="save_units" class="btn btn-sm btn-primary fw-semibold">
                                                    <i class="bx bx-save me-1"></i>Save Units
                                                </button>
                                                <button type="submit" name="action" value="disable" class="btn btn-sm btn-outline-danger">
                                                    Disable
                                                </button>
                                            @else
                                                <button type="submit" name="action" value="enable" class="btn btn-sm btn-success fw-semibold">
                                                    <i class="bx bx-check me-1"></i>Enable for Bulk
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No active products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .sg-abep-hero {
        background: linear-gradient(135deg, #064e3b 0%, #15803d 65%, #2ea46f 100%);
        border-radius: 16px;
        padding: 20px 22px;
        color: #ffffff;
        box-shadow: 0 14px 32px -14px rgba(6, 78, 59, 0.55);
    }

    .sg-abep-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .sg-abep-pill--ref { background: rgba(255, 255, 255, 0.2); color: #ffffff; }
    .sg-abep-pill--count { background: #dcfce7; color: #14532d; }

    .sg-abep-hero-sub {
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.88);
        max-width: 720px;
    }

    .sg-abep-btn-ghost {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-weight: 600;
    }

    .sg-abep-btn-ghost:hover { background: rgba(255, 255, 255, 0.28); }

    .sg-abep-kpi {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px -8px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .sg-abep-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 16px -8px rgba(15, 23, 42, 0.08);
        overflow: visible;
    }

    .sg-abep-card > .card-header {
        border-radius: 13px 13px 0 0;
    }

    .sg-abep-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex: 0 0 44px;
    }

    .sg-abep-kpi-lbl {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .sg-abep-kpi-val {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
    }

    .sg-abep-table thead th {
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

    .sg-abep-table tbody td {
        padding: 12px 14px;
        border-color: #f1f5f9;
    }

    .sg-abep-row.is-eligible {
        background-color: #f8fffb;
    }

    .sg-abep-thumb {
        width: 52px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 3px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 52px;
    }

    .sg-abep-thumb img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .sg-abep-unit-group {
        max-width: 460px;
    }

    .sg-abep-unit-pill {
        font-size: 11.5px !important;
        padding: 2px 9px !important;
        line-height: 22px !important;
        border-radius: 999px !important;
        font-weight: 600 !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchInp = document.getElementById('sgAbepSearchInput');
    var filterBtns = document.querySelectorAll('.sg-abep-filter-btn');
    var rows = document.querySelectorAll('.sg-abep-row');
    var currentFilter = 'all';

    function applyFilter() {
        var q = (searchInp?.value || '').trim().toLowerCase();
        rows.forEach(function (tr) {
            var hay = tr.getAttribute('data-search') || '';
            var isElig = tr.getAttribute('data-eligible') === '1';
            var matchesSearch = !q || hay.indexOf(q) !== -1;
            var matchesTab = currentFilter === 'all'
                || (currentFilter === 'eligible' && isElig)
                || (currentFilter === 'disabled' && !isElig);
            tr.style.display = (matchesSearch && matchesTab) ? '' : 'none';
        });
    }

    searchInp?.addEventListener('input', applyFilter);

    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            currentFilter = btn.getAttribute('data-filter') || 'all';
            filterBtns.forEach(function (b) {
                var f = b.getAttribute('data-filter');
                var isActive = f === currentFilter;
                b.classList.toggle('active', isActive);
                if (f === 'disabled') {
                    b.className = 'btn sg-abep-filter-btn ' + (isActive ? 'btn-secondary active' : 'btn-outline-secondary');
                } else {
                    b.className = 'btn sg-abep-filter-btn ' + (isActive ? 'btn-success active' : 'btn-outline-success');
                }
            });
            applyFilter();
        });
    });
});
</script>
@endsection
