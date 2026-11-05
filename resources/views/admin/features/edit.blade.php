@extends('admin.layouts.app')

@section('title', 'Edit Product Feature')
@section('page-heading', 'Edit Product Feature')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Feature</h4>
            <p class="text-muted mb-0">Update details for <span class="fw-semibold text-dark">{{ $feature->title }}</span>.</p>
        </div>
        <a href="{{ route('admin.features.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Features
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.features.update', $feature) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.features._form', ['buttonText' => 'Update Feature'])
            </form>
        </div>
    </div>
</div>
@endsection