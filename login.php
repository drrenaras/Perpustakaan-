<?php
require 'db.php';
$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $conn->prepare('SELECT id_user, nama_user, password FROM user WHERE nama_user = ?');
    $s->bind_param('s', $_POST['nama_user']);
    $s->execute();
    $u = $s->get_result()->fetch_assoc();
    if ($u && password_verify($_POST['password'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['id_user'] = $u['id_user'];
        $_SESSION['nama_user'] = $u['nama_user'];
        header('Location: ' . BASE . 'dashboard.php'); exit;
    }
    $galat = 'Nama user atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - Perpustakaan</title><link rel="stylesheet" href="<?= BASE ?>asset/css/style.css"></head>
<body class="login-page">
<form class="login-box" method="post">
  <h1>Perpustakaan Admin</h1>
  <p class="page-sub">Masuk dengan akun petugas.</p>
  <?php if ($galat): ?><div class="note err"><?= e($galat) ?></div><?php endif; ?>
  <label>Nama user<input name="nama_user" required autofocus></label>
  <label>Password<input name="password" type="password" required></label>
  <button class="btn" type="submit">Masuk</button>
</form></body></html>
