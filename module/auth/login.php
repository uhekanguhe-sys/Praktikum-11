<?php
$pesan = "";
if (Auth::check()) {
    header("Location: /Lab10_php_oop/dashboard/index");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);
        $db->close();

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id" => (int)$user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];
            header("Location: /Lab10_php_oop/dashboard/index");
            exit;
        }
        $pesan = "Email atau password tidak sesuai.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login. Periksa database.";
    }
}
?>
<section class="card">
    <h2>Login</h2>
    <?php if ($pesan !== ""): ?><p class="error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
    <form method="post" action="/Lab10_php_oop/auth/login">
        <label>Email</label>
        <input type="email" name="email" required autocomplete="username">
        <label>Password</label>
        <input type="password" name="password" required autocomplete="current-password">
        <button type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="/Lab10_php_oop/auth/register">Registrasi</a></p>
</section>
