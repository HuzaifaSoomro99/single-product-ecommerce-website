@extends('admin.layouts.app')

@section('title', 'Add Page Section')
@section('page-heading', 'Add Page Section')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Add Page Section</h4>
            <p class="text-muted mb-0">
                Create a new section for the landing page.
            </p>
        </div>

        <a href="{{ route('admin.landing-sections.index') }}"
           class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Sections
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger mb-4" role="alert" style="border-radius: 8px;">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-4 p-lg-5">
            <form action="{{ route('admin.landing-sections.store') }}" method="POST">
                @csrf
                @include('admin.landing-sections._form', ['buttonText' => 'Save Section'])
            </form>
        </div>
    </div>
</div>
@endsection