<?php
session_start();
require_once "config.php";

// OPTIONAL: kalau kamu punya sistem login, bisa filter berdasarkan email user login
$email_session = $_SESSION['email'] ?? '';  // set ini saat login: $_SESSION['email'] = $email;

// ambil semua order (atau berdasarkan email jika ada)
if ($email_session !== '') {
    $stmt = $conn->prepare("SELECT * FROM pemesanan_user WHERE email=? ORDER BY tanggal_pesan DESC");
    $stmt->bind_param("s", $email_session);
} else {
    $stmt = $conn->prepare("SELECT * FROM pemesanan_user ORDER BY tanggal_pesan DESC");
}

$stmt->execute();
$res = $stmt->get_result();
$orders = [];
while ($res && ($row = $res->fetch_assoc())) {
    $orders[] = $row;
}
$stmt->close();

function rupiah($n){
    return "Rp" . number_format((float)$n, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan - Aroha Catering</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

        .hero-section{ background:#6e2020; padding:120px 0; color:#f8e4b0; }
        .hero-section p{ color:#f8e4b0; max-width:700px; }

        .page-box{
            background:#fff6f1;
            padding:35px 35px;
            border-radius:12px;
            margin-top:-40px;
            box-shadow:0 4px 15px rgba(0,0,0,0.1);
        }

        /* CARD / ORDER BOX */
        .order-card{
            background:#fff8e6;
            border:2px solid #e0a13c;
            border-radius:12px;
            padding:18px 18px;
            margin-bottom:16px;
            position:relative;
            transition:.15s ease;
        }
        .order-card:hover{ transform: translateY(-2px); }

        .order-title{ font-weight:800; color:#7A2021; margin:0; }
        .order-meta{ color:#6c6c6c; font-size:13px; margin-top:4px; }

        .badge-status{
            font-size:12px;
            padding:6px 10px;
            border-radius:999px;
            border:1px solid rgba(0,0,0,.08);
            background:#fff;
            color:#6e2020;
            font-weight:700;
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

<!-- HERO -->
<section class="hero-section">
  <div class="container">
    <h1 class="fw-bold">RIWAYAT PEMESANAN</h1>
    <p>Lihat semua pesanan kamu. Klik salah satu pesanan untuk membuka halaman status pesanan.</p>
  </div>
</section>

<!-- CONTENT -->
<div class="container">
  <div class="page-box">

    <?php if (count($orders) === 0): ?>
      <div class="alert alert-warning mb-0">
        Belum ada riwayat pemesanan.
      </div>
    <?php else: ?>

      <?php foreach ($orders as $o): 
          $id = (int)$o['id'];
          $jumlah = (int)$o['jumlah'];
          $harga = (float)$o['harga'];
          $total = $harga * $jumlah;
          $status = $o['status'] ?? '-';
          $tgl = $o['tanggal_pesan'] ?? '-';
      ?>
        <div class="order-card">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
              <p class="order-title mb-1"><?= htmlspecialchars($o['nama_pesanan'] ?? '-') ?></p>
              <div class="order-meta">
                ID: <b>#<?= $id ?></b> • Tanggal: <b><?= htmlspecialchars($tgl) ?></b><br>
                Pemesan: <b><?= htmlspecialchars($o['nama_pemesan'] ?? '-') ?></b> • Telp: <b><?= htmlspecialchars($o['telepon'] ?? '-') ?></b>
              </div>
            </div>

            <div class="text-end">
              <span class="badge-status"><?= htmlspecialchars($status) ?></span>
              <div class="mt-2">
                <div class="small text-muted">Jumlah: <b><?= $jumlah ?></b></div>
                <div class="small text-muted">Harga: <b><?= rupiah($harga) ?></b></div>
                <div class="fw-bold" style="color:#6e2020;">Total: <?= rupiah($total) ?></div>
              </div>
            </div>
          </div>

          <hr class="my-3">

          <div class="small">
            <b>Detail:</b> <?= htmlspecialchars($o['detail_pesanan'] ?? '-') ?><br>
            <b>Alamat:</b> <?= htmlspecialchars($o['alamat'] ?? '-') ?>
          </div>

          <!-- bikin seluruh box bisa di-klik -->
          <a href="status_pesanan.php?id=<?= $id ?>" class="stretched-link" aria-label="Buka status pesanan #<?= $id ?>"></a>
        </div>
      <?php endforeach; ?>

    <?php endif; ?>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>