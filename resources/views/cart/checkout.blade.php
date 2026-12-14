@extends('layouts.app')
@section('title', 'CHECKOUT | POSER PATROL')

@section('content')
@php
    $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
    $hasAddr  = $addresses->count() > 0;
    $selected = old('address_id', $hasAddr ? optional($addresses->firstWhere('is_default', true) ?? $addresses->first())->id : 'new');
    $isNew    = !$hasAddr || (string) $selected === 'new';
@endphp
<div class="px-4 md:px-6 pt-10 max-w-6xl">
    <h1 class="sec-title text-2xl md:text-4xl font-black tracking-tighter uppercase mb-10">Checkout</h1>

    <form action="{{ route('checkout.process') }}" method="POST" class="grid md:grid-cols-5 gap-12" id="checkoutForm">
        @csrf
        <div class="md:col-span-3 space-y-12">
            {{-- 1. Alamat --}}
            <section>
                <div class="flex items-baseline justify-between mb-5">
                    <h2 class="text-xs text-[#9a9a9a] uppercase font-bold">1 &mdash; Alamat pengiriman</h2>
                    @if($hasAddr)<a href="{{ route('account.addresses') }}" class="text-xs u-link hover:opacity-60">Kelola alamat</a>@endif
                </div>

                @if($hasAddr)
                    <div class="space-y-2 mb-3">
                        @foreach($addresses as $a)
                            <label class="block cursor-pointer">
                                <input type="radio" name="address_id" value="{{ $a->id }}"
                                       data-city="{{ $a->city }}"
                                       data-province="{{ $a->province_name ?: ($a->city_info['province'] ?? '') }}"
                                       data-regency="{{ $a->regency_name ?: ($a->city_info['name'] ?? '') }}"
                                       class="peer sr-only" {{ (string) $selected === (string) $a->id ? 'checked' : '' }}>
                                <div class="flex items-start gap-4 border border-[#e0e0e0] rounded-2xl p-5 transition peer-checked:border-black peer-checked:bg-[#f7f7f7] hover:border-black">
                                    <span class="mt-1 w-4 h-4 rounded-full border border-black shrink-0"></span>
                                    <span class="flex-1 min-w-0 normal-case">
                                        <span class="flex flex-wrap items-center gap-2 mb-1">
                                            <b>{{ $a->recipient }}</b>
                                            <span class="text-[10px] font-bold uppercase bg-[#efefef] px-2 py-0.5 rounded-full">{{ $a->label }}</span>
                                            @if($a->is_default)<span class="text-[10px] font-bold uppercase bg-black text-white px-2 py-0.5 rounded-full">Utama</span>@endif
                                            @if($a->has_coordinates)<span class="text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded-full">&#128205; Pin Peta</span>@endif
                                        </span>
                                        <span class="block text-xs text-[#6b6b6b]">{{ $a->phone }}</span>
                                        <span class="block text-xs text-[#444] mt-1 leading-relaxed">{{ $a->address }}</span>
                                        <span class="block text-xs text-[#6b6b6b] mt-0.5">{{ $a->region_summary ?: (($a->city_info['name'] ?? '-') . ', ' . ($a->city_info['province'] ?? '')) }} {{ $a->postal_code }}</span>
                                    </span>
                                </div>
                            </label>
                        @endforeach
                        <label class="block cursor-pointer">
                            <input type="radio" name="address_id" value="new" class="peer sr-only" {{ $isNew ? 'checked' : '' }}>
                            <div class="flex items-center gap-4 border border-dashed border-[#bdbdbd] rounded-2xl p-5 transition peer-checked:border-black peer-checked:border-solid peer-checked:bg-[#f7f7f7] hover:border-black">
                                <span class="w-4 h-4 rounded-full border border-black shrink-0"></span>
                                <b class="text-xs uppercase tracking-wide">Kirim ke alamat baru</b>
                            </div>
                        </label>
                    </div>
                @else
                    <input type="hidden" name="address_id" value="new">
                    <div class="bg-[#f7f7f7] rounded-2xl p-4 mb-5 text-xs normal-case text-[#6b6b6b]">Anda belum punya alamat tersimpan. Isi alamat lengkap &amp; pinpoint peta di bawah, lalu simpan agar checkout berikutnya otomatis terisi.</div>
                @endif

                {{-- Form alamat baru --}}
                <div id="newAddr" class="space-y-5 mt-5 {{ $isNew ? '' : 'hidden' }}">
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="label">Nama penerima</label>
                            <input type="text" name="shipping_name" value="{{ old('shipping_name', Auth::user()->name) }}" class="field">
                            @error('shipping_name') <span class="err">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="label">Nomor HP / WhatsApp</label>
                            <input type="text" name="shipping_phone" value="{{ old('shipping_phone', Auth::user()->phone) }}" placeholder="08xxxxxxxxxx" class="field">
                            @error('shipping_phone') <span class="err">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Wilayah Administratif (Provinsi -> Kab/Kota -> Kecamatan -> Desa/Kelurahan) & Peta Pinpoint --}}
                    @include('partials.region-map-picker')

                    <div>
                        <label class="label">Detail alamat (jalan, nomor rumah, RT/RW, patokan)</label>
                        <textarea name="shipping_address" rows="3" placeholder="Contoh: Jl. Merdeka No. 12, RT 02/RW 04, depan masjid" class="field">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address') <span class="err">{{ $message }}</span> @enderror
                    </div>

                    <label class="flex items-center gap-2.5 text-xs cursor-pointer normal-case">
                        <input type="checkbox" name="save_address" value="1" class="w-4 h-4 accent-black" {{ old('save_address', '1') ? 'checked' : '' }}>
                        Simpan alamat &amp; titik peta ini ke buku alamat saya
                    </label>
                </div>
            </section>

            {{-- 2. Pengiriman --}}
            <section>
                <h2 class="text-xs text-[#9a9a9a] uppercase font-bold mb-5">2 &mdash; Layanan pengiriman</h2>
                <p class="text-xs text-[#9a9a9a]" id="courierHint">Pilih alamat atau wilayah tujuan untuk melihat tarif dan estimasi tiba.</p>
                <div id="courierBox" class="space-y-2"></div>
                <div id="routeBox" class="mt-6 hidden">
                    <p class="font-bold uppercase tracking-wide text-[11px] mb-3">Perkiraan rute transit</p>
                    <ol id="routeList" class="relative border-l border-[#d6d6d6] ml-1.5 space-y-3 text-xs"></ol>
                </div>
                @error('shipping_courier') <span class="err">{{ $message }}</span> @enderror
            </section>

            {{-- 3. Pembayaran --}}
            <section>
                <h2 class="text-xs text-[#9a9a9a] uppercase font-bold mb-5">3 &mdash; Metode pembayaran</h2>
                <div class="space-y-2">
                    @foreach(config('payment.methods') as $key => $m)
                        <label class="block cursor-pointer">
                            <input type="radio" name="payment_method" value="{{ $key }}" class="peer sr-only" {{ old('payment_method', 'QRIS') === $key ? 'checked' : '' }}>
                            <div class="flex items-start gap-4 border border-[#e0e0e0] rounded-2xl p-5 transition peer-checked:border-black peer-checked:bg-[#f7f7f7] hover:border-black">
                                <span class="mt-1 w-4 h-4 rounded-full border border-black shrink-0"></span>
                                <span><span class="block font-bold uppercase text-xs tracking-wide">{{ $m['label'] }}</span><span class="block mt-1 text-xs text-[#6b6b6b] normal-case">{{ $m['desc'] }}</span></span>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('payment_method') <span class="err">{{ $message }}</span> @enderror
            </section>

            <button type="submit" class="btn" id="submitBtn">Buat pesanan</button>
        </div>

        <aside class="md:col-span-2 h-fit md:sticky md:top-40">
            <h2 class="text-xs text-[#9a9a9a] uppercase font-bold mb-5">Ringkasan</h2>
            <div class="space-y-4">
                @foreach($cart as $item)
                    @php $src = $item['image'] ?? null; if ($src && !\Illuminate\Support\Str::startsWith($src, ['http', '/'])) { $src = asset('storage/' . $src); } @endphp
                    <div class="flex gap-4 text-xs">
                        <div class="w-16 h-16 bg-[#f4f4f4] shrink-0 overflow-hidden">@if($src)<img src="{{ $src }}" alt="" class="w-full h-full object-cover">@endif</div>
                        <div class="flex-1 min-w-0">
                            <span class="block truncate font-bold">{{ $item['name'] }}</span>
                            @if(!empty($item['part']))<span class="inline-block text-[9px] font-bold uppercase bg-black text-white px-1.5 py-0.5 rounded-full mb-0.5">{{ $item['part'] }}</span>@endif
                            <span class="block text-[#9a9a9a]">@if(!empty($item['size']))Ukuran {{ $item['size'] }} &middot; @endif{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                        </div>
                        <span class="shrink-0 font-bold">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 pt-4 border-t border-[#e6e6e6] space-y-2 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Ongkir</span><span id="shipCost" class="text-[#9a9a9a]">-</span></div>
                <div class="flex justify-between pt-3 border-t border-black font-black text-base"><span>Total</span><span id="grandTotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
            </div>
            <p class="mt-4 text-[11px] text-[#9a9a9a] normal-case">Berat paket: {{ number_format($weight / 1000, 1, ',', '.') }} kg. Estimasi tiba adalah perkiraan.</p>
        </aside>
    </form>
</div>

<script>
(function () {
    var subtotal = {{ (int) $subtotal }};
    var form = document.getElementById('checkoutForm');
    var newBox = document.getElementById('newAddr');
    var box = document.getElementById('courierBox'), hint = document.getElementById('courierHint');
    var routeBox = document.getElementById('routeBox'), routeList = document.getElementById('routeList');
    var shipCost = document.getElementById('shipCost'), grand = document.getElementById('grandTotal');
    var oldCourier = @json(old('shipping_courier'));
    var lastQueryKey = '';
    var rp = function (n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); };

    function addrRadio() { return form.querySelector('input[name="address_id"]:checked'); }
    function isNew() { var r = addrRadio(); return !r || r.value === 'new'; }

    function getDestinationParams() {
        var r = addrRadio();
        if (r && r.value !== 'new') {
            return {
                city: r.getAttribute('data-city') || '',
                province: r.getAttribute('data-province') || '',
                regency: r.getAttribute('data-regency') || ''
            };
        }
        var provInput = newBox.querySelector('[data-role="province-name"]');
        var regInput  = newBox.querySelector('[data-role="regency-name"]');
        return {
            city: '',
            province: provInput ? provInput.value : '',
            regency: regInput ? regInput.value : ''
        };
    }

    function syncAddress() {
        var n = isNew();
        newBox.classList.toggle('hidden', !n);
        newBox.querySelectorAll('input, select, textarea').forEach(function (el) {
            // Jangan aktifkan kembali select wilayah yang memang masih menunggu pilihan induknya
            if (!n) {
                el.disabled = true;
            } else if (!el.matches('[data-role="regency"], [data-role="district"], [data-role="village"]') || el.options.length > 1) {
                el.disabled = false;
            }
            if (el.name === 'shipping_name' || el.name === 'shipping_phone' || el.name === 'shipping_address') {
                el.required = n;
            }
        });
    }

    function setCost(c) {
        shipCost.textContent = c === null ? '-' : (c === 0 ? 'GRATIS' : rp(c));
        shipCost.className = c === null ? 'text-[#9a9a9a]' : '';
        grand.textContent = rp(subtotal + (c || 0));
    }

    function load(force) {
        var dest = getDestinationParams();
        var qKey = dest.city + '|' + dest.province + '|' + dest.regency;
        if (!force && qKey === lastQueryKey) return;
        lastQueryKey = qKey;

        box.innerHTML = ''; routeBox.classList.add('hidden'); setCost(null);
        if (!dest.city && !dest.province && !dest.regency) {
            hint.textContent = 'Pilih alamat atau provinsi & kabupaten/kota tujuan untuk melihat tarif dan estimasi tiba.';
            hint.style.display = '';
            return;
        }
        hint.textContent = 'Menghitung...'; hint.style.display = '';
        var url = '{{ route('shipping.estimate') }}?city=' + encodeURIComponent(dest.city)
                + '&province=' + encodeURIComponent(dest.province)
                + '&regency=' + encodeURIComponent(dest.regency);

        fetch(url)
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.error) { hint.textContent = d.error; return; }
                hint.style.display = 'none';
                d.options.forEach(function (o, i) {
                    var checked = (oldCourier ? oldCourier === o.key : i === 0);
                    var label = document.createElement('label');
                    label.className = 'block cursor-pointer';
                    label.innerHTML = '<input type="radio" name="shipping_courier" value="' + o.key + '" class="peer sr-only" ' + (checked ? 'checked' : '') + ' required>' +
                        '<div class="flex items-center justify-between gap-4 border border-[#e0e0e0] rounded-2xl p-5 transition peer-checked:border-black peer-checked:bg-[#f7f7f7] hover:border-black">' +
                        '<div><span class="block font-bold uppercase text-xs tracking-wide">' + o.label + '</span><span class="block mt-1 text-xs text-[#6b6b6b] normal-case">Tiba ' + o.eta + ' (' + o.min + '-' + o.max + ' hari kerja)</span></div>' +
                        '<span class="font-bold">' + (o.cost === 0 ? 'GRATIS' : rp(o.cost)) + '</span></div>';
                    label.querySelector('input').addEventListener('change', function () { setCost(o.cost); });
                    box.appendChild(label);
                    if (checked) setCost(o.cost);
                });
                routeList.innerHTML = '';
                d.route.forEach(function (s, i) {
                    var li = document.createElement('li');
                    li.className = 'pl-5 relative normal-case';
                    var last = i === d.route.length - 1;
                    li.innerHTML = '<span class="absolute -left-[5px] top-0.5 w-2.5 h-2.5 rounded-full ' + (i === 0 || last ? 'bg-black' : 'bg-white border border-black') + '"></span>' + s;
                    routeList.appendChild(li);
                });
                routeBox.classList.remove('hidden');
            })
            .catch(function () { hint.textContent = 'Gagal memuat estimasi. Muat ulang halaman.'; });
    }

    form.querySelectorAll('input[name="address_id"]').forEach(function (r) {
        r.addEventListener('change', function () { oldCourier = null; syncAddress(); load(true); });
    });
    if (newBox) {
        newBox.addEventListener('region:changed', function () {
            if (isNew()) { oldCourier = null; load(false); }
        });
    }
    syncAddress();
    load(true);
})();
</script>
@endsection
