<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'koneksi.php';

$page = $_GET['page'] ?? 'home';

if ($page === 'logout') {
    session_destroy();
    header('Location: index.php?page=home');
    exit;
}

if ($page === 'login') {
    include 'login.php';
    exit;
}

$allowedPages = [
    'home', 'about', 'contact',
    'jenis_list', 'jenis_form', 'jenis_hapus',
    'produk_list', 'produk_detail', 'produk_form', 'produk_hapus', 'produk_tambah',
    'sekolah_list',
];

if (!in_array($page, $allowedPages)) {
    $page = 'home';
}

$authRequired = ['jenis_form','jenis_hapus','produk_form','produk_hapus','produk_tambah'];
if (in_array($page, $authRequired) && !isset($_SESSION['user'])) {
    $_SESSION['flash'] = ['type'=>'warning','msg'=>'Silakan login terlebih dahulu!'];
    header('Location: index.php?page=login');
    exit;
}
?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="container main-wrapper">
  <div class="row g-4">

    <div class="col-lg-3 col-md-4">
      <?php include 'sidebar.php'; ?>
    </div>

    <div class="col-lg-9 col-md-8">
      <div class="content-area">
        <?php if (isset($_SESSION['flash'])): 
          $flash = $_SESSION['flash'];
          unset($_SESSION['flash']);
        ?>
        <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show mb-3" role="alert">
          <i class="bi bi-<?= $flash['type']==='success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
          <?= htmlspecialchars($flash['msg']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php
        $file = $page . '.php';
        if (file_exists($file)) {
            include $file;
        } else {
            echo '<div class="text-center py-5 text-muted">
                    <i class="bi bi-file-earmark-x fs-1 d-block mb-3"></i>
                    <h5>Halaman tidak ditemukan</h5>
                    <a href="index.php?page=home" class="btn btn-primary mt-2">Kembali ke Home</a>
                  </div>';
        }
        ?>
      </div>
    </div>

  </div>
</div>

<?php include 'footer.php'; ?>