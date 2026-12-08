<section class="card">
    <h2>Selamat Datang di Aplikasi PHP Modular</h2>
    <p>Aplikasi ini merupakan pengembangan base project Praktikum 10 dengan fitur autentikasi Praktikum 11.</p>
    <p>Fitur: registrasi, login, logout, session, otorisasi role, profil pengguna, serta CRUD artikel.</p>
    <?php if (Auth::check()): ?>
        <p>Anda sudah login sebagai <strong><?= htmlspecialchars(Auth::user()["nama"], ENT_QUOTES, "UTF-8") ?></strong>.</p>
        <a class="btn" href="/Lab10_php_oop/dashboard/index">Buka Dashboard</a>
    <?php else: ?>
        <a class="btn" href="/Lab10_php_oop/auth/register">Buat Akun</a>
        <a class="btn btn-secondary" href="/Lab10_php_oop/auth/login">Login</a>
    <?php endif; ?>
</section>
<section class="card">
    <h3>Informasi Praktikum</h3>
    <p>Materi: PHP OOP, Framework Modular, CRUD MySQL, Autentikasi dan Manajemen Sesi.</p>
    <p>Database: MySQL/MariaDB melalui MySQLi.</p>
</section>
