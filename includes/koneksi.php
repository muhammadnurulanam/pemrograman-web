<?php
// Koneksi database memakai mysqli + exception agar error mudah ditangkap
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "pustakaku";

try {
    $db = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $db->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Koneksi database gagal. Pastikan MySQL aktif dan database 'pustakaku' sudah diimport.");
}
