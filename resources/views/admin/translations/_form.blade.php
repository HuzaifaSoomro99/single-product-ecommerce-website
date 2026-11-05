<div class="row g-4">

    <div class="col-12">
        <label for="locale" class="form-label fw-semibold text-dark">
            Language <span class="text-danger">*</span>
        </label>
        <select name="locale" id="locale"
                class="form-select @error('locale') is-invalid @enderror"
                required>
            <option value="en"
                {{ old('locale', $translation->locale ?? request('locale', 'en')) === 'en' ? 'selected' : '' }}>
                English
            </option>
            <option value="ar"
                {{ old('locale', $translation->locale ?? request('locale', 'en')) === 'ar' ? 'selected' : '' }}>
                Arabic
            </option>
        </select>
        @error('locale')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="translation_key" class="form-label fw-semibold text-dark">
            Translation Key <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            name="translation_key"
            id="translation_key"
            class="form-control @error('translation_key') is-invalid @enderror"
            value="{{ old('translation_key', $translation->translation_key ?? '') }}"
            placeholder="e.g. hero.title"
            maxlength="255"
            required>
        <small class="text-muted">
            Use a consistent key, such as <code>hero.title</code> or <code>order.submit</code>. The same key can exist once per language.
        </small>
        @error('translation_key')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="value" class="form-label fw-semibold text-dark">
            Translation Text <span class="text-danger">*</span>
        </label>
        <textarea
            name="value"
            id="value"
            rows="5"
            class="form-control @error('value') is-invalid @enderror"
            maxlength="10000"
            required
            placeholder="Enter the translated text...">{{ old('value', $translation->value ?? '') }}</textarea>
        <small class="text-muted">
            For Arabic, enter the Arabic text here.
        </small>
        @error('value')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

<div class="d-flex gap-2 pt-3 mt-4 border-top">
    <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">
        {{ $buttonText }}
    </button>
    <a href="{{ route('admin.translations.index') }}"
       class="btn btn-outline-secondary px-4" style="border-radius: 8px; font-weight: 500;">
        Cancel
    </a>
</div>