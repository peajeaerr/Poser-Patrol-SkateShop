<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'brand', 'category', 'subcategory', 'price', 'compare_price',
        'stock', 'sizes', 'weight', 'description', 'image',
    ];

    protected $casts = [
        'sizes' => 'array',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // ---------- harga & label ----------

    public function getOnSaleAttribute(): bool
    {
        return $this->compare_price && $this->compare_price > $this->price;
    }

    public function getDiscountPercentAttribute(): int
    {
        return $this->on_sale ? (int) round((1 - $this->price / $this->compare_price) * 100) : 0;
    }

    public function getIsNewAttribute(): bool
    {
        return $this->created_at && $this->created_at->gt(now()->subDays(30));
    }

    // ---------- ukuran & stok ----------

    public function getHasSizesAttribute(): bool
    {
        return is_array($this->sizes) && count($this->sizes) > 0;
    }

    public function stockFor(?string $size): int
    {
        if (!$this->has_sizes) {
            return (int) $this->stock;
        }
        foreach ($this->sizes as $s) {
            if (($s['size'] ?? null) === $size) {
                return (int) ($s['stock'] ?? 0);
            }
        }
        return 0;
    }

    public function adjustStock(?string $size, int $delta): void
    {
        if ($this->has_sizes) {
            $sizes = $this->sizes;
            foreach ($sizes as $i => $s) {
                if (($s['size'] ?? null) === $size) {
                    $sizes[$i]['stock'] = max(0, (int) $s['stock'] + $delta);
                }
            }
            $this->sizes = $sizes;
            $this->stock = collect($sizes)->sum('stock');
        } else {
            $this->stock = max(0, (int) $this->stock + $delta);
        }
        $this->save();
    }

    /** "S:5, M:10" <-> array */
    public static function parseSizes(?string $text): ?array
    {
        $out = [];
        foreach (preg_split('/[,\n|]+/', (string) $text) as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }
            [$label, $stock] = array_pad(explode(':', $part, 2), 2, '0');
            $out[] = ['size' => trim($label), 'stock' => max(0, (int) trim($stock))];
        }
        return $out ?: null;
    }

    public function getSizesTextAttribute(): string
    {
        return collect($this->sizes ?? [])->map(fn ($s) => $s['size'] . ':' . $s['stock'])->implode(', ');
    }

    // ---------- foto ----------

    public function getImageUrlAttribute(): ?string
    {
        $slug = Str::slug($this->name);
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $rel = "images/products/{$slug}.{$ext}";
            if (file_exists(public_path($rel))) {
                return asset($rel);
            }
        }

        if (!$this->image) {
            return null;
        }

        return Str::startsWith($this->image, ['http://', 'https://'])
            ? $this->image
            : asset('storage/' . $this->image);
    }
}
