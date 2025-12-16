<?php
include 'config.php';
session_start();

// ambil id dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("ID pesanan tidak valid.");
}

// ====== HANDLE UPDATE STATUS ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $newStatus = $_POST['status'] ?? '';

    // daftar status yang diizinkan (sesuaikan dengan enum status kamu)
    $allowed = [
        'belum_bayar',
        'verify_dp',
        'diproses',
        'dikirim',
        'pelunasan',
        'verify_pelunasan',
        'selesai'
    ];

    if (!in_array($newStatus, $allowed, true)) {
        die("Status tidak valid.");
    }

    $stmt = mysqli_prepare($conn, "UPDATE pemesanan_user SET status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $newStatus, $id);
    mysqli_stmt_execute($stmt);

    header("Location: lihat_pesanan.php?id=".$id);
    exit;
}

// ====== HANDLE DELETE PESANAN ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $stmt = mysqli_prepare($conn, "DELETE FROM pemesanan_user WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: pesanan.php");
    exit;
}

// ====== AMBIL DATA PESANAN ======
$stmt = mysqli_prepare($conn, "SELECT * FROM pemesanan_user WHERE id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$pesanan = mysqli_fetch_assoc($res);

if (!$pesanan) {
    die("Data pesanan tidak ditemukan.");
}

// hitung total
$harga  = (int)($pesanan['harga'] ?? 0);
$jumlah = (int)($pesanan['jumlah'] ?? 0);
$total  = $harga * $jumlah;

// label status untuk tampilan
$statusText = [
    'belum_bayar'      => 'Belum Bayar',
    'verify_dp'        => 'Verify DP Pembayaran',
    'diproses'         => 'Sedang Diproses',
    'dikirim'          => 'Dikirim',
    'pelunasan'        => 'Pelunasan',
    'verify_pelunasan' => 'Verify Pelunasan',
    'selesai'          => 'Selesai'
];

$currentStatus = $pesanan['status'] ?? 'belum_bayar';
$currentLabel  = $statusText[$currentStatus] ?? $currentStatus;

// warna badge status (opsional)
$statusColor = [
    'belum_bayar'      => '#dc2626',
    'verify_dp'        => '#f59e0b',
    'diproses'         => '#2563eb',
    'dikirim'          => '#16a34a',
    'pelunasan'        => '#7c3aed',
    'verify_pelunasan' => '#ea580c',
    'selesai'          => '#6b7280'
];
$badgeColor = $statusColor[$currentStatus] ?? '#16a34a';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { background: #FBEEC4; font-family: Poppins, sans-serif; }
        .main { margin-left: 260px; margin-top: 90px; padding: 20px 30px; }
        .container-detail { background: #F7E5D0; padding: 25px 30px; border-radius: 10px; }
        .breadcrumb { font-size: 14px; color: #7A1E1E; margin-bottom: 25px; }
        .info-grid { background: #FAECE4; padding: 25px; border-radius: 10px; display: grid; grid-template-columns: 300px 1fr; gap: 25px; }
        .product-card { background: white; padding: 10px; border-radius: 10px; text-align: center; }
        .product-title { margin-top: 8px; font-weight: bold; font-size: 15px; }
        .product-price { font-size: 14px; margin-top: 2px; }
        .info-table td { padding: 6px 0; font-size: 15px; }
        .info-table td:nth-child(1) { width: 160px; color: #7A1E1E; font-weight: 600; }
        .info-table td:nth-child(2) { color: #7A1E1E; border-bottom: 1px solid #7A1E1E; }
        .status-box { width:100%; max-width:950px; min-width:800px; min-height:250px; background:#fff; border:2px solid #7A1E1E; border-radius:20px; padding:32px 40px; margin: 40px auto 0 auto; }
        .status-label { display:inline-block; padding:5px 12px; border-radius:5px; color:white; font-size:14px; margin-bottom:15px; }
        select { width:100%; padding:12px; border:1px solid #8b1a1a; border-radius:8px; margin-bottom:20px; font-size:14px; }
        .right-info { margin-left:40px; margin-top:40px; }
        .btn-delete { background:#6B1E1E; border:none; padding:12px 25px; color:white; border-radius:6px; font-size:14px; cursor:pointer; }
        .btn-save { background:#7A1E1E; border:none; padding:12px 25px; color:white; border-radius:6px; font-size:14px; cursor:pointer; }
        .btn-delete:hover, .btn-save:hover { opacity:.85; }
        .button-row { display:flex; gap:12px; margin-top:10px; }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="w-64 bg-red-900 text-white h-screen p-6 flex flex-col gap-6 fixed left-0 top-0 z-50">
    <h2 class="text-2xl font-bold mb-4">Admin Panel</h2>
    <nav class="flex flex-col gap-4">
        <a class="flex items-center gap-3 hover:text-gray-300" href="dashboard.php">
            <img src="iconutama/icondashboard.png" class="w-6 h-6" /> Dashboard
        </a>
        <a class="flex items-center gap-3 hover:text-gray-300" href="verivikasi.php">
            <img src="iconutama/iconveriv.png" class="w-6 h-6" /> Verifikasi Pembayaran
        </a>
        <a class="flex items-center gap-3 hover:text-gray-300" href="pesanan.php">
            <img src="iconutama/iconpesanan.png" class="w-6 h-6" /> Kelola Pesanan
        </a>
        <a class="flex items-center gap-3 hover:text-gray-300" href="produk.php">
            <img src="iconutama/iconproduk.png" class="w-6 h-6" /> Kelola Produk
        </a>
        <a class="flex items-center gap-3 hover:text-gray-300" href="laporan.php">
            <img src="iconutama/iconlaporan.png" class="w-6 h-6" /> Laporan Penjualan
        </a>
        <a class="flex items-center gap-3 hover:text-gray-300" href="profile.php">
            <img src="iconutama/iconprofile.png" class="w-6 h-6" /> Profile Admin
        </a>
        <a class="flex items-center gap-3 hover:text-gray-300" href="ulasan.php">
            <img src="iconutama/iconulasan.png" class="w-6 h-6" /> Rekap Ulasan
        </a>
        <a class="flex items-center gap-3 hover:text-gray-300" href="logout.php">
            <img src="iconutama/iconlogout.png" class="w-6 h-6" /> Keluar
        </a>
    </nav>
</aside>

<!-- NAVBAR -->
<header class="bg-white shadow flex justify-between items-center px-8 py-2 fixed top-0 left-64 right-0 z-40">
    <div class="flex items-center gap-6">
        <button class="text-[#722424] text-2xl">☰</button>
        <img src="iconutama/logoatas.png" class="h-12 object-contain" />
    </div>
    <div class="flex items-center gap-6">
        <input type="text" placeholder="Cari produk.." class="border border-[#722424] rounded-full px-4 py-1 w-60 text-sm text-[#722424] focus:outline-none" />
        <div class="w-10 h-10 flex items-center justify-center">
            <svg viewBox="0 0 21 21" class="w-10 h-10">
                <circle cx="12" cy="7" r="3" fill="#722424"/>
                <path d="M12 12c-4 0-6 2-6 4v1h12v-1c0-2-2-4-6-4z" fill="#722424"/>
            </svg>
        </div>
    </div>
</header>

<!-- MAIN CONTENT -->
<div class="main">
    <div class="container-detail">
        <h1 class="text-3xl font-bold text-[#7A1E1E]">Detail Pesanan</h1>
        <div class="breadcrumb">Admin / Kelola Pesanan / Detail Pesanan</div>

        <div class="info-grid">

            <!-- PRODUK (pakai data dari DB) -->
            <div class="product-card">
                <!-- gambar masih statis karena tabel pemesanan_user tidak ada kolom gambar -->
                <img src="iconutama/nasikuning.png" class="w-full h-35 object-cover" />
                <div class="product-title"><?= htmlspecialchars($pesanan['nama_pesanan'] ?? '-') ?></div>
                <div class="product-price">
                    Rp<?= number_format($harga, 0, ',', '.') ?> x <?= (int)$jumlah ?>
                    <div class="mt-1 font-semibold">Total: Rp<?= number_format($total, 0, ',', '.') ?></div>
                </div>
            </div>

            <!-- INFORMASI UMUM -->
            <div class="right-info">
                <h3 class="text-[#7A1E1E] text-lg font-semibold mb-2">Informasi Umum Pesanan</h3>

                <table class="info-table">
                    <tr><td>Nomor Pesanan:</td><td>#<?= (int)$pesanan['id'] ?></td></tr>
                    <tr><td>Tanggal Pemesanan:</td><td><?= htmlspecialchars($pesanan['tanggal_pesan'] ?? '-') ?></td></tr>
                    <tr><td>Pemesan:</td><td><?= htmlspecialchars($pesanan['nama_pemesan'] ?? '-') ?></td></tr>
                    <tr><td>Kontak:</td><td><?= htmlspecialchars($pesanan['telepon'] ?? '-') ?></td></tr>
                    <tr><td>Alamat Pengiriman:</td><td><?= nl2br(htmlspecialchars($pesanan['alamat'] ?? '-')) ?></td></tr>
                </table>
            </div>
        </div>

        <!-- STATUS PESANAN -->
        <div class="status-box">
            <h3 style="color:#7A1E1E; font-weight:700;">Ubah Status Pesanan</h3>

            <p>Status Pesanan Saat Ini :</p>
            <span class="status-label" style="background: <?= htmlspecialchars($badgeColor) ?>;">
                <?= htmlspecialchars($currentLabel) ?>
            </span>

            <form method="POST">
                <input type="hidden" name="action" value="update_status">

                <p>Ubah Status Ke :</p>
                <select name="status" required>
                    <option value="">-- Pilih Status Pesanan --</option>
                    <?php foreach ($statusText as $key => $label): ?>
                        <option value="<?= $key ?>" <?= ($key === $currentStatus) ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="button-row">
                    <!-- DELETE -->
                    <button type="submit" name="action" value="delete" class="btn-delete"
                            onclick="return confirm('Yakin hapus pesanan ini?');">
                        Hapus Pesanan
                    </button>

                    <!-- SAVE -->
                    <button type="submit" class="btn-save">
                        Simpan Perubahan Status
                    </button>
                </div>
            </form>

        </div>

    </div>
</div>

</body>
</html>
