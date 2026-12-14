@extends('layouts.app')
@section('title', 'LUPA PASSWORD | POSER PATROL')

@section('content')
<div class="flex items-center justify-center px-6 py-16 min-h-[calc(100vh-3.5rem)]">
    <div class="w-full max-w-sm">
        <h1 class="text-xl font-black tracking-tighter mb-8">Lupa Password</h1>
        <p class="text-sm text-[#9a9a9a] mb-6">Masukkan email akunmu, kami kirim link untuk membuat password baru.</p>
        <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="field">
                @error('email') <span class="err">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="btn">Kirim Link Reset</button>
        </form>
        <p class="mt-8 text-xs text-[#9a9a9a]"><a href="{{ route('login') }}" class="text-black u-link">Kembali ke Login</a></p>
    </div>
</div>
@endsection
