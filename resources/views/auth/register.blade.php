@extends('layouts.app')
@section('title', 'REGISTER | POSER PATROL')

@section('content')
<div class="grid md:grid-cols-2 min-h-[calc(100vh-3.5rem)]">
    <div class="relative hidden md:block bg-black">
        <img src="{{ \App\Support\SiteImage::url('auth', 1400) }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-90">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        <p class="absolute bottom-10 left-10 text-white text-5xl font-black tracking-tighter leading-[0.95]">Poser Patrol<br>Skateshop</p>
    </div>
    <div class="flex items-center justify-center px-6 py-16">
        <div class="w-full max-w-sm">

    <h1 class="text-xl font-black tracking-tighter mb-8">Register</h1>

    <form action="{{ route('register') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label class="label">Nama lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="field">
            @error('name') <span class="err">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="field">
            @error('email') <span class="err">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="label">Nomor HP / WhatsApp (opsional)</label>
            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="field">
            @error('phone') <span class="err">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="label">Password (min. 6 karakter)</label>
            <input type="password" name="password" required class="field">
            @error('password') <span class="err">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="label">Konfirmasi password</label>
            <input type="password" name="password_confirmation" required class="field">
        </div>
        <button type="submit" class="btn">Create account</button>
    </form>

    <p class="mt-8 text-xs text-[#9a9a9a]">Sudah punya akun? <a href="{{ route('login') }}" class="text-black u-link">Login</a></p>
        </div>
    </div>
</div>
@endsection
