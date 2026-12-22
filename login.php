<?php
require "includes/auth.php";
require "includes/koneksi.php";

if (!empty($_SESSION["admin"])) {
    header("Location: index.php");
    exit;
}

$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!csrf_valid()) {
        $error = "Sesi form tidak valid, muat ulang halaman.";
    } elseif ($username === "" || $password === "") {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = $db->prepare("SELECT password FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $baris = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($baris && password_verify($password, $baris["password"])) {
            session_regenerate_id(true);
            $_SESSION["admin"] = $username;
            header("Location: index.php");
            exit;
        }
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk · PustakaKu</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login">
  <div class="login-box">
    <h1>Pustaka<span>Ku</span></h1>
    <p class="sub">Sistem Informasi Perpustakaan</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
      <?= csrf_field() ?>
      <label for="username">Username</label>
      <input type="text" id="username" name="username" value="<?= e($username) ?>" autofocus>
      <label for="password">Password</label>
      <input type="password" id="password" name="password">
      <button class="btn" type="submit">Masuk</button>
    </form>
  </div>
</body>
</html>
