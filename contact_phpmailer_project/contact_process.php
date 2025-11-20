<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $pesan = $_POST['pesan'];

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'deniifandi9.com'; // Ganti dengan SMTP server Anda
        $mail->SMTPAuth = true;
        $mail->Username = 'your_email@example.com'; // Ganti dengan email Anda
        $mail->Password = 'your_password';          // Ganti dengan password email
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom($email, $nama);
        $mail->addAddress('admin@example.com'); // Ganti dengan email admin

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "<strong>Nama:</strong> $nama<br><strong>Email:</strong> $email<br><strong>Pesan:</strong><br>$pesan";

        $mail->send();
        echo "Pesan berhasil dikirim.";
    } catch (Exception $e) {
        echo "Pesan gagal dikirim. Error: {$mail->ErrorInfo}";
    }
}
?>