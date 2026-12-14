@extends('layouts.app')
@section('title', ($isHome ? 'Poser Patrol Skateshop | Skateboard, Sepatu, Pakaian & Aksesori' : $title . ' | Poser Patrol'))

@section('content')

@if($isHome)
    {{-- HERO --}}
    <section class="relative w-full h-[72vh] min-h-[440px] overflow-hidden bg-black rounded-b-[2rem] md:rounded-b-[3rem]">
        <img src="{{ \App\Support\SiteImage::url('hero') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-90">
        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-6 md:p-12 text-white flex flex-col md:flex-row md:items-end md:justify-between gap-8">
            <div>
                <p class="fade-up inline-block bg-white/15 backdrop-blur text-white border border-white/30 text-[11px] font-bold uppercase tracking-widest px-3 py-1.5 rounded-full mb-4">Jakarta Selatan &middot; Kirim ke seluruh Indonesia</p>
                <h1 class="fade-up d1 text-5xl md:text-8xl font-black tracking-tighter leading-[0.9] uppercase">Poser Patrol<br>Skateshop</h1>
            </div>
            <div class="fade-up d2 flex gap-2">
                <a href="{{ route('products.index', ['category' => 'skateboards']) }}" class="bg-white text-black px-8 py-4 rounded-xl font-extrabold uppercase text-xs hover:bg-black hover:text-white transition">Skateboards</a>
                <a href="{{ route('products.index', ['sale' => 1]) }}" class="border border-white text-white px-8 py-4 rounded-xl font-extrabold uppercase text-xs hover:bg-white hover:text-black transition">Sale</a>
            </div>
        </div>
    </section>

    {{-- STRIP BERJALAN --}}
    <div class="bg-black text-white overflow-hidden border-y border-white/10 mt-8">
        <div class="marquee py-3 text-sm font-black uppercase tracking-widest">
            @for($i = 0; $i < 2; $i++)
                <div class="flex shrink-0 items-center gap-8 pr-8">
                    @foreach(['Skateboards', 'Shoes', 'Clothing', 'Protective Gear', 'Accessories', 'Sale', 'New Arrivals', 'Jakarta Selatan'] as $w)
                        <span>{{ $w }}</span><span class="text-white/40">&#10022;</span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    {{-- BANNER TILES --}}
    <section class="reveal grid grid-cols-1 md:grid-cols-2 gap-3 p-3 md:p-4">
        @foreach([['skateboards', 'skate', 'Skateboards', 'Deck, trucks, wheels, dan semua part'], ['clothing', 'apparel', 'Clothing', 'Tee, hoodie, jaket, dan celana']] as [$ck, $img, $label, $sub])
            <a href="{{ route('products.index', ['category' => $ck]) }}" class="group relative block h-[48vh] md:h-[60vh] overflow-hidden bg-black rounded-3xl">
                <img src="{{ \App\Support\SiteImage::url($img, 1400) }}" alt="{{ $label }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-[1.2s] ease-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                <div class="absolute bottom-6 left-6 md:bottom-10 md:left-10 text-white">
                    <span class="block text-3xl md:text-5xl font-black tracking-tighter uppercase">{{ $label }}</span><span class="inline-block mt-3 bg-white text-black text-[11px] font-extrabold uppercase px-4 py-2 rounded-full group-hover:bg-black group-hover:text-white transition">Belanja &rarr;</span>
                    <span class="text-xs opacity-80">{{ $sub }}</span>
                </div>
            </a>
        @endforeach
    </section>

    <div class="bg-[#f5f5f5] mt-1 pt-14 pb-20">
    {{-- POPULAR CATEGORIES --}}
    <section class="reveal px-4 md:px-6">
        <div class="flex items-baseline justify-between mb-8">
            <h2 class="sec-title text-xl md:text-2xl font-black tracking-tighter uppercase">Kategori Populer</h2>
            <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="text-xs u-link">Semua produk</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
            @foreach($popular as $p)
                <a href="{{ route('products.index', ['category' => $p['cat'], 'subcategory' => $p['sub']]) }}" class="group block text-center bg-white rounded-2xl p-2 border border-[#ececec] hover:border-black lift">
                    <div class="aspect-square bg-[#f4f4f4] overflow-hidden">
                        @if($p['image'])<img src="{{ $p['image'] }}" alt="{{ $p['label'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">@endif
                    </div>
                    <span class="block my-3 text-xs font-bold uppercase tracking-wide">{{ $p['label'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- FEATURED BRANDS --}}
    <section class="reveal px-4 md:px-6 mt-20">
        <div class="flex items-baseline justify-between mb-5">
            <h2 class="sec-title text-xl md:text-2xl font-black tracking-tighter uppercase">Brand</h2>
            <a href="{{ route('brands') }}" class="text-xs u-link">Semua brand</a>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach($brandList as $b)
                <a href="{{ route('products.index', ['brand' => [$b]]) }}" class="bg-white border border-[#e0e0e0] rounded-full hover:border-black hover:bg-black hover:text-white hover:-translate-y-0.5 transition px-5 py-3 font-bold uppercase text-xs tracking-wide">{{ $b }}</a>
            @endforeach
        </div>
    </section>

    {{-- NEW ITEMS --}}
    <section class="reveal px-4 md:px-6 mt-20">
        <div class="flex items-baseline justify-between mb-6">
            <h2 class="sec-title text-xl md:text-2xl font-black tracking-tighter uppercase">Produk Terbaru</h2>
            <a href="{{ route('products.index', ['new' => 1]) }}" class="text-xs u-link">Lihat semua</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-x-3 gap-y-10">
            @foreach($newArrivals as $product)@include('partials.product-card', ['product' => $product])@endforeach
        </div>
    </section>

    {{-- BANNER PROMO (foto) --}}
    <section class="reveal px-4 md:px-6 mt-20 grid md:grid-cols-2 gap-4">
        @foreach([['sale', 'skate', 'Penawaran spesial', 'Sale', 'Harga turun untuk produk pilihan, stok terbatas.', 'Lihat sale'], ['new', 'hero', 'Baru masuk', 'New Arrivals', 'Produk terbaru dalam 30 hari terakhir.', 'Lihat produk']] as [$flag, $img, $eyebrow, $head, $desc, $cta])
            <a href="{{ route('products.index', [$flag => 1]) }}" class="group relative block overflow-hidden rounded-3xl bg-black text-white min-h-[260px] md:min-h-[340px] lift">
                <img src="{{ \App\Support\SiteImage::url($img, 1400) }}" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-[1.2s] ease-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-black/10"></div>
                <div class="absolute inset-0 p-8 md:p-10 flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-white/80">{{ $eyebrow }}</span>
                    <div>
                        <h3 class="text-4xl md:text-6xl font-black tracking-tighter uppercase leading-none">{{ $head }}</h3>
                        <p class="mt-2 text-sm text-white/80 max-w-xs">{{ $desc }}</p>
                        <span class="inline-block mt-5 bg-white text-black text-[11px] font-extrabold uppercase px-5 py-2.5 rounded-full group-hover:bg-black group-hover:text-white transition">{{ $cta }} &rarr;</span>
                    </div>
                </div>
            </a>
        @endforeach
    </section>

    {{-- KEUNGGULAN --}}
    <section class="reveal px-4 md:px-6 mt-20">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach([
                ['Kirim dari Jakarta Selatan', 'Dikirim ke seluruh Indonesia dengan estimasi tiba yang jelas.', 'M3 7h11v9H3zM14 10h4l3 3v3h-7zM7 19a2 2 0 1 0 0-.01M17 19a2 2 0 1 0 0-.01'],
                ['Lacak sampai tujuan', 'Lihat posisi paket dan titik transit seperti di marketplace.', 'M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11zM12 12a2 2 0 1 0 0-.01'],
                ['Bayar mudah', 'QRIS, transfer bank, atau COD. Unggah bukti bayar langsung di web.', 'M3 6h18v12H3zM3 10h18M7 15h3'],
                ['Bantuan WhatsApp', 'Bingung ukuran atau stok? Hubungi ' . config('site.phone_display') . '.', 'M21 12a8 8 0 0 1-11.6 7.1L3 21l1.9-6.4A8 8 0 1 1 21 12z'],
            ] as [$h, $t, $icon])
                <div class="bg-white rounded-2xl border border-[#ececec] p-6 lift">
                    <span class="w-12 h-12 rounded-full bg-black text-white flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                    </span>
                    <h3 class="font-bold mb-1">{{ $h }}</h3>
                    <p class="text-xs text-[#6b6b6b] leading-relaxed">{{ $t }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- SALE --}}
    @if($saleItems->count() > 0)
        <section class="reveal px-4 md:px-6 mt-20">
            <div class="flex items-baseline justify-between mb-6">
                <h2 class="sec-title text-xl md:text-2xl font-black tracking-tighter uppercase">Sale</h2>
                <a href="{{ route('products.index', ['sale' => 1]) }}" class="text-xs u-link">Semua produk sale</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-3 gap-y-10">
                @foreach($saleItems as $product)@include('partials.product-card', ['product' => $product])@endforeach
            </div>
        </section>
    @endif
    </div>
