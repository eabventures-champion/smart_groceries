@extends('back.admin.master')
@section('content')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Bulk Eligible Products</div>
        <div class="ps-3">
            <small class="text-muted">Only marked products appear in the curated "Start Your Bulk Order" list (falls back to featured items if none marked).</small>
        </div>
        <div class="ms-auto">
            <a href="{{ route('admin.bulk.orders.index') }}" class="btn btn-primary btn-sm">Back to Bulk Requests</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>S/N</th>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Retail Price</th>
                            <th>Bulk Units (Select One or More)</th>
                            <th>Bulk Eligible Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $key => $item)
                            @php
                                $selectedUnits = $item->bulkUnitsList();
                            @endphp
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td><img src="{{ asset($item->product_thumbnail) }}" style="width: 56px; height: 42px; object-fit: contain;" alt=""></td>
                                <td><strong>{{ $item->product_name }}</strong></td>
                                <td>{{ $item->category?->category_name ?? 'N/A' }}</td>
                                <td>Gh {{ number_format((float)$item->selling_price, 2) }}</td>
                                <td colspan="2">
                                    <form action="{{ route('admin.bulk.eligible.toggle', $item->id) }}" method="POST" class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        @csrf
                                        <div class="d-flex flex-wrap gap-1" style="max-width: 440px;">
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
                                                <label class="btn btn-outline-success btn-sm py-0 px-2" for="{{ $chkId }}" style="font-size: 11.5px; line-height: 24px;">
                                                    {{ $u }}
                                                </label>
                                            @endforeach
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center gap-1">
                                            @if($item->is_bulk_eligible)
                                                <button type="submit" name="action" value="save_units" class="btn btn-sm btn-primary">
                                                    Save Units
                                                </button>
                                                <button type="submit" name="action" value="disable" class="btn btn-sm btn-outline-danger">
                                                    Disable
                                                </button>
                                            @else
                                                <button type="submit" name="action" value="enable" class="btn btn-sm btn-success">
                                                    Enable for Bulk
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
