<?php
include 'config.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Update status menjadi Verified
mysqli_query($conn, "UPDATE pembayaran SET status='Verified' WHERE id='$id'");

// Kembali ke halaman verifikasi
header("Location: verivikasi.php");
exit();
?>
