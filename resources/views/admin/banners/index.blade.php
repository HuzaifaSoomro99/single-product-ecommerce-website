@extends('admin.layouts.app')

@section('title', 'Banners')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold text-dark mb-1">Banner Management</h2>
            <p class="text-muted mb-0">
                Manage promotional banners and their display order.
            </p>
        </div>

        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm" style="border-radius: 8px; font-weight: 500;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
            Add Banner
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search Box Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.banners.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-md-9">
                    <label for="search" class="form-label fw-semibold text-dark">Search by title</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        value="{{ $search }}"
                        placeholder="Enter banner title..."
                        style="border-radius: 8px;">
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100" style="border-radius: 8px; font-weight: 500;">Search</button>
                    <a href="{{ route('admin.banners.index') }}"
                       class="btn btn-outline-secondary w-100" style="border-radius: 8px; font-weight: 500;">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @if ($banners->count())
        <div class="row g-4 mb-4">
            @foreach($banners as $banner)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 banner-card" style="border-radius: 12px; transition: all 0.2s ease;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <!-- Top Row: Title & Status -->
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <div>
                                        <span class="badge bg-light text-secondary border px-2.5 py-1 mb-2" style="font-weight: 600; font-size: 0.70rem; letter-spacing: 0.03em;">
                                            PROMO BANNER
                                        </span>
                                        <h5 class="fw-bold text-dark mb-1 text-truncate" style="max-width: 180px;" title="{{ $banner->title ?: 'Untitled Banner' }}">
                                            {{ $banner->title ?: 'Untitled Banner' }}
                                        </h5>
                                    </div>

                                    <div class="d-flex flex-column align-items-end gap-1">
                                        @if($banner->is_active)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1" style="font-weight: 600; font-size: 0.75rem;">Active</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1" style="font-weight: 600; font-size: 0.75rem;">Inactive</span>
                                        @endif
                                        <span class="text-muted font-monospace small" style="font-size: 0.7rem;">Order: #{{ $banner->sort_order }}</span>
                                    </div>
                                </div>

                                <!-- Image Previews Grid -->
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <div class="bg-light p-2 rounded text-center">
                                            <div class="text-muted small uppercase fw-bold mb-1" style="font-size: 0.6rem;">Desktop Image</div>
                                            @if($banner->desktop_image)
                                                <img src="{{ asset('storage/'.$banner->desktop_image) }}" alt="Desktop Preview" class="rounded border" style="width: 100%; height: 70px; object-fit: cover;">
                                            @else
                                                <span class="text-muted small d-block py-3">Not set</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="bg-light p-2 rounded text-center">
                                            <div class="text-muted small uppercase fw-bold mb-1" style="font-size: 0.6rem;">Mobile Image</div>
                                            @if($banner->mobile_image)
                                                <img src="{{ asset('storage/'.$banner->mobile_image) }}" alt="Mobile Preview" class="rounded border" style="width: 100%; height: 70px; object-fit: cover;">
                                            @else
                                                <span class="text-muted small d-block py-3">Not set</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Schedule Details -->
                                <div class="bg-light rounded-3 p-3 mb-3 small">
                                    <div class="text-dark mb-1">
                                        <strong>Start:</strong> {{ $banner->starts_at?->format('d M Y H:i') ?? 'Any time' }}
                                    </div>
                                    <div class="text-dark">
                                        <strong>End:</strong> {{ $banner->ends_at?->format('d M Y H:i') ?? 'No end date' }}
                                    </div>
                                </div>
                            </div>

                            <!-- Actions Footer -->
                            <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1 w-100" style="border-radius: 6px; font-weight: 500;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit Banner
                                </a>

                                <form action="{{ route('admin.banners.destroy', $banner) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this banner permanently?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3" style="border-radius: 6px;" title="Delete Banner">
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
            {{ $banners->links() }}
        </div>
    @else
        <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 12px;">
            <div class="card-body py-5">
                <div class="mb-3 text-muted" style="font-size: 48px;">🖼️</div>
                <h5 class="fw-bold text-dark mb-1">No banners found</h5>
                <p class="text-muted mb-3">Create your first promotional banner to showcase offers.</p>
                <a href="{{ route('admin.banners.create') }}" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
                    Add Banner Now
                </a>
            </div>
        </div>
    @endif

</div>
@endsection

@push('styles')
<style>
    .banner-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08) !important;
    }
</style>
@endpush