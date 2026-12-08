<?php
$pesan = "";
$nama = "";
$email = "";

if (Auth::check()) {
    echo '<section class="card"><p>Anda sudah login.</p><a href="/Lab10_php_oop/dashboard/index">Ke Dashboard</a></section>';
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $db->registerUser($nama, $email, $hash);
                $pesan = "Registrasi berhasil. Silakan login.";
                $nama = "";
                $email = "";
            }
            $db->close();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Registrasi gagal. Periksa koneksi database atau email.";
        }
    }
}
?>
<section class="card">
    <h2>Registrasi Pengguna</h2>
    <?php if ($pesan !== ""): ?><p class="message"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
    <form method="post" action="/Lab10_php_oop/auth/register">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" maxlength="100" required value="<?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?>">
        <label>Email</label>
        <input type="email" name="email" maxlength="150" required value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>">
        <label>Password (minimal 8 karakter)</label>
        <input type="password" name="password" minlength="8" required>
        <label>Konfirmasi Password</label>
        <input type="password" name="konfirmasi" minlength="8" required>
        <button type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="/Lab10_php_oop/auth/login">Login</a></p>
    <small>Role akun baru otomatis <strong>user</strong>. Registrasi publik tidak dapat memilih admin.</small>
</section>
