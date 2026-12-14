<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Brands;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // ---------------------------------------------------------- Katalog publik
    public function index(Request $request)
    {
        $cat    = $request->get('category');
        $sub    = $request->get('subcategory');
        $search = trim((string) $request->get('q'));
        $brands = array_filter((array) $request->get('brand'));
        $size   = $request->get('size');
        $min    = $request->filled('min') ? (int) $request->min : null;
        $max    = $request->filled('max') ? (int) $request->max : null;
        $sale   = $request->boolean('sale');
        $new    = $request->boolean('new');
        $sort   = $request->get('sort', 'newest');

        // Basis (kategori + pencarian) untuk data sidebar
        $base = Product::query()
            ->when($cat, fn ($q) => $q->where('category', $cat))
            ->when($sub, fn ($q) => $q->where('subcategory', $sub))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$search}%")
                ->orWhere('brand', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")))
            ->when($sale, fn ($q) => $q->whereColumn('compare_price', '>', 'price'))
            ->when($new, fn ($q) => $q->where('created_at', '>=', now()->subDays(30)));

        $brandOptions = (clone $base)->whereNotNull('brand')->select('brand', DB::raw('count(*) as c'))
            ->groupBy('brand')->orderBy('brand')->pluck('c', 'brand');

        $sizeOptions = (clone $base)->whereNotNull('sizes')->pluck('sizes')
            ->flatten(1)->pluck('size')->unique()->values();

        $priceBounds = [
            'min' => (int) ((clone $base)->min('price') ?? 0),
            'max' => (int) ((clone $base)->max('price') ?? 0),
        ];

        $query = (clone $base)->withAvg('reviews', 'rating')->withCount('reviews')
            ->when($brands, fn ($q) => $q->whereIn('brand', $brands))
            ->when($size, function ($q) use ($size) {
                $needle = json_encode($size);
                $q->where(fn ($w) => $w->where('sizes', 'like', '%"size":' . $needle . '%')
                    ->orWhere('sizes', 'like', '%"size": ' . $needle . '%'));
            })
            ->when($min !== null, fn ($q) => $q->where('price', '>=', $min))
            ->when($max !== null, fn ($q) => $q->where('price', '<=', $max));

        match ($sort) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name'       => $query->orderBy('name'),
            'rating'     => $query->orderByDesc('reviews_avg_rating')->orderByDesc('id'),
            'discount'   => $query->orderByRaw('(compare_price - price) / NULLIF(compare_price, 0) DESC')->orderByDesc('id'),
            default      => $query->orderByDesc('id'),
        };

        $products = $query->paginate(12)->withQueryString();

        $title = match (true) {
            (bool) $sub                => Catalog::subLabel($cat, $sub),
            (bool) $cat                => Catalog::label($cat),
            $sale                      => 'Sale',
            $new                       => 'New Arrivals',
            $search !== ''             => 'Hasil untuk "' . $search . '"',
            default                    => 'All Products',
        };

        $isHome = !$cat && !$sub && $search === '' && !$brands && !$size && !$sale && !$new
            && $min === null && $max === null && !$request->has('page') && !$request->has('sort');

        $brandTiles = collect();
        if (($cat || $sub) && $search === '' && !$request->has('page')) {
            $brandTiles = Brands::tiles($cat, $sub);
        }
        $subDesc = Brands::description($sub);

        $subTiles = collect();
        if ($cat && !$sub) {
            $rows = Product::where('category', $cat)->get(['id', 'name', 'subcategory', 'image'])->groupBy('subcategory');
            $subTiles = collect(Catalog::subs($cat))->map(fn ($label, $key) => [
                'key'   => $key,
                'label' => $label,
                'count' => $rows->has($key) ? $rows->get($key)->count() : 0,
                'image' => $rows->has($key) ? $rows->get($key)->first()->image_url : null,
            ])->filter(fn ($t) => $t['count'] > 0)->values();
        }

        $extra = [];
        if ($isHome) {
            $extra['newArrivals'] = Product::withAvg('reviews', 'rating')->withCount('reviews')->orderByDesc('id')->take(8)->get();
            $extra['saleItems']   = Product::withAvg('reviews', 'rating')->withCount('reviews')
                ->whereColumn('compare_price', '>', 'price')->orderByRaw('(compare_price - price) / compare_price DESC')->take(4)->get();
            $popularSubs = ['decks' => 'skateboards', 'completes' => 'skateboards', 'trucks' => 'skateboards', 'wheels' => 'skateboards',
                'bearings' => 'skateboards', 'griptape' => 'skateboards', 'skate-shoes' => 'shoes', 't-shirts' => 'clothing',
                'sweatshirts' => 'clothing', 'helmets' => 'protective'];
            $samples = Product::whereIn('subcategory', array_keys($popularSubs))->orderBy('id')->get()->groupBy('subcategory')->map->first();
            $extra['popular'] = collect($popularSubs)->map(fn ($c, $s) => ['cat' => $c, 'sub' => $s, 'label' => Catalog::subLabel($c, $s), 'image' => optional($samples->get($s))->image_url])->values();
            $extra['brandList']   = Product::whereNotNull('brand')->select('brand')->distinct()->orderBy('brand')->pluck('brand');
        }

        return view('products.index', array_merge(compact(
            'products', 'title', 'cat', 'sub', 'search', 'brands', 'size', 'min', 'max', 'sale', 'new', 'sort',
            'brandOptions', 'sizeOptions', 'priceBounds', 'isHome', 'subTiles', 'brandTiles', 'subDesc'
        ), $extra));
    }

    public function show($id)
    {
        $product = Product::withAvg('reviews', 'rating')->withCount('reviews')->findOrFail($id);
        $reviews = $product->reviews()->with('user')->latest()->get();

        $related = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->where('id', '!=', $product->id)
            ->where('category', $product->category)
            ->orderByRaw('subcategory = ? DESC', [$product->subcategory])
            ->take(4)->get();

        $user = auth()->user();
        $wishlisted = $user ? $user->wishlist()->where('products.id', $product->id)->exists() : false;
        $myReview   = $user ? $reviews->firstWhere('user_id', $user->id) : null;

        return view('products.show', compact('product', 'reviews', 'related', 'wishlisted', 'myReview'));
    }

    public function brands()
    {
        $counts = Product::whereNotNull('brand')
            ->select('brand', DB::raw('count(*) as c'))
            ->groupBy('brand')->pluck('c', 'brand');

        $byLower = [];
        foreach ($counts as $b => $c) {
            $byLower[mb_strtolower($b)] = ['name' => $b, 'count' => (int) $c];
        }

        $all = [];
        foreach (Brands::configured() as $name) {
            $k = mb_strtolower($name);
            $all[$k] = ['name' => $name, 'count' => $byLower[$k]['count'] ?? 0];
        }
        foreach ($byLower as $k => $row) {
            $all[$k] = $all[$k] ?? $row;
        }

        $brands = collect($all)->sortBy(fn ($r) => mb_strtolower($r['name']))->values()
            ->map(fn ($r) => $r + ['logo' => Brands::logo($r['name'])]);

        return view('products.brands', compact('brands'));
    }

    // ---------------------------------------------------------- Admin CRUD
    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('products.edit', ['product' => Product::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($product->image && str_starts_with($product->image, 'products/') && !str_starts_with($product->image, 'products/demo-')) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && str_starts_with($product->image, 'products/') && !str_starts_with($product->image, 'products/demo-')) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $v = $request->validate([
            'name'          => 'required|string|max:255',
            'brand'         => 'nullable|string|max:100',
            'category'      => ['required', Rule::in(Catalog::categoryKeys())],
            'subcategory'   => ['nullable', Rule::in(array_keys(Catalog::subs($request->category)))],
            'price'         => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'stock'         => 'nullable|integer|min:0',
            'sizes_text'    => 'nullable|string|max:500',
            'weight'        => 'required|integer|min:1|max:50000',
            'description'   => 'nullable|string',
            'image'         => 'nullable|image|max:4096',
        ]);

        $sizes = Product::parseSizes($request->sizes_text);

        $data = [
            'name'          => $v['name'],
            'brand'         => $v['brand'] ?? null,
            'category'      => $v['category'],
            'subcategory'   => $v['subcategory'] ?? null,
            'price'         => $v['price'],
            'compare_price' => !empty($v['compare_price']) ? $v['compare_price'] : null,
            'sizes'         => $sizes,
            'stock'         => $sizes ? collect($sizes)->sum('stock') : (int) ($v['stock'] ?? 0),
            'weight'        => $v['weight'],
            'description'   => $v['description'] ?? null,
        ];

        return $data;
    }
}
