@php
    $p = $product ?? null;
    $tree = config('catalog.tree');
    $curCat = old('category', $p->category ?? array_key_first($tree));
    $curSub = old('subcategory', $p->subcategory ?? '');
@endphp
<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-5 max-w-2xl">
    @csrf
    @if($p) @method('PUT') @endif

    <div>
        <label class="label">Nama produk</label>
        <input type="text" name="name" value="{{ old('name', $p->name ?? '') }}" required class="field">
        @error('name') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="label">Brand</label>
            <input type="text" name="brand" value="{{ old('brand', $p->brand ?? '') }}" class="field">
            @error('brand') <span class="err">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="label">Berat (gram) &mdash; untuk ongkir</label>
            <input type="number" name="weight" value="{{ old('weight', $p->weight ?? 500) }}" min="1" required class="field">
            @error('weight') <span class="err">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="label">Kategori</label>
            <select name="category" id="catSel" required class="field">
                @foreach($tree as $key => $cat)
                    <option value="{{ $key }}" {{ $curCat === $key ? 'selected' : '' }}>{{ $cat['label'] }}</option>
                @endforeach
            </select>
            @error('category') <span class="err">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="label">Sub-kategori</label>
            <select name="subcategory" id="subSel" class="field"></select>
            @error('subcategory') <span class="err">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="label">Harga jual (Rp)</label>
            <input type="number" name="price" value="{{ old('price', isset($p) ? (int) $p->price : '') }}" min="0" required class="field">
            @error('price') <span class="err">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="label">Harga coret / sebelum diskon (opsional)</label>
            <input type="number" name="compare_price" value="{{ old('compare_price', $p->compare_price ?? '') }}" min="0" class="field">
            <span class="text-[11px] text-[#9a9a9a]">Isi lebih tinggi dari harga jual untuk menampilkan label Sale.</span>
            @error('compare_price') <span class="err">{{ $message }}</span> @enderror
        </div>
    </div>

    <div>
        <label class="label">Ukuran &amp; stok (opsional)</label>
        <input type="text" name="sizes_text" value="{{ old('sizes_text', $p->sizes_text ?? '') }}" placeholder="S:5, M:10, L:3, XL:2   atau   US 8:3, US 9:5" class="field">
        <span class="text-[11px] text-[#9a9a9a]">Format <b>ukuran:stok</b> dipisah koma. Jika diisi, total stok dihitung otomatis dari ukuran.</span>
        @error('sizes_text') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="label">Stok (untuk produk tanpa ukuran)</label>
        <input type="number" name="stock" value="{{ old('stock', $p->stock ?? 0) }}" min="0" class="field max-w-[10rem]">
        @error('stock') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="label">Deskripsi</label>
        <textarea name="description" rows="4" class="field">{{ old('description', $p->description ?? '') }}</textarea>
        @error('description') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="label">Foto produk @if($p && $p->image_url) (kosongkan jika tidak diganti) @endif</label>
        <div class="flex items-start gap-4">
            <div class="w-32 h-32 bg-[#f2f2f2] overflow-hidden shrink-0 flex items-center justify-center">
                <img id="imgPreview" src="{{ $p->image_url ?? '' }}" alt="" class="w-full h-full object-cover {{ ($p && $p->image_url) ? '' : 'hidden' }}">
                @unless($p && $p->image_url)<span class="text-[11px] text-[#b0b0b0]">Pratinjau</span>@endunless
            </div>
            <div class="flex-1">
                <input type="file" name="image" accept="image/*" data-preview="#imgPreview" class="field">
                <p class="text-[11px] text-[#9a9a9a] mt-2">Gunakan foto persegi (1:1) berlatar polos, minimal 1000 x 1000 px, maks. 4 MB.</p>
            </div>
        </div>
        @error('image') <span class="err">{{ $message }}</span> @enderror
    </div>

    <button type="submit" class="btn">{{ $p ? 'Simpan perubahan' : 'Tambah produk' }}</button>
</form>

<script>
(function () {
    var tree = @json(collect($tree)->map(fn ($c) => $c['children']));
    var cat = document.getElementById('catSel'), sub = document.getElementById('subSel');
    var current = @json($curSub);
    function fill() {
        sub.innerHTML = '<option value="">-</option>';
        var items = tree[cat.value] || {};
        Object.keys(items).forEach(function (k) {
            var o = document.createElement('option');
            o.value = k; o.textContent = items[k];
            if (k === current) o.selected = true;
            sub.appendChild(o);
        });
    }
    cat.addEventListener('change', function () { current = ''; fill(); });
    fill();
})();
</script>
