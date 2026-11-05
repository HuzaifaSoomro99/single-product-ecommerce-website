@extends('admin.layouts.app')

@section('title', 'Add Banner')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold text-dark mb-1">Add Banner</h2>
            <p class="text-muted mb-0">Create a promotional banner.</p>
        </div>

        <a href="{{ route('admin.banners.index') }}"
           class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Banners
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.banners.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @include('admin.banners._form', ['buttonText' => 'Save Banner'])
            </form>
        </div>
    </div>
</div>
@endsection