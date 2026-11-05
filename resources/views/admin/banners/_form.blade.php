<div class="row g-4">

    <div class="col-12">
        <label for="title" class="form-label fw-semibold text-dark">Banner Title</label>
        <input
            type="text"
            name="title"
            id="title"
            value="{{ old('title', $banner->title ?? '') }}"
            class="form-control @error('title') is-invalid @enderror"
            maxlength="255"
            placeholder="e.g. Special Electronics Offer">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        @if(isset($banner) && $banner->desktop_image)
            <div class="mb-2">
                <label class="form-label fw-semibold text-dark d-block">Current Desktop Image</label>
                <img src="{{ asset('storage/'.$banner->desktop_image) }}" alt="Desktop Banner" class="img-thumbnail rounded border" style="max-height: 120px; object-fit: cover;">
            </div>
        @endif

        <label for="desktop_image" class="form-label fw-semibold text-dark">
            {{ isset($banner) && $banner->desktop_image ? 'Replace Desktop Image' : 'Desktop Image' }}
        </label>
        <input
            type="file"
            name="desktop_image"
            id="desktop_image"
            accept=".jpg,.jpeg,.png,.webp"
            class="form-control @error('desktop_image') is-invalid @enderror">
        @error('desktop_image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">JPG, PNG or WebP; maximum 5 MB.</small>
    </div>

    <div class="col-md-6">
        @if(isset($banner) && $banner->mobile_image)
            <div class="mb-2">
                <label class="form-label fw-semibold text-dark d-block">Current Mobile Image</label>
                <img src="{{ asset('storage/'.$banner->mobile_image) }}" alt="Mobile Banner" class="img-thumbnail rounded border" style="max-height: 120px; object-fit: cover;">
            </div>
        @endif

        <label for="mobile_image" class="form-label fw-semibold text-dark">
            {{ isset($banner) && $banner->mobile_image ? 'Replace Mobile Image' : 'Mobile Image (Optional)' }}
        </label>
        <input
            type="file"
            name="mobile_image"
            id="mobile_image"
            accept=".jpg,.jpeg,.png,.webp"
            class="form-control @error('mobile_image') is-invalid @enderror">
        @error('mobile_image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">Optional image optimized for mobile screens.</small>
    </div>

    <div class="col-12">
        <label for="link_url" class="form-label fw-semibold text-dark">Redirect URL</label>
        <input
            type="url"
            name="link_url"
            id="link_url"
            value="{{ old('link_url', $banner->link_url ?? '') }}"
            class="form-control @error('link_url') is-invalid @enderror"
            maxlength="2048"
            placeholder="https://example.com/offer">
        @error('link_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="starts_at" class="form-label fw-semibold text-dark">Start Date and Time</label>
        <input
            type="datetime-local"
            name="starts_at"
            id="starts_at"
            value="{{ old('starts_at', isset($banner) && $banner->starts_at ? $banner->starts_at->format('Y-m-d\TH:i') : '') }}"
            class="form-control @error('starts_at') is-invalid @enderror">
        @error('starts_at')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="ends_at" class="form-label fw-semibold text-dark">End Date and Time</label>
        <input
            type="datetime-local"
            name="ends_at"
            id="ends_at"
            value="{{ old('ends_at', isset($banner) && $banner->ends_at ? $banner->ends_at->format('Y-m-d\TH:i') : '') }}"
            class="form-control @error('ends_at') is-invalid @enderror">
        @error('ends_at')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="sort_order" class="form-label fw-semibold text-dark">
            Display Order *
        </label>
        <input
            type="number"
            name="sort_order"
            id="sort_order"
            min="0"
            value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
            class="form-control @error('sort_order') is-invalid @enderror"
            required>
        @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">Lower numbers appear first on the storefront.</small>
    </div>

    <div class="col-12 pt-2">
        <div class="form-check form-switch ps-5">
            <input type="hidden" name="is_active" value="0">
            <input
                type="checkbox"
                name="is_active"
                id="is_active"
                value="1"
                class="form-check-input"
                role="switch"
                @checked(old('is_active', $banner->is_active ?? true))
                style="width: 2.5em; height: 1.25em; margin-left: -2.5em;">
            <label for="is_active" class="form-check-label fw-medium text-dark ms-2">
                Active
            </label>
        </div>
    </div>

</div>

<div class="d-flex gap-2 pt-3 mt-4 border-top">
    <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
        {{ $buttonText }}
    </button>
    <a href="{{ route('admin.banners.index') }}"
       class="btn btn-outline-secondary px-4" style="border-radius: 8px; font-weight: 500;">
        Cancel
    </a>
</div>