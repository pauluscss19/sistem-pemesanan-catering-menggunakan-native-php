<?php
// kalau kamu belum pakai DB di menu, bagian ini boleh kosong.
// tapi aman kalau nanti butuh koneksi:
$host = "localhost";
$user = "root";
$pass = "";
$db   = "aroha_catering";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
  // jangan die kalau belum perlu DB, tapi kalau mau keras silakan.
  // die("Koneksi gagal: " . mysqli_connect_error());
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

        .custom-navbar{
          background-color:#ffffff;
          padding-top:12px;
          padding-bottom:12px;
          transition:0.3s ease-in-out;
        }

        .logo-header{ height:52px; }

        .menu-header .nav-link{
          font-weight:600;
          font-size:14px;
          margin-left:18px;
          letter-spacing:0.5px;
          color:#7A2021 !important;
          position:relative;
        }

        .hero-custom{
          position:relative;
          padding:140px 0;
          color:#ffffff;
          background:#6e1515a4;
          overflow:hidden;
        }

        .hero-custom::before{
          content:"";
          position:absolute;
          inset:0;
          background-image:url('hero.png');
          background-size:600px;
          background-repeat:repeat;
          opacity:0.12;
        }

        .hero-content{ position:relative; z-index:2; }

        .hero-custom h1{
          font-weight:700;
          font-size:38px;
          line-height:1.3;
        }

        .menu-header-section{
          background-color:#7A2021;
          color:#c9a37a;
          padding-top:120px;
          padding-bottom:50px;
        }

        .menu-title{
          font-size:24px;
          font-weight:700;
          color:#5c0000;
          text-align:center;
          margin-bottom:30px;
        }

        .menu-title-spaced{ margin-top:60px; }

        #our_menu{ padding-top:120px; }

        .section-gap{
          padding-top:130px !important;
          padding-bottom:60px;
        }

        .menu-box{
          background:#fff;
          border-radius:12px;
          overflow:hidden;
          box-shadow:0 4px 12px rgba(0,0,0,0.1);
          display:flex;
          flex-direction:column;
          min-height:500px;
          transition:transform 0.3s ease, box-shadow 0.3s ease;
        }
        .menu-box:hover{
          transform:translateY(-5px);
          box-shadow:0 8px 20px rgba(0,0,0,0.2);
        }

        .menu-box img{
          width:100%;
          height:200px;
          object-fit:cover;
          transition:transform 0.3s ease;
        }
        .menu-box:hover img{ transform:scale(1.05); }

        .menu-info{ padding:20px; }

        .menu-title-pill{
          background:#f9d28c;
          padding:10px;
          border-radius:4px;
          display:inline-block;
          font-weight:700;
          color:#5c0000;
          margin-bottom:10px;
        }

        .dot{
          height:7px; width:7px;
          background:#5c0000;
          border-radius:50%;
          display:inline-block;
          margin-right:5px;
        }

        .order-btn{
          background:#5c0000;
          margin-top:auto;
          color:white;
          padding:8px 22px;
          border-radius:5px;
          border:none;
          font-size:13px;
          transition:background 0.3s ease;
          position:relative;
          z-index:2;
        }
        .order-btn:hover{ background:#7A2021; }

        .category-card{
          background-color:#7A2021;
          border-radius:10px;
          padding:20px;
          color:white;
          transition:transform 0.3s ease, box-shadow 0.3s ease;
          min-height:260px;
          display:flex;
          align-items:stretch;
        }
        .category-card:hover{
          transform:translateY(-5px);
          box-shadow:0 8px 20px rgba(0,0,0,0.2);
        }
        .category-title{
          color:#ffcc00;
          font-weight:700;
          font-size:1.6rem;
        }

        .btn-order{
          background:white;
          color:#7A2021;
          font-weight:600;
          border:none;
          padding:8px 22px;
          border-radius:5px;
          transition:background 0.3s ease;
        }
        .btn-order:hover{ background:#f9d28c; }

        .category-card > .row{ width:100%; flex:1; align-items:stretch; }

        .category-card .col-md-4,
        .category-card .col-md-8{
          display:flex;
          flex-direction:column;
        }

        .category-card .col-md-4{ height:220px; }

        .category-img{
          width:100%;
          height:100% !important;
          object-fit:cover;
          border-radius:10px;
        }

        .category-card .col-md-8{ justify-content:space-between; }

        .btn-cat{
          background:#f9d28c;
          color:#5c0000;
          border:none;
          padding:10px 20px;
          border-radius:5px;
          font-weight:600;
          transition:0.3s;
        }
        .btn-cat:hover{
          background:#d4a007;
          color:white;
        }

        footer{
          background:#7A2021;
          color:white;
          padding:50px 0;
        }
        footer a{ color:white; }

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

        @media (max-width:768px){
          .menu-header .nav-link{ margin-left:0; margin-bottom:5px; }
          .portfolio-img{ height:200px; }
          .bg-maroon{ padding-top:100px; }
        }
        /* Overlay */
        .order-modal-overlay{
            position: fixed; inset: 0;
            background: rgba(0,0,0,.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
        }
        .order-modal-overlay.active{ display:flex; }

        /* Modal box */
        .order-modal{
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            overflow: hidden;
            transform: translateY(6px);
            animation: pop .18s ease-out forwards;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        }
        @keyframes pop{
            to { transform: translateY(0); }
        }

        .order-modal-header{
            padding: 16px 18px;
            border-bottom: 1px solid #eee;
            display:flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }
        .order-modal-title{
            margin:0;
            font-size: 16px;
            font-weight: 700;
            color:#111;
        }
        .order-modal-subtitle{
            margin:6px 0 0;
            font-size: 13px;
            color:#555;
            line-height: 1.4;
        }
        .order-modal-close{
            border:0;
            background: transparent;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            color:#444;
            padding: 0 2px;
        }
        .order-modal-body{ padding: 16px 18px; }

        .order-modal-actions{
            display: grid;
            gap: 10px;
            margin-top: 6px;
        }

        .order-btn-primary, .order-btn-wa{
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .06s ease, box-shadow .2s ease, opacity .2s ease;
        }
        .order-btn-primary:active, .order-btn-wa:active{ transform: translateY(1px); }

        .order-btn-primary{
            background: #111;
            color: #fff;
            box-shadow: 0 10px 24px rgba(0,0,0,.15);
        }
        .order-btn-primary:hover{ opacity: .92; }

        .order-btn-wa{
            background: #25D366;
            color: #fff;
            box-shadow: 0 10px 24px rgba(37,211,102,.25);
        }
        .order-btn-wa:hover{ opacity: .92; }

        .order-modal-note{
            margin: 10px 0 0;
            font-size: 12px;
            color:#666;
            text-align: center;
        }

        /* Overlay */
        .order-modal-overlay{
            position: fixed; inset: 0;
            background: rgba(0,0,0,.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
        }
        .order-modal-overlay.active{ display:flex; }

        /* Modal box */
        .order-modal{
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            overflow: hidden;
            transform: translateY(6px);
            animation: pop .18s ease-out forwards;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        }
        @keyframes pop{
            to { transform: translateY(0); }
        }

        .order-modal-header{
            padding: 16px 18px;
            border-bottom: 1px solid #eee;
            display:flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }
        .order-modal-title{
            margin:0;
            font-size: 16px;
            font-weight: 700;
            color:#111;
        }
        .order-modal-subtitle{
            margin:6px 0 0;
            font-size: 13px;
            color:#555;
            line-height: 1.4;
        }
        .order-modal-close{
            border:0;
            background: transparent;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            color:#444;
            padding: 0 2px;
        }
        .order-modal-body{ padding: 16px 18px; }

        .order-modal-actions{
            display: grid;
            gap: 10px;
            margin-top: 6px;
        }

        .order-btn-primary, .order-btn-wa{
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .06s ease, box-shadow .2s ease, opacity .2s ease;
        }
        .order-btn-primary:active, .order-btn-wa:active{ transform: translateY(1px); }

        .order-btn-primary{
            background: #111;
            color: #fff;
            box-shadow: 0 10px 24px rgba(0,0,0,.15);
        }
        .order-btn-primary:hover{ opacity: .92; }

        .order-btn-wa{
            background: #7A2021;
            color: #fff;
            box-shadow: 0 10px 24px rgba(211, 37, 37, 0.25);
        }
        .order-btn-wa:hover{ opacity: .92; }

        .order-modal-note{
            margin: 10px 0 0;
            font-size: 12px;
            color:#666;
            text-align: center;
        }

        /* ACTIVE STATE */
        .menu-header .nav-link.active,
        .menu-header .nav-link:focus,
        .menu-header .nav-link:active{ color:#B30000 !important; }

        .menu-header .nav-link.active{
          background-color:#7A2021;
          color:#fff !important;
          border-radius:4px;
          padding:8px 14px !important;
        }

        .menu-header .nav-link:hover{ color:#7A2021 !important; }

        .menu-header .dropdown-toggle::after{
          display:inline-block !important;
          position:static !important;
          margin-left:6px !important;
          margin-top:0 !important;
          vertical-align:middle !important;
          border-top:5px solid #7A2021;
          border-right:5px solid transparent;
          border-left:5px solid transparent;
        }

        .menu-header .nav-link.active.dropdown-toggle::after{
          border-top-color:#fff !important;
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
          <a class="nav-link dropdown-toggle active" href="menu.php" data-bs-toggle="dropdown">OUR MENU</a>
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

<!-- SECTION TITLE MENU -->
<section id="menu" class="section-gap" style="background:#7A2021;">
  <div class="container text-align">
    <h1 class="fw-bold mb-3" style="color:#f9d28c; font-size:42px;">OUR MENU</h1>
    <p class="text-white fs-5" style="max-width:850px;">
      Jelajahi berbagai pilihan menu catering kami yang terinspirasi dari cita rasa
      Nusantara dan Timur Tengah, siap menghadirkan cita rasa autentik untuk setiap
      acara spesial Anda.
    </p>
  </div>
</section>

<!-- CATEGORY BUTTONS -->
<section class="py-5 text-center">
  <h6 class="small-title">MITRA TERPERCAYA</h6>
  <h3 class="fw-bold mb-4" style="color:#6A1A1A;">KAMI MEMILIKI PRIORITAS UNTUK MEMBUAT<br>CATERING IMPIAN ANDA</h3>

  <div class="d-flex justify-content-center gap-3 flex-wrap">
    <button class="btn-cat" data-scroll="#menu-nusantara">MENU NUSANTARA</button>
    <button class="btn-cat" data-scroll="#menu-timur-tengah">MENU TIMUR TENGAH</button>
    <button class="btn-cat" data-scroll="#menu-lainnya">TUMPENGAN</button>
    <button class="btn-cat" data-scroll="#menu-lainnya">PRASMANAN</button>
    <button class="btn-cat" data-scroll="#menu-lainnya">NASI KOTAK</button>
  </div>
</section>

<!-- MENU NUSANTARA -->
<h2 id="menu-nusantara" class="menu-title">MENU NUSANTARA</h2>
<div class="container mt-5">
  <div class="row g-4 justify-content-center">

    <div class="col-md-6 col-lg-3">
      <div class="menu-box position-relative">
        <img src="nasi_kuning2.png" alt="Nasi Kuning" />
        <div class="menu-info">
          <div class="menu-title-pill">NASI KUNING</div>
          <p><span class="dot"></span> Nasi Kuning, Ayam, Telur, Mie</p>
          <p><span class="dot"></span> Tempe, Tahu, Sayuran</p>
          <p>Start From Rp 25.000</p>

          <a href="tambahmenu2.php" class="stretched-link" aria-label="Buka menu Nasi Kuning"></a>
          <button class="order-btn" type="button">PESAN</button>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="menu-box position-relative">
        <img src="nasi_lemak1.png" alt="Nasi Lemak" />
        <div class="menu-info">
          <div class="menu-title-pill">NASI LEMAK</div>
          <p><span class="dot"></span> Nasi Gurih, Ayam, Telur, Ikan</p>
          <p><span class="dot"></span> Sambal, Sayuran</p>
          <p>Start From Rp 20.000</p>

          <a href="tambahmenu5.php" class="stretched-link" aria-label="Buka menu Nasi Lemak"></a>
          <button class="order-btn" type="button">PESAN</button>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="menu-box position-relative">
        <img src="ayam_bakar2.png" alt="Menu Bakaran" />
        <div class="menu-info">
          <div class="menu-title-pill">MENU BAKARAN</div>
          <p><span class="dot"></span> Nasi, Ayam Bakar, Ikan Bakar</p>
          <p><span class="dot"></span> Lalapan, Sambal</p>
          <p>Start From Rp 22.000</p>

          <a href="tambahmenu1.php" class="stretched-link" aria-label="Buka menu Bakaran"></a>
          <button class="order-btn" type="button">PESAN</button>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="menu-box position-relative">
        <img src="nasi_sambelan1.png" alt="Menu Lainnya" />
        <div class="menu-info">
          <div class="menu-title-pill">MENU LAINNYA</div>
          <p><span class="dot"></span> Nasi, Ayam Goreng, Sayur</p>
          <p><span class="dot"></span> Sambal, Kerupuk</p>
          <p>Start From Rp 15.000</p>

          <a href="tambahmenu6.php" class="stretched-link" aria-label="Buka Menu Lainnya"></a>
          <button class="order-btn" type="button">PESAN</button>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- MENU TIMUR TENGAH -->
<h2 id="menu-timur-tengah" class="menu-title menu-title-spaced">MENU TIMUR TENGAH</h2>
<div class="container mt-5">
  <div class="row g-4 justify-content-center">

    <div class="col-md-6 col-lg-4">
      <div class="menu-box position-relative">
        <img src="nasi_biryani.png" alt="Nasi Biryani" />
        <div class="menu-info">
          <div class="menu-title-pill">Nasi Biryani</div>
          <p><span class="dot"></span> Nasi berbumbu khas Asia Selatan yang dimasak dengan rempah aromatik dan daging</p>
          <p><span class="dot"></span> Daging Ayam, Sapi, Kambing, Nasi, Sayuran</p>
          <p>Rp. 25.000/porsi</p>

          <a href="tambahmenu3.php" class="stretched-link" aria-label="Buka Nasi Biryani"></a>
          <button class="order-btn" type="button">PESAN</button>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="menu-box position-relative">
        <img src="nasi_kabsah.png" alt="Nasi Kabsah" />
        <div class="menu-info">
          <div class="menu-title-pill">Nasi Kabsah</div>
          <p><span class="dot"></span> Nasi berbumbu khas dengan daging ayam atau kambing, rasanya gurih khas rempah Timur Tengah.</p>
          <p><span class="dot"></span> Daging Ayam, Sapi, Kambing, Nasi, Sayuran</p>
          <p>Rp 25.000/porsi</p>

          <a href="tambahmenu8.php" class="stretched-link" aria-label="Buka Nasi Kabsah"></a>
          <button class="order-btn" type="button">PESAN</button>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="menu-box position-relative">
        <img src="nasi_kebuli.png" alt="Nasi Kebuli" />
        <div class="menu-info">
          <div class="menu-title-pill">Nasi Kebuli</div>
          <p><span class="dot"></span> Nasi dengan bumbu khas Timur Tengah yang dimasak dengan kaldu, susu kambing, dan rempah beraroma kuat</p>
          <p><span class="dot"></span> Daging sapi, Sayuran, Nasi Rempah</p>
          <p>Rp 28.000/porsi</p>

          <a href="tambahmenu7.php" class="stretched-link" aria-label="Buka Nasi Kebuli"></a>
          <button class="order-btn" type="button">PESAN</button>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- KATEGORI LAINNYA -->
<h2 id="menu-lainnya" class="menu-title menu-title-spaced">KATEGORI LAINNYA</h2>
<div class="container mt-5">
  <div class="row g-4 justify-content-center">

    <div class="col-md-12 mb-4">
      <div class="category-card" role="link" tabindex="0" onclick="window.location.href='tambahmenu4.php'">
        <div class="row g-3">
          <div class="col-md-4">
            <img src="tumpeng_nasi_kuning.png" class="category-img" alt="Tumpengan" />
          </div>
          <div class="col-md-8 d-flex flex-column justify-content-between">
            <div>
              <h3 class="category-title">TUMPENGAN</h3>
              <p>
                Hidangan nasi kuning/nasi dalam bentuk kerucut, dilengkapi dengan lauk-pauk tradisional
                dan kue-kue khas. Cocok untuk perayaan syukuran, ulang tahun, acara resmi, dan lainnya.
                Untuk nasi tumpeng sendiri kami start dari harga Rp. 500.000 perporsinya.
              </p>
            </div>
            <div>
              <button class="btn btn-order px-4 py-2" type="button">PESAN</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-12 mb-4">
      <div class="category-card" role="link" tabindex="0" onclick="window.location.href='tambahmenu9.php'">
        <div class="row g-3">
          <div class="col-md-4">
            <img src="prasmanan.png" class="category-img" alt="Prasmanan" />
          </div>
          <div class="col-md-8 d-flex flex-column justify-content-between">
            <div>
              <h3 class="category-title">PRASMANAN</h3>
              <p>
                Paket sajian lengkap yang disusun secara buffet, memudahkan tamu mengambil makanan
                sesuai selera. Ideal untuk acara formal, seminar, pernikahan, dan pertemuan besar.
              </p>
            </div>
            <div>
              <button class="btn btn-order px-4 py-2" type="button">PESAN</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-12 mb-4">
      <div class="category-card" role="link" tabindex="0" onclick="window.location.href='tambahmenu10.php'">
        <div class="row g-3">
          <div class="col-md-4">
            <img src="nasi_kotak3.png" class="category-img" alt="Nasi Kotak" />
          </div>
          <div class="col-md-8 d-flex flex-column justify-content-between">
            <div>
              <h3 class="category-title">NASI KOTAK</h3>
              <p>
                Makanan praktis dalam kemasan box, cocok untuk rapat, kegiatan outdoor, serta keperluan
                distribusi massal. Menu dapat disesuaikan sesuai kebutuhan.
              </p>
            </div>
            <div>
              <button class="btn btn-order px-4 py-2" type="button">PESAN</button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Modal HTML (sekali saja) -->
<div class="order-modal-overlay" id="orderModalOverlay" aria-hidden="true">
  <div class="order-modal" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
    <div class="order-modal-header">
      <div>
        <p class="order-modal-title" id="orderModalTitle">Pilih cara pesan</p>
        <p class="order-modal-subtitle">Mau pesan melalui website atau chat via WhatsApp?</p>
      </div>
      <button class="order-modal-close" type="button" id="orderModalClose" aria-label="Tutup">&times;</button>
    </div>

    <div class="order-modal-body">
      <div class="order-modal-actions">
        <button type="button" class="order-btn-primary" id="orderViaWebsite">
          Pesan via Website
        </button>
        <button type="button" class="order-btn-wa" id="orderViaWhatsapp">
          Pesan via WhatsApp
        </button>
      </div>
      <div class="order-modal-note">Kamu bisa pilih salah satu.</div>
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

<script>
document.addEventListener("DOMContentLoaded", function () {
  // ====== KONFIG ======
  const LOGIN_URL = 'login.php';
  const WA_PHONE = '+6287859889780'; 
  const WA_MESSAGE_DEFAULT = 'Halo, saya mau pesan menu ini.';

  // ====== MODAL ELEMENTS (custom modal) ======
  const overlay = document.getElementById('orderModalOverlay');
  const btnClose = document.getElementById('orderModalClose');
  const btnWebsite = document.getElementById('orderViaWebsite');
  const btnWhatsapp = document.getElementById('orderViaWhatsapp');

  let lastClickedOrderBtn = null;

  // Kalau HTML modal belum dipasang, jangan jalankan fitur modal (biar ga error)
  const modalReady = overlay && btnClose && btnWebsite && btnWhatsapp;

  function openModal(orderBtnEl){
    if (!modalReady) return; // aman
    lastClickedOrderBtn = orderBtnEl || null;
    overlay.classList.add('active');
    overlay.setAttribute('aria-hidden', 'false');
  }

  function closeModal(){
    if (!modalReady) return; // aman
    overlay.classList.remove('active');
    overlay.setAttribute('aria-hidden', 'true');
    lastClickedOrderBtn = null;
  }

  // ====== ORDER BUTTON HANDLER (untuk SEMUA .order-btn) ======
  // event delegation: berlaku untuk semua tombol .order-btn, termasuk yang muncul dinamis
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.order-btn');
    if (!btn) return;

    e.preventDefault();
    e.stopPropagation();

    // kalau modal siap, tampilkan pilihan
    if (modalReady) {
      openModal(btn);
      return;
    }

    // fallback kalau modal belum ada: langsung ke login
    window.location.href = LOGIN_URL;
  });

  // ====== MODAL EVENTS ======
  if (modalReady) {
    btnClose.addEventListener('click', closeModal);

    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) closeModal();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && overlay.classList.contains('active')) closeModal();
    });

    // Pesan via Website
    btnWebsite.addEventListener('click', () => {
      window.location.href = LOGIN_URL;
    });

    // Pesan via WhatsApp
    btnWhatsapp.addEventListener('click', () => {
      const productName = lastClickedOrderBtn?.dataset?.productName;
      const msg = productName
        ? `Halo, saya mau pesan: ${productName}`
        : WA_MESSAGE_DEFAULT;

      const waUrl = `https://wa.me/${WA_PHONE}?text=${encodeURIComponent(msg)}`;
      window.location.href = waUrl;
    });
  }

  // ====== category buttons scroll ke section ======
  document.querySelectorAll('[data-scroll]').forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.getAttribute('data-scroll');
      const el = document.querySelector(target);
      if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // ====== aksesibilitas card kategori ======
  document.querySelectorAll('.category-card[role="link"]').forEach(card => {
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        card.click();
      }
    });
  });
});
</script>

</body>
</html>
