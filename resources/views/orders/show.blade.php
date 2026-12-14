@extends('layouts.app')
@section('title', $order->order_number . ' | POSER PATROL')

@section('content')
@php
    $type  = $order->payment_type;
    $rp    = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $steps = ['Pembayaran', 'Diproses', 'Dikirim', 'Selesai'];
    $idx   = ['pending' => 0, 'diproses' => 1, 'dikirim' => 2, 'selesai' => 3][$order->status] ?? -1;
    if ($order->status === 'pending' && $order->payment_proof) { $steps[0] = 'Verifikasi'; }
@endphp
<div class="px-4 md:px-6 pt-6 max-w-6xl">
    <a href="{{ route('orders.index') }}" class="text-xs hover:opacity-50">&larr; Semua pesanan</a>

    <div class="mt-8 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-3xl font-black tracking-tighter">{{ $order->order_number }}</h1>
            <p class="text-xs text-[#9a9a9a] mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        @include('partials.status', ['status' => $order->status, 'proof' => $order->payment_proof])
    </div>

    {{-- Progres --}}
    @if($order->status !== 'dibatalkan')
        <div class="mt-10 flex items-center">
            @foreach($steps as $i => $label)
                <div class="flex items-center {{ $i < count($steps) - 1 ? 'flex-1' : '' }}">
                    <div class="flex flex-col items-center gap-2">
                        <span class="w-7 h-7 flex items-center justify-center text-[11px] {{ $i <= $idx ? 'bg-black text-white' : 'border border-[#d0d0d0] text-[#b0b0b0]' }}">{{ $i + 1 }}</span>
                        <span class="text-[10px] {{ $i <= $idx ? '' : 'text-[#b0b0b0]' }}">{{ $label }}</span>
                    </div>
                    @if($i < count($steps) - 1)
                        <div class="flex-1 h-px mx-2 -mt-5 {{ $i < $idx ? 'bg-black' : 'bg-[#e0e0e0]' }}"></div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="mt-10 bg-neutral-100 p-5 text-xs normal-case font-medium">Pesanan ini dibatalkan. Stok produk telah dikembalikan.</div>
    @endif

    <div class="mt-12 grid md:grid-cols-5 gap-12">
        {{-- Pembayaran --}}
        <div class="md:col-span-3 space-y-8">
        @if($order->status === 'pending')
            <section>
                <h2 class="text-xs text-[#9a9a9a] mb-5">Pembayaran &mdash; {{ $order->payment_label }}</h2>

                @if($type === 'qris')
                    <div class="border border-[#e0e0e0] p-6 md:p-8 flex flex-col sm:flex-row gap-8 items-center">
                        <div class="bg-white p-3 border border-[#ececec] shrink-0">
                            <img src="{{ $qrisUrl }}" alt="QRIS" class="w-56 h-auto">
                        </div>
                        <div class="normal-case font-medium text-sm space-y-3 text-center sm:text-left">
                            <p class="uppercase font-bold">Scan untuk membayar</p>
                            <p class="text-[#6b6b6b]">Buka e-wallet atau mobile banking, pilih <b>Scan QRIS</b>, lalu arahkan ke kode di samping.</p>
                            <p class="text-[#6b6b6b]">Merchant: <b class="text-black">{{ config('payment.merchant') }}</b></p>
                            <p class="text-2xl font-black tracking-tighter text-black uppercase">{{ $rp($order->grand_total) }}</p>
                            <p class="text-xs text-[#9a9a9a]">Pastikan nominal sesuai, lalu unggah bukti pembayaran di bawah.</p>
                            @if($qrisIsDemo && config('app.debug'))
                                <p class="text-xs text-red-600">Mode demo: QRIS toko belum dipasang (public/images/payment/qris.png).</p>
                            @endif
                        </div>
                    </div>

                @elseif($type === 'transfer')
                    <div class="space-y-2">
                        @foreach(config('payment.banks') as $b)
                            <div class="border border-[#e0e0e0] p-5 flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <p class="text-xs text-[#9a9a9a]">{{ $b['bank'] }}</p>
                                    <p class="text-xl md:text-2xl font-black tracking-tight tabular-nums">{{ $b['number'] }}</p>
                                    <p class="text-xs normal-case font-medium text-[#6b6b6b]">a.n. {{ $b['name'] }}</p>
                                </div>
                                <button type="button" data-copy="{{ $b['number'] }}" class="text-xs underline underline-offset-4 hover:opacity-50">Salin</button>
                            </div>
                        @endforeach
                        <div class="bg-[#f7f7f7] p-5 flex flex-wrap items-center justify-between gap-4">
                            <div><p class="text-xs text-[#9a9a9a]">Jumlah transfer</p><p class="text-xl font-black tracking-tighter">{{ $rp($order->grand_total) }}</p></div>
                            <button type="button" data-copy="{{ (int) $order->grand_total }}" class="text-xs underline underline-offset-4 hover:opacity-50">Salin nominal</button>
                        </div>
                    </div>

                @else
                    <div class="border border-[#e0e0e0] p-6 normal-case font-medium text-sm text-[#6b6b6b]">
                        Pesanan dibayar tunai saat barang diterima. Admin akan menghubungi Anda untuk konfirmasi pengiriman.
                    </div>
                @endif
            </section>

            @if($type !== 'cod')
                <section>
                    <h2 class="text-xs text-[#9a9a9a] mb-5">Bukti pembayaran</h2>

                    @if($order->payment_proof)
                        <div class="flex gap-5 items-start mb-6">
                            <a href="#" data-zoom="{{ $order->proof_url }}" class="block w-28 h-28 bg-[#f2f2f2] overflow-hidden border border-[#ececec] hover:border-black transition shrink-0">
                                <img src="{{ $order->proof_url }}" alt="Bukti pembayaran" class="w-full h-full object-cover pointer-events-none">
                            </a>
                            <p class="text-xs normal-case font-medium text-[#6b6b6b]">Bukti diterima {{ optional($order->proof_uploaded_at)->format('d M Y, H:i') }}.<br>Admin sedang memverifikasi pembayaran Anda. Anda dapat mengganti foto bila salah.</p>
                        </div>
                    @endif

                    <form action="{{ route('orders.proof', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 max-w-md">
                        @csrf
                        <input type="file" name="payment_proof" accept="image/*" data-preview="#proofPreview" required class="field">
                        <img id="proofPreview" src="" alt="Pratinjau" class="hidden max-h-64 border border-[#ececec]">
                        @error('payment_proof') <span class="err">{{ $message }}</span> @enderror
                        <button type="submit" class="btn">{{ $order->payment_proof ? 'Ganti bukti pembayaran' : 'Kirim bukti pembayaran' }}</button>
                    </form>
                </section>
            @endif
        @elseif($order->status !== 'dibatalkan')
            <section class="border border-[#e0e0e0] p-6 normal-case font-medium text-sm space-y-2">
                <p class="uppercase font-bold">{{ $order->status === 'selesai' ? 'Pesanan selesai' : 'Pembayaran diterima' }}</p>
                <p class="text-[#6b6b6b]">
                    @if($order->status === 'diproses') Pesanan Anda sedang disiapkan. @elseif($order->status === 'dikirim') Pesanan sedang dalam pengiriman. @else Terima kasih telah berbelanja di Poser Patrol. @endif
                </p>
                @if($order->tracking_number)<p class="text-[#6b6b6b]">No. resi: <b class="text-black">{{ $order->tracking_number }}</b></p>@endif
                @if($order->payment_proof)
                    <a href="#" data-zoom="{{ $order->proof_url }}" class="text-xs underline underline-offset-4">Lihat bukti pembayaran</a>
                @endif
            </section>
        @endif
        </div>

        {{-- Ringkasan --}}
        <aside class="md:col-span-2 space-y-8">
            <section>
                <h2 class="text-xs text-[#9a9a9a] mb-5">Item</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex gap-4 text-xs">
                            <div class="w-16 h-16 bg-[#f2f2f2] shrink-0 overflow-hidden">@if($item->product && $item->product->image_url)<img src="{{ $item->product->image_url }}" alt="" class="w-full h-full object-cover">@endif</div>
                            <div class="flex-1 min-w-0"><span class="block truncate">{{ $item->product->name ?? 'Produk dihapus' }}</span><span class="text-[#9a9a9a]">@if($item->size)Ukuran {{ $item->size }} &middot; @endif{{ $item->quantity }} x {{ $rp($item->price) }}</span></div>
                            <span class="shrink-0">{{ $rp($item->price * $item->quantity) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6 pt-4 border-t border-[#e6e6e6] space-y-2">
                    <div class="flex justify-between text-xs"><span>Subtotal</span><span>{{ $rp($order->total_amount) }}</span></div>
                    <div class="flex justify-between text-xs"><span>Ongkir ({{ $order->courier_label }})</span><span>{{ $order->shipping_cost > 0 ? $rp($order->shipping_cost) : 'GRATIS' }}</span></div>
                    <div class="flex justify-between pt-3 border-t border-black font-black"><span>Total</span><span>{{ $rp($order->grand_total) }}</span></div>
                </div>
            </section>
            <section class="text-xs normal-case font-medium text-[#6b6b6b]">
                <h2 class="text-xs text-[#9a9a9a] mb-3 uppercase font-bold">Pengiriman</h2>
                <p class="text-black font-bold">{{ $order->shipping_name }}</p>
                <p>{{ $order->shipping_phone }}</p>
                <p class="mt-1">{{ $order->shipping_address }}</p>
                @if($order->destination_region)
                    <p class="mt-1 text-black font-bold">{{ $order->destination_region }} {{ $order->shipping_postal_code }}</p>
                @elseif($order->city_info)
                    <p class="mt-1 text-black font-bold">{{ $order->city_info['name'] }}, {{ $order->city_info['province'] }}</p>
                @endif
                @if($order->has_coordinates)
                    <p class="mt-2">
                        <a href="{{ $order->map_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-[11px] font-bold text-black u-link hover:opacity-60">
                            &#128205; Lihat titik lokasi di Peta ({{ number_format($order->shipping_lat, 5) }}, {{ number_format($order->shipping_lng, 5) }})
                        </a>
                    </p>
                @endif
            </section>
            @if($order->status === 'pending')
                <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf
                    <button type="submit" class="text-xs u-link text-[#9a9a9a] hover:text-black normal-case">Batalkan pesanan</button>
                </form>
            @endif
        </aside>
    </div>

    {{-- Pelacakan --}}
    @if($order->status !== 'dibatalkan')
        <section class="mt-16 pt-10 border-t border-black">
            @include('orders._tracking', ['order' => $order])
        </section>
    @endif
</div>
@endsection
