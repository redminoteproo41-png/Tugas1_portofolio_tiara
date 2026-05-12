<?php
// menu.php — 12 grid, Navbar Bootstrap
// Session sudah distart di index.php
$page = $_GET['page'] ?? 'home';
?>

<!-- MENU — 12 grid, Navbar Bootstrap -->
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <i class="bi bi-person-circle me-2"></i>Tiara
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link <?= (!isset($_GET['page']) || $_GET['page']=='home') ? 'active' : '' ?>"
             href="index.php?page=home">
            <i class="bi bi-house-door me-1"></i>Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='about') ? 'active' : '' ?>"
             href="index.php?page=about">
            <i class="bi bi-person me-1"></i>About Me
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= (isset($_GET['page']) && $_GET['page']=='contact') ? 'active' : '' ?>"
             href="index.php?page=contact">
            <i class="bi bi-envelope me-1"></i>Contact Me
          </a>
        </li>

        <!-- My Studies dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle
             <?= (isset($_GET['page']) && in_array($_GET['page'], ['kelas','jenis_list','jenis_form','jenis_hapus','produk_list','produk_detail','produk_form','produk_hapus','produk_tambah'])) ? 'active' : '' ?>"
             href="#" data-bs-toggle="dropdown">
            <i class="bi bi-book me-1"></i>My Studies
          </a>
          <ul class="dropdown-menu">
            <li>
              <a class="dropdown-item" href="index.php?page=jenis_list">
                <i class="bi bi-layers me-2"></i>Level
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="index.php?page=produk_list">
                <i class="bi bi-mortarboard me-2"></i>Studies
              </a>
            </li>
          </ul>
        </li>

        <!-- Login / User info -->
        <?php if (isset($_SESSION['user'])): ?>
          <li class="nav-item dropdown ms-2">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-fill"></i>
              <span><?= htmlspecialchars($_SESSION['user']['nama']) ?></span>
              <span class="badge-role ms-1"><?= htmlspecialchars($_SESSION['user']['role']) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item text-danger" href="index.php?page=logout">
                  <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
              </li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item ms-2">
            <a class="nav-link btn btn-sm px-3"
               style="background:var(--accent);color:#fff;border-radius:6px;"
               href="index.php?page=login">
              <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
