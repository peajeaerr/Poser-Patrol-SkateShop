<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Str;

/**
 * Simulasi ongkir & estimasi tiba berbasis zona.
 * Asal pengiriman: Jakarta Selatan (lihat config/shipping.php).
 */
class Shipping
{
    public static function cities(): array
    {
        $c = config('shipping.cities', []);
        uasort($c, fn ($a, $b) => strcmp($a['name'], $b['name']));
        return $c;
    }

    public static function city(?string $key): ?array
    {
        return config("shipping.cities.$key");
    }

    /**
     * Petakan nama Provinsi & Kabupaten/Kota Indonesia ke key zona di config/shipping.php
     * sehingga ongkir dan rute transit tetap berjalan untuk seluruh 38 provinsi / 514 kab-kota.
     */
    public static function resolveCityKey(?string $provinceName, ?string $regencyName, ?string $fallbackKey = null): string
    {
        $cities = config('shipping.cities', []);
        if ($fallbackKey && isset($cities[$fallbackKey])) {
            return $fallbackKey;
        }

        $reg  = Str::lower(trim((string) $regencyName));
        $prov = Str::lower(trim((string) $provinceName));

        // Bersihkan awalan administratif ("kabupaten ", "kab. ", "kota administrasi ", "kota ")
        $cleanReg = preg_replace('/^(kabupaten|kab\.?|kota administrasi|kota)\s+/i', '', $reg);
        $cleanReg = trim((string) $cleanReg);

        // 1. Cocokkan langsung ke nama kota di config/shipping.php
        foreach ($cities as $key => $info) {
            $cName = Str::lower($info['name']);
            if ($cleanReg !== '' && ($cName === $cleanReg || str_contains($cName, $cleanReg) || str_contains($cleanReg, $cName))) {
                return $key;
            }
        }

        // 2. Cocokkan berdasarkan provinsi yang sama di config/shipping.php
        $cleanProv = preg_replace('/^provinsi\s+/i', '', $prov);
        $cleanProv = trim((string) $cleanProv);
        foreach ($cities as $key => $info) {
            $pName = Str::lower($info['province']);
            if ($cleanProv !== '' && ($pName === $cleanProv || str_contains($pName, $cleanProv) || str_contains($cleanProv, $pName))) {
                return $key;
            }
        }

        // 3. Pemetaan provinsi pemekaran & seluruh wilayah Indonesia ke kota perwakilan zona
        return match (true) {
            str_contains($cleanProv, 'jakarta') => 'jakarta-selatan',
            str_contains($cleanProv, 'banten') => 'tangerang',
            str_contains($cleanProv, 'jawa barat') => 'bandung',
            str_contains($cleanProv, 'jawa tengah') => 'semarang',
            str_contains($cleanProv, 'yogyakarta') => 'yogyakarta',
            str_contains($cleanProv, 'jawa timur') => 'surabaya',
            str_contains($cleanProv, 'bali') => 'denpasar',
            str_contains($cleanProv, 'aceh') => 'banda-aceh',
            str_contains($cleanProv, 'sumatera utara') => 'medan',
            str_contains($cleanProv, 'sumatera barat') => 'padang',
            str_contains($cleanProv, 'riau') && !str_contains($cleanProv, 'kepulauan') => 'pekanbaru',
            str_contains($cleanProv, 'kepulauan riau') => 'batam',
            str_contains($cleanProv, 'jambi') => 'jambi',
            str_contains($cleanProv, 'bengkulu') => 'palembang',
            str_contains($cleanProv, 'sumatera selatan') => 'palembang',
            str_contains($cleanProv, 'bangka belitung') => 'palembang',
            str_contains($cleanProv, 'lampung') => 'bandar-lampung',
            str_contains($cleanProv, 'kalimantan barat') => 'pontianak',
            str_contains($cleanProv, 'kalimantan tengah') => 'banjarmasin',
            str_contains($cleanProv, 'kalimantan selatan') => 'banjarmasin',
            str_contains($cleanProv, 'kalimantan timur') => 'balikpapan',
            str_contains($cleanProv, 'kalimantan utara') => 'samarinda',
            str_contains($cleanProv, 'sulawesi selatan') => 'makassar',
            str_contains($cleanProv, 'sulawesi barat') => 'makassar',
            str_contains($cleanProv, 'sulawesi tengah') => 'makassar',
            str_contains($cleanProv, 'sulawesi tenggara') => 'makassar',
            str_contains($cleanProv, 'sulawesi utara') => 'manado',
            str_contains($cleanProv, 'gorontalo') => 'manado',
            str_contains($cleanProv, 'nusa tenggara barat') => 'mataram',
            str_contains($cleanProv, 'nusa tenggara timur') => 'kupang',
            str_contains($cleanProv, 'maluku') => 'ambon',
            str_contains($cleanProv, 'papua') => 'jayapura',
            default => 'jakarta-selatan',
        };
    }

