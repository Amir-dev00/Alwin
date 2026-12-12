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

    public static function digits(string $text): string
    {
        return self::english() ? strtr($text, array_combine(
            preg_split('//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY),
            [...range(0, 9), ...range(0, 9)]
        )) : $text;
    }

    public static function productName(string $original, string $type, int $number): string
    {
        $windows = [1 => 'Single-action casement window', 'Tilt-and-turn window', 'Three-panel folding window',
            'Four-panel folding window', 'Hopper window', 'Double casement window', 'French window',
            'Parallel-sliding window', 'Single-track, single-sash sliding window', 'Double-sash sliding window', 'French door and window'];
        $screens = [1 => 'Pleated window screen', 'Two-way horizontal folding screen', 'One-way horizontal sliding screen', 'Vertical roller screen'];

        return ($type === 'window_screen' ? $screens : $windows)[$number] ?? $original;
    }

    public static function projectCategory(?string $type): string
    {
        return match ($type) {
            'upvc' => 'uPVC windows',
            'curtain' => 'Curtain walls',
            'balcony' => 'Balcony glazing',
            'glass' => 'Double glazing',
            default => '',
        };
    }

    public static function projectLocation(?string $location): string
    {
        return strtr((string) $location, [
            'شهرک ژاندارمری' => 'Gendarmeri District', 'جلال آل احمد' => 'Jalal Al-e Ahmad',
            'شهرک اندیشه' => 'Andisheh', 'غرب تهران' => 'West Tehran', 'تهران' => 'Tehran',
            'شهریار' => 'Shahriar', 'کرج' => 'Karaj', 'ملارد' => 'Malard',
        ]);
    }

    public static function article(int $id): ?array
    {
        static $english;
        $english ??= json_decode(file_get_contents(base_path('data/articles-en.json')), true);

        return $english[$id] ?? null;
    }
}
