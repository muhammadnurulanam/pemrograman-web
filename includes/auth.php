<?php
// Helper: sesi, proteksi halaman, CSRF, flash message, escape output
session_start();

function wajib_login(): void {
    if (empty($_SESSION["admin"])) {
        header("Location: login.php");
        exit;
    }
}

function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}

function csrf_token(): string {
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_valid(): bool {
    return isset($_POST["csrf"], $_SESSION["csrf"])
        && hash_equals($_SESSION["csrf"], $_POST["csrf"]);
}

function flash(string $tipe, string $pesan): void {
    $_SESSION["flash"] = ["tipe" => $tipe, "pesan" => $pesan];
}

function tampilkan_flash(): void {
    if (!empty($_SESSION["flash"])) {
        $f = $_SESSION["flash"];
        unset($_SESSION["flash"]);
        echo '<div class="alert alert-' . e($f["tipe"]) . '">' . e($f["pesan"]) . '</div>';
    }
}

function rupiah($angka): string {
    return "Rp " . number_format((float)$angka, 0, ",", ".");
}

$DAFTAR_KATEGORI = ["Novel", "Sejarah", "Teknologi", "Psikologi", "Sains", "Bisnis", "Anak"];
