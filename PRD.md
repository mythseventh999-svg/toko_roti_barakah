# PRD.md — Product Requirements Document  
# Toko Roti Barakah

**Nama Produk:** Toko Roti Barakah  
**Jenis Produk:** Website toko roti berbasis web  
**Stack Utama:** CodeIgniter, Bootstrap, SB Admin, MySQL  
**Target Platform:** Web Desktop, Tablet, Mobile  
**Target Deployment:** Localhost XAMPP `htdocs`, dapat dikembangkan ke hosting/cloud tunnel  
**Versi Dokumen:** 1.0  
**Status:** Draft Final untuk Build Project  
**Pemilik Produk:** Toko Roti Barakah  
**Target Pengguna:** Admin, Kasir, Pelanggan  

---

## 1. Ringkasan Produk

Toko Roti Barakah adalah sistem toko roti berbasis web yang digunakan untuk menampilkan katalog produk roti, menerima pesanan pelanggan, memproses transaksi, mengelola produk, mengelola pesanan, dan menyediakan dashboard operasional untuk admin serta kasir.

Website ini harus memiliki tampilan yang **clean, mewah, hangat, nyaman, modern, dan premium lokal**. Sistem dibangun menggunakan **CodeIgniter** sebagai backend, **Bootstrap** sebagai frontend framework, dan **SB Admin** sebagai base dashboard admin/kasir.

Konsep UI utama:

```text
Customer UI  : Starbucks-inspired
Product UI   : Airbnb-style cards
Admin UI     : SB Admin custom dengan feel Airtable/Shopify
Warna        : Hijau tua + cream + coklat roti + gold
Feel         : Hangat, bersih, premium lokal, nyaman
```

---

## 2. Tujuan Produk

Tujuan utama sistem ini adalah membuat website toko roti yang:

1. Memudahkan pelanggan melihat produk roti.
2. Memudahkan pelanggan melakukan pemesanan online.
3. Memudahkan admin mengelola produk, kategori, user, dan laporan.
4. Memudahkan kasir memproses pesanan masuk.
5. Menyediakan sistem status pesanan yang jelas.
6. Menyediakan notifikasi status pesanan kepada pelanggan.
7. Menampilkan brand Toko Roti Barakah secara profesional dan premium.
8. Layak digunakan sebagai project final/tugas kampus berbasis CodeIgniter.

---

## 3. Latar Belakang Masalah

Banyak toko roti lokal masih mengelola pesanan secara manual melalui chat, catatan kertas, atau pesan langsung tanpa sistem yang terstruktur. Kondisi ini menyebabkan beberapa masalah:

- Data pesanan mudah tercecer.
- Status pesanan tidak terdokumentasi dengan baik.
- Stok produk sulit dipantau.
- Pelanggan tidak memiliki riwayat pesanan.
- Kasir/admin kesulitan mengelola transaksi harian.
- Tampilan digital toko kurang profesional.

Karena itu, dibutuhkan sistem web yang mampu menangani proses pemesanan roti secara lebih rapi, modern, dan mudah digunakan.

---

## 4. Target Pengguna

### 4.1 Admin

Admin adalah pengguna dengan hak akses tertinggi.

Kebutuhan admin:

- Mengelola produk.
- Mengelola kategori.
- Mengelola pesanan.
- Mengelola user.
- Melihat laporan penjualan.
- Memantau dashboard operasional.
- Mengubah status pesanan.
- Menghapus atau mengedit data penting.

### 4.2 Kasir

Kasir adalah pengguna internal yang fokus pada transaksi dan pemrosesan pesanan.

Kebutuhan kasir:

- Melihat pesanan masuk.
- Memproses pesanan.
- Mengubah status pesanan.
- Melihat transaksi harian.
- Mencetak invoice sederhana.

Kasir tidak boleh mengakses fitur sensitif seperti manajemen user penuh atau pengaturan sistem.

### 4.3 Pelanggan

Pelanggan adalah pengguna yang membeli produk roti melalui website.

Kebutuhan pelanggan:

- Register dan login.
- Melihat katalog produk.
- Melihat detail produk.
- Menambahkan produk ke keranjang.
- Checkout.
- Melihat riwayat pesanan.
- Melihat detail pesanan.
- Menerima notifikasi perubahan status pesanan.

---

## 5. Scope Produk

### 5.1 In Scope

Fitur yang wajib dibuat:

- Landing page/home.
- Katalog produk.
- Detail produk.
- Register/login/logout.
- Role-based access control.
- Keranjang belanja.
- Checkout.
- Riwayat pesanan pelanggan.
- Detail pesanan pelanggan.
- Notifikasi pelanggan.
- Dashboard admin.
- Dashboard kasir.
- CRUD produk.
- CRUD kategori.
- CRUD user.
- Manajemen pesanan.
- Update status pesanan.
- Histori status pesanan.
- Laporan penjualan sederhana.
- Upload gambar produk.
- Export laporan sederhana ke CSV.
- Validasi form.
- Proteksi akses berdasarkan role.
- Database MySQL.
- File SQL.
- README instalasi.
- UI responsive.

### 5.2 Out of Scope

Fitur yang tidak wajib untuk versi pertama:

- Payment gateway asli.
- Integrasi ongkir real-time.
- Integrasi WhatsApp API.
- Live chat.
- Multi-cabang toko.
- Sistem membership poin.
- Promo otomatis kompleks.
- Refund otomatis.
- Integrasi marketplace.
- Aplikasi Android/iOS native.
- Real-time notification menggunakan WebSocket.

