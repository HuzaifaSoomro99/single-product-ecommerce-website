@extends('landing.layouts.app')

@php
    $locale = request()->query('lang', 'en');

    if (!in_array($locale, ['en', 'ar'], true)) {
        $locale = 'en';
    }

    $arabicEnabled = ($settings['arabic_enabled'] ?? '0') === '1';

    if ($locale === 'ar' && !$arabicEnabled) {
        $locale = 'en';
    }
@endphp

@section('title', ($product->name ?? ($settings['site_name'] ?? 'Dynamic Electronics')))

@push('styles')
<style>
    .product-hero {
        background: linear-gradient(135deg, #0B1220 0%, #142B52 55%, #1D4ED8 100%);
        overflow: hidden;
        padding: 70px 0;
        color: #FFFFFF;
    }

    .hero-content {
        padding: 20px 0;
    }

    .hero-product-image {
        width: 100%;
        max-height: 420px;
        object-fit: contain;
        display: block;
        margin: auto;
        transition: transform 0.3s ease;
    }

    .hero-product-image:hover {
        transform: scale(1.03);
    }

    .hero-image-box {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 24px;
        padding: 35px;
        box-shadow: 0 20px 40px rgba(11, 18, 32, 0.25);
    }

    .hero-title {
        font-size: clamp(2rem, 3.5vw, 2.8rem);
        font-weight: 800;
        color: #FFFFFF;
        line-height: 1.2;
        margin-bottom: 16px;
        letter-spacing: -0.02em;
    }

    .hero-description {
        color: rgba(255, 255, 255, 0.85);
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 24px;
    }

    .hero-feature {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 14px;
    }

    .hero-check {
        color: #16A34A;
        font-weight: 800;
        background: rgba(22, 163, 74, 0.15);
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.85rem;
    }

    .hero-price {
        font-size: 2.4rem;
        font-weight: 800;
        color: #FFFFFF;
    }

    .hero-old-price {
        color: rgba(255, 255, 255, 0.6);
        text-decoration: line-through;
        font-size: 1.25rem;
    }

    .hero-trust {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.95rem;
        font-weight: 500;
    }

    @media (max-width: 767.98px) {
        .product-hero {
            padding: 45px 0;
        }

        .hero-content {
            padding: 10px 0;
        }

        .hero-image-box {
            padding: 20px;
            margin-bottom: 25px;
        }

        .hero-product-image {
            max-height: 260px;
        }

        .hero-title {
            font-size: 1.8rem;
        }
    }
    
    .review-card,
    .trust-card {
        height: 100%;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 4px 20px rgba(17, 24, 39, 0.03);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .review-card:hover,
    .trust-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(17, 24, 39, 0.08);
    }

    .review-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        object-fit: cover;
    }

    .review-stars {
        color: #F59E0B;
        letter-spacing: 1px;
    }

    .trust-icon {
        font-size: 2.2rem;
        color: #2563EB;
        margin-bottom: 14px;
    }

    .faq-item {
        border: 1px solid #E2E8F0;
        border-radius: 14px !important;
        overflow: hidden;
        margin-bottom: 14px;
        background: #FFFFFF;
        box-shadow: 0 2px 8px rgba(17, 24, 39, 0.02);
    }

    .faq-item .accordion-button {
        font-weight: 700;
        color: #111827;
        padding: 20px 22px;
        background: #FFFFFF;
    }

    .faq-item .accordion-button:not(.collapsed) {
        background: #F1F5F9;
        color: #2563EB;
        box-shadow: none;
    }

    .faq-item .accordion-body {
        color: #64748B;
        line-height: 1.7;
        padding: 22px;
    }

    .package-option {
        border: 2px solid #E2E8F0;
        border-radius: 18px;
        background: #FFFFFF;
        transition: all .25s ease;
    }

    .package-option:has(input[type="radio"]:checked) {
        border-color: #2563EB;
        background: linear-gradient(0deg, rgba(37, 99, 235, 0.03) 0%, rgba(37, 99, 235, 0.06) 100%);
        box-shadow: 0 10px 28px rgba(37, 99, 235, 0.12);
    }
</style>
@endpush

