<?php

/*
| Pengaturan pengiriman (SIMULASI berbasis zona).
| Estimasi hari, tarif, dan rute transit di bawah ini adalah perkiraan internal toko,
| bukan data real-time kurir. Sesuaikan tarif/hari di sini agar cocok dengan kurir Anda.
| Untuk tarif & lacak resi real-time (JNE, J&T, SiCepat, dll.) dapat dihubungkan ke
| layanan seperti RajaOngkir / Biteship.
*/
return [
    'origin' => [
        'name'  => 'Toko Poser Patrol',
        'city'  => 'Jakarta Selatan',
        'label' => 'Jl. Jenderal Sudirman, Jakarta Selatan',
        'hub'   => 'Hub Jakarta',
    ],

    // Gratis ongkir (kurir Reguler) bila subtotal produk mencapai nilai ini. 0 = nonaktif.
    'free_shipping_min' => 1500000,

    'couriers' => [
        'reguler' => ['label' => 'Reguler', 'cost_factor' => 1.0, 'day_factor' => 1.0],
        'express' => ['label' => 'Express', 'cost_factor' => 1.7, 'day_factor' => 0.6],
    ],

    // base = tarif kg pertama, per_kg = tambahan tiap kg berikutnya, days = [min, max] hari kerja
    'zones' => [
        1 => ['name' => 'Jabodetabek',            'base' => 10000, 'per_kg' => 4000,  'days' => [1, 2]],
        2 => ['name' => 'Jawa Barat/Tengah/DIY',  'base' => 14000, 'per_kg' => 5000,  'days' => [2, 3]],
        3 => ['name' => 'Jawa Timur & Bali',      'base' => 20000, 'per_kg' => 7000,  'days' => [3, 4]],
        4 => ['name' => 'Sumatera',               'base' => 28000, 'per_kg' => 10000, 'days' => [4, 6]],
        5 => ['name' => 'Kalimantan, Sulawesi, Nusa Tenggara', 'base' => 40000, 'per_kg' => 15000, 'days' => [5, 8]],
        6 => ['name' => 'Maluku & Papua',         'base' => 60000, 'per_kg' => 25000, 'days' => [7, 12]],
    ],

    // route = hub transit setelah Hub Jakarta (urut dari Jakarta ke kota tujuan)
    'cities' => [
        'jakarta-selatan' => ['name' => 'Jakarta Selatan', 'province' => 'DKI Jakarta', 'zone' => 1, 'route' => []],
        'jakarta-pusat' => ['name' => 'Jakarta Pusat', 'province' => 'DKI Jakarta', 'zone' => 1, 'route' => []],
        'jakarta-utara' => ['name' => 'Jakarta Utara', 'province' => 'DKI Jakarta', 'zone' => 1, 'route' => []],
        'jakarta-barat' => ['name' => 'Jakarta Barat', 'province' => 'DKI Jakarta', 'zone' => 1, 'route' => []],
        'jakarta-timur' => ['name' => 'Jakarta Timur', 'province' => 'DKI Jakarta', 'zone' => 1, 'route' => []],
        'depok' => ['name' => 'Depok', 'province' => 'Jawa Barat', 'zone' => 1, 'route' => []],
        'bogor' => ['name' => 'Bogor', 'province' => 'Jawa Barat', 'zone' => 1, 'route' => ['Hub Bogor']],
        'bekasi' => ['name' => 'Bekasi', 'province' => 'Jawa Barat', 'zone' => 1, 'route' => []],
        'tangerang' => ['name' => 'Tangerang', 'province' => 'Banten', 'zone' => 1, 'route' => []],
        'tangerang-selatan' => ['name' => 'Tangerang Selatan', 'province' => 'Banten', 'zone' => 1, 'route' => []],
        'bandung' => ['name' => 'Bandung', 'province' => 'Jawa Barat', 'zone' => 2, 'route' => ['Hub Bandung']],
        'cirebon' => ['name' => 'Cirebon', 'province' => 'Jawa Barat', 'zone' => 2, 'route' => ['Hub Cirebon']],
        'semarang' => ['name' => 'Semarang', 'province' => 'Jawa Tengah', 'zone' => 2, 'route' => ['Hub Cirebon', 'Hub Semarang']],
        'surakarta' => ['name' => 'Surakarta (Solo)', 'province' => 'Jawa Tengah', 'zone' => 2, 'route' => ['Hub Cirebon', 'Hub Semarang', 'Hub Solo']],
        'yogyakarta' => ['name' => 'Yogyakarta', 'province' => 'DI Yogyakarta', 'zone' => 2, 'route' => ['Hub Cirebon', 'Hub Semarang', 'Hub Yogyakarta']],
        'surabaya' => ['name' => 'Surabaya', 'province' => 'Jawa Timur', 'zone' => 3, 'route' => ['Hub Semarang', 'Hub Surabaya']],
        'malang' => ['name' => 'Malang', 'province' => 'Jawa Timur', 'zone' => 3, 'route' => ['Hub Semarang', 'Hub Surabaya', 'Hub Malang']],
        'denpasar' => ['name' => 'Denpasar', 'province' => 'Bali', 'zone' => 3, 'route' => ['Hub Semarang', 'Hub Surabaya', 'Hub Denpasar']],
        'bandar-lampung' => ['name' => 'Bandar Lampung', 'province' => 'Lampung', 'zone' => 4, 'route' => ['Hub Bandar Lampung']],
        'palembang' => ['name' => 'Palembang', 'province' => 'Sumatera Selatan', 'zone' => 4, 'route' => ['Hub Bandar Lampung', 'Hub Palembang']],
        'jambi' => ['name' => 'Jambi', 'province' => 'Jambi', 'zone' => 4, 'route' => ['Hub Bandar Lampung', 'Hub Palembang', 'Hub Jambi']],
        'padang' => ['name' => 'Padang', 'province' => 'Sumatera Barat', 'zone' => 4, 'route' => ['Hub Bandar Lampung', 'Hub Palembang', 'Hub Padang']],
        'pekanbaru' => ['name' => 'Pekanbaru', 'province' => 'Riau', 'zone' => 4, 'route' => ['Hub Bandar Lampung', 'Hub Palembang', 'Hub Pekanbaru']],
        'batam' => ['name' => 'Batam', 'province' => 'Kepulauan Riau', 'zone' => 4, 'route' => ['Hub Bandar Lampung', 'Hub Pekanbaru', 'Hub Batam']],
        'medan' => ['name' => 'Medan', 'province' => 'Sumatera Utara', 'zone' => 4, 'route' => ['Hub Bandar Lampung', 'Hub Palembang', 'Hub Medan']],
        'banda-aceh' => ['name' => 'Banda Aceh', 'province' => 'Aceh', 'zone' => 4, 'route' => ['Hub Bandar Lampung', 'Hub Palembang', 'Hub Medan', 'Hub Banda Aceh']],
        'lhokseumawe' => ['name' => 'Lhokseumawe', 'province' => 'Aceh', 'zone' => 4, 'route' => ['Hub Bandar Lampung', 'Hub Palembang', 'Hub Medan', 'Hub Lhokseumawe']],
        'langsa' => ['name' => 'Langsa', 'province' => 'Aceh', 'zone' => 4, 'route' => ['Hub Bandar Lampung', 'Hub Palembang', 'Hub Medan', 'Hub Langsa']],
        'pontianak' => ['name' => 'Pontianak', 'province' => 'Kalimantan Barat', 'zone' => 5, 'route' => ['Hub Pontianak']],
        'banjarmasin' => ['name' => 'Banjarmasin', 'province' => 'Kalimantan Selatan', 'zone' => 5, 'route' => ['Hub Semarang', 'Hub Surabaya', 'Hub Banjarmasin']],
        'balikpapan' => ['name' => 'Balikpapan', 'province' => 'Kalimantan Timur', 'zone' => 5, 'route' => ['Hub Semarang', 'Hub Surabaya', 'Hub Balikpapan']],
        'samarinda' => ['name' => 'Samarinda', 'province' => 'Kalimantan Timur', 'zone' => 5, 'route' => ['Hub Semarang', 'Hub Surabaya', 'Hub Balikpapan', 'Hub Samarinda']],
        'makassar' => ['name' => 'Makassar', 'province' => 'Sulawesi Selatan', 'zone' => 5, 'route' => ['Hub Semarang', 'Hub Surabaya', 'Hub Makassar']],
        'manado' => ['name' => 'Manado', 'province' => 'Sulawesi Utara', 'zone' => 5, 'route' => ['Hub Semarang', 'Hub Surabaya', 'Hub Makassar', 'Hub Manado']],
        'mataram' => ['name' => 'Mataram', 'province' => 'Nusa Tenggara Barat', 'zone' => 5, 'route' => ['Hub Semarang', 'Hub Surabaya', 'Hub Denpasar', 'Hub Mataram']],
        'kupang' => ['name' => 'Kupang', 'province' => 'Nusa Tenggara Timur', 'zone' => 5, 'route' => ['Hub Semarang', 'Hub Surabaya', 'Hub Denpasar', 'Hub Kupang']],
        'ambon' => ['name' => 'Ambon', 'province' => 'Maluku', 'zone' => 6, 'route' => ['Hub Semarang', 'Hub Surabaya', 'Hub Makassar', 'Hub Ambon']],
        'jayapura' => ['name' => 'Jayapura', 'province' => 'Papua', 'zone' => 6, 'route' => ['Hub Semarang', 'Hub Surabaya', 'Hub Makassar', 'Hub Jayapura']],
    ],
];
