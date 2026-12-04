@extends('back.admin.master')

@section('content')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">System Maintenance</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Maintenance Mode (Developer)</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            {{-- Live Status Card --}}
            <div class="card border-top border-0 border-4 {{ $maintenance['enabled'] ? 'border-danger' : 'border-success' }} mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h5 class="mb-1 d-flex align-items-center gap-2">
                                <span>Platform Status:</span>
                                @if($maintenance['enabled'])
                                    <span class="badge bg-danger">MAINTENANCE MODE ACTIVE</span>
                                @else
                                    <span class="badge bg-success">LIVE &amp; OPERATIONAL</span>
                                @endif
                            </h5>
                            @if($maintenance['enabled'])
                                <p class="text-muted mb-0 small">
                                    Enabled by <strong>{{ $maintenance['enabled_by'] ?? 'Developer' }}</strong>
                                    @if(!empty($maintenance['enabled_at']))
                                        on {{ $maintenance['enabled_at'] }}
                                    @endif
                                    — Customers and guests see the <code>503</code> maintenance page. The Admin Panel remains accessible.
                                </p>
                            @else
                                <p class="text-muted mb-0 small">
                                    The storefront is currently accessible to all customers. Enable maintenance mode before performing sensitive upgrades or database changes.
                                </p>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('admin.maintenance.toggle') }}" onsubmit="return confirm('{{ $maintenance['enabled'] ? 'Disable maintenance mode and bring the storefront back live?' : 'Put the storefront into maintenance mode? Customers will not be able to place orders until you disable it.' }}');">
                            @csrf
                            <input type="hidden" name="action" value="{{ $maintenance['enabled'] ? 'disable' : 'enable' }}">
                            @if($maintenance['enabled'])
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="bx bx-check-circle me-1"></i> Disable Maintenance (Go Live)
                                </button>
                            @else
                                <button type="submit" class="btn btn-danger px-4">
                                    <i class="bx bx-wrench me-1"></i> Enable Maintenance Mode
                                </button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            {{-- Maintenance Page Settings --}}
            <div class="card">
                <div class="card-header py-3">
                    <h6 class="mb-0"><i class="bx bx-cog me-1"></i> Maintenance Page Configuration</h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.maintenance.update') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">Headline Title</label>
                            <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $maintenance['title']) }}" required maxlength="120">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label fw-semibold">Customer Notice Message</label>
                            <textarea id="message" name="message" rows="4" class="form-control @error('message') is-invalid @enderror"
                                      required maxlength="1000">{{ old('message', $maintenance['message']) }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="retry_after" class="form-label fw-semibold">Estimated Back-Online Time <span class="text-muted fw-normal">(Optional)</span></label>
                            <input type="text" id="retry_after" name="retry_after" class="form-control @error('retry_after') is-invalid @enderror"
                                   placeholder="e.g. Today at 4:00 PM GMT or ~30 minutes"
                                   value="{{ old('retry_after', $maintenance['retry_after']) }}" maxlength="100">
                            @error('retry_after')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="allow_admins" name="allow_admins" value="1"
                                   {{ old('allow_admins', $maintenance['allow_admins']) ? 'checked' : '' }}>
                            <label class="form-check-label" for="allow_admins">
                                Allow logged-in admins to preview the storefront while maintenance mode is active
                            </label>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bx bx-save me-1"></i> Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
