@extends('welcome')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <a href="{{ route('products.index') }}" class="text-xs font-bold text-zinc-400 hover:text-white uppercase transition inline-block">← Kembali ke Katalog</a>

    <div class="bg-zinc-900 border border-zinc-800 rounded-lg overflow-hidden grid grid-cols-1 md:grid-cols-2 gap-6 p-6">
        <!-- Gambar Produk -->
        <div class="bg-zinc-950 rounded overflow-hidden h-80 flex items-center justify-center border border-zinc-800">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            @else
                <span class="text-zinc-600 font-bold uppercase text-xs">Tanpa Gambar</span>
            @endif
        </div>

        <!-- Detail & Tombol Beli -->
        <div class="flex flex-col justify-between space-y-4">
            <div class="space-y-3">
                <span class="text-xs text-zinc-500 font-bold uppercase tracking-wider block">{{ $product->brand ?? 'Poser Patrol' }}</span>
                <h1 class="text-2xl font-black text-white uppercase tracking-tight">{{ $product->name }}</h1>
                <div class="text-2xl font-black text-red-500">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>
                <div class="text-xs text-zinc-400 space-y-1 pt-2 border-t border-zinc-800">
                    <span class="block"><strong>Status Stok:</strong> 
                        <span class="{{ $product->stock > 0 ? 'text-green-500' : 'text-red-500' }} font-bold">
                            {{ $product->stock > 0 ? 'Tersedia (' . $product->stock . ' unit)' : 'Habis' }}
                        </span>
                    </span>
                </div>
                <p class="text-xs text-zinc-300 pt-2 leading-relaxed">
                    {{ $product->description ?? 'Tidak ada deskripsi untuk produk ini.' }}
                </p>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-4 border-t border-zinc-800">
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('products.edit', $product->id) }}" class="block w-full bg-amber-600 hover:bg-amber-700 text-white text-center text-xs font-bold uppercase py-3 rounded transition">
                            Edit Produk Ini
                        </a>
                    @else
                        @if($product->stock > 0)
                            <div class="grid grid-cols-2 gap-3">
                                <a href="{{ route('cart.add', $product->id) }}" class="bg-zinc-800 hover:bg-zinc-700 text-white text-center text-xs font-bold uppercase py-3 rounded transition">
                                    + Keranjang
                                </a>
                                <a href="{{ route('cart.buyNow', $product->id) }}" class="bg-red-600 hover:bg-red-700 text-white text-center text-xs font-bold uppercase py-3 rounded transition">
                                    Beli Langsung
                                </a>
                            </div>
                        @else
                            <button disabled class="w-full bg-zinc-800 text-zinc-600 text-xs font-bold uppercase py-3 rounded cursor-not-allowed">
                                Stok Habis
                            </button>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block w-full bg-red-600 hover:bg-red-700 text-white text-center text-xs font-bold uppercase py-3 rounded transition">
                        Login Untuk Membeli
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection