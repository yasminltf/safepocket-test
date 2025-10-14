<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Translation extends Model
{
    use HasFactory;

    protected $fillable = [
        'locale',
        'key',
        'value',
        'metadata',
        'is_active',
        'is_manual'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_manual' => 'boolean',
        'metadata' => 'array',
    ];

    /**
     * Get all translations for a specific locale
     */
    public static function getForLocale(string $locale): array
    {
        $cacheKey = "translations_{$locale}";

        return Cache::remember($cacheKey, 86400 * 7, function () use ($locale) { // 7 days cache
            return static::where('locale', $locale)
                ->where('is_active', true)
                ->pluck('value', 'key')
                ->toArray();
        });
    }

    /**
     * Get a specific translation
     */
    public static function get(string $locale, string $key, ?string $default = null): ?string
    {
        $cacheKey = "translation_{$locale}_{$key}";

        return Cache::remember($cacheKey, 86400 * 7, function () use ($locale, $key, $default) { // 7 days cache
            $translation = static::where('locale', $locale)
                ->where('key', $key)
                ->where('is_active', true)
                ->first();

            return $translation ? $translation->value : $default;
        });
    }

    /**
     * Set a translation
     */
    public static function set(string $locale, string $key, string $value, bool $isManual = false): void
    {
        $translation = static::updateOrCreate(
            ['locale' => $locale, 'key' => $key],
            [
                'value' => $value,
                'is_active' => true,
                'is_manual' => $isManual
            ]
        );

        // Clear cache
        Cache::forget("translations_{$locale}");
        Cache::forget("translation_{$locale}_{$key}");
    }

    /**
     * Clear cache for a locale
     */
    public static function clearCache(string $locale): void
    {
        Cache::forget("translations_{$locale}");

        // Clear individual translation caches for this locale
        $keys = static::where('locale', $locale)->pluck('key');
        foreach ($keys as $key) {
            Cache::forget("translation_{$locale}_{$key}");
        }
    }

    /**
     * Clear all translation caches
     */
    public static function clearAllCache(): void
    {
        $locales = static::distinct()->pluck('locale');
        foreach ($locales as $locale) {
            static::clearCache($locale);
            Cache::forget("api_translations_{$locale}");
        }
    }

    /**
     * Import translations from array
     */
    public static function importFromArray(string $locale, array $translations): void
    {
        foreach ($translations as $key => $value) {
            if (is_array($value)) {
                // Recursively handle nested arrays
                foreach ($value as $nestedKey => $nestedValue) {
                    $fullKey = $key . '.' . $nestedKey;
                    static::set($locale, $fullKey, $nestedValue);
                }
            } else {
                static::set($locale, $key, $value);
            }
        }

        // Clear cache after import
        static::clearCache($locale);
        Cache::forget("api_translations_{$locale}");
    }
}
