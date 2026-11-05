<div class="mb-3">
    <label for="title" class="form-label fw-semibold text-dark">Title *</label>
    <input type="text" name="title" id="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $feature->title ?? '') }}" required maxlength="255"
           placeholder="e.g. Free & Fast Express Delivery">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


<div class="mb-4">
    <label for="icon" class="form-label fw-semibold text-dark">
        Feature Icon Image
    </label>

    <input
        type="file"
        name="icon"
        id="icon"
        class="form-control @error('icon') is-invalid @enderror"
        accept=".jpg,.jpeg,.png,.webp"
    >

    <div class="form-text">
        PNG, JPG, JPEG or WebP. Maximum size: 2 MB.
    </div>

    @error('icon')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if(!empty($feature->icon))
        <div class="mt-3">
            <p class="small text-muted mb-2">Current Icon</p>
            <img
                src="{{ asset('storage/' . $feature->icon) }}"
                alt="Feature icon"
                width="64"
                height="64"
                class="border rounded-3 p-2"
                style="object-fit: contain;"
            >
        </div>
    @endif
</div>

<div class="mb-3">
    <label for="description" class="form-label fw-semibold text-dark">Description</label>
    <textarea name="description" id="description" rows="4"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Describe the feature in detail...">{{ old('description', $feature->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="sort_order" class="form-label fw-semibold text-dark">Display Order *</label>
    <input type="number" name="sort_order" id="sort_order"
           class="form-control @error('sort_order') is-invalid @enderror"
           value="{{ old('sort_order', $feature->sort_order ?? 0) }}" min="0" required>
    @error('sort_order')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-check form-switch ps-5 mb-4">
    <input type="hidden" name="is_active" value="0">
    <input class="form-check-input" type="checkbox" role="switch"
           name="is_active" id="is_active" value="1"
           @checked(old('is_active', $feature->is_active ?? true))
           style="width: 2.5em; height: 1.25em; margin-left: -2.5em;">
    <label class="form-check-label fw-medium text-dark ms-2" for="is_active">Active Feature</label>
</div>

<div class="d-flex gap-2 pt-3 border-top">
    <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">{{ $buttonText }}</button>
    <a href="{{ route('admin.features.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px; font-weight: 500;">Cancel</a>
</div>