<?php
require '../layout/init.php';

$halaman = 'buku';
$edit = null;

// PROSES TAMBAH, UBAH, DAN HAPUS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    aksi(function () use ($conn) {

        // HAPUS DATA BUKU
        if (isset($_POST['hapus'])) {
            $id = (int) $_POST['hapus'];

            $s = $conn->prepare('DELETE FROM buku WHERE id_buku = ?');
            $s->bind_param('i', $id);
            $s->execute();

            flash('Buku berhasil dihapus.');
        }

        // TAMBAH DAN UBAH DATA
        else {
            $id = (int) ($_POST['id_buku'] ?? 0);

            $judul = trim($_POST['judul_buku'] ?? '');
            $pengarang = trim($_POST['pengarang'] ?? '');
            $penerbit = trim($_POST['penerbit'] ?? '');
            $tahun = $_POST['tahun'] !== '' ? (int) $_POST['tahun'] : null;
            $isbn = trim($_POST['isbn'] ?? '');
            $hal = $_POST['jml_halaman'] !== '' ? (int) $_POST['jml_halaman'] : null;
            $kategori = (int) ($_POST['id_kategori'] ?? 0);

            if ($judul === '' || $pengarang === '' || $penerbit === '') {
                throw new Exception('Judul, pengarang, dan penerbit wajib diisi.');
            }

            if ($kategori <= 0) {
                throw new Exception('Silakan pilih kategori buku.');
            }

            // VALIDASI TAHUN
            if ($tahun !== null && ($tahun < 1900 || $tahun > 2100)) {
                throw new Exception('Tahun buku tidak valid.');
            }

            if ($hal !== null && $hal < 1) {
                throw new Exception('Jumlah halaman minimal 1.');
            }

            // PASTIKAN KATEGORI ADA
            $cek = $conn->prepare('SELECT id_kategori FROM kategori_buku WHERE id_kategori = ?');
            $cek->bind_param('i', $kategori);
            $cek->execute();

            if ($cek->get_result()->num_rows === 0) {
                throw new Exception('Kategori buku tidak ditemukan.');
            }

            if ($id > 0) {
                // UPDATE DATA BUKU
                $s = $conn->prepare(
                    'UPDATE buku SET
                        judul_buku = ?,
                        pengarang = ?,
                        penerbit = ?,
                        tahun = ?,
                        isbn = ?,
                        jml_halaman = ?,
                        id_kategori = ?
                    WHERE id_buku = ?'
                );

                $s->bind_param(
                    'sssisiii',
                    $judul,
                    $pengarang,
                    $penerbit,
                    $tahun,
                    $isbn,
                    $hal,
                    $kategori,
                    $id
                );

                $s->execute();

                flash('Data buku berhasil diperbarui.');

            } else {
                // INSERT DATA BUKU
                $s = $conn->prepare(
                    'INSERT INTO buku
                    (judul_buku, pengarang, penerbit, tahun, isbn, tgl_input, jml_halaman, id_kategori)
                    VALUES (?, ?, ?, ?, ?, CURDATE(), ?, ?)'
                );

                $s->bind_param(
                    'sssisii',
                    $judul,
                    $pengarang,
                    $penerbit,
                    $tahun,
                    $isbn,
                    $hal,
                    $kategori
                );

                $s->execute();

                flash('Buku berhasil ditambahkan.');
            }
        }
    });

    header('Location: ' . BASE . 'buku/');
    exit;
}

// AMBIL DATA UNTUK EDIT
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $s = $conn->prepare('SELECT * FROM buku WHERE id_buku = ?');
    $s->bind_param('i', $id);
    $s->execute();

    $edit = $s->get_result()->fetch_assoc();

    if (!$edit) {
        flash('Data buku tidak ditemukan.');
        header('Location: ' . BASE . 'buku/');
        exit;
    }
}

// AMBIL DATA KATEGORI
$kategori = $conn->query('SELECT * FROM kategori_buku ORDER BY nama_kategori')->fetch_all(MYSQLI_ASSOC);

