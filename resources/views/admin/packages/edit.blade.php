@extends('admin.layouts.app')

@section('title', 'Edit Package')
@section('page-heading', 'Edit Package')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Package</h4>
            <p class="text-muted mb-0">Update offer details for <span class="fw-semibold text-dark">{{ $package->title }}</span>.</p>
        </div>
        <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Packages
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.packages.update', $package) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.packages._form', ['buttonText' => 'Update Package'])
            </form>
        </div>
    </div>
</div>
@endsection