<?php
session_start();
require_once "config.php";

// OPTIONAL: kalau kamu belum pakai login session user_id, kamu bisa matikan redirect ini.
// Kalau login kamu pakai session email, lebih bagus.
// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
//     exit;
// }

// ambil id dari URL: status_pesanan.php?id=123
$order_id = (int)($_GET['id'] ?? 0);

// ✅ mapping status -> step
function mapStatusToStep($status){
    $map = [
        "belum_bayar" => 1,
        "menunggu_verifikasi_dp" => 2,
        "diproses" => 3,
        "dikirim" => 4,
        "menunggu_pelunasan" => 5,
        "menunggu_verifikasi_pelunasan" => 6,
        "selesai" => 7,
        "review" => 8,
    ];
    return $map[$status] ?? 1;
}

function stepClass($i, $current){
    if ($i < $current) return "completed";
    if ($i === $current) return "";
    return "pending";
}
function stepIcon($i, $current){
    if ($i < $current) return "✓";
    if ($i === $current) return (string)$i;
    return "";
}

// ✅ ambil data pesanan dari tabel pemesanan_user
$order = null;

if ($order_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM pemesanan_user WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) $order = $res->fetch_assoc();
    $stmt->close();
} else {
    // kalau tidak ada id, tampilkan data terakhir (paling baru)
    // Kalau kamu punya session email pelanggan, filter pakai email.
    // contoh: $email_session = $_SESSION['email'] ?? '';
    $stmt = $conn->prepare("SELECT * FROM pemesanan_user ORDER BY tanggal_pesan DESC LIMIT 1");
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) $order = $res->fetch_assoc();
    $stmt->close();
}

if (!$order) {
    header("Location: riwayatpemesanan.php?msg=belum_ada_pesanan");
    exit;
}

$status_step = mapStatusToStep($order['status'] ?? 'belum_bayar');

// data rekening
$no_rek = "054906453826";
$bank   = "BCA";

// kondisi alert
$need_dp_upload   = ($status_step <= 1);
$need_dp_verify   = ($status_step == 2);
$need_lunas_upload= ($status_step == 5);
$need_lunas_verify= ($status_step == 6);

