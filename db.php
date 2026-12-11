<?php
// Koneksi database + fungsi bantu
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

define('BASE', '/perpustakaan/');   // sesuaikan dengan nama folder di htdocs
define('TARIF_DENDA', 1000);        // denda per hari

try {
    $conn = new mysqli('localhost', 'root', '', 'db_perpustakaan');
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $x) {
    die('Koneksi database gagal. Pastikan MySQL menyala dan db_perpustakaan sudah dibuat.');
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function flash($pesan, $tipe = 'ok') { $_SESSION['flash'] = [$pesan, $tipe]; }
function kembali() { header('Location: ' . $_SERVER['REQUEST_URI']); exit; }
function aksi(callable $f) {
    try { $f(); }
    catch (mysqli_sql_exception $x) { flash('Gagal: data masih dipakai tabel lain atau isian tidak valid.', 'err'); }
    kembali();
}
function tgl($s) { return $s ? date('d-m-Y', strtotime($s)) : '-'; }
function rupiah($n) { return 'Rp' . number_format($n, 0, ',', '.'); }
