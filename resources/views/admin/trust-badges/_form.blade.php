<div class="row g-4">

    <div class="col-md-8">
        <label for="title" class="form-label fw-semibold text-dark">
            Badge Title *
        </label>
        <input
            type="text"
            id="title"
            name="title"
            class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $badge->title ?? '') }}"
            placeholder="e.g. Fast Delivery"
            maxlength="255"
            required
        >
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="sort_order" class="form-label fw-semibold text-dark">
            Display Order *
        </label>
        <input
            type="number"
            id="sort_order"
            name="sort_order"
            class="form-control @error('sort_order') is-invalid @enderror"
            value="{{ old('sort_order', $badge->sort_order ?? 0) }}"
            min="0"
            required
        >
        @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="icon" class="form-label fw-semibold text-dark">Icon (Optional)</label>
        <input
            type="text"
            id="icon"
            name="icon"
            class="form-control @error('icon') is-invalid @enderror"
            value="{{ old('icon', $badge->icon ?? '') }}"
            placeholder="e.g. truck, shield-check"
            maxlength="255"
        >
        <small class="text-muted">Icon name or symbol identifier.</small>
        @error('icon')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        @if(isset($badge) && $badge->image_path)
            <div class="mb-2">
                <label class="form-label fw-semibold text-dark d-block">Current Badge Image</label>
                <img
                    src="{{ asset('storage/' . $badge->image_path) }}"
                    alt="{{ $badge->title }}"
                    class="rounded border bg-light p-1"
                    style="width: 50px; height: 50px; object-fit: contain;"
                >
            </div>
        @endif

        <label for="image" class="form-label fw-semibold text-dark">
            {{ isset($badge) && $badge->image_path ? 'Replace Badge Image (Optional)' : 'Badge Image (Optional)' }}
        </label>
        <input
            type="file"
            id="image"
            name="image"
            class="form-control @error('image') is-invalid @enderror"
            accept=".jpg,.jpeg,.png,.webp"
        >
        <small class="text-muted">JPG, PNG or WebP; maximum 5 MB.</small>
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold text-dark">Description (Optional)</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            maxlength="2000"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Short explanation of this trust badge..."
        >{{ old('description', $badge->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 pt-2">
        <div class="form-check form-switch ps-5">
            <input type="hidden" name="is_active" value="0">
            <input
                type="checkbox"
                role="switch"
                id="is_active"
                name="is_active"
                value="1"
                class="form-check-input"
                @checked(old('is_active', $badge->is_active ?? true))
                style="width: 2.5em; height: 1.25em; margin-left: -2.5em;"
            >
            <label for="is_active" class="form-check-label fw-medium text-dark ms-2">
                Active — show this badge on the landing page
            </label>
        </div>
    </div>

</div>

<div class="d-flex gap-2 pt-3 mt-4 border-top">
    <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
        {{ $buttonText }}
    </button>
    <a href="{{ route('admin.trust-badges.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px; font-weight: 500;">
        Cancel
    </a>
</div>