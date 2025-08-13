<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>PT Baracipta Esa Engineering</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Icons -->
  <link href="<?php echo base_url() . 'assets/img/Logo-BEE-1.png' ?>" rel="icon">
  <link href="<?php echo base_url() . 'assets/img/Logo-BEE.png' ?>" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?php echo base_url() . 'assets/vendor/aos/aos.css' ?>" rel="stylesheet">
  <link href="<?php echo base_url() . 'assets/vendor/bootstrap/css/bootstrap.min.css' ?>" rel="stylesheet">
  <link href="<?php echo base_url() . 'assets/vendor/boxicons/css/boxicons.min.css' ?>" rel="stylesheet">
  <link href="<?php echo base_url() . 'assets/vendor/glightbox/css/glightbox.min.css' ?>" rel="stylesheet">
  <link href="<?php echo base_url() . 'assets/vendor/swiper/swiper-bundle.min.css' ?>" rel="stylesheet">
  <link href="<?php echo base_url() . 'assets/vendor/remixicon/remixicon.css' ?>" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

  <!-- Template Main CSS File -->
  <link href="<?php echo base_url('assets/css/style.css') . '?v=' . time(); ?>" rel="stylesheet">


  <!-- ===== Fontawesome CDN Link ===== -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

  <style>
    body {
      line-height: 1.5;
    }

    .hero-area .hero-content h2 {
      line-height: 1.1;
    }

    .hero-area .hero-content p {
      line-height: 1.4;
    }

    .btn-primary {
      color: #000000;
      background-color: #ffd200;
      border-color: #ffd200;
    }

    .btn-primary:hover,
    .btn-primary:active {
      background-color: #ffd200 !important;
      border-color: #ffd200 !important;
    }

    .btn-login {
    color: #000000 !important;
    background-color: #ffd200;
    padding: 10px 20px;
    font-weight: bold;
    border-radius: 6px;
    text-decoration: none;
    }
    
    .shadow {
      box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
    }

    .section-title h2::after,
    .section-about h2::after {
      background: #ffd200;
    }

    #whychooseus i {
      float: left;
      margin-top: 10px;
      margin-right: 15px;
      color: #ffd200;
      font-size: 90px;
    }

    .about .about-top h4 {
      font-weight: 400;
      line-height: 1.4;
    }

    .about ul {
      list-style: none;
    }

    .about ul li::before {
      content: "\f058";
      font-family: FontAwesome;
      color: #edb507;
      margin-left: -32px;
    }

    #service img {
      height: 300px;
      width: 500px;
    }

    .portfolio #portfolio-flters li {
      font-weight: 400;
      color: #000;
    }

    .portfolio #portfolio-flters li:hover,
    .portfolio #portfolio-flters li.filter-active {
      color: #ffd200;
    }

    .portfolio #portfolio-flters li.filter-active {
      font-weight: 500;
    }

    .portfolio .portfolio-item .portfolio-info {
      background: rgba(173, 151, 52, 0.9);
      border-radius: 5px;
    }

    .portfolio .portfolio-item .portfolio-info h4 {
      font-weight: 400;
      color: #fff;
      margin-bottom: 0;
    }

    .cursor-pointer {
      cursor: pointer;
    }

    .course-item {
      background: linear-gradient(0, rgb(218, 193, 65) -20%, rgba(255, 255, 255, 1) 26%);
    }

    .course-item label {
      color: #000;
      font-size: 20px;
      font-weight: 500;
      text-align: right;
      background: #ffd200;
      border-radius: 25px 0 0 25px;
    }

    .course-item h5 {
      padding-top: 5px;
      font-size: 16px;
      height: 45px;
    }

    .course-item .old-price {
      font-size: 16px;
      font-weight: 400;
      margin-bottom: -6px;
      text-decoration: line-through;
      color: red;
    }

    .course-item .category {
      background: #26292a;
      font-size: 15px;
      border-radius: 10px 0 10px 0;
      padding: 5px 10px;
      color: #fff;
    }
  </style>
</head>

<body>
 <!-- ======= Header ======= -->
