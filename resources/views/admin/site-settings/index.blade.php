@extends('admin.layouts.app')

@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="mb-1">Site Settings</h4>
        <p class="text-muted mb-0">
            Manage your landing page branding, commerce and localization options.
        </p>
    </div>

    <form
        action="{{ route('admin.site-settings.update') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @php
            $groupLabels = [
                'general' => 'General Settings',
                'branding' => 'Branding Settings',
                'commerce' => 'Commerce Settings',
                'localization' => 'Localization Settings',
            ];

            $settingLabels = [
                'site_name' => 'Website Name',
                'announcement_enabled' => 'Enable Announcement',
                'announcement_text' => 'Announcement Text',
                'site_logo' => 'Website Logo',
                'site_favicon' => 'Website Favicon',
                'brand_primary_color' => 'Primary Brand Color',
                'brand_secondary_color' => 'Secondary Brand Color',
                'currency_symbol' => 'Currency Symbol',
                'currency_position' => 'Currency Position',
                'packages_enabled' => 'Enable Product Packages',
                'default_locale' => 'Default Language',
                'arabic_enabled' => 'Enable Arabic Language',
            ];
        @endphp

        @foreach (['general', 'branding', 'commerce', 'localization'] as $groupName)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        {{ $groupLabels[$groupName] }}
                    </h5>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">

                        @foreach (($settings->get($groupName) ?? collect()) as $setting)
                            @php
                                $label = $settingLabels[$setting->key]
                                    ?? \Illuminate\Support\Str::headline($setting->key);

                                $fieldName = "settings[{$setting->key}]";
                                $fieldId = "setting_{$setting->key}";
                            @endphp

                            <div class="{{ $setting->type === 'image' ? 'col-12' : 'col-md-6' }}">

                                @if ($setting->type === 'boolean')
                                    <div class="form-check form-switch mt-2">
                                        <input
                                            type="checkbox"
                                            id="{{ $fieldId }}"
                                            name="{{ $fieldName }}"
                                            value="1"
                                            class="form-check-input"
                                            role="switch"
                                            @checked(old("settings.{$setting->key}", $setting->value) == '1')
                                        >

                                        <label class="form-check-label" for="{{ $fieldId }}">
                                            {{ $label }}
                                        </label>
                                    </div>

                                @elseif ($setting->type === 'image')
                                    <label for="{{ $fieldId }}" class="form-label">
                                        {{ $label }}
                                    </label>

                                    @if ($setting->value)
                                        <div class="mb-3">
                                            <img
                                                src="{{ asset('storage/' . $setting->value) }}"
                                                alt="{{ $label }}"
                                                class="img-thumbnail"
                                                style="max-width:200px;max-height:120px;object-fit:contain;"
                                            >
                                        </div>
                                    @endif

                                    <input
                                        type="file"
                                        id="{{ $fieldId }}"
                                        name="images[{{ $setting->key }}]"
                                        class="form-control @error("images.{$setting->key}") is-invalid @enderror"
                                        accept=".jpg,.jpeg,.png,.webp"
                                    >

                                    <small class="text-muted">
                                        JPG, PNG or WebP. Maximum size: 5 MB. Leave empty to keep the current image.
                                    </small>

                                    @error("images.{$setting->key}")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                @elseif ($setting->type === 'color')
                                    <label for="{{ $fieldId }}" class="form-label">
                                        {{ $label }}
                                    </label>

                                    <input
                                        type="color"
                                        id="{{ $fieldId }}"
                                        name="{{ $fieldName }}"
                                        class="form-control form-control-color d-block @error("settings.{$setting->key}") is-invalid @enderror"
                                        value="{{ old("settings.{$setting->key}", $setting->value ?: '#000000') }}"
                                    >

                                    @error("settings.{$setting->key}")
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror

                                @elseif ($setting->key === 'currency_position')
                                    <label for="{{ $fieldId }}" class="form-label">
                                        {{ $label }}
                                    </label>

                                    <select
                                        id="{{ $fieldId }}"
                                        name="{{ $fieldName }}"
                                        class="form-select @error("settings.{$setting->key}") is-invalid @enderror">

                                        <option
                                            value="before"
                                            @selected(old("settings.{$setting->key}", $setting->value) === 'before')>
                                            Before amount (Rs. 100)
                                        </option>

                                        <option
                                            value="after"
                                            @selected(old("settings.{$setting->key}", $setting->value) === 'after')>
                                            After amount (100 Rs.)
                                        </option>
                                    </select>

                                    @error("settings.{$setting->key}")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                @elseif ($setting->key === 'default_locale')
                                    <label for="{{ $fieldId }}" class="form-label">
                                        {{ $label }}
                                    </label>

                                    <select
                                        id="{{ $fieldId }}"
                                        name="{{ $fieldName }}"
                                        class="form-select @error("settings.{$setting->key}") is-invalid @enderror">

                                        <option
                                            value="en"
                                            @selected(old("settings.{$setting->key}", $setting->value) === 'en')>
                                            English
                                        </option>

                                        <option
                                            value="ar"
                                            @selected(old("settings.{$setting->key}", $setting->value) === 'ar')>
                                            Arabic
                                        </option>
                                    </select>

                                    @error("settings.{$setting->key}")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                @elseif ($setting->key === 'announcement_text')
                                    <label for="{{ $fieldId }}" class="form-label">
                                        {{ $label }}
                                    </label>

                                    <textarea
                                        id="{{ $fieldId }}"
                                        name="{{ $fieldName }}"
                                        rows="3"
                                        class="form-control @error("settings.{$setting->key}") is-invalid @enderror"
                                    >{{ old("settings.{$setting->key}", $setting->value) }}</textarea>

                                    @error("settings.{$setting->key}")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                @else
                                    <label for="{{ $fieldId }}" class="form-label">
                                        {{ $label }}
                                    </label>

                                    <input
                                        type="text"
                                        id="{{ $fieldId }}"
                                        name="{{ $fieldName }}"
                                        value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                        class="form-control @error("settings.{$setting->key}") is-invalid @enderror"
                                    >

                                    @error("settings.{$setting->key}")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif

                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        @endforeach

        <div class="d-flex justify-content-end mb-4">
            <button type="submit" class="btn btn-primary px-4">
                Save Settings
            </button>
        </div>

    </form>
</div>
@endsection
