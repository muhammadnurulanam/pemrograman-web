<?php $halaman = basename($_SERVER["SCRIPT_NAME"]); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul_halaman ?? "PustakaKu") ?> · PustakaKu</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<aside class="sidebar">
  <div class="brand">Pustaka<span>Ku</span></div>
  <nav>
    <a href="index.php"       class="<?= $halaman === 'index.php' ? 'aktif' : '' ?>">Dashboard</a>
    <a href="buku.php"        class="<?= in_array($halaman, ['buku.php','buku_edit.php','buku_hapus.php']) ? 'aktif' : '' ?>">Koleksi Buku</a>
    <a href="buku_tambah.php" class="<?= $halaman === 'buku_tambah.php' ? 'aktif' : '' ?>">Tambah Buku</a>
    <a href="logout.php" class="keluar">Keluar</a>
  </nav>
  <div class="user">Masuk sebagai <strong><?= e($_SESSION["admin"] ?? "") ?></strong></div>
</aside>
<main class="konten">