// total
$total_harga = ((float)$order['harga']) * ((int)$order['jumlah']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan - Aroha Catering</title>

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
        .hero-section p{ color:#f8e4b0; max-width:600px; }

        .status-box{
            background:#fff6f1; padding:40px 60px; border-radius:12px; margin-top:-40px;
            box-shadow:0 4px 15px rgba(0,0,0,0.1);
        }
        .status-steps-container{ display:flex; justify-content:center; align-items:center; gap:30px; flex-wrap:wrap; position:relative; }
        .status-steps-container::before{
            content:''; position:absolute; top:35px; left:65px; right:65px;
            height:4px; background:#b71c1c; z-index:1;
        }
        .status-step{ text-align:center; width:130px; position:relative; z-index:2; }
        .status-circle{
            width:70px;height:70px;border-radius:50%; border:4px solid #b71c1c; margin:0 auto;
            display:flex;align-items:center;justify-content:center; font-size:28px;font-weight:bold;
            color:white;background:#b71c1c;
        }
        .status-circle.completed{ background:#28a745; border-color:#28a745; }
        .status-circle.pending{ background:#fff; color:#b71c1c; border-color:#ccc; }
        .status-label{ margin-top:10px; font-weight:600; font-size:14px; }

        .pay-alert{
            background:#fff1d6; border-left:5px solid #e0a13c; padding:20px 25px; border-radius:6px;
            margin-top:20px; margin-left:25px; margin-right:25px;
        }
        .btn-custom{ background:#6e2020 !important; color:#fff !important; font-weight:600; border:none; }

        .order-detail-box{
        background:#fff8e6;
        border:2px solid #e0a13c;
        padding:14px 16px;          /* ✅ lebih kecil */
        border-radius:10px;
        margin-left:25px;
        margin-right:25px;
        font-size:14px;             /* ✅ teks lebih kecil */
        line-height:1.4;            /* ✅ lebih rapat */
        }

        .order-detail-box h5{
        font-size:16px;             /* ✅ judul lebih kecil */
        margin-bottom:10px;
        }

        .order-detail-box p{
        margin-bottom:6px;          /* ✅ jarak antar baris lebih kecil */
        }

        .order-detail-box{
        margin-bottom: 40px; /* atur sesuai selera: 30-80px */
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

<section class="hero-section">
  <div class="container">
      <h1 class="fw-bold">STATUS PESANAN</h1>
      <p>Cek status pesanan anda disini!</p>
      <div class="mt-3">
          <small style="opacity:.9">
              Order ID: <b>#<?= htmlspecialchars($order['id']) ?></b>
              • Tanggal: <b><?= htmlspecialchars($order['tanggal_pesan']) ?></b>
              • Status : <b><?= htmlspecialchars($order['status']) ?></b>
          </small>
      </div>
  </div>
</section>

<?php if (($_GET['upload'] ?? '') === 'success'): ?>
  <div class="container mt-3">
    <div class="alert alert-success">
      Bukti pembayaran berhasil di-upload. Status pesanan sudah diperbarui dan menunggu verifikasi admin.
    </div>
  </div>
<?php endif; ?>

<div class="container">
  <div class="status-box">
    <div class="container py-4">
      <h2 class="text-center mb-4 fw-bold">Status Pesanan Anda</h2>

      <div class="status-steps-container">
        <?php
        $labels = [
            1 => "Bayar DP",
            2 => "Verify Bayar DP",
            3 => "Pesanan Diproses",
            4 => "Dikirim",
            5 => "Pelunasan",
            6 => "Verify Pelunasan",
            7 => "Selesai",
            8 => "Review",
        ];
        for ($i=1; $i<=8; $i++):
            $cls = stepClass($i, $status_step);
            $icon = stepIcon($i, $status_step);
        ?>
          <div class="status-step">
            <div class="status-circle <?= $cls ?>"><?= htmlspecialchars($icon) ?></div>
            <div class="status-label"><?= htmlspecialchars($labels[$i]) ?></div>
          </div>
        <?php endfor; ?>
      </div>

      <div class="text-center mt-4">
        <span class="badge text-bg-light" style="border:1px solid #eee;">
          Step saat ini: <b><?= htmlspecialchars($labels[$status_step] ?? "Tidak diketahui") ?></b>
        </span>
      </div>
    </div>
  </div>
</div>

<?php if ($need_dp_upload): ?>
  <div class="pay-alert mb-3 d-flex justify-content-between align-items-center">
    <div>
      <strong>Silahkan Lakukan Pembayaran DP Terlebih Dahulu!</strong><br>
      No Rek: <b><?= htmlspecialchars($no_rek) ?> (<?= htmlspecialchars($bank) ?>)</b>
    </div>
    <button class="btn btn-custom btn-sm" data-bs-toggle="modal" data-bs-target="#modalUploadDP">UPLOAD BUKTI DP</button>
  </div>
<?php elseif ($need_dp_verify): ?>
  <div class="pay-alert mb-3">
    <strong>DP Anda sedang menunggu verifikasi admin.</strong>
  </div>
<?php endif; ?>

<?php if ($need_lunas_upload): ?>
  <div class="pay-alert mb-3 d-flex justify-content-between align-items-center">
    <div>
      <strong>Silahkan Lakukan Pelunasan!</strong><br>
      No Rek: <b><?= htmlspecialchars($no_rek) ?> (<?= htmlspecialchars($bank) ?>)</b>
    </div>
    <button class="btn btn-custom btn-sm" data-bs-toggle="modal" data-bs-target="#modalUploadLunas">UPLOAD BUKTI PELUNASAN</button>
  </div>
<?php elseif ($need_lunas_verify): ?>
  <div class="pay-alert mb-3">
    <strong>Pelunasan Anda sedang menunggu verifikasi admin.</strong>
  </div>
<?php endif; ?>

<!-- Modal Upload DP -->
<div class="modal fade" id="modalUploadDP" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-3 border-0">
      <form action="upload_bukti.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id']) ?>">
        <input type="hidden" name="jenis" value="DP">
        <div class="modal-header">
          <h5 class="mb-0" style="color:#6e2020;font-weight:700;">Upload Bukti Pembayaran DP</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body px-5">
          <label class="form-label fw-semibold">Deskripsi pembayaran</label>
          <input type="text" name="deskripsi" class="form-control mb-3" required>
          <label class="form-label fw-semibold">Pilih Gambar Bukti Pembayaran</label>
          <input type="file" name="bukti" class="form-control mb-4" accept="image/*" required>
          <button type="submit" class="btn w-100 py-2 btn-custom">Kirim</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Upload Pelunasan -->
<div class="modal fade" id="modalUploadLunas" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-3 border-0">
      <form action="upload_bukti.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id']) ?>">
        <input type="hidden" name="jenis" value="PELUNASAN">
        <div class="modal-header">
          <h5 class="mb-0" style="color:#6e2020;font-weight:700;">Upload Bukti Pelunasan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body px-5">
          <label class="form-label fw-semibold">Deskripsi pembayaran</label>
          <input type="text" name="deskripsi" class="form-control mb-3" required>
          <label class="form-label fw-semibold">Pilih Gambar Bukti Pembayaran</label>
          <input type="file" name="bukti" class="form-control mb-4" accept="image/*" required>
          <button type="submit" class="btn w-100 py-2 btn-custom">Kirim</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="mt-4 order-detail-box">

  <div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="fw-bold mb-0" style="color:#7A2021;">Detail Pesanan</h5>

    <a href="riwayat_pemesanan.php" class="btn btn-sm btn-outline-secondary">
      Lihat Riwayat
    </a>
  </div>

  <p class="mb-1"><b>Nama Pemesan:</b> <?= htmlspecialchars($order['nama_pemesan']) ?></p>
  <p class="mb-1"><b>Pesanan:</b> <?= htmlspecialchars($order['nama_pesanan']) ?></p>
  <p class="mb-1"><b>Detail:</b> <?= htmlspecialchars($order['detail_pesanan']) ?></p>
  <p class="mb-1"><b>Jumlah:</b> <?= (int)$order['jumlah'] ?></p>
  <p class="mb-1"><b>Harga:</b> Rp<?= number_format((float)$order['harga'],0,',','.') ?></p>
  <p class="mb-0"><b>Total:</b> Rp<?= number_format((float)$total_harga,0,',','.') ?></p>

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