---

## 6. Tech Stack

### 6.1 Backend

```text
Framework: CodeIgniter
Language : PHP
Pattern  : MVC
Database : MySQL
Server   : Apache via XAMPP
```

### 6.2 Frontend

```text
Framework CSS : Bootstrap
Template Admin: SB Admin
Custom CSS    : Toko Roti Barakah Theme
JavaScript    : Vanilla JS / Bootstrap JS
```

### 6.3 Database

```text
DBMS: MySQL / MariaDB
Tool: phpMyAdmin
```

### 6.4 Deployment Target

```text
Local:
http://localhost/toko_roti_barakah

Folder:
C:\xampp\htdocs\toko_roti_barakah
```

---

## 7. Branding dan UI/UX Direction

### 7.1 Brand Identity

```text
Nama Brand : Toko Roti Barakah
Tagline    : Roti Hangat, Fresh Setiap Hari
Karakter   : Hangat, bersih, nyaman, premium lokal, halal-friendly
```

### 7.2 Color Palette

```css
:root {
  --barakah-green: #0F5C3B;
  --barakah-dark: #183B2D;
  --barakah-cream: #FFF7E8;
  --barakah-bread: #C47A32;
  --barakah-gold: #D6A84F;
  --barakah-white: #FFFFFF;
  --barakah-text: #1F2933;
}
```

### 7.3 UI Principles

- Clean layout.
- Banyak whitespace.
- Rounded corner lembut.
- Shadow halus.
- Navigasi jelas.
- CTA terlihat kuat.
- Foto produk menjadi fokus utama.
- Tidak terlalu banyak warna.
- Tidak terlalu banyak elemen bergerak.
- Text mudah dibaca.
- Layout mobile tidak pecah.

### 7.4 Customer UI

Customer UI menggunakan konsep:

```text
Starbucks-inspired:
- Hijau tua dominan.
- Background cream.
- Hero section besar.
- Foto produk besar.
- Feel café premium.
- Button rounded.
```

### 7.5 Product Card UI

Product card menggunakan konsep:

```text
Airbnb-style cards:
- Foto besar di bagian atas.
- Card putih.
- Rounded corner besar.
- Shadow lembut.
- Informasi produk ringkas.
- CTA jelas.
```

### 7.6 Admin UI

Admin/kasir menggunakan:

```text
SB Admin custom:
- Sidebar hijau tua.
- Topbar clean.
- Card statistik modern.
- Table bersih.
- Badge status jelas.
- Feel mirip Airtable/Shopify dashboard.
```

---

## 8. Role dan Permission Matrix

| Fitur | Admin | Kasir | Pelanggan |
|---|---:|---:|---:|
| Login | Ya | Ya | Ya |
| Register | Opsional | Tidak | Ya |
| Lihat Home | Ya | Ya | Ya |
| Lihat Katalog | Ya | Ya | Ya |
| Tambah ke Keranjang | Tidak wajib | Tidak wajib | Ya |
| Checkout | Tidak wajib | Tidak wajib | Ya |
| Lihat Pesanan Sendiri | Tidak wajib | Tidak wajib | Ya |
| Lihat Semua Pesanan | Ya | Ya | Tidak |
| Update Status Pesanan | Ya | Ya | Tidak |
| CRUD Produk | Ya | Tidak | Tidak |
| CRUD Kategori | Ya | Tidak | Tidak |
| CRUD User | Ya | Tidak | Tidak |
| Laporan Penjualan | Ya | Terbatas | Tidak |
| Upload Gambar Produk | Ya | Tidak | Tidak |
| Export CSV | Ya | Opsional | Tidak |

---

## 9. Functional Requirements

## 9.1 Authentication

### Deskripsi

Sistem harus menyediakan fitur autentikasi untuk admin, kasir, dan pelanggan.

### Requirement

- User bisa login menggunakan email dan password.
- Pelanggan bisa register.
- Password wajib di-hash.
- Session login harus menyimpan informasi user.
- Logout harus menghancurkan session.
- User yang belum login tidak boleh mengakses halaman internal.
- User yang login diarahkan sesuai role.

### Acceptance Criteria

- Login berhasil jika email dan password valid.
- Login gagal jika email/password salah.
- Password tidak tersimpan dalam bentuk plain text.
- Admin diarahkan ke `/admin/dashboard`.
- Kasir diarahkan ke `/kasir/dashboard`.
- Pelanggan diarahkan ke home atau halaman pesanan/katalog.
- Logout menghapus session dan kembali ke halaman login.

---

## 9.2 Home Page

### Deskripsi

Home page adalah halaman utama pelanggan yang menampilkan identitas brand, produk unggulan, kategori, promo, dan alasan memilih Toko Roti Barakah.

### Requirement

Home page harus memiliki:

- Navbar.
- Hero section.
- Headline: `Roti Hangat, Fresh Setiap Hari`.
- CTA: `Lihat Produk`.
- CTA: `Pesan Sekarang`.
- Section best seller.
- Section kategori.
- Section promo.
- Section keunggulan.
- Section testimoni.
- Footer.

### Acceptance Criteria

- Home page dapat diakses dari `/`.
- Tampilan responsive.
- CTA menuju halaman produk atau katalog.
- Produk best seller tampil jika tersedia.
- Layout tidak pecah di mobile.

---

## 9.3 Katalog Produk

### Deskripsi

Halaman katalog menampilkan semua produk aktif yang tersedia untuk pelanggan.