<header id="header" class="fixed-top">
  <div class="container d-flex align-items-center justify-content-between">
    <a href="#" class="logo">
      <img src="<?php echo base_url('assets/img/Logo-BEE.png'); ?>" alt="Logo">
    </a>
    <nav id="navbar" class="navbar">
      <ul>
        <li><a class="nav-link scrollto active" href="#hero">Beranda</a></li>
        <li><a class="nav-link scrollto" href="#infografis">Portfolio</a></li>
        <li><a class="nav-link scrollto" href="#testimoni ">Tenaga Ahli</a></li>
        <li><a class="nav-link scrollto" href="#artikel">Artikel</a></li>
      </ul>
      <a href="<?= base_url('login') ?>" class="btn btn-login">Login</a>
    </nav>
  </div>
</header>
 <!-- End Header -->

  <!-- Start Hero Area -->
  <section id="hero" class="hero-area">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-lg-6 col-md-12">
          <div class="hero-content">
            <h2 class="wow fadeInUp" data-wow-delay=".4s">FIND & BUILD YOUR<br>DREAM<br>REAL ESTATE</h2>
            <p class="wow fadeInUp" data-wow-delay=".6s">The process is not only to produce good engineering products, but also products that have a smart & sustainable concept, and have added value for users is something that is no less important.</p>
            <div class="btn-bg">
              <a href="#contact" class="btn btn-primary">HUBUNGI KAMI</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Hero Area -->

  <!--WhyChoseMe-->
  <section>
    <div id="whychooseus" class="mode container" data-aos="fade-up">
      <div class="section-title">
        <h2>KENAPA MEMILIH KAMI?</h2>
        <h4>Kami memberikan pelayanan terbaik demi kepuasan anda</h4>
      </div>
      <div class="row">
        <div class="col-sm-6">
          <div class="card-body">
            <i class="bi bi-patch-check"></i>
            <h5 class="card-title">Profesional Staff</h5>
            <p class="card-text">Proin eget augue tristique massa nisi a suspendisse. Fermentum consectetur eros scelerisque odio vestibulum purus</p>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="card-body">
            <i class="bi bi-patch-check"></i>
            <h5 class="card-title">Tepat Biaya</h5>
            <p class="card-text">Proin eget augue tristique massa nisi a suspendisse. Fermentum consectetur eros scelerisque odio vestibulum purus</p>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="card-body">
            <i class="bi bi-patch-check"></i>
            <h5 class="card-title">Tepat Waktu</h5>
            <p class="card-text">Proin eget augue tristique massa nisi a suspendisse. Fermentum consectetur eros scelerisque odio vestibulum purus</p>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="card-body">
            <i class="bi bi-patch-check"></i>
            <h5 class="card-title">Tepat Metode</h5>
            <p class="card-text">Proin eget augue tristique massa nisi a suspendisse. Fermentum consectetur eros scelerisque odio vestibulum purus</p>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="card-body">
            <i class="bi bi-patch-check"></i>
            <h5 class="card-title">Tepat Mutu</h5>
            <p class="card-text">Proin eget augue tristique massa nisi a suspendisse. Fermentum consectetur eros scelerisque odio vestibulum purus</p>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="card-body">
            <i class="bi bi-patch-check"></i>
            <h5 class="card-title">Tepat Administrasi</h5>
            <p class="card-text">Proin eget augue tristique massa nisi a suspendisse. Fermentum consectetur eros scelerisque odio vestibulum purus</p>
          </div>
        </div>
      </div>
    </div>
  </section><br>
  <!--EndWhyChoseMe-->

  <!-- ======= About US ======= -->
  <section id="about" class="about" data-aos="fade-up">
    <div class="about-top">
      <div class="container">
        <div class="row">
          <div class="col-12 mb-4 text-center">
            <div class="section-about">
              <h2>Tentang Kami</h2>
            </div>
          </div>
          <div class="col-12">
            <h4 class="text-justify">
              Salah satu nilai yang paling penting dari PT Baracipta Esa Engineering adalah menyediakan pelayanan bidang 
              enjinering yang berbasis inovasi dan kreativitas. Kami percaya bahwa hal ini tidak hanya sekedar bisnis yang 
              menyediakan produk yang baik, tetapi menciptakan konsep lingkungan yang sehat, berkelanjutan dan 
              memiliki nilai tambah bagi pengguna adalah suatu hal yang tidak kalah penting.
            </h4>
            <div class="video-wrapper">
              <div class="video-container">
                 <iframe
                    src="https://www.youtube.com/embed/kTny1iFuTh0?autoplay=1&mute=1&loop=1&playlist=kTny1iFuTh0" frameborder="0" allow="autoplay; encrypted-media"allowfullscreen>
                 </iframe>
                  <div class="play-button">
                    <span>&#9658;</span>
                  </div>
            </div>
            <div class="video-line"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End About US -->
   
  <br>
  <!--Keahlian-->
  <section id="service">
    <div class="container py-5" data-aos="fade-up">
      <div class="section-title">
        <h2>Keahlian Kami</h2>
      </div>
      <div class="container">
  <div class="row text-center justify-content-center">
    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
      <img src="<?php echo base_url() . 'assets/img/keahlian1.png' ?>" class="keahlian-img" alt="">
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
      <img src="<?php echo base_url() . 'assets/img/keahlian2.png' ?>" class="keahlian-img" alt="">
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
      <img src="<?php echo base_url() . 'assets/img/keahlian3.png' ?>" class="keahlian-img" alt="">
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
      <img src="<?php echo base_url() . 'assets/img/keahlian4.png' ?>" class="keahlian-img" alt="">
    </div>
  </div>
