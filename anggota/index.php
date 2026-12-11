<?php
require '../layout/init.php';
$halaman = 'anggota';

// Proses Aksi Form (Tambah, Ubah, Hapus)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    aksi(function () use ($conn) {
        if (isset($_POST['aksi'])) {
            if ($_POST['aksi'] === 'tambah') {
                $s = $conn->prepare('INSERT INTO anggota (nama, alamat, no_hp, email, tgl_lahir, tgl_daftar) VALUES (?, ?, ?, ?, ?, CURDATE())');
                $s->bind_param('sssss', $_POST['nama'], $_POST['alamat'], $_POST['no_hp'], $_POST['email'], $_POST['tgl_lahir']);
                $s->execute();
                flash('Anggota berhasil disimpan.');
            } elseif ($_POST['aksi'] === 'ubah') {
                $s = $conn->prepare('UPDATE anggota SET nama = ?, alamat = ?, no_hp = ?, email = ?, tgl_lahir = ? WHERE id_anggota = ?');
                $s->bind_param('sssssi', $_POST['nama'], $_POST['alamat'], $_POST['no_hp'], $_POST['email'], $_POST['tgl_lahir'], $_POST['id_anggota']);
                $s->execute();
                flash('Anggota berhasil diubah.');
            } elseif ($_POST['aksi'] === 'hapus') {
                $s = $conn->prepare('DELETE FROM anggota WHERE id_anggota = ?');
                $s->bind_param('i', $_POST['id_anggota']);
                $s->execute();
                flash('Anggota berhasil dihapus.');
            }
        }
    });
}

// Ambil data untuk mode edit jika parameter ?edit=id ada
$edit_data = null;
if (isset($_GET['edit'])) {
    $s = $conn->prepare('SELECT * FROM anggota WHERE id_anggota = ?');
    $s->bind_param('i', $_GET['edit']);
    $s->execute();
    $edit_data = $s->get_result()->fetch_assoc();
}

$data = $conn->query('SELECT * FROM anggota ORDER BY id_anggota DESC');
require '../layout/header.php';
?>

<h1 class="page-title">Data Anggota</h1>
<p class="page-sub">Daftar anggota yang terdaftar.</p>

<!-- Form Tambah / Ubah -->
<div class="panel">
    <h3><?= $edit_data ? 'Ubah Data Anggota' : 'Tambah Anggota Baru' ?></h3>
    <form class="grid" method="post">
        <input type="hidden" name="aksi" value="<?= $edit_data ? 'ubah' : 'tambah' ?>">
        <?php if ($edit_data): ?>
            <input type="hidden" name="id_anggota" value="<?= $edit_data['id_anggota'] ?>">
        <?php endif; ?>

        <label>Nama
            <input name="nama" value="<?= e($edit_data['nama'] ?? '') ?>" required>
        </label>
        <label>No. HP
            <input name="no_hp" value="<?= e($edit_data['no_hp'] ?? '') ?>">
        </label>
        <label>Email
            <input name="email" type="email" value="<?= e($edit_data['email'] ?? '') ?>">
        </label>
        <label>Tanggal lahir
            <input name="tgl_lahir" type="date" value="<?= e($edit_data['tgl_lahir'] ?? '') ?>" required>
        </label>
        <label>Alamat
            <input name="alamat" value="<?= e($edit_data['alamat'] ?? '') ?>">
        </label>
        <label>&nbsp;
            <div>
                <button class="btn" type="submit"><?= $edit_data ? 'Simpan Perubahan' : 'Simpan Anggota' ?></button>
                <?php if ($edit_data): ?>
                    <a href="anggota.php" class="btn ghost" style="margin-left: 5px; text-decoration: none; display: inline-block; text-align: center;">Batal</a>
                <?php endif; ?>
            </div>
        </label>
    </form>
</div>

<!-- Tabel Data -->
<div class="panel">
    <div class="table-wrap">
        <table class="cari">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Tgl Lahir</th>
                    <th>Tgl Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($data->num_rows == 0): ?>
                    <tr><td colspan="7" class="empty">Belum ada anggota.</td></tr>
                <?php endif; ?>
                <?php foreach ($data as $a): ?>
                    <tr>
                        <td><?= e($a['nama']) ?></td>
                        <td><?= e($a['no_hp']) ?></td>
                        <td><?= e($a['email']) ?></td>
                        <td><?= e($a['alamat']) ?></td>
                        <td><?= tgl($a['tgl_lahir']) ?></td>
                        <td><?= tgl($a['tgl_daftar']) ?></td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <!-- Tombol Edit -->
                                <a href="?edit=<?= $a['id_anggota'] ?>" class="btn ghost">Ubah</a>
                                
                                <!-- Tombol Hapus -->
                                <form method="post" data-konfirmasi="Hapus anggota ini?" style="display:inline;">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id_anggota" value="<?= $a['id_anggota'] ?>">
                                    <button class="btn ghost" style="color: red;">Hapus</button>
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