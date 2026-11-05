<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductSpecification;
use Illuminate\Http\Request;

class ProductSpecificationController extends Controller
{
    public function index()
    {
        $specifications = ProductSpecification::orderBy('sort_order')
            ->orderBy('group_name')
            ->orderByDesc('id')
            ->paginate(10);

        return view(
            'admin.specifications.index',
            compact('specifications')
        );
    }

    public function create()
    {
        return view('admin.specifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_name' => ['required', 'string', 'max:255'],
            'specification_name' => ['required', 'string', 'max:255'],
            'specification_value' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        ProductSpecification::create($validated);

        return redirect()
            ->route('admin.specifications.index')
            ->with('success', 'Specification created successfully.');
    }

    public function show(ProductSpecification $specification)
    {
        abort(404);
    }

    public function edit(ProductSpecification $specification)
    {
        return view(
            'admin.specifications.edit',
            compact('specification')
        );
    }

    public function update(
        Request $request,
        ProductSpecification $specification
    ) {
        $validated = $request->validate([
            'group_name' => ['required', 'string', 'max:255'],
            'specification_name' => ['required', 'string', 'max:255'],
            'specification_value' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $specification->update($validated);

        return redirect()
            ->route('admin.specifications.index')
            ->with('success', 'Specification updated successfully.');
    }

    public function destroy(ProductSpecification $specification)
    {
        $specification->delete();

        return redirect()
            ->route('admin.specifications.index')
            ->with('success', 'Specification deleted successfully.');
    }
}
