<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit(); }
include '../connection.php';
$id = $_POST['id'];
$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$gambar = $_FILES['gambar']['name'];

if ($gambar != "") {
    $tmp = $_FILES['gambar']['tmp_name'];
    $path = "../uploads/galeri/".$gambar;
    move_uploaded_file($tmp, $path);

    $sql = "UPDATE galeri SET judul='$judul', deskripsi='$deskripsi', gambar='$gambar' WHERE id=$id";
} else {
    $sql = "UPDATE galeri SET judul='$judul', deskripsi='$deskripsi' WHERE id=$id";
}

mysqli_query($conn, $sql);
header("Location: admin_galeri.php");
