<?php
// peraturan_pemesanan.php
include "config.php"; // boleh tetap ada untuk konsistensi project
session_start();

// helper untuk kasih class "active" otomatis
function isActive($file): string {
    $current = basename($_SERVER['PHP_SELF']);
    return ($current === $file) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ketentuan Pemesanan</title>

    <!-- GOOGLE FONT POPPINS  -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #fff;
        }

        /* Navbar full width */
        .custom-navbar {
            background-color: #ffffff;
            padding-top: 12px;
            padding-bottom: 12px;
            transition: 0.3s ease-in-out;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Logo */
        .logo-header {
            height: 52px;
        }

        /* Menu teks */
        .menu-header .nav-link {
            font-weight: 600;
            font-size: 14px;
            margin-left: 18px;
            letter-spacing: 0.5px;
            color: #7A2021 !important;
            position: relative;
        }

        /* HEADER AREA */
        .header-section {
            background-color: #7a1f1f;
            padding: 40px 0 20px 0;
            color: white;
            text-align: left;
        }

        .header-section h2 {
            font-weight: 700;
        }

        .header-section {
            margin-top: 0 !important;
            padding-top: 140px !important; /* ini yang membuat merahnya naik */
        }

        .header-section h1 {
            margin-top: 0 !important;
        }

        .header-section p {
            width: 70%;
            font-size: 14px;
            margin-top: 60px; 
        }

        /* SECTION CONTENT */
        .content-section {
            padding: 40px 0;
        }

        .rules-box {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 25px;
        }

        ul.rules li {
            margin-bottom: 12px;
            font-size: 15px;
        }

        /* LOGO BOX STYLE */
        .logo-box {
            border: 1px solid #ddd;
            border-radius: 9px;
            padding: 40px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-box img {
            width: 100%;
            max-width: 100%;
            height: auto;
            object-fit: contain;
        }

        /* LOGO DI KANAN */
        .logo-right img {
            width: 100%;
            max-width: 100%;
            height: auto;
            object-fit: contain;
        }


        .header-section {
            margin-top: 120px; /* Sesuaikan antara 70–110 */
            background-color: #7a1f1f;
            padding: 40px 0 20px 0;
            color: white;
            text-align: left;
        }

        /* Responsivitas untuk mobile */
        @media (max-width: 768px) {
            .menu-header .nav-link {
                margin-left: 0;
                margin-bottom: 5px;
            }
            .portfolio-img {
                height: 200px;
            }
            .bg-maroon {
                padding-top: 100px;
            }
        }


        /* FOOTER TEXT */
        .hashtag {
            color: #7a1f1f;
            font-weight: 600;
            margin-top: 10px;
        }

        /* CARA PESAN */
        .cara-pemesanan-title {
            font-weight: 700;
            font-size: 22px;
            margin-bottom: 25px;
        }

        .cara-list li {
            margin-bottom: 13px;
            font-size: 15px;
        }

        footer {
            background: #7A2021;
            color: white;
            padding: 50px 0;
        }
        footer a { color: white; }

        .footer-social {
        margin-top: 12px;
        display: flex;
        gap: 10px;
        align-items: center;
        }

        .footer-social a {
        display: inline-flex;
        width: 30px;
        height: 30px;
        border: 1px solid rgba(255,255,255,0.7);
        border-radius: 4px;
        align-items: center;
        justify-content: center;
        transition: 0.2s ease;
        }

        .footer-social a:hover {
        transform: translateY(-2px);
        border-color: #fff;
        }

        .footer-social img {
        width: 16px;
        height: 16px;
        object-fit: contain;
        }
        

    </style>
</head>

<body>

<!-- HEADER / NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="logo.png" alt="Aroha Catering" class="logo-header">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav menu-header">

        <li class="nav-item">
          <a class="nav-link" href="index.php">HOME</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="tentang_kami.php">ABOUT US</a>
        </li>

        <!-- OUR MENU DROPDOWN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="menu.php" data-bs-toggle="dropdown">OUR MENU</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="menu.php#menu-nusantara">Menu Nusantara</a></li>
            <li><a class="dropdown-item" href="menu.php#menu-timur-tengah">Menu Timur Tengah</a></li>
            <li><a class="dropdown-item" href="menu.php#menu-lainnya">Lainnya</a></li>
          </ul>
        </li>

        <!-- INFO PEMESANAN DROPDOWN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="peraturan_pemesanan.php" data-bs-toggle="dropdown">INFO PEMESANAN</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="peraturan_pemesanan.php">Ketentuan Pemesanan</a></li>
            <li><a class="dropdown-item" href="login.php#cara-pesan">Pemesanan</a></li>
            <li><a class="dropdown-item" href="status_pesanan.php">Status Pemesanan</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="testimoni.php">TESTIMONI</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="hubungi_kami.php">HUBUNGI KAMI</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<script>
// MENAMBAH ACTIVE CLASS
const navLinks = document.querySelectorAll('.nav-link');

navLinks.forEach(link => {
  link.addEventListener('click', function() {
    navLinks.forEach(l => l.classList.remove('active'));
    this.classList.add('active');
  });
});
</script>

    <section class="header-section">
        <div class="container">
            <h1 class="fw-bold mb-3" 
            style="color:#f9d28c; font-size:42px;">
            KETENTUAN PEMESANAN 
            
            </h1>
            <p class="text-white fs-5" style="max-width: 850px;"></p>
                Sebelum memesan, perhatikan ketentuan terlebih dahulu!
            </p>
        </div>
    </section>

    <!-- CONTENT -->
    <section id="peraturan" class="peraturan"></section>
    <section class="content-section">
        <div class="container">
            <div class="row">

                <!-- LOGO LEFT -->
                <div class="col-md-4">
                    <div class="logo-box">
                        <img src="foto_iklan1.png" alt="Logo Aroha">
                    </div>
                </div>

                <!-- RULES -->
                <div class="col-md-8">
                    <div class="rules-box">
                        <h5 class="fw-bold mb-3">KETENTUAN PEMESANAN</h5>

                        <ul class="rules">
                            <li>Minimal pemesanan 20 porsi (atau sesuai ketentuan menu).</li>
                            <li>Pemesanan dilakukan maksimal H-2, dan untuk jumlah besar disarankan H-5.</li>
                            <li>Pemesanan dianggap sah setelah DP 30%. DP bersifat non-refundable.</li>
                            <li>Pembatalan dilakukan H-1 atau saat pengiriman sesuai kesepakatan.</li>
                            <li>Perubahan menu/permintaan khusus dapat dilakukan maksimal H-1 jika produksi belum dimulai.</li>
                            <li>Ongkir menyesuaikan jarak dan gratis ongkir untuk area tertentu.</li>
                            <li>Pembatalan kurang dari H-1 dikenakan biaya 70%.</li>
                            <li>Menu Khusus disesuaikan dengan ketersediaan bahan dan harga.</li>
                        </ul>

                        <div class="hashtag">#enakhalalberkah</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CARA PESAN -->
    <section class="content-section pb-5">
        <div class="container">

            <h4 class="cara-pemesanan-title">CARA PESAN</h4>

            <div class="row">

                <!-- LEFT TEXT -->
                <div class="col-md-8">
                    <ul class="cara-list">
                        <li>Hubungi Whatsapp/Instagram/kontak yang tersedia.</li>
                        <li>Konfirmasi Menu, Jumlah Porsi, Lokasi, dan Kebutuhan Acara.</li>
                        <li>Tentukan Waktu Pemesanan Sesuai Rencana Acara.</li>
                        <li>Pelanggan Membayar DP 30% Untuk Mengunci Slot.</li>
                        <li>Tim Aroha Menyiapkan Pesanan Sesuai Permintaan.</li>
                        <li>Pembayaran Pelunasan dilakukan H-1 atau saat pengambilan/pengiriman.</li>
                        <li>Pelanggan Menerima Pesanan Dengan Kualitas Terjamin.</li>
                        <li>Pelanggan Dapat Memberikan Umpan Balik untuk Peningkatan Layanan.</li>
                    </ul>
                </div>

                <!-- LOGO RIGHT -->
                <div class="col-md-4">
                    <div class="logo-box logo-right">
                        <img src="foto_iklan2.png" alt="Logo Aroha">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5 class="fw-bold">INFORMASI</h5>
                <p>Untuk informasi lebih lengkap bisa hubungi salah satu sosial media dibawah ini</p>

                <div class="footer-social">
                    <a href="https://www.facebook.com/share/1BevDz8NSC/" target="_blank" rel="noopener noreferrer" aria-label="Facebook Aroha">
                    <img src="facebookaroha.png" alt="Facebook">
                    </a>

                    <a href="https://www.tiktok.com/@aroha.catering?_r=1&_t=ZS-92BsRkZzUM1" target="_blank" rel="noopener noreferrer" aria-label="TikTok Aroha">
                    <img src="tiktokaroha.png" alt="TikTok">
                    </a>

                    <a href="https://www.instagram.com/aroha.catering?igsh=amJlaG1yNXgydGY3" target="_blank" rel="noopener noreferrer" aria-label="Instagram Aroha">
                    <img src="instagramaroha.png" alt="Instagram">
                    </a>
                </div>
                </div>

            <div class="col-md-6 text-md-end">
                <h5 class="fw-bold">CONTACT US</h5>
                <p>Jl. Melati Raya Gedangan Sidoarjo</p>
                <p>0878-5988-9780</p>
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-between small pt-2">
            <span>ALLRIGHT RESERVED – AROHA CATERING</span>
            <span>DISCLAIMER &nbsp;&nbsp; PRIVACY POLICY &nbsp;&nbsp; TERM OF USE</span>
        </div>
    </div>
</footer>
<!-- JS Bootstrap & Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
