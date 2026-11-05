<?php

namespace App\Support;

use App\Models\Translation;

class LandingTranslator
{
    public static function get(
        string $key,
        string $locale = 'en',
        string $fallback = ''
    ): string {
        static $translations = null;

        if ($translations === null) {
            $translations = Translation::query()
                ->whereIn('locale', ['en', 'ar'])
                ->get()
                ->groupBy('locale')
                ->map(function ($items) {
                    return $items->pluck('value', 'translation_key');
                });
        }

        $translated = $translations[$locale][$key] ?? null;

        if ($translated === null || $translated === '') {
            $translated = $translations['en'][$key] ?? null;
        }

        return $translated !== null && $translated !== ''
            ? (string) $translated
            : $fallback;
    }
}
