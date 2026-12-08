<?php
$db = new Database();
$dataArtikel = $db->getAllArtikel();
$db->close();
?>
<section class="card">
    <h2>Daftar Artikel</h2>
    <?php if (Auth::check()): ?><p><a class="btn" href="/Lab10_php_oop/artikel/tambah">+ Tambah Artikel</a></p><?php endif; ?>
    <table class="data">
        <tr><th>ID</th><th>Judul Artikel</th><th>Kategori</th><th>Isi</th><th>Aksi</th></tr>
        <?php if ($dataArtikel): foreach ($dataArtikel as $artikel): ?>
            <tr>
                <td><?= (int)$artikel["id"] ?></td>
                <td><?= htmlspecialchars($artikel["judul"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($artikel["kategori"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= nl2br(htmlspecialchars($artikel["isi"], ENT_QUOTES, "UTF-8")) ?></td>
                <td>
                    <?php if (Auth::check()): ?>
                        <a href="/Lab10_php_oop/artikel/ubah?id=<?= (int)$artikel["id"] ?>">Ubah</a>
                        <form class="inline-form" action="/Lab10_php_oop/artikel/hapus" method="post" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                            <input type="hidden" name="id" value="<?= (int)$artikel["id"] ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    <?php else: ?>Login untuk mengelola<?php endif; ?>
                </td>
            </tr>
        <?php endforeach; else: ?>
            <tr><td colspan="5">Belum ada data artikel.</td></tr>
        <?php endif; ?>
    </table>
</section>
