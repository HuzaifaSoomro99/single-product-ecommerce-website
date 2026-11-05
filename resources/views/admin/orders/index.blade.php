@extends('admin.layouts.app')

@section('title', 'Orders Management')
@section('page-heading', 'Orders Management')

@section('content')
<div class="container-fluid px-0">

    <!-- Header Section -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Orders Management</h4>
            <p class="text-muted mb-0">Overview of customer Cash on Delivery orders.</p>
        </div>

        <a href="{{ route('admin.orders.export') }}" class="btn btn-success d-inline-flex align-items-center gap-2 shadow-sm" style="border-radius: 8px; font-weight: 500;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Export CSV
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-4" role="alert" style="border-radius: 8px;">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Statistics Overview Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px;">
                <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Orders</div>
                <div class="fs-3 fw-bold text-dark">{{ $counts['total'] }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px;">
                <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Pending</div>
                <div class="fs-3 fw-bold text-warning">{{ $counts['pending'] }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px;">
                <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Confirmed</div>
                <div class="fs-3 fw-bold text-primary">{{ $counts['confirmed'] }}</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px;">
                <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Delivered</div>
                <div class="fs-3 fw-bold text-success">{{ $counts['delivered'] }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3 align-items-end">

                <div class="col-12 col-md-6">
                    <label for="search" class="form-label fw-semibold text-dark">Search Orders</label>
                    <input
                        type="search"
                        id="search"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Search order #, customer, mobile or city..."
                        style="border-radius: 8px;"
                    >
                </div>

                <div class="col-8 col-md-4">
                    <label for="status" class="form-label fw-semibold text-dark">Filter by Status</label>
                    <select id="status" name="status" class="form-select" style="border-radius: 8px;">
                        <option value="">All statuses</option>
                        @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-4 col-md-2 d-grid">
                    <button type="submit" class="btn btn-dark" style="border-radius: 8px; font-weight: 500;">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Cards Grid -->
    @if($orders->count())
        <div class="row g-4 mb-4">
            @foreach($orders as $order)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 order-card" style="border-radius: 12px; transition: all 0.2s ease;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <!-- Top Row: Order Number & Status -->
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <div>
                                        <span class="badge bg-light text-secondary border px-2.5 py-1 mb-2" style="font-weight: 600; font-size: 0.70rem; letter-spacing: 0.03em;">
                                            ORDER ITEM
                                        </span>
                                        <h5 class="fw-bold text-dark mb-0 font-monospace">
                                            {{ $order->order_number }}
                                        </h5>
                                    </div>

                                    <span class="badge px-2.5 py-1.5
                                        @if($order->status === 'delivered') text-bg-success
                                        @elseif($order->status === 'cancelled') text-bg-danger
                                        @elseif($order->status === 'pending') text-bg-warning
                                        @else text-bg-primary
                                        @endif" style="font-weight: 600; font-size: 0.75rem;">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>

                                <!-- Customer Brief Info -->
                                <div class="mb-3">
                                    <div class="fw-bold text-dark mb-0" style="font-size: 1.05rem;">{{ $order->customer_name }}</div>
                                    <div class="text-muted small font-monospace">{{ $order->mobile_number }} • {{ $order->city }}</div>
                                </div>

                                <!-- Product Details Box -->
                                <div class="bg-light rounded-3 p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="text-muted small text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.05em;">Item Info</span>
                                        <span class="badge bg-white text-dark border font-monospace small">Qty: {{ $order->quantity }}</span>
                                    </div>
                                    <div class="fw-semibold text-dark text-truncate" title="{{ $order->product_name }}">
                                        {{ $order->product_name }}
                                    </div>
                                    @if($order->package_name)
                                        <div class="text-muted small">{{ $order->package_name }}</div>
                                    @endif
                                </div>

                                <!-- Price & Order Date -->
                                <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                                    <div>
                                        <span class="text-muted small d-block" style="font-size: 0.75rem;">Total Price</span>
                                        <span class="fw-bold text-dark fs-5">{{ number_format((float) $order->total_price, 2) }}</span>
                                    </div>
                                    <div class="text-end">
                                        <span class="text-muted small d-block" style="font-size: 0.75rem;">Placed On</span>
                                        <span class="text-muted small font-monospace">{{ $order->created_at?->format('d M Y, h:i A') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions Footer -->
                            <div class="pt-3 border-top mt-2">
                                <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center gap-2 w-100" style="border-radius: 8px; font-weight: 500; padding: 0.45rem;">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Manage Order Status
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 12px;">
            <div class="card-body py-5">
                <div class="mb-3 text-muted" style="font-size: 48px;">📦</div>
                <h5 class="fw-bold text-dark mb-1">No orders found</h5>
                <p class="text-muted mb-0">Customer orders will appear here once placed.</p>
            </div>
        </div>
    @endif

</div>
@endsection

@push('styles')
<style>
    .order-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08) !important;
    }
</style>
@endpush