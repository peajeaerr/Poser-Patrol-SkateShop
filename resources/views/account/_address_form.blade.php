@php
    $a = $address ?? null;
    $curLabel = old('label', $a->label ?? 'Rumah');
@endphp
<form action="{{ $action }}" method="POST" class="bg-white border border-[#ececec] rounded-2xl p-6 md:p-8 mb-6 space-y-5">
    @csrf
    @if($a) @method('PUT') @endif
    <h2 class="font-black uppercase tracking-tight">{{ $a ? 'Ubah alamat' : 'Alamat baru' }}</h2>

    <div>
        <span class="label">Label alamat</span>
        <div class="flex gap-2">
            @foreach(['Rumah', 'Kantor', 'Lainnya'] as $l)
                <label class="cursor-pointer">
                    <input type="radio" name="label" value="{{ $l }}" class="peer sr-only" {{ $curLabel === $l ? 'checked' : '' }}>
                    <span class="block px-5 py-2.5 border border-[#d6d6d6] rounded-xl text-xs font-bold peer-checked:bg-black peer-checked:text-white peer-checked:border-black hover:border-black transition">{{ $l }}</span>
                </label>
            @endforeach
        </div>
        @error('label') <span class="err">{{ $message }}</span> @enderror
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="label">Nama penerima</label>
            <input type="text" name="recipient" value="{{ old('recipient', $a->recipient ?? auth()->user()->name) }}" required class="field">
            @error('recipient') <span class="err">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="label">Nomor HP penerima</label>
            <input type="text" name="phone" value="{{ old('phone', $a->phone ?? auth()->user()->phone) }}" placeholder="08xxxxxxxxxx" required class="field">
            @error('phone') <span class="err">{{ $message }}</span> @enderror
        </div>
    </div>

    {{-- Pilihan Provinsi, Kabupaten/Kota, Kecamatan, Desa/Kelurahan, Kode Pos & Peta Pinpoint --}}
    @include('partials.region-map-picker', [
        'provinceId'   => $a->province_id ?? '',
        'provinceName' => $a->province_name ?? ($a->city_info['province'] ?? ''),
        'regencyId'    => $a->regency_id ?? '',
        'regencyName'  => $a->regency_name ?? ($a->city_info['name'] ?? ''),
        'districtId'   => $a->district_id ?? '',
        'districtName' => $a->district_name ?? '',
        'villageId'    => $a->village_id ?? '',
        'villageName'  => $a->village_name ?? '',
        'postalCode'   => $a->postal_code ?? '',
        'latitude'     => $a->latitude ?? '',
        'longitude'    => $a->longitude ?? '',
    ])

    <div>
        <label class="label">Detail alamat (jalan, nomor rumah, RT/RW, patokan)</label>
        <textarea name="address" rows="3" required placeholder="Contoh: Jl. Merdeka No. 12, RT 02/RW 04, depan masjid" class="field">{{ old('address', $a->address ?? '') }}</textarea>
        @error('address') <span class="err">{{ $message }}</span> @enderror
    </div>

    <label class="flex items-center gap-2.5 text-xs cursor-pointer">
        <input type="checkbox" name="is_default" value="1" class="w-4 h-4 accent-black" {{ old('is_default', $a->is_default ?? false) ? 'checked' : '' }}>
        Jadikan alamat utama
    </label>

    <div class="flex gap-2">
        <button type="submit" class="btn !w-auto px-10">Simpan alamat</button>
        <a href="{{ route('account.addresses') }}" class="btn btn-light !w-auto px-8">Batal</a>
    </div>
</form>
