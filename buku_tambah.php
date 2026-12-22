<?php
require "includes/auth.php";
require "includes/koneksi.php";
require "includes/form_buku.php";
wajib_login();

$judul_halaman = "Tambah Buku";
$errors = [];
$data = ["kode" => "", "judul" => "", "penulis" => "", "penerbit" => "",
         "tahun" => "", "kategori" => "", "stok" => "1", "harga" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = ambil_input($_POST);

    if (!csrf_valid()) {
        $errors[] = "Sesi form tidak valid, muat ulang halaman.";
    } else {
        $errors = validasi_buku($data, "tambah");

        if (!$errors) {
            $cek = $db->prepare("SELECT 1 FROM buku WHERE kode = ?");
            $cek->bind_param("s", $data["kode"]);
            $cek->execute();
            if ($cek->get_result()->num_rows > 0) {
                $errors[] = "Kode buku sudah digunakan.";
            }
            $cek->close();
        }

        if (!$errors) {
            $stmt = $db->prepare(
                "INSERT INTO buku (kode, judul, penulis, penerbit, tahun, kategori, stok, harga)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $tahun = (int)$data["tahun"];
            $stok  = (int)$data["stok"];
            $harga = (float)$data["harga"];
            $stmt->bind_param("ssssisid",
                $data["kode"], $data["judul"], $data["penulis"], $data["penerbit"],
                $tahun, $data["kategori"], $stok, $harga);
            $stmt->execute();
            $stmt->close();

            flash("ok", "Buku \"{$data['judul']}\" berhasil ditambahkan.");
            header("Location: buku.php");
            exit;
        }
    }
}

include "includes/header.php";
echo "<h1>Tambah Buku</h1>";
render_form_buku($data, $errors, "tambah", $DAFTAR_KATEGORI);
include "includes/footer.php";