</div>
    </div>
  </section>
  <!--End Keahlian-->

  <!-- ======= Legalistas Section ======= -->
  <section id="portfolio" class="portfolio">
  <div class="container" data-aos="fade-up">
    <div class="section-title">
        <h2>Legalitas</h2>
      </div>
    <div class="row g-4">
      <div class="col-md-6">
        <div class="timeline-item active">
          <h5><strong>Akta Pendirian</strong></h5>
          <p>Nomor : AHU-04048.40.10.2014</p>
          <p>Tanggal : 16 April 2014</p>
        </div>
        <div class="timeline-item">
          <h5><strong>Akta Perubahan</strong></h5>
          <p>Nomor : AHU-0067614.AH.01.02</p>
          <p>Tanggal : 16 Oktober 2024</p>
        </div>
        <div class="timeline-item">
          <h5><strong>SK Menkumham</strong></h5>
          <p>Nomor : 4021011334240922</p>
          <p>Tanggal : 14 Januari 2021</p>
        </div>
        <div class="timeline-item">
          <h5><strong>NIB</strong></h5>
          <p>Nomor : 1281000112909</p>
          <p>Tanggal : 20 Januari 2021</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="timeline-item">
          <h5><strong>PKP</strong></h5>
          <p>Nomor : S-48PKP/WPJ.23/KP.0103/2016</p>
          <p>Tanggal : 11 Februari 2016</p>
        </div>
        <div class="timeline-item">
          <h5><strong>SKT</strong></h5>
          <p>Nomor : PEM-00380/WPJ.23/KP.0103/2015</p>
          <p>Tanggal : 24 Juli 2014</p>
        </div>
        <div class="timeline-item">
          <h5><strong>SBU</strong></h5>
          <p>Nomor : 128100011290900090004</p>
          <p>Tanggal : 07 Oktober 2022</p>
          <p>Nomor : </p>
          <p>Tanggal : </p>
        </div>
      </div>
    </div>
  </div>
</section>
  <!-- End Legalitas Section -->

  <!-- Tim Kami Start -->
