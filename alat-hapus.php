<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header('Location: login.php?pesan=harus-login');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$idAlat = (int) ($_POST['id_alat'] ?? 0);

try {
    // DELETE: hapus data alat
    $stmt = mysqli_prepare($koneksi, 'DELETE FROM alat WHERE id_alat = ?');
    mysqli_stmt_bind_param($stmt, 'i', $idAlat);
    mysqli_stmt_execute($stmt);
    $pesan = mysqli_stmt_affected_rows($stmt) > 0 ? 'alat-hapus' : 'gagal';
} catch (mysqli_sql_exception $e) {
    // alat yang sudah dipakai pada tabel sewa_alat ditolak oleh Foreign Key
    $pesan = 'alat-dipakai';
}

header('Location: dashboard.php?pesan=' . $pesan . '#alat-panel');
exit;
