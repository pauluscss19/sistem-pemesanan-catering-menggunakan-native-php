<?php
$host = "localhost";   
$user = "root";        
$pass = "";            
$db   = "aroha_catering"; 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aroha Catering – Tentang Kami</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ICON BOOTSTRAP -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Navbar background */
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

        .bg-maroon {
            background-color: #7d1e1e;
            color: white;
        }

        .title-yellow {
            color: #ffcc00;
            font-weight: 700;
        }

        .navbar {
            font-weight: 600;
        }

        .header-section {
            margin-top: 0 !important;
            padding-top: 0px !important; /* ini yang membuat merahnya naik */
        }

        .header-section h1 {
            margin-top: 0 !important;
        }

        .header-section p {
            width: 70%;
            font-size: 14px;
            margin-top: 60px; 
        }

        .tentang_kami {
            padding-top: 70px; /* sesuaikan dengan tinggi navbar */
        }

        .portfolio-img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-radius: 10px;
        }

        /* BOX */
        .logo-box {
            border: 2px solid #c9a37a;
            border-radius: 10px;
            width: 500px;
            height: 460px;         /* ganti ukuran box (boleh digedein lagi) */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* GAMBAR DI DALAM BOX */
        .logo-box img {
            width: 100%;            /* ubah ke 95% jika mau lebih besar */
            height: 100%;          /* biar tinggi mengikuti box */
            object-fit: contain;   /* gambar tetap proporsional */
        }

        /* FOOTER */
        footer {
            background: #7A2021;
            color: white;
            padding: 50px 0;
        }
        footer a {
            color: white;
        }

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

        /* ACTIVE STATE MENJADI MERAH */
        .menu-header .nav-link.active,
        .menu-header .nav-link:focus,
        .menu-header .nav-link:active {
            color: #B30000 !important;
        }

        /* Warna merah saat halaman sedang di-scroll ke section terkait (opsional bila pakai JS) */
        .nav-link.red-active {
            color: #B30000 !important;
        }

        /* ACTIVE NAV WITH RED BACKGROUND (BLOCK STYLE SEPERTI GAMBAR) */
        .menu-header .nav-link.active {
            background-color: #7A2021;
            color: #fff !important;
            border-radius: 4px;
            padding: 8px 14px !important;
        }

        /* Hover tetap merah teks saja */
        .menu-header .nav-link:hover {
            color: #7A2021 !important;
        }

        /* Dropdown icon di samping tulisan */
        .menu-header .dropdown-toggle::after {
            display: inline-block !important;
            position: static !important;
            margin-left: 6px !important;
            margin-top: 0 !important;
            vertical-align: middle !important;
            border-top: 5px solid #7A2021;
            border-right: 5px solid transparent;
            border-left: 5px solid transparent;
        }

        /* Saat active, icon ikut putih */
        .menu-header .nav-link.active.dropdown-toggle::after {
            border-top-color: #fff !important;
        }

        /* Styling untuk teks "Tentang Kami" di navbar */
        .navbar-brand-text {
            font-weight: 700;
            font-size: 18px;
            color: #7A2021;
            margin-left: 10px;
        }

        /* Padding top pada section pertama untuk menghindari tertutup navbar */
        .bg-maroon {
            padding-top: 120px; /* Sesuaikan berdasarkan tinggi navbar (sekitar 76px + buffer) */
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
                padding-top: 140px !important; 
            }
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
          <a class="nav-link active" href="tentang_kami.php">ABOUT US</a>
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

<!-- SECTION TENTANG KAMI -->
<section id="tentang_kami" class="tentang_kami">
<section id="tentang_kami" class="bg-maroon py-5" style="padding-top:140px;">
    <div class="container">
        <h1 class="fw-bold mb-3" style="color:#f9d28c; font-size:42px;">
            KETENTUAN PEMESANAN
        </h1>
        <p class="text-white fs-5" style="max-width: 1018px;">
            Aroha Catering adalah layanan katering rumahan yang berlokasi di Sidoarjo dan berfokus 
            menyediakan hidangan lezat, higienis, dan terjangkau untuk berbagai acara. 
            Kami hadir untuk memenuhi kebutuhan konsumsi mulai dari acara keluarga, kegiatan sekolah, 
            rapat kantor, event komunitas, hingga pemesanan harian.
        </p>

    </div>
</section>

<!-- WHO WE ARE -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-4">

            <div class="col-md-5">
                <div class="logo-box text-center">
                    <img src="logo.png" class="img-fluid" alt="Aroha Catering Logo">
                </div>
            </div>

            <div class="col-md-7">
                <h6 class="text-warning fw-bold">WHO WE ARE</h6>
                <h2 class="fw-bold text-maroon" style="color:#7d1e1e;">
                    AROHA CATERING <br>
                    PARTNER TERPERCAYA <br>
                    UNTUK SETIAP ACARA ANDA
                </h2>

                <p class="mt-3">
                    Aroha Catering adalah layanan catering rumahan yang berkomitmen menyajikan makanan lezat, higienis, dan berkualitas untuk berbagai kebutuhan acara. Dengan bumbu khas racikan tim dapur berpengalaman, pilihan menu yang lengkap, serta pelayanan ramah dan fleksibel, kami hadir memastikan setiap momen Anda berjalan sempurna.
                </p>

                <p class="fw-bold text-muted">#enakhalalberkah</p>

                <div class="row mt-3">
                    <div class="col-6">
                        ✔ Makanan khas nusantara <br>
                        ✔ Rasa terjamin <br>
                        ✔ Prioritas pelanggan
                    </div>
                    <div class="col-6">
                        ✔ Bahan fresh setiap hari <br>
                        ✔ Masakan khas timur tengah <br>
                        ✔ Bersih, halal, sehat
                    </div>
                </div>

                <div class="row text-center mt-4">
                    <div class="col">
                        <h3 class="fw-bold text-warning">15Y</h3>
                        <p class="small">EXPERIENCE</p>
                    </div>
                    <div class="col">
                        <h3 class="fw-bold text-warning">25+</h3>
                        <p class="small">BEST TEAM</p>
                    </div>
                    <div class="col">
                        <h3 class="fw-bold text-warning">500+</h3>
                        <p class="small">TOTAL CLIENT</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- PORTFOLIO -->
<section class="py-5">
    <div class="container">

        <h6 class="text-warning fw-bold">PORTFOLIO</h6>
        <h2 class="fw-bold mb-4" style="color:#7d1e1e;">OUR RECENT WORK</h2>

        <div class="row g-4">

            <div class="col-md-4"><img src="porto1.HEIC" class="portfolio-img" alt="Portfolio Image 1"></div>
            <div class="col-md-4"><img src="porto2.png" class="portfolio-img" alt="Portfolio Image 2"></div>
            <div class="col-md-4"><img src="porto3.JPG" class="portfolio-img" alt="Portfolio Image 3"></div>

            <div class="col-md-4"><img src="porto4.png" class="portfolio-img" alt="Portfolio Image 4"></div>
            <div class="col-md-4"><img src="porto5.png" class="portfolio-img" alt="Portfolio Image 5"></div>
            <div class="col-md-4"><img src="porto6.png" class="portfolio-img" alt="Portfolio Image 6"></div>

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

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