### Requirement

- Menampilkan produk aktif.
- Menampilkan foto produk.
- Menampilkan nama produk.
- Menampilkan harga.
- Menampilkan kategori.
- Menampilkan stok.
- Menampilkan badge best seller jika produk best seller.
- Search produk.
- Filter kategori.
- Sort produk terbaru atau harga.
- Tombol detail.
- Tombol tambah ke keranjang.

### Acceptance Criteria

- Produk aktif tampil di katalog.
- Produk nonaktif tidak tampil ke pelanggan.
- Search mengembalikan produk sesuai keyword.
- Filter kategori berjalan.
- Card responsive 4 kolom desktop, 2 kolom tablet, 1 kolom mobile.
- Tombol tambah ke keranjang bekerja jika user login.

---

## 9.4 Detail Produk

### Deskripsi

Halaman detail produk menampilkan informasi lengkap satu produk.

### Requirement

- Foto produk besar.
- Nama produk.
- Harga.
- Deskripsi.
- Kategori.
- Stok.
- Input jumlah.
- Tombol tambah ke keranjang.
- Produk terkait.

### Acceptance Criteria

- Detail produk bisa dibuka menggunakan slug.
- Jumlah tidak boleh melebihi stok.
- Produk terkait tampil berdasarkan kategori yang sama.
- Jika produk tidak ditemukan, tampilkan halaman 404 atau pesan produk tidak ditemukan.

---

## 9.5 Keranjang

### Deskripsi

Keranjang menyimpan produk yang ingin dibeli pelanggan sebelum checkout.

### Requirement

- Pelanggan bisa menambahkan produk ke keranjang.
- Pelanggan bisa melihat daftar item.
- Pelanggan bisa mengubah jumlah.
- Pelanggan bisa menghapus item.
- Sistem menghitung subtotal dan total.
- Produk yang stoknya habis tidak bisa checkout.

### Acceptance Criteria

- Item masuk ke keranjang sesuai user login.
- Keranjang user tidak bercampur dengan user lain.
- Update jumlah mengubah subtotal.
- Hapus item menghapus produk dari keranjang.
- Total belanja akurat.

---

## 9.6 Checkout

### Deskripsi

Checkout digunakan pelanggan untuk membuat pesanan dari isi keranjang.

### Requirement

Form checkout harus memiliki:

- Nama pelanggan.
- Nomor HP.
- Alamat.
- Catatan pesanan.
- Metode pembayaran:
  - COD
  - Transfer Bank
  - QRIS
- Ringkasan pesanan.
- Total pembayaran.
- Tombol buat pesanan.

### Business Rules

- User harus login.
- Keranjang tidak boleh kosong.
- Stok harus cukup.
- Stok berkurang setelah pesanan berhasil dibuat.
- Invoice dibuat otomatis.
- Status awal pesanan adalah `Menunggu Konfirmasi`.

### Acceptance Criteria

- Checkout berhasil membuat data di tabel `orders`.
- Checkout berhasil membuat data di tabel `order_items`.
- Stok produk berkurang sesuai jumlah pembelian.
- Keranjang kosong setelah checkout sukses.
- Pelanggan diarahkan ke detail pesanan.
- Jika stok tidak cukup, checkout gagal dengan pesan jelas.

---

## 9.7 Pesanan Pelanggan

### Deskripsi

Pelanggan dapat melihat daftar pesanan dan detail pesanan miliknya sendiri.

### Requirement

- Riwayat pesanan.
- Detail pesanan.
- Invoice number.
- Status pesanan.
- Timeline status.
- Item pesanan.
- Total pembayaran.
- Metode pembayaran.

### Acceptance Criteria

- Pelanggan hanya bisa melihat pesanan miliknya sendiri.
- Pelanggan tidak bisa membuka invoice milik user lain.
- Timeline status tampil berdasarkan histori.
- Status terbaru tampil jelas.

---

## 9.8 Notifikasi Pelanggan

### Deskripsi

Sistem membuat notifikasi ketika status pesanan berubah.

### Requirement

- Notifikasi dibuat saat admin/kasir update status.
- Notifikasi memiliki title.
- Notifikasi memiliki message.
- Notifikasi bisa ditandai sudah dibaca.
- Notifikasi hanya tampil untuk user terkait.

### Acceptance Criteria

- Saat status berubah, data masuk ke tabel `notifications`.
- Pelanggan bisa melihat daftar notifikasi.
- Pelanggan bisa membuka detail pesanan dari notifikasi.
- Status baca/tidak baca berjalan.

---

## 9.9 Dashboard Admin

### Deskripsi

Dashboard admin menampilkan ringkasan operasional toko.

### Requirement

Dashboard admin menampilkan:

- Total produk.
- Total pesanan hari ini.
- Total omzet hari ini.
- Total pelanggan.
- Pesanan pending.
- Stok hampir habis.
- Grafik penjualan sederhana.
- Pesanan terbaru.
- Produk terlaris.

### Acceptance Criteria

- Semua data berasal dari database.
- Statistik sesuai data aktual.
- Card statistik tampil rapi.
- Dashboard responsive.
- Admin harus login untuk mengakses dashboard.

---

## 9.10 Manajemen Produk

### Deskripsi

Admin dapat mengelola produk toko.

### Requirement

Admin dapat:

- Melihat daftar produk.
- Menambah produk.
- Mengedit produk.
- Menghapus produk.
- Upload gambar produk.
- Mengatur kategori.
- Mengatur harga.
- Mengatur stok.
- Mengatur status aktif/nonaktif.
- Mengatur best seller.

