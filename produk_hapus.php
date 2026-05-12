<?php
// produk_hapus.php — Hapus Studies
require_once 'koneksi.php';

if (!isset($_SESSION['user'])) {
    $_SESSION['flash'] = ['type'=>'warning','msg'=>'Silakan login terlebih dahulu!'];
    header('Location: index.php?page=login');
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    // Ambil data foto untuk dihapus
    $stmt = $conn->prepare("SELECT foto_sekolah FROM tb_input WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        // Hapus file foto jika ada
        if (!empty($row['foto_sekolah']) && file_exists('img/' . $row['foto_sekolah'])) {
            unlink('img/' . $row['foto_sekolah']);
        }
        // Hapus data dari database
        $del = $conn->prepare("DELETE FROM tb_input WHERE id = ?");
        $del->bind_param('i', $id);
        $del->execute();
        $del->close();
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Data studies berhasil dihapus!'];
    } else {
        $_SESSION['flash'] = ['type'=>'danger','msg'=>'Data tidak ditemukan!'];
    }
}

header('Location: index.php?page=produk_list');
exit;
