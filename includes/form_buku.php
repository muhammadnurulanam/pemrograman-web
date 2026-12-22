<?php
// Bagian bersama untuk form tambah & edit buku.
// Variabel yang diharapkan: $data (array), $errors (array), $mode ("tambah"|"edit")

function validasi_buku(array $in, string $mode): array {
    $err = [];
    if ($mode === "tambah" && !preg_match('/^BK[0-9]{4}$/', $in["kode"])) {
        $err[] = "Kode harus berformat BK diikuti 4 angka (contoh: BK0006).";
    }
    if ($in["judul"] === "" || mb_strlen($in["judul"]) > 150)    $err[] = "Judul wajib diisi (maks. 150 karakter).";
    if ($in["penulis"] === "" || mb_strlen($in["penulis"]) > 100) $err[] = "Penulis wajib diisi (maks. 100 karakter).";
    if ($in["penerbit"] === "" || mb_strlen($in["penerbit"]) > 100) $err[] = "Penerbit wajib diisi (maks. 100 karakter).";
    if (!ctype_digit($in["tahun"]) || (int)$in["tahun"] < 1900 || (int)$in["tahun"] > (int)date("Y")) {
        $err[] = "Tahun terbit harus antara 1900 dan " . date("Y") . ".";
    }
    if ($in["kategori"] === "") $err[] = "Kategori wajib dipilih.";
    if (!ctype_digit($in["stok"])) $err[] = "Stok harus berupa bilangan bulat tidak negatif.";
    if (!is_numeric($in["harga"]) || (float)$in["harga"] < 0) $err[] = "Harga harus berupa angka tidak negatif.";
    return $err;
}

function ambil_input(array $src): array {
    $f = ["kode", "judul", "penulis", "penerbit", "tahun", "kategori", "stok", "harga"];
    $out = [];
    foreach ($f as $k) {
        $out[$k] = trim((string)($src[$k] ?? ""));
    }
    return $out;
}

function render_form_buku(array $data, array $errors, string $mode, array $kategori): void { ?>
  <?php if ($errors): ?>
    <div class="alert alert-error"><ul>
      <?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?>
    </ul></div>
  <?php endif; ?>

  <form method="post" class="kartu">
    <?= csrf_field() ?>
    <div class="form-grid">
      <div>
        <label for="kode">Kode Buku</label>
        <input type="text" id="kode" name="kode" value="<?= e($data["kode"]) ?>"
               placeholder="BK0006" maxlength="6" <?= $mode === "edit" ? "readonly" : "" ?>>
        <div class="bantuan"><?= $mode === "edit" ? "Kode tidak dapat diubah." : "Format: BK + 4 angka." ?></div>
      </div>
      <div>
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
          <option value="">-- pilih --</option>
          <?php foreach ($kategori as $k): ?>
            <option value="<?= e($k) ?>" <?= $data["kategori"] === $k ? "selected" : "" ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="penuh">
        <label for="judul">Judul</label>
        <input type="text" id="judul" name="judul" value="<?= e($data["judul"]) ?>">
      </div>
      <div>
        <label for="penulis">Penulis</label>
        <input type="text" id="penulis" name="penulis" value="<?= e($data["penulis"]) ?>">
      </div>
      <div>
        <label for="penerbit">Penerbit</label>
        <input type="text" id="penerbit" name="penerbit" value="<?= e($data["penerbit"]) ?>">
      </div>
      <div>
        <label for="tahun">Tahun Terbit</label>
        <input type="number" id="tahun" name="tahun" value="<?= e($data["tahun"]) ?>" min="1900" max="<?= date("Y") ?>">
      </div>
      <div>
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" value="<?= e($data["stok"]) ?>" min="0">
      </div>
      <div>
        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" value="<?= e($data["harga"]) ?>" min="0" step="500">
      </div>
    </div>
    <p style="margin-top:22px">
      <button class="btn" type="submit"><?= $mode === "edit" ? "Simpan Perubahan" : "Tambah Buku" ?></button>
      <a class="btn btn-abu" href="buku.php">Batal</a>
    </p>
  </form>
<?php }
