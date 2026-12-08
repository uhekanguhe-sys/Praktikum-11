<?php
$pesan = "";
$judul = $kategori = $isi = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $kategori === "" || $isi === "") {
        $pesan = "Semua field wajib diisi.";
    } else {
        try {
            $db = new Database();
            $db->insertArtikel($judul, $kategori, $isi);
            $db->close();
            header("Location: /Lab10_php_oop/artikel/index?status=tambah");
            exit;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Artikel gagal disimpan.";
        }
    }
}
?>
<section class="card">
    <h2>Tambah Artikel</h2>
    <?php if ($pesan): ?><p class="error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
    <form method="post" action="/Lab10_php_oop/artikel/tambah">
        <label>Judul Artikel</label><input name="judul" maxlength="200" required value="<?= htmlspecialchars($judul, ENT_QUOTES, "UTF-8") ?>">
        <label>Kategori</label><input name="kategori" maxlength="100" required value="<?= htmlspecialchars($kategori, ENT_QUOTES, "UTF-8") ?>">
        <label>Isi Artikel</label><textarea name="isi" rows="7" required><?= htmlspecialchars($isi, ENT_QUOTES, "UTF-8") ?></textarea>
        <button type="submit">Simpan Artikel</button>
        <a class="btn btn-secondary" href="/Lab10_php_oop/artikel/index">Kembali</a>
    </form>
</section>
