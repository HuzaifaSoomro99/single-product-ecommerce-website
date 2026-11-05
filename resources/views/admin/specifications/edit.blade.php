@extends('admin.layouts.app')

@section('title', 'Edit Specification')
@section('page-heading', 'Edit Specification')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Specification</h4>
            <p class="text-muted mb-0">Update technical details for <span class="fw-semibold text-dark">{{ $specification->specification_name }}</span>.</p>
        </div>
        <a href="{{ route('admin.specifications.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Specifications
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.specifications.update', $specification) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.specifications._form', ['buttonText' => 'Update Specification'])
            </form>
        </div>
    </div>
</div>
@endsection