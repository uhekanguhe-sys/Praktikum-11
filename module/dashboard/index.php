<?php $user = Auth::user(); ?>
<section class="card">
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>.</p>
    <p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
    <p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>
    <p>Status autentikasi: <span class="success">Login aktif</span></p>
    <a class="btn" href="/Lab10_php_oop/profile/index">Lihat Profil</a>
    <a class="btn btn-secondary" href="/Lab10_php_oop/artikel/index">Kelola Artikel</a>
</section>
