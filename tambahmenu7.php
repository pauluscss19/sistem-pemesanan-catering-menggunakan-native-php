<?php
/* =========================
   PHP LOGIC (DI ATAS)
   ========================= */
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "aroha_catering";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$menu_name = "Nasi Kebuli";

/* Harga valid di server (ANTI MANIPULASI) */
$HARGA_VALID = [
  "Ayam"   => 35000,
  "Daging" => 45000
];

$insert_error = "";

/* INSERT hanya saat POST */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $jumlah = isset($_POST["jumlah"]) ? (int)$_POST["jumlah"] : 1;
  if ($jumlah < 1) $jumlah = 1;

  $keterangan = isset($_POST["keterangan"]) ? trim($_POST["keterangan"]) : "";
  if ($keterangan === "" || $keterangan === "-") $keterangan = null;

  $lauk = isset($_POST["lauk"]) ? trim($_POST["lauk"]) : "Ayam";
  if (!array_key_exists($lauk, $HARGA_VALID)) {
    $lauk = "Ayam";
  }

  /* user boleh kirim harga_satuan, tapi server TETAP pakai harga valid */
  $harga_satuan_server = (int)$HARGA_VALID[$lauk];

  $total_harga = $harga_satuan_server * $jumlah;
  $status = "pending";

  /* tanpa login dulu: user_id dummy */
  $user_id = 1;

  try {
    $sql = "INSERT INTO orders (user_id, menu_name, harga_satuan, jumlah, keterangan, total_harga, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    // i s i i s i s
    $stmt->bind_param("isiisis", $user_id, $menu_name, $harga_satuan_server, $jumlah, $keterangan, $total_harga, $status);
    $stmt->execute();
    $stmt->close();

    header("Location: login.php");
    exit;

  } catch (mysqli_sql_exception $e) {
    $insert_error = "Gagal simpan pesanan: " . $e->getMessage();
  }
}

