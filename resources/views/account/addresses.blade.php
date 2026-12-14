@extends('layouts.account')
@section('title', 'ALAMAT SAYA | POSER PATROL')

@section('account')
@include('account._completion')

<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl md:text-2xl font-black tracking-tighter uppercase">Alamat Saya</h1>
        <p class="text-xs text-[#9a9a9a] mt-1">Alamat lengkap beserta titik peta otomatis dipakai saat checkout.</p>
    </div>
    @if(!$adding && !$editing)
        <a href="{{ route('account.addresses', ['new' => 1]) }}" class="btn !w-auto px-6 !py-3 !text-xs">+ Tambah alamat baru</a>
    @endif
</div>

@if($editing)
    @include('account._address_form', ['address' => $editing, 'action' => route('account.addresses.update', $editing->id)])
@elseif($adding)
    @include('account._address_form', ['address' => null, 'action' => route('account.addresses.store')])
@endif

<div class="space-y-3">
    @forelse($addresses as $a)
        <div class="bg-white border rounded-2xl p-5 md:p-6 {{ $a->is_default ? 'border-black' : 'border-[#ececec]' }}">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="text-[10px] font-bold uppercase bg-[#efefef] px-2.5 py-1 rounded-full">{{ $a->label }}</span>
                        @if($a->is_default)<span class="text-[10px] font-bold uppercase bg-black text-white px-2.5 py-1 rounded-full">Utama</span>@endif
                        @if($a->has_coordinates)
                            <a href="{{ $a->map_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-full hover:bg-emerald-100 transition">
                                &#128205; Pin Peta Tersimpan
                            </a>
                        @endif
                    </div>
                    <p class="font-bold">{{ $a->recipient }} <span class="font-medium text-[#6b6b6b]">&middot; {{ $a->phone }}</span></p>
                    <p class="text-sm text-[#444] mt-1 leading-relaxed">{{ $a->address }}</p>
                    <p class="text-xs text-[#6b6b6b] mt-1">{{ $a->region_summary ?: (($a->city_info['name'] ?? '-') . ', ' . ($a->city_info['province'] ?? '')) }} {{ $a->postal_code }}</p>
                </div>
                <div class="flex flex-col items-end gap-2 text-xs">
                    <div class="flex gap-4">
                        <a href="{{ route('account.addresses', ['edit' => $a->id]) }}" class="u-link hover:opacity-60">Ubah</a>
                        <form action="{{ route('account.addresses.destroy', $a->id) }}" method="POST" onsubmit="return confirm('Hapus alamat ini?')">@csrf @method('DELETE')<button type="submit" class="u-link text-red-600 hover:opacity-60">Hapus</button></form>
                    </div>
                    @unless($a->is_default)
                        <form action="{{ route('account.addresses.default', $a->id) }}" method="POST">@csrf<button type="submit" class="border border-[#d6d6d6] rounded-lg px-3 py-2 font-bold hover:border-black transition">Jadikan utama</button></form>
                    @endunless
                </div>
            </div>
        </div>
    @empty
        @unless($adding)
            <div class="bg-white border border-[#ececec] rounded-2xl p-12 text-center text-sm text-[#9a9a9a]">Belum ada alamat tersimpan.</div>
        @endunless
    @endforelse
</div>
@endsection
