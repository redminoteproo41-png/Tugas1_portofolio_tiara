<?php
// produk_list.php — Daftar Studies (tb_input) CRUD List
require_once 'koneksi.php';
?>
<div class="d-flex justify-content-between align-items-center mb-2">
  <div>
    <h2 class="page-title">Studies</h2>
    <div class="page-divider"></div>
  </div>
  <?php if (isset($_SESSION['user'])): ?>
  <a href="index.php?page=produk_tambah" class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i>Tambah Studies
  </a>
  <?php endif; ?>
</div>

<?php if (!isset($_SESSION['user'])): ?>
<div class="alert alert-warning d-flex align-items-center gap-2">
  <i class="bi bi-lock-fill"></i>
  Anda harus <a href="index.php?page=login" class="fw-bold ms-1">login</a> untuk mengelola data.
</div>
<?php endif; ?>

<?php
$sql = "SELECT ti.*, tk.nama AS nama_level
        FROM tb_input ti
        LEFT JOIN tb_kelas tk ON ti.idlevel = tk.id
        ORDER BY ti.id ASC";
$result = $conn->query($sql);
?>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead>
      <tr>
        <th width="50">No</th>
        <th>Foto</th>
        <th>Nama Sekolah</th>
        <th>Level</th>
        <th>Tahun Lulus</th>
        <th>Keterangan</th>
        <?php if (isset($_SESSION['user'])): ?>
        <th width="160" class="text-center">Aksi</th>
        <?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0):
        $no = 1;
        while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td>
          <?php if (!empty($row['foto_sekolah']) && file_exists('img/' . $row['foto_sekolah'])): ?>
            <img src="img/<?= htmlspecialchars($row['foto_sekolah']) ?>" class="foto-thumb" alt="foto">
          <?php else: ?>
            <div class="foto-thumb d-flex align-items-center justify-content-center bg-light">
              <i class="bi bi-building text-muted"></i>
            </div>
          <?php endif; ?>
        </td>
        <td class="fw-500"><?= htmlspecialchars($row['nama']) ?></td>
        <td>
          <span class="badge" style="background:var(--primary);">
            <?= htmlspecialchars($row['nama_level'] ?? '-') ?>
          </span>
        </td>
        <td><?= $row['tahun_lulus'] ?? '-' ?></td>
        <td class="text-muted small"><?= htmlspecialchars($row['keterangan'] ?? '') ?></td>
        <?php if (isset($_SESSION['user'])): ?>
        <td class="text-center">
          <a href="index.php?page=produk_detail&id=<?= $row['id'] ?>" class="btn btn-sm btn-info text-white">
            <i class="bi bi-eye"></i>
          </a>
          <a href="index.php?page=produk_form&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning ms-1">
            <i class="bi bi-pencil"></i>
          </a>
          <a href="index.php?page=produk_hapus&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger ms-1 btn-delete-confirm">
            <i class="bi bi-trash"></i>
          </a>
        </td>
        <?php endif; ?>
      </tr>
      <?php endwhile;
      else: ?>
      <tr>
        <td colspan="7" class="text-center text-muted py-4">
          <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data studies.
        </td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
