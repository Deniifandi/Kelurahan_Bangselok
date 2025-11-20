<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit(); }
include '../connection.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM kritik_saran WHERE id=$id");

header("Location: pesan_masuk.php");
