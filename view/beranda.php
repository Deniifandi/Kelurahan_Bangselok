<?php
// Tidak perlu session_start() jika tidak pakai session sama sekali
include '../connection.php'; // Karena connection.php ada di folder yang sama
$query = mysqli_query($conn, "SELECT * FROM beranda WHERE id = 1");
$data = mysqli_fetch_assoc($query);
?>


<!DOCTYPE>
<html class="no-js" lang="zxx">

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Sistem Informasi Balai Kelurahan Bangselok</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- <link rel="manifest" href="site.webmanifest"> -->
    <link rel="shortcut icon" type="image/x-icon" href="img/logo.png">
    <!-- Place favicon.ico in the root directory -->
    
    <!-- CSS here -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/themify-icons.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/slicknav.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style1.css">
    <!-- <link rel="stylesheet" href="css/responsive.css"> -->
</head>

<body>
    <!--[if lte IE 9]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
        <![endif]-->

    <!-- header-start -->
        <header>
        <div class="header-area ">
            <div id="sticky-header" class="main-header-area white-bg">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-2 col-lg-2">
                            <div class="logo-img">
                                <a href="#">
                                    <img src="img/Lambang_Kabupaten_Sumenep.png" alt="" width="55rem">
                                </a>
                            </div>
                        </div>
                        <div class="col-xl-7 col-lg-7">
                            <div class="main-menu d-none d-lg-block">
                                <nav>
                                    <ul id="navigation">
                                        <li><a class="active" href="beranda.php">Home</a></li>
                                        <li><a href="view/galeri.php">Galeri</a></li>
                                        <li><a href="view/sejarah.php">Sejarah</a></li>
                                        <li><a href="view/peta.php">Peta Desa</a></li>
                                        <li><a href="view/berita.php">Berita</a></li>
                                        <li><a href="view/hubungi.php">Hubungi</a></li>
                                        <li><a href="view/faq.php">FAQ</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        </div>
                        <div class="col-12">
                            <div class="mobile_menu d-block d-lg-none"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header-end -->

    <!-- breadcrumb-start -->
    <section class="breadcrumb overlay2 ptb200" style="background-image: url('img/WhatsApp Image 2025-07-16 at 06.38.54.jpeg'); ptb200;">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 offset-lg-Background.jpeg">
                    <div class="breadcrumb_iner">
                        <div class="breadcrumb_iner_item">
                            <h2>Sistem Informasi Balai Kelurahan Bangselok</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-end -->

    <!-- service-area-start -->
    <div class="service-area gray-bg">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="section-title text-center mb-65">
                    <h3>Balai Desa Kelurahan Bangselok</h3>
                    <hr>
                </div>
            </div>
            <div class="text-center">
                <div class="card border-success ">
                    <img src="img/project/1.jpg" alt="">
                        <div class="card-body">
                            <h5 class="card-title">Balai Kelurahan Bangselok</h5>
                            <p class="card-text">Balai Kelurahan Bangselok adalah balai desa yang ada di kecamatan Sumenep,Kab.Sumenep,Jawa Timur.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <!-- service-area-start -->
          <div class="service-area">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="section-title text-center mb-65">
                        <span>Visi</span>
                        <p>Menjadi kelurahan yang maju, berbudaya, dan sejahtera.</P>
                    </div>
                </div>     
        </div>
        <div class="service-area">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="section-title text-center mb-65">
                        <span>Misi</span>
                        <p>Meningkatkan kualitas pelayanan publik, Mendorong partisipasi masyarakat dalam pembangunan, Meningkatkan kebersihan dan lingkungan hijau, Mengembangkan ekonomi lokal dan pemberdayaan masyarakat, Menjaga transparansi dan akuntabilitas pemerintahan</P>
                    </div>
                </div>     
        </div>

        <div class="service-area">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="section-title text-center mb-65">
                        <span>Kegiatan</span>
                        <p>Balai Kelurahan Bangselok di Sumenep menjadi pusat berbagai kegiatan masyarakat. Beberapa kegiatan rutin yang diadakan antara lain pelatihan hidup sehat, acara peringatan hari besar seperti HUT RI, dan kegiatan sosial lainnya. Selain itu, Balai Kelurahan juga menjadi tempat untuk kegiatan seperti bazar UMKM dan Pesta Rakyat Sumekar yang menampilkan produk olahan hidroponik.</p> <p>Dengan berbagai kegiatan tersebut, Balai Kelurahan Bangselok berperan aktif dalam meningkatkan kesejahteraan dan partisipasi masyarakat.</p>
                    </div>
                </div>
                
        </div>
   
    <!-- project-area-end -->

    <!-- footer-start -->
    <footer class="footer-area bg-dark">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-sm-6 col-md-3 col-xl-4">
                    <div class="single-footer-widget footer_1">
                        <a href="index.html"> <img src="img/Lambang_Kabupaten_Sumenep.png" alt="" width="50rem"> </a>
                        <p  class="text-white">Kantor Balai Kelurahan Bangselok <br>
                            Jl. KH Sajad No.58, Mangso, Bangselok.Kec. Kota Sumenep, Kabupaten Sumenep, Jawa Timur. <br>69416
                        </p>
                        <div class="social-links">
                            <ul>
                                <li><a href="#"> <i class="fa fa-facebook"></i> </a></li>
                                <li><a href="#"> <i class="fa fa-twitter"></i> </a></li>
                                <li><a href="#"> <i class="fa fa-linkedin"></i> </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3 col-xl-3">
                    <div class="single-footer-widget footer_icon">
                        <div class="office-location">
                            <ul>
                                <li>
                                    <strong>Indonesia</strong>
                                    <strong>Jawa Timur,Indonesia <br>
                                        +012345</strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
            <center>
                <small>Copyright by Balai Kelurahan Bangselok &copy;2025 | Tugas Magang</small>