### Field Produk

- ID.
- Category ID.
- Name.
- Slug.
- Description.
- Price.
- Stock.
- Image.
- Is Best Seller.
- Status.
- Created At.
- Updated At.

### Acceptance Criteria

- Produk baru tersimpan ke database.
- Slug dibuat otomatis atau dapat diinput.
- Gambar tersimpan di folder upload.
- File upload dibatasi jpg/jpeg/png/webp.
- Produk bisa diedit.
- Produk bisa dihapus.
- Produk nonaktif tidak tampil di katalog pelanggan.

---

## 9.11 Manajemen Kategori

### Deskripsi

Admin dapat mengelola kategori produk.

### Requirement

Admin dapat:

- Melihat daftar kategori.
- Menambah kategori.
- Mengedit kategori.
- Menghapus kategori.
- Mengisi nama kategori.
- Mengisi slug.
- Mengisi deskripsi.

### Acceptance Criteria

- Kategori tersimpan ke database.
- Kategori bisa digunakan oleh produk.
- Kategori yang memiliki produk sebaiknya tidak langsung dihapus tanpa validasi.
- Slug kategori unik.

---

## 9.12 Manajemen Pesanan

### Deskripsi

Admin dan kasir dapat melihat serta memproses pesanan.

### Requirement

- List semua pesanan.
- Filter status.
- Filter tanggal.
- Search invoice/nama pelanggan.
- Detail pesanan.
- Update status.
- Batalkan pesanan.
- Cetak invoice sederhana.

### Status Pesanan

```text
Menunggu Konfirmasi
Diproses
Sedang Dibuat
Siap Diambil
Dikirim
Selesai
Dibatalkan
```

### Acceptance Criteria

- Admin bisa melihat semua pesanan.
- Kasir bisa melihat semua pesanan operasional.
- Status bisa diubah.
- Perubahan status masuk ke `order_status_histories`.
- Perubahan status membuat notifikasi pelanggan.
- Invoice bisa dilihat/cetak sederhana.

---

## 9.13 Manajemen User

### Deskripsi

Admin dapat mengelola user sistem.

### Requirement

Admin dapat:

- Melihat daftar user.
- Menambah user.
- Mengedit user.
- Menghapus user.
- Mengubah role.
- Mengubah status aktif/nonaktif.

### Acceptance Criteria

- Hanya admin yang bisa mengakses fitur ini.
- Password user baru di-hash.
- Role user valid: `admin`, `kasir`, `pelanggan`.
- User nonaktif tidak bisa login.
- Kasir tidak bisa mengakses halaman ini.

---

## 9.14 Laporan Penjualan

### Deskripsi

Admin dapat melihat laporan penjualan sederhana.

### Requirement

Laporan menampilkan:

- Filter tanggal.
- Total transaksi.
- Total omzet.
- Produk terlaris.
- Tabel transaksi.
- Export CSV sederhana.

### Acceptance Criteria

- Data laporan sesuai filter tanggal.
- Total omzet akurat.
- Produk terlaris dihitung dari order item.
- Export CSV menghasilkan file yang bisa dibuka di Excel.
- Hanya admin yang bisa mengakses laporan penuh.

---

## 9.15 Dashboard Kasir

### Deskripsi

Dashboard kasir digunakan untuk memproses pesanan harian.

### Requirement

Dashboard kasir menampilkan:

- Pesanan masuk.
- Pesanan diproses.
- Pesanan selesai hari ini.
- Total transaksi hari ini.
- Tabel pesanan terbaru.

### Acceptance Criteria

- Kasir login diarahkan ke dashboard kasir.
- Kasir tidak melihat menu admin sensitif.
- Kasir bisa update status pesanan.
- Kasir bisa melihat transaksi.

---

## 10. User Stories

### 10.1 Pelanggan

```text
Sebagai pelanggan, saya ingin melihat katalog produk agar saya bisa memilih roti yang ingin dibeli.
```

```text
Sebagai pelanggan, saya ingin menambahkan produk ke keranjang agar saya bisa membeli beberapa produk sekaligus.
```

```text
Sebagai pelanggan, saya ingin checkout dengan data alamat dan nomor HP agar toko bisa memproses pesanan saya.
```

```text
Sebagai pelanggan, saya ingin melihat status pesanan agar saya tahu apakah pesanan sedang dibuat, dikirim, atau selesai.
```

```text
Sebagai pelanggan, saya ingin mendapatkan notifikasi saat status pesanan berubah agar saya tidak perlu bertanya manual.
```

### 10.2 Admin

```text
Sebagai admin, saya ingin mengelola produk agar katalog toko selalu update.
```

```text
Sebagai admin, saya ingin melihat laporan penjualan agar saya dapat mengevaluasi performa toko.
```

```text
Sebagai admin, saya ingin mengelola user agar akses sistem tetap aman.
```

```text
Sebagai admin, saya ingin melihat dashboard ringkasan agar saya cepat mengetahui kondisi toko hari ini.
```

### 10.3 Kasir

```text
Sebagai kasir, saya ingin melihat pesanan masuk agar saya bisa segera memproses transaksi.
```

```text
Sebagai kasir, saya ingin mengubah status pesanan agar pelanggan tahu progres pesanannya.
```

```text
Sebagai kasir, saya ingin mencetak invoice sederhana agar transaksi bisa terdokumentasi.
```

---

## 11. Database Requirements