<section id="course" class="course">
  <div class="container-xxl py-5">
    <div class="section-title mb-5">
      <h2 class="text-start">Tim Kami</h2>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-md-10">
        <div class="team-container">
          <div class="team-image">
            <img src="assets/img/tim_kami.png" alt="Tim 1">
            <h5 class="team-name">Ir. M.A. Suhudi, S.T., IPM.</h5>
            <p class="team-role">Direktur</p>
          </div>
          <div class="team-info">
            <p>
              Salah satu nilai yang paling penting dari PT Baracipta Esa Engineering adalah menyediakan pelayanan bidang enjinering yang berbasis inovasi dan kreativitas. Kami percaya bahwa hal ini tidak hanya sekedar bisnis yang menyediakan produk yang baik, tetapi menciptakan konsep lingkungan yang sehat, berkelanjutan dan memiliki nilai tambah bagi pengguna adalah suatu hal yang tidak kalah penting.
            </p>
            <div class="mt-4 d-flex justify-content-center">
              <a href="<?php echo base_url() . 'learning'; ?>" class="btn btn-warning text-dark">Tim Lainnya</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
  <!-- End Tim Kami Section -->

  <!-- INFO GRAFIS PORTFOLIO Section -->
<section id="infografis" class="infografis">
  <div class="container" data-aos="fade-up">
    <div class="section-title text-center">
      <h2>INFO GRAFIS PORTFOLIO</h2>
      <div class="line"></div>
    </div>
    <div class="row justify-content-center align-items-center mt-4">
          <div class="col-md-6 text-center mb-4">
        <img src="<?php echo base_url('assets/img/infografis2.png'); ?>" alt="Infografis 2" class="img-fluid" style="max-width: 100%; height: auto;">
          </div>
      <div class="col-md-6 text-center mb-4">
        <img src="<?php echo base_url('assets/img/infografis1.png'); ?>" alt="Infografis 1" class="img-fluid" style="max-width: 100%; height: auto;">
      </div>
    </div>
    <div class="text-center mt-4">
      <a href="#" class="btn btn-warning btn-lg fw-bold px-4 py-2">Detail Portfolio</a>
    </div>
  </div>
</section>
  <!-- End INFO GRAFIS PORTFOLIO Section -->

  <!-- Klien Section -->
<section id="klien" class="klien">
  <div class="container" data-aos="fade-up">
    <div class="section-title">
      <h2>KLIEN KAMI</h2>
    </div>
    <div class="row klien-logos">
      <div class="logo-box"><img src="assets/img/klien1.png" alt="Klien 1"></div>
      <div class="logo-box"><img src="assets/img/klien2.png" alt="Klien 2"></div>
      <div class="logo-box"><img src="assets/img/klien3.png" alt="Klien 3"></div>
      <div class="logo-box"><img src="assets/img/klien4.png" alt="Klien 4"></div>
      <div class="logo-box"><img src="assets/img/klien5.png" alt="Klien 5"></div>
      <div class="logo-box"><img src="assets/img/klien6.png" alt="Klien 6"></div>
      <div class="logo-box"><img src="assets/img/klien7.png" alt="Klien 7"></div>
      <div class="logo-box"><img src="assets/img/klien8.jpg" alt="Klien 8"></div>
    </div>
  </div>
</section>
<!-- End Klien Section -->

