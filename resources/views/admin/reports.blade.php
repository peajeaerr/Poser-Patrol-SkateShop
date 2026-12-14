@extends('layouts.admin')
@section('title', 'REPORTS | ADMIN')

@section('admin')
@php
    $qs = ['from' => $from->toDateString(), 'to' => $to->toDateString()];
    $presets = [
        '7 hari'    => [now()->subDays(6)->toDateString(),            now()->toDateString()],
        '30 hari'   => [now()->subDays(29)->toDateString(),           now()->toDateString()],
        'Bulan ini' => [now()->startOfMonth()->toDateString(),        now()->toDateString()],
        'Bulan lalu'=> [now()->subMonth()->startOfMonth()->toDateString(), now()->subMonth()->endOfMonth()->toDateString()],
        'Tahun ini' => [now()->startOfYear()->toDateString(),         now()->toDateString()],
    ];
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $maxTop = max(1, collect($topProducts)->max('revenue'));
@endphp

<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <p class="text-[11px] uppercase font-bold text-[#9a9a9a] mb-1">Laporan</p>
        <h1 class="text-2xl md:text-3xl font-black tracking-tighter">Pendapatan</h1>
        <p class="text-xs text-[#8a8a8a] mt-1">{{ $from->format('d M Y') }} &ndash; {{ $to->format('d M Y') }} &middot; transaksi selesai &middot; pendapatan produk (tidak termasuk ongkir)</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.reports.csv', $qs) }}" class="btn btn-light !w-auto px-5 !py-2.5 !text-xs">Export CSV</a>
        <a href="{{ route('admin.reports.pdf', $qs) }}" target="_blank" class="btn !w-auto px-5 !py-2.5 !text-xs">Cetak / PDF</a>
    </div>
</div>

{{-- Filter periode --}}
<div class="card p-4 mb-3 flex flex-wrap items-end gap-4">
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <div><label class="label">Dari</label><input type="date" name="from" value="{{ $from->toDateString() }}" class="field !py-2"></div>
        <div><label class="label">Sampai</label><input type="date" name="to" value="{{ $to->toDateString() }}" class="field !py-2"></div>
        <button class="btn !w-auto !py-2.5 px-5 !text-xs">Terapkan</button>
    </form>
    <div class="flex flex-wrap gap-4 text-xs md:ml-auto pb-2">
        @foreach($presets as $label => [$f, $t])
            <a href="{{ route('admin.reports', ['from' => $f, 'to' => $t]) }}" class="{{ $qs['from'] === $f && $qs['to'] === $t ? 'font-bold underline underline-offset-4' : 'text-[#8a8a8a] hover:text-black' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>

