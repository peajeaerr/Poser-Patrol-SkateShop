<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        \$cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(\$id)
    {
        $product = Product::findOrFail($id);

        if (\$product->stock <= 0) {
            return redirect()->back()->with('error', 'Stok produk ini sedang habis!');
        }

        \$cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if (\$cart[$id]['quantity'] + 1 >$product->stock) {
                return redirect()->back()->with('error', 'Jumlah melebihi stok yang tersedia!');
            }
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name"     => \$product->name,
                "brand"    => \$product->brand,
                "quantity" => 1,
                "price"    => \$product->price,
                "image"    => \$product->image
            ];
        }

        session()->put('cart', \$cart);
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function buyNow(\$id)
    {
        $product = Product::findOrFail($id);

        if (\$product->stock <= 0) {
            return redirect()->back()->with('error', 'Stok produk ini sedang habis!');
        }

        \$cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            $cart[$id] = [
                "name"     => \$product->name,
                "brand"    => \$product->brand,
                "quantity" => 1,
                "price"    => \$product->price,
                "image"    => \$product->image
            ];
            session()->put('cart', \$cart);
        }

        return redirect()->route('checkout');
    }

    public function update(Request \$request)
    {
        if ($request->id &&$request->quantity) {
            $product = Product::find($request->id);

            if (\$product && $request->quantity >$product->stock) {
                return redirect()->back()->with('error', 'Jumlah melebihi stok yang tersedia!');
            }

            $cart = session()->get('cart');$cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', \$cart);

            return redirect()->back()->with('success', 'Keranjang berhasil diperbarui!');
        }
    }

    public function remove(Request \$request)
    {
        if ($request->id) {$cart = session()->get('cart');
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', \$cart);
            }
            return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
        }
    }

    public function checkout()
    {
        \$cart = session()->get('cart', []);
        if (empty(\$cart)) {
            return redirect()->route('products.index')->with('error', 'Keranjang belanjaan Anda kosong.');
        }

        return view('cart.checkout', compact('cart'));
    }

    public function processCheckout(Request \$request)
    {
        \$request->validate([
            'shipping_name'    => 'required|string|max:255',
            'shipping_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method'   => 'required|string',
        ]);

        \$cart = session()->get('cart', []);
        if (empty(\$cart)) {
            return redirect()->route('products.index')->with('error', 'Keranjang belanjaan Anda kosong.');
        }

        DB::beginTransaction();
        try {
            \$totalAmount = 0;
            foreach (\$cart as $id =>$details) {
                $product = Product::findOrFail($id);
                if ($product->stock <$details['quantity']) {
                    DB::rollBack();
                    return redirect()->route('cart.index')->with('error', 'Stok untuk ' . \$product->name . ' tidak mencukupi.');
                }
                \$totalAmount += $details['price'] *$details['quantity'];
            }

            \$order = Order::create([
                'user_id'          => Auth::id(),
                'order_number'     => 'PSR-' . strtoupper(Str::random(8)),
                'total_amount'     => \$totalAmount,
                'payment_method'   => \$request->payment_method,
                'status'           => 'diproses',
                'shipping_name'    => \$request->shipping_name,
                'shipping_phone'   => \$request->shipping_phone,
                'shipping_address' => \$request->shipping_address,
            ]);

            foreach (\$cart as $id =>$details) {
                OrderItem::create([
                    'order_id'   => \$order->id,
                    'product_id' => \$id,
                    'quantity'   => \$details['quantity'],
                    'price'      => \$details['price'],
                ]);

                $product = Product::findOrFail($id);
                $product->decrement('stock',$details['quantity']);
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat dengan Nomor Transaksi: ' . \$order->order_number);
        } catch (\Exception \$e) {
            DB::rollBack();
            return redirect()->route('cart.index')->with('error', 'Terjadi kesalahan transaksi: ' . \$e->getMessage());
        }
    }

    public function myOrders()
    {
        \$orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }
}