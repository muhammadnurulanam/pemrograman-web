<?php
require "includes/auth.php";
require "includes/koneksi.php";
wajib_login();

// Hapus hanya lewat POST + token CSRF (bukan lewat link GET)
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid()) {
    flash("error", "Permintaan tidak valid.");
    header("Location: buku.php");
    exit;
}

$kode = trim($_POST["kode"] ?? "");
$stmt = $db->prepare("DELETE FROM buku WHERE kode = ?");
$stmt->bind_param("s", $kode);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    flash("ok", "Buku dengan kode $kode berhasil dihapus.");
} else {
    flash("error", "Buku tidak ditemukan.");
}
$stmt->close();

header("Location: buku.php");
exit;
