<?php
require '../layout/init.php';

$halaman = 'user';
$edit = null;

// PROSES TAMBAH, UBAH, DAN HAPUS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    aksi(function () use ($conn) {

        // HAPUS PENGGUNA
        if (isset($_POST['hapus'])) {
            $id = (int) $_POST['hapus'];

            if ($id === (int) $_SESSION['id_user']) {
                throw new Exception('Akun yang sedang dipakai login tidak bisa dihapus.');
            }

            $s = $conn->prepare('DELETE FROM user WHERE id_user = ?');
            $s->bind_param('i', $id);
            $s->execute();

            flash('Pengguna berhasil dihapus.');
        } 
        // TAMBAH DAN UBAH PENGGUNA
        else {
            $id = (int) ($_POST['id_user'] ?? 0);
            $nama = trim($_POST['nama_user'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($nama === '') {
                throw new Exception('Nama user wajib diisi.');
            }

            if ($id > 0) {
                // UPDATE PENGGUNA
                if ($password !== '') {
                    // Jika password diisi, update beserta passwordnya (di-hash)
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $s = $conn->prepare('UPDATE user SET nama_user = ?, password = ? WHERE id_user = ?');
                    $s->bind_param('ssi', $nama, $hash, $id);
                } else {
                    // Jika password kosong, hanya update namanya saja
                    $s = $conn->prepare('UPDATE user SET nama_user = ? WHERE id_user = ?');
                    $s->bind_param('si', $nama, $id);
                }
                $s->execute();

                flash('Pengguna berhasil diperbarui.');
            } else {
                // INSERT PENGGUNA BARU
                if ($password === '') {
                    throw new Exception('Password wajib diisi untuk pengguna baru.');
                }

                $hash = password_hash($password, PASSWORD_DEFAULT);
                $s = $conn->prepare('INSERT INTO user (nama_user, password) VALUES (?, ?)');
                $s->bind_param('ss', $nama, $hash);
                $s->execute();

                flash('Pengguna berhasil ditambahkan.');
            }
        }
    });

    header('Location: ' . BASE . 'user/');
    exit;
}

// AMBIL DATA UNTUK EDIT
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $s = $conn->prepare('SELECT id_user, nama_user FROM user WHERE id_user = ?');
    $s->bind_param('i', $id);
    $s->execute();

    $edit = $s->get_result()->fetch_assoc();

    if (!$edit) {
        flash('Pengguna tidak ditemukan.');
        header('Location: ' . BASE . 'user/');
        exit;
    }
}

$data = $conn->query('SELECT id_user, nama_user FROM user ORDER BY nama_user');
require '../layout/header.php';
?>

<h1 class="page-title">Pengguna Sistem</h1>
<p class="page-sub">Akun petugas yang dapat masuk ke aplikasi.</p>

<!-- FORM TAMBAH / EDIT -->
<div class="panel">
    <h2><?= $edit ? 'Ubah Data Pengguna' : 'Tambah Pengguna Baru' ?></h2>
    <form class="grid" method="post">
        <input type="hidden" name="id_user" value="<?= $edit ? (int)$edit['id_user'] : 0 ?>">

        <label>
            Nama User
            <input type="text" name="nama_user" value="<?= e($edit['nama_user'] ?? '') ?>" required>
        </label>

        <label>
            Password <?= $edit ? '<small style="color:gray; font-weight:normal;">(Kosongkan jika tidak ingin mengubah password)</small>' : '' ?>
            <input type="password" name="password" <?= $edit ? '' : 'required' ?>>
        </label>

        <label>
            &nbsp;
            <button class="btn" type="submit">
                <?= $edit ? 'Simpan Perubahan' : 'Simpan Pengguna' ?>
            </button>
        </label>
    </form>

    <?php if ($edit): ?>
        <p style="margin-top: 15px;">
            <a href="<?= BASE ?>user/" class="btn ghost">Batal Edit</a>
        </p>
    <?php endif; ?>
</div>

<!-- TABEL DAFTAR PENGGUNA -->
<div class="panel">
    <h2>Daftar Pengguna</h2>
    <div class="table-wrap">
        <table class="cari">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama User</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($data->num_rows == 0): ?>
                    <tr><td colspan="3" class="empty">Belum ada pengguna.</td></tr>
                <?php endif; ?>

                <?php $no = 1; ?>
                <?php foreach ($data as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= e($u['nama_user']) ?></td>
                        <td>
                            <div style="display: flex; gap: 6px;">
                                <!-- Tombol Edit -->
                                <a href="<?= BASE ?>user/?edit=<?= (int)$u['id_user'] ?>" class="btn">Edit</a>

                                <!-- Tombol Hapus -->
                                <form method="post" data-konfirmasi="Hapus pengguna ini?">
                                    <input type="hidden" name="hapus" value="<?= (int)$u['id_user'] ?>">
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