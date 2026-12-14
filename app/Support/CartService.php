<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Str;

/** Logika tambah-ke-keranjang yang dipakai halaman produk dan Build Your Own. */
class CartService
{
    public static function key($productId, ?string $size): string
    {
        return $productId . '-' . ($size ? Str::slug($size) : 'x');
    }

    /** Pesan error bila tidak bisa ditambahkan, atau null bila aman. */
    public static function check(Product $product, ?string $size, int $qty = 1): ?string
    {
        if ($product->has_sizes && ($size === null || $size === '')) {
            return 'Pilih ukuran terlebih dahulu.';
        }

        $stock = $product->stockFor($product->has_sizes ? $size : null);
        if ($stock <= 0) {
            return 'Stok produk atau ukuran ini habis.';
        }

        $cart    = session()->get('cart', []);
        $key     = self::key($product->id, $product->has_sizes ? $size : null);
        $current = $cart[$key]['quantity'] ?? 0;

        if ($current + $qty > $stock) {
            return 'Jumlah melebihi stok yang tersedia.';
        }

        return null;
    }

    /** Menambahkan item. Mengembalikan pesan error atau null bila berhasil. */
    public static function add(Product $product, ?string $size, int $qty = 1, ?string $part = null): ?string
    {
        $size = $product->has_sizes ? (string) $size : null;

        if ($error = self::check($product, $size, $qty)) {
            return $error;
        }

        $cart    = session()->get('cart', []);
        $key     = self::key($product->id, $size);
        $current = $cart[$key]['quantity'] ?? 0;

        $cart[$key] = [
            'product_id' => $product->id,
            'name'       => $product->name,
            'size'       => $size,
            'quantity'   => $current + $qty,
            'price'      => $product->price,
            'weight'     => $product->weight,
            'image'      => $product->image_url,
            'part'       => $part ?: ($cart[$key]['part'] ?? null),
        ];

        session()->put('cart', $cart);
        return null;
    }
}