// AMBIL DATA BUKU
$buku = $conn->query(
    'SELECT b.*, k.nama_kategori
     FROM buku b
     JOIN kategori_buku k ON k.id_kategori = b.id_kategori
     ORDER BY b.id_buku DESC'
);

require '../layout/header.php';
?>

<h1 class="page-title">Data Buku</h1>
<p class="page-sub">Kelola koleksi buku perpustakaan.</p>

<!-- FORM TAMBAH / EDIT -->
<div class="panel">
    <h2><?= $edit ? 'Ubah Data Buku' : 'Tambah Buku Baru' ?></h2>

    <?php if (!$kategori): ?>
        <p class="empty">
            Tambahkan <a href="<?= BASE ?>kategori/"><u>kategori buku</u></a> terlebih dahulu sebelum menginput buku.
        </p>
    <?php else: ?>

    <form class="grid" method="post">
        <input type="hidden" name="id_buku" value="<?= $edit ? (int)$edit['id_buku'] : 0 ?>">

        <label>
            Judul Buku
            <input type="text" name="judul_buku" value="<?= e($edit['judul_buku'] ?? '') ?>" required>
        </label>

        <label>
            Pengarang
            <input type="text" name="pengarang" value="<?= e($edit['pengarang'] ?? '') ?>" required>
        </label>

        <label>
            Penerbit
            <input type="text" name="penerbit" value="<?= e($edit['penerbit'] ?? '') ?>" required>
        </label>

        <label>
            Tahun Terbit
            <input type="number" name="tahun" min="1900" max="2100" value="<?= e($edit['tahun'] ?? '') ?>">
        </label>

        <label>
            ISBN
            <input type="text" name="isbn" value="<?= e($edit['isbn'] ?? '') ?>">
        </label>

        <label>
            Jumlah Halaman
            <input type="number" name="jml_halaman" min="1" value="<?= e($edit['jml_halaman'] ?? '') ?>">
        </label>

        <label>
            Kategori
            <select name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= (int)$k['id_kategori'] ?>" <?= (isset($edit['id_kategori']) && $edit['id_kategori'] == $k['id_kategori']) ? 'selected' : '' ?>>
                        <?= e($k['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            &nbsp;
            <button class="btn" type="submit">
                <?= $edit ? 'Simpan Perubahan' : 'Simpan Buku' ?>
            </button>
        </label>
    </form>

    <?php if ($edit): ?>
        <p style="margin-top: 15px;">
            <a href="<?= BASE ?>buku/" class="btn ghost">Batal Edit</a>
        </p>
    <?php endif; ?>

    <?php endif; ?>
</div>

<!-- TABEL DAFTAR BUKU -->
<div class="panel">
    <h2>Daftar Buku</h2>
    <div class="table-wrap">
        <table class="cari">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>ISBN</th>
                    <th>Halaman</th>
                    <th>Kategori</th>
                    <th>Tgl Input</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($buku->num_rows == 0): ?>
                    <tr>
                        <td colspan="10" class="empty">Belum ada data buku.</td>
                    </tr>
                <?php endif; ?>

                <?php $no = 1; ?>
                <?php foreach ($buku as $b): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= e($b['judul_buku']) ?></td>
                        <td><?= e($b['pengarang']) ?></td>
                        <td><?= e($b['penerbit']) ?></td>
                        <td><?= e($b['tahun']) ?></td>
                        <td><?= e($b['isbn']) ?></td>
                        <td><?= e($b['jml_halaman']) ?></td>
                        <td><?= e($b['nama_kategori']) ?></td>
                        <td><?= tgl($b['tgl_input']) ?></td>
                        <td>
                            <div style="display: flex; gap: 6px;">
                                <!-- Tombol Edit -->
                                <a href="<?= BASE ?>buku/?edit=<?= (int)$b['id_buku'] ?>" class="btn">Edit</a>

                                <!-- Tombol Hapus -->
                                <form method="post" data-konfirmasi="Yakin ingin menghapus buku ini?">
                                    <input type="hidden" name="hapus" value="<?= (int)$b['id_buku'] ?>">
                                    <button type="submit" class="btn ghost" style="color: red;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../layout/footer.php'; ?>