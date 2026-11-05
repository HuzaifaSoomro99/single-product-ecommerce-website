<div class="mb-3">
    <label for="title" class="form-label fw-semibold text-dark">Package Title *</label>
    <input type="text" id="title" name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $package->title ?? '') }}" maxlength="255" required
           placeholder="Example: Buy 2 Save More">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="quantity" class="form-label fw-semibold text-dark">Quantity *</label>
        <input type="number" id="quantity" name="quantity"
               class="form-control @error('quantity') is-invalid @enderror"
               value="{{ old('quantity', $package->quantity ?? 1) }}" min="1" required>
        @error('quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="price" class="form-label fw-semibold text-dark">Total Package Price (Rs) *</label>
        <input type="number" id="price" name="price" step="0.01" min="0"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $package->price ?? '') }}" required placeholder="Example: 2500">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="badge" class="form-label fw-semibold text-dark">Offer Badge</label>
    <input type="text" id="badge" name="badge"
           class="form-control @error('badge') is-invalid @enderror"
           value="{{ old('badge', $package->badge ?? '') }}" maxlength="255"
           placeholder="Example: Best Value">
    @error('badge')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="sort_order" class="form-label fw-semibold text-dark">Display Order *</label>
    <input type="number" id="sort_order" name="sort_order"
           class="form-control @error('sort_order') is-invalid @enderror"
           value="{{ old('sort_order', $package->sort_order ?? 0) }}" min="0" required>
    @error('sort_order')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-check form-switch ps-5 mb-3">
    <input type="hidden" name="is_active" value="0">
    <input class="form-check-input" type="checkbox" role="switch" name="is_active"
           id="is_active" value="1" @checked(old('is_active', $package->is_active ?? true))
           style="width: 2.5em; height: 1.25em; margin-left: -2.5em;">
    <label class="form-check-label fw-medium text-dark ms-2" for="is_active">Active Package</label>
</div>

<div class="form-check form-switch ps-5 mb-4">
    <input type="hidden" name="is_default" value="0">
    <input class="form-check-input" type="checkbox" role="switch" name="is_default"
           id="is_default" value="1" @checked(old('is_default', $package->is_default ?? false))
           style="width: 2.5em; height: 1.25em; margin-left: -2.5em;">
    <label class="form-check-label fw-medium text-dark ms-2" for="is_default">
        Set as default package
    </label>
    <div class="form-text text-muted">Selecting this makes it the default selected bundle on the storefront.</div>
</div>

<div class="d-flex gap-2 pt-3 border-top">
    <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">{{ $buttonText }}</button>
    <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px; font-weight: 500;">
        Cancel
    </a>
</div>