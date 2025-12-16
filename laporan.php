<?php
include 'config.php';

// =====================
// 1) TOTAL PENJUALAN (hanya yang selesai / pembayaran lunas)
// =====================
$sql_total = "
  SELECT COALESCE(SUM(harga * jumlah), 0) AS total_penjualan
  FROM pemesanan_user
  WHERE status IN ('pembayaran_lunas', 'selesai')
";
$res_total = mysqli_query($conn, $sql_total);
$row_total = mysqli_fetch_assoc($res_total);
$total_penjualan = (int)($row_total['total_penjualan'] ?? 0);

// =====================
// 2) JUMLAH TRANSAKSI (hanya yang selesai / pembayaran lunas)
// =====================
$sql_transaksi = "
  SELECT COUNT(*) AS jumlah_transaksi
  FROM pemesanan_user
  WHERE status IN ('pembayaran_lunas', 'selesai')
";
$res_transaksi = mysqli_query($conn, $sql_transaksi);
$row_transaksi = mysqli_fetch_assoc($res_transaksi);
$jumlah_transaksi = (int)($row_transaksi['jumlah_transaksi'] ?? 0);

// =====================
// 3) DATA GRAFIK PER BULAN (pakai tanggal_pesan)
// =====================
$monthly_data = array_fill(1, 12, 0);

$sql_grafik = "
  SELECT MONTH(tanggal_pesan) AS bulan, COALESCE(SUM(harga * jumlah), 0) AS total_bulan
  FROM pemesanan_user
  WHERE status IN ('pembayaran_lunas', 'selesai')
  GROUP BY MONTH(tanggal_pesan)
";
$res_grafik = mysqli_query($conn, $sql_grafik);

while ($row = mysqli_fetch_assoc($res_grafik)) {
  $bulan = (int)$row['bulan'];
  $monthly_data[$bulan] = (int)$row['total_bulan'];
}

$chart_values = implode(',', $monthly_data);

// =====================
// 4) PRODUK TERLARIS (berdasarkan nama_pesanan + jumlah)
// =====================
$sql_produk = "
  SELECT nama_pesanan, SUM(jumlah) AS total_jumlah
  FROM pemesanan_user
  WHERE status IN ('pembayaran_lunas', 'selesai')
  GROUP BY nama_pesanan
  ORDER BY total_jumlah DESC
  LIMIT 1
";
$res_produk = mysqli_query($conn, $sql_produk);
$row_produk = mysqli_fetch_assoc($res_produk);

$produk_terlaris_nama   = $row_produk['nama_pesanan'] ?? '-';
$produk_terlaris_jumlah = (int)($row_produk['total_jumlah'] ?? 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    <h1 class="text-3xl font-bold text-[#5C1E1E] mb-1">Laporan Penjualan</h1>
    <p class="text-sm text-gray-600 mb-6">Admin / Laporan Penjualan</p>

    <!-- CARD GRAFIK -->
    <div class="bg-[#FDECEB] p-8 rounded-xl shadow-md border border-[#C49A9A]">

        <div class="bg-[#7B2E2E] text-white text-center py-3 rounded-t-xl font-semibold">
            Grafik Penjualan
        </div>

        <!-- Canvas Grafik -->
        <div class="p-6 bg-white rounded-b-xl border border-[#C49A9A] border-t-0">
            <canvas id="chartPenjualan" height="140"></canvas>
        </div>

        <!-- BUTTONS -->
        <div class="flex justify-center gap-10 mt-8">
            <button class="bg-[#7B2E2E] text-white px-10 py-2 rounded-md hover:bg-[#5C1E1E]">
                Lihat Detail
            </button>

            <a href="export_laporan.php" class="inline-block bg-[#7B2E2E] text-white px-10 py-2 rounded-md hover:bg-[#5C1E1E]">
            Export Laporan
            </a>

        </div>

        <!-- STATISTIC BOXES -->
        <div class="flex justify-center gap-6 mt-10 flex-wrap">

            <!-- Total Penjualan -->
            <div class="border border-[#C49A9A] bg-white p-5 rounded-md w-60 shadow-sm">
                <p class="text-sm text-[#722424]">Total Penjualan</p>
                <h3 class="text-2xl font-bold text-[#7B2E2E]">
                    Rp <?php echo number_format($total_penjualan, 0, ',', '.'); ?>
                </h3>
                <p class="text-xs text-green-500 mt-1">Periode semua data</p>
            </div>

            <!-- Jumlah Transaksi -->
            <div class="border border-[#C49A9A] bg-white p-5 rounded-md w-60 shadow-sm">
                <p class="text-sm text-[#722424]">Jumlah Transaksi</p>
                <h3 class="text-2xl font-bold text-[#7B2E2E]">
                    <?php echo $jumlah_transaksi; ?>
                </h3>
                <p class="text-xs text-gray-500 mt-1">Total pesanan tercatat</p>
            </div>

            <!-- Produk Terlaris (contoh statis) -->
            <div class="border border-[#C49A9A] bg-white p-5 rounded-md w-60 shadow-sm relative">
                <span class="absolute top-2 right-2 text-black">🏅</span>
                <p class="text-sm text-[#722424]">Produk Terlaris</p>
                <h3 class="text-2xl font-bold text-[#7B2E2E]">
                    <?php echo $produk_terlaris_jumlah; ?>
                </h3>
                <p class="text-xs text-gray-500 mt-1">
                    <?php echo $produk_terlaris_nama; ?>
                </p>
            </div>

        </div>

    </div>

</main>

<!-- CHART SCRIPT -->
<script>
const ctx = document.getElementById('chartPenjualan');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D'],
        datasets: [{
            label: 'Penjualan',
            data: [<?php echo $chart_values; ?>],
            backgroundColor: '#A33411',
            borderRadius: 5
        }]
    },
    options: {
        plugins: { legend: { display: false }},
        scales: {
            y: {
                beginAtZero: true,
                ticks: { color: '#A33411' },
                grid: { color: '#E9C7B0' }
            },
            x: {
                ticks: { color: '#A33411' },
                grid: { display: false }
            }
        }
    }
});
</script>

</body>
</html>
