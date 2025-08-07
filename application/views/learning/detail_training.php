<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Detail Training - PT Baracipta Esa Engineering</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Icons -->
  <link href="<?php echo base_url() . 'assets/img/Logo-BEE-1.png' ?>" rel="icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

  <!-- Template Main CSS File -->
  <link href="<?php echo base_url() . 'assets/css/style.css' ?>" rel="stylesheet">

  <!-- ===== Fontawesome CDN Link ===== -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <!-- Fontawesome CDN Link -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      line-height: 1.5;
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

    .section-title h2::after {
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

    .course-item .category,
    .heroes .category {
      background: #26292a;
      font-size: 15px;
      border-radius: 10px 0 10px 0;
      padding: 5px 10px;
      color: #fff;
    }

    .heroes .category {
      font-size: 17px;
      padding: 5px 15px;
    }
  </style>
</head>

<body>
  <!-- ======= Header ======= -->
  <header id="header" class="d-flex">
    <div class="container-xxl d-flex align-items-center justify-content-between">
      <h1 class="logo mb-0">
        <a href="<?php echo base_url()  ?>"><img src="<?php echo base_url() . 'assets/img/Logo-BEE.png' ?>" alt="" style="max-height: 55px;"></a>
      </h1>
      <nav id="navbar" class="navbar pr-0">
        <ul>
          <li><a class="nav-link scrollto active" href="<?php echo base_url() . 'learning#course' ?>">Course</a></li>
          <li><a class="nav-link scrollto" href="<?php echo base_url() . 'learning#training' ?>">Training</a></li>
          <li><a class="nav-link scrollto" href="<?php echo base_url() . 'learning#implementation' ?>">Implementation</a></li>
          <li><a class="nav-link scrollto" href="<?php echo base_url() . 'learning#faq' ?>">FAQ</a></li>

          <li><a class="getstarted scrollto" style="background-color:#ffd200;color: #000;border: 2px solid #ffd200;" href="<?php echo base_url() . 'signin' ?>">Sign In</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle" style="color: #fff"></i>
      </nav>
  </header>
  <!-- End Header -->

  <div class="heroes container-xxl">
    <div class="row" style="height: 185px;">
      <div class="col-md-6 py-5">
        <span class="category"></span><br><br>
        <h2 class="title_course"></h2>
      </div>
      <div class="col-md-6 py-5 text-center">
        <ol class="mt-3 pl-0">
          <h3 class="old_price"></h3>
          <h2 class="new_price"></h2>
        </ol>
      </div>
    </div>
  </div>

  <div class="container-xxl">
    <div class="row">
      <div class="col-md-6">
        <div class="box-head">
          <img class="img-fluid" src="<?php echo base_url() . 'assets/img/course/training.png' ?>" />
        </div>
      </div>

      <div class="col-md-6">
        <h4 class="title-about">About Training</h4>
        <p class="desc" style="text-align:justify"></p><br>
        <h5>Key Takeways:</h5>
        <p class="key" style="text-align:justify"></p><br>
        <div class="aksi mt-3">
          <button class="btn btn-primary w-100 mt-2" id="btn-buy">Request Training Now</button>
        </div>
      </div>
    </div>
  </div>

  <div class="container-xxl py-5">
    <div class="other d-flex">
      <h5 class="title-other align-item-justify mb-5">Other Training</h5>
    </div>
    <div class="row g-4" id="card-list-training"></div>

  </div>

  <script>
    function number_format(number, decimals, dec_point, thousands_point) {
      if (number == null || !isFinite(number)) {
        throw new TypeError("number is not valid");
      }

      if (!decimals) {
        var len = number.toString().split('.').length;
        decimals = len > 1 ? len : 0;
      }

      if (!dec_point) {
        dec_point = '.';
      }

      if (!thousands_point) {
        thousands_point = ',';
      }

      number = parseFloat(number).toFixed(0);

      number = number.replace(".", dec_point);

      var splitNum = number.split(dec_point);
      splitNum[0] = splitNum[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousands_point);
      number = splitNum.join(dec_point);

      return number;
    }

    $(document).ready(function() {
      var id = window.location.pathname.split('/').pop();
      var url = 'https://stufast.id/api/course/detail/' + id;
      $.ajax({
        url: url,
        type: 'GET',
        dataType: 'JSON',
        success: function(result) {
          console.log(result);

          $('.old_price').html('Rp ' + number_format(result.old_price, 0, ",", "."));
          $('.new_price').html('Rp ' + number_format(result.new_price, 0, ",", "."));
          $('.title_course').html(result.title);
          $('.desc').html(result.description);
          $('.key').html(result.key_takeaways);
          $('.category').html(result.category);
        }
      })
    })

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
                                        <div class="position-relative overflow-hidden cursor-pointer thumbnail" id="data-thumbnail" data-id="` + data.course_id + `">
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
                                            <h5 class="mt-2 mb-3 cursor-pointer title" id="data-title" data-id="` + data.course_id + `">` + data.title + `</h5>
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

          $('#training .course-item .thumbnail, #training .course-item .title, #data-title, #data-thumbnail').click(function() {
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
      getTraining('https://stufast.id/api/course/filter/training/3');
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

  <?php $this->load->view('footer'); ?>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
  <script src="<?php echo base_url() . 'assets/js/main.js' ?>"></script>
</body>

</html>