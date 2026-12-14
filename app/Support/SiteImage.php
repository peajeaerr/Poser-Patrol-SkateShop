<?php

namespace App\Support;

/**
 * Gambar latar situs.
 * Prioritas: file lokal di public/images/site/{key}.(jpg|jpeg|png|webp)
 * Jika tidak ada, pakai foto Unsplash (Unsplash License: gratis untuk komersial).
 */
class SiteImage
{
    private const REMOTE = [
        'hero'    => 'photo-1496611637374-59db5549da77',
        'skate'   => 'photo-1688318421222-1a592eb1fdfb',
        'apparel' => 'photo-1457384689313-5fd46afa3a47',
        'auth'    => 'photo-1457384689313-5fd46afa3a47',
        'shop'    => 'photo-1688318421222-1a592eb1fdfb',
    ];

    public static function url(string $key, int $width = 1800): string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $rel = "images/site/{$key}.{$ext}";
            if (file_exists(public_path($rel))) {
                return asset($rel);
            }
        }

        $id = self::REMOTE[$key] ?? self::REMOTE['hero'];
        return "https://images.unsplash.com/{$id}?auto=format&fit=crop&w={$width}&q=80";
    }
}
