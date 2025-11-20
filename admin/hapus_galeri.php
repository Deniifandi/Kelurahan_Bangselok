<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../login.php"); 
    exit; 
}
include '../connection.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id']; // cast biar aman dari SQL injection
    $query = mysqli_query($conn, "SELECT * FROM galeri WHERE id=$id");
    $data  = mysqli_fetch_assoc($query);

    if ($data) {
        // hapus file gambar kalau ada
        $filePath = "../uploads/galeri/kegiatan/" . $data['gambar'];
        if (!empty($data['gambar']) && file_exists($filePath)) {
            unlink($filePath);
        }

        // hapus data dari database
        mysqli_query($conn, "DELETE FROM galeri WHERE id=$id");
    }
}

// setelah hapus kembali ke halaman daftar galeri
header("Location: admin_galeri.php");
exit;
