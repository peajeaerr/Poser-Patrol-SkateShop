@extends('layouts.admin')
@section('title', 'ORDERS | ADMIN')

@section('admin')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <p class="text-[11px] uppercase font-bold text-[#9a9a9a] mb-1">Kelola</p>
        <h1 class="text-2xl md:text-3xl font-black tracking-tighter">Orders</h1>
    </div>
    <form method="GET" class="flex gap-2">
        @if($status !== 'all')<input type="hidden" name="status" value="{{ $status }}">@endif
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari no. order / nama" class="field !py-2 w-56">
        <button class="btn !w-auto !py-2 px-5 !text-xs">Cari</button>
    </form>
</div>

{{-- Tab status --}}
@php
    $tabs = ['all' => 'Semua', 'verifikasi' => 'Perlu verifikasi', 'menunggu' => 'Belum bayar', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
@endphp
<div class="flex gap-6 overflow-x-auto whitespace-nowrap border-b border-[#ececec] mb-6 text-[13px]">
    @foreach($tabs as $key => $label)
        <a href="{{ route('admin.orders', array_filter(['status' => $key === 'all' ? null : $key, 'q' => $search])) }}"
           class="pb-3 -mb-px border-b-2 transition {{ $status === $key ? 'border-black font-bold' : 'border-transparent text-[#8a8a8a] hover:text-black' }}">
            {{ $label }} <span class="text-[11px] text-[#9a9a9a]">{{ $counts[$key] }}</span>
        </a>
    @endforeach
</div>

<div class="space-y-3">
@forelse($orders as $order)
    <div class="card">
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-[#f0f0f0]">
            <div>
                <span class="font-bold">{{ $order->order_number }}</span>
                <span class="text-[11px] text-[#9a9a9a] ml-2">{{ $order->created_at->format('d M Y, H:i') }}</span>
            </div>
            @include('partials.status', ['status' => $order->status, 'proof' => $order->payment_proof])
        </div>

        <div class="grid md:grid-cols-12 gap-6 p-5">
            {{-- Pelanggan --}}
            <div class="md:col-span-3">
                <p class="text-[11px] text-[#9a9a9a] mb-1">Pelanggan</p>
                <p class="font-bold">{{ $order->shipping_name }}</p>
                <p class="text-[#6b6b6b]">{{ $order->shipping_phone }}</p>
                <p class="text-[#6b6b6b] mt-1 text-xs">{{ $order->shipping_address }}</p>
                @if($order->destination_region)
                    <p class="mt-2 text-xs"><b>{{ $order->destination_region }}</b> {{ $order->shipping_postal_code }}<br>
                        <span class="text-[#6b6b6b]">{{ $order->courier_label }} &middot; ongkir {{ $order->shipping_cost > 0 ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'gratis' }}</span></p>
                @elseif($order->city_info)
                    <p class="mt-2 text-xs"><b>{{ $order->city_info['name'] }}</b>, {{ $order->city_info['province'] }}<br>
                        <span class="text-[#6b6b6b]">{{ $order->courier_label }} &middot; ongkir {{ $order->shipping_cost > 0 ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'gratis' }}</span></p>
                @endif
                @if($order->has_coordinates)
                    <a href="{{ $order->map_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 mt-2 text-[11px] font-bold bg-[#f3f3f3] hover:bg-black hover:text-white px-2.5 py-1 rounded-lg transition">
                        &#128205; Buka Peta ({{ number_format($order->shipping_lat, 5) }}, {{ number_format($order->shipping_lng, 5) }})
                    </a>
                @endif
            </div>

            {{-- Item --}}
            <div class="md:col-span-3">
                <p class="text-[11px] text-[#9a9a9a] mb-1">Item</p>
                <ul class="space-y-1">
                    @foreach($order->items as $item)
                        <li class="flex justify-between gap-3 text-xs"><span class="truncate">{{ $item->product->name ?? 'Produk dihapus' }}@if($item->size) <span class="text-[#6b6b6b]">({{ $item->size }})</span>@endif <span class="text-[#9a9a9a]">x{{ $item->quantity }}</span></span></li>
                    @endforeach
                </ul>
                @foreach($order->items as $item)@endforeach
                <p class="mt-3 text-[11px] text-[#9a9a9a]">Subtotal Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                <p class="font-bold">Total Rp {{ number_format($order->grand_total, 0, ',', '.') }}</p>
            </div>

            {{-- Pembayaran --}}
            <div class="md:col-span-3">
                <p class="text-[11px] text-[#9a9a9a] mb-1">Pembayaran &middot; {{ $order->payment_label }}</p>
                @if($order->payment_proof)
                    <a href="#" data-zoom="{{ $order->proof_url }}" class="block w-28 h-28 bg-[#f2f2f2] overflow-hidden border border-[#ececec] hover:border-black transition">
                        <img src="{{ $order->proof_url }}" alt="Bukti pembayaran" class="w-full h-full object-cover pointer-events-none">
                    </a>
                    <p class="text-[11px] text-[#9a9a9a] mt-2">Diunggah {{ optional($order->proof_uploaded_at)->format('d M, H:i') }}<br>Klik gambar untuk memperbesar</p>
                @elseif($order->payment_type === 'cod')
                    <p class="text-xs text-[#6b6b6b]">Bayar di tempat saat barang diterima.</p>
                @else
                    <p class="text-xs text-[#9a9a9a]">Belum ada bukti pembayaran.</p>
                @endif
            </div>

            {{-- Aksi --}}
            <div class="md:col-span-3">
                <p class="text-[11px] text-[#9a9a9a] mb-1">Tindakan</p>
                @if($order->status === 'pending' && ($order->payment_proof || $order->payment_type === 'cod'))
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="mb-2">
                        @csrf
                        <input type="hidden" name="status" value="diproses">
                        <button type="submit" class="btn !py-2.5 !text-xs">{{ $order->payment_proof ? 'Verifikasi & proses' : 'Proses pesanan' }}</button>
                    </form>
                @endif
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-1.5">
                    @csrf
                    <select name="status" class="field !py-2 !text-xs">
                        @foreach(\App\Http\Controllers\AdminController::STATUSES as $st)
                            <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="tracking_number" value="{{ $order->tracking_number }}" placeholder="No. resi" class="field !py-2 !text-xs">
                    <button type="submit" class="btn btn-light !py-2 !text-xs">Simpan</button>
                </form>
            </div>
        </div>

        @if(in_array($order->status, ['diproses', 'dikirim']) && $order->shipping_city)
            <details class="border-t border-[#f0f0f0] px-5 py-4">
                <summary class="text-xs font-bold flex justify-between">Update lokasi paket (tracking) <span class="text-[#9a9a9a]">{{ $order->events->count() }} riwayat</span></summary>
                <div class="grid md:grid-cols-2 gap-8 mt-5">
                    <form action="{{ route('admin.orders.addEvent', $order->id) }}" method="POST" class="space-y-2">
                        @csrf
                        <select name="action" class="field !py-2 !text-xs">
                            <option value="tiba">Paket tiba di</option>
                            <option value="berangkat">Paket berangkat dari</option>
                            <option value="kurir">Paket sedang diantar kurir di</option>
                        </select>
                        <select name="location" class="field !py-2 !text-xs" required>
                            @foreach(\App\Support\Shipping::hubsFor($order->shipping_city, $order->shipping_regency) as $hub)
                                <option value="{{ $hub }}">{{ $hub }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="note" placeholder="Catatan (opsional)" class="field !py-2 !text-xs">
                        <button type="submit" class="btn !py-2 !text-xs">Tambah update</button>
                    </form>
                    <ol class="text-xs space-y-3 border-l border-[#e0e0e0] pl-4">
                        @foreach($order->events->take(5) as $e)
                            <li><b>{{ $e->title }}</b><br><span class="text-[#9a9a9a]">{{ $e->created_at->format('d M, H:i') }}</span></li>
                        @endforeach
                    </ol>
                </div>
            </details>
        @endif
    </div>
@empty
    <div class="card p-16 text-center text-[#9a9a9a] text-sm">Tidak ada pesanan pada filter ini.</div>
@endforelse
</div>

<div class="mt-8 text-xs">{{ $orders->links() }}</div>
@endsection
