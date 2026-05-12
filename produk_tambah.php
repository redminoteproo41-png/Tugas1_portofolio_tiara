<?php
// produk_tambah.php — Tambah Studies baru
require_once 'koneksi.php';

if (!isset($_SESSION['user'])) {
    $_SESSION['flash'] = ['type'=>'warning','msg'=>'Silakan login terlebih dahulu!'];
    header('Location: index.php?page=login');
    exit;
}

$errMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = trim($_POST['nama'] ?? '');
    $idlevel     = intval($_POST['idlevel'] ?? 0);
    $keterangan  = trim($_POST['keterangan'] ?? '');
    $tahun_lulus = intval($_POST['tahun_lulus'] ?? 0) ?: null;
    $foto_file   = '';

    if (!$nama || !$idlevel) {
        $errMsg = 'Nama sekolah dan level wajib diisi!';
    } else {
        if (!empty($_FILES['foto_sekolah']['name'])) {
            $ext     = pathinfo($_FILES['foto_sekolah']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array(strtolower($ext), $allowed)) {
                $errMsg = 'Format foto tidak didukung! Gunakan JPG, PNG, atau GIF.';
            } else {
                $foto_file = 'foto_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], 'img/' . $foto_file);
            }
        }

        if (!$errMsg) {
            $stmt = $conn->prepare(
                "INSERT INTO tb_input (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES (?,?,?,?,?)"
            );
            $stmt->bind_param('sisss', $nama, $idlevel, $keterangan, $tahun_lulus, $foto_file);
            $stmt->execute();
            $stmt->close();
            $_SESSION['flash'] = ['type'=>'success','msg'=>'Data studies berhasil ditambahkan!'];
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
    <h2 class="page-title">Tambah Studies</h2>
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
                   placeholder="Contoh: SMA Negeri 1 Jakarta"
                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Level <span class="text-danger">*</span></label>
            <select name="idlevel" class="form-select" required>
              <option value="">-- Pilih Level --</option>
              <?php if ($levels) while ($lv = $levels->fetch_assoc()): ?>
              <option value="<?= $lv['id'] ?>"
                <?= (($_POST['idlevel'] ?? 0) == $lv['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($lv['nama']) ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Tahun Lulus</label>
            <input type="number" name="tahun_lulus" class="form-control"
                   placeholder="Contoh: 2024" min="1990" max="2099"
                   value="<?= htmlspecialchars($_POST['tahun_lulus'] ?? '') ?>">
          </div>
          <div class="col-md-8">
            <label class="form-label">Foto Sekolah</label>
            <input type="file" name="foto_sekolah" id="foto_sekolah" class="form-control" accept="image/*">
            <img id="foto-preview" src="" class="mt-2 rounded d-none" style="max-height:120px;">
          </div>
          <div class="col-12">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3"
                      placeholder="Ceritakan tentang sekolah ini..."><?= htmlspecialchars($_POST['keterangan'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="d-flex gap-2 mt-4">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i>Simpan
          </button>
          <a href="index.php?page=produk_list" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>