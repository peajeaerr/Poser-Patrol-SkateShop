<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Build Your Own: rakit skateboard lengkap, lalu semua bagian masuk keranjang sekaligus. */
class BuilderController extends Controller
{
    /** part => [label, sub-kategori, wajib] */
    public const PARTS = [
        'deck'     => ['label' => 'Deck',     'sub' => 'decks',    'required' => true],
        'trucks'   => ['label' => 'Trucks',   'sub' => 'trucks',   'required' => true],
        'wheels'   => ['label' => 'Wheels',   'sub' => 'wheels',   'required' => true],
        'bearings' => ['label' => 'Bearings', 'sub' => 'bearings', 'required' => true],
        'risers'   => ['label' => 'Risers',   'sub' => 'risers',   'required' => false],
        'griptape' => ['label' => 'Griptape', 'sub' => 'griptape', 'required' => true],
        'hardware' => ['label' => 'Hardware', 'sub' => 'hardware', 'required' => true],
    ];

    public function index()
    {
        return view('builder.index', ['parts' => self::PARTS]);
    }

    /** JSON: brand + produk untuk satu bagian (dengan filter brand / pencarian) */
    public function parts(Request $request, string $part)
    {
        abort_unless(isset(self::PARTS[$part]), 404);
        $sub = self::PARTS[$part]['sub'];

        $base = Product::query()->where('subcategory', $sub)->where('stock', '>', 0);

        $brands = (clone $base)->whereNotNull('brand')
            ->select('brand', DB::raw('count(*) as c'))->groupBy('brand')->orderBy('brand')->get()
            ->map(fn ($r) => ['name' => $r->brand, 'count' => (int) $r->c])->values();

        $search = trim((string) $request->get('q'));
        $products = (clone $base)
            ->when($request->filled('brand'), fn ($q) => $q->where('brand', $request->brand))
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('brand')->orderBy('name')
            ->take(60)->get()
            ->map(fn ($p) => [
                'id'       => $p->id,
                'name'     => $p->name,
                'brand'    => $p->brand,
                'price'    => (int) $p->price,
                'compare'  => $p->on_sale ? (int) $p->compare_price : null,
                'discount' => $p->discount_percent,
                'image'    => $p->image_url,
                'stock'    => (int) $p->stock,
                'sizes'    => $p->has_sizes ? collect($p->sizes)->map(fn ($s) => ['size' => $s['size'], 'stock' => (int) $s['stock']])->values() : [],
            ])->values();

        return response()->json(['brands' => $brands, 'products' => $products]);
    }

    /** Login dulu lalu kembali ke halaman rakitan */
    public function loginThenBuild()
    {
        session()->put('url.intended', route('builder'));
        return redirect()->route('login');
    }

    /** Tambahkan semua bagian terpilih ke keranjang sekaligus */
    public function add(Request $request)
    {
        if (auth()->user()->role === 'admin') {
            return back()->with('error', 'Akun admin tidak dapat berbelanja.');
        }

        $items = (array) $request->input('items', []);
        $chosen = [];

        foreach (self::PARTS as $key => $def) {
            $row = $items[$key] ?? null;
            $id  = is_array($row) ? ($row['product_id'] ?? null) : null;

            if (!$id) {
                if ($def['required']) {
                    return back()->with('error', "Bagian {$def['label']} belum dipilih.");
                }
                continue;
            }

            $product = Product::find($id);
            if (!$product || $product->subcategory !== $def['sub']) {
                return back()->with('error', "Produk untuk bagian {$def['label']} tidak valid.");
            }

            $size = $row['size'] ?? null;
            if ($error = CartService::check($product, $size, 1)) {
                return back()->with('error', "{$def['label']} ({$product->name}): {$error}");
            }

            $chosen[] = [$product, $size, $def['label']];
        }

        foreach ($chosen as [$product, $size, $label]) {
            CartService::add($product, $size, 1, 'Rakitan: ' . $label);
        }

        return redirect()->route('cart.index')
            ->with('success', count($chosen) . ' bagian rakitan ditambahkan ke keranjang. Lanjutkan ke checkout.');
    }
}
