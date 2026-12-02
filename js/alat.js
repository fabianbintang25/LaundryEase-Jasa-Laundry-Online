/* =========================================================
   LaundryEase Dashboard - modal Tambah dan Edit Alat
   Data dikirim ke alat-proses.php (PHP + MySQL).
   Fungsi openModal() berasal dari dashboard.js.
   ========================================================= */

// Tombol "+ Tambah Alat": kosongkan form lalu buka modal
document.getElementById('btnAddAlat').addEventListener('click', function () {
  document.getElementById('alatForm').reset();
  document.getElementById('alatId').value = '';
  document.getElementById('alatModalTitle').textContent = 'Tambah Alat';
  openModal('alatModal');
});

// Tombol "Edit": isi form memakai atribut data-* yang dicetak oleh PHP pada tombol
document.querySelectorAll('.btn-edit-alat').forEach(function (tombol) {
  tombol.addEventListener('click', function () {
    document.getElementById('alatId').value = tombol.dataset.id;
    document.getElementById('alatNama').value = tombol.dataset.nama;
    document.getElementById('alatStok').value = tombol.dataset.stok;
    document.getElementById('alatHarga').value = tombol.dataset.harga;
    document.getElementById('alatStatus').value = tombol.dataset.status;
    document.getElementById('alatModalTitle').textContent = 'Edit Alat';
    openModal('alatModal');
  });
});
