<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $banners = Banner::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.banners.index', compact('banners', 'search'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateBanner($request);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('desktop_image')) {
            $validated['desktop_image'] = $request
                ->file('desktop_image')
                ->store('banners', 'public');
        }

        if ($request->hasFile('mobile_image')) {
            $validated['mobile_image'] = $request
                ->file('mobile_image')
                ->store('banners', 'public');
        }

        Banner::create($validated);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner created successfully.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $this->validateBanner($request);

        $validated['is_active'] = $request->boolean('is_active');

        foreach (['desktop_image', 'mobile_image'] as $field) {
            if ($request->hasFile($field)) {
                $newPath = $request->file($field)->store('banners', 'public');

                if (
                    $banner->{$field}
                    && str_starts_with($banner->{$field}, 'banners/')
                ) {
                    Storage::disk('public')->delete($banner->{$field});
                }

                $validated[$field] = $newPath;
            }
        }

        $banner->update($validated);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner updated successfully.');
    }

    public function destroy(Banner $banner)
    {
        foreach (['desktop_image', 'mobile_image'] as $field) {
            if (
                $banner->{$field}
                && str_starts_with($banner->{$field}, 'banners/')
            ) {
                Storage::disk('public')->delete($banner->{$field});
            }
        }

        $banner->delete();

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner deleted successfully.');
    }

    private function validateBanner(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],

            'desktop_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'mobile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'link_url' => ['nullable', 'url', 'max:2048'],

            'starts_at' => ['nullable', 'date'],
            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],

            'sort_order' => ['required', 'integer', 'min:0'],

            'is_active' => ['nullable', 'boolean'],
        ]);

        if (
            !empty($validated['starts_at'])
            && !empty($validated['ends_at'])
            && strtotime($validated['ends_at']) < strtotime($validated['starts_at'])
        ) {
            throw ValidationException::withMessages([
                'ends_at' => 'The end date must be after or equal to the start date.',
            ]);
        }

        return $validated;
    }
}