</center>
        </div>
</footer>
    </footer>
    
    <style type="text/css">
    body{
    background-color: lavender;
    }
    *{margin: 0; padding: 0}
    @keyframes autopopup {
        from {opacity: 0;margin-top:-200px;}
        to {opacity: 1;}
    }
    #close {
        background-color: rgba(64, 68, 65, 0.5);
        position: fixed;
        top:0;
        left:0;
        right:0;
        bottom:0;
        animation:autopopup 3.5s;
    }
    #close:target {
        -webkit-transition:all 1s;
        -moz-transition:all 1s;
        transition:all 1s;
        opacity: 0;
        visibility: hidden;
    }

    @media (min-width: 768px){
        .container-popup {
            width:40%;
            margin-bottom: 10px;
        }
    }
    @media (max-width: 767px){
        .container-popup {
            width:40%;
        }
    }
    .container-popup {
        position: relative;
        margin: auto;
        padding: 4px 3px;
        margin-bottom: 10px;
        background-color: #e1fff5;
        color: #333;
        border-radius: 8px;
    }
    .container-popup img {
        width: 100%
    }
    .close {
        position: absolute;
        top:3px;
        right:3px;
        background-color: #33898B;
        padding:7px 10px;
        font-size: 15px;
        text-decoration: none;
        line-height: 1;
        color:#fff;
    }
    </style>
    <!-- footer-end -->

    <!-- JS here -->
    <script src="js/vendor/modernizr-3.5.0.min.js"></script>
    <script src="js/vendor/jquery-1.12.4.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/isotope.pkgd.min.js"></script>
    <script src="js/ajax-form.js"></script>
    <script src="js/waypoints.min.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <script src="js/imagesloaded.pkgd.min.js"></script>
    <script src="js/scrollIt.js"></script>
    <script src="js/jquery.scrollUp.min.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/nice-select.min.js"></script>
    <script src="js/jquery.slicknav.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/plugins.js"></script>

    <!--contact js-->
    <script src="js/contact.js"></script>
    <script src="js/jquery.ajaxchimp.min.js"></script>
    <script src="js/jquery.form.js"></script>
    <script src="js/jquery.validate.min.js"></script>
    <script src="js/mail-script.js"></script>

    <script src="js/main.js"></script>

</body>

</html>