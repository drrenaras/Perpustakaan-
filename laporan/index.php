<?php
require '../layout/init.php';
$halaman = 'laporan';

// Tentukan jenis laporan yang aktif (default: peminjaman)
$jenis = $_GET['jenis'] ?? 'peminjaman';

// Ambil data berdasarkan jenis laporan
$data = [];
if ($jenis === 'anggota') {
    $data = $conn->query('SELECT * FROM anggota ORDER BY id_anggota DESC');
} elseif ($jenis === 'buku') {
    $data = $conn->query('SELECT b.*, k.nama_kategori FROM buku b JOIN kategori_buku k ON k.id_kategori = b.id_kategori ORDER BY b.id_buku DESC');
} else {
    $jenis = 'peminjaman';
    $data = $conn->query('SELECT d.id_detail, a.nama, b.judul_buku, p.tgl_pinjam,
        DATE_ADD(p.tgl_pinjam, INTERVAL p.lama_pinjam DAY) AS jatuh_tempo, d.tgl_kembali
        FROM detail_pinjaman d JOIN peminjaman p ON p.id_peminjaman = d.id_peminjaman
        JOIN anggota a ON a.id_anggota = p.id_anggota JOIN buku b ON b.id_buku = d.id_buku
        ORDER BY p.id_peminjaman DESC');
}

$total_data = $data->num_rows;
require '../layout/header.php';
?>

<!-- Style khusus untuk menyembunyikan menu/sidebar saat dicetak -->
<style>
@media print {
    .header, .menu, .sidebar, .page-sub, .panel-filter, .btn, form {
        display: none !important;
    }
    body, .main {
        background: white !important;
        color: black !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .panel {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    .cetak-header {
        display: block !important;
        text-align: center;
        margin-bottom: 20px;
    }
}
.cetak-header {
    display: none;
}
</style>

<!-- Bagian Header Judul & Tombol Cetak di Kanan Atas -->
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
    <div>
        <h1 class="page-title" style="margin-bottom: 5px;">Laporan Data <?= ucfirst($jenis) ?></h1>
        <p class="page-sub" style="margin-top: 0;">Tanggal cetak: <?= date('d-m-Y') ?></p>
    </div>
    <button onclick="window.print()" class="btn" style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
        🖨️ Cetak
    </button>
</div>

<!-- Pilihan Kategori Laporan (Tab Menu Filter) -->
<div class="panel panel-filter" style="padding: 12px; margin-bottom: 15px;">
    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
        <span style="font-weight: bold; margin-right: 5px;">Pilih Laporan:</span>
        <a href="?jenis=peminjaman" class="btn <?= $jenis === 'peminjaman' ? '' : 'ghost' ?>">Peminjaman</a>
        <a href="?jenis=anggota" class="btn <?= $jenis === 'anggota' ? '' : 'ghost' ?>">Anggota</a>
        <a href="?jenis=buku" class="btn <?= $jenis === 'buku' ? '' : 'ghost' ?>">Buku</a>
    </div>
</div>

<!-- Panel Tabel Data Laporan -->
<div class="panel">
    <!-- Header khusus cetak (hanya muncul saat kertas diprint) -->
    <div class="cetak-header">
        <h2>LAPORAN PERPUSTAKAAN</h2>
        <p>Jenis Laporan: <strong><?= strtoupper($jenis) ?></strong></p>
        <p>Tanggal Cetak: <?= date('d-m-Y') ?></p>
        <hr style="border: 1px solid black; margin-top: 10px;">
    </div>

    <div class="table-wrap">
        <table class="cari">
            <?php if ($jenis === 'peminjaman'): ?>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_data == 0): ?>
                        <tr><td colspan="6" class="empty">Belum ada data peminjaman.</td></tr>
                    <?php endif; ?>
                    <?php $no = 1; foreach ($data as $r):
                        if ($r['tgl_kembali']) {
                            $st = 'Dikembalikan';
                        } elseif ($r['jatuh_tempo'] < date('Y-m-d')) {
                            $st = 'Terlambat';
                        } else {
                            $st = 'Dipinjam';
                        }
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($r['nama']) ?></td>
                            <td><?= e($r['judul_buku']) ?></td>
                            <td><?= tgl($r['tgl_pinjam']) ?></td>
                            <td><?= tgl($r['jatuh_tempo']) ?></td>
                            <td><?= $st ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            <?php elseif ($jenis === 'anggota'): ?>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Anggota</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Tgl Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_data == 0): ?>
                        <tr><td colspan="6" class="empty">Belum ada data anggota.</td></tr>
                    <?php endif; ?>
                    <?php $no = 1; foreach ($data as $a): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($a['nama']) ?></td>
                            <td><?= e($a['no_hp']) ?></td>
                            <td><?= e($a['email']) ?></td>
                            <td><?= e($a['alamat']) ?></td>
                            <td><?= tgl($a['tgl_daftar']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            <?php elseif ($jenis === 'buku'): ?>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_data == 0): ?>
                        <tr><td colspan="6" class="empty">Belum ada data buku.</td></tr>
                    <?php endif; ?>
                    <?php $no = 1; foreach ($data as $buku_item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($buku_item['judul_buku']) ?></td>
                            <td><?= e($buku_item['pengarang']) ?></td>
                            <td><?= e($buku_item['penerbit']) ?></td>
                            <td><?= e($buku_item['tahun']) ?></td>
                            <td><?= e($buku_item['nama_kategori']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            <?php endif; ?>
        </table>
    </div>

    <!-- Informasi Total Data di Bagian Bawah Tabel -->
    <div style="margin-top: 15px; font-weight: 500; color: #555;">
        Total data: <?= $total_data ?>
    </div>
</div>

<?php require '../layout/footer.php'; ?>