## 11.1 Tabel `users`

| Field | Type | Constraint |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| name | VARCHAR(100) | NOT NULL |
| email | VARCHAR(150) | UNIQUE, NOT NULL |
| password | VARCHAR(255) | NOT NULL |
| phone | VARCHAR(30) | NULL |
| address | TEXT | NULL |
| role | ENUM/admin/kasir/pelanggan | NOT NULL |
| status | ENUM/active/inactive | DEFAULT active |
| created_at | DATETIME | NULL |
| updated_at | DATETIME | NULL |

## 11.2 Tabel `categories`

| Field | Type | Constraint |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| name | VARCHAR(100) | NOT NULL |
| slug | VARCHAR(120) | UNIQUE, NOT NULL |
| description | TEXT | NULL |
| created_at | DATETIME | NULL |
| updated_at | DATETIME | NULL |

## 11.3 Tabel `products`

| Field | Type | Constraint |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| category_id | INT | FK |
| name | VARCHAR(150) | NOT NULL |
| slug | VARCHAR(170) | UNIQUE, NOT NULL |
| description | TEXT | NULL |
| price | DECIMAL(12,2) | NOT NULL |
| stock | INT | DEFAULT 0 |
| image | VARCHAR(255) | NULL |
| is_best_seller | TINYINT(1) | DEFAULT 0 |
| status | ENUM/active/inactive | DEFAULT active |
| created_at | DATETIME | NULL |
| updated_at | DATETIME | NULL |

## 11.4 Tabel `carts`

| Field | Type | Constraint |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| user_id | INT | FK |
| product_id | INT | FK |
| quantity | INT | NOT NULL |
| created_at | DATETIME | NULL |
| updated_at | DATETIME | NULL |

## 11.5 Tabel `orders`

| Field | Type | Constraint |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| user_id | INT | FK |
| invoice_number | VARCHAR(100) | UNIQUE |
| customer_name | VARCHAR(100) | NOT NULL |
| customer_phone | VARCHAR(30) | NOT NULL |
| customer_address | TEXT | NOT NULL |
| payment_method | ENUM/COD/Transfer Bank/QRIS | NOT NULL |
| notes | TEXT | NULL |
| total_amount | DECIMAL(12,2) | NOT NULL |
| status | VARCHAR(50) | NOT NULL |
| created_at | DATETIME | NULL |
| updated_at | DATETIME | NULL |

## 11.6 Tabel `order_items`

| Field | Type | Constraint |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| order_id | INT | FK |
| product_id | INT | FK |
| product_name | VARCHAR(150) | NOT NULL |
| price | DECIMAL(12,2) | NOT NULL |
| quantity | INT | NOT NULL |
| subtotal | DECIMAL(12,2) | NOT NULL |
| created_at | DATETIME | NULL |
| updated_at | DATETIME | NULL |

## 11.7 Tabel `notifications`

| Field | Type | Constraint |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| user_id | INT | FK |
| order_id | INT | FK |
| title | VARCHAR(150) | NOT NULL |
| message | TEXT | NOT NULL |
| is_read | TINYINT(1) | DEFAULT 0 |
| created_at | DATETIME | NULL |

## 11.8 Tabel `order_status_histories`

| Field | Type | Constraint |
|---|---|---|
| id | INT | PK, AUTO_INCREMENT |
| order_id | INT | FK |
| status | VARCHAR(50) | NOT NULL |
| note | TEXT | NULL |
| changed_by | INT | FK users.id |
| created_at | DATETIME | NULL |

---

## 12. Routing Requirements

## 12.1 Public Routes

```text
GET  /
GET  /produk
GET  /produk/{slug}
GET  /login
GET  /register
POST /login
POST /register
GET  /logout
```

## 12.2 Customer Routes

```text
GET  /keranjang
POST /keranjang/tambah
POST /keranjang/update
POST /keranjang/hapus
GET  /checkout
POST /checkout
GET  /pesanan
GET  /pesanan/{invoice}
GET  /notifikasi
POST /notifikasi/read/{id}
```

## 12.3 Admin Routes

```text
GET  /admin/dashboard
GET  /admin/produk
GET  /admin/produk/create
POST /admin/produk/store
GET  /admin/produk/edit/{id}
POST /admin/produk/update/{id}
POST /admin/produk/delete/{id}

GET  /admin/kategori
GET  /admin/kategori/create
POST /admin/kategori/store
GET  /admin/kategori/edit/{id}
POST /admin/kategori/update/{id}
POST /admin/kategori/delete/{id}

GET  /admin/pesanan
GET  /admin/pesanan/{id}
POST /admin/pesanan/update-status/{id}

GET  /admin/user
GET  /admin/user/create
POST /admin/user/store
GET  /admin/user/edit/{id}
POST /admin/user/update/{id}
POST /admin/user/delete/{id}

GET  /admin/laporan
GET  /admin/laporan/export-csv
```

## 12.4 Kasir Routes

```text
GET  /kasir/dashboard
GET  /kasir/pesanan
GET  /kasir/pesanan/{id}
POST /kasir/pesanan/update-status/{id}
GET  /kasir/transaksi
GET  /kasir/invoice/{id}
```

---

## 13. System Flow

## 13.1 Flow Pemesanan Pelanggan

