<?php

namespace App\Models;

use App\Support\Shipping;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'label',
        'recipient',
        'phone',
        'city',
        'province_id',
        'province_name',
        'regency_id',
        'regency_name',
        'district_id',
        'district_name',
        'village_id',
        'village_name',
        'address',
        'postal_code',
        'latitude',
        'longitude',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'latitude'   => 'float',
        'longitude'  => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getCityInfoAttribute(): ?array
    {
        return Shipping::city($this->city);
    }

    /** Ringkasan wilayah administratif (Desa/Kelurahan, Kecamatan, Kab/Kota, Provinsi) */
    public function getRegionSummaryAttribute(): string
    {
        $parts = array_filter([
            $this->village_name ? 'Kel./Desa ' . $this->village_name : null,
            $this->district_name ? 'Kec. ' . $this->district_name : null,
            $this->regency_name ?: ($this->city_info['name'] ?? null),
            $this->province_name ?: ($this->city_info['province'] ?? null),
        ]);

        return implode(', ', $parts);
    }

    public function getHasCoordinatesAttribute(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function getMapUrlAttribute(): ?string
    {
        if (!$this->has_coordinates) {
            return null;
        }
        return 'https://www.google.com/maps?q=' . $this->latitude . ',' . $this->longitude;
    }

    /** Teks alamat lengkap untuk disimpan di pesanan */
    public function getFullAddressAttribute(): string
    {
        $parts = [$this->address];
        if ($this->region_summary !== '') {
            $parts[] = $this->region_summary;
        }
        if ($this->postal_code) {
            $parts[] = $this->postal_code;
        }
        return implode(', ', $parts);
    }
}
