<?php
// produk_form.php — Edit Studies
require_once 'koneksi.php';

if (!isset($_SESSION['user'])) {
    $_SESSION['flash'] = ['type'=>'warning','msg'=>'Silakan login terlebih dahulu!'];
    header('Location: index.php?page=login');
    exit;
}

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php?page=produk_list'); exit; }

$stmt = $conn->prepare("SELECT * FROM tb_input WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    $_SESSION['flash'] = ['type'=>'danger','msg'=>'Data tidak ditemukan!'];
    header('Location: index.php?page=produk_list');
    exit;
}

$errMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = trim($_POST['nama'] ?? '');
    $idlevel     = intval($_POST['idlevel'] ?? 0);
    $keterangan  = trim($_POST['keterangan'] ?? '');
    $tahun_lulus = intval($_POST['tahun_lulus'] ?? 0) ?: null;
    $foto_file   = $data['foto_sekolah'];

    if (!$nama || !$idlevel) {
        $errMsg = 'Nama sekolah dan level wajib diisi!';
    } else {
        if (!empty($_FILES['foto_sekolah']['name'])) {
            $ext     = pathinfo($_FILES['foto_sekolah']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array(strtolower($ext), $allowed)) {
                $errMsg = 'Format foto tidak didukung!';
            } else {
                // Hapus foto lama
                if ($foto_file && file_exists('img/' . $foto_file)) unlink('img/' . $foto_file);
                $foto_file = 'foto_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], 'img/' . $foto_file);
            }
        }

        if (!$errMsg) {
            $stmt = $conn->prepare(
                "UPDATE tb_input SET nama=?, idlevel=?, keterangan=?, tahun_lulus=?, foto_sekolah=? WHERE id=?"
            );
            $stmt->bind_param('sisssi', $nama, $idlevel, $keterangan, $tahun_lulus, $foto_file, $id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['flash'] = ['type'=>'success','msg'=>'Data studies berhasil diperbarui!'];
            header('Location: index.php?page=produk_list');
            exit;
        }
    }
}

$levels = $conn->query("SELECT * FROM tb_kelas ORDER BY id ASC");
?>
<div class="d-flex align-items-center gap-2 mb-2">
  <a href="index.php?page=produk_list" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left"></i>
  </a>
  <div>
    <h2 class="page-title">Edit Studies</h2>
    <div class="page-divider"></div>
  </div>
</div>

<?php if ($errMsg): ?>
<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= $errMsg ?></div>
<?php endif; ?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card p-4">
      <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label">Nama Sekolah / Institusi <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control"
                   value="<?= htmlspecialchars($_POST['nama'] ?? $data['nama']) ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Level <span class="text-danger">*</span></label>
            <select name="idlevel" class="form-select" required>
              <option value="">-- Pilih Level --</option>
              <?php if ($levels) while ($lv = $levels->fetch_assoc()): ?>
              <option value="<?= $lv['id'] ?>"
                <?= (($_POST['idlevel'] ?? $data['idlevel']) == $lv['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($lv['nama']) ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Tahun Lulus</label>
            <input type="number" name="tahun_lulus" class="form-control"
                   value="<?= htmlspecialchars($_POST['tahun_lulus'] ?? $data['tahun_lulus']) ?>"
                   min="1990" max="2099">
          </div>
          <div class="col-md-8">
            <label class="form-label">Foto Sekolah</label>
            <?php if (!empty($data['foto_sekolah']) && file_exists('img/' . $data['foto_sekolah'])): ?>
            <div class="mb-2">
              <img src="img/<?= htmlspecialchars($data['foto_sekolah']) ?>"
                   class="rounded" style="max-height:100px;" id="foto-preview">
              <div class="small text-muted mt-1">Foto saat ini. Upload baru untuk mengganti.</div>
            </div>
            <?php else: ?>
            <img id="foto-preview" src="" class="mt-2 rounded d-none" style="max-height:120px;">
            <?php endif; ?>
            <input type="file" name="foto_sekolah" id="foto_sekolah" class="form-control" accept="image/*">
          </div>
          <div class="col-12">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3"><?= htmlspecialchars($_POST['keterangan'] ?? $data['keterangan']) ?></textarea>
          </div>
        </div>
        <div class="d-flex gap-2 mt-4">
          <button type="submit" class="btn btn-warning">
            <i class="bi bi-save me-1"></i>Perbarui
          </button>
          <a href="index.php?page=produk_list" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
