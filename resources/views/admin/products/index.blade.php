@extends('admin.layouts.app')

@section('title', 'Products')
@section('page-heading', 'Products Management')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Products Catalog</h4>
        <p class="text-muted mb-0">Manage store inventory, prices, and multimedia listings.</p>
    </div>

    <a href="{{ route('admin.products.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm" style="border-radius: 8px; font-weight: 500;">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
        Add Product
    </a>
</div>

<!-- Search & Filter Bar -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted ps-3">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control border-start-0 ps-0 shadow-none"
                        placeholder="Search by product name, SKU or slug..."
                    >
                </div>
            </div>
            <div class="col-auto">
                <button class="btn btn-dark px-4" type="submit" style="border-radius: 8px; font-weight: 500;">Search</button>
                @if($search)
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary ms-1" style="border-radius: 8px;">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Products Grid -->
<div class="row g-4 mb-4">
    @forelse ($products as $product)
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 product-card" style="border-radius: 12px; transition: all 0.2s ease;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Top Info Row -->
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <span class="badge bg-light text-secondary border font-monospace px-2 py-1 mb-1" style="font-size: 0.75rem;">
                                    {{ $product->sku ?: 'NO SKU' }}
                                </span>
                                <h5 class="fw-bold text-dark mb-1 text-truncate" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </h5>
                                <div class="text-muted small text-truncate" style="max-width: 250px;">{{ $product->slug }}</div>
                            </div>

                            <div>
                                @if ($product->is_active)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1" style="font-weight: 600; font-size: 0.75rem;">Active</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1" style="font-weight: 600; font-size: 0.75rem;">Inactive</span>
                                @endif
                            </div>
                        </div>

                        <!-- Pricing & Stock Details -->
                        <div class="bg-light rounded-3 p-3 mb-3">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <div class="text-muted small text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.05em;">Price</div>
                                    <div class="fw-bold text-dark fs-5">
                                        Rs {{ number_format((float) $product->price, 2) }}
                                    </div>
                                    @if ($product->old_price !== null)
                                        <div class="small text-muted text-decoration-line-through">
                                            Rs {{ number_format((float) $product->old_price, 2) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-6 border-start">
                                    <div class="text-muted small text-uppercase fw-bold ps-2" style="font-size: 0.65rem; letter-spacing: 0.05em;">Stock Status</div>
                                    <div class="ps-2 pt-1">
                                        @php
                                            $stockBadgeClass = match($product->stock_status) {
                                                'in_stock' => 'bg-success',
                                                'out_of_stock' => 'bg-danger',
                                                default => 'bg-warning'
                                            };
                                        @endphp
                                        <span class="d-inline-flex align-items-center gap-1.5 fw-medium text-dark" style="font-size: 0.85rem;">
                                            <span class="rounded-circle {{ $stockBadgeClass }} bg-opacity-75" style="width: 8px; height: 8px;"></span>
                                            {{ ucwords(str_replace('_', ' ', $product->stock_status)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($product->is_demo)
                            <div class="mb-3">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle">Demo Product</span>
                            </div>
                        @endif
                    </div>

                    <!-- Actions Footer -->
                    <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                        <div class="btn-group w-100" role="group">
                            <a href="{{ route('admin.products.images', $product) }}" class="btn btn-outline-dark btn-sm d-flex align-items-center justify-content-center gap-1" style="font-weight: 500; border-radius: 6px 0 0 6px;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Images
                            </a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-primary btn-sm d-flex align-items-center justify-content-center gap-1" style="font-weight: 500;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Edit
                            </a>
                        </div>
                        
                        <form
                            action="{{ route('admin.products.destroy', $product) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this product?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm px-3" style="border-radius: 6px;" title="Delete Product">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 12px;">
                <div class="card-body py-5">
                    <div class="mb-3 text-muted" style="font-size: 48px;">📦</div>
                    <h5 class="fw-bold text-dark mb-1">No products found</h5>
                    <p class="text-muted mb-3">Get started by adding your first product to the catalog.</p>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
                        Add Product Now
                    </a>
                </div>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $products->links() }}
</div>

@endsection

@push('styles')
<style>
    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08) !important;
    }
</style>
@endpush