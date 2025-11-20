<?php 
include 'template/header.php';
include '../db/connection.php';
 ?>
    <!-- header-start -->
        <header>
        <div class="header-area ">
            <div id="sticky-header" class="main-header-area white-bg">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-2 col-lg-2">
                            <div class="logo-img">
                                <a href="#">
                                    <img src="../img/Lambang_Kabupaten_Sumenep.png" alt="" width="55rem">
                                </a>
                            </div>
                        </div>
                        <div class="col-xl-7 col-lg-7">
                            <div class="main-menu d-none d-lg-block">
                                <nav>
                                    <ul id="navigation">
                                        <li><a href="../">Home</a></li>
                                        <li><a href="galeri.php">Galeri</a></li>
                                        <li><a href="sejarah.php">Sejarah</a></li>
                                        <li><a href="peta.php">Peta Desa</a></li>
                                        <li><a href="berita.php">Berita</a></li>
                                        <li><a href="hubungi.php">Hubungi</a></li>
                                        <li><a class="active" href="#">FAQ</a></li>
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
    <section class="breadcrumb overlay2 ptb200" style="background-image: url('../img/project.jpeg');">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 offset-lg-Background.jpeg">
                    <div class="breadcrumb_iner">
                        <div class="breadcrumb_iner_item">
                            <h2>FAQ</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-end -->

    <!-- faq-area-start -->
    <div class="faq-area">
        <div class="container">
            <div class="row">
                <div class="col-xl-10 offset-xl-1">
                    <div id="accordion">
                        <div class="card">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Apa itu Balai Kelurahan Bangselok?
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                data-parent="#accordion">
                                <div class="card-body">
                                    Balai Kelurahan Bangselok adalah kantor atau pusat pemerintahan tingkat kelurahan di Bangselok, sebuah kelurahan di Kecamatan Kota Sumenep, Kabupaten Sumenep, Jawa Timur. Secara sederhana, balai kelurahan adalah tempat di mana kegiatan administrasi pemerintahan kelurahan dan pelayanan publik untuk warga Bangselok dilakukan.
                                </div>
                            </div>
                        </div>
                         <div class="card">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        Visi Dan Misi?
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion"
                                style="">
                                <div class="card-body">
                                   Visi Kelurahan Bangselok adalah mewujudkan kelurahan yang maju, berbudaya, bersih, dan sejahtera melalui pelayanan publik yang prima dan partisipatif. Untuk mencapai visi tersebut, kelurahan menjalankan misi berupa peningkatan kualitas pelayanan kepada masyarakat yang cepat dan transparan, mendorong keterlibatan aktif warga dalam pembangunan, menciptakan lingkungan yang bersih dan hijau, mengembangkan potensi ekonomi lokal melalui pemberdayaan UMKM, serta mewujudkan tata kelola pemerintahan yang baik, terbuka, dan akuntabel dengan semangat gotong royong.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                        Bagaimana Kegiatanya?
                                    </button>
                                </h5>
                            </div>
                            
                            <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion"
                                style="">
                                <div class="card-body">
                                    Balai Kelurahan Bangselok aktif menyelenggarakan berbagai kegiatan yang melibatkan warga, termasuk acara sosial, keagamaan, dan pelayanan publik. Beberapa kegiatan rutin meliputi pertemuan dengan Lembaga Kemasyarakatan, pelatihan hidup sehat, serta layanan informasi dan pelayanan digital (Simpeldi). Selain itu, Balai Kelurahan juga menjadi pusat kegiatan peringatan hari besar nasional seperti HUT RI, termasuk bazar UMKM dan malam tumpengan. 
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingThree">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        Sejarah Balai Kelurahan Bangselok?
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                                data-parent="#accordion" style="">
                                <div class="card-body">
                                    Balai Kelurahan Bangselok adalah pusat administrasi dan pelayanan masyarakat untuk Kelurahan Bangselok, Kecamatan Kota Sumenep, Kabupaten Sumenep. Kelurahan ini memiliki sejarah yang kaya, terkait erat dengan masa lalu Kerajaan Sumenep, khususnya pada masa peralihan dinasti.
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- faq-area-start -->
    
    <!-- footer-start -->
    <footer class="footer-area bg-dark">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-sm-6 col-md-3 col-xl-4">
                    <div class="single-footer-widget footer_1">
                        <a href="index.html"> <img src="../img/Lambang_Kabupaten_Sumenep.png" alt="" width="50rem"> </a>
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
        </div>
        <div class="container-fluid">
            <center>
                <small>Copyright by Balai Kelurahan Bangselok &copy;2025 | Tugas Magang </small>
            </center>
        </div>
    </footer>
        <?php 
        include 'template/footer.php';
         ?>
    <!--end footer-->