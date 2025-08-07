<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Learning - PT Baracipta Esa Engineering</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Icons -->
  <link href="<?php echo base_url() . 'assets/img/Logo-BEE-1.png' ?>" rel="icon">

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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />

  <!--Link Animasi Modal-->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <!-- Template Main CSS File -->
  <link href="<?php echo base_url() . 'assets/css/style.css' ?>" rel="stylesheet">
  <link href="<?php echo base_url() . 'assets/css/faq.css' ?>" rel="stylesheet">
  <link href="<?php echo base_url() . 'assets/css/category.css' ?>" rel="stylesheet">


  <!-- ===== Fontawesome CDN Link ===== -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <!-- Fontawesome CDN Link -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">


  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      line-height: 1.5;
    }

    .hero-area .hero-content h2 {
      line-height: 1.3;
    }

    .hero-area .hero-content p {
      line-height: 1.4;
    }

    .btn-primary {
      background-color: #ffd200;
      border-color: #ffd200;
      color: #000;
    }

    .btn-primary:hover,
    .btn-primary:active {
      background-color: #ffd200 !important;
      border-color: #ffd200 !important;
    }

    .shadow {
      box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
    }

    .section-title h2::after,
    .section-about h2::after {
      background: #ffd200;
    }

    .cursor-pointer {
      cursor: pointer;
    }

    .course-item {
      background: linear-gradient(0, rgb(218, 193, 65) -20%, rgba(255, 255, 255, 1) 26%);
    }

    .course-item label {
      color: #000;
      font-size: 16px;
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
      font-size: 14px;
      font-weight: 400;
      margin-bottom: -6px;
      text-decoration: line-through;
      color: red;
      padding-bottom: 5px;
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
  <header id="header" class="d-flex">
    <div class="container d-flex align-items-center justify-content-between">
      <h1 class="logo"><a href="<?php echo base_url() ?>"><img src="<?php echo base_url() . 'assets\img\Logo-BEE.png' ?>" alt=""></a></h1>
      <nav id="navbar" class="navbar">

        <ul>
          <li><a class="nav-link scrollto" href="#course">Course</a></li>
          <li><a class="nav-link scrollto" href="#training">Training</a></li>
          <li><a class="nav-link scrollto" href="#implementation">Implementation</a></li>
          <li><a class="nav-link scrollto" href="#faq">FAQ</a></li>
          <li><a class="getstarted scrollto" href="<?php echo base_url() . 'signin' ?>" style="color:#000;">Sign In</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle" style="color:white"></i>
      </nav><!-- .navbar -->
  </header><!-- End Header -->

  <!-- Start Hero Area -->
  <section id="hero" class="hero-area">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 offset-lg-3 col-md-12 col-12">
          <div class="hero-content">
            <h2 class="wow fadeInUp" data-wow-delay=".4s">FIND YOUR ENGINEERING COURSE REACH YOUR DREAM</h2>
            <p class="wow fadeInUp" data-wow-delay=".6s">We provide a variety of course and training topics in engineering such as BIM implementation and estimating construction project costs according to your needs and abilities.</p>
            <!--<div class="btn-bg">
              <a href="#" class="btn btn-warning">ENROLL NOW</a>
            </div>-->
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Hero Area -->

  <!---  Courses Start --->
  <section id="course">
    <div class="container-xxl py-5">
      <div class="section-title">
        <h2>Course</h2>
        <p style="color:#999; font-size:8px;">
          <center>Course services in the field of Engineering<center>
        </p>
      </div>

      <div class="d-flex justify-content-between mb-4">
        <div id="filtering">
          <button class="bttn btn-category-course semua active" data-id="">All</button>
          <button class="bttn btn-category-course" data-id="basic">Basic</button>
          <button class="bttn btn-category-course" data-id="intermediate">Intermediate</button>
          <button class="bttn btn-category-course" data-id="advanced">Advanced</button>
        </div>

        <div class="dropdown d-flex">
          <div class="">
            <div id="frm-search" class="input-group mb-8 d-flex">
              <input type="text" class="form-control value-search" placeholder="Search course or training" name="search" autocomplete="off">
              <button class="btn btn-warning btn-submit-search"><i class="bi bi-search"></i></button>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4" id="card-list-course"></div>
    </div>
  </section>

  <!-- Training Start -->
  <section id="training" class="training">
    <div class="container-xxl py-5">
      <div class="section-title">
        <h2>Training</h2>
        <p style="color:#999; font-size:8px;">
          <center>Training services in the field of Engineering<center>
        </p>
      </div>

      <div class="row g-4" id="card-list-training"></div>
    </div>
  </section>
  <!-- Training End -->

  <!-- Implementation Start -->
  <section id="implementation" class="consulting">
    <div class="container-xxl py-5">
      <div class="container">
        <div class="section-title pb-0">
          <h2>Implementation</h2>
          <p style="color:#999; font-size:8px;">
            <center>More powerful consulting services to solve problems in your company<center>
          </p>
        </div>

        <div class="row g-5">
          <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
            <div class="position-relative h-100">
              <img src="<?php echo base_url() . 'assets/img/course/konsultasi.png' ?>" class="img-fluid img-responsive mx-auto" style="margin-top: -23px;height: 435px;width: 515px;">
            </div>
          </div>
          <div class="col-lg-6">
            <p style="text-align: justify;">We are always ready to help you quickly and precisely your needs consulting services that can solve your problems in BIM tools and implementation.</p>
            <p class="mb-0">Advantages of using our service:</p>
            <div class="row gy-2 gx-4 mb-4">
              <div class="col-md-12">
                <h5 class="mb-6">
                  <i class="fa fa-check-circle text-warning"></i>
                  <span class="mx-1" style="font-weight: 500;">Direct assistance by certified experts</span>
                </h5>
              </div>
              <div class="col-md-12">
                <h5 class="mb-6">
                  <i class="fa fa-check-circle text-warning"></i>
                  <span class="mx-1" style="font-weight: 500;">Waktu fleksibel mengikuti timeline proyek</span>
                </h5>
              </div>
              <div class="col-md-12">
                <h5 class="mb-6">
                  <i class="fa fa-check-circle text-warning"></i>
                  <span class="mx-1" style="font-weight: 500;">Cross-disciplinary implementation method</span>
                </h5>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center">
        <a href="http://wa.me/628123520670"><button class="btn btn-warning px-4">Contact Us</button></a>
      </div>
    </div>
  </section>
  <!-- Implementation End -->

  <!-- ======= Frequently Asked Questions Section ======= -->
  <section id="faq" class="faq" data-aos="fade-up">
    <div class="container">
      <div class="section-title">
        <h2>Frequently Asked Questions</h2>
        <p>
          <center>A collection of questions that you can access to get to know us<center>
        </p>
      </div>

      <div class="accordion">
        <div class="accordion-content">
          <header>
            <span class="title">Apakah seorang pemula bisa ikut belajar?</span>
            <i class="fa-solid fa-plus"></i>
          </header>

          <p class="description">
            Tentu saja boleh, karena kami menyediakan kursus untuk berbagai level mulai dari Basic, Intermediate, hingga Advance.
          </p>
        </div>

        <div class="accordion-content">
          <header>
            <span class="title">What do you mean by Accordion?</span>
            <i class="fa-solid fa-plus"></i>
          </header>

          <p class="description">
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Natus nobis ut perspiciatis minima quidem nisi, obcaecati, delectus consequatur fuga nostrum iusto ipsam ducimus quibusdam possimus. Maiores non enim numquam voluptatem?
          </p>
        </div>
        <div class="accordion-content">
          <header>
            <span class="title">What do you mean by Accordion?</span>
            <i class="fa-solid fa-plus"></i>
          </header>

          <p class="description">
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Natus nobis ut perspiciatis minima quidem nisi, obcaecati, delectus consequatur fuga nostrum iusto ipsam ducimus quibusdam possimus. Maiores non enim numquam voluptatem?
          </p>
        </div>
        <div class="accordion-content">
          <header>
            <span class="title">What do you mean by Accordion?</span>
            <i class="fa-solid fa-plus"></i>
          </header>

          <p class="description">
            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Natus nobis ut perspiciatis minima quidem nisi, obcaecati, delectus consequatur fuga nostrum iusto ipsam ducimus quibusdam possimus. Maiores non enim numquam voluptatem?
          </p>
        </div>
      </div>

      <script src="<?php echo base_url() . 'assets/js/faq.js' ?>"></script>


    </div>
  </section><!-- End Frequently Asked Questions Section -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

  <?php $this->load->view('footer'); ?>

  <div id="preloader"></div>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Button Whatsapp -->
  <a href="https://api.whatsapp.com/send?phone=628112632799&text=" class="btn btn-warning" target="_blank" style="position: fixed;
	right: 70px;
	bottom: 15px;
  height :40px; z-index:99"><i class="bi bi-whatsapp" style="margin-right: 5px;"></i>Hubungi Kami</a>

  <!-- Vendor JS Files -->
  <script src="<?php echo base_url() . 'assets/vendor/purecounter/purecounter_vanilla.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/aos/aos.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/bootstrap/js/bootstrap.bundle.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/glightbox/js/glightbox.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/isotope-layout/isotope.pkgd.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/swiper/swiper-bundle.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/waypoints/noframework.waypoints.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/vendor/php-email-form/validate.js' ?>"></script>
  <script>
    function refreshCourse() {
      let inputSearch = $('.value-search').val();

      if (inputSearch === '') {
        getCourse('https://stufast.id/api/course/author/filter/course/title/2?title=');
        getTraining('https://stufast.id/api/course/author/filter/training/title/2?title=');
      } else {
        getCourse('https://stufast.id/api/course/author/filter/course/title/2?title=' + inputSearch);
        getTraining('https://stufast.id/api/course/author/filter/training/title/2?title=' + inputSearch);
      }
    }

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
                                            <div class="w-100 d-flex position-absolute bottom-0 mb-1" style="justify-content: right">
                                                <label class="flex-shrink-0 px-3 py-1">
                                                    <div class="old-price formatPrice">Rp ` + formatRupiah(data.old_price) + `</div>
                                                    <span class="new-price formatPrice">Rp ` + formatRupiah(data.new_price) + `</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div style="padding: 18px;">
                                            <span class="category">` + data.category[0].name + `</span>
                                            <h5 class="mt-2 mb-3 cursor-pointer title" data-id="` + data.course_id + `">` + data.title + `</h5>
                                            <button class="btn btn-warning" id="btn-buy" style="width: 81%; ">Buy Course</button>
                                            <button class="btn btn-outline-warning" id="btn-cart"><i class="bi bi-cart-plus-fill" style="color: #000"></i></button>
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

    function getTraining(url) {
      $.ajax({
        url: url,
        type: 'GET',
        dataType: 'json',
        success: function(result) {
          $('#card-list-training').html('');

          let countData = result.length;
          if (countData > 0) {
            $.each(result, function(i, data) {
              $('#card-list-training').append(`
                                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="course-item shadow">
                                        <div class="position-relative overflow-hidden cursor-pointer thumbnail" data-id="` + data.course_id + `">
                                        <img class="img-fluid" src="<?php echo base_url() . 'assets/img/course/training.png' ?>" />
                                            <div class="w-100 d-flex position-absolute bottom-0 mb-1" style="justify-content: right">
                                                <label class="flex-shrink-0 px-3 py-1">
                                                    <div class="old-price formatPrice">Rp ` + formatRupiah(data.old_price) + `</div>
                                                    <span class="new-price formatPrice">Rp ` + formatRupiah(data.new_price) + `</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div style="padding: 18px;">
                                            <span class="category">` + data.category[0].name + `</span>
                                            <h5 class="mt-2 mb-3 cursor-pointer title" data-id="` + data.course_id + `">` + data.title + `</h5>
                                            <button class="btn btn-warning w-100" id="btn-buy">Request Training</button>
                                        </div>
                                    </div>
                                </div>
                            `);
            });
          } else {
            $('#card-list-training').append(`
                            <div class="d-flex justify-content-center">   
                                <div class="alert alert-warning w-50 text-center br-20" role="alert">
                                    Sorry, keyword you are looking for the training was not found.<br>
                                    Please try using another keyword.
                                </div>
                            </div> 
                        `);
          }

          $('#training .course-item .thumbnail, #training .course-item .title').click(function() {
            let id = $(this).data('id');

            window.location.href = "<?php echo base_url() . 'learning/detail_training/' ?>" + id;
          })

          $('#btn-buy').click(function() {
            window.location.href = "<?php echo base_url() . 'signin' ?>";
          })
        },
        error: function(result, ajaxOptions, thrownError) {
          $('#card-list-training').html('');

          $('#card-list-training').append(`
                        <div class="d-flex justify-content-center">   
                            <div class="alert alert-warning w-50 text-center br-20" role="alert">
                                Sorry, the training is not available at this time.<br>
                                Please try again in a few moments.
                            </div>
                        </div> 
                    `);
        }
      })
    }

    $(document).ready(function() {
      getCourse('https://stufast.id/api/course/author/3');
      getTraining('https://stufast.id/api/course/filter/training/3');
    })

    $('.btn-category-course').click(function() {
      let category = $(this).data('id');

      $('.btn-category-course').removeClass('active');
      $(this).addClass('active');

      getCourse('https://stufast.id/api/course/author/filter/course/category/3?cat=' + category);
      getTraining('https://stufast.id/api/course/author/filter/training/category/3?cat=' + category);
    })

    $('.btn-submit-search').click(function() {
      $('.btn-category-course').removeClass('active');
      $('.btn-category-course.semua').addClass('active');

      refreshCourse();
    })

    $('.value-search').on('keypress', function(e) {
      if (e.which == 13) {
        $('.btn-category-course').removeClass('active');
        $('.btn-category-course.semua').addClass('active');

        refreshCourse();
      }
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

  <!-- javaScrip-->

  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js"></script>
  <script src="https://code.iconify.design/iconify-icon/1.0.1/iconify-icon.min.js"></script>

  <!-- Template Main JS File -->
  <script src="<?php echo base_url() . 'assets/js/main.js' ?>"></script>

  <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

  <!-- Swiper JS -->
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>


</body>

</html>