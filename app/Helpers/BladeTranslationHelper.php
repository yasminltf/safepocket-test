<?php

namespace App\Helpers;

use App\Models\Translation;
use Illuminate\Support\Facades\App;

class BladeTranslationHelper
{
    /**
     * Get a translation for the current locale or a specific locale
     */
    public static function trans(string $key, array $replace = [], ?string $locale = null): string
    {
        $locale = $locale ?? App::getLocale();
        
        // Try to get translation from database
        $translation = Translation::get($locale, $key);
        
        if ($translation) {
            // Replace placeholders if any
            if (!empty($replace)) {
                foreach ($replace as $search => $value) {
                    $translation = str_replace(':' . $search, $value, $translation);
                }
            }
            return $translation;
        }
        
        // Fallback to English if not found
        if ($locale !== 'en') {
            $translation = Translation::get('en', $key);
            if ($translation) {
                if (!empty($replace)) {
                    foreach ($replace as $search => $value) {
                        $translation = str_replace(':' . $search, $value, $translation);
                    }
                }
                return $translation;
            }
        }
        
        // Return the key if no translation found
        return $key;
    }
    
    /**
     * Get a translation with a default value
     */
    public static function transWithDefault(string $key, string $default, array $replace = [], ?string $locale = null): string
    {
        $translation = self::trans($key, $replace, $locale);
        
        // If translation is the same as key (meaning not found), return default
        if ($translation === $key) {
            $translation = $default;
            if (!empty($replace)) {
                foreach ($replace as $search => $value) {
                    $translation = str_replace(':' . $search, $value, $translation);
                }
            }
        }
        
        return $translation;
    }
    
    /**
     * Check if a translation exists
     */
    public static function hasTranslation(string $key, ?string $locale = null): bool
    {
        $locale = $locale ?? App::getLocale();
        return Translation::get($locale, $key) !== null;
    }
}
