<?php
// about.php — Hobi, Favorite Menu, Pengalaman Organisasi, Accordion Bootstrap
?>
<h2 class="page-title">About Me</h2>
<div class="page-divider"></div>

<div class="accordion" id="accordionAbout">

  <!-- Hobi -->
  <div class="accordion-item border mb-2 rounded">
    <h2 class="accordion-header">
      <button class="accordion-button rounded" type="button" data-bs-toggle="collapse" data-bs-target="#colHobi">
        <i class="bi bi-controller me-2"></i>Hobi Saya
      </button>
    </h2>
    <div id="colHobi" class="accordion-collapse collapse show" data-bs-parent="#accordionAbout">
      <div class="accordion-body">
        <div class="row g-3">
          <?php
          $hobi = [
            ['icon'=>'bi-music-note-beamed', 'label'=>'Bernyanyi',           'color'=>'#8b5cf6'],
            ['icon'=>'bi-headphones',         'label'=>'Mendengarkan Musik',  'color'=>'#10b981'],
            ['icon'=>'bi-egg-fried',          'label'=>'Memasak',             'color'=>'#f59e0b'],
            ['icon'=>'bi-brush',              'label'=>'Menggambar',          'color'=>'#3b82f6'],
            ['icon'=>'bi-book',               'label'=>'Membaca',             'color'=>'#ef4444'],
          ];
          foreach ($hobi as $h): ?>
          <div class="col-6 col-md-4">
            <div class="d-flex align-items-center gap-2 p-2 rounded border">
              <i class="bi <?= $h['icon'] ?> fs-4" style="color:<?= $h['color'] ?>;"></i>
              <span class="small fw-500"><?= $h['label'] ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Favorite Menu -->
  <div class="accordion-item border mb-2 rounded">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse" data-bs-target="#colFood">
        <i class="bi bi-cup-hot me-2"></i>Favorite Menu
      </button>
    </h2>
    <div id="colFood" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
      <div class="accordion-body">
        <div class="row g-3">
          <?php
          $foods = [
            ['name'=>'Nasi Goreng',   'desc'=>'Nasi goreng spesial favorit sepanjang masa',  'emoji'=>'🍳'],
            ['name'=>'Kopi',          'desc'=>'Teman setia saat belajar dan begadang',        'emoji'=>'☕'],
            ['name'=>'Martabak Manis','desc'=>'Martabak coklat keju tebal yang lezat',        'emoji'=>'🥞'],
            ['name'=>'Dimsum',        'desc'=>'Camilan favorit yang selalu bikin nagih',      'emoji'=>'🥟'],
            ['name'=>'Sushi',         'desc'=>'Japanese food favorit yang menyegarkan',       'emoji'=>'🍣'],
            ['name'=>'Seblak',        'desc'=>'Pedas gurih yang selalu menghangatkan',        'emoji'=>'🌶️'],
          ];
          foreach ($foods as $f): ?>
          <div class="col-md-6">
            <div class="d-flex align-items-center gap-3 p-2 rounded border">
              <span class="fs-2"><?= $f['emoji'] ?></span>
              <div>
                <div class="fw-600"><?= $f['name'] ?></div>
                <div class="small text-muted"><?= $f['desc'] ?></div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

<!-- Pengalaman Organisasi -->
  <div class="accordion-item border mb-2 rounded">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse" data-bs-target="#colOrg">
        <i class="bi bi-people me-2"></i>Pengalaman Organisasi
      </button>
    </h2>
    <div id="colOrg" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
      <div class="accordion-body">

        <!-- Karang Taruna -->
        <div class="d-flex gap-3 mb-3 p-3 rounded border">
          <div class="text-center" style="min-width:72px;">
            <span class="badge bg-primary small">2025</span>
          </div>
          <div>
            <div class="fw-bold" style="color:var(--primary);">Karang Taruna RT</div>
            <div class="small fw-500" style="color:var(--accent);">Divisi Acara</div>
            <div class="small text-muted mt-1">
              Karang Taruna adalah organisasi sosial kepemudaan di Indonesia yang menjadi wadah
              pengembangan generasi muda untuk berperan aktif dalam kesejahteraan sosial masyarakat.
            </div>
          </div>
        </div>

        <!-- HIMASI -->
        <div class="d-flex gap-3 mb-3 p-3 rounded border">
          <div class="text-center" style="min-width:72px;">
            <span class="badge bg-primary small">2026</span>
          </div>
          <div>
            <div class="fw-bold" style="color:var(--primary);">HIMASI</div>
            <div class="small fw-500" style="color:var(--accent);">Human Resource Management</div>
            <div class="small text-muted mt-1">
              Proses strategis dan administratif yang bertujuan mengelola sumber daya manusia secara efektif,
              mencakup fungsi penting seperti rekrutmen, pelatihan, kompensasi, dan hubungan industrial.
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Skills -->
  <div class="accordion-item border rounded">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse" data-bs-target="#colSkills">
        <i class="bi bi-bar-chart me-2"></i>Skills &amp; Kemampuan
      </button>
    </h2>
    <div id="colSkills" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
      <div class="accordion-body">
        <?php
        $skills = [
          ['nama'=>'PHP',        'val'=>30, 'color'=>'primary'],
          ['nama'=>'HTML & CSS', 'val'=>40, 'color'=>'success'],
          ['nama'=>'Bootstrap',  'val'=>45, 'color'=>'info'],
          ['nama'=>'JavaScript', 'val'=>20, 'color'=>'warning'],
          ['nama'=>'MySQL',      'val'=>40, 'color'=>'danger'],
        ];
        foreach ($skills as $s): ?>
        <div class="mb-3">
          <div class="d-flex justify-content-between small mb-1">
            <span class="fw-500"><?= $s['nama'] ?></span>
            <span><?= $s['val'] ?>%</span>
          </div>
          <div class="progress" style="height:8px;border-radius:4px;">
            <div class="progress-bar bg-<?= $s['color'] ?>" style="width:<?= $s['val'] ?>%"></div>
          </div>
        </div>
        <?php endforeach; ?>
        <div class="mt-2 p-2 rounded" style="background:var(--light);font-size:0.82rem;color:var(--muted);">
          <i class="bi bi-info-circle me-1"></i>
          Masih dalam proses belajar dan terus berkembang setiap harinya.
        </div>
      </div>
    </div>
  </div>

</div><!-- end accordion -->