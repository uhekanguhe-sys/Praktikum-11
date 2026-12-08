<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Metode tidak diizinkan.");
}
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit("ID artikel tidak valid.");
}
try {
    $db = new Database();
    $db->deleteArtikel($id);
    $db->close();
    header("Location: /Lab10_php_oop/artikel/index?status=hapus");
    exit;
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit("Terjadi kesalahan saat menghapus artikel.");
}
