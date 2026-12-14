@extends('layouts.app')
@section('title', 'ORDERS | POSER PATROL')

@section('content')
<div class="px-4 md:px-6 pt-10 max-w-4xl">
    <h1 class="text-xl md:text-3xl font-black tracking-tighter mb-10">Orders</h1>

    @forelse($orders as $order)
        <a href="{{ route('orders.show', $order->id) }}" class="block border-t border-black py-6 group">
            <div class="flex flex-wrap justify-between items-start gap-3 mb-5">
                <div>
                    <span class="block group-hover:opacity-50 transition">{{ $order->order_number }}</span>
                    <span class="text-xs text-[#9a9a9a]">{{ $order->created_at->format('d M Y, H:i') }} &middot; {{ $order->payment_label }}</span>
                </div>
                @include('partials.status', ['status' => $order->status, 'proof' => $order->payment_proof])
            </div>

            <div class="flex items-center justify-between gap-6">
                <div class="flex -space-x-2">
                    @foreach($order->items->take(4) as $item)
                        <div class="w-14 h-14 bg-[#f2f2f2] border-2 border-white overflow-hidden">
                            @if($item->product && $item->product->image_url)<img src="{{ $item->product->image_url }}" alt="" class="w-full h-full object-cover">@endif
                        </div>
                    @endforeach
                    @if($order->items->count() > 4)
                        <div class="w-14 h-14 bg-[#f2f2f2] border-2 border-white flex items-center justify-center text-xs">+{{ $order->items->count() - 4 }}</div>
                    @endif
                </div>
                <div class="text-right">
                    <span class="block">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                    <span class="text-xs underline underline-offset-4">
                        {{ $order->status === 'pending' && !$order->payment_proof && $order->payment_type !== 'cod' ? 'Bayar sekarang' : 'Lihat detail' }} &rarr;
                    </span>
                </div>
            </div>
        </a>
    @empty
        <p class="text-[#9a9a9a] text-xs mb-8">Belum ada pesanan.</p>
        <a href="{{ route('products.index') }}" class="btn !w-auto inline-block px-10">Web Shop</a>
    @endforelse
</div>
@endsection
