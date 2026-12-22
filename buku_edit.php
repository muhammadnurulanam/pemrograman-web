<?php
require "includes/auth.php";
require "includes/koneksi.php";
require "includes/form_buku.php";
wajib_login();

$judul_halaman = "Edit Buku";
$errors = [];

$kode = trim($_GET["kode"] ?? $_POST["kode"] ?? "");

$stmt = $db->prepare("SELECT * FROM buku WHERE kode = ?");
$stmt->bind_param("s", $kode);
$stmt->execute();
$buku = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$buku) {
    flash("error", "Buku tidak ditemukan.");
    header("Location: buku.php");
    exit;
}

$data = array_map("strval", $buku);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = ambil_input($_POST);
    $data["kode"] = $buku["kode"]; // kode tidak boleh diubah

    if (!csrf_valid()) {
        $errors[] = "Sesi form tidak valid, muat ulang halaman.";
    } else {
        $errors = validasi_buku($data, "edit");

        if (!$errors) {
            $stmt = $db->prepare(
                "UPDATE buku SET judul=?, penulis=?, penerbit=?, tahun=?, kategori=?, stok=?, harga=?
                 WHERE kode=?"
            );
            $tahun = (int)$data["tahun"];
            $stok  = (int)$data["stok"];
            $harga = (float)$data["harga"];
            $stmt->bind_param("sssisids",
                $data["judul"], $data["penulis"], $data["penerbit"],
                $tahun, $data["kategori"], $stok, $harga, $data["kode"]);
            $stmt->execute();
            $stmt->close();

            flash("ok", "Buku \"{$data['judul']}\" berhasil diperbarui.");
            header("Location: buku.php");
            exit;
        }
    }
}

include "includes/header.php";
echo "<h1>Edit Buku</h1>";
render_form_buku($data, $errors, "edit", $DAFTAR_KATEGORI);
include "includes/footer.php";
