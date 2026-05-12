<?php
// sekolah_list.php — Daftar Sekolah
require_once 'koneksi.php';
$result = $conn->query("SELECT * FROM sekolah ORDER BY id ASC");
?>
<h2 class="page-title">Daftar Sekolah</h2>
<div class="page-divider"></div>
<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead><tr><th>No</th><th>Nama</th></tr></thead>
    <tbody>
      <?php $no=1; while($row=$result->fetch_assoc()): ?>
      <tr><td><?=$no++?></td><td><?=htmlspecialchars($row['nama'])?></td></tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
