<?php
// jenis_list.php — Daftar Level (tb_kelas): CRUD List
require_once 'koneksi.php';
?>
<div class="d-flex justify-content-between align-items-center mb-2">
  <div>
    <h2 class="page-title">Level</h2>
    <div class="page-divider"></div>
  </div>
  <?php if (isset($_SESSION['user'])): ?>
  <a href="index.php?page=jenis_form" class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i>Tambah Level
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
$result = $conn->query("SELECT * FROM tb_kelas ORDER BY id ASC");
?>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead>
      <tr>
        <th width="60">No</th>
        <th>Nama Level</th>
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
          <span class="badge" style="background:var(--primary);font-size:0.9rem;">
            <?= htmlspecialchars($row['nama']) ?>
          </span>
        </td>
        <?php if (isset($_SESSION['user'])): ?>
        <td class="text-center">
          <a href="index.php?page=jenis_form&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil"></i>
          </a>
          <a href="index.php?page=jenis_hapus&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger btn-delete-confirm ms-1">
            <i class="bi bi-trash"></i>
          </a>
        </td>
        <?php endif; ?>
      </tr>
      <?php endwhile;
      else: ?>
      <tr>
        <td colspan="3" class="text-center text-muted py-4">
          <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data level.
        </td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
