@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Overview')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-2 border-bottom">
        <div>
            <h4 class="fw-bold text-dark mb-1">Welcome back, {{ auth()->user()->name ?? 'Administrator' }}!</h4>
            <p class="text-muted mb-0">
                Here is a real-time overview of your electronics store operations.
            </p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm" style="font-weight: 500; border-radius: 8px; padding: 8px 16px;">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Manage Orders
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary" style="border-radius: 12px; transition: transform 0.2s ease, box-shadow 0.2s ease;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.75rem; letter-spacing: 0.05em;">Total Orders</div>
                        <h2 class="fw-bold text-dark mb-1">{{ number_format($totalOrders) }}</h2>
                        <small class="text-muted">All recorded store orders</small>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 24px;">
                        🛍️
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-warning" style="border-radius: 12px; transition: transform 0.2s ease, box-shadow 0.2s ease;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.75rem; letter-spacing: 0.05em;">Pending Orders</div>
                        <h2 class="fw-bold text-dark mb-1">{{ number_format($pendingOrders) }}</h2>
                        <small class="text-muted">Orders awaiting processing</small>
                    </div>
                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 24px;">
                        ⏳
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-success" style="border-radius: 12px; transition: transform 0.2s ease, box-shadow 0.2s ease;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.75rem; letter-spacing: 0.05em;">Total Products</div>
                        <h2 class="fw-bold text-dark mb-1">{{ number_format($totalProducts) }}</h2>
                        <small class="text-muted">Active items in catalog</small>
                    </div>
                    <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 24px;">
                        📦
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Recent Orders Table Card -->
    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
        <div class="card-header bg-white border-0 p-4 pb-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold text-dark mb-1">Recent Orders</h5>
                <p class="text-muted small mb-0">
                    Showing the latest 10 orders received by your store.
                </p>
            </div>
            <div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 6px; font-weight: 500;">View All</a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="py-3 px-4">Order Number</th>
                            <th class="py-3">Customer</th>
                            <th class="py-3">Mobile</th>
                            <th class="py-3">City</th>
                            <th class="py-3">Total</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 px-4">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="px-4 fw-semibold text-primary">
                                    {{ $order->order_number }}
                                </td>
                                <td>
                                    <div class="fw-medium text-dark">{{ $order->customer_name }}</div>
                                </td>
                                <td class="text-muted">
                                    {{ $order->mobile_number }}
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">{{ $order->city }}</span>
                                </td>
                                <td class="fw-semibold text-dark">
                                    Rs {{ number_format((float) $order->total_price, 2) }}
                                </td>
                                <td>
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-warning bg-opacity-15 text-warning-emphasis border border-warning-subtle',
                                            'confirmed' => 'bg-primary bg-opacity-15 text-primary-emphasis border border-primary-subtle',
                                            'processing' => 'bg-info bg-opacity-15 text-info-emphasis border border-info-subtle',
                                            'shipped' => 'bg-secondary bg-opacity-15 text-secondary-emphasis border border-secondary-subtle',
                                            'delivered' => 'bg-success bg-opacity-15 text-success-emphasis border border-success-subtle',
                                            'cancelled' => 'bg-danger bg-opacity-15 text-danger-emphasis border border-danger-subtle',
                                        ];

                                        $status = strtolower($order->status ?? 'pending');
                                        $badgeClass = $statusClasses[$status] ?? 'bg-secondary bg-opacity-15 text-secondary-emphasis';
                                    @endphp

                                    <span class="badge {{ $badgeClass }} px-2.5 py-1.5" style="font-weight: 500; font-size: 0.75rem; text-transform: uppercase;">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td class="px-4 text-muted small">
                                    {{ $order->created_at?->format('d M Y, h:i A') ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="mb-3 text-muted" style="font-size: 40px;">🛒</div>
                                    <h6 class="fw-bold text-dark mb-1">No orders found</h6>
                                    <p class="text-muted small mb-0">
                                        New customer orders will appear here automatically when placed.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@push('styles')
<style>
    .card {
        transition: all 0.2s ease-in-out;
    }
    .card:hover {
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05) !important;
    }
</style>
@endpush