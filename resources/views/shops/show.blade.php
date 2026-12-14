@extends('layouts.app')
@section('title', strtoupper($shop['name']) . ' SHOP | POSER PATROL')

@section('content')
<div class="px-4 md:px-6 pt-6">
    <a href="{{ route('products.index') }}" class="text-xs hover:opacity-50">&larr; Back</a>

    <div class="mt-10 md:mt-16 md:flex md:gap-24">
        <div class="md:w-1/3 md:sticky md:top-24 md:self-start">
            <h1 class="text-xl md:text-2xl font-black tracking-tighter mb-8">{{ $shop['name'] }}</h1>

            <p class="mb-6">
                @foreach($shop['address'] as $line){{ $line }}<br>@endforeach
            </p>
            <p class="mb-6">{{ $shop['phone'] }}</p>
            <p class="mb-6">
                @foreach($shop['hours'] as $line){{ $line }}<br>@endforeach
            </p>
            <a class="u-link hover:opacity-50" target="_blank" rel="noopener"
               href="https://www.google.com/maps/search/?api=1&query={{ urlencode(implode(' ', $shop['address'])) }}">Map</a>
        </div>

        <div class="mt-12 md:mt-0 md:w-2/3 space-y-1">
            @forelse($shop['images'] as $img)
                <img src="{{ \Illuminate\Support\Str::startsWith($img, 'http') ? $img : asset($img) }}" alt="{{ $shop['name'] }}" class="w-full block" loading="lazy">
            @empty
                @foreach(['shop', 'hero', 'apparel'] as $k)
                    <img src="{{ \App\Support\SiteImage::url($k, 1400) }}" alt="{{ $shop['name'] }}" class="w-full block" loading="lazy">
                @endforeach
            @endforelse
        </div>
    </div>
</div>
@endsection
