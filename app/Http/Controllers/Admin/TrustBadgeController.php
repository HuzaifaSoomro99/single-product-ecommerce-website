<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrustBadge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrustBadgeController extends Controller
{
    public function index()
    {
        $badges = TrustBadge::orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.trust-badges.index', compact('badges'));
    }

    public function create()
    {
        return view('admin.trust-badges.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('trust-badges', 'public');
        }

        unset($validated['image']);

        $validated['is_active'] = $request->boolean('is_active');

        TrustBadge::create($validated);

        return redirect()
            ->route('admin.trust-badges.index')
            ->with('success', 'Trust badge created successfully.');
    }

    public function edit(TrustBadge $trustBadge)
    {
        return view('admin.trust-badges.edit', [
            'badge' => $trustBadge,
        ]);
    }

    public function update(Request $request, TrustBadge $trustBadge)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $newPath = $request->file('image')
                ->store('trust-badges', 'public');

            if (
                $trustBadge->image_path &&
                str_starts_with($trustBadge->image_path, 'trust-badges/')
            ) {
                Storage::disk('public')->delete($trustBadge->image_path);
            }

            $validated['image_path'] = $newPath;
        }

        unset($validated['image']);

        $validated['is_active'] = $request->boolean('is_active');

        $trustBadge->update($validated);

        return redirect()
            ->route('admin.trust-badges.index')
            ->with('success', 'Trust badge updated successfully.');
    }

    public function destroy(TrustBadge $trustBadge)
    {
        if (
            $trustBadge->image_path &&
            str_starts_with($trustBadge->image_path, 'trust-badges/')
        ) {
            Storage::disk('public')->delete($trustBadge->image_path);
        }

        $trustBadge->delete();

        return redirect()
            ->route('admin.trust-badges.index')
            ->with('success', 'Trust badge deleted successfully.');
    }
}
