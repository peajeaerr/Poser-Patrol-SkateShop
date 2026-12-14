<?php

namespace App\Http\Controllers;

class ShopController extends Controller
{
    public function index()
    {
        $shops = config('shops', []);

        // Jika hanya ada satu toko, langsung tampilkan halamannya.
        if (count($shops) === 1) {
            return redirect()->route('shops.show', array_key_first($shops));
        }

        return view('shops.index', compact('shops'));
    }

    public function show(string $slug)
    {
        $shop = config("shops.$slug");
        abort_if(!$shop, 404);

        return view('shops.show', compact('shop', 'slug'));
    }
}
