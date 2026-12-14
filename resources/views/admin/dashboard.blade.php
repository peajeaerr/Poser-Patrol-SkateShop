@extends('layouts.admin')
@section('title', 'DASHBOARD | ADMIN')

@section('admin')
<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
    <div>
        <p class="text-[11px] uppercase font-bold text-[#9a9a9a] mb-1">{{ now()->format('l, d F Y') }}</p>
        <h1 class="text-2xl md:text-3xl font-black tracking-tighter">Dashboard</h1>
    </div>
    <a href="{{ route('admin.orders', ['status' => 'verifikasi']) }}" class="text-xs underline underline-offset-4 hover:opacity-60">Lihat pesanan perlu verifikasi &rarr;</a>
</div>

{{-- KPI --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <div class="card p-5">
        <p class="text-[11px] text-[#9a9a9a] mb-3">Pendapatan bulan ini</p>
        <p class="text-xl md:text-2xl font-black tracking-tighter">Rp {{ number_format($revenueMonth, 0, ',', '.') }}</p>
        <p class="text-[11px] mt-2 {{ is_null($revenueChange) ? 'text-[#9a9a9a]' : ($revenueChange >= 0 ? 'text-emerald-600' : 'text-red-600') }}">
            @if(is_null($revenueChange)) Belum ada pembanding @else {{ $revenueChange >= 0 ? '+' : '' }}{{ number_format($revenueChange, 1, ',', '.') }}% vs bulan lalu @endif
        </p>
    </div>
    <a href="{{ route('admin.orders', ['status' => 'verifikasi']) }}" class="card p-5 hover:border-black transition">
        <p class="text-[11px] text-[#9a9a9a] mb-3">Perlu verifikasi</p>
        <p class="text-2xl font-black tracking-tighter">{{ $awaitingVerification->count() }}</p>
        <p class="text-[11px] mt-2 text-[#9a9a9a]">Bukti bayar masuk</p>
    </a>
    <a href="{{ route('admin.orders', ['status' => 'diproses']) }}" class="card p-5 hover:border-black transition">
        <p class="text-[11px] text-[#9a9a9a] mb-3">Siap dikirim</p>
        <p class="text-2xl font-black tracking-tighter">{{ $toShip }}</p>
        <p class="text-[11px] mt-2 text-[#9a9a9a]">Status diproses</p>
    </a>
    <a href="{{ route('admin.orders', ['status' => 'menunggu']) }}" class="card p-5 hover:border-black transition">
        <p class="text-[11px] text-[#9a9a9a] mb-3">Belum dibayar</p>
        <p class="text-2xl font-black tracking-tighter">{{ $awaitingPayment }}</p>
        <p class="text-[11px] mt-2 text-[#9a9a9a]">Menunggu pelanggan</p>
    </a>
</div>

{{-- Chart + ringkasan --}}
<div class="grid xl:grid-cols-3 gap-3 mb-3">
    <div class="card p-6 xl:col-span-2">
        <div class="flex justify-between items-baseline mb-6">
            <h2 class="font-bold">Penjualan 14 hari terakhir</h2>
            <span class="text-[11px] text-[#9a9a9a]">Pesanan dibayar</span>
        </div>
        @include('admin._chart', ['series' => $series])
    </div>
    <div class="card p-6">
        <h2 class="font-bold mb-5">Ringkasan toko</h2>
        <dl class="divide-y divide-[#f0f0f0] text-sm">
            <div class="flex justify-between py-3"><dt class="text-[#8a8a8a]">Produk</dt><dd class="font-bold">{{ $totalProducts }}</dd></div>
            <div class="flex justify-between py-3"><dt class="text-[#8a8a8a]">Pelanggan</dt><dd class="font-bold">{{ $totalCustomers }}</dd></div>
            <div class="flex justify-between py-3"><dt class="text-[#8a8a8a]">Total pesanan</dt><dd class="font-bold">{{ $totalOrders }}</dd></div>
        </dl>
        <div class="mt-6 space-y-2">
            <a href="{{ route('products.create') }}" class="btn !py-3 !text-xs">Tambah produk</a>
            <a href="{{ route('admin.reports') }}" class="btn btn-light !py-3 !text-xs">Lihat laporan</a>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-3 mb-3">
    {{-- Verifikasi --}}
    <div class="card p-6">
        <div class="flex justify-between items-baseline mb-4">
            <h2 class="font-bold">Menunggu verifikasi</h2>
            <a href="{{ route('admin.orders', ['status' => 'verifikasi']) }}" class="text-[11px] underline underline-offset-4">Semua</a>
        </div>
        @forelse($awaitingVerification as $o)
            <div class="flex items-center justify-between gap-4 py-3 border-t border-[#f0f0f0]">
                <div class="min-w-0">
                    <p class="font-bold truncate">{{ $o->order_number }}</p>
                    <p class="text-[11px] text-[#8a8a8a] truncate">{{ $o->shipping_name }} &middot; {{ $o->payment_label }}</p>
                </div>
                <div class="text-right shrink-0">
                    <p class="font-bold">Rp {{ number_format($o->grand_total, 0, ',', '.') }}</p>
                    <a href="{{ route('admin.orders', ['status' => 'verifikasi', 'q' => $o->order_number]) }}" class="text-[11px] underline underline-offset-4">Periksa</a>
                </div>
            </div>
        @empty
            <p class="text-[#9a9a9a] text-xs py-6 border-t border-[#f0f0f0]">Tidak ada pembayaran yang perlu diverifikasi.</p>
        @endforelse
    </div>

    {{-- Stok --}}
    <div class="card p-6">
        <div class="flex justify-between items-baseline mb-4">
            <h2 class="font-bold">Stok menipis</h2>
            <a href="{{ route('admin.products') }}" class="text-[11px] underline underline-offset-4">Semua produk</a>
        </div>
        @forelse($lowStockProducts as $p)
            <div class="flex items-center gap-3 py-3 border-t border-[#f0f0f0]">
                <div class="w-10 h-10 bg-[#f2f2f2] shrink-0 overflow-hidden">
                    @if($p->image_url)<img src="{{ $p->image_url }}" alt="" class="w-full h-full object-cover">@endif
                </div>
                <a href="{{ route('products.edit', $p->id) }}" class="flex-1 min-w-0 truncate hover:opacity-60">{{ $p->name }}</a>
                <span class="text-[11px] font-bold px-2 py-1 {{ $p->stock <= 0 ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700' }}">{{ $p->stock <= 0 ? 'Habis' : 'Sisa ' . $p->stock }}</span>
            </div>
        @empty
            <p class="text-[#9a9a9a] text-xs py-6 border-t border-[#f0f0f0]">Semua stok aman.</p>
        @endforelse
    </div>
</div>

{{-- Pesanan terbaru --}}
<div class="card p-6">
    <div class="flex justify-between items-baseline mb-2">
        <h2 class="font-bold">Pesanan terbaru</h2>
        <a href="{{ route('admin.orders') }}" class="text-[11px] underline underline-offset-4">Semua pesanan</a>
    </div>
    <div class="overflow-x-auto">
        <table class="tbl w-full text-[13px] min-w-[560px]">
            <thead><tr><th>Order</th><th>Pelanggan</th><th>Metode</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($recentOrders as $o)
                <tr>
                    <td><span class="font-bold">{{ $o->order_number }}</span><br><span class="text-[11px] text-[#9a9a9a]">{{ $o->created_at->format('d M Y, H:i') }}</span></td>
                    <td>{{ $o->shipping_name }}</td>
                    <td>{{ $o->payment_label }}</td>
                    <td class="font-bold">Rp {{ number_format($o->grand_total, 0, ',', '.') }}</td>
                    <td>@include('partials.status', ['status' => $o->status, 'proof' => $o->payment_proof])</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-[#9a9a9a]">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
