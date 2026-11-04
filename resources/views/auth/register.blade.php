@extends('welcome')

@section('content')
<div class="max-w-md mx-auto space-y-6 pt-6">
    <div class="text-center space-y-2">
        <h1 class="text-3xl font-black uppercase text-red-600 tracking-tight">Daftar Akun Baru</h1>
        <p class="text-xs text-zinc-400">Buat akun untuk mulai berbelanja di Poser Patrol Skateshop.</p>
    </div>

    <form action="{{ route('register') }}" method="POST" class="bg-zinc-900 border border-zinc-800 rounded p-6 space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="John Doe" class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-red-600 focus:outline-none">
            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-red-600 focus:outline-none">
            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Password</label>
            <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-red-600 focus:outline-none">
            @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-zinc-400 mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required placeholder="Ulangi password" class="w-full bg-zinc-950 border border-zinc-800 text-white text-sm p-2.5 rounded focus:border-red-600 focus:outline-none">
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold uppercase py-3 rounded text-xs tracking-wider transition">
                Daftar Sekarang
            </button>
        </div>

        <p class="text-center text-xs text-zinc-500 pt-2">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-red-500 font-bold hover:underline">Login di sini</a>
        </p>
    </form>
</div>
@endsection