@extends('admin.layouts.app')

@section('title', 'Edit Trust Badge')
@section('page-heading', 'Edit Trust Badge')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Trust Badge</h4>
            <p class="text-muted mb-0">Update trust badge details for <span class="fw-semibold text-dark">{{ $badge->title }}</span>.</p>
        </div>

        <a href="{{ route('admin.trust-badges.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Trust Badges
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.trust-badges.update', $badge) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.trust-badges._form', ['buttonText' => 'Update Trust Badge'])
            </form>
        </div>
    </div>
</div>
@endsection