{{-- KPI --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 mb-3">
    <div class="card p-5">
        <p class="text-[11px] text-[#9a9a9a] mb-3">Total pendapatan</p>
        <p class="text-xl md:text-2xl font-black tracking-tighter">{{ $rp($totalIncome) }}</p>
        <p class="text-[11px] mt-2 {{ is_null($change) ? 'text-[#9a9a9a]' : ($change >= 0 ? 'text-emerald-600' : 'text-red-600') }}">
            @if(is_null($change)) Tanpa pembanding @else {{ $change >= 0 ? '+' : '' }}{{ number_format($change, 1, ',', '.') }}% vs periode sebelumnya @endif
        </p>
    </div>
    <div class="card p-5"><p class="text-[11px] text-[#9a9a9a] mb-3">Pesanan selesai</p><p class="text-2xl font-black tracking-tighter">{{ $orderCount }}</p><p class="text-[11px] mt-2 text-[#9a9a9a]">{{ $days }} hari</p></div>
    <div class="card p-5"><p class="text-[11px] text-[#9a9a9a] mb-3">Rata-rata per pesanan</p><p class="text-xl md:text-2xl font-black tracking-tighter">{{ $rp($avgOrder) }}</p><p class="text-[11px] mt-2 text-[#9a9a9a]">Average order value</p></div>
    <div class="card p-5"><p class="text-[11px] text-[#9a9a9a] mb-3">Item terjual</p><p class="text-2xl font-black tracking-tighter">{{ $itemsSold }}</p><p class="text-[11px] mt-2 text-[#9a9a9a]">Unit</p></div>
</div>

{{-- Chart --}}
<div class="card p-6 mb-3">
    <div class="flex justify-between items-baseline mb-6">
        <h2 class="font-bold">Tren pendapatan</h2>
        <span class="text-[11px] text-[#9a9a9a]">{{ $days > 62 ? 'Per bulan' : 'Per hari' }}</span>
    </div>
    @include('admin._chart', ['series' => $series])
</div>

<div class="grid lg:grid-cols-2 gap-3 mb-3">
    {{-- Produk terlaris --}}
    <div class="card p-6">
        <h2 class="font-bold mb-5">Produk terlaris</h2>
        @forelse($topProducts as $i => $tp)
            <div class="py-3 border-t border-[#f0f0f0]">
                <div class="flex justify-between gap-4 mb-2">
                    <span class="truncate"><span class="text-[#b0b0b0] mr-2">{{ $i + 1 }}</span>{{ $tp['name'] }}</span>
                    <span class="font-bold shrink-0">{{ $rp($tp['revenue']) }}</span>
                </div>
                <div class="h-1 bg-[#f0f0f0]"><div class="h-1 bg-black" style="width: {{ round($tp['revenue'] / $maxTop * 100) }}%"></div></div>
                <p class="text-[11px] text-[#9a9a9a] mt-1">{{ $tp['qty'] }} terjual</p>
            </div>
        @empty
            <p class="text-xs text-[#9a9a9a] py-6 border-t border-[#f0f0f0]">Belum ada data.</p>
        @endforelse
    </div>

    {{-- Metode pembayaran --}}
    <div class="card p-6">
        <h2 class="font-bold mb-5">Metode pembayaran</h2>
        @forelse($methods as $m)
            @php $pct = $totalIncome > 0 ? $m['sum'] / $totalIncome * 100 : 0; @endphp
            <div class="py-3 border-t border-[#f0f0f0]">
                <div class="flex justify-between gap-4 mb-2">
                    <span>{{ $m['label'] }} <span class="text-[11px] text-[#9a9a9a]">&middot; {{ $m['count'] }} pesanan</span></span>
                    <span class="font-bold">{{ $rp($m['sum']) }}</span>
                </div>
                <div class="h-1 bg-[#f0f0f0]"><div class="h-1 bg-black" style="width: {{ round($pct) }}%"></div></div>
                <p class="text-[11px] text-[#9a9a9a] mt-1">{{ number_format($pct, 1, ',', '.') }}%</p>
            </div>
        @empty
            <p class="text-xs text-[#9a9a9a] py-6 border-t border-[#f0f0f0]">Belum ada data.</p>
        @endforelse
    </div>
</div>

{{-- Rincian transaksi --}}
<div class="card p-6">
    <h2 class="font-bold mb-2">Rincian transaksi</h2>
    <div class="overflow-x-auto">
        <table class="tbl w-full text-[13px] min-w-[640px]">
            <thead><tr><th>Tanggal</th><th>No. Order</th><th>Pelanggan</th><th>Metode</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            @forelse($completedOrders->reverse() as $o)
                <tr>
                    <td>{{ $o->created_at->format('d M Y, H:i') }}</td>
                    <td class="font-bold">{{ $o->order_number }}</td>
                    <td>{{ $o->shipping_name }}</td>
                    <td>{{ $o->payment_label }}</td>
                    <td class="text-right font-bold">{{ $rp($o->total_amount) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-[#9a9a9a] py-8 text-center">Belum ada transaksi selesai pada periode ini.</td></tr>
            @endforelse
            </tbody>
            @if($completedOrders->count())
                <tfoot><tr class="border-t border-black"><td colspan="4" class="pt-4 font-bold">Total</td><td class="pt-4 text-right font-black">{{ $rp($totalIncome) }}</td></tr></tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
