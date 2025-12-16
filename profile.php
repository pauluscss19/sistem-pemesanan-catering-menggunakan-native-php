<?php
session_start();
include 'config.php';

// Ambil data dari session
$admin_id = $_SESSION['admin_id'];
$nama     = $_SESSION['admin_nama'] ?? '';
$email    = $_SESSION['admin_email'] ?? ''; // <-- ini yang bikin error kalau belum diset

// Ambil data admin
$query = "SELECT * FROM admin WHERE id='$admin_id' LIMIT 1";
$result = mysqli_query($conn, $query);
$admin = mysqli_fetch_assoc($result);

// Jika data kosong → fallback dari profile.html
$default_admin = [
    "nama" => "Rahmat Hidayat",
    "telepon" => "081234567890",
    "alamat" => "Jalan Melati Gedangan Sidoarjo",
    "tanggal_bergabung" => "2025-06-01",
    "role" => "Admin",
    "status" => "active",
    "email" => "admin@gmail.com",
    "foto" => "https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
];

// Gunakan data fallback jika tabel admin kosong
if (!$admin) {
    $admin = $default_admin;
    $foto = $admin['foto']; // pakai foto URL langsung
} else {
    // Foto dari database: jika kosong → default
    $foto = (!empty($admin['foto'])) ? "uploads/" . $admin['foto'] : $default_admin['foto'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin</title>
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
    </div>
</header>

<!-- MAIN CONTENT -->
<main class="ml-64 pt-24 px-10 pb-20">

    <h1 class="text-3xl font-bold text-[#5C1E1E] mb-1">Profil</h1>
    <p class="text-sm text-gray-600 mb-6">Admin / Profile</p>

    <!-- CARD -->
    <div class="bg-[#FDECEB] p-8 rounded-xl shadow-md border border-[#C49A9A]">

        <!-- PROFILE HEADER -->
        <div class="flex justify-between items-start">
            <div class="flex items-center gap-6">
                <img src="<?= $foto ?>" class="w-24 h-24 rounded-full object-cover border shadow">

                <div>
                    <h2 class="text-2xl font-bold text-[#5C1E1E]">
                        <?= $admin['nama'] ?>
                    </h2>

                    <div class="flex gap-2 mt-2">
                        <span class="bg-blue-500 text-white text-xs px-3 py-1 rounded">
                            <?= $admin['role'] ?>
                        </span>

                        <span class="<?= $admin['status']=='active'?'bg-green-500':'bg-gray-500' ?> 
                                      text-white text-xs px-3 py-1 rounded">
                            <?= ucfirst($admin['status']) ?>
                        </span>
                    </div>

                    <p class="text-[#5C1E1E] mt-2"><?= $admin['email'] ?></p>
                </div>
            </div>

            <a href="editprofile.php"
               class="bg-[#7B2E2E] text-white px-8 py-2 rounded-md hover:bg-[#5C1E1E]">
               Edit Profil
            </a>
        </div>

        <hr class="my-6 border-[#D7B8B8]">

        <!-- INFORMASI -->
        <h3 class="text-lg font-semibold text-[#5C1E1E] mb-4">Informasi Kontak</h3>

        <div class="text-sm">

            <div class="flex justify-between py-3 border-b border-[#C49A9A]">
                <span class="text-[#722424]">Nama</span>
                <span class="text-[#5C1E1E] font-medium"><?= $admin['nama'] ?></span>
            </div>

            <div class="flex justify-between py-3 border-b border-[#C49A9A]">
                <span class="text-[#722424]">Nomor Telepon</span>
                <span class="text-[#5C1E1E] font-medium"><?= $admin['telepon'] ?></span>
            </div>

            <div class="flex justify-between py-3 border-b border-[#C49A9A]">
                <span class="text-[#722424]">Tanggal Bergabung</span>
                <span class="text-[#5C1E1E] font-medium">
                    <?= date('d F Y', strtotime($admin['tanggal_bergabung'])) ?>
                </span>
            </div>

            <div class="flex justify-between py-3 border-b border-[#C49A9A]">
                <span class="text-[#722424]">Alamat Usaha</span>
                <span class="text-[#5C1E1E] font-medium"><?= $admin['alamat'] ?></span>
            </div>

            <div class="flex justify-between py-3 border-b border-[#C49A9A]">
                <span class="text-[#722424]">Jam Operasional</span>
                <span class="text-[#5C1E1E] font-medium">Setiap Hari</span>
            </div>

        </div>

    </div>

</main>

</body>
</html>
