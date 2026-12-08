# LAPORAN PRAKTIKUM 11
## Autentikasi dan Manajemen Sesi PHP

### A. Tujuan
1. Memahami autentikasi, otorisasi, session, dan cookie.
2. Membuat registrasi pengguna dengan password hash.
3. Mengimplementasikan login, logout, dan verifikasi password.
4. Membatasi akses route berdasarkan status login dan role.
5. Mengintegrasikan autentikasi dengan database, router, module, dan template Praktikum 10.

### B. Dasar Teori
Autentikasi adalah proses memeriksa identitas pengguna, sedangkan otorisasi menentukan hak akses pengguna. Session menyimpan data sementara di sisi server dan dihubungkan dengan browser melalui session ID. Cookie merupakan data kecil yang disimpan browser, salah satunya cookie untuk session ID. Password tidak disimpan dalam bentuk teks biasa, tetapi diproses menggunakan `password_hash()` dan diverifikasi menggunakan `password_verify()`.

### C. Implementasi
Project Praktikum 10 dikembangkan dengan menambahkan `class/Auth.php`, modul registrasi, login, logout, dashboard, profil, dan halaman admin. Class Database diperluas dengan method `findUserByEmail()` dan `registerUser()`. Front controller menjalankan `session_start()` sebelum output, menggunakan whitelist route, serta memeriksa route yang membutuhkan login dan role admin.

### D. Alur Sistem
1. Pengguna membuka halaman registrasi dan mengirim nama, email, password, serta konfirmasi password.
2. Server memvalidasi input dan memeriksa apakah email sudah digunakan.
3. Password diubah menjadi hash dengan `password_hash()` lalu disimpan ke tabel users.
4. Pengguna memasukkan email dan password pada halaman login.
5. Sistem mencari akun berdasarkan email dan mencocokkan password dengan `password_verify()`.
6. Jika cocok, session ID diregenerasi dan data identitas serta role disimpan ke session.
7. Router memeriksa session sebelum menampilkan halaman yang dilindungi.
8. Logout menghapus data session dan cookie session.

### E. Pengujian
| No. | Skenario | Hasil yang diharapkan | Hasil aktual |
|---|---|---|---|
| 1 | Membuka halaman registrasi | Form registrasi tampil | Isi setelah pengujian |
| 2 | Mengirim data kosong/email salah | Validasi menolak data | Isi setelah pengujian |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak | Isi setelah pengujian |
| 4 | Email sudah digunakan | Pesan email sudah terdaftar | Isi setelah pengujian |
| 5 | Registrasi valid | Data tersimpan dalam database dengan hash | Isi setelah pengujian |
| 6 | Login dengan password salah | Login ditolak | Isi setelah pengujian |
| 7 | Login dengan data benar | Dashboard terbuka | Isi setelah pengujian |
| 8 | Akses dashboard tanpa login | Dialihkan ke login | Isi setelah pengujian |
| 9 | Refresh dashboard | Session tetap aktif | Isi setelah pengujian |
| 10 | Logout lalu akses dashboard | Session berakhir dan akses ditolak | Isi setelah pengujian |
| 11 | Membuka route tidak terdaftar | Halaman 404 | Isi setelah pengujian |
| 12 | User membuka route admin | Server menolak dengan 403 | Isi setelah pengujian |

### F. Pertanyaan Pemahaman
**1. Apa perbedaan autentikasi dan otorisasi?**  
Autentikasi adalah proses memastikan identitas pengguna, contohnya memeriksa email dan password. Otorisasi adalah proses menentukan hak akses setelah identitas pengguna diketahui, misalnya hanya admin yang boleh membuka halaman pengelolaan pengguna.

**2. Mengapa password tidak boleh disimpan sebagai teks biasa?**  
Karena jika database bocor, password pengguna dapat langsung dibaca dan disalahgunakan. Password sebaiknya disimpan sebagai hash satu arah menggunakan `password_hash()`.

**3. Apa perbedaan password_hash() dan password_verify()?**  
`password_hash()` membuat hash dari password sebelum disimpan ke database. `password_verify()` memeriksa apakah password yang dimasukkan pengguna sesuai dengan hash yang tersimpan.

**4. Apa fungsi session_start() dan mengapa dipanggil sebelum output?**  
`session_start()` memulai atau melanjutkan session PHP agar data session dapat dibaca dan ditulis. Fungsi ini harus dipanggil sebelum output karena PHP perlu mengirim header session ke browser.

**5. Mengapa session_regenerate_id(true) dipanggil setelah login?**  
Untuk mengganti session ID setelah autentikasi berhasil sehingga mengurangi risiko session fixation.

**6. Data apa yang layak disimpan ke session?**  
Data seperlunya seperti ID pengguna, nama, email, dan role. Password maupun password hash tidak boleh disimpan ke session.

**7. Mengapa route dashboard harus diperiksa di sisi server?**  
Karena pengguna dapat mengetik URL secara langsung atau memanipulasi navigasi. Pemeriksaan server memastikan hanya pengguna yang sudah login yang dapat mengakses dashboard.

**8. Apa perbedaan menyembunyikan menu dan membatasi akses route?**  
Menyembunyikan menu hanya mengatur tampilan navigasi. Pembatasan route memeriksa izin di server sehingga tetap melindungi halaman walaupun URL diketahui pengguna.

**9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?**  
Jika pengguna bebas memilih admin, siapa pun dapat memperoleh hak istimewa. Karena itu registrasi publik menetapkan role `user`, sedangkan admin ditentukan oleh pengelola.

**10. Jelaskan alur login hingga dashboard ditampilkan.**  
Pengguna mengirim email dan password. Sistem mencari akun berdasarkan email lalu memeriksa password menggunakan `password_verify()`. Jika benar, sistem meregenerasi session ID, menyimpan data pengguna ke session, dan mengarahkan pengguna ke dashboard. Router memeriksa session sebelum dashboard ditampilkan.

### G. Kendala dan Solusi
1. **Kendala routing/404:** URL bersih tidak dikenali. Solusi: memeriksa `mod_rewrite`, `.htaccess`, `RewriteBase`, dan whitelist route.
2. **Kendala koneksi/login database:** aplikasi tidak dapat mengambil data akun. Solusi: memastikan MySQL aktif, konfigurasi `config.php` benar, serta tabel dan kolom `users` sesuai skema.
3. **Kendala session/header:** redirect gagal jika output sudah dikirim. Solusi: memanggil `session_start()` pada awal `index.php` dan memastikan tidak ada output sebelum PHP menjalankan redirect.

### H. Kesimpulan
Praktikum ini menerapkan autentikasi dan otorisasi pada aplikasi PHP modular. Password disimpan dalam bentuk hash, session digunakan untuk mempertahankan status login, dan router memeriksa hak akses pada sisi server. Integrasi tersebut membuat halaman dashboard, profil, CRUD artikel, dan halaman admin memiliki pembatasan akses sesuai kebutuhan.

### I. Dokumentasi Screenshot
Tambahkan screenshot hasil pengujian berikut sebelum laporan dikumpulkan:
1. Struktur folder project di VS Code.
2. Halaman registrasi.
3. Data tabel users yang memperlihatkan password hash (sensor alamat email bila diperlukan).
4. Halaman login.
5. Dashboard setelah login.
6. Halaman profil.
7. Hasil logout dan pengalihan ke login.
8. Akses dashboard tanpa login.
9. Penolakan 403 saat user membuka halaman admin.
10. Halaman admin setelah role akun uji diubah menjadi admin.

**Catatan:** Bagian hasil aktual dan screenshot harus diisi berdasarkan pengujian yang benar-benar dilakukan di komputer.
