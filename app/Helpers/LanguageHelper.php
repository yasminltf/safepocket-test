<?php

namespace App\Helpers;

use App\Models\Language;

class LanguageHelper
{
    public static function getAllAsString(): string
    {
        $keys = self::getAllLocals();
        return implode(',', $keys);
    }

    public static function getAllLocals(): array
    {
        $languages = Language::all('key');
        return $languages->map(fn($item) => $item->key)->toArray();
    }
}
