<?php
// contact.php — Card Groups Bootstrap, icon sosmed, keterangan, link
?>
<h2 class="page-title">Contact Me</h2>
<div class="page-divider"></div>

<p class="text-muted mb-4">Jangan ragu untuk menghubungi saya melalui platform berikut!</p>

<!-- Card Groups Bootstrap -->
<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">

  <?php
  $sosmed = [
    [
      'platform'   => 'Instagram',
      'handle'     => '@chsytharaa_',
      'link'       => 'https://instagram.com/chsytharaa_',
      'icon'       => 'bi-instagram',
      'color'      => '#e1306c',
      'keterangan' => 'Update foto dan cerita sehari-hari'
    ],
    [
      'platform'   => 'GitHub',
      'handle'     => 'redminoteproo41-png',
      'link'       => 'https://github.com/redminoteproo41-png',
      'icon'       => 'bi-github',
      'color'      => '#333',
      'keterangan' => 'Repositori proyek dan kode sumber'
    ],
    [
      'platform'   => 'Email',
      'handle'     => 'tiaraersyaaulia06@gmail.com',
      'link'       => 'mailto:tiaraersyaaulia06@gmail.com',
      'icon'       => 'bi-envelope-fill',
      'color'      => 'var(--primary)',
      'keterangan' => 'Untuk keperluan kolaborasi dan bisnis'
    ],
    [
      'platform'   => 'WhatsApp',
      'handle'     => '+62 896-7041-8878',
      'link'       => 'https://wa.me/6289670418878',
      'icon'       => 'bi-whatsapp',
      'color'      => '#25d366',
      'keterangan' => 'Chat langsung untuk respons cepat'
    ],
  ];

  foreach ($sosmed as $s): ?>
  <div class="col">
    <div class="contact-card h-100">
      <i class="bi <?= $s['icon'] ?> contact-icon" style="color:<?= $s['color'] ?>;"></i>
      <h6 class="fw-bold mb-1"><?= $s['platform'] ?></h6>
      <p class="small mb-2"><?= $s['keterangan'] ?></p>
      <a href="<?= $s['link'] ?>" target="_blank"
         class="small fw-500 text-decoration-none"
         style="color:<?= $s['color'] ?>;">
        <?= $s['handle'] ?>
        <i class="bi bi-box-arrow-up-right ms-1"></i>
      </a>
    </div>
  </div>
  <?php endforeach; ?>

</div>

<!-- Form Kontak -->
<div class="card p-4 mt-3">
  <h5 class="fw-bold mb-3" style="font-family:var(--font-head);color:var(--primary);">
    <i class="bi bi-chat-dots me-2"></i>Kirim Pesan
  </h5>
  <form>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" class="form-control" placeholder="Nama Anda">
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" placeholder="email@example.com">
      </div>
      <div class="col-12">
        <label class="form-label">Pesan</label>
        <textarea class="form-control" rows="4" placeholder="Tulis pesan Anda di sini..."></textarea>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-send me-2"></i>Kirim Pesan
        </button>
      </div>
    </div>
  </form>
</div>