@section('content')
@if($product)
<section class="product-hero">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">

            {{-- Product image --}}
            <div class="col-12 col-md-6">
                <div class="hero-image-box">
                    @if($product->main_image)
                        <img
                            src="{{ asset('storage/' . ltrim($product->main_image, '/')) }}"
                            alt="{{ $product->name }}"
                            class="hero-product-image"
                        >
                    @else
                        <div class="text-center py-5 text-white-50">
                            Product image is not available.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Product information --}}
            <div class="col-12 col-md-6">
                <div class="hero-content">

                    <span class="badge rounded-pill bg-success bg-opacity-25 text-success mb-3 px-3 py-2 fw-semibold border border-success border-opacity-25">
                        ✓ {{ \App\Support\LandingTranslator::get(
                            'hero.cod_available',
                            $locale,
                            $locale === 'ar' ? 'الدفع عند الاستلام' : 'Cash on Delivery Available'
                        ) }}
                    </span>

                    <h1 class="hero-title">
                        {{ $product->name }}
                    </h1>

                    @if($product->short_description)
                        <p class="hero-description">
                            {{ $product->short_description }}
                        </p>
                    @endif

                    {{-- Product features --}}
                    @if($features->isNotEmpty())
                        <div class="mb-4">
                            @foreach($features->take(4) as $feature)
                                <div class="hero-feature">
                                    <span class="hero-check">✓</span>
                                    <div>
                                        <strong class="text-white">{{ $feature->title }}</strong>

                                        @if($feature->description)
                                            <div class="text-white-50 small">
                                                {{ $feature->description }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Price --}}
                    <div class="d-flex align-items-center flex-wrap gap-3 mb-4">
                        <span class="hero-price">
                            {{ $settings['currency_symbol'] ?? 'SAR' }}
                            {{ number_format((float) $product->price, 2) }}
                        </span>

                        @if($product->old_price && $product->old_price > $product->price)
                            <span class="hero-old-price">
                                {{ $settings['currency_symbol'] ?? 'SAR' }}
                                {{ number_format((float) $product->old_price, 2) }}
                            </span>

                            <span class="badge bg-danger text-white px-3 py-1.5 fw-bold rounded-pill">
                                {{ $locale === 'ar' ? 'عرض خاص' : 'Special Offer' }}
                            </span>
                        @endif
                    </div>

                    @if($product->stock_status === 'in_stock')
                        <p class="text-success fw-semibold small mb-3">
                            ✓ {{ $locale === 'ar' ? 'متوفر في المخزون' : 'Available in stock' }}
                        </p>
                    @endif

                    <a href="#order" class="btn btn-brand btn-lg w-100 mb-3 py-3 shadow">        
                        {{ \App\Support\LandingTranslator::get(
                            'nav.order_now',
                            $locale,
                            $locale === 'ar' ? 'اطلب الآن' : 'Order Now'
                        ) }}
                    </a>

                    <div class="hero-trust text-center d-flex align-items-center justify-content-center gap-2">
                        <span>🔒 {{ $locale === 'ar' ? 'طلب آمن ومضمون' : 'Secure Order' }}</span>
                        <span class="text-white-50">•</span>
                        <span>🚚 {{ $locale === 'ar' ? 'الدفع عند الاستلام' : 'Cash on Delivery' }}</span>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@else
<section class="section-padding">
    <div class="container text-center">
        <h1 class="section-heading">
            {{ $settings['site_name'] ?? 'Dynamic Electronics' }}
        </h1>

        <p class="section-subtitle">
            No active product has been added yet. Add a product and mark it active in the admin panel.
        </p>
    </div>
</section>
@endif

