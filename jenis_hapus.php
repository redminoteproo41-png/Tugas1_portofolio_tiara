<?php
// jenis_hapus.php — Hapus Level
require_once 'koneksi.php';

if (!isset($_SESSION['user'])) {
    $_SESSION['flash'] = ['type'=>'warning','msg'=>'Silakan login terlebih dahulu!'];
    header('Location: index.php?page=login');
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    // Cek apakah level digunakan di tb_input
    $cek = $conn->prepare("SELECT COUNT(*) AS total FROM tb_input WHERE idlevel = ?");
    $cek->bind_param('i', $id);
    $cek->execute();
    $total = $cek->get_result()->fetch_assoc()['total'];
    $cek->close();

    if ($total > 0) {
        $_SESSION['flash'] = ['type'=>'danger','msg'=>'Level tidak dapat dihapus karena masih digunakan di data Studies!'];
    } else {
        $stmt = $conn->prepare("DELETE FROM tb_kelas WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Level berhasil dihapus!'];
    }
}

header('Location: index.php?page=jenis_list');
exit;
