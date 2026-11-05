<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    private function defaultSettings(): array
    {
        return [
            [
                'key' => 'site_name',
                'value' => 'Electronics Store',
                'type' => 'text',
                'group' => 'general',
            ],
            [
                'key' => 'announcement_enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'general',
            ],
            [
                'key' => 'announcement_text',
                'value' => '',
                'type' => 'text',
                'group' => 'general',
            ],
            [
                'key' => 'site_logo',
                'value' => null,
                'type' => 'image',
                'group' => 'branding',
            ],
            [
                'key' => 'site_favicon',
                'value' => null,
                'type' => 'image',
                'group' => 'branding',
            ],
            [
                'key' => 'brand_primary_color',
                'value' => '#0d6efd',
                'type' => 'color',
                'group' => 'branding',
            ],
            [
                'key' => 'brand_secondary_color',
                'value' => '#212529',
                'type' => 'color',
                'group' => 'branding',
            ],
            [
                'key' => 'currency_symbol',
                'value' => 'Rs.',
                'type' => 'text',
                'group' => 'commerce',
            ],
            [
                'key' => 'currency_position',
                'value' => 'before',
                'type' => 'text',
                'group' => 'commerce',
            ],
            [
                'key' => 'packages_enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'commerce',
            ],
            [
                'key' => 'default_locale',
                'value' => 'en',
                'type' => 'text',
                'group' => 'localization',
            ],
            [
                'key' => 'arabic_enabled',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'localization',
            ],
        ];
    }

    public function index()
    {
        $settings = SiteSetting::orderBy('group')
            ->orderBy('id')
            ->get()
            ->keyBy('key');

        // Empty table ho to form ke liye default fields dikhayein.
        $settings = collect($this->defaultSettings())
            ->map(function ($default) use ($settings) {
                return $settings->get($default['key'])
                    ?? (object) array_merge($default, [
                        'id' => null,
                    ]);
            })
            ->groupBy('group');

        return view('admin.site-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $definitions = collect($this->defaultSettings())
            ->keyBy('key');

        $rules = [];

        foreach ($definitions as $key => $definition) {
            if ($definition['type'] === 'image') {
                $rules["images.{$key}"] =
                    'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';

                continue;
            }

            if ($definition['type'] === 'boolean') {
                $rules["settings.{$key}"] = 'nullable|boolean';
            } elseif ($definition['type'] === 'color') {
                $rules["settings.{$key}"] = [
                    'nullable',
                    'regex:/^#[0-9A-Fa-f]{6}$/',
                ];
            } else {
                $rules["settings.{$key}"] = 'nullable|string|max:5000';
            }
        }

        $request->validate($rules);

        foreach ($definitions as $key => $definition) {
            $setting = SiteSetting::firstOrNew([
                'key' => $key,
            ]);

            // New record ke liye group aur type set karein.
            if (!$setting->exists) {
                $setting->group = $definition['group'];
                $setting->type = $definition['type'];
                $setting->is_public = true;
                $setting->value = $definition['value'];
            }

            if ($definition['type'] === 'image') {
                $image = $request->file("images.{$key}");

                if ($image) {
                    $newPath = $image->store('site-settings', 'public');

                    if (
                        $setting->value &&
                        str_starts_with($setting->value, 'site-settings/')
                    ) {
                        Storage::disk('public')->delete($setting->value);
                    }

                    $setting->value = $newPath;
                }
            } elseif ($definition['type'] === 'boolean') {
                $setting->value = $request->boolean("settings.{$key}")
                    ? '1'
                    : '0';
            } else {
                $submitted = $request->input("settings.{$key}");

                if ($request->has("settings.{$key}")) {
                    $setting->value = $submitted;
                }
            }

            $setting->save();
        }

        return redirect()
            ->route('admin.site-settings.index')
            ->with('success', 'Site settings saved successfully.');
    }
}
