@php $wished = \App\Support\Wish::has($product->id); @endphp
<div class="group relative bg-white border border-[#ececec] rounded-2xl overflow-hidden hover:border-black hover:-translate-y-1 hover:shadow-xl transition duration-300">
    <a href="{{ route('products.show', $product->id) }}" class="block">
        <div class="relative aspect-square bg-[#f4f4f4] overflow-hidden !rounded-none">
            @if($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-[1.05] transition-transform duration-500">
            @else
                <div class="w-full h-full flex items-center justify-center text-[#c4c4c4] text-xs">Tanpa foto</div>
            @endif
            <div class="absolute top-2 left-2 flex flex-col gap-1 items-start">
                @if($product->on_sale)<span class="bg-black text-white text-[10px] font-bold px-2.5 py-1 uppercase rounded-full">-{{ $product->discount_percent }}%</span>@endif
                @if($product->is_new)<span class="bg-white text-black border border-black text-[10px] font-bold px-2.5 py-1 uppercase rounded-full">Baru</span>@endif
                @if($product->stock <= 0)<span class="bg-white text-black border border-black text-[10px] font-bold px-2.5 py-1 uppercase rounded-full">Habis</span>@endif
            </div>
            <span class="absolute inset-x-3 bottom-3 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition duration-300 bg-black text-white text-[11px] font-bold uppercase tracking-wide text-center py-2.5 rounded-lg">Lihat produk</span>
        </div>
        <div class="p-3.5 text-xs">
            @if($product->brand)<p class="text-[#9a9a9a] uppercase tracking-wide text-[10px] mb-0.5">{{ $product->brand }}</p>@endif
            <h3 class="font-bold leading-snug line-clamp-2 min-h-[2.4em]">{{ $product->name }}</h3>
            <p class="mt-1.5">
                <span class="font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @if($product->on_sale)<span class="text-[#9a9a9a] line-through ml-1.5">Rp {{ number_format($product->compare_price, 0, ',', '.') }}</span>@endif
            </p>
            @if(($product->reviews_count ?? 0) > 0)
                <p class="mt-1 flex items-center gap-1.5">@include('partials.stars', ['value' => $product->reviews_avg_rating]) <span class="text-[#9a9a9a]">({{ $product->reviews_count }})</span></p>
            @endif
        </div>
    </a>

    {{-- Wishlist --}}
    @auth
        <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="absolute top-2 right-2">
            @csrf
            <button type="submit" aria-label="Wishlist" class="w-8 h-8 rounded-full shadow bg-white/95 hover:bg-black hover:text-white transition flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="{{ $wished ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" aria-label="Wishlist" class="absolute top-2 right-2 w-8 h-8 rounded-full shadow bg-white/95 hover:bg-black hover:text-white transition flex items-center justify-center">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>
        </a>
    @endauth
</div>
