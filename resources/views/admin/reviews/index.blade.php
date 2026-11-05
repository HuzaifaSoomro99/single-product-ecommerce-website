@extends('admin.layouts.app')

@section('title', 'Customer Reviews')
@section('page-heading', 'Customer Reviews Management')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Customer Reviews</h4>
            <p class="text-muted mb-0">Manage customer testimonials displayed on your landing page.</p>
        </div>

        <a href="{{ route('admin.reviews.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm" style="border-radius: 8px; font-weight: 500;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
            Add Review
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-4" role="alert" style="border-radius: 8px;">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($reviews->count())
        <div class="row g-4 mb-4">
            @foreach($reviews as $review)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 review-card" style="border-radius: 12px; transition: all 0.2s ease;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <!-- Top Row: Name, City & Status -->
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <div class="d-flex align-items-center gap-3">
                                        @if($review->photo_path)
                                            <img src="{{ asset('storage/' . $review->photo_path) }}" alt="{{ $review->customer_name }}" class="rounded-circle border" style="width: 44px; height: 44px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-semibold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1rem;">
                                                {{ strtoupper(substr($review->customer_name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <h5 class="fw-bold text-dark mb-0 text-truncate" style="max-width: 180px;" title="{{ $review->customer_name }}">
                                                {{ $review->customer_name }}
                                            </h5>
                                            <div class="text-muted small">
                                                {{ $review->city ?: 'Verified Buyer' }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column align-items-end gap-1">
                                        @if($review->is_approved)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1" style="font-weight: 600; font-size: 0.75rem;">Approved</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1" style="font-weight: 600; font-size: 0.75rem;">Pending</span>
                                        @endif
                                        <span class="text-muted font-monospace small" style="font-size: 0.7rem;">Order: #{{ $review->sort_order }}</span>
                                    </div>
                                </div>

                                <!-- Rating & Review Text -->
                                <div class="mb-3">
                                    <div class="text-warning mb-2" style="font-size: 0.9rem;">
                                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                        <span class="text-muted small ms-1 font-monospace">({{ $review->rating }}/5)</span>
                                    </div>
                                    <p class="text-muted small mb-0" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.6;">
                                        "{{ $review->review_text }}"
                                    </p>
                                </div>
                            </div>

                            <!-- Actions Footer -->
                            <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                <a href="{{ route('admin.reviews.edit', $review) }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1 w-100" style="border-radius: 6px; font-weight: 500;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit Review
                                </a>

                                <form action="{{ route('admin.reviews.destroy', $review) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this review?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3" style="border-radius: 6px;" title="Delete Review">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($reviews->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $reviews->links() }}
            </div>
        @endif
    @else
        <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 12px;">
            <div class="card-body py-5">
                <div class="mb-3 text-muted" style="font-size: 48px;">⭐</div>
                <h5 class="fw-bold text-dark mb-1">No reviews found</h5>
                <p class="text-muted mb-3">Add your first customer testimonial to showcase on the landing page.</p>
                <a href="{{ route('admin.reviews.create') }}" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
                    Add Review Now
                </a>
            </div>
        </div>
    @endif

</div>
@endsection

@push('styles')
<style>
    .review-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08) !important;
    }
</style>
@endpush