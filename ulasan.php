<?php
session_start();
include 'config.php';

// ================================
// AMBIL DATA ULASAN DARI DATABASE
// ================================
$query = "SELECT * FROM ulasan ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// ================================
// JIKA TABEL KOSONG → ISI DATA DEFAULT
// ================================
if (mysqli_num_rows($result) == 0) {

    $insert = "
        INSERT INTO ulasan (nama_produk, tanggal, rating, review) VALUES
        ('Nasi Kuning', '2025-10-23', 5, 'Sangat puas dengan bunga dan pengirimannya cepat!'),
        ('Nasi Tumpeng', '2025-11-20', 5, 'Kemasan rapi dan cocok untuk hadiah.')
    ";
    mysqli_query($conn, $insert);

    // Refresh ulang data setelah insert
    $result = mysqli_query($conn, $query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Ulasan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F7E6B5]">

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

<!-- MAIN CONTENT -->
<main class="ml-64 pt-24 px-10 pb-20">

    <h1 class="text-3xl font-bold text-[#5C1E1E] mb-1">Rekap Ulasan</h1>
    <p class="text-sm text-gray-600 mb-6">Admin / Rekap Ulasan</p>

    <!-- CARD UTAMA -->
    <div class="bg-[#FDECEB] p-8 rounded-xl shadow-md border border-[#C49A9A]">

        <!-- STATISTIK ULASAN -->
        <h2 class="text-lg font-semibold text-[#5C1E1E] mb-4">Statistik Ulasan</h2>
        <p class="text-sm text-gray-600 mb-4">Ringkasan Ulasan Produk</p>

        <div class="grid grid-cols-3 gap-6 mb-10">

            <!-- Total Ulasan -->
            <div class="border border-[#C49A9A] bg-white p-5 rounded-md text-center shadow-sm">
                <p class="text-sm text-[#722424]">Total Ulasan</p>
                <h3 class="text-2xl font-bold text-[#5C1E1E] mt-1">
                    <?= mysqli_num_rows($result) ?>
                </h3>
            </div>

            <!-- Rata-rata Rating -->
            <div class="border border-[#C49A9A] bg-white p-5 rounded-md text-center shadow-sm">
                <p class="text-sm text-[#722424]">Rata-rata Rating</p>
                <p class="text-yellow-500 text-xl mt-2">★★★★★</p>
            </div>

            <!-- Produk Terpopuler -->
            <div class="border border-[#C49A9A] bg-white p-5 rounded-md text-center shadow-sm">
                <p class="text-sm text-[#722424]">Produk Terpopuler</p>
                <h3 class="text-lg font-semibold text-[#5C1E1E] mt-1">Nasi Briyani</h3>
            </div>

        </div>

        <!-- TABEL ULASAN -->
        <h3 class="text-lg font-semibold text-[#5C1E1E] mb-4">Ulasan Produk</h3>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border border-[#722424] rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-[#7B2E2E] text-white">
                        <th class="px-4 py-2 border border-[#722424]">No</th>
                        <th class="px-4 py-2 border border-[#722424]">Nama produk</th>
                        <th class="px-4 py-2 border border-[#722424]">Tanggal Dikirim</th>
                        <th class="px-4 py-2 border border-[#722424]">Rating</th>
                        <th class="px-4 py-2 border border-[#722424]">Review</th>
                        <th class="px-4 py-2 border border-[#722424]">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($result)): ?>
                    <tr class="bg-white">
                        <td class="border border-[#722424] px-4 py-3"><?= $no++ ?>.</td>
                        <td class="border border-[#722424] px-4 py-3"><?= $row['nama_produk'] ?></td>
                        <td class="border border-[#722424] px-4 py-3">
                            <?= date('d F Y', strtotime($row['tanggal'])) ?>
                        </td>
                        <td class="border border-[#722424] px-4 py-3 text-yellow-500">
                            <?= str_repeat("★", $row['rating']) ?>
                        </td>
                        <td class="border border-[#722424] px-4 py-3"><?= $row['review'] ?></td>
                        <td class="border border-[#722424] px-4 py-3 text-center">
                            <button class="bg-yellow-400 text-black px-4 py-1 rounded hover:bg-yellow-500 text-xs">
                                Baca Ulasan
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

</main>

</body>
</html>
