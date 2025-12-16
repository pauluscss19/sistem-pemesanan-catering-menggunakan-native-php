<?php
session_start();
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Method not allowed";
    exit;
}

$order_id  = (int)($_POST['order_id'] ?? 0);
$jenis     = strtoupper(trim($_POST['jenis'] ?? 'DP')); // DP / PELUNASAN
$deskripsi = trim($_POST['deskripsi'] ?? '');

if ($order_id <= 0) {
    echo "Order tidak valid.";
    exit;
}

// 1) ambil data order dari pemesanan_user
$stmt = $conn->prepare("SELECT * FROM pemesanan_user WHERE id=? LIMIT 1");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$res = $stmt->get_result();
$order = $res ? $res->fetch_assoc() : null;
$stmt->close();

if (!$order) {
    echo "Order tidak ditemukan.";
    exit;
}

// validasi jenis
if ($jenis !== 'DP' && $jenis !== 'PELUNASAN') {
    echo "Jenis pembayaran tidak valid.";
    exit;
}

// 2) validasi file
if (!isset($_FILES['bukti']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK) {
    echo "File bukti belum dipilih / gagal upload.";
    exit;
}

$fileTmp  = $_FILES['bukti']['tmp_name'];
$fileName = $_FILES['bukti']['name'];
$fileSize = (int)$_FILES['bukti']['size'];

$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','webp'];

if (!in_array($ext, $allowed, true)) {
    echo "Format file harus JPG/JPEG/PNG/WEBP.";
    exit;
}
if ($fileSize > 2 * 1024 * 1024) {
    echo "Ukuran file maksimal 2MB.";
    exit;
}

// 3) simpan file ke folder uploads/
$uploadDir = __DIR__ . "/uploads";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$newFileName = "bukti_{$jenis}_order{$order_id}_" . time() . "." . $ext;
$targetPath  = $uploadDir . "/" . $newFileName;

if (!move_uploaded_file($fileTmp, $targetPath)) {
    echo "Gagal menyimpan file.";
    exit;
}

// path yang disimpan ke DB (untuk ditampilkan nanti)
$dbFilePath = "uploads/" . $newFileName;

// 4) simpan ke tabel pembayaran
// Struktur tabel pembayaran kamu: id, nama, email, telepon, alamat, catatan, tanggal, bukti, status
// Kita isi catatan = "DP: deskripsi" / "PELUNASAN: deskripsi"
$catatan = $jenis . ": " . $deskripsi;
$status_bukti = "pending"; // nanti admin verifikasi

$stmt = $conn->prepare("
    INSERT INTO pembayaran (nama, email, telepon, alamat, catatan, tanggal, bukti, status)
    VALUES (?, ?, ?, ?, ?, NOW(), ?, ?)
");

if (!$stmt) {
    echo "Prepare pembayaran gagal: " . $conn->error;
    exit;
}

$stmt->bind_param(
    "sssssss",
    $order['nama_pemesan'],
    $order['email'],
    $order['telepon'],
    $order['alamat'],
    $catatan,
    $dbFilePath,
    $status_bukti
);

if (!$stmt->execute()) {
    $stmt->close();
    echo "Gagal menyimpan pembayaran: " . $conn->error;
    exit;
}
$stmt->close();

// 5) update status order -> supaya step naik
if ($jenis === 'DP') {
    $newStatus = "menunggu_verifikasi_dp";
} else {
    $newStatus = "menunggu_verifikasi_pelunasan";
}

$stmt = $conn->prepare("UPDATE pemesanan_user SET status=? WHERE id=?");
$stmt->bind_param("si", $newStatus, $order_id);
$stmt->execute();
$stmt->close();

// 6) redirect balik ke halaman status (step langsung berubah)
header("Location: status_pesanan.php?id={$order_id}&upload=success");
exit;
