<div class="row g-4">

    <div class="col-12">
        <label for="question" class="form-label fw-semibold text-dark">
            Question *
        </label>
        <input
            type="text"
            id="question"
            name="question"
            class="form-control @error('question') is-invalid @enderror"
            value="{{ old('question', $faq->question ?? '') }}"
            maxlength="1000"
            placeholder="e.g. Is Cash on Delivery available?"
            required>
        @error('question')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="answer" class="form-label fw-semibold text-dark">
            Answer *
        </label>
        <textarea
            id="answer"
            name="answer"
            rows="5"
            maxlength="10000"
            class="form-control @error('answer') is-invalid @enderror"
            placeholder="Write a clear answer for the customer..."
            required>{{ old('answer', $faq->answer ?? '') }}</textarea>
        @error('answer')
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
            value="{{ old('sort_order', $faq->sort_order ?? 0) }}"
            min="0"
            required>
        @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">Smaller numbers appear first.</small>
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
                @checked(old('is_active', $faq->is_active ?? true))
                style="width: 2.5em; height: 1.25em; margin-left: -2.5em;">
            <label for="is_active" class="form-check-label fw-medium text-dark ms-2">
                Active — show this FAQ on the landing page
            </label>
        </div>
    </div>

</div>

<div class="d-flex gap-2 pt-3 mt-4 border-top">
    <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
        {{ $buttonText }}
    </button>

    <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px; font-weight: 500;">
        Cancel
    </a>
</div>