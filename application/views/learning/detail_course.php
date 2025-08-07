<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Detail Course</title>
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

    <script src="<?php echo base_url() . 'assets/js/materi.js' ?>"></script>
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
                    <li><a class="getstarted scrollto" style="background-color:#ffd200; color: #000; border: 2px solid #ffd200;" href="<?php echo base_url() . 'signin' ?>">Sign In</a></li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle" style="color: #fff"></i>
            </nav>
    </header>
    <!-- End Header -->

    <div class="heroes container">
        <div class="row">
            <div class="col-md-8 py-5">
                <span class="category"></span><br><br>
                <h2 class="title_course"><b>Design User Experience (UX) Untuk Pemula</b></h2>
            </div>
            <div class="col-md-4 py-5">
                <ol class="mt-3 pl-0">
                    <h3 class="old_price">Rp 350.000</h3>
                    <h2 class="new_price">Rp 299.000</h2>
                </ol>
            </div>
        </div>
    </div>

    <!--Videos-->
    <div class="videos container">
        <div class="row">
            <div class="col-md-7 py-1 ">
                <div class="box-head">
                    <img class="img-fluid" src="<?php echo base_url() . 'assets/img/course/online-course.png' ?>" style="width: 100%;height: 440px;">
                </div>
                <div class="intro ">
                    <h6>Instructor</h6>
                    <img src="<?php echo base_url() . 'assets/img/course/Rectangle1.svg' ?>" alt="" class="intro">
                    <h4>Faiz In'amurrohman</h4>
                </div>
            </div>

            <div class="col-md-5 py-1">
                <h3>
                    <center><b>Learning Materials</b></center>
                </h3>
                <div id="list-materi" class="videos accordion overflow-auto p-3 bg-light" style="max-width: 600px; max-height: 300px;">
                </div><br>

                <a href="<?php echo base_url() . 'signin' ?>">
                    <div class="aksi" style="margin-top:10px;">
                        <button class="btn btn-outline-warning w-100" style="margin-left:0px; color:#000">
                            <b>Add to Cart</b><i class="fa fa-sharp fa-solid fa-cart-plus ms-2"></i>
                        </button>
                        <button class="btn btn-warning w-100 mt-2 btn-beli" style="margin-left:0px"><b>Buy Course</b></button>
                    </div>
                </a>

            </div>
        </div>
    </div>
    <br>

    <!--Text Deskripsi-->
    <div class="text container">
        <h5>About Course</h5>
        <hr style="width: 150px; height:5px; color:#ffd200">
        <p class="desc">
            Lorem ipsum dolor sit, amet consectetur adipisicing elit. Facere dolore quo modi sint suscipit vel minima? Optio deleniti repellendus, nostrum nisi rem ratione repellat obcaecati enim id dicta, beatae dolores?Lorem ipsum dolor sit amet, consectetur adipisicing elit.
            Mollitia voluptatum recusandae officiis optio hic omnis reiciendis possimus ab similique dolor.
            Consectetur exercitationem officiis at impedit quisquam facere dolor quas aliquid!
        </p><br>
        <h6><i>Key Takeways :</i></h6>
        <p class="key">
            Key Takeways API
        </p>
    </div>

    <!-- Courses Start -->
    <div class="container py-5">
        <div class="other d-flex">
            <h5 class="align-item-justify">Other Course</h5>
        </div>

        <div class="row g-4" id="other-course"></div>
    </div>
    <!-- Courses End -->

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

        function getCourse(url) {
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(result) {
                    $('#other-course').html('');

                    let countData = result.length;
                    if (countData > 0) {
                        $.each(result, function(i, data) {
                            $('#other-course').append(`
                                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="course-item shadow">
                                        <div class="position-relative overflow-hidden cursor-pointer thumbnail" id="data-thumbnail" data-id="` + data.course_id + `">
                                            <img class="img-fluid"  src="<?php echo base_url() . 'assets/img/course/online-course.png' ?>" />
                                            <div class="w-100 d-flex position-absolute bottom-0 mb-2" style="justify-content: right">
                                                <label class="flex-shrink-0 px-3 py-1">
                                                    <div class="old-price formatPrice">Rp ` + formatRupiah(data.old_price) + `</div>
                                                    <span class="new-price formatPrice">Rp ` + formatRupiah(data.new_price) + `</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div style="padding: 18px;">
                                            <span class="category">` + data.category + `</span>
                                            <h5 class="mt-2 mb-3 cursor-pointer title" id="data-title" data-id="` + data.course_id + `">` + data.title + `</h5>
                                            <button class="btn btn-warning" id="btn-buy" style="width: 81%; color: #000">Buy Course</button>
                                            <button class="btn btn-outline-warning" id="btn-cart"><i class="bi bi-cart-plus-fill" style="color:#000"></i></button>
                                        </div>
                                    </div>
                                </div>
                            `);
                        });
                    } else {
                        $('#other-course').append(`
                            <div class="d-flex justify-content-center">   
                                <div class="alert alert-warning w-50 text-center br-20" role="alert">
                                    Sorry, keyword you are looking for the course was not found.<br>
                                    Please try using another keyword.
                                </div>
                            </div> 
                        `);
                    }

                    $('#course .course-item .thumbnail, #course .course-item .title, #data-title, #data-thumbnail').click(function() {
                        let id = $(this).data('id');

                        window.location.href = "<?php echo base_url() . 'learning/detail_course/' ?>" + id;
                    })

                    $('#btn-buy, #btn-cart').click(function() {
                        window.location.href = "<?php echo base_url() . 'signin' ?>";
                    })
                },
                error: function(result, ajaxOptions, thrownError) {
                    $('#other-course').html('');

                    $('#other-course').append(`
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

    <?php $this->load->view('footer'); ?>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Button Whatsapp -->
    <a href="https://api.whatsapp.com/send?phone=628112632799&text=" class="btn btn-warning" target="_blank" style="position: fixed; right: 70px; bottom: 15px; height :40px; z-index:99"><i class="bi bi-whatsapp" style="margin-right: 5px;"></i>Hubungi Kami</a>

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
    <script src="<?php echo base_url() . 'assets/js/script.js' ?>"></script>
    <script src=" https://ajax.googleapis.com/ajax/libs/jquery/1.6.1/jquery.min.js"></script>


</body>

</html>