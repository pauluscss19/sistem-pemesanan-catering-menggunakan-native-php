<?php
/* =========================
   PHP LOGIC (WAJIB DI ATAS)
   ========================= */
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/* KONEKSI DB */
$conn = new mysqli("localhost", "root", "", "aroha_catering");
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

/* DATA MENU */
$menu_name    = "Nasi Sambelan";
$harga_satuan = 15000;

/* DEFAULT INPUT */
$jumlah_default = 1;
$keterangan_default = "";

/* PROSES INSERT (HANYA SAAT POST) */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1;
  if ($jumlah < 1) $jumlah = 1;

  $keterangan = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : null;
  if ($keterangan === "" || $keterangan === "-") $keterangan = null;

  $total_harga = $harga_satuan * $jumlah;
  $status      = "pending";

  /* TANPA LOGIN: USER_ID DUMMY */
  $user_id = 1;

  $sql = "INSERT INTO orders
          (user_id, menu_name, harga_satuan, jumlah, keterangan, total_harga, status)
          VALUES (?, ?, ?, ?, ?, ?, ?)";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param(
    "isiisis",
    $user_id,
    $menu_name,
    $harga_satuan,
    $jumlah,
    $keterangan,
    $total_harga,
    $status
  );
  $stmt->execute();
  $stmt->close();

  /* SELESAI -> PINDAH HALAMAN */
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aroha Catering - Bakaran</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background:white;
        }

        /* NAVBAR */
        .custom-navbar {
            background-color: #ffffff;
            padding-top: 12px;
            padding-bottom: 12px;
            transition: 0.3s ease-in-out;
        }

        .logo-header {
            height: 52px;
        }

        .menu-header .nav-link {
            font-weight: 600;
            font-size: 14px;
            margin-left: 18px;
            letter-spacing: 0.5px;
            color: #7A2021 !important;
            position: relative;
        }

        /* ACTIVE STATE MENJADI MERAH */
        .menu-header .nav-link.active,
        .menu-header .nav-link:focus,
        .menu-header .nav-link:active {
            color: #B30000 !important;
        }

        /* BLOCK ACTIVE BG MAROON */
        .menu-header .nav-link.active {
            background-color: #7A2021;
            color: #fff !important;
            border-radius: 4px;
            padding: 8px 14px !important;
        }

        .menu-header .nav-link:hover {
            color: #7A2021 !important;
        }

        /* Dropdown icon */
        .menu-header .dropdown-toggle::after {
            display: inline-block !important;
            position: static !important;
            margin-left: 6px !important;
            vertical-align: middle !important;
            border-top: 5px solid #7A2021;
            border-right: 5px solid transparent;
            border-left: 5px solid transparent;
        }

        .menu-header .nav-link.active.dropdown-toggle::after {
            border-top-color: #fff !important;
        }

        /* SECTION SPACING */
        .section-gap {
            padding-top: 120px;
            padding-bottom: 60px;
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

        footer hr {
            border-color:#ffffff50;
        }

        .footer-bottom {
            font-size: 14px;
        }

        /* BUTTON PESAN */
        .btn-pesan {
            background:#5c0000;
            color:white;
            border:none;
            border-radius:6px;
            padding:10px 40px;
        }

        .btn-pesan:hover {
            background:#7A2021;
        }

        /* ===============================
           TAMBAHAN: BALOK MAROON (PANEL)
           =============================== */
        .panel-maroon {
            position: relative;
            border-radius: 16px;
            padding: 24px;
        }

        .panel-maroon::before {
            content: "";
            position: absolute;
            inset: 0;
            background: #7A2021;
            border-radius: 16px;
            z-index: 0;
            opacity: 1;
        }

        .panel-maroon > * {
            position: relative;
            z-index: 1;
        }

        /* Teks di area kanan jadi putih agar kebaca */
        .panel-maroon .text-area p,
        .panel-maroon .text-area h2,
        .panel-maroon .text-area h5,
        .panel-maroon .text-area label {
            color: #fff !important;
        }

        /* centang tetap kuning */
        .panel-maroon .text-area .text-warning {
            color: #ffc107 !important;
        }

        /* input tetap putih */
        .panel-maroon .text-area .form-control {
            background: #fff;
            color: #000;
        }
    </style>
</head>
<body>

<!-- ======================
        NAVBAR (FROM menu.html)
====================== -->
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

        <!-- INFO PEMESANAN -->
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

<!-- ================================
     SECTION:   NASI SAMBELAN
================================ -->
<div class="container section-gap">

    <!-- DI SINI ditambah panel-maroon -->
    <div class="row align-items-start panel-maroon">

        <!-- GAMBAR -->
        <div class="col-md-6">
            <img src="nasi_sambelan1.png" class="img-fluid rounded shadow"
                 style="border-radius:12px; object-fit:cover; height:570px; width:100%;">
        </div>

        <!-- KONTEN KANAN -->
        <div class="col-md-6 mt-4 mt-md-0 ps-md-5 text-area">

            <h2 class="fw-bold" style="color:#5c0000;">NASI SAMBELAN</h2>

            <p class="mt-3" style="color:#5c0000; line-height:1.6;">
                Hidangan sederhana namun menggugah selera, terdiri dari nasi hangat yang disajikan dengan ayam berbumbu, 
                telur rebus atau goreng, serta sambal pedas yang kaya rasa. Perpaduan lauk yang lengkap dan sambal yang menggigit 
                membuat sajian ini terasa nikmat, cocok untuk makan sehari-hari maupun hidangan rumahan yang mengenyangkan.
            </p>

            <h5 class="fw-bold mt-4" style="color:#5c0000;">
                1 PAKET MENU START FROM RP. 15.000
            </h5>

            <!-- LIST MENU -->
            <div class="row mt-3">

                <div class="col-6">
                    <p><span class="text-warning">✔</span> Nasi</p>
                    <p><span class="text-warning">✔</span> Ayam</p>
                    <p><span class="text-warning">✔</span> Sambel</p>
                    <p><span class="text-warning">✔</span> Tempe</p>
                </div>

                <div class="col-6">
                    <p><span class="text-warning">✔</span> Telur</p>
                    <p><span class="text-warning">✔</span> Lalapan</p>
                    <p><span class="text-warning">✔</span> Dan lain-lain</p>
                </div>

            </div>

            <!-- WRAPPER BUTTON + INPUT DALAM 1 BARIS -->
            <div class="d-flex align-items-center gap-3 mt-4">

                <!-- TOMBOL PESAN -->
                <button class="btn btn-pesan mt-4" onclick="konfirmasiPesanan()">PESAN</button>

                <!-- DIUBAH SESUAI INSTRUKSI: ms-auto flex-wrap + tambah keterangan -->
                <div class="d-flex align-items-end gap-3 ms-auto flex-nowrap">

                    <div>
                        <label class="fw-bold" style="color:#5c0000;">Jumlah:</label>
                        <input type="number" id="jumlah" class="form-control" value="1" min="1"
                               style="width:120px;">
                    </div>

                    <div>
                        <label class="fw-bold" style="color:#5c0000;">Keterangan:</label>
                        <input type="text" id="keterangan" class="form-control"
                               placeholder="Contoh: tanpa sambal"
                               style="width:220px;">
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- ======================
          FOOTER (FROM menu.html)
======================= -->
<footer>
    <div class="container">
        
        <div class="row">

            <div class="col-md-6">
                <h5 class="fw-bold">INFORMASI</h5>
                <p>Untuk informasi lebih lengkap bisa hubungi salah satu sosial media dibawah ini</p>
            </div>

            <div class="col-md-6 text-md-end">
                <h5 class="fw-bold">CONTACT US</h5>
                <p>Jl. Melati Raya Gedangan Sidoarjo</p>
                <p>0878-5988-9780</p>
            </div>

        </div>

        <hr>

        <div class="d-flex justify-content-between small pt-2 footer-bottom">
            <span>ALLRIGHT RESERVED – AROHA CATERING</span>
            <span>DISCLAIMER &nbsp;&nbsp; PRIVACY POLICY &nbsp;&nbsp; TERM OF USE</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const hargaSatuan = 15000;

function konfirmasiPesanan() {
  let jumlah = parseInt(document.getElementById('jumlah').value);
  if (isNaN(jumlah) || jumlah < 1) jumlah = 1;

  const keterangan = document.getElementById('keterangan').value.trim() || "-";
  const total = jumlah * hargaSatuan;

  const noWA = "6287859889780";
  const pesanWA = `Halo, saya mau pesan.
Jumlah: ${jumlah}
Keterangan: ${keterangan}
Total: Rp ${total.toLocaleString('id-ID')}`;
  const waUrl = `https://wa.me/${noWA}?text=${encodeURIComponent(pesanWA)}`;

  Swal.fire({
    title: 'Konfirmasi Pesanan',
    html: `
      <p>Jumlah: <b>${jumlah}</b></p>
      <p>Keterangan: <b>${keterangan}</b></p>
      <p style="font-size:18px;color:#7A2021;">
        Total: Rp ${total.toLocaleString('id-ID')}
      </p>

      <hr style="margin:12px 0;" />

      <div style="margin-top:8px;">
        <a href="${waUrl}" target="_blank"
           style="color:#7A2021;text-decoration:underline;font-weight:600;">
          Klik di sini untuk pesan via WhatsApp
        </a>
      </div>
    `,
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Ya, Pesan!',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#7A2021'
  }).then((result) => {
    if (!result.isConfirmed) return;

    // INI YANG BENER: submit POST ke halaman ini supaya PHP INSERT jalan
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '';

    form.innerHTML = `
      <input type="hidden" name="jumlah" value="${jumlah}">
      <input type="hidden" name="keterangan" value="${keterangan}">
    `;

    document.body.appendChild(form);
    form.submit();
  });
}
</script>

</body>
</html>
