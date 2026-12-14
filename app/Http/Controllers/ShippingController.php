<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Shipping;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    /** JSON: opsi kurir, ongkir, estimasi hari, dan rute transit ke kota tujuan */
    public function estimate(Request $request)
    {
        $cityKey  = trim((string) $request->get('city'));
        $province = trim((string) $request->get('province'));
        $regency  = trim((string) $request->get('regency'));

        if ($province !== '' || $regency !== '') {
            $cityKey = Shipping::resolveCityKey($province, $regency, $cityKey ?: null);
        }

        $city = Shipping::city($cityKey);
        if (!$city) {
            return response()->json(['error' => 'Wilayah tujuan tidak ditemukan'], 422);
        }

        if ($request->filled('product_id')) {
            $p        = Product::findOrFail($request->product_id);
            $qty      = max(1, (int) $request->get('qty', 1));
            $weight   = $p->weight * $qty;
            $subtotal = (int) $p->price * $qty;
        } else {
            $cart     = session()->get('cart', []);
            $weight   = 0;
            $subtotal = 0;
            foreach ($cart as $item) {
                $weight   += ($item['weight'] ?? 500) * $item['quantity'];
                $subtotal += $item['price'] * $item['quantity'];
            }
        }

        $origin    = config('shipping.origin');
        $destLabel = $regency !== '' ? $regency : $city['name'];

        return response()->json([
            'origin'   => $origin['label'],
            'city_key' => $cityKey,
            'city'     => $destLabel,
            'province' => $province !== '' ? $province : $city['province'],
            'zone'     => config("shipping.zones.{$city['zone']}.name"),
            'weight'   => (int) $weight,
            'subtotal' => (int) $subtotal,
            'free_min' => (int) config('shipping.free_shipping_min'),
            'route'    => Shipping::route($cityKey, $destLabel),
            'options'  => Shipping::options($cityKey, (int) $weight, (int) $subtotal),
        ]);
    }
}
