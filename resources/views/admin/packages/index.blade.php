@extends('admin.layouts.app')

@section('title', 'Product Packages')
@section('page-heading', 'Product Packages Management')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Product Packages</h4>
            <p class="text-muted mb-0">Manage quantities, prices, and package offers.</p>
        </div>
        <a href="{{ route('admin.packages.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm" style="border-radius: 8px; font-weight: 500;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
            Add Package
        </a>
    </div>

    @if ($errors->has('package'))
        <div class="alert alert-danger" style="border-radius: 8px;">{{ $errors->first('package') }}</div>
    @endif

    @if ($packages->count())
        <div class="row g-4 mb-4">
            @foreach ($packages as $package)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 package-card" style="border-radius: 12px; transition: all 0.2s ease;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <!-- Top Row: Title & Badges -->
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <div>
                                        @if ($package->badge)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 mb-2" style="font-weight: 600; font-size: 0.75rem;">
                                                {{ $package->badge }}
                                            </span>
                                        @else
                                            <span class="badge bg-light text-secondary border px-2.5 py-1 mb-2" style="font-weight: 600; font-size: 0.75rem;">
                                                Standard Package
                                            </span>
                                        @endif
                                        <h5 class="fw-bold text-dark mb-1 text-truncate" title="{{ $package->title }}">
                                            {{ $package->title }}
                                        </h5>
                                    </div>

                                    <div class="d-flex flex-column align-items-end gap-1">
                                        @if ($package->is_active)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1" style="font-weight: 600; font-size: 0.75rem;">Active</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1" style="font-weight: 600; font-size: 0.75rem;">Inactive</span>
                                        @endif
                                        <span class="text-muted font-monospace small" style="font-size: 0.7rem;">Order: #{{ $package->sort_order }}</span>
                                    </div>
                                </div>

                                <!-- Quantity & Price Details Box -->
                                <div class="bg-light rounded-3 p-3 mb-3">
                                    <div class="row align-items-center">
                                        <div class="col-6">
                                            <div class="text-muted small text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.05em;">Quantity</div>
                                            <div class="fw-bold text-dark fs-6 mt-1">
                                                {{ $package->quantity }} {{ Str::plural('Unit', $package->quantity) }}
                                            </div>
                                        </div>
                                        <div class="col-6 border-start">
                                            <div class="text-muted small text-uppercase fw-bold ps-2" style="font-size: 0.65rem; letter-spacing: 0.05em;">Price</div>
                                            <div class="fw-bold text-dark fs-5 ps-2">
                                                Rs {{ number_format((float) $package->price, 2) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if ($package->is_default)
                                    <div class="mb-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2.5 py-1">★ Default Package</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Actions Footer -->
                            <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1 w-100" style="border-radius: 6px; font-weight: 500;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit Package
                                </a>

                                <form action="{{ route('admin.packages.destroy', $package) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this package?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3" style="border-radius: 6px;" title="Delete Package">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $packages->links() }}
        </div>
    @else
        <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 12px;">
            <div class="card-body py-5">
                <div class="mb-3 text-muted" style="font-size: 48px;">🎁</div>
                <h5 class="fw-bold text-dark mb-1">No packages added yet</h5>
                <p class="text-muted mb-3">Create your first product bundle offer.</p>
                <a href="{{ route('admin.packages.create') }}" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
                    Add Package Now
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .package-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08) !important;
    }
</style>
@endpush