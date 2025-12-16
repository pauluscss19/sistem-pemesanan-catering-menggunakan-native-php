<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitasi input agar lebih aman
    $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga      = mysqli_real_escape_string($conn, $_POST['harga']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $status     = "aktif";

    // ------ Upload Gambar ------
    $gambar = "";
    if (!empty($_FILES['gambar']['name'])) {

        // Folder upload
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // Validasi tipe file
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        $fileExt = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedTypes)) {
            echo "<script>alert('Format gambar tidak valid! (Hanya JPG, JPEG, PNG, GIF)'); history.back();</script>";
            exit;
        }

        // Nama unik untuk gambar
        $gambar = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", basename($_FILES["gambar"]["name"]));
        $targetFile = $targetDir . $gambar;

        // Upload file
        if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile)) {
            echo "<script>alert('Gagal mengupload gambar!'); history.back();</script>";
            exit;
        }
    }

    // ------ Query Insert ------
    $query = "
        INSERT INTO produk (nama, deskripsi, harga, kategori, gambar, status, created_at)
        VALUES ('$nama', '$deskripsi', '$harga', '$kategori', '$gambar', '$status', NOW())
    ";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Produk berhasil disimpan!');
                window.location.href = 'produk.php';
              </script>";
    } else {
        echo "<script>
                alert('Terjadi kesalahan: " . mysqli_error($conn) . "');
                history.back();
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesanan</title>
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

<!-- TOP NAV -->
<header class="bg-white shadow flex justify-between items-center px-8 py-2 fixed top-0 left-64 right-0 z-40">
    <div class="flex items-center gap-6">
        <button class="text-[#722424] text-2xl">☰</button>
        <img src="iconutama/logoatas.png" class="h-12 object-contain" />
    </div>

    <div class="flex items-center gap-6">
        <input type="text" placeholder="Cari produk.."
            class="border border-[#722424] rounded-full px-4 py-1 w-60 text-sm text-[#722424] focus:outline-none" />

        <div class="w-10 h-10 flex items-center justify-center">
            <svg viewBox="0 0 21 21" class="w-10 h-10">
                <circle cx="12" cy="7" r="3" fill="#722424" />
                <path d="M12 12c-4 0-6 2-6 4v1h12v-1c0-2-2-4-6-4z" fill="#722424" />
            </svg>
        </div>
    </div>
</header>

<!-- MAIN CONTENT -->
<main class="ml-64 pt-24 px-10 pb-10">

    <h1 class="text-3xl font-bold text-[#5C1E1E] mb-2">Tambah Pesanan</h1>
    <p class="text-sm text-gray-600 mb-6">Admin / Kelola Pesanan / Tambah Pesanan</p>

    <div class="bg-[#FDECEB] p-8 rounded-lg shadow-md border border-[#C49A9A]">

        <!-- FORM SUDAH DIPERBAIKI -->
        <form action="simpanproduk.php" method="POST" class="flex flex-col gap-5">

            <!-- Nama Lengkap -->
            <div>
                <label class="font-semibold text-[#722424]">Nama Lengkap</label>
                <input 
                    type="text" 
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    required
                    class="w-full border border-[#B98585] px-4 py-2 rounded-md focus:outline-none" 
                />
            </div>

            <!-- Email -->
            <div>
                <label class="font-semibold text-[#722424]">Email</label>
                <input 
                    type="email" 
                    name="email"
                    placeholder="Masukkan Alamat Email"
                    required
                    class="w-full border border-[#B98585] px-4 py-2 rounded-md" 
                />
            </div>

            <!-- Telepon -->
            <div>
                <label class="font-semibold text-[#722424]">Nomor Telepon</label>
                <input 
                    type="text" 
                    name="telepon"
                    placeholder="Contoh: 08917211633"
                    required
                    class="w-full border border-[#B98585] px-4 py-2 rounded-md" 
                />
            </div>

            <!-- Alamat -->
            <div>
                <label class="font-semibold text-[#722424]">Alamat</label>
                <input 
                    type="text"
                    name="alamat"
                    placeholder="Masukkan alamat"
                    required
                    class="w-full border border-[#B98585] px-4 py-2 rounded-md" 
                />
            </div>

            <!-- Nama Pesanan -->
            <div>
                <label class="font-semibold text-[#722424]">Nama Pesanan</label>
                <input 
                    type="text" 
                    name="nama_pesanan"
                    placeholder="Masukkan nama menu pesanan"
                    required
                    class="w-full border border-[#B98585] px-4 py-2 rounded-md" 
                />
            </div>

            <!-- Deskripsi Pesanan -->
            <div>
                <label class="font-semibold text-[#722424]">Deskripsi Pesanan</label>
                <textarea 
                    name="deskripsi"
                    rows="4"
                    placeholder="Masukkan detail pesanan"
                    class="w-full border border-[#B98585] px-4 py-2 rounded-md"
                ></textarea>
            </div>

            <!-- Harga -->
            <div>
                <label class="font-semibold text-[#722424]">Harga</label>
                <input 
                    type="number"
                    name="harga"
                    value="<?= $data['harga'] ?>"
                    required
                    class="w-full border border-[#B98585] px-4 py-2 rounded-md"
                />
            </div>


            <!-- Kategori Menu -->
            <div>
                <label class="font-semibold text-[#722424]">Kategori Menu</label>
                <select name="kategori" required class="w-full border px-4 py-2 rounded-md">
                    <option disabled selected>-- Pilih Kategori --</option>
                    <option>Nasi Kotak</option>
                    <option>Tumpeng</option>
                    <option>Timur Tengah</option>
                </select>
            </div>

            <!-- Jumlah Pesanan -->
            <div>
                <label class="font-semibold text-[#722424]">Jumlah Pesanan</label>
                <input 
                    type="number"
                    name="jumlah"
                    placeholder="Masukkan jumlah pesanan"
                    required
                    class="w-full border border-[#B98585] px-4 py-2 rounded-md" 
                />
            </div>

            <label class="flex items-center gap-2 text-[#722424]">
                <input type="checkbox" name="status" class="w-4 h-4">
                Aktifkan Produk (Publish)
            </label>

            <!-- BUTTONS -->
            <div class="flex justify-between mt-4">

                <a href="produk.php"
                class="bg-gray-400 text-white px-10 py-2 rounded-md hover:bg-gray-500">
                    Batal
                </a>

                <button type="submit"
                    class="bg-[#722424] text-white px-10 py-2 rounded-md hover:bg-[#5C1E1E]">
                    Simpan Produk
                </button>

            </div>


        </form>
    </div>

</main>

</body>
</html>
