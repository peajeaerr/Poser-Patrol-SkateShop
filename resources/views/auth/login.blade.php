@extends('layouts.app')
@section('title', 'LOGIN | POSER PATROL')

@section('content')
<div class="grid md:grid-cols-2 min-h-[calc(100vh-3.5rem)]">
    <div class="relative hidden md:block bg-black">
        <img src="{{ \App\Support\SiteImage::url('auth', 1400) }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-90">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        <p class="absolute bottom-10 left-10 text-white text-5xl font-black tracking-tighter leading-[0.95]">Poser Patrol<br>Skateshop</p>
    </div>
    <div class="flex items-center justify-center px-6 py-16">
        <div class="w-full max-w-sm">

    <h1 class="text-xl font-black tracking-tighter mb-8">Login</h1>

    <form action="{{ route('login') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label class="label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="field">
            @error('email') <span class="err">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="label">Password</label>
            <input type="password" name="password" required class="field">
            @error('password') <span class="err">{{ $message }}</span> @enderror
            <a href="{{ route('password.request') }}" class="text-xs text-[#9a9a9a] u-link mt-2 inline-block">Lupa password?</a>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>

    <p class="mt-8 text-xs text-[#9a9a9a]">Belum punya akun? <a href="{{ route('register') }}" class="text-black u-link">Register</a></p>
        </div>
    </div>
</div>
@endsection
