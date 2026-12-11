// Sidebar di layar kecil
document.getElementById('burger').addEventListener('click', function () {
  document.getElementById('sidebar').classList.toggle('open');
});

// Pencarian langsung pada tabel di halaman
document.getElementById('cari').addEventListener('input', function () {
  var q = this.value.toLowerCase();
  document.querySelectorAll('table.cari tbody tr').forEach(function (tr) {
    tr.style.display = tr.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
  });
});

// Konfirmasi sebelum hapus
document.querySelectorAll('form[data-konfirmasi]').forEach(function (f) {
  f.addEventListener('submit', function (e) {
    if (!confirm(f.dataset.konfirmasi)) e.preventDefault();
  });
});
