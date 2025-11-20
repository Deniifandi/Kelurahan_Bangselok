<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }
include '../connection.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM berita WHERE id=$id"));

// hapus gambar
if ($data['gambar'] && file_exists("../../uploads/galeri/berita/".$data['gambar'])) {
    unlink("../../uploads/galeri/berita/".$data['gambar']);
}

// hapus data
mysqli_query($conn, "DELETE FROM berita WHERE id=$id");
header("Location: index.php");
