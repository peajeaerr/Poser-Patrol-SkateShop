@extends('layouts.app')
@section('title', 'RESET PASSWORD | POSER PATROL')

@section('content')
<div class="flex items-center justify-center px-6 py-16 min-h-[calc(100vh-3.5rem)]">
    <div class="w-full max-w-sm">
        <h1 class="text-xl font-black tracking-tighter mb-8">Buat Password Baru</h1>
        <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label class="label">Email</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required class="field">
                @error('email') <span class="err">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="label">Password Baru</label>
                <input type="password" name="password" required minlength="6" class="field">
                @error('password') <span class="err">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="label">Ulangi Password Baru</label>
                <input type="password" name="password_confirmation" required class="field">
            </div>
            <button type="submit" class="btn">Simpan Password</button>
        </form>
    </div>
</div>
@endsection
