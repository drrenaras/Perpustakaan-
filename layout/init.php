<?php
// Dipanggil paling awal di setiap halaman: koneksi + cek login
require_once __DIR__ . '/../db.php';
if (empty($_SESSION['id_user'])) { header('Location: ' . BASE . 'login.php'); exit; }
