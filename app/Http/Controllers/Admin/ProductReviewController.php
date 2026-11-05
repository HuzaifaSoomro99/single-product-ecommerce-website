<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductReviewController extends Controller
{
    public function index()
    {
        $reviews = ProductReview::orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function create()
    {
        return view('admin.reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_approved' => 'nullable|boolean',
            'sort_order' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')
                ->store('reviews', 'public');
        }

        unset($validated['photo']);

        $validated['is_approved'] = $request->boolean('is_approved');

        ProductReview::create($validated);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review created successfully.');
    }

    public function edit(ProductReview $review)
    {
        return view('admin.reviews.edit', compact('review'));
    }

    public function update(Request $request, ProductReview $review)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_approved' => 'nullable|boolean',
            'sort_order' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $newPath = $request->file('photo')
                ->store('reviews', 'public');

            if (
                $review->photo_path &&
                str_starts_with($review->photo_path, 'reviews/')
            ) {
                Storage::disk('public')->delete($review->photo_path);
            }

            $validated['photo_path'] = $newPath;
        }

        unset($validated['photo']);

        $validated['is_approved'] = $request->boolean('is_approved');

        $review->update($validated);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review updated successfully.');
    }

    public function destroy(ProductReview $review)
    {
        if (
            $review->photo_path &&
            str_starts_with($review->photo_path, 'reviews/')
        ) {
            Storage::disk('public')->delete($review->photo_path);
        }

        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review deleted successfully.');
    }
}
