@extends('admin.layouts.app')

@section('title', 'Add Translation')
@section('page-heading', 'Add Translation')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Add Translation</h4>
            <p class="text-muted mb-0">
                Add a new English or Arabic translation.
            </p>
        </div>

        <a href="{{ route('admin.translations.index') }}"
           class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Translations
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.translations.store') }}"
                  method="POST">
                @csrf
                @include('admin.translations._form', ['buttonText' => 'Save Translation'])
            </form>
        </div>
    </div>
</div>
@endsection