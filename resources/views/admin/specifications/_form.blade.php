<div class="mb-3">
    <label for="group_name" class="form-label fw-semibold text-dark">Group Name *</label>
    <input type="text" id="group_name" name="group_name"
           class="form-control @error('group_name') is-invalid @enderror"
           value="{{ old('group_name', $specification->group_name ?? 'General') }}" maxlength="255" required
           placeholder="Example: Dimensions">
    @error('group_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="specification_name" class="form-label fw-semibold text-dark">Specification Name *</label>
    <input type="text" id="specification_name" name="specification_name"
           class="form-control @error('specification_name') is-invalid @enderror"
           value="{{ old('specification_name', $specification->specification_name ?? '') }}" maxlength="255" required
           placeholder="Example: Battery Capacity">
    @error('specification_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="specification_value" class="form-label fw-semibold text-dark">Value *</label>
    <textarea id="specification_value" name="specification_value" rows="3"
              class="form-control @error('specification_value') is-invalid @enderror"
              placeholder="Example: 5000mAh Lithium-ion" required>{{ old('specification_value', $specification->specification_value ?? '') }}</textarea>
    @error('specification_value')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="sort_order" class="form-label fw-semibold text-dark">Display Order *</label>
    <input type="number" id="sort_order" name="sort_order"
           class="form-control @error('sort_order') is-invalid @enderror"
           value="{{ old('sort_order', $specification->sort_order ?? 0) }}" min="0" required>
    @error('sort_order')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-check form-switch ps-5 mb-4">
    <input type="hidden" name="is_active" value="0">
    <input class="form-check-input" type="checkbox" role="switch" id="is_active"
           name="is_active" value="1"
           @checked(old('is_active', $specification->is_active ?? true))
           style="width: 2.5em; height: 1.25em; margin-left: -2.5em;">
    <label class="form-check-label fw-medium text-dark ms-2" for="is_active">Active Specification</label>
</div>

<div class="d-flex gap-2 pt-3 border-top">
    <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 500;">{{ $buttonText }}</button>
    <a href="{{ route('admin.specifications.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px; font-weight: 500;">
        Cancel
    </a>
</div>