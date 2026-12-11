<?php
$menu = [
  'dashboard'  => ['dashboard.php', 'Dashboard', '🏠'],
  'buku'       => ['buku/', 'Data buku', '📖'],
  'kategori'   => ['kategori/', 'Kategori buku', '📚'],
  'anggota'    => ['anggota/', 'Data anggota', '👥'],
  'peminjaman' => ['peminjaman/', 'Peminjaman', '⏱️'],
  'denda'      => ['denda/', 'Denda', '💳'],
  'laporan'       => ['laporan/', 'Laporan', '📊'],
  'user'       => ['user/', 'Pengguna sistem', '👤'],
];
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($menu[$halaman][1]) ?> - Perpustakaan</title>
<link rel="stylesheet" href="<?= BASE ?>asset/css/style.css"></head>
<body>
<header class="header">
  <button class="burger" id="burger" aria-label="Buka menu samping">&#9776;</button>
  <a class="brand" href="<?= BASE ?>dashboard.php">Perpustakaan Admin</a>
  <div class="search"><input type="search" id="cari" placeholder="Cari di tabel halaman ini"></div>
  <div class="user">
    <span><?= e($_SESSION['nama_user']) ?></span>
    <div class="avatar"><?= e(strtoupper($_SESSION['nama_user'][0])) ?></div>
    <a class="btn-logout" href="<?= BASE ?>logout.php">Keluar</a>
  </div>
</header>

<nav class="menu" aria-label="Menu utama">
  <?php foreach (['dashboard','buku','anggota','peminjaman','denda'] as $k): ?>
    <a href="<?= BASE . $menu[$k][0] ?>" class="<?= $k === $halaman ? 'active' : '' ?>"><?= $menu[$k][1] ?></a>
  <?php endforeach; ?>
</nav>

<aside class="sidebar" id="sidebar">
  <?php foreach ($menu as $k => $m): ?>
    <a href="<?= BASE . $m[0] ?>" class="<?= $k === $halaman ? 'active' : '' ?>"><span class="ico"><?= $m[2] ?></span> <?= $m[1] ?></a>
  <?php endforeach; ?>
</aside>

<main class="main">
<?php if (!empty($_SESSION['flash'])): [$p, $t] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="note <?= $t ?>"><?= e($p) ?></div>
<?php endif; ?>
