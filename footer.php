<?php
// footer.php — 12 grid, Alerts Bootstrap
?>

<!-- FOOTER — 12 grid, Alerts Bootstrap -->
<?php if (isset($_SESSION['flash'])): ?>
<div class="container mt-3">
  <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
    <i class="bi bi-<?= $_SESSION['flash']['type']=='success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
    <?= htmlspecialchars($_SESSION['flash']['msg']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
</div>
<?php unset($_SESSION['flash']); endif; ?>

<footer>
  <div class="container">
    <div class="alert-tiara d-inline-block px-4 py-2 rounded-pill mb-3">
      <i class="bi bi-stars me-2"></i>
      Terus belajar, terus berkembang!
    </div>
    <p class="mb-1">
      &copy; <?= date('Y') ?> &mdash; Portofolio <span>Tiara</span>. All rights reserved.
    </p>
    <p class="small opacity-75 mb-0">
      Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> menggunakan Bootstrap 5 &amp; PHP
    </p>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="JS/scrip.js"></script>
</body>
</html>
