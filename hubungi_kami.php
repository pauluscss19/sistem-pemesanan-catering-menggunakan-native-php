<?php
// hubungi_kami.php
session_start();

// ==============================
// GANTI LINK DI SINI (kalau perlu)
// ==============================
$wa_number = "6287859889780"; // 0878-5988-9780 -> 62...
$wa_text   = "Halo Aroha Catering, saya ingin konsultasi/pesan catering.";
$wa_link   = "https://wa.me/".$wa_number."?text=".urlencode($wa_text);

$ig_link   = "https://www.instagram.com/aroha.catering/";
$tiktok_link = "https://www.tiktok.com/@aroha.catering";
$fb_link   = "https://www.facebook.com/"; // GANTI ke link FB AROHA CATERING yang asli
$email     = "aroha.catering@gmail.com";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aroha Gathering</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* PENTING: jangan nol-kan padding container (ini yang sering bikin layout “merah/berantakan”) */
        /* Kalau mau full-bleed, pakai container-fluid di section tertentu, bukan override global */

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

        /* Active state */
        .menu-header .nav-link.active {
            background-color: #7A2021;
            color: #fff !important;
            border-radius: 4px;
            padding: 8px 14px !important;
        }

        /* Section warna merah */
        .bg-maroon {
            background-color: #7d1e1e;
            color: white;
        }

        .title-yellow {
            color: #ffcc00;
            font-weight: 700;
        }

        #hubungi_kami {
            padding-top: 120px; /* pas untuk navbar fixed-top */
            padding-bottom: 40px; /* biar merahnya panjang ke bawah */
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

        .logo-big {
            width: 300px;
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
            margin-top: 40px;
        }

        /* Biar baris contact bisa diklik */
        .contact-box a{
            text-decoration:none;
            color: inherit;
            display:block;
        }
        .contact-box a:hover{
            opacity: .9;
        }

        /* Responsivitas untuk mobile */
        @media (max-width: 768px) {
            .menu-header .nav-link {
                margin-left: 0;
                margin-bottom: 5px;
            }
            .bg-maroon {
                padding-top: 100px;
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
          <a class="nav-link active" href="hubungi_kami.php">HUBUNGI KAMI</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- SECTION HUBUNGI KAMI-->
<section id="hubungi_kami" class="bg-maroon">
  <div class="container">
    <h1 class="fw-bold mb-3" style="color:#f9d28c; font-size:42px;">
      HUBUNGI KAMI
    </h1>

    <p class="text-white fs-5" style="max-width: 1018px;">
      Aroha Catering selalu siap membantu kebutuhan konsumsi Anda,
      mulai dari pemesanan katering harian, acara keluarga, hingga event skala besar.
      Silakan hubungi kami melalui informasi kontak di bawah ini apabila Anda membutuhkan konsultasi menu,
      penawaran harga, atau ingin melakukan pemesanan.
    </p>
  </div>
</section>

<!-- CONTENT -->
<section class="py-5">
  <div class="container">

    <!-- row utama (logo + social media) -->
    <div class="row g-5 align-items-start">

      <!-- LOGO -->
      <div class="col-md-6">
        <img src="logo.png" class="logo-big" alt="Logo Besar">
      </div>

      <!-- SOCIAL MEDIA -->
      <div class="col-md-6">
        <h5 class="fw-bold text-warning">OUR SOCIAL MEDIA</h5>

        <div class="contact-box mt-3">

          <a href="<?= htmlspecialchars($wa_link) ?>" target="_blank" rel="noopener">
            <p class="border-bottom py-2"><strong>WHATSAPP :</strong> 0878–5988–9780</p>
          </a>

          <a href="<?= htmlspecialchars($ig_link) ?>" target="_blank" rel="noopener">
            <p class="border-bottom py-2"><strong>INSTAGRAM :</strong> @AROHA.CATERING</p>
          </a>

          <a href="<?= htmlspecialchars($fb_link) ?>" target="_blank" rel="noopener">
            <p class="border-bottom py-2"><strong>FACEBOOK :</strong> AROHA CATERING</p>
          </a>

          <a href="<?= htmlspecialchars($tiktok_link) ?>" target="_blank" rel="noopener">
            <p class="border-bottom py-2"><strong>TIKTOK :</strong> @AROHA.CATERING</p>
          </a>

          <a href="mailto:<?= htmlspecialchars($email) ?>">
            <p class="border-bottom py-2"><strong>E-MAIL :</strong> <?= htmlspecialchars(strtoupper($email)) ?></p>
          </a>

        </div>
      </div>
    </div>

    <!-- ADDRESS + MAP (ini harus satu row baru, bukan row di dalam row tanpa col) -->
    <div class="row mt-5 g-5">
      <div class="col-md-6">
        <h4 class="fw-bold text-warning">ADDRESS</h4>
        <p class="mt-3">
          Jl. Melati Raya No.mor 5,<br>
          Congkop, Keboansikep, Kec. Gedangan,<br>
          Kabupaten Sidoarjo, Jawa Timur 61254
        </p>
      </div>

      <div class="col-md-6">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.6972651362216!2d112.72489449999999!3d-7.387781599999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7e50d032942cf%3A0x97a669363d3502f6!2sWarung%20Aroha!5e0!3m2!1sen!2sid!4v1763979646999!5m2!1sen!2sid"
          width="100%"
          height="350"
          style="border:0; border-radius:10px;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