```text
1. Pelanggan membuka website.
2. Pelanggan melihat katalog produk.
3. Pelanggan login/register.
4. Pelanggan menambahkan produk ke keranjang.
5. Pelanggan membuka halaman keranjang.
6. Pelanggan klik checkout.
7. Pelanggan mengisi data checkout.
8. Sistem validasi stok.
9. Sistem membuat invoice.
10. Sistem menyimpan order dan order_items.
11. Sistem mengurangi stok produk.
12. Sistem menghapus isi keranjang.
13. Pesanan masuk ke dashboard admin/kasir.
14. Pelanggan melihat detail pesanan.
```

## 13.2 Flow Update Status Pesanan

```text
1. Admin/kasir membuka daftar pesanan.
2. Admin/kasir membuka detail pesanan.
3. Admin/kasir memilih status baru.
4. Sistem update status di tabel orders.
5. Sistem menyimpan histori di order_status_histories.
6. Sistem membuat notifikasi untuk pelanggan.
7. Pelanggan melihat notifikasi.
8. Pelanggan membuka detail pesanan.
```

---

## 14. Business Rules

### 14.1 Stok

- Stok tidak boleh minus.
- Checkout gagal jika stok tidak cukup.
- Stok berkurang setelah checkout sukses.
- Produk dengan stok 0 tetap boleh tampil, tetapi tombol tambah ke keranjang harus disabled atau diberi label habis.

### 14.2 Pesanan

- Status awal pesanan adalah `Menunggu Konfirmasi`.
- Invoice number harus unik.
- Pelanggan hanya bisa melihat pesanan miliknya.
- Admin dan kasir bisa melihat semua pesanan.
- Setiap update status wajib dicatat di histori.

### 14.3 User

- Email harus unik.
- Password harus di-hash.
- Role hanya boleh:
  - admin
  - kasir
  - pelanggan
- User inactive tidak boleh login.

### 14.4 Upload Gambar

- Format yang diizinkan:
  - jpg
  - jpeg
  - png
  - webp
- File harus di-rename.
- Ukuran file harus dibatasi.
- Path gambar disimpan di database.
- Jika gambar tidak ada, tampilkan placeholder.

---

## 15. Non-Functional Requirements

## 15.1 Performance

- Halaman utama harus ringan.
- Gambar produk harus proporsional.
- Query database harus efisien.
- Gunakan pagination untuk daftar besar.
- Hindari load data terlalu banyak dalam satu halaman.

## 15.2 Security

- Password hash.
- Validasi server-side.
- Escape output.
- Proteksi XSS.
- Proteksi CSRF jika tersedia.
- Query builder/prepared statement.
- Upload file dibatasi.
- Role-based access control.
- Tidak menampilkan error database mentah ke user.
- Session harus diperiksa pada halaman internal.

## 15.3 Usability

- Navigasi mudah dipahami.
- Tombol utama jelas.
- Pesan error mudah dimengerti.
- Form tidak membingungkan.
- Checkout sederhana.
- Dashboard admin/kasir tidak ramai.

## 15.4 Compatibility

- Desktop Chrome.
- Desktop Edge.
- Mobile Chrome.
- Tablet browser.
- XAMPP lokal.

## 15.5 Maintainability

- Struktur MVC rapi.
- Controller tidak terlalu gemuk.
- Model fokus pada query database.
- View tidak berisi logic kompleks.
- CSS custom dipisah.
- Asset tersusun rapi.
- Nama file dan folder konsisten.

---

## 16. UI Component Requirements

## 16.1 Customer Components

- Navbar.
- Hero section.
- Product card.
- Category card.
- Promo banner.
- Testimonial card.
- Footer.
- Cart table/card.
- Checkout form.
- Order status timeline.
- Notification list.

## 16.2 Admin Components

- Sidebar.
- Topbar.
- Stat card.
- Data table.
- Filter bar.
- Search input.
- Status badge.
- Action button.
- Modal confirmation.
- Form input.
- Alert success/error.

## 16.3 Badge Status

| Status | Style |
|---|---|
| Menunggu Konfirmasi | Warning |
| Diproses | Primary |
| Sedang Dibuat | Info |
| Siap Diambil | Success |
| Dikirim | Dark |
| Selesai | Success |
| Dibatalkan | Danger |

---

## 17. Data Dummy / Seeder

## 17.1 User Dummy

| Name | Email | Password | Role |
|---|---|---|---|
| Admin Barakah | admin@barakah.test | admin123 | admin |
| Kasir Barakah | kasir@barakah.test | kasir123 | kasir |
| Pelanggan Demo | pelanggan@barakah.test | pelanggan123 | pelanggan |

Catatan:

- Password pada database harus sudah di-hash.
- Password plain text hanya ditulis di README untuk kebutuhan testing lokal.

## 17.2 Kategori Dummy

- Roti Manis
- Roti Tawar
- Donat
- Pastry
- Paket Hemat

## 17.3 Produk Dummy

- Roti Coklat
- Roti Keju
- Roti Sobek
- Donat Gula
- Croissant Butter
- Roti Tawar Premium
- Paket Sarapan Barakah
- Banana Bread

---

## 18. File dan Folder Requirement

Jika menggunakan CodeIgniter 3:

