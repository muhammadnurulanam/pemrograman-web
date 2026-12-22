<?php
require "includes/auth.php";
require "includes/koneksi.php";
wajib_login();

$judul_halaman = "Dashboard";

$ringkas = $db->query(
    "SELECT COUNT(*) AS judul, COALESCE(SUM(stok),0) AS eksemplar,
            COALESCE(SUM(stok*harga),0) AS nilai,
            COUNT(DISTINCT kategori) AS kategori
     FROM buku"
)->fetch_assoc();

$per_kategori = $db->query(
    "SELECT kategori, COUNT(*) AS jumlah, SUM(stok) AS stok
     FROM buku GROUP BY kategori ORDER BY jumlah DESC, kategori"
);

$terbaru = $db->query("SELECT kode, judul, penulis, stok FROM buku ORDER BY kode DESC LIMIT 5");

include "includes/header.php";
?>
<h1>Dashboard</h1>
<?php tampilkan_flash(); ?>

<div class="statistik">
  <div class="stat"><div class="angka"><?= (int)$ringkas["judul"] ?></div><div class="label">Judul buku</div></div>
  <div class="stat"><div class="angka"><?= (int)$ringkas["eksemplar"] ?></div><div class="label">Total eksemplar</div></div>
  <div class="stat"><div class="angka"><?= (int)$ringkas["kategori"] ?></div><div class="label">Kategori</div></div>
  <div class="stat"><div class="angka"><?= e(rupiah($ringkas["nilai"])) ?></div><div class="label">Nilai koleksi</div></div>
</div>

<div class="kartu">
  <h2>Buku per kategori</h2>
  <table>
    <tr><th>Kategori</th><th>Judul</th><th>Eksemplar</th></tr>
    <?php while ($k = $per_kategori->fetch_assoc()): ?>
      <tr>
        <td><a href="buku.php?kategori=<?= urlencode($k["kategori"]) ?>"><?= e($k["kategori"]) ?></a></td>
        <td><?= (int)$k["jumlah"] ?></td>
        <td><?= (int)$k["stok"] ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<div class="kartu">
  <h2>Buku terbaru ditambahkan</h2>
  <table>
    <tr><th>Kode</th><th>Judul</th><th>Penulis</th><th>Stok</th></tr>
    <?php while ($b = $terbaru->fetch_assoc()): ?>
      <tr>
        <td><?= e($b["kode"]) ?></td>
        <td><?= e($b["judul"]) ?></td>
        <td><?= e($b["penulis"]) ?></td>
        <td><?= (int)$b["stok"] ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include "includes/footer.php"; ?>
