@extends('welcome')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex justify-between items-center border-b border-zinc-800 pb-3">
        <h1 class="text-2xl font-black uppercase text-amber-500">Edit Produk</h1>
        <a href="{{ route('products.index') }}" class="text-xs font-bold text-zinc-400 hover:text-white uppercase transition">← Kembali</a>
    </div>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="bg-zinc-900 border border-zinc-800 rounded p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-amber-500 focus:outline-none">
            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Brand / Merek</label>
                <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-amber-500 focus:outline-none">
                @error('brand') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" required class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-amber-500 focus:outline-none">
                @error('price') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Jumlah Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-amber-500 focus:outline-none">
            @error('stock') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Deskripsi Produk</label>
            <textarea name="description" rows="4" class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-amber-500 focus:outline-none">{{ old('description', $product->description) }}</textarea>
            @error('description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Foto Produk Saat Ini</label>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="w-20 h-20 object-cover rounded border border-zinc-700 mb-2">
            @endif
            <input type="file" name="image" accept="image/*" class="w-full bg-zinc-950 border border-zinc-800 text-zinc-400 text-xs p-2 rounded focus:outline-none">
            <span class="text-[10px] text-zinc-500 block mt-1">Biarkan kosong jika tidak ingin mengganti foto.</span>
            @error('image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold uppercase py-3 rounded text-xs tracking-wider transition">
                Update Produk
            </button>
        </div>
    </form>
</div>
@endsection