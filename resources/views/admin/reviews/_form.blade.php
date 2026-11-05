<div class="row g-4">

    <div class="col-md-6">
        <label for="customer_name" class="form-label fw-semibold text-dark">
            Customer Name *
        </label>
        <input
            type="text"
            id="customer_name"
            name="customer_name"
            class="form-control @error('customer_name') is-invalid @enderror"
            value="{{ old('customer_name', $review->customer_name ?? '') }}"
            maxlength="255"
            required
            placeholder="e.g. John Doe">
        @error('customer_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="city" class="form-label fw-semibold text-dark">City</label>
        <input
            type="text"
            id="city"
            name="city"
            class="form-control @error('city') is-invalid @enderror"
            value="{{ old('city', $review->city ?? '') }}"
            maxlength="255"
            placeholder="e.g. New York">
        @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="rating" class="form-label fw-semibold text-dark">
            Rating *
        </label>
        <select
            id="rating"
            name="rating"
            class="form-select @error('rating') is-invalid @enderror"
            required>
            <option value="">Select rating</option>
            @for($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" @selected(old('rating', $review->rating ?? 5) == $i)>
                    {{ $i }} {{ $i === 1 ? 'Star' : 'Stars' }}
                </option>
            @endfor
        </select>
        @error('rating')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="sort_order" class="form-label fw-semibold text-dark">Display Order *</label>
        <input
            type="number"
            id="sort_order"
            name="sort_order"
            class="form-control @error('sort_order') is-invalid @enderror"
            value="{{ old('sort_order', $review->sort_order ?? 0) }}"
            min="0"
            required>
        @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">Smaller numbers appear first.</small>
    </div>

    <div class="col-12">
        <label for="review_text" class="form-label fw-semibold text-dark">
            Review Text *
        </label>
        <textarea
            id="review_text"
            name="review_text"
            rows="4"
            class="form-control @error('review_text') is-invalid @enderror"
            required
            placeholder="Write the customer's testimonial here...">{{ old('review_text', $review->review_text ?? '') }}</textarea>
        @error('review_text')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        @if(isset($review) && $review->photo_path)
            <div class="mb-3">
                <label class="form-label fw-semibold text-dark d-block">Current Photo</label>
                <img
                    src="{{ asset('storage/' . $review->photo_path) }}"
                    alt="Customer review photo"
                    style="width: 80px; height: 80px; object-fit: cover;"
                    class="rounded border shadow-sm">
                <div class="small text-muted mt-1">
                    Upload a new photo below to replace this one.
                </div>
            </div>
        @endif

        <label for="photo" class="form-label fw-semibold text-dark">
            {{ isset($review) && $review->photo_path ? 'Replace Photo (Optional)' : 'Customer Photo (Optional)' }}
        </label>
        <input
            type="file"
            id="photo"
            name="photo"
            class="form-control @error('photo') is-invalid @enderror"
            accept=".jpg,.jpeg,.png,.webp">
        @error('photo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">JPG, PNG or WEBP; maximum 5 MB.</small>
    </div>

    <div class="col-12 pt-2">
        <div class="form-check form-switch ps-5">
            <input type="hidden" name="is_approved" value="0">
            <input
                type="checkbox"
                role="switch"
                id="is_approved"
                name="is_approved"
                value="1"
                class="form-check-input"
                @checked(old('is_approved', $review->is_approved ?? true))
                style="width: 2.5em; height: 1.25em; margin-left: -2.5em;">
            <label for="is_approved" class="form-check-label fw-medium text-dark ms-2">
                Approve this review
            </label>
        </div>
        <small class="text-muted ms-1">Approved reviews can be displayed publicly on the storefront.</small>
    </div>

</div>

<div class="d-flex gap-2 pt-3 mt-4 border-top">
    <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
        {{ $buttonText }}
    </button>

    <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px; font-weight: 500;">
        Cancel
    </a>
</div>