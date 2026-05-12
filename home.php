<?php
// home.php — Profile Tiara Ersya Aulia
require_once 'koneksi.php';

$totalStudies = 0;
$res = $conn->query("SELECT COUNT(*) as total FROM tb_input");
if ($res) $totalStudies = $res->fetch_assoc()['total'];

$studies = $conn->query("SELECT ti.*, tk.nama AS nama_level FROM tb_input ti LEFT JOIN tb_kelas tk ON ti.idlevel = tk.id ORDER BY ti.tahun_lulus ASC LIMIT 3");
?>

<h2 class="page-title">Home</h2>
<div class="page-divider"></div>

<!-- Card Horizontal Bootstrap -->
<div class="card card-horizontal mb-4">
  <img src="img/foto_tiara.jpg" alt="Foto Tiara">
  <div class="card-body d-flex flex-column justify-content-center p-4">
    <h3 class="card-title" style="font-family:var(--font-head);color:var(--primary);">Tiara Ersya Aulia</h3>
    <p class="text-muted small mb-2">
      <i class="bi bi-geo-alt me-1"></i>Bogor, Indonesia &nbsp;|&nbsp;
      <i class="bi bi-mortarboard me-1"></i>Sistem Informasi — STT Nurul Fikri &nbsp;|&nbsp;
      <i class="bi bi-journal-bookmark me-1"></i>Semester 2
    </p>
    <p class="card-text mb-3">
      Saya adalah seorang mahasiswa Sistem Informasi di STT Terpadu Nurul Fikri yang antusias dalam
      dunia teknologi, desain web, dan pengembangan aplikasi. Saya percaya bahwa belajar adalah perjalanan tanpa henti.
    </p>
    <div class="d-flex flex-wrap gap-2">
      <span class="badge bg-primary"><i class="bi bi-code-slash me-1"></i>PHP</span>
      <span class="badge" style="background:var(--accent);"><i class="bi bi-database me-1"></i>MySQL</span>
      <span class="badge bg-secondary"><i class="bi bi-filetype-html me-1"></i>HTML</span>
      <span class="badge bg-info text-white"><i class="bi bi-filetype-css me-1"></i>CSS</span>
      <span class="badge bg-success"><i class="bi bi-bootstrap me-1"></i>Bootstrap</span>
      <span class="badge bg-warning text-dark"><i class="bi bi-filetype-js me-1"></i>JS</span>
    </div>
  </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="card p-3 text-center h-100">
      <div style="font-size:1.8rem;font-weight:700;color:var(--primary);">5+</div>
      <div class="small text-muted">Education</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card p-3 text-center h-100">
      <div style="font-size:1.8rem;font-weight:700;color:var(--primary);"><?= $totalStudies ?>+</div>
      <div class="small text-muted">Studies</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card p-3 text-center h-100">
      <div style="font-size:1.8rem;font-weight:700;color:var(--primary);">1</div>
      <div class="small text-muted">Awards</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card p-3 text-center h-100">
      <div style="font-size:1.8rem;font-weight:700;color:var(--primary);">100%</div>
      <div class="small text-muted">Passion</div>
    </div>
  </div>
</div>

<!-- Info Cards -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card p-3 text-center h-100">
      <i class="bi bi-trophy fs-2 mb-2" style="color:var(--accent);"></i>
      <h6 class="fw-bold">Prestasi</h6>
      <p class="small text-muted mb-0">🥉 Juara 3 Lomba Paskibra Se-Jabodetabek</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 text-center h-100">
      <i class="bi bi-building fs-2 mb-2" style="color:var(--primary);"></i>
      <h6 class="fw-bold">Kampus</h6>
      <p class="small text-muted mb-0">STT Terpadu Nurul Fikri<br>Sistem Informasi</p>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 text-center h-100">
      <i class="bi bi-star fs-2 mb-2" style="color:#f59e0b;"></i>
      <h6 class="fw-bold">Skill</h6>
      <p class="small text-muted mb-0">PHP, MySQL, HTML, CSS, Bootstrap, JS</p>
    </div>
  </div>
</div>

<!-- Riwayat Pendidikan -->
<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold mb-0" style="color:var(--primary);">
      <i class="bi bi-mortarboard me-2"></i>Riwayat Pendidikan
    </h6>
    <a href="index.php?page=produk_list" class="btn btn-sm btn-primary">Lihat Semua</a>
  </div>

  <?php if ($studies && $studies->num_rows > 0):
    while ($row = $studies->fetch_assoc()): ?>
  <div class="d-flex align-items-center gap-3 p-3 rounded mb-2" style="background:var(--light);border:1px solid var(--border);">
    <div style="width:40px;height:40px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
      <i class="bi bi-mortarboard-fill text-white"></i>
    </div>
    <div class="flex-grow-1">
      <div class="fw-bold small" style="color:var(--primary);"><?= htmlspecialchars($row['nama']) ?></div>
      <div class="small text-muted"><?= htmlspecialchars($row['keterangan'] ?? '') ?></div>
    </div>
    <div class="text-end">
      <span class="badge" style="background:var(--primary);"><?= htmlspecialchars($row['nama_level'] ?? '') ?></span>
      <div class="small text-muted mt-1"><?= $row['tahun_lulus'] ?? '-' ?></div>
    </div>
  </div>
  <?php endwhile;
  else: ?>
  <div class="text-center text-muted py-3">
    <i class="bi bi-inbox fs-4 d-block mb-2"></i>
    Belum ada data pendidikan.
    <?php if (isset($_SESSION['user'])): ?>
    <a href="index.php?page=produk_tambah" class="btn btn-sm btn-primary mt-2">
      <i class="bi bi-plus me-1"></i>Tambah Sekarang
    </a>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <div class="mt-3 p-3 rounded text-center" style="background:var(--primary);color:#fff;border-radius:10px;">
    <i class="bi bi-quote fs-4" style="color:var(--accent);"></i>
    <p class="mb-0 small fst-italic">"Learning is a lifelong journey, not a destination."</p>
  </div>
</div>