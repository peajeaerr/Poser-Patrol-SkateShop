@extends('welcome')

@section('content')
<div class="space-y-8">
    <div class="border-b border-zinc-800 pb-4 flex justify-between items-center">
        <h1 class="text-3xl font-black uppercase text-amber-500">Dashboard Operasional Admin</h1>
        <a href="{{ route('admin.reports') }}" class="bg-zinc-800 hover:bg-zinc-700 text-amber-400 text-xs font-bold uppercase px-4 py-2 rounded border border-amber-500/30 transition">Lihat Laporan Penjualan →</a>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-zinc-900 border border-zinc-800 p-5 rounded">
            <span class="text-xs text-zinc-400 font-bold uppercase block mb-1">Total Produk</span>
            <span class="text-3xl font-black text-white">{{ $totalProducts }}</span>
        </div>
        <div class="bg-zinc-900 border border-zinc-800 p-5 rounded">
            <span class="text-xs text-zinc-400 font-bold uppercase block mb-1">Total Pelanggan</span>
            <span class="text-3xl font-black text-blue-500">{{ $totalCustomers }}</span>
        </div>
        <div class="bg-zinc-900 border border-zinc-800 p-5 rounded">
            <span class="text-xs text-zinc-400 font-bold uppercase block mb-1">Total Pesanan</span>
            <span class="text-3xl font-black text-amber-500">{{ $totalOrders }}</span>
        </div>
        <div class="bg-zinc-900 border border-zinc-800 p-5 rounded">
            <span class="text-xs text-zinc-400 font-bold uppercase block mb-1">Total Pendapatan</span>
            <span class="text-2xl font-black text-green-500">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Peringatan Stok Menipis -->
    @php
        $lowStockProducts = \App\Models\Product::where('stock', '<=', 3)->get();
    @endphp

    @if($lowStockProducts->count() > 0)
        <div class="bg-amber-950/40 border border-amber-600/50 rounded p-5 space-y-3">
            <h2 class="text-sm font-bold uppercase text-amber-400 flex items-center gap-2">
                ⚠️ Peringatan: Stok Produk Menipis (Sisa ≤ 3 Unit)
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                @foreach($lowStockProducts as $p)
                    <div class="bg-zinc-950 border border-amber-900/50 p-3 rounded flex justify-between items-center text-xs">
                        <span class="font-bold text-zinc-200">{{ $p->name }}</span>
                        <span class="bg-amber-600 text-white font-black px-2 py-0.5 rounded">Stok: {{ $p->stock }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Pesanan Terbaru -->
    <div class="bg-zinc-900 border border-zinc-800 rounded p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-white uppercase">5 Pesanan Masuk Terbaru</h2>
            <a href="{{ route('admin.orders') }}" class="text-xs font-bold text-amber-500 hover:underline">Kelola Semua Pesanan →</a>
        </div>
        <table class="w-full text-left text-sm text-zinc-300">
            <thead class="text-xs uppercase bg-zinc-950 text-zinc-400 border-b border-zinc-800">
                <tr>
                    <th class="p-3">No. Order</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse($recentOrders as $order)
                    <tr>
                        <td class="p-3 font-bold text-white">{{ $order->order_number }}</td>
                        <td class="p-3">{{ $order->shipping_name }}</td>
                        <td class="p-3 text-red-500 font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="p-3"><span class="text-xs uppercase font-bold px-2 py-0.5 rounded bg-zinc-800 text-zinc-300">{{ $order->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-zinc-500">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection