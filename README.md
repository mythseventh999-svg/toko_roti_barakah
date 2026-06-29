# Toko Roti Barakah

Website toko roti berbasis CodeIgniter 3, Bootstrap, dan MySQL. Customer UI mengikuti arah Starbucks-inspired, kartu produk photo-first ala Airbnb, dan dashboard admin/kasir dibuat rapi seperti Airtable/Shopify.

## Tech Stack

- PHP 8.x
- CodeIgniter 3
- Bootstrap 5 lokal
- MySQL/MariaDB
- XAMPP/Apache

## Instalasi XAMPP

1. Copy folder project ini ke `C:\xampp\htdocs\toko_roti_barakah`.
2. Jalankan Apache dan MySQL dari XAMPP.
   Gunakan port default Apache: HTTP `80` dan HTTPS `443` jika SSL diaktifkan.
3. Buka phpMyAdmin, import file `database/toko_roti_barakah.sql`.
4. Cek konfigurasi database di `application/config/database.php`.
   Default: host `localhost`, user `root`, password kosong, database `toko_roti_barakah`.
5. Akses website:
   `http://localhost/toko_roti_barakah`

## Akun Dummy

| Role | Email | Password |
|---|---|---|
| Admin | admin@barakah.test | admin123 |
| Kasir | kasir@barakah.test | kasir123 |
| Pelanggan | pelanggan@barakah.test | pelanggan123 |

## Fitur Utama

- Landing page, katalog, detail produk.
- Register, login, logout, role redirect.
- Keranjang, checkout, invoice, riwayat pesanan.
- Notifikasi pelanggan saat status berubah.
- Dashboard admin dan kasir.
- CRUD produk, kategori, user.
- Manajemen pesanan dan update status.
- Laporan penjualan dan export CSV.
- Upload gambar produk dengan validasi jpg/jpeg/png/webp.

## Struktur Singkat

```text
application/
  controllers/
  models/
  views/
  helpers/
assets/
  frontend/css
  frontend/js
  uploads/products
database/
  toko_roti_barakah.sql
```

## Alur Testing

1. Login sebagai pelanggan.
2. Buka katalog produk.
3. Tambahkan produk ke keranjang.
4. Update jumlah di keranjang.
5. Checkout dengan COD, Transfer Bank, atau QRIS.
6. Buka riwayat pesanan dan detail invoice.
7. Login sebagai kasir atau admin.
8. Buka pesanan masuk, ubah status pesanan.
9. Login kembali sebagai pelanggan dan cek notifikasi.
10. Login sebagai admin untuk uji CRUD produk/kategori/user dan export laporan CSV.
