<?php
// jenis_form.php — Form Tambah/Edit Level
require_once 'koneksi.php';

// Auth check
if (!isset($_SESSION['user'])) {
    $_SESSION['flash'] = ['type'=>'warning','msg'=>'Silakan login terlebih dahulu!'];
    header('Location: index.php?page=login');
    exit;
}

$id   = intval($_GET['id'] ?? 0);
$data = ['id'=>0, 'nama'=>''];

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM tb_kelas WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc() ?? $data;
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $pid  = intval($_POST['id'] ?? 0);

    if (!$nama) {
        $errMsg = 'Nama level tidak boleh kosong!';
    } else {
        if ($pid > 0) {
            $stmt = $conn->prepare("UPDATE tb_kelas SET nama=? WHERE id=?");
            $stmt->bind_param('si', $nama, $pid);
            $msg = 'Data level berhasil diperbarui!';
        } else {
            $stmt = $conn->prepare("INSERT INTO tb_kelas (nama) VALUES (?)");
            $stmt->bind_param('s', $nama);
            $msg = 'Data level berhasil ditambahkan!';
        }
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash'] = ['type'=>'success','msg'=>$msg];
        header('Location: index.php?page=jenis_list');
        exit;
    }
}
?>
<div class="d-flex align-items-center gap-2 mb-2">
  <a href="index.php?page=jenis_list" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left"></i>
  </a>
  <div>
    <h2 class="page-title"><?= $id > 0 ? 'Edit' : 'Tambah' ?> Level</h2>
    <div class="page-divider"></div>
  </div>
</div>

<?php if (!empty($errMsg)): ?>
<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= $errMsg ?></div>
<?php endif; ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <form method="POST">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <div class="mb-3">
          <label class="form-label">Nama Level</label>
          <input type="text" name="nama" class="form-control"
                 placeholder="Contoh: TK, SD, SMP, SMA..."
                 value="<?= htmlspecialchars($data['nama'] ?? $_POST['nama'] ?? '') ?>" required>
          <div class="form-text">Masukkan nama tingkatan pendidikan.</div>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i><?= $id > 0 ? 'Perbarui' : 'Simpan' ?>
          </button>
          <a href="index.php?page=jenis_list" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
