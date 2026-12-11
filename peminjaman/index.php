<?php
require '../layout/init.php';
$halaman = 'peminjaman';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    aksi(function () use ($conn) {
        // PROSES PENGEMBALIAN BUKU & DENDA
        if (isset($_POST['kembali'])) {
            $id = (int) $_POST['kembali'];

            // Update tanggal kembali
            $conn->query("UPDATE detail_pinjaman SET tgl_kembali = CURDATE() WHERE id_detail = $id AND tgl_kembali IS NULL");

            // Hitung keterlambatan hari
            $h = (int) $conn->query("SELECT GREATEST(0, DATEDIFF(CURDATE(), DATE_ADD(p.tgl_pinjam, INTERVAL p.lama_pinjam DAY)))
              FROM detail_pinjaman d JOIN peminjaman p ON p.id_peminjaman = d.id_peminjaman WHERE d.id_detail = $id")->fetch_row()[0];

            if ($h > 0) {
                // Pastikan konstanta TARIF_DENDA ada, jika belum set default misal 1000 per hari
                $tarif = defined('TARIF_DENDA') ? TARIF_DENDA : 1000;
                $nominal = $h * $tarif;

                $conn->query("INSERT INTO denda (id_detail, jumlah_hari, nominal_denda) VALUES ($id, $h, $nominal)
                              ON DUPLICATE KEY UPDATE jumlah_hari = VALUES(jumlah_hari), nominal_denda = VALUES(nominal_denda)");
                
                flash("Buku dikembalikan. Terlambat $h hari, denda " . rupiah($nominal) . '.');
            } else {
                flash('Buku dikembalikan tepat waktu.');
            }
        } 
        // PROSES TAMBAH PEMINJAMAN BARU
        else {
            $id_anggota = (int) ($_POST['id_anggota'] ?? 0);
            $id_buku = (int) ($_POST['id_buku'] ?? 0);
            $tgl_pinjam = trim($_POST['tgl_pinjam'] ?? '');
            $lama_pinjam = (int) ($_POST['lama_pinjam'] ?? 0);

            if ($id_anggota <= 0 || $id_buku <= 0 || $tgl_pinjam === '' || $lama_pinjam < 1) {
                throw new Exception('Semua kolom transaksi peminjaman wajib diisi dengan benar.');
            }

            $conn->begin_transaction();

            // Simpan ke tabel peminjaman
            $s = $conn->prepare('INSERT INTO peminjaman (tgl_pinjam, lama_pinjam, id_anggota, id_user) VALUES (?, ?, ?, ?)');
            $s->bind_param('siii', $tgl_pinjam, $lama_pinjam, $id_anggota, $_SESSION['id_user']);
            $s->execute(); 
            $idp = $conn->insert_id;

            // Simpan ke tabel detail_pinjaman
            $s = $conn->prepare('INSERT INTO detail_pinjaman (id_peminjaman, id_buku, jumlah) VALUES (?, ?, 1)');
            $s->bind_param('ii', $idp, $id_buku);
            $s->execute();

            $conn->commit();
            flash('Transaksi peminjaman berhasil disimpan.');
        }
    });

    header('Location: ' . BASE . 'peminjaman/');
    exit;
}

$anggota = $conn->query('SELECT id_anggota, nama FROM anggota ORDER BY nama')->fetch_all(MYSQLI_ASSOC);
$buku = $conn->query('SELECT id_buku, judul_buku FROM buku ORDER BY judul_buku')->fetch_all(MYSQLI_ASSOC);
$data = $conn->query('SELECT d.id_detail, a.nama, b.judul_buku, p.tgl_pinjam,
    DATE_ADD(p.tgl_pinjam, INTERVAL p.lama_pinjam DAY) AS jatuh_tempo, d.tgl_kembali
    FROM detail_pinjaman d JOIN peminjaman p ON p.id_peminjaman = d.id_peminjaman
    JOIN anggota a ON a.id_anggota = p.id_anggota JOIN buku b ON b.id_buku = d.id_buku
    ORDER BY p.id_peminjaman DESC');

require '../layout/header.php';
?>

<h1 class="page-title">Peminjaman Buku</h1>
<p class="page-sub">Catat transaksi peminjaman dan pengembalian buku.</p>

<!-- FORM PEMINJAMAN BARU -->
<div class="panel">
    <h2>Form Peminjaman Baru</h2>
    <?php if (!$anggota || !$buku): ?>
        <p class="empty">Isi data anggota dan buku terlebih dahulu sebelum melakukan transaksi.</p>
    <?php else: ?>
        <form class="grid" method="post">
            <label>
                Anggota
                <select name="id_anggota" required>
                    <option value="">-- Pilih Anggota --</option>
                    <?php foreach ($anggota as $a): ?>
                        <option value="<?= (int)$a['id_anggota'] ?>"><?= e($a['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Buku
                <select name="id_buku" required>
                    <option value="">-- Pilih Buku --</option>
                    <?php foreach ($buku as $b): ?>
                        <option value="<?= (int)$b['id_buku'] ?>"><?= e($b['judul_buku']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Tanggal Pinjam
                <input name="tgl_pinjam" type="date" value="<?= date('Y-m-d') ?>" required>
            </label>

            <label>
                Lama Pinjam (Hari)
                <input name="lama_pinjam" type="number" min="1" value="7" required>
            </label>

            <label>
                &nbsp;
                <button class="btn" type="submit">Simpan Peminjaman</button>
            </label>
        </form>
    <?php endif; ?>
</div>

<!-- TABEL RIWAYAT PEMINJAMAN -->
<div class="panel">
    <h2>Riwayat Peminjaman</h2>
    <div class="table-wrap">
        <table class="cari">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($data->num_rows == 0): ?>
                    <tr>
                        <td colspan="7" class="empty">Belum ada transaksi peminjaman.</td>
                    </tr>
                <?php endif; ?>

                <?php $no = 1; ?>
                <?php foreach ($data as $r):
                    if ($r['tgl_kembali']) {
                        $st = '<span class="badge ok">Dikembalikan</span>';
                    } elseif ($r['jatuh_tempo'] < date('Y-m-d')) {
                        $st = '<span class="badge late">Terlambat</span>';
                    } else {
                        $st = '<span class="badge out">Dipinjam</span>';
                    }
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= e($r['nama']) ?></td>
                        <td><?= e($r['judul_buku']) ?></td>
                        <td><?= tgl($r['tgl_pinjam']) ?></td>
                        <td><?= tgl($r['jatuh_tempo']) ?></td>
                        <td><?= $st ?></td>
                        <td>
                            <?php if (!$r['tgl_kembali']): ?>
                                <form method="post" data-konfirmasi="Proses pengembalian buku ini?">
                                    <input type="hidden" name="kembali" value="<?= (int)$r['id_detail'] ?>">
                                    <button type="submit" class="btn">Kembalikan</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../layout/footer.php'; ?>