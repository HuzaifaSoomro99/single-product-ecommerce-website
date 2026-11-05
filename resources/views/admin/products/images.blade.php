@extends('admin.layouts.app')

@section('title', 'Product Images')
@section('page-heading', 'Product Images')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Product Media Manager</h4>
        <p class="text-muted mb-0">Managing images for: <span class="fw-semibold text-dark">{{ $product->name }}</span></p>
    </div>

    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2" style="border-radius: 8px; font-weight: 500;">
        ← Back to Products
    </a>
</div>

<div class="row g-4 mb-4">
    <!-- Main Product Image -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 p-4 pb-0">
                <h5 class="fw-bold mb-0">Main Cover Image</h5>
            </div>

            <div class="card-body p-4">
                @if ($product->main_image)
                    <div class="mb-3 text-center bg-light rounded-3 p-3 border">
                        <img
                            src="{{ \Illuminate\Support\Str::startsWith($product->main_image, ['http://', 'https://']) ? $product->main_image : asset('storage/' . $product->main_image) }}"
                            alt="{{ $product->name }}"
                            class="img-fluid rounded"
                            style="max-height: 220px; object-fit: contain;"
                        >
                    </div>
                @else
                    <div class="bg-light rounded-3 text-center p-5 mb-3 text-muted border border-dashed">
                        <div class="fs-1 mb-2">🖼️</div>
                        <span>No main cover image uploaded yet.</span>
                    </div>
                @endif

                <form
                    action="{{ route('admin.products.main-image.update', $product) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    <label for="main_image" class="form-label fw-semibold text-dark">Update Cover Image</label>
                    <input
                        type="file"
                        name="main_image"
                        id="main_image"
                        class="form-control @error('main_image') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        required
                    >

                    @error('main_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted d-block mt-2">
                        Supported: JPG, PNG, WEBP (Max 5MB).
                    </small>

                    <button type="submit" class="btn btn-primary w-100 mt-3" style="border-radius: 8px; font-weight: 500;">
                        Upload Cover Image
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Gallery Images Upload -->
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 p-4 pb-0">
                <h5 class="fw-bold mb-0">Upload Gallery Images</h5>
            </div>

            <div class="card-body p-4">
                <form
                    action="{{ route('admin.products.gallery.store', $product) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="d-flex flex-column justify-content-between h-100"
                >
                    @csrf
                    <div>
                        <label for="gallery_images" class="form-label fw-semibold text-dark">
                            Select one or more gallery images
                        </label>

                        <input
                            type="file"
                            name="gallery_images[]"
                            id="gallery_images"
                            class="form-control @error('gallery_images') is-invalid @enderror @error('gallery_images.*') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            multiple
                            required
                        >

                        @error('gallery_images')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        @error('gallery_images.*')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        <small class="text-muted d-block mt-2">
                            Maximum 10 images per batch upload, 5MB each.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-4" style="border-radius: 8px; font-weight: 500;">
                        Upload Gallery Files
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Existing Gallery Showcase -->
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 p-4 pb-2">
        <h5 class="fw-bold mb-0">Gallery Showcase ({{ $product->images->count() }})</h5>
    </div>

    <div class="card-body p-4">
        <div class="row g-4">
            @forelse ($product->images as $image)
                <div class="col-6 col-md-4 col-xl-3">
                    <div class="border rounded-3 p-3 h-100 d-flex flex-column justify-content-between bg-white shadow-sm gallery-item-card">
                        <div>
                            <div class="bg-light rounded p-2 mb-2 text-center">
                                <img
                                    src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="{{ $image->alt_text ?: $product->name }}"
                                    class="img-fluid rounded"
                                    style="height: 140px; object-fit: contain;"
                                >
                            </div>
                            <div class="small text-muted text-break text-truncate" title="{{ $image->image_path }}">
                                {{ $image->image_path }}
                            </div>
                        </div>

                        <form
                            action="{{ route('admin.products.gallery.destroy', [$product, $image]) }}"
                            method="POST"
                            class="mt-3"
                            onsubmit="return confirm('Delete this gallery image?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100" style="border-radius: 6px; font-weight: 500;">
                                Delete Image
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <div class="fs-1 mb-2">📁</div>
                    <p class="mb-0">No gallery images uploaded for this product yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .gallery-item-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .gallery-item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    }
</style>
@endpush