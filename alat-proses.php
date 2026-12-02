<?php
session_start();
include 'koneksi.php';

// hanya pengguna yang sudah login yang boleh mengelola alat
if (!isset($_SESSION['id_pengguna'])) {
    header('Location: login.php?pesan=harus-login');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$idAlat  = (int) ($_POST['id_alat'] ?? 0);      // 0 = alat baru, lebih dari 0 = ubah
$nama    = trim($_POST['nama_alat'] ?? '');
$stok    = (int) ($_POST['stok'] ?? -1);
$harga   = (int) ($_POST['harga_sewa'] ?? -1);
$status  = $_POST['status'] ?? '';

// validasi isian
if ($nama === '' || $stok < 0 || $harga < 0 || !in_array($status, ['tersedia', 'disewa'])) {
    header('Location: dashboard.php?pesan=kosong#alat-panel');
    exit;
}

if ($idAlat > 0) {
    // UPDATE: ubah data alat
    $stmt = mysqli_prepare($koneksi, 'UPDATE alat SET nama_alat = ?, stok = ?, harga_sewa = ?, status = ? WHERE id_alat = ?');
    mysqli_stmt_bind_param($stmt, 'siisi', $nama, $stok, $harga, $status, $idAlat);
    $hasil = 'alat-ubah';
} else {
    // CREATE: tambah alat baru
    $stmt = mysqli_prepare($koneksi, 'INSERT INTO alat (nama_alat, stok, harga_sewa, status) VALUES (?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'siis', $nama, $stok, $harga, $status);
    $hasil = 'alat-tambah';
}

header('Location: dashboard.php?pesan=' . (mysqli_stmt_execute($stmt) ? $hasil : 'gagal') . '#alat-panel');
exit;
