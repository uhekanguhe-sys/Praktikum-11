<?php
Auth::requireRole("admin");
$db = new Database();
$users = $db->getAllUsers();
$db->close();
?>
<section class="card">
    <h2>Kelola Pengguna (Admin)</h2>
    <p>Halaman ini hanya dapat dibuka oleh pengguna dengan role <strong>admin</strong>.</p>
    <table class="data">
        <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u["id"] ?></td>
                <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>
