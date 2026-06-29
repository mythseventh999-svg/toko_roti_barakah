# Deployment & Access Guide — Toko Roti Barakah

Patch ini hanya menyesuaikan konfigurasi akses agar project bisa berjalan di tiga mode:

1. Localhost/XAMPP dengan port default Apache
2. Tunnel HTTPS seperti Cloudflare Tunnel atau ngrok
3. Hosting/deploy web dengan domain/subdomain

## 1. Localhost XAMPP

Lokasi standar:

```text
C:\xampp\htdocs\toko_roti_barakah
```

Import database:

```text
database/toko_roti_barakah.sql
```

Akses:

```text
http://localhost/toko_roti_barakah
```

Jika SSL Apache XAMPP diaktifkan, akses HTTPS memakai port default `443`:

```text
https://localhost/toko_roti_barakah
```

Catatan: port default HTTPS adalah `443`, bukan `433`.

Default database lokal tetap:

```text
DB_HOST=127.0.0.1
DB_USER=root
DB_PASS=
DB_NAME=toko_roti_barakah
```

## 2. PHP Built-in Server untuk testing cepat

Pakai ini hanya kalau Apache XAMPP tidak sedang dipakai. Supaya URL tetap default tanpa `:8000`, jalankan terminal sebagai Administrator lalu masuk ke folder project:

```bat
cd C:\xampp\htdocs\toko_roti_barakah
php -S localhost:80 router.php
```

Akses:

```text
http://localhost
```

PHP built-in server tidak menyediakan HTTPS lokal otomatis. Untuk HTTPS lokal, gunakan Apache XAMPP dengan SSL di port `443`.

## 3. Tunnel Cloudflare/ngrok

Jalankan web secara lokal dulu, lalu arahkan tunnel ke URL lokal.

Contoh Cloudflare quick tunnel:

```bat
cloudflared tunnel --url http://localhost/toko_roti_barakah
```

Contoh ngrok:

```bat
ngrok http http://localhost/toko_roti_barakah
```

Konfigurasi sudah membaca header proxy seperti `X-Forwarded-Proto`, `X-Forwarded-Host`, dan `CF-Visitor`, jadi asset CSS/JS tetap mengikuti domain tunnel HTTPS.

## 4. Hosting / deploy web

Upload isi folder project ke document root hosting, misalnya:

```text
public_html/
```

Atau subfolder:

```text
public_html/toko_roti_barakah/
```

Import database melalui phpMyAdmin hosting.

Set environment variable bila hosting mendukung:

```text
APP_BASE_URL=https://domain-anda.com/
APP_KEY=ganti-dengan-random-secret-yang-panjang
DB_HOST=host_database
DB_PORT=3306
DB_USER=user_database
DB_PASS=password_database
DB_NAME=nama_database
CI_ENV=production
```

Alternatif jika platform deploy memberi satu URL database:

```text
DATABASE_URL=mysql://user:password@host:3306/nama_database
```

## 5. Catatan penting

- Tidak perlu hardcode domain di view.
- `APP_BASE_URL` opsional. Pakai ini hanya jika auto-detect URL dari server hosting bermasalah.
- `.htaccess` mempertahankan akses asset statis dan mengarahkan route CodeIgniter ke `index.php`.
- Pastikan folder berikut writable di hosting:

```text
application/cache
application/cache/sessions
application/logs
assets/uploads/products
```
