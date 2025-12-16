<?php
include "config.php";
session_start();

/**
 * Jika file ini dipanggil pakai AJAX (fetch),
 * kita balas teks "OK" / "ERROR".
 * Jika bukan AJAX, kita bisa redirect normal.
 */
function isAjaxRequest(): bool {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

// HANDLE POST (submit form)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telepon  = preg_replace('/\D+/', '', $_POST['telepon'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // ===============================
    // DATA ADMIN (KETENTUAN KAMU)
    // ===============================
    $ADMIN_NAMA     = "AdminArohaCateringg";
    $ADMIN_EMAIL    = "aroha.cateringg@gmail.com";
    $ADMIN_TELEPON  = "087859889780";
    $ADMIN_PASSWORD = "khususadminsajaoke";

    // ===============================
    // CEK LOGIN ADMIN
    // ===============================
    if (
        $nama === $ADMIN_NAMA &&
        $email === $ADMIN_EMAIL &&
        $telepon === $ADMIN_TELEPON &&
        $password === $ADMIN_PASSWORD
    ) {
        $_SESSION['is_admin'] = true;

        if (isAjaxRequest()) {
            echo "ADMIN_OK";
            exit;
        }

        header("Location: dashboard.php");
        exit;
    }

    // ===============================
    // LOGIN / REGISTER USER BIASA
    // ===============================

    if ($nama === '' || $email === '' || $telepon === '') {
        if (isAjaxRequest()) {
            echo "ERROR: Data belum lengkap";
            exit;
        }
        die("ERROR: Data belum lengkap");
    }

    // INSERT user
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO login_pelanggan (nama, email, telepon) VALUES (?, ?, ?)"
    );

    if (!$stmt) {
        if (isAjaxRequest()) {
            echo "ERROR: " . mysqli_error($conn);
            exit;
        }
        die("ERROR: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $telepon);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['user_id'] = mysqli_insert_id($conn);

        if (isAjaxRequest()) {
            echo "OK";
            exit;
        }

        header("Location: form_pemesanan.php");
        exit;
    } else {
        if (isAjaxRequest()) {
            echo "ERROR: " . mysqli_stmt_error($stmt);
            exit;
        }
        die("ERROR: " . mysqli_stmt_error($stmt));
    }
}


// Kalau GET (buka halaman) lanjut tampilkan HTML di bawah
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Google Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f5f3;
        }

        /* Navbar background */
        .custom-navbar {
            background-color: #ffffff;
            padding-top: 12px;
            padding-bottom: 12px;
            transition: 0.3s ease-in-out;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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

        .hero-section {
            background-color: #6d1a17;
            padding: 80px 0;
            color: #f6d7a7;
            padding-top: 190px;
        }

        .hero-section h1 {
            font-weight: 700;
            font-size: 36px;
        }

        .content-box {
            background-color: #fff4f2;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-submit {
            background-color: #6d1a17;
            color: #f6d7a7;
            font-weight: 600;
            padding: 10px;
        }

        .btn-submit:hover {
            background-color: #591513;
            color: #fff;
        }

        .modal-content {
            background: #ffefec;
            border-radius: 20px;
            padding: 30px;
            border: 0;
        }

        .modal-login-success {
            background-color: #fff4f2;
            border-radius: 16px;
            padding: 40px 30px;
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

        @media (max-width: 768px) {
            .menu-header .nav-link {
                margin-left: 0;
                margin-bottom: 5px;
            }
            .hero-section {
                padding-top: 120px;
            }
        }

        .menu-header .nav-link.active,
        .menu-header .nav-link:focus,
        .menu-header .nav-link:active {
            color: #B30000 !important;
        }

        .nav-link.red-active {
            color: #B30000 !important;
        }

        .menu-header .nav-link.active {
            background-color: #7A2021;
            color: #fff !important;
            border-radius: 4px;
            padding: 8px 14px !important;
        }

        .menu-header .nav-link:hover {
            color: #7A2021 !important;
        }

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
          <a class="nav-link" href="index.php">HOME</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="tentang_kami.php">ABOUT US</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="menu.php" data-bs-toggle="dropdown">OUR MENU</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="menu.php#menu-nusantara">Menu Nusantara</a></li>
            <li><a class="dropdown-item" href="menu.php#menu-timur-tengah">Menu Timur Tengah</a></li>
            <li><a class="dropdown-item" href="menu.php#menu-lainnya">Lainnya</a></li>
          </ul>
        </li>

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

<!-- HERO SECTION -->
<section class="hero-section text-center">
    <div class="container">
        <h1>LOGIN</h1>
        <p>Sebelum mengisi form pemesanan, harap isi form login terlebih dahulu</p>
    </div>
</section>

<section class="container my-5">
    <div class="content-box">

        <!-- FORM AJAX -->
        <form id="loginForm">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan jumlah nama lengkap" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan alamat email" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Nomor Telepon</label>
                <input type="tel" name="telepon" class="form-control" placeholder="Masukkan nomor telepon" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-submit w-100">
                Kirim
            </button>
        </form>

    </div>
</section>

<!-- MODAL LOGIN BERHASIL -->
<div class="modal fade" id="loginSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-login-success p-5 text-center">
            <h2 class="fw-bold mb-3">LOGIN BERHASIL!</h2>
            <p class="px-3 mb-4">Anda dapat melanjutkan ke halaman pemesanan.</p>

            <div class="d-flex justify-content-center gap-3">
                <button class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
                <button class="btn btn-primary" onclick="location.href='form_pemesanan.php'">PESAN</button>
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- AJAX LOGIN -->
<script>
document.getElementById("loginForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    let response = await fetch("login.php", {
        method: "POST",
        body: formData,
        headers: { "X-Requested-With": "XMLHttpRequest" } // tandai ini AJAX
    });

    let result = await response.text();
    result = result.trim();

    if (result === "ADMIN_OK") {
        // ADMIN -> dashboard
        window.location.href = "dashboard.php";
    } else if (result === "OK") {
        // USER -> (pilih salah satu)

        // opsi A: langsung ke form pemesanan
        window.location.href = "form_pemesanan.php";

        // opsi B: kalau kamu masih mau modal, pakai ini (hapus opsi A)
        // let modal = new bootstrap.Modal(document.getElementById('loginSuccessModal'));
        // modal.show();
    } else {
        alert("Error: " + result);
    }
});
</script>

</body>
</html>
