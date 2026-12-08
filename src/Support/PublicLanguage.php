<?php

namespace App\Support;

final class PublicLanguage
{
    public static function current(): string
    {
        return request()->hasSession() && request()->session()->get('public_language') === 'en' ? 'en' : 'fa';
    }

    public static function english(): bool
    {
        return self::current() === 'en';
    }

    public static function text(string $persian, string $english): string
    {
        return self::english() ? $english : $persian;
    }
}