    public static function courierKeys(): array
    {
        return array_keys(config('shipping.couriers', []));
    }

    /** [min, max] hari kerja */
    public static function days(string $cityKey, string $courier = 'reguler'): array
    {
        $city = self::city($cityKey);
        if (!$city) {
            return [0, 0];
        }
        $zone = config("shipping.zones.{$city['zone']}");
        $f    = config("shipping.couriers.$courier.day_factor", 1);
        return [max(1, (int) ceil($zone['days'][0] * $f)), max(1, (int) ceil($zone['days'][1] * $f))];
    }

    public static function cost(string $cityKey, int $weightGrams, int $subtotal, string $courier = 'reguler'): int
    {
        $city = self::city($cityKey);
        if (!$city) {
            return 0;
        }
        $zone = config("shipping.zones.{$city['zone']}");
        $kg   = max(1, (int) ceil($weightGrams / 1000));
        $raw  = ($zone['base'] + $zone['per_kg'] * ($kg - 1)) * config("shipping.couriers.$courier.cost_factor", 1);
        $cost = (int) (round($raw / 1000) * 1000);

        $min = (int) config('shipping.free_shipping_min', 0);
        if ($courier === 'reguler' && $min > 0 && $subtotal >= $min) {
            return 0;
        }
        return $cost;
    }

    /** Daftar pemberhentian: toko -> hub -> ... -> kota tujuan */
    public static function route(string $cityKey, ?string $customDestination = null): array
    {
        $city = self::city($cityKey);
        if (!$city) {
            return [];
        }
        $origin = config('shipping.origin');
        $stops  = [$origin['name'] . ' (' . $origin['city'] . ')', $origin['hub']];
        foreach ($city['route'] as $hub) {
            $stops[] = $hub;
        }
        $destLabel = $customDestination ?: $city['name'];
        $stops[] = $destLabel . ' (kurir pengantar)';
        return array_values(array_unique($stops));
    }

    /** Hub yang dapat dipilih admin saat menambah update lokasi */
    public static function hubsFor(string $cityKey, ?string $customDestination = null): array
    {
        $r = self::route($cityKey, $customDestination);
        return array_slice($r, 1);
    }

    public static function options(string $cityKey, int $weightGrams, int $subtotal): array
    {
        $out = [];
        foreach (config('shipping.couriers') as $key => $c) {
            [$min, $max] = self::days($cityKey, $key);
            $out[] = [
                'key'   => $key,
                'label' => $c['label'],
                'cost'  => self::cost($cityKey, $weightGrams, $subtotal, $key),
                'min'   => $min,
                'max'   => $max,
                'eta'   => self::etaText($min, $max),
            ];
        }
        return $out;
    }

    public static function etaText(int $min, int $max, ?Carbon $from = null): string
    {
        $from = $from ?: now();
        $a = self::addBusinessDays($from, $min);
        $b = self::addBusinessDays($from, $max);
        return $a->translatedFormat('d M') . ' - ' . $b->translatedFormat('d M');
    }

    public static function addBusinessDays(Carbon $date, int $days): Carbon
    {
        $d = $date->copy();
        while ($days > 0) {
            $d->addDay();
            if (!$d->isSunday()) {
                $days--;
            }
        }
        return $d;
    }
}
