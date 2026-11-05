@extends('admin.layouts.app')

@section('title', 'Product Features')
@section('page-heading', 'Product Features Management')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="flex-grow-1">
            <h4 class="fw-bold text-dark mb-1">Product Features</h4>
            <p class="text-muted mb-0">Manage features and selling points displayed on your store's landing page.</p>
        </div>

        <a href="{{ route('admin.features.create') }}"
           class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2 shadow-sm flex-shrink-0 feature-primary-btn">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Feature
        </a>
    </div>

    @if ($errors->has('package'))
        <div class="alert alert-danger feature-alert">
            {{ $errors->first('package') }}
        </div>
    @endif

    @if ($features->count())
        <div class="row g-4 mb-4">
            @foreach ($features as $feature)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 feature-card">
                        <div class="card-body p-3 p-sm-4 d-flex flex-column justify-content-between">
                            <div>
                                <!-- Top Row: Icon & Status -->
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                    
                                <div class="feature-icon rounded-3 bg-light border d-flex align-items-center justify-content-center shadow-sm flex-shrink-0 overflow-hidden">
                                    @if ($feature->icon)
                                        <img
                                            src="{{ asset('storage/' . $feature->icon) }}"
                                            alt="{{ $feature->title }} icon"
                                            class="w-100 h-100"
                                            style="object-fit: contain; padding: 6px;"
                                        >
                                    @else
                                        <span class="text-primary fs-4" aria-hidden="true">✨</span>
                                    @endif
                                </div>


                                    <div class="d-flex flex-wrap align-items-center justify-content-end gap-2">
                                        <span class="badge bg-light text-secondary border px-2 py-1 feature-badge"
                                              title="Display Order">
                                            Order: #{{ $feature->sort_order }}
                                        </span>

                                        @if ($feature->is_active)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 feature-badge">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 feature-badge">
                                                Inactive
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Title & Description -->
                                <h5 class="fw-bold text-dark mb-2 feature-title"
                                    title="{{ $feature->title }}">
                                    {{ $feature->title }}
                                </h5>

                                <p class="text-muted small mb-3 feature-description">
                                    {{ $feature->description ?: 'No description provided.' }}
                                </p>
                            </div>

                            <!-- Actions Footer -->
                            <div class="pt-3 border-top d-flex flex-wrap align-items-center justify-content-end gap-2">
                                <a href="{{ route('admin.features.edit', $feature) }}"
                                   class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1 px-3 feature-action-btn">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Edit
                                </a>

                                <form action="{{ route('admin.features.destroy', $feature) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm px-3 feature-action-btn"
                                            title="Delete Feature"
                                            onclick="return confirm('Are you sure you want to delete this feature?')">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4 feature-pagination">
            {{ $features->links() }}
        </div>
    @else
        <div class="card border-0 shadow-sm text-center py-5 feature-empty-state">
            <div class="card-body py-5 px-3">
                <div class="mb-3 text-muted feature-empty-icon">✨</div>
                <h5 class="fw-bold text-dark mb-1">No features added yet</h5>
                <p class="text-muted mb-3">Add your first feature to highlight key selling points on your landing page.</p>

                <a href="{{ route('admin.features.create') }}"
                   class="btn btn-primary px-4 feature-primary-btn">
                    Add Feature Now
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .feature-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        min-width: 0;
    }

    .feature-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08),
                    0 8px 10px -6px rgba(0, 0, 0, 0.08) !important;
    }

    .feature-icon {
        width: 50px;
        height: 50px;
    }

    .feature-badge {
        font-size: 0.75rem;
        font-weight: 500;
        white-space: nowrap;
    }

    .feature-title {
        overflow-wrap: anywhere;
    }

    .feature-description {
        min-height: 40px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        overflow-wrap: anywhere;
    }

    .feature-primary-btn {
        border-radius: 8px;
        font-weight: 500;
    }

    .feature-action-btn {
        border-radius: 6px;
        font-weight: 500;
    }

    .feature-alert {
        border-radius: 8px;
    }

    .feature-empty-state {
        border-radius: 12px;
    }

    .feature-empty-icon {
        font-size: 48px;
    }

    @media (max-width: 575.98px) {
        .feature-description {
            min-height: 0;
        }

        .feature-card:hover {
            transform: none;
        }

        .feature-pagination {
            overflow-x: auto;
            justify-content: flex-start !important;
        }
    }
</style>
@endpush