```text
toko_roti_barakah/
├── application/
│   ├── controllers/
│   │   ├── Auth.php
│   │   ├── Home.php
│   │   ├── Product.php
│   │   ├── Cart.php
│   │   ├── Checkout.php
│   │   ├── Order.php
│   │   ├── Notification.php
│   │   └── admin/
│   │       ├── Dashboard.php
│   │       ├── Product.php
│   │       ├── Category.php
│   │       ├── Order.php
│   │       ├── User.php
│   │       └── Report.php
│   │
│   ├── models/
│   │   ├── User_model.php
│   │   ├── Product_model.php
│   │   ├── Category_model.php
│   │   ├── Cart_model.php
│   │   ├── Order_model.php
│   │   ├── Order_item_model.php
│   │   ├── Notification_model.php
│   │   └── Report_model.php
│   │
│   ├── views/
│   │   ├── layouts/
│   │   ├── frontend/
│   │   ├── auth/
│   │   ├── admin/
│   │   └── kasir/
│   │
│   └── config/
│
├── assets/
│   ├── frontend/
│   │   ├── css/
│   │   ├── js/
│   │   └── img/
│   ├── admin/
│   │   ├── css/
│   │   ├── js/
│   │   └── img/
│   └── uploads/
│       └── products/
│
├── database/
│   └── toko_roti_barakah.sql
│
├── README.md
└── PRD.md
```

---

## 19. Milestone Development

## 19.1 Milestone 1 — Project Setup

Deliverables:

- Setup CodeIgniter.
- Setup database connection.
- Setup Bootstrap.
- Setup SB Admin.
- Setup folder assets.
- Setup base layout frontend.
- Setup base layout admin.

Acceptance:

- Project bisa dibuka di localhost.
- Tidak ada error PHP fatal.
- Asset CSS/JS load dengan benar.

## 19.2 Milestone 2 — Authentication & Role

Deliverables:

- Login.
- Register pelanggan.
- Logout.
- Session.
- Role redirect.
- Access guard.

Acceptance:

- Admin, kasir, pelanggan bisa login.
- Halaman internal terlindungi.
- Redirect sesuai role.

## 19.3 Milestone 3 — Produk dan Kategori

Deliverables:

- CRUD kategori.
- CRUD produk.
- Upload gambar.
- Katalog produk.
- Detail produk.

Acceptance:

- Produk tampil di katalog.
- Produk bisa ditambah/edit/hapus admin.
- Upload gambar berjalan.

## 19.4 Milestone 4 — Cart dan Checkout

Deliverables:

- Keranjang.
- Update quantity.
- Hapus item.
- Checkout.
- Generate invoice.
- Kurangi stok.

Acceptance:

- Pelanggan bisa membuat pesanan.
- Stok berkurang.
- Order masuk database.

## 19.5 Milestone 5 — Order Management

Deliverables:

- Admin list pesanan.
- Kasir list pesanan.
- Detail pesanan.
- Update status.
- Histori status.
- Notifikasi pelanggan.

Acceptance:

- Status pesanan bisa berubah.
- Pelanggan menerima notifikasi.
- Timeline status tampil.

## 19.6 Milestone 6 — Dashboard dan Laporan

Deliverables:

- Dashboard admin.
- Dashboard kasir.
- Statistik.
- Laporan penjualan.
- Export CSV.

Acceptance:

- Data statistik akurat.
- Laporan bisa difilter.
- Export CSV berjalan.

## 19.7 Milestone 7 — UI/UX Polish dan QA

Deliverables:

- Responsive check.
- UI polish.
- Bug fixing.
- README.
- SQL final.
- Acceptance test.

Acceptance:

- Tampilan clean dan nyaman.
- Semua fitur utama berjalan.
- Project siap presentasi.

---

## 20. Acceptance Criteria Global

Project dianggap selesai jika seluruh kriteria berikut terpenuhi:

1. Website bisa dibuka dari localhost.
2. Login admin, kasir, pelanggan berjalan.
3. Register pelanggan berjalan.
4. Role-based access control berjalan.
5. Produk tampil di halaman katalog.
6. Detail produk bisa dibuka.
7. Produk bisa ditambah ke keranjang.
8. Keranjang bisa update quantity.
9. Checkout berhasil membuat pesanan.
10. Invoice otomatis dibuat.
11. Stok produk berkurang setelah checkout.
12. Pesanan muncul di dashboard admin/kasir.
13. Admin/kasir bisa update status.
14. Histori status tersimpan.
15. Notifikasi pelanggan dibuat.
16. Pelanggan bisa melihat riwayat pesanan.
17. Pelanggan hanya bisa melihat pesanannya sendiri.
18. Admin bisa CRUD produk.
19. Admin bisa CRUD kategori.
20. Admin bisa CRUD user.
21. Admin bisa melihat laporan penjualan.
22. Export CSV berjalan.
23. Upload gambar produk berjalan.
24. Password di-hash.
25. Validasi form berjalan.
26. UI responsive di laptop.
27. UI responsive di HP.
28. Tidak ada error PHP fatal.
29. Tidak ada layout pecah.
30. File SQL dan README tersedia.

---

## 21. QA Checklist

## 21.1 Authentication Test

- [ ] Login admin berhasil.
- [ ] Login kasir berhasil.
- [ ] Login pelanggan berhasil.
- [ ] Login gagal dengan password salah.
- [ ] Register pelanggan berhasil.
- [ ] Logout berhasil.
- [ ] User inactive tidak bisa login.
- [ ] Admin tidak diarahkan ke halaman pelanggan setelah login.
- [ ] Kasir tidak bisa membuka `/admin/user`.

## 21.2 Product Test

- [ ] Admin bisa tambah produk.
- [ ] Admin bisa edit produk.
- [ ] Admin bisa hapus produk.
- [ ] Admin bisa upload gambar produk.
- [ ] Produk aktif tampil di katalog.
- [ ] Produk nonaktif tidak tampil di katalog.
- [ ] Search produk berjalan.
- [ ] Filter kategori berjalan.
- [ ] Detail produk terbuka berdasarkan slug.

