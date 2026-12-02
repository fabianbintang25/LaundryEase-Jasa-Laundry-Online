/* =========================================================
   LaundryEase Dashboard - fungsi bantu modal
   Data pesanan dan alat sekarang diproses oleh PHP + MySQL.
   ========================================================= */

function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

// tombol "Batal" menutup modal
document.querySelectorAll('[data-close]').forEach(btn => {
  btn.addEventListener('click', () => closeModal(btn.dataset.close));
});

// klik di luar kotak modal juga menutup modal
document.querySelectorAll('.modal-backdrop').forEach(bg => {
  bg.addEventListener('click', e => { if (e.target === bg) bg.classList.remove('open'); });
});
