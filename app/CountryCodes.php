<?php

namespace App;

enum CountryCodes: int
{
    case EE = 372;

    public static function getFromCode(int $code)
    {
        return array_search($code, self::cases());
    }

    public static function getFromName(string $name)
    {
        return array_search($name, array_column(self::cases(), 'name'));
    }
}
