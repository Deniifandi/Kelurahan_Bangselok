<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../login.php"); 
    exit; 
}
include '../connection.php';

if (isset($_POST['judul']) && isset($_POST['isi'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi   = mysqli_real_escape_string($conn, $_POST['isi']);
    $gambar = $_FILES['gambar']['name'];

    $namaFile = null;

    if ($gambar != "") {
        $tmp = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($gambar, PATHINFO_EXTENSION);
        $namaFile = "berita_" . time() . "." . $ext;

        // Path folder upload
        $targetDir = "../uploads/berita/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // buat folder jika belum ada
        }

        move_uploaded_file($tmp, $targetDir . $namaFile);
    }

    // Simpan ke database
    if ($namaFile) {
        $sql = "INSERT INTO berita (judul, isi, gambar, tanggal) 
                VALUES ('$judul', '$isi', '$namaFile', NOW())";
        mysqli_query($conn, $sql);
    }

    header("Location: berita_admin.php");
    exit;
} else {
    echo "<script>alert('Form tidak lengkap!'); window.location='admin_tambah_berita.php';</script>";
}
?>
