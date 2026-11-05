@extends('admin.layouts.app')

@section('title', 'Manage Order')
@section('page-heading', 'Manage Order')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Manage Order: {{ $order->order_number }}</h4>
            <p class="text-muted mb-0">Update order fulfillment status and internal notes.</p>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
            ← Back to Orders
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

    <div class="row g-4">
        <!-- Status & Notes Update Card -->
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4 p-lg-5">
                    <h5 class="fw-bold text-dark mb-4">Update Fulfillment</h5>

                    <form method="POST" action="{{ route('admin.orders.status.update', $order) }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold text-dark">Order Status *</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" style="border-radius: 8px;" required>
                                @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                                    <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="admin_notes" class="form-label fw-semibold text-dark">Internal Admin Notes / Message</label>
                            <textarea
                                name="admin_notes"
                                id="admin_notes"
                                class="form-control @error('admin_notes') is-invalid @enderror"
                                rows="5"
                                maxlength="5000"
                                placeholder="Write internal processing notes, tracking info, or cancellation reason..."
                                style="border-radius: 8px;"
                            >{{ old('admin_notes', $order->admin_notes) }}</textarea>
                            @error('admin_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">These notes are for internal team tracking.</small>
                        </div>

                        <div class="d-flex gap-2 pt-2 border-top">
                            <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
                                Save Order Changes
                            </button>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px; font-weight: 500;">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Order Information Summary Card -->
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-3">Order Summary</h5>

                    <div class="bg-light p-3 rounded-3 mb-3">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.65rem;">Customer Information</div>
                        <div class="fw-bold text-dark">{{ $order->customer_name }}</div>
                        <div class="text-muted small font-monospace">{{ $order->mobile_number }}</div>
                        <div class="text-muted small">{{ $order->city }}</div>
                    </div>

                    <div class="bg-light p-3 rounded-3 mb-3">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.65rem;">Purchased Item</div>
                        <div class="fw-semibold text-dark">{{ $order->product_name }}</div>
                        @if($order->package_name)
                            <div class="text-muted small mb-1">{{ $order->package_name }}</div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                            <span class="text-muted small">Quantity: <strong>{{ $order->quantity }}</strong></span>
                            <span class="fw-bold text-dark fs-5">{{ number_format((float) $order->total_price, 2) }}</span>
                        </div>
                    </div>

                    <div class="text-muted small font-monospace text-center">
                        Placed on {{ $order->created_at?->format('d M Y, h:i A') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection