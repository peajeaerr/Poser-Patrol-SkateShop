<?php

/*
| Pengaturan pembayaran.
|
| QRIS : simpan gambar QRIS toko Anda (dari bank / e-wallet merchant) di
|        public/images/payment/qris.png  -> otomatis menggantikan QR demo.
| Bank : ubah daftar rekening di bawah.
*/
return [
    'merchant'  => 'Poser Patrol Skateshop',
    'qris_file' => 'images/payment/qris.png',
    'qris_demo' => 'images/payment/qris-demo.png',

    'banks' => [
        ['bank' => 'BCA', 'number' => '1234567890', 'name' => 'POSER PATROL SKATESHOP'],
        ['bank' => 'BRI', 'number' => '0987654321', 'name' => 'POSER PATROL SKATESHOP'],
    ],

    'methods' => [
        'QRIS'          => ['label' => 'QRIS',          'desc' => 'Scan kode QR dari e-wallet atau mobile banking apa pun.'],
        'Transfer Bank' => ['label' => 'Transfer Bank', 'desc' => 'Transfer ke rekening toko, lalu unggah bukti pembayaran.'],
        'COD'           => ['label' => 'COD',           'desc' => 'Bayar tunai saat barang diterima.'],
    ],
];
