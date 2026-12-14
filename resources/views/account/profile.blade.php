@extends('layouts.account')
@section('title', 'PROFIL SAYA | POSER PATROL')

@section('account')
@include('account._completion')

<div class="bg-white border border-[#ececec] rounded-2xl p-6 md:p-8">
    <h1 class="text-xl md:text-2xl font-black tracking-tighter uppercase">Profil Saya</h1>
    <p class="text-xs text-[#9a9a9a] mt-1 mb-8">Kelola informasi akun Anda.</p>

    <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data" class="md:flex gap-10">
        @csrf @method('PUT')

        <div class="flex-1 space-y-5 max-w-xl">
            <div>
                <label class="label">Email</label>
                <input type="text" value="{{ $user->email }}" disabled class="field !bg-[#f8f8f8] text-[#9a9a9a] cursor-not-allowed">
            </div>
            <div>
                <label class="label">Nama lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="field">
                @error('name') <span class="err">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="label">Nomor HP / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx" class="field">
                @error('phone') <span class="err">{{ $message }}</span> @enderror
            </div>
            <div>
                <span class="label">Jenis kelamin</span>
                <div class="flex gap-2">
                    @foreach(['pria' => 'Pria', 'wanita' => 'Wanita'] as $k => $l)
                        <label class="cursor-pointer">
                            <input type="radio" name="gender" value="{{ $k }}" class="peer sr-only" {{ old('gender', $user->gender) === $k ? 'checked' : '' }}>
                            <span class="block px-5 py-2.5 border border-[#d6d6d6] rounded-xl text-xs font-bold peer-checked:bg-black peer-checked:text-white peer-checked:border-black hover:border-black transition">{{ $l }}</span>
                        </label>
                    @endforeach
                </div>
                @error('gender') <span class="err">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="label">Tanggal lahir</label>
                <input type="date" name="birth_date" value="{{ old('birth_date', optional($user->birth_date)->format('Y-m-d')) }}" class="field max-w-xs">
                @error('birth_date') <span class="err">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="btn !w-auto px-10">Simpan</button>
        </div>

        <div class="md:w-56 mt-10 md:mt-0 md:border-l md:border-[#f0f0f0] md:pl-10 text-center">
            <div class="w-28 h-28 mx-auto rounded-full bg-black text-white flex items-center justify-center text-4xl font-black overflow-hidden">
                <img id="avatarPreview" src="{{ $user->avatar_url }}" alt="" class="w-full h-full object-cover {{ $user->avatar_url ? '' : 'hidden' }}">
                @unless($user->avatar_url)<span id="avatarInitial">{{ $user->initial }}</span>@endunless
            </div>
            <label class="mt-4 inline-block cursor-pointer border border-[#d6d6d6] rounded-xl px-5 py-2.5 text-xs font-bold hover:border-black transition">
                Pilih foto
                <input type="file" name="avatar" accept="image/*" class="hidden" data-preview="#avatarPreview">
            </label>
            <p class="text-[11px] text-[#9a9a9a] mt-3">Maks. 2 MB. Format JPG, PNG, atau WEBP.</p>
            @error('avatar') <span class="err">{{ $message }}</span> @enderror
        </div>
    </form>
</div>
@endsection
