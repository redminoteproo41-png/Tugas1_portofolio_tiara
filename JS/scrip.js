// ============================================================
// scrip.js — Portofolio Tiara
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

  // ── Active nav link highlight ────────────────────────────
  const currentPage = window.location.search;
  document.querySelectorAll('.nav-link').forEach(link => {
    if (link.getAttribute('href') && link.getAttribute('href').includes(currentPage.replace('?page=', ''))) {
      link.classList.add('active');
    }
  });

  // ── Auto-dismiss alerts ──────────────────────────────────
  setTimeout(() => {
    document.querySelectorAll('.alert-dismissible').forEach(alert => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      if (bsAlert) bsAlert.close();
    });
  }, 3500);

  // ── Confirm delete ───────────────────────────────────────
  document.querySelectorAll('.btn-delete-confirm').forEach(btn => {
    btn.addEventListener('click', function (e) {
      if (!confirm('Yakin ingin menghapus data ini?')) {
        e.preventDefault();
      }
    });
  });

  // ── Image preview on file input ──────────────────────────
  const fileInput = document.getElementById('foto_sekolah');
  const preview   = document.getElementById('foto-preview');
  if (fileInput && preview) {
    fileInput.addEventListener('change', function () {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.classList.remove('d-none'); };
        reader.readAsDataURL(file);
      }
    });
  }

  // ── Sidebar active state ─────────────────────────────────
  const params  = new URLSearchParams(window.location.search);
  const page    = params.get('page') || 'home';
  document.querySelectorAll('.sidebar .list-group-item').forEach(item => {
    if (item.getAttribute('href') && item.getAttribute('href').includes('page=' + page)) {
      item.classList.add('active');
    }
  });

});
