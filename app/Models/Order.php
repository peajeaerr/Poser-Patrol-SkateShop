<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'payment_method',
        'status',
        'tracking_number',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'payment_proof',
        'proof_uploaded_at',
        'shipping_city',
        'shipping_province',
        'shipping_regency',
        'shipping_district',
        'shipping_village',
        'shipping_postal_code',
        'shipping_lat',
        'shipping_lng',
        'shipping_courier',
        'shipping_cost',
    ];

    protected $casts = [
        'proof_uploaded_at' => 'datetime',
        'shipping_lat'      => 'float',
        'shipping_lng'      => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /** qris | transfer | cod | other */
    public function getPaymentTypeAttribute(): string
    {
        $m = Str::lower((string) $this->payment_method);
        return match (true) {
            str_contains($m, 'qris')     => 'qris',
            str_contains($m, 'transfer') => 'transfer',
            str_contains($m, 'cod')      => 'cod',
            default                      => 'other',
        };
    }

    public function getPaymentLabelAttribute(): string
    {
        return match ($this->payment_type) {
            'qris'     => 'QRIS',
            'transfer' => 'Transfer Bank',
            'cod'      => 'COD',
            default    => (string) $this->payment_method,
        };
    }

    public function getProofUrlAttribute(): ?string
    {
        return $this->payment_proof ? asset('storage/' . $this->payment_proof) : null;
    }

    public function events()
    {
        return $this->hasMany(OrderEvent::class)->latest('id');
    }

    public function addEvent(string $title, ?string $location = null, ?string $note = null): OrderEvent
    {
        return $this->events()->create(compact('title', 'location', 'note'));
    }

    /** Yang harus dibayar pelanggan = subtotal produk + ongkir */
    public function getGrandTotalAttribute(): int
    {
        return (int) $this->total_amount + (int) $this->shipping_cost;
    }

    public function getCityInfoAttribute(): ?array
    {
        return \App\Support\Shipping::city($this->shipping_city);
    }

    public function getDestinationRegionAttribute(): string
    {
        $parts = array_filter([
            $this->shipping_village ? 'Kel./Desa ' . $this->shipping_village : null,
            $this->shipping_district ? 'Kec. ' . $this->shipping_district : null,
            $this->shipping_regency ?: ($this->city_info['name'] ?? null),
            $this->shipping_province ?: ($this->city_info['province'] ?? null),
        ]);
        return implode(', ', $parts);
    }

    public function getHasCoordinatesAttribute(): bool
    {
        return $this->shipping_lat !== null && $this->shipping_lng !== null;
    }

    public function getMapUrlAttribute(): ?string
    {
        if (!$this->has_coordinates) {
            return null;
        }
        return 'https://www.google.com/maps?q=' . $this->shipping_lat . ',' . $this->shipping_lng;
    }

    public function getCourierLabelAttribute(): string
    {
        return config("shipping.courier.{$this->shipping_courier}.label", config("shipping.couriers.{$this->shipping_courier}.label", '-'));
    }

    public function getRouteStopsAttribute(): array
    {
        $dest = $this->shipping_regency ?: ($this->city_info['name'] ?? null);
        return $this->shipping_city ? \App\Support\Shipping::route($this->shipping_city, $dest) : [];
    }

    /** Tanggal tiba (rentang) dihitung sejak paket dikirim, atau sejak pesanan dibuat bila belum dikirim */
    public function getEtaTextAttribute(): ?string
    {
        if (!$this->shipping_city) {
            return null;
        }
        [$min, $max] = \App\Support\Shipping::days($this->shipping_city, $this->shipping_courier ?: 'reguler');
        $from = $this->events->first(fn ($e) => str_contains($e->title, 'diserahkan ke kurir'))?->created_at ?? $this->created_at;
        return \App\Support\Shipping::etaText($min, $max, $from);
    }
}
