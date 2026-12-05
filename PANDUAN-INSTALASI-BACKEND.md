# PEDALGO Rental Sepeda — Backend Administrator

## Fitur
- Login/logout administrator manual menggunakan Laravel Session dan `Hash::check` / `Hash::make` (tanpa Breeze, Jetstream, Fortify, atau paket autentikasi).
- Middleware `admin` didaftarkan pada `bootstrap/app.php`.
- Dashboard ringkasan.
- CRUD Artikel/Berita, Profil Perusahaan, Produk Sepeda, dan Galeri.
- Validasi Laravel pada form.
- Upload gambar ke `storage/app/public`.
- Export laporan produk sepeda ke PDF menggunakan `barryvdh/laravel-dompdf`.

## Persiapan di Windows / Laragon
1. Ekstrak folder project ke `C:\laragon\www\UTS_251011700096`.
2. Buka folder tersebut di Visual Studio Code.
3. Buka Terminal VS Code dan jalankan:

```powershell
composer update barryvdh/laravel-dompdf --with-dependencies
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
```

4. Buat database MySQL bernama `db_uts_251011700096` melalui HeidiSQL/phpMyAdmin. Sesuaikan DB_USERNAME dan DB_PASSWORD di `.env` bila berbeda.
5. Jalankan:

```powershell
php artisan optimize:clear
php artisan migrate --seed
php artisan storage:link
```

6. Pastikan folder `public/Bootstrap` dan `public/assets` tetap ada. Jalankan website melalui Laragon atau:

```powershell
php artisan serve
```

7. Buka `http://127.0.0.1:8000` untuk website dan `http://127.0.0.1:8000/admin/login` untuk admin.

## Akun admin awal
- Email: `admin@pedalgo.test`
- Password: `PedalgoAdmin123!`

Segera ganti password awal setelah login untuk penggunaan nyata. Akun dibuat oleh `AdminUserSeeder`, password disimpan dalam bentuk hash.

## Catatan migrasi
Kolom `description` sudah ada di migration awal `create_bikes_table`. Migration lama `add_description_to_bikes_table` dibuat no-op agar instalasi database baru tidak mencoba menambahkan kolom yang sama dua kali. Bila database lama sudah memiliki catatan migration tersebut, biarkan catatan itu; jangan menjalankan `migrate:fresh` pada database yang berisi data penting.

## Laporan PDF
Diperlukan instalasi dependency melalui `composer install` agar DomPDF terpasang. Menu **Laporan PDF** di panel admin akan mengunduh `laporan-data-sepeda.pdf`.

## Keamanan
- File `.env` tidak disertakan dalam ZIP distribusi. Buat `.env` dari `.env.example`.
- Jangan commit `.env` ke GitHub.
- Gunakan HTTPS, password admin yang kuat, dan ganti password contoh sebelum deployment.
