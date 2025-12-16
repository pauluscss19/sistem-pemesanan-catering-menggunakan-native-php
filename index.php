<?php
require_once "config.php";

/**
 * Ambil 3 menu terbaru dari tabel `menu`
 * Kolom: id, nama, deskripsi, gambar, link
 */
$menu = [];
$sqlMenu = "SELECT id, nama, deskripsi, gambar, link FROM menu ORDER BY id DESC LIMIT 3";
$result = mysqli_query($conn, $sqlMenu);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $menu[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aroha Catering</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }

        /* Navbar background */
        .custom-navbar {
            background-color: #ffffff;
            padding-top: 12px;
            padding-bottom: 12px;
            transition: 0.3s ease-in-out;
        }

        /* Logo */
        .logo-header { height: 52px; }

        /* Menu teks */
        .menu-header .nav-link {
            font-weight: 600;
            font-size: 14px;
            margin-left: 18px;
            letter-spacing: 0.5px;
            color: #7A2021 !important;
            position: relative;
        }

        /* HERO SECTION */
        .hero-custom {
            position: relative;
            padding: 140px 0 35px;
            color: #ffffff;
            background: #7A2021;
            overflow: hidden;
        }

        .hero-custom::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url('hero.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.12;
        }

        .hero-content { position: relative; z-index: 2; }

        .hero-custom h1 {
            font-weight: 700;
            font-size: 38px;
            line-height: 1.3;
        }

        /* VALUE PRODUCT */
        .value-card {
            border-radius: 16px;
            border: 2px solid #C99C8A;
        }

        .value-card h5 { font-weight: 700; }
        .text-maroon { color: #7A2021; }
        .value-desc {
            color: #C47A42;
            font-size: 14px;
            line-height: 1.5;
        }
        .value-card-white { background-color: #FFFFFF; }
        .value-card-yellow { background-color: #F9E6B3; }
        .value-icon { width: 45px !important; height: auto; }

        .value-card:hover {
            transform: translateY(-3px);
            transition: 0.25s ease;
            box-shadow: 0px 6px 18px rgba(0,0,0,0.08);
        }

        .menu-link {
            cursor: pointer;
            font-weight: bold;
            color: #7A2021;
            transition: 0.2s;
            text-decoration: none !important;
            color: inherit;
        }

        .lihat-menu { text-decoration: none !important; }

        .menu-link:hover {
            color: #C47A42;
            margin-left: 4px;
        }

        /* FOOD CARD */
        .food-card {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #ddd;
        }
        .food-card h5 { font-weight: 700; }
        .arrow {
            font-size: 22px;
            font-weight: bold;
            color: #7A2021;
        }

        /* COMMIT */
        .commit-title {
            font-weight: 700;
            font-size: 32px;
        }

        .commit-img { width: 100%; object-fit: cover; border-radius: 12px; }

        /* FOOTER */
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

        /* Responsivitas untuk mobile */
        @media (max-width: 768px) {
            .menu-header .nav-link { margin-left: 0; margin-bottom: 5px; }
            .portfolio-img { height: 200px; }
            .bg-maroon { padding-top: 100px; }
        }

        /* ACTIVE STATE MENJADI MERAH */
        .menu-header .nav-link.active,
        .menu-header .nav-link:focus,
        .menu-header .nav-link:active { color: #7A2021 !important; }

        .nav-link.red-active { color: #7A2021 !important; }

        /* ACTIVE NAV WITH RED BACKGROUND */
        .menu-header .nav-link.active {
            background-color: #7A2021;
            color: #fff !important;
            border-radius: 4px;
            padding: 8px 14px !important;
        }

        /* Hover tetap merah teks saja */
        .menu-header .nav-link:hover { color: #7A2021 !important; }

        /* Dropdown icon */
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

        .menu-header .nav-link.active.dropdown-toggle::after {
            border-top-color: #fff !important;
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
          <a class="nav-link active" href="index.php">HOME</a>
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
document.addEventListener("DOMContentLoaded", function () {
  const navLinks = document.querySelectorAll('.nav-link');
  navLinks.forEach(link => {
    link.addEventListener('click', function() {
      navLinks.forEach(l => l.classList.remove('active'));
      this.classList.add('active');
    });
  });
});
</script>

<!-- HERO SECTION -->
<section class="hero-custom">
    <div class="container hero-content">
        <h6 class="fw-bold text-warning">WELCOME TO AROHA CATERING</h6>
        <h1>
            Hidangan Autentik Menu <br>
            Nusantara & Timur Tengah <br>
        </h1>
        <p class="mt-3">
            Spesial Menu Nusantara & Timur Tengah | Wedding • Corporate • Personal <br>
            #enakhalalberkah
        </p>
    </div>
</section>

<!-- VALUE SECTION -->
<div class="container my-5">
    <h6 class="text-warning fw-bold">HOW WE WORK</h6>
    <h2 class="fw-bold">OUR VALUE PRODUCT</h2>

    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <div class="value-card value-card-white p-4 rounded-4 h-100">
                <img src="icon_home1.png" class="value-icon mb-3" alt="">
                <h5 class="fw-bold text-maroon">MASAK FRESH SETIAP HARI</h5>
                <p class="value-desc mt-2">
                    Semua hidangan dimasak dari bahan segar dengan racikan khas Aroha, higienis, dan siap disantap.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="value-card value-card-yellow p-4 rounded-4 h-100">
                <img src="icon_home2.png" class="value-icon mb-3" alt="">
                <h5 class="fw-bold text-maroon">MENU LENGKAP & SEHAT</h5>
                <p class="value-desc mt-2">
                    Tersedia berbagai pilihan menu tumpeng, prasmanan, nasi kotak, snack box, dan paket acara lainnya.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="value-card value-card-white p-4 rounded-4 h-100">
                <img src="icon_home3.png" class="value-icon mb-3" alt="">
                <h5 class="fw-bold text-maroon">ANTAR TEPAT WAKTU & SIAP SAJI</h5>
                <p class="value-desc mt-2">
                    Pesanan dikemas rapi dan dikirim tepat waktu, sehingga pelanggan dapat langsung menyajikannya tanpa ribet.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- PRODUCT CARDS -->
<div class="container my-4">
    <div class="row g-4">

        <?php if (!empty($menu)): ?>
            <?php foreach ($menu as $p): ?>
                <div class="col-md-4">
                    <div class="food-card position-relative">
                        <img src="<?= htmlspecialchars($p['gambar']) ?>" class="w-100" alt="<?= htmlspecialchars($p['nama']) ?>">
                        <div class="p-3">
                            <h5><?= htmlspecialchars($p['nama']) ?></h5>
                            <p><?= htmlspecialchars($p['deskripsi']) ?></p>

                            <a href="<?= htmlspecialchars($p['link']) ?>" class="stretched-link" aria-label="Buka <?= htmlspecialchars($p['nama']) ?>"></a>
                            <span class="arrow menu-link">→ Lihat Menu</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <!-- Fallback: versi statis (asli dari HTML kamu) -->
            <div class="col-md-4">
                <a href="tambahmenu3.php" class="text-decoration-none text-dark">
                    <div class="food-card">
                        <img src="nasi_biryani.png" class="w-100" alt="Nasi Biryani">
                        <div class="p-3">
                            <h5>NASI BIRYANI</h5>
                            <p>Nasi biryani khas Timur Tengah dengan bumbu rempah premium.</p>
                            <a href="menu.php#menu-timur-tengah" class="arrow menu-link">→ Lihat Menu</a>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <div class="food-card position-relative">
                    <img src="nasi_kuning1.JPG" class="w-100" alt="Nasi Kuning">
                    <div class="p-3">
                        <h5>NASI KUNING</h5>
                        <p>Menu untuk syukuran & perayaan dengan rasa yang menggugah selera.</p>
                        <a href="tambahmenu2.php" class="stretched-link" aria-label="Buka Nasi Kuning"></a>
                        <span class="arrow menu-link">→ Lihat Menu</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="food-card position-relative">
                    <img src="tumpeng1.png" class="w-100" alt="Tumpengan">
                    <div class="p-3">
                        <h5>TUMPENGAN</h5>
                        <p>Tumpeng dengan pilihan ukuran dan lauk variatif. Pas untuk berbagai acara.</p>
                        <a href="tambahmenu4.php" class="stretched-link" aria-label="Buka Tumpengan"></a>
                        <span class="arrow menu-link">→ Lihat Menu</span>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- COMMIT SECTION -->
<div class="container my-5">
    <div class="row align-items-center">

        <div class="col-md-6">
            <h6 class="text-warning fw-bold">PARTNER SECTION</h6>
            <h2 class="commit-title">WE COMMIT TO DELIVER EXCELLENCE</h2>

            <p>
                Aroha Catering memahami pentingnya kesempurnaan dalam setiap acara. <br>
                Karena itu, kami mengutamakan kualitas rasa, waktu penyajian, kebersihan,
                serta pelayanan ramah untuk memberikan pengalaman terbaik bagi tamu Anda.
            </p>

            <p class="fst-italic fw-semibold">
                “Kami percaya setiap acara layak mendapatkan hidangan yang berkesan.”
            </p>

            <a href="testimoni.php" class="btn btn-outline-danger px-4">
                TESTIMONI
            </a>
        </div>

        <div class="col-md-6">
            <div class="row g-3">
                <div class="col-12">
                    <img src="commit2.png" class="img-fluid rounded shadow-sm" alt="Commitment">
                </div>
            </div>
        </div>

    </div>
</div>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
