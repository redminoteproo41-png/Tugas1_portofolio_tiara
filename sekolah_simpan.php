<?php
// sekolah_simpan.php — Simpan data sekolah
require_once 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login'); exit;
}

$nama = trim($_POST['nama'] ?? '');
if ($nama) {
    $stmt = $conn->prepare("INSERT INTO sekolah (nama) VALUES (?)");
    $stmt->bind_param('s', $nama);
    $stmt->execute();
    $stmt->close();
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Data sekolah berhasil disimpan!'];
}
header('Location: index.php?page=sekolah_list');
exit;
