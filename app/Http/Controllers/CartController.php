<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\CartService;
use App\Support\Shipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    private function cartKey($productId, ?string $size): string
    {
        return $productId . '-' . ($size ? Str::slug($size) : 'x');
    }

    /** Tambah item ke keranjang. Mengembalikan pesan error, atau null bila berhasil. */
    private function tryAdd(Request $request, $id): ?string
    {
        $product = Product::findOrFail($id);
        $size = $product->has_sizes ? (string) $request->input('size') : null;

        return CartService::add($product, $size, max(1, (int) $request->input('qty', 1)));
    }

    public function addToCart(Request $request, $id)
    {
        $error = $this->tryAdd($request, $id);

        return $error
            ? redirect()->back()->with('error', $error)
            : redirect()->back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request)
    {
        $cart = session()->get('cart', []);
        $key = $request->key;

        if ($key && isset($cart[$key])) {
            $product = Product::find($cart[$key]['product_id'] ?? 0);
            $qty = max(1, (int) $request->quantity);
            if ($product) {
                $qty = min($qty, max(1, $product->stockFor($cart[$key]['size'] ?? null)));
            }
            $cart[$key]['quantity'] = $qty;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Keranjang diperbarui.');
        }

        return redirect()->back();
    }

    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart', []);
        unset($cart[$request->key]);
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function buyNow(Request $request, $id)
    {
        $error = $this->tryAdd($request, $id);

        return $error
            ? redirect()->back()->with('error', $error)
            : redirect()->route('cart.index');
    }

    // ---------------------------------------------------------- Checkout
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Keranjang Anda kosong.');
        }

        $cities    = Shipping::cities();
        $weight    = collect($cart)->sum(fn ($i) => ($i['weight'] ?? 500) * $i['quantity']);
        $addresses = Auth::user()->addresses()->get();

        return view('cart.checkout', compact('cart', 'cities', 'weight', 'addresses'));
    }

    public function processCheckout(Request $request)
    {
        // Alamat tersimpan: isi data pengiriman dari buku alamat
        $addressId = $request->input('address_id');
        $saved = null;
        if ($addressId && $addressId !== 'new') {
            $saved = Address::where('user_id', Auth::id())->find($addressId);
            if (!$saved) {
                return back()->withInput()->with('error', 'Alamat tidak ditemukan. Pilih alamat lain.');
            }
            $resolvedCity = Shipping::resolveCityKey($saved->province_name, $saved->regency_name, $saved->city);
            $request->merge([
                'shipping_name'        => $saved->recipient,
                'shipping_phone'       => $saved->phone,
                'shipping_address'     => $saved->full_address,
                'shipping_city'        => $resolvedCity,
                'shipping_province'    => $saved->province_name ?: ($saved->city_info['province'] ?? null),
                'shipping_regency'     => $saved->regency_name ?: ($saved->city_info['name'] ?? null),
                'shipping_district'    => $saved->district_name,
                'shipping_village'     => $saved->village_name,
                'shipping_postal_code' => $saved->postal_code,
                'shipping_lat'         => $saved->latitude,
                'shipping_lng'         => $saved->longitude,
            ]);
        } else {
            // Alamat baru dari form wilayah + peta
            $resolvedCity = Shipping::resolveCityKey(
                $request->input('province_name'),
                $request->input('regency_name'),
                $request->input('shipping_city')
            );
            $request->merge([
                'shipping_city'        => $resolvedCity,
                'shipping_province'    => $request->input('province_name'),
                'shipping_regency'     => $request->input('regency_name'),
                'shipping_district'    => $request->input('district_name'),
                'shipping_village'     => $request->input('village_name'),
                'shipping_postal_code' => $request->input('postal_code'),
                'shipping_lat'         => $request->input('latitude'),
                'shipping_lng'         => $request->input('longitude'),
            ]);
        }

        $rules = [
            'shipping_name'        => 'required|string|max:255',
            'shipping_phone'       => 'required|string|max:20',
            'shipping_address'     => 'required|string|min:6|max:500',
            'shipping_city'        => 'required|in:' . implode(',', array_keys(config('shipping.cities'))),
            'shipping_courier'     => 'required|in:' . implode(',', Shipping::courierKeys()),
            'payment_method'       => 'required|in:' . implode(',', array_keys(config('payment.methods'))),
            'shipping_postal_code' => 'nullable|digits:5',
            'shipping_lat'         => 'nullable|numeric|between:-90,90',
            'shipping_lng'         => 'nullable|numeric|between:-180,180',
        ];

        if (!$saved) {
            $rules['province_id']   = 'required|string|max:10';
            $rules['province_name'] = 'required|string|max:100';
            $rules['regency_id']    = 'required|string|max:10';
            $rules['regency_name']  = 'required|string|max:100';
            $rules['district_id']   = 'required|string|max:15';
            $rules['district_name'] = 'required|string|max:100';
            $rules['village_id']    = 'required|string|max:20';
            $rules['village_name']  = 'required|string|max:100';
        }

        $request->validate($rules, [
            'province_id.required'   => 'Pilih provinsi tujuan.',
            'regency_id.required'    => 'Pilih kabupaten / kota tujuan.',
            'district_id.required'   => 'Pilih kecamatan tujuan.',
            'village_id.required'    => 'Pilih desa / kelurahan tujuan.',
            'shipping_city.required' => 'Pilih wilayah tujuan.',
            'shipping_courier.required' => 'Pilih layanan pengiriman.',
            'shipping_postal_code.digits' => 'Kode pos harus 5 angka.',
        ]);

        $fullShippingAddress = $request->shipping_address;
        if (!$saved) {
            $regionText = implode(', ', array_filter([
                $request->village_name ? 'Kel./Desa ' . $request->village_name : null,
                $request->district_name ? 'Kec. ' . $request->district_name : null,
                $request->regency_name,
                $request->province_name,
                $request->postal_code,
            ]));
            if ($regionText !== '') {
                $fullShippingAddress = trim($request->shipping_address) . ', ' . $regionText;
            }
        }

        // Simpan alamat baru ke buku alamat bila dicentang
        if (!$saved && $request->boolean('save_address') && Auth::user()->addresses()->count() < 10) {
            $isFirst = !Auth::user()->addresses()->exists();
            Address::create([
                'user_id'       => Auth::id(),
                'label'         => $request->input('address_label', 'Rumah'),
                'recipient'     => $request->shipping_name,
                'phone'         => $request->shipping_phone,
                'city'          => $request->shipping_city,
                'province_id'   => $request->province_id,
                'province_name' => $request->province_name,
                'regency_id'    => $request->regency_id,
                'regency_name'  => $request->regency_name,
                'district_id'   => $request->district_id,
                'district_name' => $request->district_name,
                'village_id'    => $request->village_id,
                'village_name'  => $request->village_name,
                'address'       => $request->shipping_address,
                'postal_code'   => $request->postal_code ?: null,
                'latitude'      => $request->filled('latitude') ? (float) $request->latitude : null,
                'longitude'     => $request->filled('longitude') ? (float) $request->longitude : null,
                'is_default'    => $isFirst,
            ]);
        }

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Keranjang Anda kosong.');
        }

        // Validasi stok + hitung berat dari data produk terkini
        $weight = 0;
        $subtotal = 0;
        foreach ($cart as $item) {
            $product = Product::find($item['product_id'] ?? 0);
            $size = $item['size'] ?? null;
            if (!$product || $product->stockFor($size) < $item['quantity']) {
                return redirect()->route('cart.index')
                    ->with('error', 'Stok "' . $item['name'] . '"' . ($size ? " ({$size})" : '') . ' tidak mencukupi. Silakan perbarui keranjang.');
            }
            $weight   += $product->weight * $item['quantity'];
            $subtotal += $product->price * $item['quantity'];
        }

        $shippingCost = Shipping::cost($request->shipping_city, (int) $weight, (int) $subtotal, $request->shipping_courier);

        $order = DB::transaction(function () use ($request, $cart, $subtotal, $shippingCost, $fullShippingAddress) {
            $order = Order::create([
                'user_id'              => Auth::id(),
                'order_number'         => 'POSER-' . strtoupper(Str::random(8)),
                'total_amount'         => $subtotal,
                'shipping_cost'        => $shippingCost,
                'status'               => 'pending',
                'shipping_name'        => $request->shipping_name,
                'shipping_phone'       => $request->shipping_phone,
                'shipping_address'     => $fullShippingAddress,
                'shipping_city'        => $request->shipping_city,
                'shipping_province'    => $request->shipping_province,
                'shipping_regency'     => $request->shipping_regency,
                'shipping_district'    => $request->shipping_district,
                'shipping_village'     => $request->shipping_village,
                'shipping_postal_code' => $request->shipping_postal_code ?: null,
                'shipping_lat'         => $request->filled('shipping_lat') ? (float) $request->shipping_lat : null,
                'shipping_lng'         => $request->filled('shipping_lng') ? (float) $request->shipping_lng : null,
                'shipping_courier'     => $request->shipping_courier,
                'payment_method'       => $request->payment_method,
            ]);

            foreach ($cart as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);
                $size = $item['size'] ?? null;

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'price'      => $product->price,
                    'size'       => $size,
                ]);
                $product->adjustStock($size, -$item['quantity']);
            }

            $order->addEvent('Pesanan dibuat', config('shipping.origin.city'), 'Menunggu pembayaran dari pembeli.');

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    // ---------------------------------------------------------- Pesanan customer
    public function myOrders()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Order::with(['items.product', 'events'])->where('user_id', Auth::id())->findOrFail($id);

        $qrisFile   = config('payment.qris_file');
        $qrisIsDemo = !file_exists(public_path($qrisFile));
        $qrisUrl    = asset($qrisIsDemo ? config('payment.qris_demo') : $qrisFile);

        return view('orders.show', compact('order', 'qrisUrl', 'qrisIsDemo'));
    }

    public function uploadProof(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if ($order->status !== 'pending' || $order->payment_type === 'cod') {
            return redirect()->route('orders.show', $order->id)->with('error', 'Bukti pembayaran tidak dapat diunggah untuk pesanan ini.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'payment_proof.required' => 'Pilih foto bukti pembayaran terlebih dahulu.',
            'payment_proof.image'    => 'File harus berupa gambar.',
            'payment_proof.max'      => 'Ukuran gambar maksimal 4 MB.',
        ]);

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');
        $order->update(['payment_proof' => $path, 'proof_uploaded_at' => now()]);
        $order->addEvent('Bukti pembayaran diunggah', null, 'Menunggu verifikasi admin.');

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Bukti pembayaran terkirim. Admin akan memverifikasi pembayaran Anda.');
    }

    /** Pembeli membatalkan pesanan selama belum diproses */
    public function cancelOrder($id)
    {
        $order = Order::with('items')->where('user_id', Auth::id())->findOrFail($id);

        if ($order->status !== 'pending') {
            return redirect()->route('orders.show', $order->id)->with('error', 'Pesanan yang sudah diproses tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $item->product?->adjustStock($item->size, $item->quantity);
            }
            $order->update(['status' => 'dibatalkan']);
            $order->addEvent('Pesanan dibatalkan oleh pembeli');
        });

        return redirect()->route('orders.show', $order->id)->with('success', 'Pesanan dibatalkan.');
    }
}
