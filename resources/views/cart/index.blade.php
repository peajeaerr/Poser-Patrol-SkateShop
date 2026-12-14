@extends('layouts.app')
@section('title', 'KERANJANG | POSER PATROL')

@section('content')
@php
    $total = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
    $free  = (int) config('shipping.free_shipping_min');
@endphp
<div class="px-4 md:px-6 pt-10 max-w-6xl">
    <h1 class="text-2xl md:text-4xl font-black tracking-tighter uppercase mb-10">Keranjang</h1>

    @if(count($cart) > 0)
        <div class="md:flex gap-12">
            <div class="flex-1 min-w-0">
                @foreach($cart as $key => $item)
                    @php
                        $src = $item['image'] ?? null;
                        if ($src && !\Illuminate\Support\Str::startsWith($src, ['http', '/'])) { $src = asset('storage/' . $src); }
                        $pid = $item['product_id'] ?? null;
                    @endphp
                    <div class="flex gap-4 py-6 border-t border-[#ececec]">
                        <a href="{{ $pid ? route('products.show', $pid) : '#' }}" class="w-24 h-24 bg-[#f4f4f4] shrink-0 overflow-hidden block">
                            @if($src)<img src="{{ $src }}" alt="" class="w-full h-full object-cover">@endif
                        </a>
                        <div class="flex-1 min-w-0">
                            <a href="{{ $pid ? route('products.show', $pid) : '#' }}" class="font-bold hover:opacity-60 block">{{ $item['name'] }}</a>
                            @if(!empty($item['part']))<span class="inline-block mt-1 text-[10px] font-bold uppercase bg-black text-white px-2 py-0.5 rounded-full">{{ $item['part'] }}</span>@endif
                            @if(!empty($item['size']))<p class="text-xs text-[#6b6b6b] mt-1">Ukuran: <b class="text-black">{{ $item['size'] }}</b></p>@endif
                            <p class="text-xs text-[#6b6b6b] mt-1">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>

                            <div class="flex items-center gap-4 mt-3">
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-1">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $key }}">
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="field !w-16 !py-2 text-center">
                                    <button type="submit" class="text-xs px-2 hover:opacity-50 u-link">Update</button>
                                </form>
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $key }}">
                                    <button type="submit" class="text-xs u-link text-[#9a9a9a] hover:text-black">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <div class="font-bold text-right shrink-0">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</div>
                    </div>
                @endforeach
                <div class="border-t border-[#ececec] pt-6"><a href="{{ route('products.index') }}" class="text-xs hover:opacity-50">&larr; Lanjut belanja</a></div>
            </div>

            <aside class="md:w-80 mt-10 md:mt-0 h-fit md:sticky md:top-40">
                <div class="border border-[#e6e6e6] p-6">
                    <h2 class="font-bold uppercase text-xs tracking-wide mb-5">Ringkasan</h2>
                    <div class="flex justify-between mb-2"><span>Subtotal</span><span class="font-bold">Rp {{ number_format($total, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-[#6b6b6b] text-xs mb-5"><span>Ongkir</span><span>Dihitung di checkout</span></div>
                    @if($free > 0)
                        @php $left = max(0, $free - $total); @endphp
                        <div class="mb-5 text-xs">
                            @if($left > 0)
                                <p class="mb-2 text-[#6b6b6b]">Belanja <b class="text-black">Rp {{ number_format($left, 0, ',', '.') }}</b> lagi untuk gratis ongkir Reguler.</p>
                            @else
                                <p class="mb-2 text-emerald-600 font-bold">Anda mendapat gratis ongkir Reguler!</p>
                            @endif
                            <div class="h-1 bg-[#ececec]"><div class="h-1 bg-black" style="width: {{ min(100, round($total / $free * 100)) }}%"></div></div>
                        </div>
                    @endif
                    <a href="{{ route('checkout') }}" class="btn">Checkout</a>
                </div>
            </aside>
        </div>
    @else
        <div class="py-20 text-center">
            <p class="font-bold mb-2">Keranjang Anda kosong</p>
            <p class="text-xs text-[#9a9a9a] mb-6">Temukan deck, sepatu, dan perlengkapan favorit Anda.</p>
            <a href="{{ route('products.index') }}" class="btn !w-auto inline-block px-10 !py-3 !text-xs">Mulai belanja</a>
        </div>
    @endif
</div>
@endsection
