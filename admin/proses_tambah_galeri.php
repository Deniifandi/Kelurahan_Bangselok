<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit(); }
include '../connection.php';

$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$gambar = $_FILES['gambar']['name'];

if ($gambar != "") {
    $tmp = $_FILES['gambar']['tmp_name'];
    $path = "../../uploads/galeri/".$gambar;
    move_uploaded_file($tmp, $path);
}

mysqli_query($conn, "INSERT INTO galeri (judul, deskripsi, gambar, tanggal_upload) 
                     VALUES ('$judul', '$deskripsi', '$gambar', NOW())");

header("Location: index.php");
