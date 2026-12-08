<?php
// Session harus dimulai sebelum ada HTML/output.
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/home/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "home";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
    "home/index"       => __DIR__ . "/module/home.php",
    "auth/register"    => __DIR__ . "/module/auth/register.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",
    "profile/index"    => __DIR__ . "/module/profile/index.php",
    "dashboard/index"  => __DIR__ . "/module/dashboard/index.php",
    "artikel/index"    => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"   => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"     => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"    => __DIR__ . "/module/artikel/hapus.php",
    "admin/kelola"     => __DIR__ . "/module/admin/kelola.php"
];

$protectedRoutes = [
    "dashboard/index", "profile/index",
    "artikel/tambah", "artikel/ubah", "artikel/hapus",
    "admin/kelola"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

$titles = [
    "home/index" => "Beranda",
    "auth/register" => "Registrasi",
    "auth/login" => "Login",
    "dashboard/index" => "Dashboard",
    "profile/index" => "Profil Pengguna",
    "artikel/index" => "Daftar Artikel",
    "artikel/tambah" => "Tambah Artikel",
    "artikel/ubah" => "Ubah Artikel",
    "admin/kelola" => "Kelola Pengguna"
];
$judul = $titles[$routeKey] ?? "Aplikasi PHP Modular";

require __DIR__ . "/Template/header.php";
echo '<div class="layout">';
require __DIR__ . "/Template/sidebar.php";
echo '<main class="content">';

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<section class="card"><h2>404 - Modul atau halaman tidak ditemukan</h2>';
    echo '<p>Route tidak tersedia.</p><a href="/Lab10_php_oop/home">Kembali ke Beranda</a></section>';
}

echo '</main></div>';
require __DIR__ . "/Template/footer.php";
