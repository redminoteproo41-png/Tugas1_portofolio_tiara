<?php
// header.php — 12 grid, Bootstrap Carousel
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portofolio Tiara</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

<div class="container-fluid px-0">
  <div id="carouselPortofolio" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselPortofolio" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#carouselPortofolio" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#carouselPortofolio" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="img/slide1.jpg" class="d-block w-100" alt="Slide 1"
             style="height:320px;object-fit:cover;filter:brightness(0.65);">
        <div class="carousel-caption d-none d-md-block">
          <h1>Selamat Datang</h1>
          <p>Portofolio Pribadi &mdash; Tiara</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="img/slide2.jpg" class="d-block w-100" alt="Slide 2"
             style="height:320px;object-fit:cover;filter:brightness(0.65);">
        <div class="carousel-caption d-none d-md-block">
          <h1>My Studies</h1>
          <p>Perjalanan Pendidikan Saya</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="img/slide3.jpg" class="d-block w-100" alt="Slide 3"
             style="height:320px;object-fit:cover;filter:brightness(0.65);">
        <div class="carousel-caption d-none d-md-block">
          <h1>Hobi &amp; Pengalaman</h1>
          <p>Kenali Saya Lebih Dekat</p>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselPortofolio" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselPortofolio" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</div>