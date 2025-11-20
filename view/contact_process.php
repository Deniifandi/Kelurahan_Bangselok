<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';
require '../db/connection.php'; // pastikan file ini berisi koneksi MySQL-mu

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama    = $_POST['nama'];
    $email   = $_POST['email'];
    $subjek  = $_POST['subject'];
    $isiPesan   = $_POST['pesan'];

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO pesan (nama, email, subject, pesan) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $email, $subjek, $isiPesan);
    $stmt->execute();

    // Kirim email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'deniifandi9@gmail.com';
        $mail->Password   = 'sqnmqsbjcanlxkqd'; // Ganti dengan App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('deniifandi9@gmail.com', 'Balai Kelurahan Bangselok');
        $mail->addAddress('deniifandi9@gmail.com'); // Admin/tujuan email

        $mail->isHTML(true);
        $mail->Subject = $subjek;
        $mail->Body    = "
            <strong>Nama:</strong> $nama<br>
            <strong>Email:</strong> $email<br>
            <strong>Pesan:</strong><br>$isiPesan
        ";

        $mail->send();
        echo "<script>alert('Pesan berhasil dikirim dan disimpan!'); window.location.href='hubungi.php';</script>";
    } catch (Exception $e) {
        echo "Pesan tidak dapat dikirim. Error: {$mail->ErrorInfo}";
    }
}
?>
