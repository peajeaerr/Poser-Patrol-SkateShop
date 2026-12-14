@extends('layouts.app')
@section('title', 'WISHLIST | POSER PATROL')

@section('content')
<div class="bg-[#f5f5f5] min-h-[60vh]"><div class="px-4 md:px-6 pt-8 pb-16">
    <h1 class="sec-title text-2xl md:text-4xl font-black tracking-tighter uppercase mb-4">Wishlist</h1>
    <p class="text-xs text-[#9a9a9a] mb-10">{{ $products->count() }} produk tersimpan</p>

    @if($products->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-5 gap-x-3 gap-y-10">
            @foreach($products as $product)@include('partials.product-card', ['product' => $product])@endforeach
        </div>
    @else
        <div class="py-24 text-center">
            <p class="font-bold mb-2">Wishlist Anda masih kosong</p>
            <p class="text-xs text-[#9a9a9a] mb-6">Tekan ikon hati pada produk untuk menyimpannya di sini.</p>
            <a href="{{ route('products.index') }}" class="btn !w-auto inline-block px-10 !py-3 !text-xs">Mulai belanja</a>
        </div>
    @endif
</div></div>
@endsection
