<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductPackageController extends Controller
{
    public function index()
    {
        $packages = ProductPackage::orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'badge' => ['nullable', 'string', 'max:255'],
            'is_default' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_default'] = $request->boolean('is_default');
        $validated['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use ($validated) {
            if ($validated['is_default']) {
                ProductPackage::query()->update(['is_default' => false]);
            }

            ProductPackage::create($validated);
        });

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package created successfully.');
    }

    public function show(ProductPackage $package)
    {
        abort(404);
    }

    public function edit(ProductPackage $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, ProductPackage $package)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'badge' => ['nullable', 'string', 'max:255'],
            'is_default' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_default'] = $request->boolean('is_default');
        $validated['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use ($validated, $package) {
            if ($validated['is_default']) {
                ProductPackage::query()->update(['is_default' => false]);
            }

            $package->update($validated);
        });

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(ProductPackage $package)
    {
        if ($package->is_default) {
            throw ValidationException::withMessages([
                'package' => 'Default package ko delete karne se pehle kisi doosre package ko default banayein.',
            ]);
        }

        $package->delete();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package deleted successfully.');
    }
}
