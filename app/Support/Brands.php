<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Brands
{
    public static function description(?string $sub): ?string
    {
        return $sub ? config("brands.descriptions.$sub") : null;
    }

    public static function logo(string $name): ?string
    {
        $slug = Str::slug($name);
        foreach (['png', 'svg', 'webp', 'jpg', 'jpeg'] as $ext) {
            $rel = "images/brands/{$slug}.{$ext}";
            if (file_exists(public_path($rel))) {
                return asset($rel);
            }
        }
        return null;
    }

    /** Semua nama brand yang dikonfigurasi (unik, urut kemunculan) */
    public static function configured(?string $sub = null, ?string $cat = null): array
    {
        if ($sub) {
            return config("brands.subs.$sub", []);
        }

        $names = [];
        $subs = $cat ? array_keys(Catalog::subs($cat)) : array_keys(config('brands.subs', []));
        foreach ($subs as $s) {
            foreach (config("brands.subs.$s", []) as $n) {
                $names[] = $n;
            }
        }
        return array_values(array_unique($names));
    }

    /**
     * Tile brand untuk halaman kategori / sub-kategori.
     * Urutan: brand dari config, lalu brand lain yang ada di database untuk kategori tsb.
     */
    public static function tiles(?string $cat, ?string $sub, int $limit = 24): Collection
    {
        $counts = Product::query()
            ->when($cat, fn ($q) => $q->where('category', $cat))
            ->when($sub, fn ($q) => $q->where('subcategory', $sub))
            ->whereNotNull('brand')
            ->select('brand', DB::raw('count(*) as c'))
            ->groupBy('brand')
            ->pluck('c', 'brand');

        $byLower = [];
        foreach ($counts as $b => $c) {
            $byLower[mb_strtolower($b)] = ['name' => $b, 'count' => (int) $c];
        }

        $out = [];
        foreach (self::configured($sub, $cat) as $name) {
            $key = mb_strtolower($name);
            $out[$key] = ['name' => $name, 'count' => $byLower[$key]['count'] ?? 0];
        }
        foreach ($byLower as $key => $row) {
            if (!isset($out[$key])) {
                $out[$key] = $row;
            }
        }

        return collect($out)
            ->take($limit)
            ->map(fn ($r) => $r + ['slug' => Str::slug($r['name']), 'logo' => self::logo($r['name'])])
            ->values();
    }
}