## 21.3 Cart Test

- [ ] Pelanggan bisa tambah produk ke keranjang.
- [ ] Quantity bisa diubah.
- [ ] Item bisa dihapus.
- [ ] Total belanja benar.
- [ ] User A tidak melihat keranjang User B.
- [ ] Produk stok habis tidak bisa checkout.

## 21.4 Checkout Test

- [ ] Checkout dengan COD berhasil.
- [ ] Checkout dengan Transfer Bank berhasil.
- [ ] Checkout dengan QRIS berhasil.
- [ ] Invoice terbentuk.
- [ ] Order item tersimpan.
- [ ] Stok berkurang.
- [ ] Keranjang kosong setelah checkout.
- [ ] Checkout gagal jika keranjang kosong.
- [ ] Checkout gagal jika stok tidak cukup.

## 21.5 Order Test

- [ ] Admin melihat semua pesanan.
- [ ] Kasir melihat semua pesanan operasional.
- [ ] Pelanggan melihat pesanan sendiri.
- [ ] Pelanggan tidak bisa membuka invoice user lain.
- [ ] Admin bisa update status.
- [ ] Kasir bisa update status.
- [ ] Histori status tersimpan.
- [ ] Notifikasi pelanggan dibuat.
- [ ] Invoice bisa dicetak sederhana.

## 21.6 Report Test

- [ ] Laporan tampil.
- [ ] Filter tanggal berjalan.
- [ ] Total omzet benar.
- [ ] Total transaksi benar.
- [ ] Produk terlaris benar.
- [ ] Export CSV berjalan.

## 21.7 UI/UX Test

- [ ] Home page rapi di desktop.
- [ ] Home page rapi di mobile.
- [ ] Product card tidak pecah.
- [ ] Checkout mudah dipahami.
- [ ] Dashboard admin rapi.
- [ ] Dashboard kasir rapi.
- [ ] Table tidak overflow parah di mobile.
- [ ] Button dan badge konsisten.
- [ ] Warna sesuai brand.
- [ ] Text readable.

---

## 22. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Routing CodeIgniter error | Halaman tidak terbuka | Buat route jelas dan test per halaman |
| Asset tidak load | UI rusak | Gunakan base_url dan path asset konsisten |
| Upload gambar gagal | Produk tidak punya gambar | Validasi folder permission dan format file |
| Stok minus | Data transaksi tidak valid | Validasi stok sebelum checkout |
| Role bocor | Security issue | Buat middleware/helper access guard |
| Password plain text | Security issue | Gunakan password_hash |
| Query error | Sistem crash | Gunakan query builder dan validasi input |
| UI terlalu ramai | UX buruk | Gunakan whitespace dan desain minimal premium |
| Mobile layout pecah | Tidak nyaman dipakai | Test responsive Bootstrap secara berkala |

---

## 23. Definition of Done

Project dinyatakan selesai apabila:

- Semua fitur MVP berjalan.
- Semua role bisa login dan diarahkan sesuai hak akses.
- Semua halaman utama responsive.
- Database sinkron dengan source code.
- File SQL tersedia.
- README tersedia.
- PRD tersedia.
- Tidak ada error fatal.
- UI customer sesuai konsep premium hangat.
- UI admin/kasir rapi dan profesional.
- Sistem siap dipresentasikan sebagai project toko roti berbasis CodeIgniter.

---

## 24. README Requirement

README.md minimal harus berisi:

```text
1. Nama project.
2. Deskripsi project.
3. Tech stack.
4. Cara install di XAMPP.
5. Cara import database.
6. Cara konfigurasi database.
7. URL akses lokal.
8. Akun dummy.
9. Struktur folder singkat.
10. Fitur utama.
11. Cara testing alur utama.
```

---

## 25. Catatan Implementasi

### 25.1 Prioritas Build

Prioritas tertinggi:

1. Auth dan role.
2. Produk dan kategori.
3. Cart dan checkout.
4. Pesanan dan status.
5. Admin/kasir dashboard.
6. Notifikasi.
7. Laporan.
8. UI polish.

### 25.2 Prinsip Kode

- Controller untuk mengatur request.
- Model untuk query database.
- View untuk tampilan.
- Jangan menaruh query kompleks di view.
- Jangan menaruh HTML panjang di controller.
- Validasi input di server.
- Gunakan helper untuk format rupiah, invoice, dan access guard.
- Gunakan partial layout untuk navbar, sidebar, footer.

### 25.3 Helper yang Direkomendasikan

```text
auth_helper.php
- is_logged_in()
- current_user()
- require_login()
- require_role($roles)

format_helper.php
- rupiah($number)
- tanggal_indo($date)

invoice_helper.php
- generate_invoice_number()
```

---

## 26. Kesimpulan PRD

PRD ini menjadi acuan utama dalam pembangunan website **Toko Roti Barakah**. Sistem harus dibangun sebagai aplikasi web yang benar-benar berjalan, bukan hanya template tampilan. Fokus utama project adalah integrasi backend CodeIgniter, database MySQL, UI Bootstrap/SB Admin, serta pengalaman pengguna yang nyaman dan profesional.

Hasil akhir harus layak digunakan untuk:

- Demo tugas kampus.
- Presentasi project web.
- Dasar pengembangan sistem toko roti nyata.
- Portofolio pemrograman berbasis CodeIgniter.
