<?php

namespace App\Support;

class Catalog
{
    public static function tree(): array
    {
        return config('catalog.tree', []);
    }

    public static function label(?string $cat): string
    {
        return self::tree()[$cat]['label'] ?? ucfirst((string) $cat);
    }

    public static function subs(?string $cat): array
    {
        return self::tree()[$cat]['children'] ?? [];
    }

    public static function subLabel(?string $cat, ?string $sub): string
    {
        return self::subs($cat)[$sub] ?? ucfirst(str_replace('-', ' ', (string) $sub));
    }

    /** [slug => label] seluruh sub-kategori, untuk <optgroup> */
    public static function categoryKeys(): array
    {
        return array_keys(self::tree());
    }
}
