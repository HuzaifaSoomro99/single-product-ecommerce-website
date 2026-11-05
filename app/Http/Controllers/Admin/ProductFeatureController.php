<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductFeatureController extends Controller
{
    public function index()
    {
        $features = ProductFeature::orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.features.index', compact('features'));
    }

    public function create()
    {
        return view('admin.features.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'icon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('icon')) {
            $validated['icon'] = $request->file('icon')
                ->store('features/icons', 'public');
        }

        ProductFeature::create($validated);

        return redirect()
            ->route('admin.features.index')
            ->with('success', 'Feature created successfully.');
    }

    public function show(ProductFeature $feature)
    {
        abort(404);
    }

    public function edit(ProductFeature $feature)
    {
        return view('admin.features.edit', compact('feature'));
    }

    public function update(Request $request, ProductFeature $feature)
    {
        $validated = $request->validate([
            'icon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('icon')) {
            $newPath = $request->file('icon')
                ->store('features/icons', 'public');

            if ($feature->icon) {
                Storage::disk('public')->delete($feature->icon);
            }

            $validated['icon'] = $newPath;
        } else {
            unset($validated['icon']);
        }

        $feature->update($validated);

        return redirect()
            ->route('admin.features.index')
            ->with('success', 'Feature updated successfully.');
    }

    public function destroy(ProductFeature $feature)
    {
        if ($feature->icon) {
            Storage::disk('public')->delete($feature->icon);
        }

        $feature->delete();

        return redirect()
            ->route('admin.features.index')
            ->with('success', 'Feature deleted successfully.');
    }
}
