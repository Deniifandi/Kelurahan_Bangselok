<?php
session_start();
include '../connection.php';

header('Content-Type: application/json');

// cek login
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak!']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $targetDir = "../uploads/galeri/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $fileName = time() . "_" . uniqid() . "." . $ext;
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
            $sql = "INSERT INTO galeri (judul, gambar, tanggal) VALUES ('$judul', '$fileName', NOW())";
            if (mysqli_query($conn, $sql)) {
                echo json_encode(['status' => 'success', 'message' => '✅ Galeri berhasil ditambahkan!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => '❌ Gagal menyimpan ke database.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => '❌ Gagal upload file.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => '❌ File gambar wajib diunggah.']);
    }
}
?>
