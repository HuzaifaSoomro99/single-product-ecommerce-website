@extends('admin.layouts.app')

@section('title', 'Edit Customer Review')
@section('page-heading', 'Edit Customer Review')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Customer Review</h4>
            <p class="text-muted mb-0">
                Update review details for <span class="fw-semibold text-dark">{{ $review->customer_name }}</span>.
            </p>
        </div>

        <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Reviews
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger mb-4" role="alert" style="border-radius: 8px;">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.reviews.update', $review) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.reviews._form', ['buttonText' => 'Update Review'])
            </form>
        </div>
    </div>

</div>
@endsection