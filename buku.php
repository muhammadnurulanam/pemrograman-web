<?php
require "includes/auth.php";
require "includes/koneksi.php";
wajib_login();

$judul_halaman = "Koleksi Buku";

$cari     = trim($_GET["cari"] ?? "");
$kategori = trim($_GET["kategori"] ?? "");
$urut     = $_GET["urut"] ?? "judul";

// Whitelist kolom pengurutan (tidak boleh langsung dari input)
$kolom_urut = ["judul" => "judul", "penulis" => "penulis", "tahun" => "tahun DESC", "stok" => "stok DESC"];
$order = $kolom_urut[$urut] ?? "judul";

$sql    = "SELECT * FROM buku WHERE 1=1";
$tipe   = "";
$param  = [];

if ($cari !== "") {
    $sql   .= " AND (judul LIKE ? OR penulis LIKE ?)";
    $like   = "%" . $cari . "%";
    $tipe  .= "ss";
    array_push($param, $like, $like);
}
if ($kategori !== "") {
    $sql   .= " AND kategori = ?";
    $tipe  .= "s";
    $param[] = $kategori;
}
$sql .= " ORDER BY $order";

$stmt = $db->prepare($sql);
if ($param) {
    $stmt->bind_param($tipe, ...$param);
}
$stmt->execute();
$hasil = $stmt->get_result();

$semua_kategori = $db->query("SELECT DISTINCT kategori FROM buku ORDER BY kategori");

include "includes/header.php";
?>
<h1>Koleksi Buku</h1>
<?php tampilkan_flash(); ?>

<div class="kartu">
  <form method="get" class="bar-alat">
    <input type="text" name="cari" placeholder="Cari judul / penulis..." value="<?= e($cari) ?>">
    <select name="kategori">
      <option value="">Semua kategori</option>
      <?php while ($k = $semua_kategori->fetch_assoc()): ?>
        <option value="<?= e($k["kategori"]) ?>" <?= $kategori === $k["kategori"] ? "selected" : "" ?>><?= e($k["kategori"]) ?></option>
      <?php endwhile; ?>
    </select>
    <select name="urut">
      <option value="judul"   <?= $urut === "judul"   ? "selected" : "" ?>>Urut: Judul</option>
      <option value="penulis" <?= $urut === "penulis" ? "selected" : "" ?>>Urut: Penulis</option>
      <option value="tahun"   <?= $urut === "tahun"   ? "selected" : "" ?>>Urut: Tahun terbaru</option>
      <option value="stok"    <?= $urut === "stok"    ? "selected" : "" ?>>Urut: Stok terbanyak</option>
    </select>
    <button class="btn" type="submit">Terapkan</button>
    <a class="btn btn-abu" href="buku.php">Reset</a>
    <span class="spacer"></span>
    <a class="btn" href="buku_tambah.php">+ Tambah Buku</a>
  </form>

  <table>
    <tr>
      <th>Kode</th><th>Judul</th><th>Penulis</th><th>Penerbit</th>
      <th>Tahun</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Aksi</th>
    </tr>
    <?php if ($hasil->num_rows === 0): ?>
      <tr><td colspan="9">Tidak ada buku yang cocok.</td></tr>
    <?php endif; ?>
    <?php while ($b = $hasil->fetch_assoc()): ?>
      <tr>
        <td><?= e($b["kode"]) ?></td>
        <td><?= e($b["judul"]) ?></td>
        <td><?= e($b["penulis"]) ?></td>
        <td><?= e($b["penerbit"]) ?></td>
        <td><?= (int)$b["tahun"] ?></td>
        <td><span class="badge"><?= e($b["kategori"]) ?></span></td>
        <td class="<?= (int)$b["stok"] === 0 ? 'stok-habis' : '' ?>"><?= (int)$b["stok"] === 0 ? "Habis" : (int)$b["stok"] ?></td>
        <td><?= e(rupiah($b["harga"])) ?></td>
        <td class="aksi">
          <a class="btn btn-kecil btn-abu" href="buku_edit.php?kode=<?= urlencode($b["kode"]) ?>">Edit</a>
          <form class="inline" method="post" action="buku_hapus.php"
                onsubmit="return confirm('Hapus buku &quot;<?= e(addslashes($b["judul"])) ?>&quot;?');">
            <?= csrf_field() ?>
            <input type="hidden" name="kode" value="<?= e($b["kode"]) ?>">
            <button class="btn btn-kecil btn-merah" type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php
$stmt->close();
include "includes/footer.php";
