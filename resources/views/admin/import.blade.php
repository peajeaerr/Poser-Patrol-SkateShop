@extends('layouts.admin')
@section('title', 'IMPOR PRODUK | ADMIN')

@section('admin')
@php $result = session('import_result'); @endphp
<div class="mb-8">
    <a href="{{ route('admin.products') }}" class="text-xs text-[#8a8a8a] hover:text-black">&larr; Products</a>
    <h1 class="text-2xl md:text-3xl font-black tracking-tighter mt-2">Impor produk (CSV)</h1>
    <p class="text-xs text-[#8a8a8a] mt-1">Masukkan banyak produk sekaligus dari file Excel/CSV, misalnya dari daftar harga supplier Anda.</p>
</div>

@if($result)
    <div class="card p-5 mb-6">
        <p class="font-bold mb-1">Impor selesai</p>
        <p class="text-sm"><span class="text-emerald-600 font-bold">{{ $result['created'] }}</span> produk baru &middot; <span class="font-bold">{{ $result['updated'] }}</span> diperbarui &middot; <span class="{{ count($result['errors']) ? 'text-red-600' : '' }} font-bold">{{ count($result['errors']) }}</span> baris bermasalah</p>
        @if(count($result['errors']) > 0)
            <ul class="mt-3 text-xs text-red-700 space-y-1 list-disc pl-5">
                @foreach($result['errors'] as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        @endif
    </div>
@endif

<div class="grid lg:grid-cols-5 gap-6">
    <form action="{{ route('admin.products.import.store') }}" method="POST" enctype="multipart/form-data" class="card p-6 lg:col-span-2 h-fit space-y-4">
        @csrf
        <h2 class="font-bold">1. Unggah file</h2>
        <input type="file" name="file" accept=".csv,text/csv,text/plain" required class="field">
        @error('file') <span class="err">{{ $message }}</span> @enderror
        <button type="submit" class="btn !text-xs">Impor sekarang</button>
        <a href="{{ route('admin.products.template') }}" class="block text-center text-xs u-link hover:opacity-60">Unduh template CSV</a>
        <p class="text-[11px] text-[#9a9a9a]">Produk dengan nama yang sama akan diperbarui, bukan digandakan. Maksimal 3.000 baris.</p>
    </form>

    <div class="card p-6 lg:col-span-3">
        <h2 class="font-bold mb-4">2. Format kolom</h2>
        <div class="overflow-x-auto">
            <table class="tbl w-full text-[12px]">
                <thead><tr><th>Kolom</th><th>Wajib</th><th>Isi</th></tr></thead>
                <tbody>
                    <tr><td><b>name</b></td><td>Ya</td><td>Nama produk (kunci pembaruan)</td></tr>
                    <tr><td>brand</td><td></td><td>Nama brand</td></tr>
                    <tr><td><b>category</b></td><td>Ya</td><td>{{ implode(', ', \App\Support\Catalog::categoryKeys()) }}</td></tr>
                    <tr><td>subcategory</td><td></td><td>Slug sub-kategori, lihat daftar di bawah</td></tr>
                    <tr><td><b>price</b></td><td>Ya</td><td>Harga jual (angka, tanpa titik/Rp)</td></tr>
                    <tr><td>compare_price</td><td></td><td>Harga coret (menampilkan label Sale)</td></tr>
                    <tr><td>stock</td><td></td><td>Stok, untuk produk tanpa ukuran</td></tr>
                    <tr><td>sizes</td><td></td><td>Ukuran:stok dipisah <b>|</b> atau koma, contoh <code>S:5|M:10|L:3</code></td></tr>
                    <tr><td>weight</td><td></td><td>Berat gram (default 500), untuk ongkir</td></tr>
                    <tr><td>description</td><td></td><td>Deskripsi</td></tr>
                    <tr><td>image_url</td><td></td><td>Link foto (https://...). Boleh kosong, foto diunggah belakangan.</td></tr>
                </tbody>
            </table>
        </div>

        <h3 class="font-bold mt-6 mb-3 text-sm">Slug sub-kategori yang berlaku</h3>
        <div class="space-y-2 text-[12px]">
            @foreach(config('catalog.tree') as $ck => $cat)
                <p><b>{{ $ck }}</b> &rarr; <span class="text-[#6b6b6b]">{{ implode(', ', array_keys($cat['children'])) }}</span></p>
            @endforeach
        </div>
    </div>
</div>
@endsection
