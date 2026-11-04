@extends('welcome')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4 border-b border-zinc-800 pb-4">
    <h1 class="text-3xl font-black uppercase tracking-wider text-red-600">Katalog Produk</h1>
    
    <!-- Filter & Search Form -->
    <form action="{{ route('products.index') }}" method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" placeholder="Cari barang..." value="{{ request('search') }}" 
               class="bg-zinc-900 border border-zinc-700 text-white px-3 py-1.5 text-sm rounded focus:outline-none focus:border-red-600">
        
        <select name="category" class="bg-zinc-900 border border-zinc-700 text-white px-3 py-1.5 text-sm rounded focus:outline-none">
            <option value="">Semua Kategori</option>
            <option value="Deck" {{ request('category') == 'Deck' ? 'selected' : '' }}>Deck</option>
            <option value="Trucks" {{ request('category') == 'Trucks' ? 'selected' : '' }}>Trucks</option>
            <option value="Wheels" {{ request('category') == 'Wheels' ? 'selected' : '' }}>Wheels</option>
            <option value="Bearing" {{ request('category') == 'Bearing' ? 'selected' : '' }}>Bearing</option>
            <option value="Shoes" {{ request('category') == 'Shoes' ? 'selected' : '' }}>Shoes</option>
            <option value="Apparel" {{ request('category') == 'Apparel' ? 'selected' : '' }}>Apparel</option>
        </select>

        <button type="submit" class="bg-zinc-800 hover:bg-zinc-700 text-white px-4 py-1.5 text-sm font-bold uppercase rounded border border-zinc-600">
            Filter
        </button>
    </form>
</div>

<!-- Product Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($products as $product)
        <div class="bg-zinc-900 border border-zinc-800 hover:border-red-600 transition flex flex-col justify-between overflow-hidden rounded">
            <div>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-zinc-800 flex items-center justify-center text-zinc-600 font-bold">NO IMAGE</div>
                @endif
                <div class="p-4">
                    <span class="text-xs text-red-500 font-bold uppercase tracking-wider">{{ $product->category }} &bull; {{ $product->brand }}</span>
                    <h2 class="text-base font-bold text-white mt-1 line-clamp-2">{{ $product->name }}</h2>
                    <p class="text-red-500 font-black text-xl mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="text-xs text-zinc-400 mt-1">Stok: {{ $product->stock }}</p>
                </div>
            </div>
            
            <div class="p-4 bg-zinc-950 border-t border-zinc-800 flex flex-col gap-2">
                <!-- Tombol Detail (Dapat dilihat siapa saja) -->
                <a href="{{ route('products.show', $product->id) }}" class="text-xs bg-zinc-800 hover:bg-zinc-700 text-white px-3 py-2 font-bold w-full text-center rounded block">
                    Detail Produk
                </a>

                @auth
                    @if(Auth::user()->isAdmin())
                        <!-- Tombol Khusus Admin (Edit & Hapus) -->
                        <div class="flex gap-2">
                            <a href="{{ route('products.edit', $product->id) }}" class="text-xs bg-amber-600 hover:bg-amber-700 text-white px-3 py-2 font-bold w-full text-center rounded">
                                Edit
                            </a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="w-full" onsubmit="return confirm('Yakin hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs bg-red-700 hover:bg-red-800 text-white px-3 py-2 font-bold w-full text-center rounded">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- Tombol Tambah ke Keranjang untuk Customer -->
                        <a href="{{ route('cart.add', $product->id) }}" class="text-xs bg-red-600 hover:bg-red-700 text-white px-3 py-2 font-bold w-full text-center rounded block uppercase tracking-wider">
                            + Keranjang
                        </a>
                    @endif
                @else
                    <!-- Jika Belum Login / Guest, Diarahkan ke Login saat tekan + Keranjang -->
                    <a href="{{ route('login') }}" class="text-xs bg-red-600 hover:bg-red-700 text-white px-3 py-2 font-bold w-full text-center rounded block uppercase tracking-wider">
                        + Keranjang
                    </a>
                @endauth
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12 text-zinc-500">
            <p class="text-lg font-bold">Belum ada produk yang ditemukan.</p>
        </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $products->links() }}
</div>
@endsection