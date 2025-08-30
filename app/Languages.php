<?php

namespace App;

enum Languages: string
{
    case English    = 'en';
    case Estonian   = 'et';
    case Russian    = 'ru';
    case Lithuania  = 'lt';
    case Latvia     = 'lv';

    /**
     * Returns all languages as a single, comma-separated string.
     *
     * @return string
     */
    public static function getAsString(): string
    {
        $cases = self::cases(); // [Language::English, Language::Estonian, Language::Russian]
        $values = array_map(fn($case) => $case->value, $cases); // ex) ['en', 'et', 'ru']

        return implode(',', $values);
    }
}
