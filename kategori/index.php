<?php
require '../layout/init.php';

$halaman = 'kategori';
$edit = null;

// PROSES TAMBAH, UBAH, DAN HAPUS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    aksi(function () use ($conn) {

        // HAPUS KATEGORI
        if (isset($_POST['hapus'])) {
            $id = (int) $_POST['hapus'];

            $s = $conn->prepare('DELETE FROM kategori_buku WHERE id_kategori = ?');
            $s->bind_param('i', $id);
            $s->execute();

            flash('Kategori berhasil dihapus.');
        } 
        // TAMBAH DAN UBAH KATEGORI
        else {
            $id = (int) ($_POST['id_kategori'] ?? 0);
            $nama = trim($_POST['nama_kategori'] ?? '');
            $keterangan = trim($_POST['keterangan'] ?? '');

            if ($nama === '') {
                throw new Exception('Nama kategori wajib diisi.');
            }

            if ($id > 0) {
                // UPDATE KATEGORI
                $s = $conn->prepare('UPDATE kategori_buku SET nama_kategori = ?, keterangan = ? WHERE id_kategori = ?');
                $s->bind_param('ssi', $nama, $keterangan, $id);
                $s->execute();

                flash('Kategori berhasil diperbarui.');
            } else {
                // INSERT KATEGORI
                $s = $conn->prepare('INSERT INTO kategori_buku (nama_kategori, keterangan) VALUES (?, ?)');
                $s->bind_param('ss', $nama, $keterangan);
                $s->execute();

                flash('Kategori berhasil ditambahkan.');
            }
        }
    });

    header('Location: ' . BASE . 'kategori/');
    exit;
}

// AMBIL DATA UNTUK EDIT
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $s = $conn->prepare('SELECT * FROM kategori_buku WHERE id_kategori = ?');
    $s->bind_param('i', $id);
    $s->execute();

    $edit = $s->get_result()->fetch_assoc();

    if (!$edit) {
        flash('Kategori tidak ditemukan.');
        header('Location: ' . BASE . 'kategori/');
        exit;
    }
}

$data = $conn->query('SELECT * FROM kategori_buku ORDER BY nama_kategori');
require '../layout/header.php';
?>

<h1 class="page-title">Kategori Buku</h1>
<p class="page-sub">Kelompokkan buku berdasarkan kategori.</p>

<!-- FORM TAMBAH / EDIT -->
<div class="panel">
    <h2><?= $edit ? 'Ubah Kategori Buku' : 'Tambah Kategori Baru' ?></h2>
    <form class="grid" method="post">
        <input type="hidden" name="id_kategori" value="<?= $edit ? (int)$edit['id_kategori'] : 0 ?>">

        <label>
            Nama Kategori
            <input type="text" name="nama_kategori" value="<?= e($edit['nama_kategori'] ?? '') ?>" required>
        </label>

        <label>
            Keterangan
            <input type="text" name="keterangan" value="<?= e($edit['keterangan'] ?? '') ?>">
        </label>

        <label>
            &nbsp;
            <button class="btn" type="submit">
                <?= $edit ? 'Simpan Perubahan' : 'Simpan Kategori' ?>
            </button>
        </label>
    </form>

    <?php if ($edit): ?>
        <p style="margin-top: 15px;">
            <a href="<?= BASE ?>kategori/" class="btn ghost">Batal Edit</a>
        </p>
    <?php endif; ?>
</div>

<!-- TABEL DATA KATEGORI -->
<div class="panel">
    <h2>Daftar Kategori</h2>
    <div class="table-wrap">
        <table class="cari">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($data->num_rows == 0): ?>
                    <tr><td colspan="4" class="empty">Belum ada kategori.</td></tr>
                <?php endif; ?>

                <?php $no = 1; ?>
                <?php foreach ($data as $k): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= e($k['nama_kategori']) ?></td>
                        <td><?= e($k['keterangan']) ?></td>
                        <td>
                            <div style="display: flex; gap: 6px;">
                                <!-- Tombol Edit -->
                                <a href="<?= BASE ?>kategori/?edit=<?= (int)$k['id_kategori'] ?>" class="btn">Edit</a>

                                <!-- Tombol Hapus -->
                                <form method="post" data-konfirmasi="Hapus kategori ini?">
                                    <input type="hidden" name="hapus" value="<?= (int)$k['id_kategori'] ?>">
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