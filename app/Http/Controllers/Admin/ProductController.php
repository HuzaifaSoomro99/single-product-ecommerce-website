<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact(
            'products',
            'search'
        ));
    }

    public function create()
    {
        $product = new Product();

        return view('admin.products.create', compact('product'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $validated['slug'] = $this->uniqueSlug(
            $validated['slug'] ?: $validated['name']
        );

        $validated['is_demo'] = $request->boolean('is_demo');
        $validated['is_active'] = $request->boolean('is_active');

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, $product);

        $slugSource = $validated['slug'] ?: $validated['name'];

        $validated['slug'] = $this->uniqueSlug(
            $slugSource,
            $product->id
        );

        $validated['is_demo'] = $request->boolean('is_demo');
        $validated['is_active'] = $request->boolean('is_active');

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($product?->id),
            ],

            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($product?->id),
            ],

            'short_description' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],

            'price' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'old_price' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],

            'stock_status' => [
                'required',
                Rule::in(['in_stock', 'out_of_stock', 'preorder']),
            ],

            'main_image' => ['nullable', 'string', 'max:2048'],
            'video_url' => ['nullable', 'url', 'max:2048'],

            'is_demo' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($source);

        if ($baseSlug === '') {
            $baseSlug = 'product';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
    
public function images(Product $product)
{
    $product->load('images');

    return view('admin.products.images', compact('product'));
}

public function updateMainImage(Request $request, Product $product)
{
    $validated = $request->validate([
        'main_image' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],
    ]);

    $newPath = $request->file('main_image')
        ->store('products/main', 'public');

    $oldPath = $product->main_image;

    $product->update([
        'main_image' => $newPath,
    ]);

    if (
        $oldPath &&
        str_starts_with($oldPath, 'products/main/')
    ) {
        Storage::disk('public')->delete($oldPath);
    }

    return back()->with('success', 'Main product image updated successfully.');
}

public function storeGalleryImages(Request $request, Product $product)
{
    $validated = $request->validate([
        'gallery_images' => ['required', 'array', 'min:1', 'max:10'],
        'gallery_images.*' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],
    ]);

    $nextOrder = (int) $product->images()->max('sort_order') + 1;

    foreach ($validated['gallery_images'] as $file) {
        $path = $file->store('products/gallery', 'public');

        $product->images()->create([
            'image_path' => $path,
            'alt_text' => $product->name,
            'sort_order' => $nextOrder++,
        ]);
    }

    return back()->with('success', 'Gallery images uploaded successfully.');
}

public function destroyGalleryImage(Product $product, ProductImage $image)
{
    // Ensure the image belongs to this product.
    $image = $product->images()->findOrFail($image->id);

    $path = $image->image_path;

    $image->delete();

    if ($path && str_starts_with($path, 'products/gallery/')) {
        Storage::disk('public')->delete($path);
    }

    return back()->with('success', 'Gallery image deleted successfully.');
}

}
