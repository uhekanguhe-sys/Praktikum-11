<?php
// Praktikum dasar menggunakan route GET. Untuk aplikasi produksi, logout sebaiknya POST + CSRF token.
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "",
        time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();
header("Location: /Lab10_php_oop/auth/login");
exit;
