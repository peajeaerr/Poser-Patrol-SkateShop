<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\Catalog;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public const STATUSES = ['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];

    // ---------------------------------------------------------- Dashboard
    public function dashboard()
    {
        $paid = ['diproses', 'dikirim', 'selesai'];

        $totalProducts  = Product::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalOrders    = Order::count();

        $revenueMonth = Order::whereIn('status', $paid)->where('created_at', '>=', now()->startOfMonth())->sum('total_amount');
        $revenuePrev  = Order::whereIn('status', $paid)
            ->whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])
            ->sum('total_amount');
        $revenueChange = $revenuePrev > 0 ? (($revenueMonth - $revenuePrev) / $revenuePrev) * 100 : null;

        $awaitingVerification = Order::where('status', 'pending')->whereNotNull('payment_proof')->latest()->take(5)->get();
        $awaitingPayment      = Order::where('status', 'pending')->whereNull('payment_proof')->count();
        $toShip               = Order::where('status', 'diproses')->count();

        $from   = now()->subDays(13)->startOfDay();
        $to     = now()->endOfDay();
        $orders = Order::whereIn('status', $paid)->whereBetween('created_at', [$from, $to])->get();
        $series = $this->series($orders, $from, $to);

        $lowStockProducts = Product::where('stock', '<=', 3)->orderBy('stock')->take(6)->get();
        $recentOrders     = Order::latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'totalCustomers', 'totalOrders', 'revenueMonth', 'revenueChange',
            'awaitingVerification', 'awaitingPayment', 'toShip', 'series', 'lowStockProducts', 'recentOrders'
        ));
    }

    // ---------------------------------------------------------- Pesanan
    public function orders(Request $request)
    {
        $status = $request->get('status', 'all');
        $search = trim((string) $request->get('q'));

        $query = Order::with(['items.product', 'events'])->latest();

        match ($status) {
            'menunggu'   => $query->where('status', 'pending')->whereNull('payment_proof'),
            'verifikasi' => $query->where('status', 'pending')->whereNotNull('payment_proof'),
            'diproses', 'dikirim', 'selesai', 'dibatalkan' => $query->where('status', $status),
            default      => null,
        };

        if ($search !== '') {
            $query->where(fn ($q) => $q->where('order_number', 'like', "%{$search}%")
                ->orWhere('shipping_name', 'like', "%{$search}%"));
        }

        $orders = $query->paginate(10)->withQueryString();

        $byStatus = Order::select('status', DB::raw('count(*) as c'))->groupBy('status')->pluck('c', 'status');
        $verif    = Order::where('status', 'pending')->whereNotNull('payment_proof')->count();
        $counts = [
            'all'        => $byStatus->sum(),
            'menunggu'   => ($byStatus['pending'] ?? 0) - $verif,
            'verifikasi' => $verif,
            'diproses'   => $byStatus['diproses'] ?? 0,
            'dikirim'    => $byStatus['dikirim'] ?? 0,
            'selesai'    => $byStatus['selesai'] ?? 0,
            'dibatalkan' => $byStatus['dibatalkan'] ?? 0,
        ];

        return view('admin.orders', compact('orders', 'status', 'search', 'counts'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status'          => 'required|in:' . implode(',', self::STATUSES),
            'tracking_number' => 'nullable|string|max:100',
        ]);

        $order = Order::with('items.product')->findOrFail($id);
        $old   = $order->status;
        $new   = $request->status;
        $resi  = $request->filled('tracking_number') ? trim($request->tracking_number) : $order->tracking_number;
        $origin = config('shipping.origin.city');

        DB::transaction(function () use ($order, $old, $new, $resi, $origin) {
            // Kembalikan stok saat dibatalkan; potong lagi bila diaktifkan kembali
            if ($new === 'dibatalkan' && $old !== 'dibatalkan') {
                foreach ($order->items as $item) {
                    $item->product?->adjustStock($item->size, $item->quantity);
                }
            } elseif ($old === 'dibatalkan' && $new !== 'dibatalkan') {
                foreach ($order->items as $item) {
                    if ($item->product && $item->product->stockFor($item->size) >= $item->quantity) {
                        $item->product->adjustStock($item->size, -$item->quantity);
                    }
                }
            }

            $resiChanged = $resi !== $order->tracking_number;
            $order->update(['status' => $new, 'tracking_number' => $resi]);

            if ($new !== $old) {
                match ($new) {
                    'diproses'   => $order->addEvent('Pembayaran terverifikasi', $origin, 'Pesanan sedang dikemas oleh toko.'),
                    'dikirim'    => $order->addEvent('Paket diserahkan ke kurir', $origin, $resi ? "No. resi: {$resi}" : null),
                    'selesai'    => $order->addEvent('Paket diterima pembeli'),
                    'dibatalkan' => $order->addEvent('Pesanan dibatalkan oleh toko'),
                    default      => null,
                };
            } elseif ($resiChanged && $resi) {
                $order->addEvent('Nomor resi diperbarui', null, "No. resi: {$resi}");
            }
        });

        return redirect()->back()->with('success', "Pesanan {$order->order_number} diperbarui.");
    }

    /** Admin menambah update lokasi paket (seperti tracking marketplace) */
    public function addOrderEvent(Request $request, $id)
    {
        $data = $request->validate([
            'action'   => 'required|in:tiba,berangkat,kurir',
            'location' => 'required|string|max:120',
            'note'     => 'nullable|string|max:250',
        ]);

        $order = Order::findOrFail($id);

        $title = match ($data['action']) {
            'tiba'     => 'Paket tiba di ' . $data['location'],
            'berangkat' => 'Paket berangkat dari ' . $data['location'],
            default    => 'Paket sedang diantar kurir di ' . $data['location'],
        };

        $order->addEvent($title, $data['location'], $data['note'] ?? null);

        return redirect()->back()->with('success', 'Update lokasi ditambahkan.');
    }

    // ---------------------------------------------------------- Produk
    public function products(Request $request)
    {
        $search   = trim((string) $request->get('q'));
        $category = $request->get('category');

        $products = Product::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.products', compact('products', 'search', 'category'));
    }

    // ---------------------------------------------------------- Impor produk (CSV)
    public const IMPORT_COLUMNS = ['name', 'brand', 'category', 'subcategory', 'price', 'compare_price', 'stock', 'sizes', 'weight', 'description', 'image_url'];

    public function importForm()
    {
        return view('admin.import');
    }

    public function importTemplate()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, self::IMPORT_COLUMNS);
            fputcsv($out, ['Contoh Deck 8.0', 'Nama Brand', 'skateboards', 'decks', 899000, 1100000, 10, '', 2000, 'Deskripsi singkat produk.', 'https://contoh.com/foto-deck.jpg']);
            fputcsv($out, ['Contoh Kaos Hitam', 'Nama Brand', 'clothing', 't-shirts', 299000, '', '', 'S:5|M:10|L:8|XL:3', 250, 'Kaos katun heavyweight.', '']);
            fclose($out);
        }, 'template-impor-produk.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function importStore(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt|max:5120'], [
            'file.required' => 'Pilih file CSV terlebih dahulu.',
            'file.mimes'    => 'File harus berformat .csv',
        ]);

        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');

        // Deteksi pemisah (Excel Indonesia sering memakai titik koma)
        $firstLine = (string) fgets($handle);
        rewind($handle);
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $header = fgetcsv($handle, 0, $delimiter);
        if (!$header) {
            return back()->with('error', 'File kosong atau tidak terbaca.');
        }
        $header = array_map(fn ($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $header);

        foreach (['name', 'category', 'price'] as $required) {
            if (!in_array($required, $header, true)) {
                return back()->with('error', "Kolom wajib \"{$required}\" tidak ditemukan di baris pertama file.");
            }
        }

        $created = 0;
        $updated = 0;
        $errors  = [];
        $line    = 1;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $line++;
            if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue; // baris kosong
            }
            if ($line > 3001) {
                $errors[] = 'Dibatasi 3.000 baris per impor. Sisanya diabaikan.';
                break;
            }

            $data = [];
            foreach ($header as $i => $col) {
                $data[$col] = isset($row[$i]) ? trim((string) $row[$i]) : '';
            }

            $v = Validator::make($data, [
                'name'          => 'required|string|max:255',
                'category'      => ['required', Rule::in(Catalog::categoryKeys())],
                'subcategory'   => ['nullable', Rule::in(array_keys(Catalog::subs($data['category'] ?? '')))],
                'price'         => 'required|numeric|min:0',
                'compare_price' => 'nullable|numeric|min:0',
                'stock'         => 'nullable|integer|min:0',
                'weight'        => 'nullable|integer|min:1',
            ]);

            if ($v->fails()) {
                if (count($errors) < 25) {
                    $errors[] = "Baris {$line} ({$data['name']}): " . $v->errors()->first();
                }
                continue;
            }

            $sizes = Product::parseSizes($data['sizes'] ?? '');

            $attrs = [
                'brand'         => ($data['brand'] ?? '') ?: null,
                'category'      => $data['category'],
                'subcategory'   => ($data['subcategory'] ?? '') ?: null,
                'price'         => $data['price'],
                'compare_price' => !empty($data['compare_price']) ? $data['compare_price'] : null,
                'sizes'         => $sizes,
                'stock'         => $sizes ? collect($sizes)->sum('stock') : (int) ($data['stock'] ?? 0),
                'weight'        => !empty($data['weight']) ? (int) $data['weight'] : 500,
                'description'   => ($data['description'] ?? '') ?: null,
            ];
            if (!empty($data['image_url']) && preg_match('#^https?://#i', $data['image_url'])) {
                $attrs['image'] = $data['image_url'];
            }

            $product = Product::firstOrNew(['name' => $data['name']]);
            $wasNew = !$product->exists;
            $product->fill($attrs)->save();
            $wasNew ? $created++ : $updated++;
        }
        fclose($handle);

        return redirect()->route('admin.products.import')->with('import_result', [
            'created' => $created, 'updated' => $updated, 'errors' => $errors,
        ]);
    }

    // ---------------------------------------------------------- Laporan
    public function reports(Request $request)
    {
        return view('admin.reports', $this->reportData($request));
    }

    public function exportPdf(Request $request)
    {
        return view('admin.reports_pdf', $this->reportData($request));
    }

    public function exportCsv(Request $request)
    {
        $d = $this->reportData($request);
        $filename = 'laporan-penjualan-' . $d['from']->format('Ymd') . '-' . $d['to']->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal', 'No. Order', 'Pelanggan', 'Metode', 'Jumlah Item', 'Total']);
            foreach ($d['completedOrders'] as $o) {
                fputcsv($out, [
                    $o->created_at->format('Y-m-d H:i'), $o->order_number, $o->shipping_name,
                    $o->payment_label, $o->items->sum('quantity'), (int) $o->total_amount,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function reportData(Request $request): array
    {
        $to   = $request->filled('to')   ? Carbon::parse($request->to)->endOfDay()     : now()->endOfDay();
        $from = $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : now()->startOfMonth();
        if ($from->gt($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        $completedOrders = Order::with('items.product')
            ->where('status', 'selesai')
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('created_at')
            ->get();

        $totalIncome = $completedOrders->sum('total_amount');
        $orderCount  = $completedOrders->count();
        $avgOrder    = $orderCount ? $totalIncome / $orderCount : 0;
        $allItems    = $completedOrders->flatMap(fn ($o) => $o->items);
        $itemsSold   = $allItems->sum('quantity');

        // Periode pembanding (rentang waktu sama persis sebelum periode ini)
        $days     = (int) round($from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay())) + 1;
        $prevTo   = $from->copy()->subSecond();
        $prevFrom = $from->copy()->subDays($days)->startOfDay();
        $prevIncome = Order::where('status', 'selesai')->whereBetween('created_at', [$prevFrom, $prevTo])->sum('total_amount');
        $change = $prevIncome > 0 ? (($totalIncome - $prevIncome) / $prevIncome) * 100 : null;

        $topProducts = $allItems->groupBy('product_id')->map(function ($g) {
            return [
                'name'    => $g->first()->product->name ?? 'Produk dihapus',
                'qty'     => $g->sum('quantity'),
                'revenue' => $g->sum(fn ($i) => $i->price * $i->quantity),
            ];
        })->sortByDesc('revenue')->take(8)->values();

        $methods = $completedOrders->groupBy(fn ($o) => $o->payment_label)->map(fn ($g, $k) => [
            'label' => $k,
            'count' => $g->count(),
            'sum'   => $g->sum('total_amount'),
        ])->sortByDesc('sum')->values();

        $series = $this->series($completedOrders, $from, $to);

        return compact(
            'from', 'to', 'completedOrders', 'totalIncome', 'orderCount', 'avgOrder', 'itemsSold',
            'change', 'prevIncome', 'topProducts', 'methods', 'series', 'days'
        );
    }

    /** Deret pendapatan harian (rentang <= 62 hari) atau bulanan. */
    private function series($orders, Carbon $from, Carbon $to): array
    {
        $days    = (int) round($from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay())) + 1;
        $monthly = $days > 62;
        $fmt     = $monthly ? 'Y-m' : 'Y-m-d';

        $sums = $orders->groupBy(fn ($o) => $o->created_at->format($fmt))->map->sum('total_amount');

        $period = $monthly
            ? CarbonPeriod::create($from->copy()->startOfMonth(), '1 month', $to)
            : CarbonPeriod::create($from->copy()->startOfDay(), '1 day', $to);

        $out = [];
        foreach ($period as $d) {
            $out[] = [
                'label' => $monthly ? $d->format('M y') : $d->format('d M'),
                'value' => (float) ($sums[$d->format($fmt)] ?? 0),
            ];
        }
        return $out;
    }
}
