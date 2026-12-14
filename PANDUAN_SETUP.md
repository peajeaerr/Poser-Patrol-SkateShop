# Poser Patrol Skateshop - Panduan

## Pasang / update (PENTING: struktur kategori berubah)
Ekstrak zip, timpa folder proyek, lalu jalankan:
```
php artisan migrate:fresh --seed
php artisan storage:link
php artisan view:clear
php artisan serve
```
`migrate:fresh --seed` MENGHAPUS semua data lama (produk, pesanan, user) lalu mengisi ulang katalog demo
dan akun demo. Dipakai karena kategori produk berubah total. Jangan jalankan di database yang sudah berisi data asli.

Akun demo (password: password123): admin@poserpatrol.com | customer@gmail.com
Login gagal? `php artisan admin:reset`

## Akun & alamat (seperti marketplace)
Menu **Akun Saya**: Profil (nama, HP, jenis kelamin, tanggal lahir, foto), Alamat (banyak alamat + alamat utama),
Pesanan, Wishlist, Ubah Password. Setelah daftar, pelanggan diarahkan untuk melengkapi alamat.
Di checkout, alamat utama terpilih otomatis; bisa memilih alamat lain atau mengisi alamat baru (opsional disimpan).
Setelah menimpa file jalankan `php artisan migrate` (menambah tabel alamat dan kolom profil).

## Yang perlu Anda sesuaikan
| Hal | File |
|---|---|
| Nomor HP, WhatsApp, Instagram/TikTok/YouTube, teks bar promo | `config/site.php` |
| Alamat toko, jam buka (halaman /shops) | `config/shops.php` |
| Tarif ongkir, estimasi hari, gratis ongkir, rute transit kota | `config/shipping.php` |
| QRIS (simpan gambar QRIS asli sebagai `public/images/payment/qris.png`) & nomor rekening | `config/payment.php` |
| Struktur kategori | `config/catalog.php` |
| Teks kebijakan retur / FAQ | `resources/views/support/index.blade.php` |

## Produk
Isi produk cepat: Admin > Products > **Impor CSV** (template tersedia). Cocok untuk memasukkan daftar produk
asli dari supplier Anda sekaligus. Produk dengan nama sama akan diperbarui, bukan digandakan.
Tanpa menghapus data, tambah produk demo saja: `php artisan db:seed --class=ProductSeeder`.
Katalog demo (brand & produk fiktif) hanya contoh. Ganti lewat Admin > Products:
nama, brand, kategori, harga, harga coret (label Sale), ukuran:stok (mis. `S:5, M:10`), berat (gram), foto.
Foto juga bisa disimpan di `public/images/products/` bernama slug produk (lihat README di folder itu).

## Pengiriman
Ongkir & estimasi adalah SIMULASI berbasis zona dari Jakarta Selatan (bukan API kurir real-time).
Admin menambah update lokasi paket di Admin > Orders (untuk pesanan Diproses/Dikirim).

## Sebelum online
- `.env`: APP_ENV=production, APP_DEBUG=false, APP_URL=domain Anda
- Ganti password akun demo
- `php artisan config:cache && php artisan route:cache && php artisan view:cache`
