@extends('admin.layouts.app')

@section('title', 'Add Trust Badge')
@section('page-heading', 'Add Trust Badge')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Add Trust Badge</h4>
            <p class="text-muted mb-0">Add a trust indicator for the landing page.</p>
        </div>

        <a href="{{ route('admin.trust-badges.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Trust Badges
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.trust-badges.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.trust-badges._form', ['buttonText' => 'Save Trust Badge'])
            </form>
        </div>
    </div>
</div>
@endsection