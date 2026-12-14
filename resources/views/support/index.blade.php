@extends('layouts.app')
@section('title', 'SUPPORT | POSER PATROL')

@section('content')
@php
    $zones = config('shipping.zones');
    $free  = (int) config('shipping.free_shipping_min');
@endphp
<div class="px-4 md:px-6 pt-10 max-w-5xl">
    <h1 class="sec-title text-2xl md:text-4xl font-black tracking-tighter uppercase mb-4">Support Center</h1>
    <p class="text-sm text-[#6b6b6b] mb-10">Butuh bantuan? Hubungi kami di <a href="tel:{{ config('site.phone') }}" class="font-bold text-black u-link">{{ config('site.phone_display') }}</a> atau
        <a href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener" class="font-bold text-black u-link">WhatsApp</a>.</p>

    <div class="grid md:grid-cols-4 gap-px bg-[#ececec] border border-[#ececec] mb-16 text-xs font-bold uppercase tracking-wide">
        @foreach([['Pengiriman', '#pengiriman'], ['Pembayaran', '#pembayaran'], ['Retur & Tukar', '#retur'], ['FAQ', '#faq']] as [$l, $h])
            <a href="{{ $h }}" class="bg-white p-5 hover:bg-black hover:text-white transition">{{ $l }} &rarr;</a>
        @endforeach
    </div>

    <section id="pengiriman" class="mb-16 scroll-mt-32">
        <h2 class="text-xl font-black tracking-tighter uppercase mb-4">Pengiriman &amp; Ongkir</h2>
        <p class="text-sm text-[#444] leading-relaxed mb-6 max-w-3xl">Semua pesanan dikirim dari toko kami di <b>{{ config('shipping.origin.label') }}</b> ke seluruh Indonesia. Ongkir dihitung dari berat paket dan kota tujuan. Pilih kota di halaman produk atau checkout untuk melihat estimasi tarif, tanggal tiba, dan rute transit paket.
            @if($free > 0) Pembelian produk senilai <b>Rp {{ number_format($free, 0, ',', '.') }}</b> atau lebih mendapat <b>gratis ongkir layanan Reguler</b>.@endif</p>
        <div class="overflow-x-auto">
            <table class="tbl w-full text-sm normal-case min-w-[520px]">
                <thead><tr><th>Wilayah tujuan</th><th>Reguler</th><th>Express</th><th>Tarif mulai (1 kg)</th></tr></thead>
                <tbody>
                @foreach($zones as $z)
                    @php $ex = config('shipping.couriers.express'); @endphp
                    <tr>
                        <td class="font-bold">{{ $z['name'] }}</td>
                        <td>{{ $z['days'][0] }}-{{ $z['days'][1] }} hari kerja</td>
                        <td>{{ max(1, (int) ceil($z['days'][0] * $ex['day_factor'])) }}-{{ max(1, (int) ceil($z['days'][1] * $ex['day_factor'])) }} hari kerja</td>
                        <td>Rp {{ number_format($z['base'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-xs text-[#9a9a9a] mt-3 normal-case">Estimasi adalah perkiraan hari kerja sejak paket diserahkan ke kurir dan dapat berubah akibat cuaca, libur, atau kondisi kurir.</p>
    </section>

    <section id="pembayaran" class="mb-16 scroll-mt-32">
        <h2 class="text-xl font-black tracking-tighter uppercase mb-4">Cara Pembayaran</h2>
        <div class="grid md:grid-cols-3 gap-px bg-[#ececec] border border-[#ececec] text-sm normal-case">
            @foreach(config('payment.methods') as $m)
                <div class="bg-white p-6"><h3 class="font-bold uppercase text-xs tracking-wide mb-2">{{ $m['label'] }}</h3><p class="text-[#6b6b6b] text-xs leading-relaxed">{{ $m['desc'] }}</p></div>
            @endforeach
        </div>
        <p class="text-sm text-[#444] leading-relaxed mt-4 max-w-3xl">Setelah checkout, halaman pesanan menampilkan kode QRIS atau nomor rekening. Unggah bukti pembayaran agar admin dapat memverifikasi dan memproses pesanan Anda.</p>
    </section>

    <section id="retur" class="mb-16 scroll-mt-32">
        <h2 class="text-xl font-black tracking-tighter uppercase mb-4">Retur &amp; Tukar</h2>
        <p class="text-sm text-[#444] leading-relaxed max-w-3xl">Barang dapat ditukar ukuran atau diretur dalam 7 hari setelah diterima selama belum dipakai, kemasan dan label lengkap, serta disertai nomor pesanan. Hubungi kami lewat telepon/WhatsApp {{ config('site.phone_display') }} sebelum mengirim balik barang. Produk sale atau cacat produksi mengikuti kesepakatan saat konfirmasi.</p>
    </section>

    <section id="faq" class="mb-16 scroll-mt-32">
        <h2 class="text-xl font-black tracking-tighter uppercase mb-4">FAQ</h2>
        <div class="divide-y divide-[#ececec] border-y border-[#ececec] normal-case">
            @foreach([
                ['Bagaimana cara memilih ukuran deck?', 'Deck 8.0 inci cocok untuk kebanyakan skater street. 7.75 untuk teknik/rider lebih kecil, 8.25 ke atas untuk park dan transisi. Hubungi kami bila ragu.'],
                ['Berapa lama pesanan diproses?', 'Pesanan diproses setelah pembayaran terverifikasi, umumnya di hari kerja yang sama atau berikutnya.'],
                ['Bagaimana melacak paket saya?', 'Buka menu Pesanan di akun Anda, atau gunakan halaman Lacak Pesanan dengan nomor pesanan dan nomor HP penerima.'],
                ['Apakah bisa membatalkan pesanan?', 'Bisa selama status masih menunggu pembayaran, langsung dari halaman detail pesanan. Setelah diproses, hubungi kami.'],
                ['Apakah ada toko fisik?', 'Ya, kami berlokasi di ' . config('shipping.origin.label') . '. Lihat halaman Lokasi Toko untuk jam buka.'],
            ] as [$q, $a])
                <details class="py-4 group">
                    <summary class="flex justify-between font-bold text-sm">{{ $q }} <span class="text-[#9a9a9a] group-open:rotate-45 transition">+</span></summary>
                    <p class="text-sm text-[#555] leading-relaxed mt-3 max-w-3xl">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </section>

    <section id="kontak" class="scroll-mt-32">
        <h2 class="text-xl font-black tracking-tighter uppercase mb-4">Kontak</h2>
        <ul class="text-sm space-y-1 normal-case">
            <li>Telepon / WhatsApp: <a href="tel:{{ config('site.phone') }}" class="font-bold u-link">{{ config('site.phone_display') }}</a></li>
            <li>Alamat: {{ config('shipping.origin.label') }}</li>
            <li>Instagram / TikTok / YouTube: <b>&#64;{{ config('site.social.handle') }}</b></li>
        </ul>
    </section>
</div>
@endsection
