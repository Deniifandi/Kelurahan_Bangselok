<?php 
session_start();
include '../db/connection.php';
include 'template/header.php';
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
                                       <li><a  href="galeri.php">galeri</a></li>
                                        <li><a href="sejarah.php">Sejarah</a></li>
                                        <li><a href="peta.php">Peta Desa</a></li>
                                        <li><a  class="active" href="#">Berita</a></li>
                                        <li><a href="hubungi.php">Hubungi</a></li>
                                        <li><a href="faq.php">FAQ</a></li>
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

<!-- Breadcrumb -->
<section class="breadcrumb overlay2 ptb200" style="background-image: url('../img/project.jpeg');">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 offset-lg-Background.jpeg">
                <div class="breadcrumb_iner">
                    <div class="breadcrumb_iner_item">
                        <h2>Informasi Terbaru Kelurahan Bangselok</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Daftar Berita -->
<div class="container mt-5">
    <h2 class="alert alert-success text-center mb-4">Informasi Kelurahan Bangselok</h2>
    <div class="row">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC");
        while ($data = mysqli_fetch_assoc($query)) :
        ?>
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100 border-0">
                <?php if (!empty($data['gambar'])): ?>
                    <img src="/Project Magang/uploads/galeri/berita/<?= htmlspecialchars($data['gambar']); ?>"
                         alt="<?= htmlspecialchars($data['judul']); ?>"
                         class="card-img-top"
                         style="height: 250px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                <?php endif; ?>
                <div class="card-body">
                    <!-- Judul Berita -->
                    <h5 class="card-title text-primary fw-bold mb-3">
                        <?= htmlspecialchars($data['judul']); ?>
                    </h5>

                    <!-- Isi Berita -->
                    <p class="card-text"> <?= substr(strip_tags($data['isi']), 0, 100); ?>...
                     <a href="detail_berita.php?id=<?= $data['id']; ?>">Lihat Selengkapnya</a>



                    <!-- Tanggal -->
                    <p class="text-muted mb-3" style="font-size: 0.9em;">
                        <i class="fa fa-calendar"></i>
                        <?= date('d M Y - H:i', strtotime($data['tanggal'])); ?>
                    </p>

                </div>
            </div>
        </div>
        <?php
 endwhile; ?>
    </div>
</div>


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
                <small>Copyright by Balai Kelurahan Bangselok &copy;2025 | Tugas Magang</small>
        </center>
            </div>
    </footer>
        <?php 
        include 'template/footer.php';
         ?>
    <!--end footer-->