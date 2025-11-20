<?php
session_start();
include '../connection.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$query = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ?");
mysqli_stmt_bind_param($query, "s", $username);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);

if ($admin = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: admin_dashboard.php");
        exit();
    } else {
        header("Location: login_admin.php?error=Password salah");
        exit();
    }
} else {
    header("Location: login_admin.php?error=Username tidak ditemukan");
    exit();
}
