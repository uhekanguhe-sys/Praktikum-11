<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); echo '<section class="card">ID artikel tidak valid.</section>'; return; }
$db = new Database();
$artikel = $db->getArtikelById($id);
if (!$artikel) { $db->close(); http_response_code(404); echo '<section class="card">Artikel tidak ditemukan.</section>'; return; }

$pesan = "";
$judul = $artikel["judul"];
$kategori = $artikel["kategori"];
$isi = $artikel["isi"];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $kategori === "" || $isi === "") {
        $pesan = "Semua field wajib diisi.";
    } else {
        try {
            $db->updateArtikel($id, $judul, $kategori, $isi);
            $db->close();
            header("Location: /Lab10_php_oop/artikel/index?status=ubah");
            exit;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Data artikel gagal diperbarui.";
        }
    }
}
$db->close();
?>
<section class="card">
    <h2>Ubah Artikel</h2>
    <?php if ($pesan): ?><p class="error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
    <form method="post" action="/Lab10_php_oop/artikel/ubah?id=<?= (int)$id ?>">
        <label>Judul Artikel</label><input name="judul" maxlength="200" required value="<?= htmlspecialchars($judul, ENT_QUOTES, "UTF-8") ?>">
        <label>Kategori</label><input name="kategori" maxlength="100" required value="<?= htmlspecialchars($kategori, ENT_QUOTES, "UTF-8") ?>">
        <label>Isi Artikel</label><textarea name="isi" rows="7" required><?= htmlspecialchars($isi, ENT_QUOTES, "UTF-8") ?></textarea>
        <button type="submit">Simpan Perubahan</button>
        <a class="btn btn-secondary" href="/Lab10_php_oop/artikel/index">Kembali</a>
    </form>
</section>
