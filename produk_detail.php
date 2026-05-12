<?php
// produk_detail.php — Detail Studies
require_once 'koneksi.php';

$id = intval($_GET['id'] ?? 0);
$data = null;

if ($id > 0) {
    $stmt = $conn->prepare(
        "SELECT ti.*, tk.nama AS nama_level
         FROM tb_input ti
         LEFT JOIN tb_kelas tk ON ti.idlevel = tk.id
         WHERE ti.id = ?"
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if (!$data) {
    echo '<div class="alert alert-danger">Data tidak ditemukan!</div>';
    return;
}
?>
<div class="d-flex align-items-center gap-2 mb-2">
  <a href="index.php?page=produk_list" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left"></i>
  </a>
  <div>
    <h2 class="page-title">Detail Studies</h2>
    <div class="page-divider"></div>
  </div>
</div>

<div class="row g-4">
  <div class="col-md-4 text-center">
    <?php if (!empty($data['foto_sekolah']) && file_exists('img/' . $data['foto_sekolah'])): ?>
      <img src="img/<?= htmlspecialchars($data['foto_sekolah']) ?>"
           class="img-fluid rounded shadow" style="max-height:260px;object-fit:cover;" alt="Foto Sekolah">
    <?php else: ?>
      <div class="d-flex align-items-center justify-content-center rounded"
           style="height:200px;background:var(--light);border:2px dashed var(--border);">
        <div class="text-center text-muted">
          <i class="bi bi-building fs-1 d-block mb-2"></i>
          <span class="small">Tidak ada foto</span>
        </div>
      </div>
    <?php endif; ?>
  </div>
  <div class="col-md-8">
    <h3 style="font-family:var(--font-head);color:var(--primary);"><?= htmlspecialchars($data['nama']) ?></h3>
    <span class="badge mb-3" style="background:var(--accent);font-size:0.95rem;">
      <?= htmlspecialchars($data['nama_level'] ?? '-') ?>
    </span>

    <table class="table table-borderless small">
      <tr>
        <th width="140">Tahun Lulus</th>
        <td><?= $data['tahun_lulus'] ?? '-' ?></td>
      </tr>
      <tr>
        <th>Keterangan</th>
        <td><?= nl2br(htmlspecialchars($data['keterangan'] ?? '-')) ?></td>
      </tr>
    </table>

    <?php if (isset($_SESSION['user'])): ?>
    <div class="d-flex gap-2 mt-3">
      <a href="index.php?page=produk_form&id=<?= $data['id'] ?>" class="btn btn-warning">
        <i class="bi bi-pencil me-1"></i>Edit
      </a>
      <a href="index.php?page=produk_hapus&id=<?= $data['id'] ?>" class="btn btn-danger btn-delete-confirm">
        <i class="bi bi-trash me-1"></i>Hapus
      </a>
    </div>
    <?php endif; ?>
  </div>
</div>
