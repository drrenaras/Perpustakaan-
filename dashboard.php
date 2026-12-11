<?php
require 'layout/init.php';
$halaman = 'dashboard';
$n = fn($sql) => $conn->query($sql)->fetch_row()[0];
$total_buku    = $n('SELECT COUNT(*) FROM buku');
$total_anggota = $n('SELECT COUNT(*) FROM anggota');
$dipinjam      = $n('SELECT COUNT(*) FROM detail_pinjaman WHERE tgl_kembali IS NULL');
$terlambat     = $n('SELECT COUNT(*) FROM data_pinjam WHERE tgl_kembali IS NULL AND tgl_jatuh_tempo < CURDATE()');
$terbaru = $conn->query('SELECT * FROM data_pinjam ORDER BY id_peminjaman DESC LIMIT 5');
require 'layout/header.php';
?>
<h1 class="page-title">Dashboard</h1>
<p class="page-sub">Ringkasan aktivitas perpustakaan.</p>
<div class="stats">
  <div class="stat"><small>Total buku</small><strong><?= $total_buku ?></strong></div>
  <div class="stat"><small>Anggota</small><strong><?= $total_anggota ?></strong></div>
  <div class="stat"><small>Sedang dipinjam</small><strong><?= $dipinjam ?></strong></div>
  <div class="stat warn"><small>Terlambat</small><strong><?= $terlambat ?></strong></div>
</div>
<div class="panel"><h2>Peminjaman terbaru</h2>
<div class="table-wrap"><table class="cari">
  <thead><tr><th>Anggota</th><th>Buku</th><th>Tgl pinjam</th><th>Jatuh tempo</th><th>Tgl kembali</th></tr></thead>
  <tbody>
  <?php if ($terbaru->num_rows == 0): ?><tr><td colspan="5" class="empty">Belum ada peminjaman.</td></tr><?php endif; ?>
  <?php foreach ($terbaru as $r): ?>
    <tr><td><?= e($r['nama_anggota']) ?></td><td><?= e($r['judul_buku']) ?></td><td><?= tgl($r['tgl_pinjam']) ?></td><td><?= tgl($r['tgl_jatuh_tempo']) ?></td><td><?= tgl($r['tgl_kembali']) ?></td></tr>
  <?php endforeach; ?>
  </tbody></table></div></div>
<?php require 'layout/footer.php'; ?>
