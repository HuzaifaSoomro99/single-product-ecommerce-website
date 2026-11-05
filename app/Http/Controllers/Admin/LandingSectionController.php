<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingSection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LandingSectionController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $sections = LandingSection::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('key', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.landing-sections.index',
            compact('sections', 'search')
        );
    }

    public function create()
    {
        return view('admin.landing-sections.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateSection($request);

        $validated['is_enabled'] = $request->boolean('is_enabled');

        LandingSection::create($validated);

        return redirect()
            ->route('admin.landing-sections.index')
            ->with('success', 'Landing section created successfully.');
    }

    public function edit(LandingSection $landing_section)
    {
        return view(
            'admin.landing-sections.edit',
            ['section' => $landing_section]
        );
    }

    public function update(
        Request $request,
        LandingSection $landing_section
    ) {
        $validated = $this->validateSection(
            $request,
            $landing_section->id
        );

        $validated['is_enabled'] = $request->boolean('is_enabled');

        $landing_section->update($validated);

        return redirect()
            ->route('admin.landing-sections.index')
            ->with('success', 'Landing section updated successfully.');
    }

    public function destroy(LandingSection $landing_section)
    {
        $landing_section->delete();

        return redirect()
            ->route('admin.landing-sections.index')
            ->with('success', 'Landing section deleted successfully.');
    }

    private function validateSection(
        Request $request,
        ?int $ignoreId = null
    ): array {
        return $request->validate([
            'key' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9_-]+$/',
                Rule::unique('landing_sections', 'key')->ignore($ignoreId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);
    }
}