$conn->close();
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

        /* WRAP PILIH LAUK: label kiri, tombol bisa geser kanan */
        .lauk-wrap{
          display:flex;
          align-items:center;
          gap:12px;
        }

        /* Geser tombol ke kanan */
        .lauk-toggle{
          margin-left:auto;
        }

        /* Kecilkan ukuran tombol */
        .lauk-toggle .btn{
          padding: 4px 14px;
          font-size: 13px;
          border-radius: 10px;
          min-width: 82px;
          text-align:center;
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
     SECTION: NASI KEBULI
================================ -->
<div class="container section-gap">

    <!-- DI SINI ditambah panel-maroon -->
    <div class="row align-items-start panel-maroon">

        <!-- GAMBAR -->
        <div class="col-md-6">
            <img src="nasi_kebuli.png" class="img-fluid rounded shadow"
                 style="border-radius:12px; object-fit:cover; height:510px; width:100%;">
        </div>

        <!-- KONTEN KANAN -->
        <div class="col-md-6 mt-4 mt-md-0 ps-md-5 text-area">

            <h2 class="fw-bold" style="color:#7a1f1f;">Nasi Kebuli</h2>

            <p class="mt-3" style="color:#7a1f1f; line-height:1.6;">
                Hidangan nasi berbumbu khas Timur Tengah yang populer di Indonesia, dimasak dengan kaldu dan rempah kuat seperti 
                kapulaga, kayu manis, dan cengkih. Biasanya disajikan dengan daging kambing yang gurih aromatik, 
                menjadikannya sajian kaya rasa dan sangat khas.
            </p>

            <!-- PILIH LAUK -->
            <div class="mt-3">
              <!-- BARIS 1: Pilih Lauk + tombol -->
              <div class="d-flex align-items-center gap-3">
                  <label class="fw-bold mb-0" style="color:#7a1f1f;">Pilih Lauk:</label>

                  <div class="btn-group ms-auto" role="group" aria-label="Pilih Lauk">
                    <input type="radio" class="btn-check" name="lauk" id="laukAyam" autocomplete="off" checked>
                    <label class="btn btn-outline-danger" for="laukAyam">Ayam</label>

                    <input type="radio" class="btn-check" name="lauk" id="laukDaging" autocomplete="off">
                    <label class="btn btn-outline-danger" for="laukDaging">Daging</label>
                  </div>
              </div>

              <!-- BARIS 2: Harga satuan (PASTI DI BAWAH) -->
              <p class="mt-2 mb-0" style="color:#7a1f1f;">
                  Harga satuan: <b>Rp <span id="hargaSatuanText">35.000</span></b>
              </p>
            </div>

            <div class="row mt-3">
              <div class="col-6">
                  <p><span class="text-warning">✔</span> Ayam</p>
                  <p><span class="text-warning">✔</span> Daging</p>
                  <p><span class="text-warning">✔</span> Nasi</p>
              </div>

              <div class="col-6">
                  <p><span class="text-warning">✔</span> Sayuran</p>
                  <p><span class="text-warning">✔</span> Sambal</p>
              </div>
            </div>

            <!-- WRAPPER BUTTON + INPUT DALAM 1 BARIS -->
            <div class="d-flex align-items-center gap-3 mt-4">

                <!-- TOMBOL PESAN -->
                <button class="btn btn-pesan mt-4" onclick="konfirmasiPesanan()">PESAN</button>

                <!-- DIUBAH SESUAI INSTRUKSI: ms-auto flex-wrap + tambah keterangan -->
                <div class="d-flex align-items-end gap-3 ms-auto flex-nowrap">

                    <div>
                        <label class="fw-bold" style="color:#7a1f1f;">Jumlah:</label>
                        <input type="number" id="jumlah" class="form-control" value="1" min="1"
                               style="width:120px;">
                    </div>

                    <div>
                        <label class="fw-bold" style="color:#7a1f1f;">Keterangan:</label>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
const navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(link => {
  link.addEventListener('click', function() {
    navLinks.forEach(l => l.classList.remove('active'));
    this.classList.add('active');
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const hargaAyam = 35000;
const hargaDaging = 45000;

function formatRupiah(angka) {
  return angka.toLocaleString('id-ID');
}

function getHargaSatuan() {
  return document.getElementById('laukAyam').checked ? hargaAyam : hargaDaging;
}

function getNamaLauk() {
  return document.getElementById('laukAyam').checked ? 'Ayam' : 'Daging';
}

function updateUIHarga() {
  const harga = getHargaSatuan();
  const el = document.getElementById('hargaSatuanText');
  if (el) el.textContent = formatRupiah(harga);
}

document.getElementById('laukAyam').addEventListener('change', updateUIHarga);
document.getElementById('laukDaging').addEventListener('change', updateUIHarga);
updateUIHarga();

function konfirmasiPesanan() {
  let jumlah = parseInt(document.getElementById('jumlah').value);
  if (isNaN(jumlah) || jumlah < 1) jumlah = 1;

  const keterangan = document.getElementById('keterangan').value.trim() || "-";

  // FIX: pakai harga sesuai lauk
  const hargaSatuan = getHargaSatuan();
  const namaLauk = getNamaLauk();
  const total = jumlah * hargaSatuan;

  const noWA = "6287859889780";
  const pesanWA = `Halo, saya mau pesan.
Lauk: ${namaLauk}
Jumlah: ${jumlah}
Keterangan: ${keterangan}
Total: Rp ${total.toLocaleString('id-ID')}`;
  const waUrl = `https://wa.me/${noWA}?text=${encodeURIComponent(pesanWA)}`;

  Swal.fire({
    title: 'Konfirmasi Pesanan',
    html: `
      <p>Lauk: <b>${namaLauk}</b></p>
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

    // INI agar tersimpan ke DB:
    // POST ke halaman ini -> PHP INSERT -> PHP redirect ke login.php
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '';

    form.innerHTML = `
      <input type="hidden" name="jumlah" value="${jumlah}">
      <input type="hidden" name="keterangan" value="${keterangan}">
      <input type="hidden" name="lauk" value="${namaLauk}">
      <input type="hidden" name="harga_satuan" value="${hargaSatuan}">
    `;

    document.body.appendChild(form);
    form.submit();
  });
}
</script>

</body>
</html>
