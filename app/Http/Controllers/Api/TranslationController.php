<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use App\Traits\MessageHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TranslationController extends Controller
{
    use MessageHelper;
    /**
     * Get all translations for a specific locale
     */
    public function getTranslations(string $locale): JsonResponse
    {
        $cacheKey = "api_translations_{$locale}";

        if (app()->isLocal()) {
            $translations = Translation::getForLocale($locale);
        } else {
            $translations = Cache::remember($cacheKey, 86400 * 7, function () use ($locale) { // 7 days cache
                return Translation::getForLocale($locale);
            });
        }

        return response()->json([
            'success' => true,
            'locale' => $locale,
            'translations' => $translations
        ])->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
          ->header('Pragma', 'no-cache')
          ->header('Expires', '0');
    }

    /**
     * Get a specific translation
     */
    public function getTranslation(string $locale, string $key): JsonResponse
    {
        $value = Translation::get($locale, $key);

        return response()->json([
            'success' => true,
            'locale' => $locale,
            'key' => $key,
            'value' => $value
        ]);
    }

    /**
     * Update a translation
     */
    public function updateTranslation(Request $request, string $locale, string $key): JsonResponse
    {
        $request->validate([
            'value' => 'required|string',
            'group' => 'nullable|string'
        ]);

        Translation::set($locale, $key, $request->value, $request->group);

        return response()->json([
            'success' => true,
            'message' => $this->getMessageFromLocale($locale, 'translationUpdatedSuccessfully')
        ]);
    }

    /**
     * Clear cache for a locale
     */
    public function clearCache(string $locale): JsonResponse
    {
        Translation::clearCache($locale);
        Cache::forget("api_translations_{$locale}");

        return response()->json([
            'success' => true,
            'message' => $this->getMessageFromLocale($locale, 'cacheClearedSuccessfully')
        ]);
    }
}
