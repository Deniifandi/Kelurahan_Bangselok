<?php
session_start();
include '../connection.php';

$response = ['status' => 'error', 'message' => 'Gagal menyimpan berita'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $tanggal = date("Y-m-d H:i:s");
    $gambar = '';

    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $namaFile = time() . '_' . rand(1000,9999) . '.' . $ext;
        $targetDir = $_SERVER['DOCUMENT_ROOT'] . "/Project Magang/uploads/galeri/berita/";
        $targetPath = $targetDir . $namaFile;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetPath)) {
            $gambar = $namaFile;
        } else {
            $response['message'] = 'Gagal upload gambar.';
            echo json_encode($response);
            exit;
        }
    }

    $query = mysqli_query($conn, "INSERT INTO berita (judul, isi, gambar, tanggal) VALUES ('$judul', '$isi', '$gambar', '$tanggal')");
    if ($query) {
        $response = ['status' => 'success', 'message' => 'Berita berhasil disimpan!'];
    }
}

echo json_encode($response);