<!-- ======= Testimoni Section ======= -->
<section id="testimoni" class="testimoni text-white text-center">
  <div class="overlay"></div>
  <div id="carouselTestimoni" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="slide-content">
          <h2 class="fw-bold">Joko Tingkir</h2>
          <p class="mb-3 fs-5">Kontraktor</p>
          <p class="lead fw-normal px-3">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent congue blandit commodo sit eleifend quis feugiat. Ligula 
            nec elit, netus congue laoreet convallis montes. Orci, quisque odio co amet. Enim tempor id enim, malesuada. Et, diam orci, 
            sem felis placerat ut in imperdiet quam.  Suscipit egestas convallis morbi nec urna ut leo aliquet</p>
        </div>
      </div>
      <div class="carousel-item">
        <div class="slide-content">
          <h2 class="fw-bold">Siti Aminah</h2>
          <p class="mb-3 fs-5">Arsitek</p>
          <p class="lead fw-normal px-3">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent congue blandit commodo sit eleifend quis feugiat. Ligula 
            nec elit, netus congue laoreet convallis montes. Orci, quisque odio co amet. Enim tempor id enim, malesuada. Et, diam orci, 
            sem felis placerat ut in imperdiet quam.  Suscipit egestas convallis morbi nec urna ut leo aliquet</p>
        </div>
      </div>
      <div class="carousel-item">
        <div class="slide-content">
          <h2 class="fw-bold">Budi Santoso</h2>
          <p class="mb-3 fs-5">Pengembang Properti</p>
          <p class="lead fw-normal px-3">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent congue blandit commodo sit eleifend quis feugiat. Ligula 
            nec elit, netus congue laoreet convallis montes. Orci, quisque odio co amet. Enim tempor id enim, malesuada. Et, diam orci, 
            sem felis placerat ut in imperdiet quam.  Suscipit egestas convallis morbi nec urna ut leo aliquet</p>
        </div>
      </div>
      <div class="carousel-item">
        <div class="slide-content">
          <h2 class="fw-bold">Rina Kurniawati</h2>
          <p class="mb-3 fs-5">Pemilik Rumah</p>
          <p class="lead fw-normal px-3">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent congue blandit commodo sit eleifend quis feugiat. Ligula 
            nec elit, netus congue laoreet convallis montes. Orci, quisque odio co amet. Enim tempor id enim, malesuada. Et, diam orci, 
            sem felis placerat ut in imperdiet quam.  Suscipit egestas convallis morbi nec urna ut leo aliquet</p>
        </div>
      </div>
    </div>
    <div class="carousel-indicators mt-4">
      <button type="button" data-bs-target="#carouselTestimoni" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselTestimoni" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselTestimoni" data-bs-slide-to="2" aria-label="Slide 3"></button>
      <button type="button" data-bs-target="#carouselTestimoni" data-bs-slide-to="3" aria-label="Slide 4"></button>
    </div>
  </div>
</section>
<!-- End Testimoni Section -->

<section id="artikel" class="artikel py-5">
  <div class="container">
    <!-- Judul -->
    <h2 class="text-center fw-bold">ARTIKEL</h2>
    <div style="width: 60px; height: 4px; background: #FFD500; margin: 10px auto 40px; border-radius: 2px;"></div>
    
    <!-- Daftar Artikel -->
    <div class="row g-4">
      <?php foreach ($artikel as $row): ?>
        <div class="col-md-4">
          <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; overflow: hidden;">
            <img src="<?= $row['gambar'] ?>" class="card-img-top" alt="<?= $row['judul'] ?>" style="height: 220px; object-fit: cover;">
            <div class="card-body">
              <div class="d-flex align-items-center mb-2">
                <span class="badge rounded-pill text-white me-2" style="background-color:#333; font-weight:600; font-size:12px;">
                  <?= $row['kategori'] ?>
                </span>
                <small class="text-muted"><?= $row['waktu'] ?></small>
              </div>
              <h5 class="fw-bold"><?= $row['judul'] ?></h5>
              <p class="text-muted" style="font-size:14px;"><?= $row['deskripsi'] ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  <div class="d-flex justify-content-center mt-4">
      <span style="width:15px; height:15px; background:#FFD500; border-radius:50%; display:inline-block; margin:0 5px;"></span>
      <span style="width:15px; height:15px; background:#ccc; border-radius:50%; display:inline-block; margin:0 5px;"></span>
      <span style="width:15px; height:15px; background:#ccc; border-radius:50%; display:inline-block; margin:0 5px;"></span>
  </div>
  </div>
</section>

