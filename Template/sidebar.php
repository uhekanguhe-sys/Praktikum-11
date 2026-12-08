<aside class="sidebar">
    <h3>MENU NAVIGASI</h3>
    <nav>
        <a href="/Lab10_php_oop/home">Beranda</a>
        <?php if (Auth::check()): ?>
            <a href="/Lab10_php_oop/dashboard/index">Dashboard</a>
            <a href="/Lab10_php_oop/profile/index">Profil Saya</a>
            <a href="/Lab10_php_oop/artikel/index">Daftar Artikel</a>
            <a href="/Lab10_php_oop/artikel/tambah">Tambah Artikel</a>
            <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
                <a href="/Lab10_php_oop/admin/kelola">Kelola Pengguna</a>
            <?php endif; ?>
            <a href="/Lab10_php_oop/auth/logout">Logout</a>
        <?php else: ?>
            <a href="/Lab10_php_oop/auth/login">Login</a>
            <a href="/Lab10_php_oop/auth/register">Registrasi</a>
            <a href="/Lab10_php_oop/artikel/index">Daftar Artikel</a>
        <?php endif; ?>
    </nav>
</aside>
