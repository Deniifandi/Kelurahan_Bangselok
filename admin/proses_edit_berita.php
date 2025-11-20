<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }
include '../connection.php';

$id    = $_POST['id'];
$judul = $_POST['judul'];
$isi   = $_POST['isi'];
$gambar = $_FILES['gambar']['name'];

if ($gambar != "") {
    $tmp = $_FILES['gambar']['tmp_name'];
    $path = "../uploads/berita/".$gambar;
    move_uploaded_file($tmp, $path);

    $sql = "UPDATE berita SET judul='$judul', isi='$isi', gambar='$gambar' WHERE id=$id";
} else {
    $sql = "UPDATE berita SET judul='$judul', isi='$isi' WHERE id=$id";
}

mysqli_query($conn, $sql);
header("Location: berita_admin.php");
