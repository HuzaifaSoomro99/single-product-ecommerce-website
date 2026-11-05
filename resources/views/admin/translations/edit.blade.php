@extends('admin.layouts.app')

@section('title', 'Edit Translation')
@section('page-heading', 'Edit Translation')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Translation</h4>
            <p class="text-muted mb-0">
                Update translation key <span class="font-monospace fw-semibold text-dark">{{ $translation->translation_key }}</span>.
            </p>
        </div>

        <a href="{{ route('admin.translations.index', ['locale' => $translation->locale]) }}"
           class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Translations
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.translations.update', $translation) }}"
                  method="POST">
                @csrf
                @method('PUT')
                @include('admin.translations._form', ['buttonText' => 'Update Translation'])
            </form>
        </div>
    </div>
</div>
@endsection