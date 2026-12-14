@extends('layouts.app')
@section('title', 'SHOPS | POSER PATROL')

@section('content')
<div class="px-4 md:px-6 pt-10">
    <h1 class="text-xl md:text-2xl font-black tracking-tighter mb-10">Shops</h1>
    <ul class="space-y-2">
        @foreach($shops as $slug => $shop)
            <li><a href="{{ route('shops.show', $slug) }}" class="hover:opacity-50">{{ $shop['name'] }}</a></li>
        @endforeach
    </ul>
</div>
@endsection