{{-- Product Gallery --}}
@if($product && $product->images->isNotEmpty())
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-heading">
                {{ $locale === 'ar' ? 'معرض الصور' : 'Product Gallery' }}
            </h2>
            <p class="section-subtitle">
                {{ $locale === 'ar' ? 'شاهد المنتج من زوايا مختلفة وبجودة عالية' : 'Explore the product from different angles.' }}
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($product->images as $image)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="bg-white rounded-4 border p-3 h-100 text-center shadow-sm">
                        <img
                            src="{{ asset('storage/' . ltrim($image->image_path, '/')) }}"
                            alt="{{ $image->alt_text ?: $product->name }}"
                            class="img-fluid rounded"
                            style="width:100%;height:200px;object-fit:contain;"
                            loading="lazy"
                        >
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Product Specifications --}}
@if($product && $specifications->isNotEmpty())
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-heading">
                {{ $locale === 'ar' ? 'مواصفات المنتج' : 'Product Specifications' }}
            </h2>
            <p class="section-subtitle">
                {{ $locale === 'ar' ? 'التفاصيل الفنية والمواصفات الأساسية للمنتج' : 'Important technical details and product information.' }}
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <div class="table-responsive border rounded-4 shadow-sm overflow-hidden bg-white">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th class="py-3 px-4">{{ $locale === 'ar' ? 'المواصفة' : 'Specification' }}</th>
                                <th class="py-3 px-4">{{ $locale === 'ar' ? 'التفاصيل' : 'Details' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($specifications as $specification)
                                <tr>
                                    <td class="fw-semibold py-3 px-4">
                                        {{ $specification->specification_name }}
                                    </td>
                                    <td class="py-3 px-4 text-secondary">{{ $specification->specification_value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Packages --}}
@if($product)
<section class="section-padding bg-light" id="packages">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-heading">
                {{ $locale === 'ar' ? 'اختر باقتك المفضلة' : 'Choose Your Package' }}
            </h2>
            <p class="section-subtitle">
                {{ $locale === 'ar' ? 'اختر العرض الأنسب لاحتياجاتك واستفد من التخفيضات' : 'Select the package that suits you best.' }}
            </p>
        </div>

        @php
            $activePackages = ($settings['packages_enabled'] ?? '0') === '1'
                ? $packages->where('is_active', true)->values()
                : collect();

            $defaultPackage = $activePackages->firstWhere('is_default', true)
                ?? $activePackages->first();

            $oldPackage = $activePackages->firstWhere('id', (int) old('package_id'));
            $selectedPackage = $oldPackage ?? $defaultPackage;
        @endphp

        @if($activePackages->isNotEmpty())
            <div class="row justify-content-center g-4">
                @foreach($activePackages as $package)
                    <div class="col-12 col-md-4">
                        <label class="card h-100 p-4 text-center package-option shadow-sm"
                               style="cursor:pointer;">
                            <input
                                type="radio"
                                name="package_choice"
                                form="cod-order-form"
                                value="{{ $package->id }}"
                                data-price="{{ $package->price }}"
                                class="form-check-input mx-auto mb-3"
                                {{ $selectedPackage && (int) $package->id === (int) $selectedPackage->id ? 'checked' : '' }}
                            >

                            @if($package->badge)
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2 py-1.5 px-3 fw-bold rounded-pill mx-auto">
                                    {{ $package->badge }}
                                </span>
                            @endif

                            <h3 class="h5 fw-bold text-dark">{{ $package->title }}</h3>
                            <p class="text-secondary mb-3 small">
                                {{ $package->quantity }} {{ $locale === 'ar' ? 'قطعة' : 'item(s)' }}
                            </p>

                            <div class="fs-4 fw-bold brand-text mt-auto">
                                {{ $settings['currency_symbol'] ?? 'SAR' }}
                                {{ number_format((float) $package->price, 2) }}
                            </div>
                        </label>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center bg-white p-4 rounded-4 border shadow-sm mx-auto" style="max-width: 400px;">
                <div class="fs-3 fw-bold brand-text mb-1">
                    {{ $settings['currency_symbol'] ?? 'SAR' }}
                    {{ number_format((float) $product->price, 2) }}
                </div>
                <p class="text-secondary mb-0">
                    {{ $locale === 'ar' ? 'قطعة واحدة' : 'Single product' }}
                </p>
            </div>
        @endif
    </div>
</section>

{{-- COD Order Form --}}
<section class="section-padding" id="order">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white border">
                    <div class="text-center mb-4">
                        <h2 class="section-heading mb-2">
                            {{ $locale === 'ar' ? 'اطلب الآن' : 'Place Your Order' }}
                        </h2>
                        <p class="text-secondary mb-0">
                            {{ $locale === 'ar' ? 'املأ بياناتك أدناه لإتمام طلب الدفع عند الاستلام' : 'Enter your details for Cash on Delivery.' }}
                        </p>
                    </div>

                    @if(session('order_success'))
                        <div class="alert alert-success rounded-3 mb-4">
                            {{ session('order_success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger rounded-3 mb-4">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('landing.orders.store', ['lang' => $locale]) }}"
                          id="cod-order-form">
                        @csrf

                        @if($activePackages->isNotEmpty())
                            <input type="hidden" name="package_id"
                                   id="selected-package-id"
                                   value="{{ $selectedPackage?->id }}">
                        @endif

                        <div class="mb-3">
                        <label for="order_quantity" class="form-label fw-semibold">
                            {{ $locale === 'ar' ? 'الكمية' : 'Quantity' }}
                        </label>

                        <div class="input-group" style="max-width: 180px;">
                            <button
                                type="button"
                                class="btn btn-outline-secondary px-3"
                                id="quantity-minus"
                                aria-label="Decrease quantity"
                            >−</button>

                            <input
                                type="number"
                                class="form-control text-center fw-bold"
                                id="order_quantity"
                                name="quantity"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                max="10"
                                step="1"
                                required
                            >

                            <button
                                type="button"
                                class="btn btn-outline-secondary px-3"
                                id="quantity-plus"
                                aria-label="Increase quantity"
                            >+</button>
                        </div>

                        @error('quantity')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        </div>
                            
                        <div class="mb-3">
                            <label for="customer_name" class="form-label fw-semibold">
                                {{ $locale === 'ar' ? 'الاسم الكامل' : 'Full Name' }}
                            </label>
                            <input
                                type="text"
                                id="customer_name"
                                name="customer_name"
                                class="form-control"
                                value="{{ old('customer_name') }}"
                                maxlength="150"
                                autocomplete="name"
                                placeholder="{{ $locale === 'ar' ? 'أدخل اسمك الكامل' : 'Enter your full name' }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="mobile_number" class="form-label fw-semibold">
                                {{ $locale === 'ar' ? 'رقم الهاتف' : 'Mobile Number' }}
                            </label>
                            <input
                                type="tel"
                                id="mobile_number"
                                name="mobile_number"
                                class="form-control"
                                value="{{ old('mobile_number') }}"
                                maxlength="25"
                                autocomplete="tel"
                                placeholder="05XXXXXXXX"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label for="city" class="form-label fw-semibold">
                                {{ $locale === 'ar' ? 'المدينة' : 'City' }}
                            </label>
                            <input
                                type="text"
                                id="city"
                                name="city"
                                class="form-control"
                                value="{{ old('city') }}"
                                maxlength="100"
                                autocomplete="address-level2"
                                placeholder="{{ $locale === 'ar' ? 'أدخل اسم مدينتك (مثل الرياض)' : 'Enter your city' }}"
                                required
                            >
                        </div>

                        <div class="d-flex justify-content-between align-items-center bg-light rounded-3 p-3 mb-4 border">
                            <span class="fw-bold text-dark">
                                {{ $locale === 'ar' ? 'المجموع الإجمالي' : 'Total' }}
                            </span>
                            <strong class="fs-4 brand-text" id="order-total">
                                {{ $settings['currency_symbol'] ?? 'SAR' }}
                                {{ number_format((float) $product->price, 2) }}
                            </strong>
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg w-100 py-3">
                            {{ $locale === 'ar' ? 'تأكيد الطلب — الدفع عند الاستلام' : 'Place Order — Cash on Delivery' }}
                        </button>

                        <p class="small text-secondary text-center mt-3 mb-0">
                            {{ $locale === 'ar' ? 'سيتم الاتصال بك قريباً لتأكيد تفاصيل الشحن والتوصيل.' : 'We may contact you to confirm your order.' }}
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const packageInputs = document.querySelectorAll(
        'input[name="package_choice"]'
    );

    const packageIdInput = document.getElementById('selected-package-id');
    const quantityInput = document.getElementById('order_quantity');
    const minusButton = document.getElementById('quantity-minus');
    const plusButton = document.getElementById('quantity-plus');
    const totalElement = document.getElementById('order-total');

    if (!quantityInput || !totalElement) return;

    const currency = @json($settings['currency_symbol'] ?? 'SAR');
    const defaultPrice = Number(@json((float) ($product->price ?? 0)));

    function getQuantity() {
        let quantity = parseInt(quantityInput.value, 10);

        if (!Number.isFinite(quantity)) quantity = 1;

        quantity = Math.max(1, Math.min(10, quantity));
        quantityInput.value = quantity;

        return quantity;
    }

    function updateOrderTotal() {
        const quantity = getQuantity();
        const selected = document.querySelector(
            'input[name="package_choice"]:checked'
        );

        const rawPrice = selected ? Number(selected.dataset.price) : defaultPrice;
        const unitPrice = Number.isFinite(rawPrice) && rawPrice >= 0 ? rawPrice : 0;
        const total = unitPrice * quantity;

        totalElement.textContent = currency + ' ' + total.toLocaleString(
            undefined,
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }
        );

        if (packageIdInput) {
            packageIdInput.value = selected ? selected.value : '';
        }
    }

    minusButton?.addEventListener('click', function () {
        quantityInput.value = Math.max(1, getQuantity() - 1);
        updateOrderTotal();
    });

    plusButton?.addEventListener('click', function () {
        quantityInput.value = Math.min(10, getQuantity() + 1);
        updateOrderTotal();
    });

    quantityInput.addEventListener('input', updateOrderTotal);
    quantityInput.addEventListener('change', updateOrderTotal);

    packageInputs.forEach(function (input) {
        input.addEventListener('change', updateOrderTotal);
    });

    updateOrderTotal();
});
</script>
@endpush

{{-- Customer Reviews --}}
@if($reviews->isNotEmpty())
<section class="section-padding bg-light" id="reviews">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-heading">
                {{ $locale === 'ar' ? 'آراء العملاء' : 'Customer Reviews' }}
            </h2>
            <p class="section-subtitle">
                {{ $locale === 'ar' ? 'تعرف على تجارب وآراء عملائنا الكرام' : 'Feedback from customers about their experience.' }}
            </p>
        </div>

        <div class="row g-4">
            @foreach($reviews as $review)
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="review-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            @if($review->photo_path)
                                <img
                                    src="{{ asset('storage/' . ltrim($review->photo_path, '/')) }}"
                                    alt="{{ $review->customer_name }}"
                                    class="review-avatar shadow-sm"
                                    loading="lazy"
                                >
                            @else
                                <div class="review-avatar d-flex align-items-center justify-content-center bg-light fw-bold text-primary">
                                    {{ strtoupper(substr($review->customer_name, 0, 1)) }}
                                </div>
                            @endif

                            <div>
                                <h3 class="h6 fw-bold mb-1 text-dark">
                                    {{ $review->customer_name }}
                                </h3>
                                @if($review->city)
                                    <div class="small text-secondary">
                                        {{ $review->city }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="review-stars mb-2"
                             aria-label="{{ $review->rating }} out of 5 stars">
                            @for($star = 1; $star <= 5; $star++)
                                {{ $star <= $review->rating ? '★' : '☆' }}
                            @endfor
                        </div>

                        <p class="text-secondary mb-0">
                            {{ $review->review_text }}
                        </p>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Trust Badges --}}
@if($trustBadges->isNotEmpty())
<section class="section-padding" id="trust">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-heading">
                {{ $locale === 'ar' ? 'لماذا تسوق معنا؟' : 'Shop With Confidence' }}
            </h2>
            <p class="section-subtitle">
                {{ $locale === 'ar' ? 'نحن نضمن لك تجربة تسوق آمنة ومريحة' : 'We want your shopping experience to be simple and reliable.' }}
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($trustBadges as $badge)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="trust-card text-center">
                        @if($badge->image_path)
                            <img
                                src="{{ asset('storage/' . ltrim($badge->image_path, '/')) }}"
                                alt="{{ $badge->title }}"
                                style="width:56px;height:56px;object-fit:contain;"
                                class="mb-3"
                                loading="lazy"
                            >
                        @elseif($badge->icon)
                            <div class="trust-icon">
                                {{ $badge->icon }}
                            </div>
                        @else
                            <div class="trust-icon">✓</div>
                        @endif

                        <h3 class="h6 fw-bold mb-2 text-dark">
                            {{ $badge->title }}
                        </h3>

                        @if($badge->description)
                            <p class="text-secondary small mb-0">
                                {{ $badge->description }}
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Frequently Asked Questions --}}
@if($faqs->isNotEmpty())
<section class="section-padding bg-light" id="faqs">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-heading">
                {{ $locale === 'ar' ? 'الأسئلة الشائعة' : 'Frequently Asked Questions' }}
            </h2>
            <p class="section-subtitle">
                {{ $locale === 'ar' ? 'إجابات واضحة عن الأسئلة والاستفسارات الشائعة' : 'Find answers to common questions about ordering.' }}
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <div class="accordion" id="faqAccordion">
                    @foreach($faqs as $faq)
                        <div class="accordion-item faq-item">
                            <h3 class="accordion-header"
                                id="faqHeading{{ $faq->id }}">
                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqCollapse{{ $faq->id }}"
                                    aria-expanded="false"
                                    aria-controls="faqCollapse{{ $faq->id }}"
                                >
                                    {{ $faq->question }}
                                </button>
                            </h3>
                            <div
                                id="faqCollapse{{ $faq->id }}"
                                class="accordion-collapse collapse"
                                aria-labelledby="faqHeading{{ $faq->id }}"
                                data-bs-parent="#faqAccordion"
                            >
                                <div class="accordion-body">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif
@endsection