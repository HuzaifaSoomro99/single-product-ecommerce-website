<div class="row g-4">

    <div class="col-md-8">
        <label for="name" class="form-label fw-semibold text-dark">Product Name *</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $product->name) }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="e.g. Ultra HD Smart LED TV"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="sku" class="form-label fw-semibold text-dark">SKU</label>
        <input
            id="sku"
            name="sku"
            value="{{ old('sku', $product->sku) }}"
            class="form-control @error('sku') is-invalid @enderror"
            placeholder="e.g. ELEC-001"
        >
        @error('sku')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="slug" class="form-label fw-semibold text-dark">URL Slug (optional)</label>
        <input
            id="slug"
            name="slug"
            value="{{ old('slug', $product->slug) }}"
            class="form-control @error('slug') is-invalid @enderror"
            placeholder="Leave blank to generate automatically"
        >
        @error('slug')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="price" class="form-label fw-semibold text-dark">Price (Rs) *</label>
        <input
            id="price"
            type="number"
            name="price"
            min="0"
            step="0.01"
            value="{{ old('price', $product->price ?? 0) }}"
            class="form-control @error('price') is-invalid @enderror"
            required
        >
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="old_price" class="form-label fw-semibold text-dark">Old Price (Rs)</label>
        <input
            id="old_price"
            type="number"
            name="old_price"
            min="0"
            step="0.01"
            value="{{ old('old_price', $product->old_price) }}"
            class="form-control @error('old_price') is-invalid @enderror"
        >
        @error('old_price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stock_status" class="form-label fw-semibold text-dark">Stock Status *</label>
        <select
            id="stock_status"
            name="stock_status"
            class="form-select @error('stock_status') is-invalid @enderror"
            required
        >
            <option value="in_stock" @selected(old('stock_status', $product->stock_status ?? 'in_stock') === 'in_stock')>
                In Stock
            </option>
            <option value="out_of_stock" @selected(old('stock_status', $product->stock_status) === 'out_of_stock')>
                Out of Stock
            </option>
            <option value="preorder" @selected(old('stock_status', $product->stock_status) === 'preorder')>
                Pre-order
            </option>
        </select>
        @error('stock_status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="main_image" class="form-label fw-semibold text-dark">Main Image Path or URL</label>
        <input
            id="main_image"
            name="main_image"
            value="{{ old('main_image', $product->main_image) }}"
            class="form-control @error('main_image') is-invalid @enderror"
            placeholder="https://example.com/product.jpg"
        >
        @error('main_image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">Or use the dedicated Product Images manager after creation.</small>
    </div>

    <div class="col-12">
        <label for="video_url" class="form-label fw-semibold text-dark">Product Video URL</label>
        <input
            id="video_url"
            type="url"
            name="video_url"
            value="{{ old('video_url', $product->video_url) }}"
            class="form-control @error('video_url') is-invalid @enderror"
            placeholder="https://..."
        >
        @error('video_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="short_description" class="form-label fw-semibold text-dark">Short Description</label>
        <textarea
            id="short_description"
            name="short_description"
            rows="2"
            class="form-control @error('short_description') is-invalid @enderror"
            placeholder="Brief overview of the product..."
        >{{ old('short_description', $product->short_description) }}</textarea>
        @error('short_description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold text-dark">Full Description</label>
        <textarea
            id="description"
            name="description"
            rows="5"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Detailed specifications, features, and benefits..."
        >{{ old('description', $product->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 pt-2">
        <div class="form-check form-switch ps-5">
            <input type="hidden" name="is_active" value="0">
            <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                id="is_active"
                name="is_active"
                value="1"
                @checked(old('is_active', $product->exists ? $product->is_active : true))
                style="width: 2.5em; height: 1.25em; margin-left: -2.5em;"
            >
            <label class="form-check-label fw-medium text-dark ms-2" for="is_active">
                Active Product
            </label>
        </div>
        <small class="text-muted ms-1">Active products appear publicly on the storefront.</small>
    </div>

    <div class="col-md-6 pt-2">
        <div class="form-check form-switch ps-5">
            <input type="hidden" name="is_demo" value="0">
            <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                id="is_demo"
                name="is_demo"
                value="1"
                @checked(old('is_demo', $product->is_demo ?? false))
                style="width: 2.5em; height: 1.25em; margin-left: -2.5em;"
            >
            <label class="form-check-label fw-medium text-dark ms-2" for="is_demo">
                Demo Product
            </label>
        </div>
        <small class="text-muted ms-1">Mark as demonstration item if applicable.</small>
    </div>

</div>

@if ($errors->any())
    <div class="alert alert-danger mt-4" style="border-radius: 8px;">
        <strong>Please correct the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
    <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
        {{ $buttonText }}
    </button>

    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px; font-weight: 500;">
        Cancel
    </a>
</div>