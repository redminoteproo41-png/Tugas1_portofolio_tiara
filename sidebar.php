<?php
// sidebar.php — 3 grid, List Group Bootstrap
$page = $_GET['page'] ?? 'home';
?>

<!-- SIDEBAR — 3 grid, List Group Bootstrap -->
<aside class="sidebar">
  <h5><i class="bi bi-grid me-1"></i>Navigasi</h5>
  <div class="list-group list-group-flush">
    <a href="index.php?page=home"
       class="list-group-item list-group-item-action <?= $page=='home'?'active':'' ?>">
      <i class="bi bi-house-door me-2"></i>Home
    </a>
    <a href="index.php?page=about"
       class="list-group-item list-group-item-action <?= $page=='about'?'active':'' ?>">
      <i class="bi bi-person me-2"></i>About Me
    </a>
    <a href="index.php?page=contact"
       class="list-group-item list-group-item-action <?= $page=='contact'?'active':'' ?>">
      <i class="bi bi-envelope me-2"></i>Contact Me
    </a>
  </div>

  <h5 class="mt-4"><i class="bi bi-book me-1"></i>My Studies</h5>
  <div class="list-group list-group-flush">
    <a href="index.php?page=jenis_list"
       class="list-group-item list-group-item-action <?= in_array($page,['jenis_list','jenis_form','jenis_hapus'])?'active':'' ?>">
      <i class="bi bi-layers me-2"></i>Level
    </a>
    <a href="index.php?page=produk_list"
       class="list-group-item list-group-item-action <?= in_array($page,['produk_list','produk_detail','produk_form','produk_hapus','produk_tambah'])?'active':'' ?>">
      <i class="bi bi-mortarboard me-2"></i>Studies
    </a>
  </div>

  <?php if (isset($_SESSION['user'])): ?>
  <div class="mt-4 p-3 rounded" style="background:var(--light);border:1px solid var(--border);">
    <div class="d-flex align-items-center gap-2 mb-1">
      <i class="bi bi-person-circle text-primary fs-5"></i>
      <strong class="small"><?= htmlspecialchars($_SESSION['user']['nama']) ?></strong>
    </div>
    <span class="badge-role"><?= htmlspecialchars($_SESSION['user']['role']) ?></span>
    <a href="index.php?page=logout" class="btn btn-sm btn-outline-danger w-100 mt-2">
      <i class="bi bi-box-arrow-right me-1"></i>Logout
    </a>
  </div>
  <?php endif; ?>
</aside>
