<?php
session_start();
include 'koneksi.php';
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

// hanya pengguna yang sudah login yang boleh mencetak laporan
if (!isset($_SESSION['id_pengguna'])) {
    header('Location: login.php?pesan=harus-login');
    exit;
}

$idPengguna = (int) $_SESSION['id_pengguna'];
$labelStatus = ['proses' => 'Diproses', 'tunggu' => 'Menunggu Konfirmasi', 'selesai' => 'Selesai'];

// READ: data pesanan milik pengguna yang sedang login
$sql = 'SELECT l.nama_layanan, l.satuan, p.jumlah, p.tanggal_pesan, p.total_bayar, p.status
        FROM pesanan p
        JOIN layanan l ON l.id_layanan = p.id_layanan
        WHERE p.id_pengguna = ?
        ORDER BY p.tanggal_pesan DESC, p.id_pesanan DESC';
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'i', $idPengguna);
mysqli_stmt_execute($stmt);
$pesanan = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// susun isi tabel
$baris = '';
$total = 0;
foreach ($pesanan as $i => $p) {
    $total += $p['total_bayar'];
    $baris .= '<tr>'
        . '<td class="tengah">' . ($i + 1) . '</td>'
        . '<td>' . htmlspecialchars($p['nama_layanan']) . '</td>'
        . '<td class="tengah">' . ($p['jumlah'] + 0) . ' ' . $p['satuan'] . '</td>'
        . '<td class="tengah">' . date('d-m-Y', strtotime($p['tanggal_pesan'])) . '</td>'
        . '<td class="kanan">Rp' . number_format($p['total_bayar'], 0, ',', '.') . '</td>'
        . '<td class="tengah">' . $labelStatus[$p['status']] . '</td>'
        . '</tr>';
}
if ($baris === '') {
    $baris = '<tr><td colspan="6" class="tengah">Belum ada data pesanan.</td></tr>';
}

// isi dokumen PDF (HTML + CSS sederhana)
$html = '
<html>
<head>
<style>
  body   { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1C2B2B; }
  h1     { font-size: 20px; margin: 0; color: #1F5F63; }
  .info  { margin: 4px 0 18px 0; color: #5D7370; }
  table  { width: 100%; border-collapse: collapse; }
  th     { background: #1F5F63; color: #ffffff; padding: 8px; border: 1px solid #1F5F63; }
  td     { padding: 7px 8px; border: 1px solid #D8E6E4; }
  .tengah { text-align: center; }
  .kanan  { text-align: right; }
  .total  { font-weight: bold; background: #EAF5F4; }
</style>
</head>
<body>
  <h1>LaundryEase - Laporan Data Pesanan</h1>
  <div class="info">
    Pelanggan : ' . htmlspecialchars($_SESSION['nama']) . '<br>
    Tanggal cetak : ' . date('d-m-Y H:i') . '
  </div>
  <table>
    <tr><th>No</th><th>Layanan</th><th>Jumlah</th><th>Tanggal</th><th>Total</th><th>Status</th></tr>
    ' . $baris . '
    <tr class="total"><td colspan="4" class="kanan">Total Keseluruhan</td><td class="kanan">Rp' . number_format($total, 0, ',', '.') . '</td><td></td></tr>
  </table>
</body>
</html>';

// membuat PDF dengan dompdf
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Attachment false = PDF dibuka di browser (ubah ke true agar langsung diunduh)
$dompdf->stream('laporan-pesanan.pdf', ['Attachment' => false]);
