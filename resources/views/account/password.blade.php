@extends('layouts.account')
@section('title', 'UBAH PASSWORD | POSER PATROL')

@section('account')
@include('account._completion')

<div class="bg-white border border-[#ececec] rounded-2xl p-6 md:p-8 max-w-xl">
    <h1 class="text-xl md:text-2xl font-black tracking-tighter uppercase">Ubah Password</h1>
    <p class="text-xs text-[#9a9a9a] mt-1 mb-8">Gunakan password yang kuat dan jangan dibagikan ke siapa pun.</p>

    <form action="{{ route('account.password.update') }}" method="POST" class="space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="label">Password saat ini</label>
            <input type="password" name="current_password" required class="field">
            @error('current_password') <span class="err">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="label">Password baru (min. 6 karakter)</label>
            <input type="password" name="password" required class="field">
            @error('password') <span class="err">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="label">Konfirmasi password baru</label>
            <input type="password" name="password_confirmation" required class="field">
        </div>
        <button type="submit" class="btn !w-auto px-10">Simpan password</button>
    </form>
</div>
@endsection
