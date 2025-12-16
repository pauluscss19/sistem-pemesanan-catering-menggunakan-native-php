<?php
include 'config.php';

$query = "SELECT * FROM pembayaran ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#ffeab5]">

<!-- SIDEBAR -->
<aside class="w-64 bg-red-900 text-white h-screen p-6 flex flex-col gap-6 fixed left-0 top-0 z-50">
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

<!-- TOP NAV -->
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

<!-- MAIN -->
<main class="ml-64 p-10 pt-24">

    <h1 class="text-3xl font-bold text-[#722424]">Verifikasi Pembayaran</h1>
    <p class="text-sm text-gray-600 mb-6">Admin / Verifikasi Pembayaran</p>

    <div class="bg-white p-6 rounded-lg shadow-lg border border-gray-200 overflow-x-auto">

        <table class="min-w-max w-full border-collapse">

            <thead>
                <tr class="bg-[#722424] text-white text-sm whitespace-nowrap">
                    <th class="p-3 border">No</th>
                    <th class="p-3 border">Nama</th>
                    <th class="p-3 border">Email</th>
                    <th class="p-3 border">Telepon</th>
                    <th class="p-3 border">Alamat</th>
                    <th class="p-3 border">Catatan</th>
                    <th class="p-3 border">Dikirim</th>
                    <th class="p-3 border">Bukti</th>
                    <th class="p-3 border">Aksi</th>
                    <th class="p-3 border">Status</th>
                </tr>
            </thead>

            <tbody>
            <?php 
            $no = 1;
            while($row = mysqli_fetch_assoc($result)) { 
                $status = strtolower(trim($row['status']));
            ?>
                <tr class="text-sm text-gray-700 whitespace-nowrap">

                    <td class="border p-3 text-center"><?= $no++; ?>.</td>
                    <td class="border p-3"><?= $row['nama']; ?></td>
                    <td class="border p-3"><?= $row['email']; ?></td>
                    <td class="border p-3"><?= $row['telepon']; ?></td>
                    <td class="border p-3"><?= $row['alamat']; ?></td>
                    <td class="border p-3"><?= $row['catatan']; ?></td>
                    <td class="border p-3"><?= $row['tanggal']; ?></td>

                    <td class="border p-3">
                        <a href="uploads/<?= $row['bukti']; ?>" 
                           target="_blank" class="text-blue-500 underline">Lihat Bukti</a>
                    </td>

                    <td class="border p-3">
                        <div class="flex gap-2">
                            <button onclick="konfirmasiTolak(<?= $row['id']; ?>)" 
                                    class="px-3 py-1 text-white text-xs rounded bg-red-700">Tolak</button>

                            <button onclick="konfirmasiVerifikasi(<?= $row['id']; ?>)" 
                                    class="px-3 py-1 text-white text-xs rounded bg-yellow-400">Verifikasi</button>
                        </div>
                    </td>

                    <td class="border p-3">
                        <?php if(in_array($status, ['verified','verivied','verifikasi','verivikasi'])): ?>
                            <span class="px-3 py-1 text-white text-xs rounded bg-green-500">Verified</span>

                        <?php elseif($status === 'ditolak'): ?>
                            <span class="px-3 py-1 text-white text-xs rounded bg-red-600">Ditolak</span>
                        <?php endif; ?>
                    </td>

                </tr>
            <?php } ?>
            </tbody>

            <!-- BARIS MANUAL -->
            <tbody>
                <tr class="text-sm text-gray-700 whitespace-nowrap bg-yellow-50">

                    <td class="border p-3 text-center">1.</td>
                    <td class="border p-3">Deliy</td>
                    <td class="border p-3">deliyyaaaa@gmail.com</td>
                    <td class="border p-3">082456789123</td>
                    <td class="border p-3">Jl. Anggrek No 45, Bojonegoro</td>
                    <td class="border p-3">Pembayaran Pelunasan</td>
                    <td class="border p-3">2025-04-13 16:29:45</td>
                    <td class="border p-3">image.jpg</td>

                    <td class="border p-3">
                        <div class="flex gap-2">
                            <button onclick="ubahStatusManual('ditolak')" 
                                    class="px-3 py-1 text-white text-xs rounded bg-red-700">Tolak</button>

                            <button onclick="ubahStatusManual('verified')" 
                                    class="px-3 py-1 text-white text-xs rounded bg-yellow-400">Verifikasi</button>
                        </div>
                    </td>

                    <td class="border p-3">
                        <span id="manual-status"></span>
                    </td>

                </tr>
            </tbody>

        </table>

    </div>
</main>

<!-- SCRIPT FINAL -->
<script>
function konfirmasiVerifikasi(id) {
    if (confirm("Apakah Anda yakin ingin memverifikasi pembayaran ini?")) {
        window.location.href = "proses_verivikasi.php?id=" + id;
    }
}

function konfirmasiTolak(id) {
    if (confirm("Apakah Anda yakin ingin menolak pembayaran ini?")) {
        window.location.href = "proses_tolak.php?id=" + id;
    }
}

function ubahStatusManual(status) {

    if (status === "verified") {
        if (!confirm("Apakah Anda yakin ingin memverifikasi pembayaran ini?")) return;
    }

    if (status === "ditolak") {
        if (!confirm("Apakah Anda yakin ingin menolak pembayaran ini?")) return;
    }

    let badge = document.getElementById("manual-status");

    if (status === "verified") {
        badge.innerHTML = '<span class="px-3 py-1 text-white text-xs rounded bg-green-500">Verified</span>';
    } 
    else if (status === "ditolak") {
        badge.innerHTML = '<span class="px-3 py-1 text-white text-xs rounded bg-red-600">Ditolak</span>';
    }
}
</script>

</body>
</html>
