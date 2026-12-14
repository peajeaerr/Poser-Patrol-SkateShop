@extends('layouts.admin')
@section('title', 'EDIT PRODUCT | ADMIN')

@section('admin')
<div class="mb-8">
    <a href="{{ route('admin.products') }}" class="text-xs text-[#8a8a8a] hover:text-black">&larr; Products</a>
    <h1 class="text-2xl md:text-3xl font-black tracking-tighter mt-2">Edit product</h1>
</div>
@include('products._form', ['action' => route('products.update', $product->id), 'product' => $product])
@endsection
