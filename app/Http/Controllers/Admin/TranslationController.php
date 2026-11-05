<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TranslationController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->query('locale', 'en');

        if (!in_array($locale, ['en', 'ar'], true)) {
            $locale = 'en';
        }

        $search = trim($request->query('search', ''));

        $translations = Translation::where('locale', $locale)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('translation_key', 'like', "%{$search}%")
                        ->orWhere('value', 'like', "%{$search}%");
                });
            })
            ->orderBy('translation_key')
            ->paginate(15)
            ->withQueryString();

        return view('admin.translations.index', compact(
            'translations',
            'locale',
            'search'
        ));
    }

    public function create()
    {
        return view('admin.translations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'locale' => ['required', Rule::in(['en', 'ar'])],
            'translation_key' => [
                'required',
                'string',
                'max:255',
                Rule::unique('translations', 'translation_key')
                    ->where('locale', $request->input('locale')),
            ],
            'value' => ['required', 'string', 'max:10000'],
        ]);

        Translation::create($validated);

        return redirect()
            ->route('admin.translations.index', [
                'locale' => $validated['locale'],
            ])
            ->with('success', 'Translation created successfully.');
    }

    public function edit(Translation $translation)
    {
        return view('admin.translations.edit', compact('translation'));
    }

    public function update(Request $request, Translation $translation)
    {
        $validated = $request->validate([
            'locale' => ['required', Rule::in(['en', 'ar'])],
            'translation_key' => [
                'required',
                'string',
                'max:255',
                Rule::unique('translations', 'translation_key')
                    ->where('locale', $request->input('locale'))
                    ->ignore($translation->id),
            ],
            'value' => ['required', 'string', 'max:10000'],
        ]);

        $translation->update($validated);

        return redirect()
            ->route('admin.translations.index', [
                'locale' => $validated['locale'],
            ])
            ->with('success', 'Translation updated successfully.');
    }

    public function destroy(Translation $translation)
    {
        $locale = $translation->locale;

        $translation->delete();

        return redirect()
            ->route('admin.translations.index', ['locale' => $locale])
            ->with('success', 'Translation deleted successfully.');
    }
}