@else
    {{-- LISTING --}}
    @php
        $bannerKey = ['skateboards' => 'skate', 'clothing' => 'apparel', 'shoes' => 'hero', 'accessories' => 'shop', 'protective' => 'auth'][$cat] ?? ($sale ? 'skate' : ($new ? 'hero' : null));
        $blurb = [
            'skateboards' => 'Deck, trucks, wheels, bearings, dan semua part untuk board Anda.',
            'shoes'       => 'Sepatu skate tahan gesek dan kaus kaki nyaman.',
            'clothing'    => 'Kaos, hoodie, jaket, dan celana gaya skate.',
            'accessories' => 'Tas, kacamata, stiker, dan pernak-pernik.',
            'protective'  => 'Helm dan pelindung untuk skating yang lebih aman.',
        ][$cat] ?? null;
    @endphp

    {{-- Banner --}}
    @if($cat || $sale || $new)
        <section class="relative h-44 md:h-72 overflow-hidden rounded-b-[2rem] bg-black">
            @if($bannerKey)
                <img src="{{ \App\Support\SiteImage::url($bannerKey, 1800) }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-70">
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-black/10"></div>
            <div class="absolute inset-x-0 bottom-0 px-4 md:px-6 pb-6 md:pb-10 text-white">
                <nav class="text-[11px] opacity-80 mb-2">
                    <a href="{{ route('products.index') }}" class="hover:underline">Home</a>
                    @if($cat) &nbsp;/&nbsp; <a href="{{ route('products.index', ['category' => $cat]) }}" class="hover:underline">{{ \App\Support\Catalog::label($cat) }}</a> @endif
                    @if($sub) &nbsp;/&nbsp; <span>{{ \App\Support\Catalog::subLabel($cat, $sub) }}</span> @endif
                </nav>
                <h1 class="text-4xl md:text-7xl font-black tracking-tighter uppercase leading-none">{{ $title }}</h1>
                <p class="mt-3 text-xs md:text-sm opacity-90 max-w-2xl">
                    @if($sale) Harga spesial untuk produk pilihan. Stok terbatas.
                    @elseif($new) Produk yang baru masuk dalam 30 hari terakhir.
                    @elseif($sub) {{ $subDesc ?: ($products->total() . ' produk di ' . \App\Support\Catalog::subLabel($cat, $sub) . '.') }}
                    @else {{ $blurb }} @endif
                </p>
            </div>
        </section>
    @endif

    <div class="bg-[#f5f5f5] pb-20">
    <div class="px-4 md:px-6 pt-8">
        @if(!$cat && !$sale && !$new)
            <nav class="text-[11px] text-[#9a9a9a] mb-4"><a href="{{ route('products.index') }}" class="hover:text-black">Home</a> &nbsp;/&nbsp; <span class="text-black">{{ $title }}</span></nav>
            <h1 class="text-2xl md:text-4xl font-black tracking-tighter uppercase mb-6">{{ $title }}</h1>
        @endif

        {{-- CTA Build Your Own --}}
        @if(($cat === 'skateboards' && !$sub) || $sub === 'completes')
            <a href="{{ route('builder') }}" class="group relative block overflow-hidden rounded-2xl bg-black text-white mb-10 lift">
                <img src="{{ \App\Support\SiteImage::url('skate', 1400) }}" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover opacity-35 group-hover:scale-105 transition-transform duration-[1.2s]">
                <div class="relative p-6 md:p-8 flex flex-wrap items-center justify-between gap-5">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-widest text-white/70 mb-1">Build Your Own</p>
                        <h2 class="text-2xl md:text-3xl font-black tracking-tighter uppercase leading-tight">Rakit skateboard sendiri</h2>
                        <p class="mt-1 text-sm text-white/75">Pilih deck, trucks, wheels, bearings, griptape, dan hardware. Semua masuk keranjang sekaligus.</p>
                    </div>
                    <span class="bg-white text-black text-xs font-extrabold uppercase px-6 py-3 rounded-xl group-hover:bg-black group-hover:text-white border border-white transition">Mulai merakit &rarr;</span>
                </div>
            </a>
        @endif

        {{-- Tile brand --}}
        @if($brandTiles->count() > 0)
            <div class="mb-12">
                <h2 class="text-center text-lg md:text-2xl font-black tracking-tighter uppercase mb-6">{{ $sub ? 'Brand ' . \App\Support\Catalog::subLabel($cat, $sub) : 'Belanja per brand' }}</h2>
                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 xl:grid-cols-8 gap-3 md:gap-4">
                    @foreach($brandTiles as $bt)
                        @php $on = in_array($bt['name'], $brands); $len = mb_strlen($bt['name']); @endphp
                        <a href="{{ route('products.index', array_filter(['category' => $cat, 'subcategory' => $sub, 'brand' => [$bt['name']]])) }}" class="group block text-center">
                            <div class="aspect-square bg-white border flex items-center justify-center p-3 transition duration-300 group-hover:border-black group-hover:shadow-lg group-hover:-translate-y-0.5 {{ $on ? 'border-black ring-2 ring-black' : 'border-[#e6e6e6]' }} {{ $bt['count'] === 0 ? 'opacity-75' : '' }}">
                                @if($bt['logo'])
                                    <img src="{{ $bt['logo'] }}" alt="{{ $bt['name'] }}" loading="lazy" class="max-h-full max-w-full object-contain p-2">
                                @else
                                    <span class="font-black uppercase tracking-tight leading-tight text-center break-words {{ $len > 14 ? 'text-[11px]' : ($len > 8 ? 'text-sm' : 'text-lg') }}">{{ $bt['name'] }}</span>
                                @endif
                            </div>
                            @if($bt['logo'])<span class="block mt-2 text-xs font-bold leading-tight">{{ $bt['name'] }}</span>@endif
                            <span class="block mt-1 text-[10px] text-[#9a9a9a]">{{ $bt['count'] > 0 ? $bt['count'] . ' produk' : 'segera hadir' }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Tile sub-kategori bergambar --}}
        @if($cat && !$sub && $subTiles->count() > 0)
            <div class="mb-10">
                <h2 class="text-xs font-bold uppercase tracking-wide text-[#9a9a9a] mb-4">Belanja per kategori</h2>
                <div class="flex gap-3 overflow-x-auto hide-scrollbar pb-2">
                    @foreach($subTiles as $t)
                        <a href="{{ route('products.index', ['category' => $cat, 'subcategory' => $t['key']]) }}" class="group shrink-0 w-32 md:w-40 bg-white border border-[#ececec] rounded-2xl overflow-hidden hover:border-black lift">
                            <div class="aspect-square bg-[#f4f4f4] overflow-hidden">
                                @if($t['image'])<img src="{{ $t['image'] }}" alt="{{ $t['label'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">@endif
                            </div>
                            <div class="p-3"><span class="block text-xs font-bold leading-tight">{{ $t['label'] }}</span><span class="text-[11px] text-[#9a9a9a]">{{ $t['count'] }} produk</span></div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Chip sub-kategori (saat sudah memilih sub) --}}
        @if($cat && $sub && count(\App\Support\Catalog::subs($cat)) > 0)
            <div class="flex gap-2 overflow-x-auto hide-scrollbar mb-8 pb-1">
                <a href="{{ route('products.index', ['category' => $cat]) }}" class="shrink-0 px-4 py-2 text-xs font-bold bg-white border border-[#e0e0e0] rounded-full hover:border-black transition">Semua</a>
                @foreach(\App\Support\Catalog::subs($cat) as $sk => $sl)
                    <a href="{{ route('products.index', ['category' => $cat, 'subcategory' => $sk]) }}" class="shrink-0 px-4 py-2 text-xs font-bold border rounded-full transition {{ $sub === $sk ? 'bg-black text-white border-black' : 'bg-white border-[#e0e0e0] hover:border-black' }}">{{ $sl }}</a>
                @endforeach
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <p class="text-xs text-[#6b6b6b]"><b class="text-black">{{ $products->total() }}</b> produk</p>
            <form method="GET" class="flex items-center gap-2 text-xs">
                @foreach(request()->except(['sort', 'page']) as $k => $v)
                    @if(is_array($v)) @foreach($v as $vv)<input type="hidden" name="{{ $k }}[]" value="{{ $vv }}">@endforeach
                    @else <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endif
                @endforeach
                <label for="sort" class="text-[#9a9a9a]">Urutkan</label>
                <select name="sort" id="sort" data-autosubmit class="field !w-auto !py-2 !pr-8 text-xs !bg-white !border-[#e0e0e0]">
                    @foreach(['newest' => 'Terbaru', 'price_asc' => 'Harga terendah', 'price_desc' => 'Harga tertinggi', 'discount' => 'Diskon terbesar', 'rating' => 'Rating tertinggi', 'name' => 'Nama A-Z'] as $k => $l)
                        <option value="{{ $k }}" {{ $sort === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="md:flex gap-8">
            {{-- Sidebar filter --}}
            <aside class="md:w-64 shrink-0 mb-8 md:mb-0">
                <details open class="bg-white border border-[#ececec] rounded-2xl p-5">
                    <summary class="md:hidden text-xs font-bold uppercase flex justify-between">Filter <span>+</span></summary>
                    <form method="GET" class="space-y-7 text-xs mt-5 md:mt-0">
                        @if($cat)<input type="hidden" name="category" value="{{ $cat }}">@endif
                        @if($sub)<input type="hidden" name="subcategory" value="{{ $sub }}">@endif
                        @if($search !== '')<input type="hidden" name="q" value="{{ $search }}">@endif
                        <input type="hidden" name="sort" value="{{ $sort }}">

                        @if($brandOptions->count() > 0)
                            <div>
                                <h4 class="font-bold uppercase tracking-wide mb-3">Brand</h4>
                                <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                                    @foreach($brandOptions as $b => $c)
                                        <label class="flex items-center gap-2.5 cursor-pointer">
                                            <input type="checkbox" name="brand[]" value="{{ $b }}" {{ in_array($b, $brands) ? 'checked' : '' }} class="w-4 h-4 accent-black">
                                            <span>{{ $b }}</span> <span class="text-[#b0b0b0]">({{ $c }})</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($sizeOptions->count() > 0)
                            <div>
                                <h4 class="font-bold uppercase tracking-wide mb-3">Ukuran</h4>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($sizeOptions as $sz)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="size" value="{{ $sz }}" {{ $size === $sz ? 'checked' : '' }} class="peer sr-only">
                                            <span class="block min-w-[2.5rem] text-center px-2.5 py-2 border border-[#e0e0e0] peer-checked:bg-black peer-checked:text-white peer-checked:border-black hover:border-black transition">{{ $sz }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div>
                            <h4 class="font-bold uppercase tracking-wide mb-3">Harga (Rp)</h4>
                            <div class="flex items-center gap-2">
                                <input type="number" name="min" value="{{ $min }}" min="0" placeholder="{{ $priceBounds['min'] }}" class="field !py-2">
                                <span class="text-[#9a9a9a]">&ndash;</span>
                                <input type="number" name="max" value="{{ $max }}" min="0" placeholder="{{ $priceBounds['max'] }}" class="field !py-2">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="sale" value="1" {{ $sale ? 'checked' : '' }} class="w-4 h-4 accent-black"> Hanya produk sale</label>
                            <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" name="new" value="1" {{ $new ? 'checked' : '' }} class="w-4 h-4 accent-black"> Produk baru (30 hari)</label>
                        </div>

                        <div class="space-y-2">
                            <button type="submit" class="btn !py-3 !text-xs">Terapkan filter</button>
                            <a href="{{ route('products.index', array_filter(['category' => $cat, 'subcategory' => $sub, 'q' => $search])) }}" class="block text-center text-[#9a9a9a] hover:text-black u-link">Reset filter</a>
                        </div>
                    </form>
                </details>
            </aside>

            {{-- Grid --}}
            <div class="flex-1 min-w-0">
                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-4">
                    @forelse($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @empty
                        <div class="col-span-full py-24 text-center bg-white border border-[#ececec]">
                            <p class="font-bold mb-2">Produk tidak ditemukan</p>
                            <p class="text-xs text-[#9a9a9a] mb-6">Coba ubah atau reset filter pencarian Anda.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-outline !w-auto inline-block px-8 !py-3 !text-xs">Lihat semua produk</a>
                        </div>
                    @endforelse
                </div>
                <div class="mt-12 text-xs">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
    </div>
@endif
@endsection
