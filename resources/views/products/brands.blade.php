@extends('layouts.app')
@section('title', 'BRANDS | POSER PATROL')

@section('content')
<div class="bg-[#f5f5f5] pb-20">
<div class="px-4 md:px-6 pt-10">
    <h1 class="sec-title text-2xl md:text-4xl font-black tracking-tighter uppercase mb-4">Shop by Brand</h1>
    <p class="text-xs text-[#6b6b6b] mb-10">{{ $brands->count() }} brand &middot; brand dengan label "segera hadir" belum memiliki produk.</p>

    @php $grouped = $brands->groupBy(fn ($b) => ctype_alpha(substr($b['name'], 0, 1)) ? strtoupper(substr($b['name'], 0, 1)) : '#'); @endphp
    <div class="space-y-12">
        @foreach($grouped as $letter => $list)
            <section>
                <h2 class="text-3xl font-black tracking-tighter text-[#cfcfcf] mb-4">{{ $letter }}</h2>
                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 xl:grid-cols-8 gap-3 md:gap-4">
                    @foreach($list as $b)
                        @php $len = mb_strlen($b['name']); @endphp
                        <a href="{{ route('products.index', ['brand' => [$b['name']]]) }}" class="group block text-center">
                            <div class="aspect-square bg-white border border-[#e6e6e6] flex items-center justify-center p-3 transition duration-300 group-hover:border-black group-hover:shadow-lg group-hover:-translate-y-0.5 {{ $b['count'] === 0 ? 'opacity-75' : '' }}">
                                @if($b['logo'])
                                    <img src="{{ $b['logo'] }}" alt="{{ $b['name'] }}" loading="lazy" class="max-h-full max-w-full object-contain p-2">
                                @else
                                    <span class="font-black uppercase tracking-tight leading-tight text-center break-words {{ $len > 14 ? 'text-[11px]' : ($len > 8 ? 'text-sm' : 'text-lg') }}">{{ $b['name'] }}</span>
                                @endif
                            </div>
                            @if($b['logo'])<span class="block mt-2 text-xs font-bold leading-tight">{{ $b['name'] }}</span>@endif
                            <span class="block mt-1 text-[10px] text-[#9a9a9a]">{{ $b['count'] > 0 ? $b['count'] . ' produk' : 'segera hadir' }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</div>
</div>
@endsection
