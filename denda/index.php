<?php
require '../layout/init.php';

$halaman = 'denda';

// Ambil data denda beserta relasi ke anggota dan buku
$data = $conn->query('SELECT a.nama, b.judul_buku, dn.jumlah_hari, dn.nominal_denda
    FROM denda dn 
    JOIN detail_pinjaman d ON d.id_detail = dn.id_detail
    JOIN peminjaman p ON p.id_peminjaman = d.id_peminjaman
    JOIN anggota a ON a.id_anggota = p.id_anggota 
    JOIN buku b ON b.id_buku = d.id_buku
    ORDER BY dn.id_denda DESC');

require '../layout/header.php';
?>

<h1 class="page-title">Denda</h1>
<p class="page-sub">Denda dihitung <?= rupiah(defined('TARIF_DENDA') ? TARIF_DENDA : 1000) ?> per hari saat buku terlambat dikembalikan.</p>

<div class="panel">
    <div class="table-wrap">
        <table class="cari">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Hari Terlambat</th>
                    <th>Nominal Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($data->num_rows == 0): ?>
                    <tr>
                        <td colspan="5" class="empty">Belum ada data denda.</td>
                    </tr>
                <?php endif; ?>

                <?php $no = 1; ?>
                <?php foreach ($data as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= e($r['nama']) ?></td>
                        <td><?= e($r['judul_buku']) ?></td>
                        <td><?= (int)$r['jumlah_hari'] ?> hari</td>
                        <td><?= rupiah($r['nominal_denda']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../layout/footer.php'; ?>