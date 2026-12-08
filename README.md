# Praktikum 11 — Autentikasi dan Manajemen Sesi PHP

Project ini melanjutkan base project Praktikum 10 `Lab10_php_oop` dan mempertahankan class `Form`, class `Database`, routing whitelist, module artikel, serta template.

## 1. Persiapan
1. Letakkan folder `Lab10_php_oop` di `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`).
4. Import file `database.sql`. File ini membuat database `latihan_oop`, tabel `users`, dan tabel `artikel`.
5. Periksa `config.php`. Default XAMPP: host `localhost`, user `root`, password kosong, database `latihan_oop`.
6. Buka `http://localhost/Lab10_php_oop/home`.

> Jika tabel `users` Praktikum 10 sudah berisi data dan belum memiliki kolom autentikasi, jangan import ulang dengan menimpa database. Gunakan petunjuk `migration_users_praktikum11.sql`, siapkan password baru untuk akun lama melalui proses yang aman, lalu ubah `password_hash` menjadi NOT NULL. Untuk database latihan kosong, gunakan `database.sql`.

## 2. Struktur direktori
```text
Lab10_php_oop/
├── .htaccess
├── config.php
├── database.sql
├── migration_users_praktikum11.sql
├── index.php
├── README.md
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── admin/kelola.php
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/index.php
│   ├── profile/index.php
│   └── home.php
└── Template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## 3. Daftar route
| Route | Fungsi | Akses |
|---|---|---|
| `/home` | Beranda | Publik |
| `/auth/register` | Registrasi | Publik |
| `/auth/login` | Login | Publik |
| `/auth/logout` | Logout | Login |
| `/dashboard/index` | Dashboard | Login |
| `/profile/index` | Profil | Login |
| `/artikel/index` | Daftar artikel | Publik |
| `/artikel/tambah` | Tambah artikel | Login |
| `/artikel/ubah?id=1` | Ubah artikel | Login |
| `/artikel/hapus` | Hapus artikel (POST) | Login |
| `/admin/kelola` | Daftar pengguna | Admin |

## 4. Skema users
- `id`: primary key, auto increment.
- `nama`: nama pengguna.
- `email`: email unik.
- `password_hash`: hasil `password_hash()`, bukan password asli.
- `role`: `user` atau `admin`; registrasi publik selalu membuat role `user`.

## 5. Membuat akun dan menguji
1. Buka `/auth/register`, isi nama, email valid, password minimal 8 karakter, dan konfirmasi.
2. Login melalui `/auth/login`.
3. Dashboard menampilkan nama, email, dan role dari session.
4. Coba refresh dashboard; session tetap aktif.
5. Logout, lalu coba akses `/dashboard/index`; aplikasi mengarahkan ke login.
6. Login kembali dan uji CRUD artikel.
7. Buka `/admin/kelola` sebagai user biasa; server harus menolak dengan HTTP 403.
8. Untuk menguji admin, ubah role akun uji melalui phpMyAdmin:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'email-admin-uji@example.com';
   ```
   Logout dan login kembali agar role terbaru masuk ke session, lalu buka `/admin/kelola`.

## 6. Pemeriksaan password hash
Di phpMyAdmin jalankan:
```sql
SELECT id, nama, email, password_hash, role FROM users;
```
Kolom `password_hash` berisi hash yang dibuat `password_hash()`; password asli tidak disimpan. Jangan menaruh password akun asli pada README atau repository.

## 7. Kendala umum dan solusi
- **404 saat membuka route:** pastikan Apache `mod_rewrite` aktif, `.htaccess` diizinkan (`AllowOverride All`), `RewriteBase /Lab10_php_oop/`, dan URL memakai nama folder yang benar.
- **Koneksi database gagal:** pastikan MySQL aktif dan nilai pada `config.php` sesuai.
- **Login selalu gagal:** pastikan akun dibuat dari halaman registrasi dan kolom `password_hash` berisi hash yang valid.
- **Class tidak ditemukan:** periksa nama file dan path `require_once`; project menggunakan folder `Template` dengan huruf T besar seperti base project.
- **Header already sent:** jangan menambahkan spasi/HTML sebelum `<?php` pada `index.php`; `session_start()` harus menjadi proses awal.

## 8. Catatan keamanan
Prepared statement digunakan untuk input SQL, output pengguna di-escape dengan `htmlspecialchars()`, password memakai `password_hash()` dan `password_verify()`, session ID diregenerasi setelah login, dan route sensitif diperiksa di server. Untuk aplikasi produksi, tambahkan CSRF token pada form yang mengubah data dan ubah logout menjadi POST.
