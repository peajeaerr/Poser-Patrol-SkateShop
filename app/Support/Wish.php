<?php

namespace App\Support;

class Wish
{
    private static ?array $ids = null;

    public static function ids(): array
    {
        if (self::$ids === null) {
            self::$ids = auth()->check() ? auth()->user()->wishlist()->pluck('products.id')->all() : [];
        }
        return self::$ids;
    }

    public static function has($id): bool
    {
        return in_array($id, self::ids(), true) || in_array((int) $id, self::ids(), true);
    }

    public static function count(): int
    {
        return count(self::ids());
    }
}
