<?php
include 'config.php';

$id         = $_POST['id'];
$nama       = mysqli_real_escape_string($conn, $_POST['nama']);
$deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$harga      = mysqli_real_escape_string($conn, $_POST['harga']);
$kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
$status     = mysqli_real_escape_string($conn, $_POST['status']);

$old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM produk WHERE id='$id'"));
$gambarLama = $old['gambar'];

if (!empty($_FILES['gambar']['name'])) {

    $targetDir = "uploads/";
    $fileExt = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];

    if (!in_array($fileExt, $allowed)) {
        echo "<script>alert('Format gambar tidak valid!'); history.back();</script>";
        exit;
    }

    $gambarBaru = time() . "_" . $_FILES['gambar']['name'];
    move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetDir . $gambarBaru);

} else {
    $gambarBaru = $gambarLama;
}

$query = "
    UPDATE produk SET 
        nama='$nama',
        deskripsi='$deskripsi',
        harga='$harga',
        kategori='$kategori',
        gambar='$gambarBaru',
        status='$status'
    WHERE id='$id'
";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Produk berhasil diperbarui!'); window.location='produk.php';</script>";
} else {
    echo "<script>alert('Gagal update produk!'); history.back();</script>";
}
?>
