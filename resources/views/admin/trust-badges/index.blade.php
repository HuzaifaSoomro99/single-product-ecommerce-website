@extends('admin.layouts.app')

@section('title', 'Trust Badges')
@section('page-heading', 'Trust Badges Management')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Trust Badges</h4>
            <p class="text-muted mb-0">Manage delivery, payment, warranty and other trust indicators.</p>
        </div>

        <a href="{{ route('admin.trust-badges.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm" style="border-radius: 8px; font-weight: 500;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
            Add Trust Badge
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($badges->count())
        <div class="row g-4 mb-4">
            @foreach ($badges as $badge)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 badge-card" style="border-radius: 12px; transition: all 0.2s ease;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <!-- Top Row: Image/Icon, Title & Status -->
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($badge->image_path)
                                            <img src="{{ asset('storage/' . $badge->image_path) }}" alt="{{ $badge->title }}" class="rounded border p-1 bg-light" style="width: 48px; height: 48px; object-fit: contain;">
                                        @else
                                            <div class="rounded bg-primary bg-opacity-10 text-primary fw-semibold d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.1rem;">
                                                🛡️
                                            </div>
                                        @endif
                                        <div>
                                            <h5 class="fw-bold text-dark mb-0 text-truncate" style="max-width: 170px;" title="{{ $badge->title }}">
                                                {{ $badge->title }}
                                            </h5>
                                            @if($badge->icon)
                                                <div class="text-muted small font-monospace">Icon: {{ $badge->icon }}</div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column align-items-end gap-1">
                                        @if ($badge->is_active)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1" style="font-weight: 600; font-size: 0.75rem;">Active</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1" style="font-weight: 600; font-size: 0.75rem;">Inactive</span>
                                        @endif
                                        <span class="text-muted font-monospace small" style="font-size: 0.7rem;">Order: #{{ $badge->sort_order }}</span>
                                    </div>
                                </div>

                                <!-- Description Box -->
                                <div class="bg-light rounded-3 p-3 mb-3">
                                    <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Description</div>
                                    <p class="text-muted small mb-0" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.6;">
                                        {{ $badge->description ?: 'No description provided.' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Actions Footer -->
                            <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                <a href="{{ route('admin.trust-badges.edit', $badge) }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1 w-100" style="border-radius: 6px; font-weight: 500;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit Badge
                                </a>

                                <form action="{{ route('admin.trust-badges.destroy', $badge) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this trust badge?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3" style="border-radius: 6px;" title="Delete Badge">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($badges->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $badges->links() }}
            </div>
        @endif
    @else
        <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 12px;">
            <div class="card-body py-5">
                <div class="mb-3 text-muted" style="font-size: 48px;">🛡️</div>
                <h5 class="fw-bold text-dark mb-1">No trust badges found</h5>
                <p class="text-muted mb-3">Create your first trust badge to build customer confidence on your landing page.</p>
                <a href="{{ route('admin.trust-badges.create') }}" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
                    Add Trust Badge Now
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .badge-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08) !important;
    }
</style>
@endpush