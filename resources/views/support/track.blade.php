@extends('layouts.app')
@section('title', 'LACAK PESANAN | POSER PATROL')

@section('content')
<div class="px-4 md:px-6 pt-10 max-w-5xl">
    <h1 class="sec-title text-2xl md:text-4xl font-black tracking-tighter uppercase mb-4">Lacak Pesanan</h1>
    <p class="text-xs text-[#9a9a9a] mb-8 normal-case">Masukkan nomor pesanan dan nomor HP penerima untuk melihat status dan posisi paket.</p>

    <form method="POST" action="{{ route('track') }}" class="grid sm:grid-cols-3 gap-3 max-w-3xl mb-12">
        @csrf
        <input type="text" name="order_number" value="{{ request('order_number') }}" placeholder="No. pesanan (POSER-XXXXXXXX)" required class="field">
        <input type="text" name="phone" value="{{ request('phone') }}" placeholder="No. HP penerima" required class="field">
        <button type="submit" class="btn">Lacak</button>
    </form>

    @if($notFound)
        <div class="bg-black text-white p-5 text-xs normal-case max-w-3xl">Pesanan tidak ditemukan. Periksa kembali nomor pesanan dan nomor HP penerima.</div>
    @endif

    @if($order)
        <div class="border-t border-black pt-8">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-10">
                <div>
                    <h2 class="text-xl md:text-2xl font-black tracking-tighter">{{ $order->order_number }}</h2>
                    <p class="text-xs text-[#9a9a9a] normal-case mt-1">{{ $order->created_at->format('d M Y, H:i') }} &middot; ke {{ $order->city_info['name'] ?? '-' }}</p>
                </div>
                @include('partials.status', ['status' => $order->status, 'proof' => $order->payment_proof])
            </div>
            @include('orders._tracking', ['order' => $order])
        </div>
    @endif
</div>
@endsection
