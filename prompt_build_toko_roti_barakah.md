# Prompt Build Full Arsitektur — Toko Roti Barakah

Dokumen ini berisi prompt lengkap untuk membangun website **Toko Roti Barakah** menggunakan **CodeIgniter, Bootstrap, dan SB Admin**.

Konsep utama:

```text
Project        : Toko Roti Barakah
Backend        : CodeIgniter
Frontend       : Bootstrap
Admin Template : SB Admin
UI Customer    : Starbucks-inspired
Product UI     : Airbnb-style product cards
Admin UI       : Airtable/Shopify-style dashboard
Feel           : Clean, mewah, hangat, nyaman, premium lokal
```

---

## Daftar Isi

1. [Prompt Build Full Project](#1-prompt-build-full-project)
2. [Prompt Tambahan UI/UX Polishing](#2-prompt-tambahan-uiux-polishing)
3. [Prompt Tambahan Cek Bug dan Finalisasi](#3-prompt-tambahan-cek-bug-dan-finalisasi)
4. [Prompt Ringkas Jika AI Sering Bingung](#4-prompt-ringkas-jika-ai-sering-bingung)
5. [Urutan Pemakaian Prompt](#5-urutan-pemakaian-prompt)

---

# 1. Prompt Build Full Project

```text
Buatkan project website full-stack bernama “Toko Roti Barakah” menggunakan CodeIgniter, Bootstrap, dan SB Admin.

Project ini adalah sistem toko roti berbasis web dengan tampilan customer yang mewah, bersih, hangat, nyaman, dan premium lokal. Gunakan konsep visual Starbucks-inspired untuk halaman pelanggan, Airbnb-style product cards untuk katalog produk, serta SB Admin yang di-custom agar terasa seperti dashboard Airtable/Shopify untuk halaman admin dan kasir.

WAJIB:
- Gunakan CodeIgniter sebagai backend utama.
- Gunakan Bootstrap untuk layout responsive.
- Gunakan SB Admin sebagai base dashboard admin/kasir.
- Jangan mengganti stack utama ke Laravel, React, Vue, Next.js, atau framework lain.
- Buat struktur kode rapi, modular, mudah dipahami, dan cocok untuk tugas kampus.
- Buat UI/UX clean, modern, premium, tidak ramai, tidak norak, dan nyaman dilihat di laptop maupun HP.
- Semua halaman harus responsive.
- Semua fitur utama harus benar-benar terhubung dengan database, bukan hanya tampilan dummy.

==================================================
1. IDENTITAS PROJECT
==================================================

Nama website:
Toko Roti Barakah

Tagline:
Roti Hangat, Fresh Setiap Hari

Konsep brand:
Toko roti lokal dengan nuansa hangat, bersih, premium, halal-friendly, nyaman, dan modern.

Warna utama:
- Hijau tua: #0F5C3B
- Hijau gelap: #183B2D
- Cream: #FFF7E8
- Coklat roti: #C47A32
- Gold: #D6A84F
- Putih: #FFFFFF
- Abu teks: #1F2933

Font:
Gunakan font modern seperti Poppins, Inter, Nunito, atau fallback sans-serif.

Style:
- Rounded corner lembut
- Shadow halus
- Banyak whitespace
- Foto produk besar dan bersih
- Button pill/rounded
- Badge status jelas
- Layout tidak padat
- Tidak terlalu banyak warna
- Fokus pada kenyamanan user

==================================================
2. ROLE USER
==================================================

Buat 3 role utama:

1. Admin
Hak akses:
- Melihat dashboard utama
- Mengelola produk
- Mengelola kategori
- Mengelola pesanan
- Mengelola user
- Melihat laporan penjualan
- Mengubah status pesanan
- Menghapus/mengedit data

2. Kasir
Hak akses:
- Melihat dashboard kasir
- Melihat pesanan masuk
- Memproses pesanan
- Mengubah status pesanan
- Melihat transaksi
- Tidak boleh menghapus user
- Tidak boleh mengakses pengaturan sistem sensitif

3. Pelanggan
Hak akses:
- Register
- Login
- Melihat produk
- Mencari produk
- Filter kategori
- Menambahkan produk ke keranjang
- Checkout
- Melihat riwayat pesanan
- Melihat detail pesanan
- Mendapat notifikasi status pesanan

==================================================
3. FITUR FRONTEND CUSTOMER
==================================================

Buat halaman pelanggan dengan konsep Starbucks-inspired.

Halaman yang wajib ada:

1. Home
Isi halaman:
- Navbar premium
- Hero section besar
- Headline: “Roti Hangat, Fresh Setiap Hari”
- Subheadline singkat tentang Toko Roti Barakah
- Tombol “Lihat Produk”
- Tombol “Pesan Sekarang”
- Section best seller
- Section kategori roti
- Section promo
- Section mengapa memilih kami
- Section testimoni
- Footer lengkap

2. Katalog Produk
Fitur:
- Grid produk responsive
- Card produk bergaya Airbnb
- Foto produk besar
- Nama produk
- Harga
- Kategori
- Stok
- Badge “Best Seller” jika ada
- Tombol detail
- Tombol tambah ke keranjang
- Search produk
- Filter kategori
- Sort harga atau produk terbaru

3. Detail Produk
Isi:
- Foto besar
- Nama produk
- Harga
- Deskripsi
- Stok
- Kategori
- Input jumlah
- Tombol tambah ke keranjang
- Produk terkait

4. Keranjang
Fitur:
- Daftar item
- Gambar produk kecil
- Nama produk
- Harga
- Jumlah
- Subtotal
- Update jumlah
- Hapus item
- Total belanja
- Tombol checkout

5. Checkout
Fitur:
- Data pelanggan
- Alamat
- Nomor HP
- Catatan pesanan
- Metode pembayaran:
  - COD
  - Transfer Bank
  - QRIS
- Ringkasan pesanan
- Tombol buat pesanan

6. Riwayat Pesanan
Fitur:
- Daftar pesanan milik pelanggan
- Nomor invoice
- Tanggal
- Total
- Status
- Tombol detail

7. Detail Pesanan
Fitur:
- Invoice
- Data pelanggan
- Item pesanan
- Total
- Metode pembayaran
- Status pesanan
- Timeline status

8. Notifikasi Pelanggan
Fitur:
- Notifikasi saat status pesanan berubah
- Contoh status:
  - Menunggu Konfirmasi
  - Diproses
  - Sedang Dibuat
  - Siap Diambil
  - Dikirim
  - Selesai
  - Dibatalkan

==================================================
4. FITUR ADMIN DASHBOARD
==================================================

Gunakan SB Admin sebagai base, tetapi custom warna dan tampilannya agar lebih cocok dengan Toko Roti Barakah.

Admin UI harus terasa seperti Airtable/Shopify dashboard:
- Sidebar rapi
- Topbar bersih
- Card statistik modern
- Table clean
- Filter jelas
- Badge status
- Button action konsisten
- Layout tidak sempit
- Tidak terlalu banyak warna

Halaman admin wajib:

1. Dashboard Admin
Card statistik:
- Total produk
- Total pesanan hari ini
- Total omzet hari ini
- Total pelanggan
- Pesanan pending
- Stok hampir habis

Tambahkan:
- Grafik penjualan sederhana
- Tabel pesanan terbaru
- Produk terlaris

2. Manajemen Produk
Fitur:
- Tambah produk
- Edit produk
- Hapus produk
- Upload gambar produk
- Nama produk
- Slug produk
- Harga
- Stok
- Kategori
- Deskripsi
- Status aktif/nonaktif
- Best seller true/false

3. Manajemen Kategori
Fitur:
- Tambah kategori
- Edit kategori
- Hapus kategori
- Nama kategori
- Slug
- Deskripsi

4. Manajemen Pesanan
Fitur:
- List semua pesanan
- Filter status
- Filter tanggal
- Search invoice/nama pelanggan
- Detail pesanan
- Update status
- Batalkan pesanan
- Cetak invoice sederhana

5. Manajemen User
Fitur:
- List user
- Tambah user
- Edit user
- Hapus user
- Ubah role
- Status aktif/nonaktif

6. Laporan Penjualan
Fitur:
- Filter tanggal
- Total transaksi
- Total omzet
- Produk terlaris
- Export sederhana ke CSV
- Tabel laporan

==================================================
5. FITUR KASIR
==================================================

Buat dashboard kasir yang lebih simpel dari admin.

Halaman kasir wajib:

1. Dashboard Kasir
Isi:
- Pesanan masuk
- Pesanan diproses
- Pesanan selesai hari ini
- Total transaksi hari ini

2. Pesanan Masuk
Fitur:
- Lihat pesanan baru
- Detail pesanan
- Ubah status:
  - Menunggu Konfirmasi
  - Diproses
  - Sedang Dibuat
  - Siap Diambil
  - Dikirim
  - Selesai
  - Dibatalkan

3. Transaksi
Fitur:
- List transaksi
- Detail transaksi
- Cetak invoice sederhana

Kasir tidak boleh mengakses:
- Manajemen user penuh
- Pengaturan sistem
- Hapus data sensitif

==================================================
6. DATABASE
==================================================

Buat database MySQL dengan struktur tabel rapi.

Minimal tabel:

1. users
Field:
- id
- name
- email
- password
- phone
- address
- role
- status
- created_at
- updated_at

2. categories
Field:
- id
- name
- slug
- description
- created_at
- updated_at

3. products
Field:
- id
- category_id
- name
- slug
- description
- price
- stock
- image
- is_best_seller
- status
- created_at
- updated_at

4. carts
Field:
- id
- user_id
- product_id
- quantity
- created_at
- updated_at

5. orders
Field:
- id
- user_id
- invoice_number
- customer_name
- customer_phone
- customer_address
- payment_method
- notes
- total_amount
- status
- created_at
- updated_at

6. order_items
Field:
- id
- order_id
- product_id
- product_name
- price
- quantity
- subtotal
- created_at
- updated_at

7. notifications
Field:
- id
- user_id
- order_id
- title
- message
- is_read
- created_at

8. order_status_histories
Field:
- id
- order_id
- status
- note
- changed_by
- created_at

Tambahkan relasi foreign key jika memungkinkan.

==================================================
7. ALUR SISTEM
==================================================

Buat flow sistem seperti ini:

1. Pelanggan membuka website.
2. Pelanggan melihat katalog produk.
3. Pelanggan register/login.
4. Pelanggan menambahkan produk ke keranjang.
5. Pelanggan checkout.
6. Sistem membuat invoice otomatis.
7. Pesanan masuk ke dashboard admin/kasir.
8. Admin/kasir mengubah status pesanan.
9. Sistem menyimpan histori status.
10. Pelanggan menerima notifikasi perubahan status.
11. Pesanan selesai.
12. Stok produk berkurang sesuai jumlah pembelian.

Pastikan:
- User hanya bisa melihat pesanan miliknya sendiri.
- Admin bisa melihat semua pesanan.
- Kasir bisa melihat dan memproses pesanan.
- Stok tidak boleh minus.
- Checkout gagal jika stok tidak cukup.
- Password harus di-hash.
- Session login harus aman.

==================================================
8. STRUKTUR CODEIGNITER
==================================================

Gunakan struktur MVC yang rapi.

Jika menggunakan CodeIgniter 3:

application/
├── controllers/
│   ├── Auth.php
│   ├── Home.php
│   ├── Product.php
│   ├── Cart.php
│   ├── Checkout.php
│   ├── Order.php
│   ├── Notification.php
│   └── admin/
│       ├── Dashboard.php
│       ├── Product.php
│       ├── Category.php
│       ├── Order.php
│       ├── User.php
│       └── Report.php
│
├── models/
│   ├── User_model.php
│   ├── Product_model.php
│   ├── Category_model.php
│   ├── Cart_model.php
│   ├── Order_model.php
│   ├── Order_item_model.php
│   └── Notification_model.php
│
├── views/
│   ├── layouts/
│   ├── frontend/
│   ├── auth/
│   ├── admin/
│   └── kasir/
│
└── config/

assets/
├── frontend/
│   ├── css/
│   ├── js/
│   └── img/
├── admin/
│   ├── css/
│   ├── js/
│   └── img/
└── uploads/
    └── products/

Jika menggunakan CodeIgniter 4, sesuaikan dengan struktur app/Controllers, app/Models, app/Views.

==================================================
9. ROUTING
==================================================

Buat route yang jelas.

Frontend:
- /
- /produk
- /produk/{slug}
- /keranjang
- /checkout
- /pesanan
- /pesanan/{invoice}
- /notifikasi

Auth:
- /login
- /register
- /logout

Admin:
- /admin/dashboard
- /admin/produk
- /admin/kategori
- /admin/pesanan
- /admin/user
- /admin/laporan

Kasir:
- /kasir/dashboard
- /kasir/pesanan
- /kasir/transaksi

==================================================
10. UI/UX DETAIL
==================================================

Customer UI:
- Navbar sticky
- Logo teks “Toko Roti Barakah”
- Background cream
- Hero section dengan warna hijau tua dan cream
- Product card rounded 20px
- Button hijau tua
- Aksen gold untuk highlight
- Foto produk wajib proporsional
- Tidak boleh layout berantakan di mobile
- Card produk 4 kolom desktop, 2 kolom tablet, 1 kolom mobile
- Checkout harus mudah dipahami

Admin UI:
- SB Admin sidebar
- Warna sidebar hijau tua
- Card statistik putih dengan shadow halus
- Badge status berwarna:
  - Menunggu Konfirmasi: warning
  - Diproses: primary
  - Sedang Dibuat: info
  - Siap Diambil: success
  - Dikirim: dark
  - Selesai: success
  - Dibatalkan: danger
- Table rapi
- Action button kecil dan konsisten
- Form input jelas
- Validasi error tampil di bawah input

==================================================
11. SECURITY & VALIDATION
==================================================

Wajib buat keamanan dasar:

- Password menggunakan password_hash/password_verify.
- Validasi input server-side.
- Escape output untuk mencegah XSS.
- Gunakan CSRF protection jika tersedia.
- Upload gambar hanya izinkan jpg, jpeg, png, webp.
- Batasi ukuran upload.
- Rename file upload agar aman.
- Role-based access control.
- Pelanggan tidak boleh akses admin/kasir.
- Kasir tidak boleh akses halaman admin sensitif.
- Admin/kasir harus login.
- Query database gunakan query builder/prepared statement.
- Jangan simpan password plain text.
- Jangan tampilkan error database mentah ke user.

==================================================
12. DATA DUMMY / SEEDER
==================================================

Buat data awal agar website langsung bisa dites.

User:
1. Admin
Email: admin@barakah.test
Password: admin123
Role: admin

2. Kasir
Email: kasir@barakah.test
Password: kasir123
Role: kasir

3. Pelanggan
Email: pelanggan@barakah.test
Password: pelanggan123
Role: pelanggan

Kategori:
- Roti Manis
- Roti Tawar
- Donat
- Pastry
- Paket Hemat

Produk contoh:
- Roti Coklat
- Roti Keju
- Roti Sobek
- Donat Gula
- Croissant Butter
- Roti Tawar Premium
- Paket Sarapan Barakah
- Banana Bread

Gunakan gambar placeholder yang rapi jika belum ada gambar asli.

==================================================
13. OUTPUT YANG WAJIB DIBUAT
==================================================

Hasil akhir harus berisi:

1. Source code lengkap.
2. Struktur folder rapi.
3. File SQL database.
4. Instruksi instalasi.
5. Akun login dummy.
6. Halaman frontend customer.
7. Halaman admin.
8. Halaman kasir.
9. CRUD produk.
10. CRUD kategori.
11. CRUD user.
12. Sistem keranjang.
13. Sistem checkout.
14. Sistem pesanan.
15. Sistem update status pesanan.
16. Sistem notifikasi.
17. Laporan penjualan sederhana.
18. Upload gambar produk.
19. Validasi form.
20. Proteksi role access.

==================================================
14. INSTRUKSI INSTALASI
==================================================

Buat file README.md berisi:

- Cara import database.
- Cara konfigurasi database.
- Cara menjalankan di XAMPP.
- Folder project harus bisa diletakkan di htdocs.
- URL akses lokal.
- Akun login admin/kasir/pelanggan.
- Penjelasan singkat struktur project.

Contoh target akses:
http://localhost/toko_roti_barakah

==================================================
15. ACCEPTANCE CRITERIA
==================================================

Project dianggap selesai jika:

1. Website bisa dibuka dari localhost.
2. Login admin, kasir, dan pelanggan berjalan.
3. Role access berjalan benar.
4. Produk tampil di halaman katalog.
5. Produk bisa ditambah ke keranjang.
6. Checkout berhasil membuat pesanan.
7. Pesanan muncul di admin/kasir.
8. Admin/kasir bisa update status.
9. Pelanggan bisa melihat perubahan status.
10. Stok produk berkurang setelah checkout.
11. Admin bisa CRUD produk.
12. Admin bisa CRUD kategori.
13. Admin bisa melihat laporan penjualan.
14. UI responsive di laptop dan HP.
15. Tidak ada error PHP fatal.
16. Tidak ada layout pecah.
17. Database dan source code sinkron.
18. Tampilan customer terasa hangat, clean, premium.
19. Tampilan admin terasa profesional, rapi, dan nyaman.
20. Semua tombol utama berfungsi.

==================================================
16. CATATAN PENTING
==================================================

Jangan hanya membuat template kosong. Buat sistem yang benar-benar bisa digunakan.

Prioritaskan:
- Kode rapi
- UI clean
- Database jelas
- Fitur jalan
- Struktur mudah dipahami
- Cocok untuk presentasi tugas
- Cocok untuk dikembangkan lagi

Buat project dengan standar yang layak disebut final untuk tugas web toko roti berbasis CodeIgniter, Bootstrap, dan SB Admin.
```

---

# 2. Prompt Tambahan UI/UX Polishing

Gunakan prompt ini setelah build pertama selesai untuk memperkuat tampilan visual, spacing, responsive layout, dan konsistensi UI.

```text
Sekarang poles UI/UX Toko Roti Barakah agar terlihat lebih mewah, clean, nyaman, dan profesional.

Fokus pada:
- Rapikan spacing antar section.
- Buat navbar lebih premium dan konsisten.
- Buat hero section lebih kuat secara visual.
- Buat product card seperti Airbnb: foto besar, rounded, shadow halus, informasi ringkas, CTA jelas.
- Buat warna konsisten dengan hijau tua, cream, coklat roti, dan gold.
- Buat dashboard admin lebih mirip Shopify/Airtable: card statistik rapi, table clean, badge status jelas, sidebar nyaman.
- Jangan membuat tampilan terlalu ramai.
- Jangan menghapus fitur backend yang sudah ada.
- Jangan mengubah stack CodeIgniter, Bootstrap, dan SB Admin.
- Pastikan responsive di laptop, tablet, dan HP.
- Pastikan semua text readable, tidak terlalu kecil, tidak terlalu padat.
- Pastikan semua tombol memiliki hover state dan visual hierarchy yang jelas.
```

---

# 3. Prompt Tambahan Cek Bug dan Finalisasi

Gunakan prompt ini untuk audit akhir setelah fitur utama dan tampilan selesai.

```text
Lakukan audit final pada project Toko Roti Barakah.

Cek dan perbaiki:
- Error PHP.
- Error routing.
- Error database.
- Login/logout.
- Role admin, kasir, pelanggan.
- CRUD produk.
- CRUD kategori.
- CRUD user.
- Keranjang.
- Checkout.
- Update status pesanan.
- Notifikasi pelanggan.
- Upload gambar produk.
- Stok produk.
- Laporan penjualan.
- Responsive mobile.
- Link CSS/JS/assets.
- Path gambar.
- Query database.
- Validasi form.
- Keamanan dasar.

Jangan menghapus fitur yang sudah berjalan. Perbaiki secara aman dan modular. Setelah selesai, berikan ringkasan file yang diubah dan cara mengetesnya dari awal sampai akhir.
```

---

# 4. Prompt Ringkas Jika AI Sering Bingung

Gunakan versi ini kalau AI/build tool yang dipakai sering error karena prompt terlalu panjang.

```text
Buat website full-stack “Toko Roti Barakah” memakai CodeIgniter, Bootstrap, dan SB Admin.

Konsep UI:
- Customer: Starbucks-inspired, warna hijau tua + cream + coklat roti + gold.
- Product card: Airbnb-style cards.
- Admin/kasir: SB Admin custom seperti Airtable/Shopify dashboard.
- Feel: clean, mewah, hangat, nyaman, premium lokal, responsive.

Role:
- Admin
- Kasir
- Pelanggan

Fitur pelanggan:
- Register/login
- Home
- Katalog produk
- Detail produk
- Keranjang
- Checkout
- Riwayat pesanan
- Detail pesanan
- Notifikasi status pesanan

Fitur admin:
- Dashboard
- CRUD produk
- CRUD kategori
- CRUD user
- Manajemen pesanan
- Update status pesanan
- Laporan penjualan
- Upload gambar produk

Fitur kasir:
- Dashboard kasir
- Lihat pesanan masuk
- Proses pesanan
- Update status
- Lihat transaksi

Database:
- users
- categories
- products
- carts
- orders
- order_items
- notifications
- order_status_histories

Wajib:
- MVC rapi
- Database MySQL
- Source code lengkap
- File SQL
- README instalasi XAMPP
- Akun dummy admin/kasir/pelanggan
- Role-based access control
- Password hash
- Validasi form
- Upload gambar aman
- Responsive laptop dan HP
- Tidak boleh hanya dummy UI, semua fitur harus jalan.
```

---

# 5. Urutan Pemakaian Prompt

Agar hasil lebih stabil, jangan langsung minta semua sempurna dalam satu kali generate jika AI/build tool kamu sering gagal.

Gunakan urutan ini:

```text
1. Jalankan PROMPT BUILD FULL PROJECT
2. Setelah jadi, jalankan PROMPT UI/UX POLISHING
3. Terakhir, jalankan PROMPT CEK BUG DAN FINALISASI
```

---

## Catatan Implementasi

Stack yang tetap digunakan:

```text
Framework Backend : CodeIgniter
Frontend Base     : Bootstrap
Admin Template    : SB Admin
Visual Style      : Starbucks-inspired
Product Card UI   : Airbnb-style cards
Admin UX Style    : Airtable/Shopify-style dashboard
Color Theme       : Hijau tua + cream + coklat roti + gold
```

Kesimpulan teknis:

- **CodeIgniter** dipakai untuk backend, MVC, routing, controller, model, session, dan database.
- **Bootstrap** dipakai untuk layout responsive, grid, card, button, form, table, modal, alert, dan badge.
- **SB Admin** dipakai sebagai kerangka dashboard admin/kasir.
- **Starbucks-inspired** dipakai sebagai arah visual halaman pelanggan.
- **Airbnb-style cards** dipakai untuk katalog produk.
- **Airtable/Shopify-style dashboard** dipakai sebagai referensi kerapian admin/kasir, bukan mengganti SB Admin.

