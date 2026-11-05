@extends('admin.layouts.app')

@section('title', 'Add Product')
@section('page-heading', 'Add Product')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Add New Product</h4>
            <p class="text-muted mb-0">Fill out the information below to publish a new item in your store.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Products
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.products.store') }}" method="POST">
                @csrf
                @include('admin.products._form', ['buttonText' => 'Create Product'])
            </form>
        </div>
    </div>
@endsection