@extends('layouts.admin')
@section('title', 'PRODUCTS | ADMIN')

@section('admin')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <p class="text-[11px] uppercase font-bold text-[#9a9a9a] mb-1">Katalog</p>
        <h1 class="text-2xl md:text-3xl font-black tracking-tighter">Products</h1>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.products.import') }}" class="btn btn-light !w-auto px-6 !py-3 !text-xs">Impor CSV</a>
        <a href="{{ route('products.create') }}" class="btn !w-auto px-6 !py-3 !text-xs">+ Add product</a>
    </div>
</div>

<form method="GET" class="flex flex-wrap gap-2 mb-6">
    <input type="text" name="q" value="{{ $search }}" placeholder="Cari produk" class="field !py-2 w-64">
    <select name="category" class="field !py-2 w-44" onchange="this.form.submit()">
        <option value="">Semua kategori</option>
        @foreach(config('catalog.tree') as $key => $cat)
            <option value="{{ $key }}" {{ $category === $key ? 'selected' : '' }}>{{ $cat['label'] }}</option>
        @endforeach
    </select>
    <button class="btn btn-light !w-auto !py-2 px-5 !text-xs">Filter</button>
</form>

<div class="card overflow-x-auto">
    <table class="tbl w-full text-[13px] min-w-[720px] [&_th]:px-4 [&_td]:px-4">
        <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse($products as $p)
            <tr class="align-middle">
                <td>
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-[#f2f2f2] shrink-0 overflow-hidden">
                            @if($p->image_url)<img src="{{ $p->image_url }}" alt="" class="w-full h-full object-cover">@endif
                        </div>
                        <div class="min-w-0">
                            <a href="{{ route('products.show', $p->id) }}" class="font-bold hover:opacity-60 block truncate">{{ $p->name }}</a>
                            <span class="text-[11px] text-[#9a9a9a]">{{ $p->brand }}</span>
                        </div>
                    </div>
                </td>
                <td class="text-[#6b6b6b]">{{ \App\Support\Catalog::label($p->category) }}@if($p->subcategory) <span class="text-[#b0b0b0]">/ {{ \App\Support\Catalog::subLabel($p->category, $p->subcategory) }}</span>@endif</td>
                <td class="font-bold">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                <td>
                    <span class="text-[11px] font-bold px-2 py-1 {{ $p->stock <= 0 ? 'bg-red-50 text-red-700' : ($p->stock <= 3 ? 'bg-amber-50 text-amber-700' : 'bg-neutral-100 text-neutral-700') }}">{{ $p->stock <= 0 ? 'Habis' : $p->stock }}</span>
                </td>
                <td class="text-right whitespace-nowrap">
                    <a href="{{ route('products.edit', $p->id) }}" class="underline underline-offset-4 hover:opacity-60 mr-4">Edit</a>
                    <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:opacity-60 normal-case font-medium">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-[#9a9a9a] py-10 text-center">Produk tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-8 text-xs">{{ $products->links() }}</div>
@endsection
