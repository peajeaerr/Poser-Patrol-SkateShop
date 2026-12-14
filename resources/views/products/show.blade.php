@extends('layouts.app')
@section('title', $product->name . ' | Poser Patrol')

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
    $cityGroups = [];
    foreach (\App\Support\Shipping::cities() as $ck => $c) { $cityGroups[$c['province']][$ck] = $c; }
    ksort($cityGroups);
    $inStock = $product->stock > 0;
@endphp
<div class="px-4 md:px-6 pt-6">
    <nav class="text-[11px] text-[#9a9a9a] mb-5">
        <a href="{{ route('products.index') }}" class="hover:text-black">Home</a> &nbsp;/&nbsp;
        <a href="{{ route('products.index', ['category' => $product->category]) }}" class="hover:text-black">{{ \App\Support\Catalog::label($product->category) }}</a>
        @if($product->subcategory) &nbsp;/&nbsp; <a href="{{ route('products.index', ['category' => $product->category, 'subcategory' => $product->subcategory]) }}" class="hover:text-black">{{ \App\Support\Catalog::subLabel($product->category, $product->subcategory) }}</a> @endif
    </nav>

    <div class="md:flex gap-12 lg:gap-16">
        {{-- Foto --}}
        <div class="md:w-1/2 lg:w-3/5">
            <div class="relative aspect-square bg-[#f4f4f4] overflow-hidden !rounded-3xl">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-[#c4c4c4] text-xs">Tanpa foto</div>
                @endif
                <div class="absolute top-3 left-3 flex flex-col gap-1 items-start">
                    @if($product->on_sale)<span class="bg-black text-white text-[11px] font-bold px-3 py-1 uppercase rounded-full">-{{ $product->discount_percent }}%</span>@endif
                    @if($product->is_new)<span class="bg-white text-black border border-black text-[11px] font-bold px-3 py-1 uppercase rounded-full">Baru</span>@endif
                </div>
            </div>
        </div>

        {{-- Detail --}}
        <div class="md:w-1/2 lg:w-2/5 mt-8 md:mt-0">
            @if($product->brand)
                <a href="{{ route('products.index', ['brand' => [$product->brand]]) }}" class="text-[11px] uppercase tracking-widest text-[#9a9a9a] hover:text-black">{{ $product->brand }}</a>
            @endif
            <h1 class="text-2xl md:text-3xl font-black tracking-tighter leading-tight mt-1">{{ $product->name }}</h1>

            <a href="#reviews" class="inline-flex items-center gap-2 mt-3 text-xs hover:opacity-60">
                @include('partials.stars', ['value' => $product->reviews_avg_rating])
                <span class="text-[#6b6b6b]">{{ $product->reviews_count > 0 ? number_format($product->reviews_avg_rating, 1) . ' (' . $product->reviews_count . ' ulasan)' : 'Belum ada ulasan' }}</span>
            </a>

            <p class="mt-5 flex items-baseline gap-3">
                <span class="text-2xl font-black tracking-tighter">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @if($product->on_sale)<span class="text-[#9a9a9a] line-through">Rp {{ number_format($product->compare_price, 0, ',', '.') }}</span>@endif
            </p>

            {{-- Form beli --}}
            @if($isAdmin)
                <div class="mt-8 space-y-2">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn">Edit produk</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-light">Hapus produk</button>
                    </form>
                </div>
            @else
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-7" id="buyForm">
                    @csrf
                    @if($product->has_sizes)
                        <div class="mb-6">
                            <div class="flex justify-between items-baseline mb-2">
                                <span class="label !mb-0">Pilih ukuran</span>
                                @if(!$inStock)<span class="text-xs text-red-600">Semua ukuran habis</span>@endif
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($product->sizes as $s)
                                    @php $ok = ($s['stock'] ?? 0) > 0; @endphp
                                    <label class="{{ $ok ? 'cursor-pointer' : 'cursor-not-allowed' }}">
                                        <input type="radio" name="size" value="{{ $s['size'] }}" class="peer sr-only" {{ $ok ? '' : 'disabled' }}>
                                        <span class="block min-w-[3.25rem] text-center px-3 py-3 border rounded-xl text-xs font-bold {{ $ok ? 'border-[#d6d6d6] hover:border-black peer-checked:bg-black peer-checked:text-white peer-checked:border-black peer-checked:shadow-md transition' : 'border-[#ececec] text-[#c4c4c4] line-through' }}">{{ $s['size'] }}</span>
                                        @if($ok && $s['stock'] <= 3)<span class="block text-center text-[10px] text-amber-600 mt-0.5">sisa {{ $s['stock'] }}</span>@endif
                                    </label>
                                @endforeach
                            </div>
                            @if(session('error') && str_contains(session('error'), 'ukuran'))<span class="err">{{ session('error') }}</span>@endif
                        </div>
                    @endif

                    <div class="flex items-center gap-3 mb-4">
                        <span class="label !mb-0">Jumlah</span>
                        <input type="number" name="qty" id="qty" value="1" min="1" max="{{ max(1, $product->stock) }}" class="field !w-20 !py-2.5 text-center">
                        <span class="text-xs {{ $inStock ? 'text-emerald-600' : 'text-red-600' }}">{{ $inStock ? 'Stok tersedia' : 'Stok habis' }}</span>
                    </div>

                    @if($inStock)
                        <div class="space-y-2">
                            <button type="submit" class="btn">Tambah ke keranjang</button>
                            <button type="submit" formaction="{{ route('cart.buyNow', $product->id) }}" class="btn btn-outline">Beli sekarang</button>
                        </div>
                    @else
                        <span class="block btn btn-light cursor-not-allowed text-[#9a9a9a]">Stok habis</span>
                    @endif
                </form>

                @auth
                    <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="text-xs flex items-center gap-2 hover:opacity-60">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="{{ $wishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>
                            {{ $wishlisted ? 'Hapus dari wishlist' : 'Simpan ke wishlist' }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mt-3 inline-block text-xs u-link hover:opacity-60">Login untuk membeli &amp; menyimpan wishlist</a>
                @endauth
            @endif

            <div class="mt-6 grid grid-cols-3 gap-2 text-center text-[11px] leading-tight">
                <div class="bg-[#f6f6f6] rounded-xl p-3"><span class="block font-bold mb-0.5">Kirim dari</span>Jakarta Selatan</div>
                <div class="bg-[#f6f6f6] rounded-xl p-3"><span class="block font-bold mb-0.5">Lacak paket</span>sampai tujuan</div>
                <div class="bg-[#f6f6f6] rounded-xl p-3"><span class="block font-bold mb-0.5">Bantuan</span>WhatsApp</div>
            </div>

            {{-- Estimasi pengiriman --}}
            <div class="mt-9 border border-[#e6e6e6] rounded-2xl bg-[#fafafa] p-5" id="shipBox">
                <h3 class="font-bold text-xs uppercase tracking-wide mb-1">Estimasi Pengiriman</h3>
                <p class="text-xs text-[#6b6b6b] mb-4">Dikirim dari <b class="text-black">{{ config('shipping.origin.city') }}</b>. Pilih kota tujuan Anda.</p>
                <select id="shipCity" class="field !py-3">
                    <option value="">Pilih kota tujuan...</option>
                    @foreach($cityGroups as $prov => $list)
                        <optgroup label="{{ $prov }}">
                            @foreach($list as $ck => $c)
                                <option value="{{ $ck }}">{{ $c['name'] }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                <div id="shipResult" class="mt-4 text-xs"></div>
            </div>

            {{-- Deskripsi --}}
            @if($product->description)
                <div class="mt-9">
                    <h3 class="font-bold text-xs uppercase tracking-wide mb-2">Deskripsi</h3>
                    <p class="text-sm text-[#444] leading-relaxed">{{ $product->description }}</p>
                </div>
            @endif

            <dl class="mt-7 text-xs divide-y divide-[#f0f0f0] border-y border-[#f0f0f0]">
                <div class="flex justify-between py-2.5"><dt class="text-[#9a9a9a]">Brand</dt><dd>{{ $product->brand ?: '-' }}</dd></div>
                <div class="flex justify-between py-2.5"><dt class="text-[#9a9a9a]">Kategori</dt><dd>{{ \App\Support\Catalog::label($product->category) }}@if($product->subcategory) / {{ \App\Support\Catalog::subLabel($product->category, $product->subcategory) }}@endif</dd></div>
                <div class="flex justify-between py-2.5"><dt class="text-[#9a9a9a]">Berat</dt><dd>{{ number_format($product->weight, 0, ',', '.') }} gram</dd></div>
            </dl>
        </div>
    </div>

    {{-- ULASAN --}}
    <section id="reviews" class="mt-20 pt-10 border-t border-[#ececec] max-w-4xl">
        <h2 class="sec-title text-xl md:text-2xl font-black tracking-tighter uppercase mb-8">Ulasan</h2>

        <div class="flex items-center gap-4 mb-8">
            <span class="text-4xl font-black tracking-tighter">{{ $product->reviews_count > 0 ? number_format($product->reviews_avg_rating, 1) : '-' }}</span>
            <div>
                @include('partials.stars', ['value' => $product->reviews_avg_rating])
                <p class="text-xs text-[#9a9a9a] mt-1">{{ $product->reviews_count }} ulasan</p>
            </div>
        </div>

        @auth
            @if(!$isAdmin)
                <form action="{{ route('reviews.store', $product->id) }}" method="POST" class="border border-[#e6e6e6] rounded-2xl p-5 mb-10 space-y-4">
                    @csrf
                    <h3 class="font-bold text-xs uppercase tracking-wide">{{ $myReview ? 'Ubah ulasan Anda' : 'Tulis ulasan' }}</h3>
                    <div>
                        <span class="label">Penilaian</span>
                        <div class="flex gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer">
                                    <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" {{ (int) old('rating', $myReview->rating ?? 0) === $i ? 'checked' : '' }}>
                                    <span class="block px-3 py-1.5 border border-[#d6d6d6] rounded-lg text-xs font-bold peer-checked:bg-black peer-checked:text-white peer-checked:border-black">{{ $i }} &#9733;</span>
                                </label>
                            @endfor
                        </div>
                        @error('rating') <span class="err">{{ $message }}</span> @enderror
                    </div>
                    <div><label class="label">Judul (opsional)</label><input type="text" name="title" value="{{ old('title', $myReview->title ?? '') }}" maxlength="100" class="field"></div>
                    <div>
                        <label class="label">Ulasan</label>
                        <textarea name="body" rows="3" class="field">{{ old('body', $myReview->body ?? '') }}</textarea>
                        @error('body') <span class="err">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="btn !w-auto px-8 !py-3 !text-xs">Kirim ulasan</button>
                </form>
            @endif
        @else
            <p class="text-xs text-[#6b6b6b] mb-8"><a href="{{ route('login') }}" class="u-link text-black">Login</a> untuk menulis ulasan.</p>
        @endauth

        <div class="divide-y divide-[#f0f0f0]">
            @forelse($reviews as $r)
                <article class="py-5">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">@include('partials.stars', ['value' => $r->rating]) @if($r->title)<span class="font-bold">{{ $r->title }}</span>@endif</div>
                        <span class="text-[11px] text-[#9a9a9a]">{{ $r->created_at->format('d M Y') }}</span>
                    </div>
                    <p class="text-sm text-[#444] mt-2 leading-relaxed">{{ $r->body }}</p>
                    <p class="text-[11px] text-[#9a9a9a] mt-2">{{ $r->user->name ?? 'Pelanggan' }}
                        @auth @if($r->user_id === auth()->id())
                            &middot; <form action="{{ route('reviews.destroy', $r->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus ulasan?')">@csrf @method('DELETE')<button class="u-link hover:text-black">Hapus</button></form>
                        @endif @endauth
                    </p>
                </article>
            @empty
                <p class="text-xs text-[#9a9a9a] py-6">Belum ada ulasan untuk produk ini.</p>
            @endforelse
        </div>
    </section>

    {{-- Terkait --}}
    @if($related->count() > 0)
        <section class="mt-20">
            <h2 class="sec-title text-xl md:text-2xl font-black tracking-tighter uppercase mb-8">Produk Terkait</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-3 gap-y-10">
                @foreach($related as $product)@include('partials.product-card', ['product' => $product])@endforeach
            </div>
        </section>
    @endif
</div>

<script>
(function () {
    var sel = document.getElementById('shipCity'), box = document.getElementById('shipResult'), qty = document.getElementById('qty');
    if (!sel) return;
    var rp = function (n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); };
    function load() {
        try { if (sel.value) localStorage.setItem('pp_city', sel.value); } catch (e) {}
        if (!sel.value) { box.innerHTML = ''; return; }
        box.innerHTML = '<span class="text-[#9a9a9a]">Menghitung...</span>';
        var q = qty ? Math.max(1, parseInt(qty.value || '1', 10)) : 1;
        fetch('{{ route('shipping.estimate') }}?city=' + encodeURIComponent(sel.value) + '&product_id={{ $product->id }}&qty=' + q)
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.error) { box.textContent = d.error; return; }
                var html = '<p class="mb-3 text-[#6b6b6b]">Ke <b class="text-black">' + d.city + '</b>, ' + d.province + ' &middot; zona ' + d.zone + '</p>';
                html += '<div class="space-y-2 mb-5">';
                d.options.forEach(function (o) {
                    html += '<div class="flex justify-between items-center border border-[#ececec] px-4 py-3"><div><b>' + o.label + '</b><br><span class="text-[#6b6b6b]">Tiba ' + o.eta + ' (' + o.min + '-' + o.max + ' hari kerja)</span></div><b>' + (o.cost === 0 ? 'GRATIS' : rp(o.cost)) + '</b></div>';
                });
                html += '</div><p class="font-bold uppercase tracking-wide text-[11px] mb-3">Perkiraan rute transit</p><ol class="relative border-l border-[#d6d6d6] ml-1.5 space-y-3">';
                d.route.forEach(function (s, i) {
                    var last = i === d.route.length - 1;
                    html += '<li class="pl-5 relative"><span class="absolute -left-[5px] top-1 w-2.5 h-2.5 rounded-full ' + (i === 0 || last ? 'bg-black' : 'bg-white border border-black') + '"></span>' + s + '</li>';
                });
                html += '</ol>';
                if (d.free_min > 0) html += '<p class="mt-4 text-[#9a9a9a]">Gratis ongkir Reguler untuk belanja ' + rp(d.free_min) + ' ke atas. Estimasi bersifat perkiraan.</p>';
                box.innerHTML = html;
            })
            .catch(function () { box.textContent = 'Gagal memuat estimasi. Coba lagi.'; });
    }
    sel.addEventListener('change', load);
    if (qty) qty.addEventListener('change', function () { if (sel.value) load(); });
    try { var saved = localStorage.getItem('pp_city'); if (saved && sel.querySelector('option[value="' + saved + '"]')) { sel.value = saved; load(); } } catch (e) {}
})();
</script>
@endsection
