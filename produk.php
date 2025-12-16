<?php
include 'config.php';

// Query produk
$query = "SELECT * FROM produk ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        table {
            border-collapse: collapse !important;
        }
        th, td {
            border: 1px solid #722424 !important;
        }
    </style>
</head>

<body class="bg-[#F7E6B5]">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-red-900 text-white h-screen p-6 flex flex-col gap-6 fixed left-0 top-0 z-50 shadow-lg">
        <h2 class="text-2xl font-bold mb-4">Admin Panel</h2>

        <nav class="flex flex-col gap-4 font-medium">
            <a class="flex items-center gap-3 hover:text-gray-300" href="dashboard.php"><img src="iconutama/icondashboard.png" class="w-6 h-6"> Dashboard</a>
            <a class="flex items-center gap-3 hover:text-gray-300" href="verivikasi.php"><img src="iconutama/iconveriv.png" class="w-6 h-6"> Verifikasi Pembayaran</a>
            <a class="flex items-center gap-3 hover:text-gray-300" href="pesanan.php"><img src="iconutama/iconpesanan.png" class="w-6 h-6"> Kelola Pesanan</a>
            <a class="flex items-center gap-3 hover:text-gray-300" href="produk.php"><img src="iconutama/iconproduk.png" class="w-6 h-6"> Kelola Produk</a>
            <a class="flex items-center gap-3 hover:text-gray-300" href="laporan.php"><img src="iconutama/iconlaporan.png" class="w-6 h-6"> Laporan Penjualan</a>
            <a class="flex items-center gap-3 hover:text-gray-300" href="profile.php"><img src="iconutama/iconprofile.png" class="w-6 h-6"> Profile Admin</a>
            <a class="flex items-center gap-3 hover:text-gray-300" href="ulasan.php"><img src="iconutama/iconulasan.png" class="w-6 h-6"> Rekap Ulasan</a>
            <a class="flex items-center gap-3 hover:text-gray-300" href="logout.php"><img src="iconutama/iconlogout.png" class="w-6 h-6"> Keluar</a>
        </nav>
    </aside>

    <!-- TOP NAV -->
    <header class="bg-white shadow flex justify-between items-center px-8 py-2 fixed top-0 left-64 right-0 z-40 border-b border-[#7B2E2E]">
        <div class="flex items-center gap-6">
            <button class="text-[#722424] text-2xl">☰</button>
            <img src="iconutama/logoatas.png" class="h-12 object-contain">
        </div>

        <div class="flex items-center gap-6">
            <input type="text" placeholder="Cari produk.." class="border border-[#722424] rounded-full px-4 py-1 w-60 text-sm text-[#722424] focus:outline-none">
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="ml-64 pt-24 px-10 pb-20">

        <h1 class="text-3xl font-bold text-[#5C1E1E] mb-1">Kelola Produk</h1>
        <p class="text-sm text-gray-600 mb-6">Admin / Kelola Produk</p>

        <div class="bg-[#FDECEB] p-8 rounded-xl shadow-md border border-[#C49A9A]">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-[#722424]">Kelola Produk</h2>
                <a href="tambahproduk.php" class="bg-[#7B2E2E] text-white px-6 py-2 rounded-md hover:bg-[#5C1E1E] transition">Tambah Produk</a>
            </div>

            <!-- TABLE FINAL -->
            <div class="overflow-x-auto">
                <table class="min-w-full text-center text-sm border border-[#722424]">

                    <thead class="bg-[#7B2E2E] text-white">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Deskripsi</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Kategori Menu</th>
                            <th class="px-4 py-3">Gambar</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="bg-[#FFF5F3]">

                        <?php
                        $no = 1;

                        if (mysqli_num_rows($result) > 0) {

                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "
                                <tr class='hover:bg-[#f8dcd8] transition'>
                                    <td class='px-4 py-4'>{$no}.</td>
                                    <td class='px-4 py-4'>{$row['nama']}</td>
                                    <td class='px-4 py-4'>{$row['deskripsi']}</td>
                                    <td class='px-4 py-4'>Rp".number_format($row['harga'], 0, ',', '.')."</td>
                                    <td class='px-4 py-4'>{$row['kategori']}</td>

                                    <td class='px-4 py-4'>
                                        <img src='uploads/{$row['gambar']}' class='w-24 h-20 object-cover rounded-md mx-auto shadow'>
                                    </td>

                                    <td class='px-4 py-4'>
                                        <span class='px-4 py-1 text-xs rounded-md text-white ".
                                            ($row['status']=='publish' ? 'bg-green-500' : 'bg-red-500') ."'>
                                            {$row['status']}
                                        </span>
                                    </td>

                                    <td class='px-4 py-4'>
                                        <div class='flex justify-center gap-2'>
                                            <a href='editproduk.php?id={$row['id']}' class='bg-blue-500 text-white px-4 py-1 rounded text-xs hover:bg-blue-600'>Edit</a>
                                            <a href='hapusproduk.php?id={$row['id']}' onclick=\"return confirm('Yakin ingin menghapus produk?')\" class='bg-red-500 text-white px-4 py-1 rounded text-xs hover:bg-red-600'>Hapus</a>
                                        </div>
                                    </td>
                                </tr>";
                                $no++;
                            }

                        } else {
                            // =============================
                            //   TAMPILKAN CONTOH DEFAULT
                            // =============================
                            echo "
                            <tr class='hover:bg-[#f8dcd8] transition'>
                                <td class='px-4 py-4'>1.</td>
                                <td class='px-4 py-4'>Nasi Briyani</td>
                                <td class='px-4 py-4'>Masakan khas timur tengah</td>
                                <td class='px-4 py-4'>Rp100.000</td>
                                <td class='px-4 py-4'>Timur Tengah, Tumpeng, Nasi Kotak</td>
                                <td class='px-4 py-4'>
                                    <img src='iconutama/nasibriyani.png' class='w-24 h-20 object-cover rounded-md mx-auto shadow'>
                                </td>
                                <td class='px-4 py-4'>
                                    <span class='bg-green-500 text-white px-4 py-1 rounded-md text-xs'>Publish</span>
                                </td>
                                <td class='px-4 py-4'>
                                    <div class='flex justify-center gap-2'>
                                        <button class='bg-blue-500 text-white px-4 py-1 rounded text-xs'>Edit</button>
                                        <button class='bg-red-500 text-white px-4 py-1 rounded text-xs'>Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <tr class='hover:bg-[#f8dcd8] transition'>
                                <td class='px-4 py-4'>2.</td>
                                <td class='px-4 py-4'>Nasi Kuning</td>
                                <td class='px-4 py-4'>Masakan khas nusantara</td>
                                <td class='px-4 py-4'>Rp50.000</td>
                                <td class='px-4 py-4'>Nusantara, Nasi Kotak</td>
                                <td class='px-4 py-4'>
                                    <img src='iconutama/nasikuningkalimantan.png' class='w-24 h-20 object-cover rounded-md mx-auto shadow'>
                                </td>
                                <td class='px-4 py-4'>
                                    <span class='bg-green-500 text-white px-4 py-1 rounded-md text-xs'>Publish</span>
                                </td>
                                <td class='px-4 py-4'>
                                    <div class='flex justify-center gap-2'>
                                        <button class='bg-blue-500 text-white px-4 py-1 rounded text-xs'>Edit</button>
                                        <button class='bg-red-500 text-white px-4 py-1 rounded text-xs'>Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            ";
                        }
                        ?>

                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>
