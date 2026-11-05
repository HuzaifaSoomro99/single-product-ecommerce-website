<div class="row g-4">

    <div class="col-12">
        <label for="name" class="form-label fw-semibold text-dark">
            Section Name <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            name="name"
            id="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $section->name ?? '') }}"
            placeholder="Example: Customer Reviews"
            maxlength="255"
            required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="key" class="form-label fw-semibold text-dark">
            Section Key <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            name="key"
            id="key"
            class="form-control @error('key') is-invalid @enderror"
            value="{{ old('key', $section->key ?? '') }}"
            placeholder="Example: customer_reviews"
            pattern="[a-z0-9_-]+"
            maxlength="255"
            required>
        <small class="text-muted">
            Sirf lowercase letters, numbers, underscores (_) aur hyphens (-) use karein. Example: <code>customer_reviews</code>
        </small>
        @error('key')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="sort_order" class="form-label fw-semibold text-dark">
            Display Order <span class="text-danger">*</span>
        </label>
        <input
            type="number"
            name="sort_order"
            id="sort_order"
            class="form-control @error('sort_order') is-invalid @enderror"
            value="{{ old('sort_order', $section->sort_order ?? 0) }}"
            min="0"
            required>
        <small class="text-muted">
            Chhota number section ko list mein pehle dikhayega.
        </small>
        @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 pt-2">
        <div class="form-check form-switch ps-5">
            <input type="hidden" name="is_enabled" value="0">
            <input
                type="checkbox"
                name="is_enabled"
                id="is_enabled"
                class="form-check-input"
                value="1"
                role="switch"
                @checked(old('is_enabled', $section->is_enabled ?? true))
                style="width: 2.5em; height: 1.25em; margin-left: -2.5em;">
            <label for="is_enabled" class="form-check-label fw-medium text-dark ms-2">
                Enable this section on the landing page
            </label>
        </div>
    </div>

</div>

<div class="d-flex gap-2 pt-3 mt-4 border-top">
    <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
        {{ $buttonText }}
    </button>
    <a href="{{ route('admin.landing-sections.index') }}"
       class="btn btn-outline-secondary px-4" style="border-radius: 8px; font-weight: 500;">
        Cancel
    </a>
</div>