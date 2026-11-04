@extends('welcome')

@section('content')
<div class="max-w-md mx-auto bg-zinc-900 border border-zinc-800 p-8 rounded-lg shadow-xl">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-black uppercase text-red-600">Login Pelanggan</h1>
        <p class="text-xs text-zinc-400 mt-1">Masuk ke akun Poser Patrol Skateshop kamu.</p>
    </div>

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full bg-zinc-950 border border-zinc-700 text-white text-xs p-3 rounded focus:outline-none focus:border-red-600">
            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Password</label>
            <input type="password" name="password" required placeholder="••••••••" class="w-full bg-zinc-950 border border-zinc-700 text-white text-xs p-3 rounded focus:outline-none focus:border-red-600">
            @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold uppercase text-xs py-3 rounded transition">
            Masuk Sekarang
        </button>
    </form>

    <div class="text-center mt-6">
        <p class="text-xs text-zinc-500">Belum punya akun? <a href="{{ route('register') }}" class="text-red-500 font-bold hover:underline">Daftar di sini</a></p>
    </div>
</div>
@endsection