<!-- ======= FAQ Section ======= -->
<section id="faq" class="faq py-5" style="background-color: #FFD500;">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">FREQUENTLY ASKED QUESTION</h2>

    <div class="accordion" id="faqAccordion">
      <?php $i = 1; foreach ($tbl_faq as $faq): ?>
        <div class="accordion-item">
          <h2 class="accordion-header" id="heading<?= $i ?>">
            <button class="accordion-button collapsed fw-bold" type="button" 
              data-bs-toggle="collapse" 
              data-bs-target="#collapse<?= $i ?>" 
              aria-expanded="false" 
              aria-controls="collapse<?= $i ?>">
              <?= isset($faq['pertanyaan']) ? $faq['pertanyaan'] : (isset($faq['judul']) ? $faq['judul'] : '') ?>
            </button>
          </h2>
          <div id="collapse<?= $i ?>" 
               class="accordion-collapse collapse" 
               aria-labelledby="heading<?= $i ?>" 
               data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              <?= isset($faq['jawaban']) ? $faq['jawaban'] : (isset($faq['deskripsi']) ? $faq['deskripsi'] : '') ?>
            </div>
          </div>
        </div>
      <?php $i++; endforeach; ?>
    </div>
  </div>
</section>
<!-- End FAQ Section -->


  <!-- ======= Contact Section ======= -->
  <section id="contact" class="contact">
    <div class="container" data-aos="fade-up">
      <div class="section-title">
        <h2>HUBUNGI KAMI  </h2>
      </div>
      <div class="row" data-aos="fade-up" data-aos-delay="100">
        <div class="col-lg-4">
          <div class="info-box mb-4">
            <i class="bx bx-map"></i>
            <h3>Address</h3>
            <p>Jl. Mijil Nomor 98, Karangjati, Sinduadi, Kec. Mlati, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55284</p>
          </div>
        </div>
        <div class="col-lg-2 ">
          <div class="info-box  mb-4">
            <i class="bx bx-envelope"></i>
            <h3>Email</h3>
            <p><a href="mailto:mail@beecons.co.id">mail@beecons.co.id</a></p>
          </div>
        </div>
        <div class="col-lg-2">
          <div class="info-box  mb-4">
            <i class="bx bx-phone-call"></i>
            <h3>Telephone</h3>
            <p>(0274) 511067</p>
          </div>
        </div>
        <div class="col-lg-2">
          <div class="info-box  mb-4">
            <i class="bi bi-whatsapp"></i>
            <h3>WhatsApp</h3>
            <p><a href="https://web.whatsapp.com/send?phone=628112632799&text=">08112632799</a></p>
          </div>
        </div>
        <div class="col-lg-2">
          <div class="info-box  mb-4">
            <i class="bi bi-clock"></i>
            <h3>Operations</h3>
            <p>Senin - Jumat <br>08:00 - 16:00 WIB</p>
          </div>
        </div>
      </div>
      <div class="row" data-aos="fade-up" data-aos-delay="100">
        <div class="col-lg-6 ">
          <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7906.465861823745!2d110.366855!3d-7.765105!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xa4e1a3a99628573!2sPT.%20Baracipta%20Esa%20Engineering%20(studio)!5e0!3m2!1sid!2sid!4v1661918071522!5m2!1sid!2sid" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
        </div>
        <div class="col-lg-6">
          <form method="post" action="kirimemail/send" class="php-mailer-info">
            <div class="row">
              <div class="col form-group">
                <input class="form-control" type="text" name="name" id="name" placeholder="Nama Lengkap" required>
              </div>
              <div class="col form-group">
                <input class="form-control" type="email" name="email" id="email" placeholder="Email" required>
              </div>
            </div>
            <div class="form-group">
              <input class="form-control" type="number" name="telepon" id="telepon" placeholder="No Telepon" required>
            </div>
            <div class="form-group">
              <textarea class="form-control" name="pesan" id="pesan" rows="5" placeholder="Pesan" required></textarea>
            </div>
            <div class="text-right">
              <button type="submit" class="btn btn-warning" id="KirimEmail">Kirim </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
  <!-- End Contact Section -->

  <?php $this->load->view('footer'); ?>

  <div id="preloader"></div>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Button Whatsapp -->
  <a href="https://api.whatsapp.com/send?phone=628112632799&text=" class="btn btn-warning" target="_blank" style="position: fixed; right: 70px; bottom: 15px; height :40px; z-index:99"><i class="bi bi-whatsapp" style="margin-right: 5px; "></i>Contact via WhatsApp</a>

  <!-- Vendor JS Files -->
  <script src="<?php echo base_url() . 'assets/vendor/purecounter/purecounter_vanilla.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/aos/aos.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/bootstrap/js/bootstrap.bundle.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/glightbox/js/glightbox.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/isotope-layout/isotope.pkgd.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/swiper/swiper-bundle.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/waypoints/noframework.waypoints.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/php-email-form/validate.js' ?>"></script>

  <!-- Template Main JS File -->
  <script src="<?php echo base_url() . 'assets/js/main.js' ?>"></script>
  <script src=" https://ajax.googleapis.com/ajax/libs/jquery/1.6.1/jquery.min.js"></script>

  <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
  <script src="<?php echo base_url() . 'assets/js/script.js' ?>"></script>

  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>


  <script>
    function getCourse(url) {
      $.ajax({
        url: url,
        type: 'GET',
        dataType: 'json',
        success: function(result) {
          $('#card-list-course').html('');

          let countData = result.length;
          if (countData > 0) {
            $.each(result, function(i, data) {
              $('#card-list-course').append(`
                                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="course-item shadow">
                                        <div class="position-relative overflow-hidden cursor-pointer thumbnail" data-id="` + data.course_id + `">
                                            <img class="img-fluid" src="<?php echo base_url() . 'assets/img/course/online-course.png' ?>" />
                                            <div class="w-100 d-flex position-absolute bottom-0 mb-2" style="justify-content: right">
                                                <label class="flex-shrink-0 px-3 py-1">
                                                    <div class="old-price formatPrice">Rp ` + formatRupiah(data.old_price) + `</div>
                                                    <span class="new-price formatPrice">Rp ` + formatRupiah(data.new_price) + `</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div style="padding: 18px;">
                                            <span class="category">` + data.category + `</span>
                                            <h5 class="mt-2 mb-3 cursor-pointer title" data-id="` + data.course_id + `">` + data.title + `</h5>
                                            <button class="btn btn-warning" id="btn-buy" style="width: 81%; color: #000">Buy Course</button>
                                            <button class="btn btn-outline-warning" id="btn-cart"><i class="bi bi-cart-plus-fill" style="color:#000"></i></button>
                                        </div>
                                    </div>
                                </div>
                            `);
            });
          } else {
            $('#card-list-course').append(`
                            <div class="d-flex justify-content-center">   
                                <div class="alert alert-warning w-50 text-center br-20" role="alert">
                                    Sorry, keyword you are looking for the course was not found.<br>
                                    Please try using another keyword.
                                </div>
                            </div> 
                        `);
          }

          $('#course .course-item .thumbnail, #course .course-item .title').click(function() {
            let id = $(this).data('id');

            window.location.href = "<?php echo base_url() . 'learning/detail_course/' ?>" + id;
          })

          $('#btn-buy, #btn-cart').click(function() {
            window.location.href = "<?php echo base_url() . 'signin' ?>";
          })
        },
        error: function(result, ajaxOptions, thrownError) {
          $('#card-list-course').html('');

          $('#card-list-course').append(`
                        <div class="d-flex justify-content-center">   
                            <div class="alert alert-warning w-50 text-center br-20" role="alert">
                                Sorry, the course is not available at this time.<br>
                                Please try again in a few moments.
                            </div>
                        </div> 
                    `);
        }
      })
    }

    $(document).ready(function() {
      getCourse('https://stufast.id/api/course/latest/author/3?limit=4');
    })

    var formatRupiah = function(num) {
      var str = num.toString().replace("", ""),
        parts = false,
        output = [],
        i = 1,
        formatted = null;
      if (str.indexOf(".") > 0) {
        parts = str.split(".");
        str = parts[0];
      }
      str = str.split("").reverse();
      for (var j = 0, len = str.length; j < len; j++) {
        if (str[j] != ",") {
          output.push(str[j]);
          if (i % 3 == 0 && j < len - 1) {
            output.push(".");
          }
          i++;
        }
      }
      formatted = output.reverse().join("");
      return "" + formatted + (parts ? "." + parts[1].substr(0, 2) : "");
    };
  </script>



</body>

</html>