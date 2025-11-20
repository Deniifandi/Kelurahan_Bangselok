<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}
include '../connection.php';

if (isset($_POST['simpan'])) {
    // Ambil data dari form
    $hero_title    = mysqli_real_escape_string($conn, $_POST['hero_title']);
    $hero_subtitle = mysqli_real_escape_string($conn, $_POST['hero_subtitle']);
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);
    $kontak_email  = mysqli_real_escape_string($conn, $_POST['kontak_email']);
    $kontak_telp   = mysqli_real_escape_string($conn, $_POST['kontak_telp']);
    $whatsapp      = mysqli_real_escape_string($conn, $_POST['whatsapp']);
    $fax           = mysqli_real_escape_string($conn, $_POST['fax']);
    $facebook      = mysqli_real_escape_string($conn, $_POST['facebook']);
    $instagram     = mysqli_real_escape_string($conn, $_POST['instagram']);
    $twitter       = mysqli_real_escape_string($conn, $_POST['twitter']);
    $youtube       = mysqli_real_escape_string($conn, $_POST['youtube']);
    $discord       = mysqli_real_escape_string($conn, $_POST['discord']);
    $tiktok        = mysqli_real_escape_string($conn, $_POST['tiktok']);
    $snackvideo    = mysqli_real_escape_string($conn, $_POST['snackvideo']);

    // Pastikan ada data (jika belum ada -> insert, kalau sudah -> update)
    $cek = mysqli_query($conn, "SELECT * FROM pengaturan_website LIMIT 1");
    if (mysqli_num_rows($cek) > 0) {
        $data = mysqli_fetch_assoc($cek);
        $id = $data['id'];

        $sql = "UPDATE pengaturan_website SET 
                    hero_title    = '$hero_title',
                    hero_subtitle = '$hero_subtitle',
                    alamat        = '$alamat',
                    kontak_email  = '$kontak_email',
                    kontak_telp   = '$kontak_telp',
                    whatsapp      = '$whatsapp',
                    fax           = '$fax',
                    facebook      = '$facebook',
                    instagram     = '$instagram',
                    twitter       = '$twitter',
                    youtube       = '$youtube',
                    discord       = '$discord',
                    tiktok        = '$tiktok',
                    snackvideo    = '$snackvideo'
                WHERE id = $id";
    } else {
        $sql = "INSERT INTO pengaturan_website 
                (hero_title, hero_subtitle, alamat, kontak_email, kontak_telp, whatsapp, fax, facebook, instagram, twitter, youtube, discord, tiktok, snackvideo) 
                VALUES 
                ('$hero_title','$hero_subtitle','$alamat','$kontak_email','$kontak_telp','$whatsapp','$fax','$facebook','$instagram','$twitter','$youtube','$discord','$tiktok','$snackvideo')";
    }

    // Eksekusi query
    mysqli_query($conn, $sql);

    // Redirect dengan pesan sukses
    header("Location: admin_pengaturan.php?success=1");
    exit;
} else {
    header("Location: admin_pengaturan.php");
    exit;
}
?>
