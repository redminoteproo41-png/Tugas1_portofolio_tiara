<?php
// ============================================================
// koneksi.php — Database Connection
// ============================================================

$host   = 'localhost';
$user   = 'root';
$pass   = '';
$dbname = 'db_data_diri_tiara';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die('<div style="color:red;padding:20px;">Koneksi Database Gagal: ' . $conn->connect_error . '</div>');
}

$conn->set_charset('utf8mb4');
