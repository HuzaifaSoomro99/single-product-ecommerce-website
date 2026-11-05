@extends('admin.layouts.app')

@section('title', 'Translations')
@section('page-heading', 'Translations Management')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Translations</h4>
            <p class="text-muted mb-0">
                Manage English and Arabic website text.
            </p>
        </div>

        <a href="{{ route('admin.translations.create', ['locale' => $locale]) }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm" style="border-radius: 8px; font-weight: 500;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
            Add Translation
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Locale filter and search --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-4">
            <form method="GET"
                  action="{{ route('admin.translations.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label for="locale" class="form-label fw-semibold text-dark">Language</label>
                    <select name="locale" id="locale" class="form-select" style="border-radius: 8px;">
                        <option value="en" {{ $locale === 'en' ? 'selected' : '' }}>
                            English
                        </option>
                        <option value="ar" {{ $locale === 'ar' ? 'selected' : '' }}>
                            Arabic
                        </option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="search" class="form-label fw-semibold text-dark">
                        Search key or translation
                    </label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        value="{{ $search }}"
                        placeholder="e.g. hero.title"
                        style="border-radius: 8px;">
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100" style="border-radius: 8px; font-weight: 500;">
                        Search
                    </button>

                    <a href="{{ route('admin.translations.index', ['locale' => $locale]) }}"
                       class="btn btn-outline-secondary w-100" style="border-radius: 8px; font-weight: 500;">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Translation Cards Grid --}}
    @if ($translations->count())
        <div class="row g-4 mb-4">
            @foreach ($translations as $translation)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 translation-card" style="border-radius: 12px; transition: all 0.2s ease;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <!-- Top Row: Locale Badge & Key -->
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <div>
                                        <span class="badge bg-secondary-subtle text-secondary border px-2.5 py-1 mb-2" style="font-weight: 600; font-size: 0.70rem; letter-spacing: 0.03em;">
                                            {{ strtoupper($translation->locale) }} TRANSLATION
                                        </span>
                                        <h5 class="fw-bold text-dark mb-0 font-monospace text-truncate" style="font-size: 0.95rem; max-width: 200px;" title="{{ $translation->translation_key }}">
                                            {{ $translation->translation_key }}
                                        </h5>
                                    </div>
                                    <span class="text-muted font-monospace small" style="font-size: 0.7rem;">#{{ $translations->firstItem() + $loop->index }}</span>
                                </div>

                                <!-- Value Box -->
                                <div class="bg-light rounded-3 p-3 mb-3">
                                    <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Translation Text</div>
                                    <p class="text-dark small mb-0" style="display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; white-space: pre-wrap; overflow-wrap: anywhere; line-height: 1.5;">
                                        {{ $translation->value }}
                                    </p>
                                </div>
                            </div>

                            <!-- Actions Footer -->
                            <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                <a href="{{ route('admin.translations.edit', $translation) }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1 w-100" style="border-radius: 6px; font-weight: 500;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit
                                </a>

                                <form action="{{ route('admin.translations.destroy', $translation) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this translation?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3" style="border-radius: 6px;" title="Delete Translation">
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
            {{ $translations->links() }}
        </div>
    @else
        <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 12px;">
            <div class="card-body py-5">
                <div class="mb-3 text-muted" style="font-size: 48px;">🌐</div>
                <h5 class="fw-bold text-dark mb-1">No translations found</h5>
                <p class="text-muted mb-3">Add a translation or try another search query.</p>
                <a href="{{ route('admin.translations.create', ['locale' => $locale]) }}" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
                    Add Translation Now
                </a>
            </div>
        </div>
    @endif

</div>
@endsection

@push('styles')
<style>
    .translation-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08) !important;
    }
</style>
@endpush