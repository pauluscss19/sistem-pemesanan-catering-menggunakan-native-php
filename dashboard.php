<?php
// Proteksi halaman (harus login)
session_start();
if (empty($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-yellow-100 flex">

<!-- TOP NAVBAR -->
<header class="bg-white shadow flex justify-between items-center px-8 py-2 fixed top-0 left-64 right-0 z-40">
    <div class="flex items-center gap-6">
        <img src="iconutama/logoatas.png" class="h-12 object-contain" />
    </div>

    <div class="flex items-center gap-6">
        <input type="text" placeholder="Cari produk.." 
               class="border border-[#722424] rounded-full px-4 py-1 w-60 text-sm text-[#722424] focus:outline-none"/>
        <div class="w-10 h-10 flex items-center justify-center">
            <svg viewBox="0 0 21 21" class="w-10 h-10">
                <circle cx="12" cy="7" r="3" fill="#722424"/>
                <path d="M12 12c-4 0-6 2-6 4v1h12v-1c0-2-2-4-6-4z" fill="#722424"/>
            </svg>
        </div>
    </div>
</header>
<!-- SIDEBAR -->
<aside class="w-64 bg-red-900 text-white h-screen p-6 flex flex-col gap-6 fixed left-0 top-0">
    <h2 class="text-2xl font-bold mb-4">Admin Panel</h2>

    <nav class="flex flex-col gap-4">
        <a class="flex items-center gap-3 hover:text-gray-300" href="dashboard.php">
            <img src="iconutama/icondashboard.png" class="w-6 h-6" />
            <span class="mt-1 font-semibold">Dashboard</span>
        </a>

        <a class="flex items-center gap-3 hover:text-gray-300" href="verivikasi.php">
            <img src="iconutama/iconveriv.png" class="w-6 h-6" />
            <span class="mt-1 font-semibold">Verivikasi Pembayaran</span>
        </a>

        <a class="flex items-center gap-3 hover:text-gray-300" href="pesanan.php">
            <img src="iconutama/iconpesanan.png" class="w-6 h-6" />
            <span class="mt-1 font-semibold">Kelola Pesanan</span>
        </a>

        <a class="flex items-center gap-3 hover:text-gray-300" href="produk.php">
            <img src="iconutama/iconproduk.png" class="w-6 h-6" />
            <span class="mt-1 font-semibold">Kelola Produk</span>
        </a>

        <a class="flex items-center gap-3 hover:text-gray-300" href="laporan.php">
            <img src="iconutama/iconlaporan.png" class="w-6 h-6" />
            <span class="mt-1 font-semibold">Laporan Penjualan</span>
        </a>

        <a class="flex items-center gap-3 hover:text-gray-300" href="profile.php">
            <img src="iconutama/iconprofile.png" class="w-6 h-6" />
            <span class="mt-1 font-semibold">Profil Admin</span>
        </a>

        <a class="flex items-center gap-3 hover:text-gray-300" href="ulasan.php">
            <img src="iconutama/iconulasan.png" class="w-6 h-6" />
            <span class="mt-1 font-semibold">Rekap Ulasan</span>
        </a>

        <!-- LOGOUT -->
        <a class="flex items-center gap-3 hover:text-gray-300" href="logout.php">
            <img src="iconutama/iconlogout.png" class="w-6 h-6" />
            <span class="mt-1 font-semibold">Keluar</span>
        </a>
    </nav>
</aside>

<!-- MAIN CONTENT -->
<main class="ml-64 w-full p-8">

    <!-- Page Title -->
    <header class="w-full flex items-center justify-between mb-8">
        <div class="text-xl font-semibold text-gray-700">Dashboard</div>

        <div class="flex items-center gap-4">
            <input type="text" placeholder="Cari produk.." class="border border-red-900 rounded-full px-4 py-1 focus:outline-none">
            <div class="text-red-900 text-2xl">👤</div>
        </div>
    </header>

    <p class="text-gray-600 mb-6">Admin / Dashboard</p>

    <!-- Card 1 -->
    <section class="bg-red-50 rounded-lg shadow p-6 mb-10">
        <h3 class="text-lg font-semibold text-red-900 mb-4">Yang Perlu Dilakukan</h3>

        <div class="grid grid-cols-4 gap-6 text-center text-red-900">
            <div>
                <p class="text-xl font-bold">0</p>
                <p>Baru</p>
            </div>
            <div>
                <p class="text-xl font-bold">0</p>
                <p>Verifikasi Pembayaran</p>
            </div>
            <div>
                <p class="text-xl font-bold">0</p>
                <p>Sedang Diproses</p>
            </div>
            <div>
                <p class="text-xl font-bold">0</p>
                <p>Dikirim</p>
            </div>
        </div>

        <div class="grid grid-cols-4 gap-6 mt-6 text-center text-red-900">
            <div>
                <p class="text-xl font-bold">0</p>
                <p>Pembayaran Lunas</p>
            </div>
            <div>
                <p class="text-xl font-bold">0</p>
                <p>Selesai</p>
            </div>
            <div>
                <p class="text-xl font-bold">0</p>
                <p>Review</p>
            </div>
            <div>
                <p class="text-xl font-bold">0</p>
                <p>Dibatalkan</p>
            </div>
        </div>
    </section>

    <!-- Card 2 -->
    <section class="bg-red-50 rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-red-900 mb-4">Statistik Pesanan</h3>

        <div class="grid grid-cols-2 gap-6 text-center text-red-900">
            <div>
                <p class="text-xl font-bold">0</p>
                <p>Total Pesanan</p>
            </div>
            <div>
                <p class="text-xl font-bold">0</p>
                <p>Ulasan Produk</p>
            </div>
        </div>
    </section>
</main>

</body>
</html>
