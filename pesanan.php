<?php
include 'config.php';

// Ambil semua pesanan (urut terbaru dari kolom tanggal_pesan)
$query  = "SELECT * FROM pemesanan_user ORDER BY tanggal_pesan DESC";
$result = mysqli_query($conn, $query);

// Kelompokkan berdasarkan status (sesuaikan dengan enum status di tabel kamu)
$statuses = [
    "belum_bayar" => [],
    "menunggu_verifikasi" => [],
    "diproses" => [],
    "dikirim" => [],
    "pembayaran_lunas" => [],
    "selesai" => [],
    "review" => [],
    "dibatalkan" => [],
];

// Masukkan data ke kelompok status
while ($row = mysqli_fetch_assoc($result)) {
    $st = $row['status'] ?? '';

    // kalau status tidak ada di daftar, masukin ke belum_bayar biar gak error
    if (!isset($statuses[$st])) {
        $st = "belum_bayar";
    }

    $statuses[$st][] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Panel - Kelola Pesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#FFEAB5] overflow-x-hidden">

<!-- TOP NAVBAR -->
<header class="bg-white shadow flex justify-between items-center px-8 py-3 fixed top-0 left-64 right-0 z-40">
    <div class="flex items-center gap-6">
        <img src="iconutama/logoatas.png" class="h-12 object-contain" />
    </div>

    <div class="flex items-center gap-6">
        <input type="text" placeholder="Cari produk.."
               class="border border-[#722424] rounded-full px-4 py-1 w-60 text-sm 
               text-[#722424] focus:outline-none"/>
        <svg width="30" height="30" viewBox="0 0 27 27" fill="#722424">
            <path d="M13.2999..."/>
        </svg>
    </div>
</header>

<!-- SIDEBAR -->
<aside class="w-64 bg-red-900 text-white h-screen p-6 flex flex-col gap-6 fixed left-0 top-0 z-40">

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
<main class="ml-64 pt-24 px-10 pb-10">

    <h1 class="text-3xl font-bold text-[#722424]">Kelola Pesanan</h1>
    <p class="text-[#722424] mt-1">Admin / Kelola Pesanan</p>

    <div class="bg-[#FFF5F3] mt-6 p-6 rounded-lg shadow">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-[#722424]">Kelola Pesanan</h2>

            <a href="tambahpesanan.php" 
               class="bg-[#722424] text-white px-4 py-2 rounded text-sm hover:bg-[#5C1E1E] transition">
               Tambah Pesanan
            </a>
        </div>

        <!-- GRID TABLE (FULL SC MIRIP HTML ASLI) -->
        
        <div class="border border-gray-400 text-sm">

            <div class="grid grid-cols-7">

                <!-- HEADER -->
                <?php
                $header = [
                "Belum Bayar",
                "Verify DP Pembayaran",
                "Sedang Diproses",
                "Dikirim",
                "Pelunasan",
                "Verify Pelunasan",
                "Selesai"
                ];

                foreach ($header as $h) {
                echo '
                <div class="bg-[#722424] text-white text-center py-3 font-semibold border-r border-b border-gray-400">
                    '.$h.'
                </div>';
                }

                // mapping label + warna per status (sesuaikan value status kamu di DB)
                $statusLabels = [
                'belum_bayar'        => ['label' => 'Belum Bayar',        'color' => 'bg-red-400'],
                'verify_dp'          => ['label' => 'Verify DP',          'color' => 'bg-yellow-400'],
                'diproses'           => ['label' => 'Sedang Diproses',    'color' => 'bg-blue-400'],
                'dikirim'            => ['label' => 'Dikirim',            'color' => 'bg-green-400'],
                'pelunasan'          => ['label' => 'Pelunasan',          'color' => 'bg-purple-400'],
                'verify_pelunasan'   => ['label' => 'Verify Pelunasan',   'color' => 'bg-orange-400'],
                'selesai'            => ['label' => 'Selesai',            'color' => 'bg-gray-400'],
                ];
                ?>

                <!-- BODY: 1 kolom per status -->
                <?php foreach ($statusLabels as $statusKey => $meta): ?>
                <div class="border-r border-b border-gray-400 p-3 min-h-[250px]">

                    <?php if (!empty($statuses[$statusKey])): ?>
                    <?php foreach ($statuses[$statusKey] as $pesanan): ?>

                        <?php
                        $label      = $meta['label'];
                        $labelColor = $meta['color'];

                        // total = harga * jumlah
                        $total = (int)($pesanan['harga'] ?? 0) * (int)($pesanan['jumlah'] ?? 0);

                        $namaPemesan = $pesanan['nama_pemesan'] ?? '-';
                        $tanggal     = $pesanan['tanggal_pesan'] ?? '-';
                        ?>

                        <div class="text-xs leading-5 mb-3">
                        <span class="font-bold">#<?= (int)$pesanan['id'] ?></span><br>
                        <?= htmlspecialchars($namaPemesan) ?><br>
                        Rp<?= number_format($total, 0, ',', '.') ?><br>
                        <?= htmlspecialchars($tanggal) ?><br>

                        <span class="px-2 py-1 text-[10px] rounded <?= $labelColor ?>">
                            <?= $label ?>
                        </span>
                        </div>

                        <a href="lihat_pesanan.php?id=<?= (int)$pesanan['id'] ?>"
                        class="bg-[#FCCB03] text-[10px] px-3 py-1 rounded block text-center w-fit">
                        Lihat
                        </a>

                        <hr class="my-3">

                    <?php endforeach; ?>
                    <?php else: ?>
                    <div class="text-xs text-gray-500 italic">Belum ada data</div>
                    <?php endif; ?>

                </div>
                <?php endforeach; ?>

            </div>
            </div>

    </div>

</main>

</body>
</html>
