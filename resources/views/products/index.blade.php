@extends('welcome')

@section('content')
<div class="space-y-8">

    <!-- Header Katalog & Tombol Tambah Produk (Khusus Admin) -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-zinc-800 pb-4 gap-4">
        <div>
            <h1 class="text-3xl font-black uppercase text-red-600 tracking-tight">Katalog Skateboard</h1>
            <p class="text-xs text-zinc-400">Peralatan skateboard original & apparel resmi Poser Patrol Skateshop.</p>
        </div>

        @auth
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('products.create') }}" class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold uppercase px-4 py-2.5 rounded transition flex items-center gap-2">
                    ➕ Tambah Produk Baru
                </a>
            @endif
        @endauth
    </div>

    <!-- Grid Produk -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-zinc-900 border border-zinc-800 rounded-lg overflow-hidden flex flex-col justify-between group hover:border-zinc-700 transition">
                <div>
                    <!-- Gambar Produk -->
                    <div class="h-48 bg-zinc-950 overflow-hidden relative">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-zinc-700 text-xs font-bold uppercase">Tanpa Gambar</div>
                        @endif

                        <!-- Badge Stok -->
                        <span class="absolute top-2 right-2 text-[10px] font-bold uppercase px-2 py-0.5 rounded {{ $product->stock > 0 ? 'bg-zinc-900/80 text-zinc-300 border border-zinc-700' : 'bg-red-950 text-red-400 border border-red-800' }}">
                            {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Habis' }}
                        </span>
                    </div>

                    <!-- Detail Produk -->
                    <div class="p-4 space-y-2">
                        <span class="text-[10px] text-zinc-500 font-bold uppercase tracking-wider block">{{ $product->brand ?? 'Poser Patrol' }}</span>
                        <h2 class="text-sm font-bold text-white group-hover:text-red-500 transition line-clamp-1">{{ $product->name }}</h2>
                        <p class="text-xs text-zinc-400 line-clamp-2">{{ $product->description }}</p>
                    </div>
                </div>

                <div class="p-4 pt-0 space-y-3">
                    <div class="text-lg font-black text-red-500">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>

                    <!-- Tombol Aksi Berdasarkan Role -->
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <!-- Tombol Kelola Admin -->
                            <div class="flex gap-2 pt-2 border-t border-zinc-800">
                                <a href="{{ route('products.edit', $product->id) }}" class="flex-1 bg-amber-600/20 text-amber-400 hover:bg-amber-600 hover:text-white text-center text-xs font-bold uppercase py-1.5 rounded transition">
                                    Edit
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-red-600/20 text-red-500 hover:bg-red-600 hover:text-white text-xs font-bold uppercase py-1.5 rounded transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @else
                            <!-- Tombol Belanja Customer -->
                            @if($product->stock > 0)
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('cart.add', $product->id) }}" class="bg-zinc-800 hover:bg-zinc-700 text-white text-center text-xs font-bold uppercase py-2 rounded transition">
                                        + Keranjang
                                    </a>
                                    <a href="{{ route('cart.buyNow', $product->id) }}" class="bg-red-600 hover:bg-red-700 text-white text-center text-xs font-bold uppercase py-2 rounded transition">
                                        Beli
                                    </a>
                                </div>
                            @else
                                <button disabled class="w-full bg-zinc-800 text-zinc-600 text-xs font-bold uppercase py-2 rounded cursor-not-allowed">
                                    Stok Habis
                                </button>
                            @endif
                        @endif
                    @else
                        <!-- Pengunjung / Guest -->
                        @if($product->stock > 0)
                            <a href="{{ route('login') }}" class="block w-full bg-red-600 hover:bg-red-700 text-white text-center text-xs font-bold uppercase py-2 rounded transition">
                                Login Untuk Beli
                            </a>
                        @else
                            <button disabled class="w-full bg-zinc-800 text-zinc-600 text-xs font-bold uppercase py-2 rounded cursor-not-allowed">
                                Stok Habis
                            </button>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-span-full bg-zinc-900 border border-zinc-800 p-12 text-center rounded">
                <p class="text-zinc-500 font-bold uppercase">Belum ada produk yang tersedia di katalog.</p>
            </div>
        @endforelse
    </div>

    <!-- Link Pagination -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>

</div>
@endsection