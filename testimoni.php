<?php
include "config.php";

// PROSES INSERT HANYA JIKA ADA POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ambil data POST dengan aman
    $nama      = $_POST['nama'] ?? '';
    $nama_menu = $_POST['nama_menu'] ?? '';
    $rating    = $_POST['rating'] ?? '';
    $komentar  = $_POST['komentar'] ?? '';

    // trim biar rapi
    $nama      = trim($nama);
    $nama_menu = trim($nama_menu);
    $rating    = trim($rating);
    $komentar  = trim($komentar);

    // validasi sederhana (hindari insert kosong)
    if ($nama === '' || $nama_menu === '' || $komentar === '' || $rating === '' || $rating === '0') {
        echo "ERROR: Data tidak lengkap";
        exit;
    }

    // lebih aman pakai prepared statement (tidak mengubah struktur halaman)
    $stmt = mysqli_prepare($conn, "INSERT INTO testimoni (nama, nama_menu, rating, komentar) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        echo "ERROR: " . mysqli_error($conn);
        exit;
    }

    mysqli_stmt_bind_param($stmt, "ssis", $nama, $nama_menu, $rating, $komentar);

    if (mysqli_stmt_execute($stmt)) {
        echo "OK";
    } else {
        echo "ERROR: " . mysqli_stmt_error($stmt);
    }
    exit; // penting: stop di sini agar tidak render HTML ketika request AJAX
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Testimoni - Aroha Catering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Poppins", sans-serif;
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

        .header-offset {
            padding-top: 140px !important; 
        }

        .title-main {
            font-size: 40px;
            font-weight: 700;
        }
        .subtext {
            max-width: 600px;
            font-size: 14px;
        }
        .section-title {
            color: #d4a017;
            font-weight: 700;
            font-size: 13px;
        }
        .big-title {
            font-size: 32px;
            font-weight: 700;
        }
        .testi-card {
            border: 1px solid #c7a598;
            padding: 20px;
            border-radius: 5px;
            background: #fff;
        }
        /* Agar tidak tertutup navbar */
        #testimoni {
            padding-top: 0px;
        }
        .rating i {
            color: #d4a017;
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
        .comment-box {
            background: #faece8;
            padding: 25px;
            border-radius: 5px;
            border: 1px solid #e0bcae;
        }
        .btn-submit {
            background: #6f2c2c;
            color: white;
            border: none;
        }
        .product-img {
            width: 70px;
            height: 70px;
            border-radius: 5px;
            object-fit: cover;
        }
        .title-yellow {
            color: #d4a017 !important;
        }
        .title-yellow {
            color: #ffcc00;
            font-weight: 700;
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
            color: #ffffff !important;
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
        /* Tambahan untuk bg-maroon */
        .bg-maroon {
            background-color: #6f2c2c !important;
        }

        #ratingStars span {
        color: #ccc; /* abu-abu */
        transition: 0.2s;
        }

    #ratingStars span.active {
        color: #d4a017; /* kuning emas */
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

<!-- SECTION TESTIMONI -->
<section id="testimoni" class="bg-maroon py-5 header-offset">
    <div class="container">

        <h1 class="fw-bold mb-3" style="color:#f9d28c; font-size:42px;">
            TESTIMONI
        </h1>

        <p class="text-white fs-5" style="max-width: 1018px;">
            Aroha Catering selalu berkomitmen memberikan layanan terbaik
            dengan cita rasa yang konsisten, pengemasan rapi, serta ketepatan waktu pengiriman. 
            Berikut adalah beberapa ulasan dari klien yang pernah menggunakan layanan kami.
        </p>

    </div>
</section>

    <!-- TANGGAPAN PELANGGAN -->
    <div class="container my-5">
        <p class="section-title">TANGGAPAN PELANGGAN</p>
        <h2 class="big-title">SEMUA TESTIMONI DARI<br/>PELANGGAN TERBAIK</h2>
        <p class="mt-2">Berikan ulasan terbaik anda!</p>

        <div class="row mt-4">
            <!-- FORM -->
            <div class="col-lg-6">
            <div class="comment-box">

                <form id="reviewForm" method="POST" action="testimoni.php">

                    <!-- Nama Produk -->
                    <div class="d-flex align-items-center mb-3">
                        <img src="nasi_biryani.png" class="product-img me-3" alt="Nasi Briyani" />
                        <div>
                            <strong>Nasi Briyani</strong><br>
                            <small>Rp.100.000 • 1x</small>
                        </div>
                    </div>

                    <!-- HIDDEN: Nama Menu -->
                    <input type="hidden" name="nama_menu" value="Nasi Briyani">

                    <!-- HIDDEN: Nama User (kalau diperlukan nanti bisa login beneran) -->
                    <input type="hidden" name="nama" value="Pelanggan">

                    <label class="fw-bold">Rating</label>
                    <div id="ratingStars" class="rating" style="font-size: 30px; cursor: pointer;">
                        <span data-value="1">★</span>
                        <span data-value="2">★</span>
                        <span data-value="3">★</span>
                        <span data-value="4">★</span>
                        <span data-value="5">★</span>
                    </div>

                    <input type="hidden" name="rating" id="ratingInput" value="0">

                    <label class="fw-bold">Komentar</label>
                    <textarea name="komentar" class="form-control mb-3" rows="5" placeholder="Tambahkan Komentar..." required></textarea>

                    <button type="submit" class="btn btn-submit px-4">Kirim Ulasan</button>

                </form>

            </div>
        </div>


            <!-- TESTIMONI LIST -->
            <div class="col-lg-6">
                <section id="testimoni-list" class="mb-4">
                    <div class="testi-card mb-3">
                        <div class="rating mb-2">★ ★ ★ ★ ★</div>
                        <p>Makanannya enak semua! Pengiriman tepat waktu.</p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="https://via.placeholder.com/60" class="rounded-circle me-3" alt="PUTRA ATMAJA" />
                            <div>
                                <strong>PUTRA ATMAJA</strong><br>
                                <small>BEST KOMENTAR</small>
                            </div>
                        </div>
                    </div>

                    <div class="testi-card mb-3">
                        <div class="rating mb-2">★ ★ ★ ★ ★</div>
                        <p>Cateringnya rapi, bersih, dan rasanya juara.</p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="https://via.placeholder.com/60" class="rounded-circle me-3" alt="DEWA RANGGA" />
                            <div>
                                <strong>DEWA RANGGA</strong><br>
                                <small>BEST KOMENTAR</small>
                            </div>
                        </div>
                    </div>
                </section>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Submit review AJAX
document.getElementById("reviewForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    let response = await fetch("testimoni.php", {
        method: "POST",
        body: formData
    });

    let result = await response.text();

    if (result.trim() === "OK") {
        alert("Review berhasil dikirim!");
        location.reload();
    } else {
        alert("Error: " + result);
    }
});

// Rating bintang
const stars = document.querySelectorAll("#ratingStars span");
const ratingInput = document.getElementById("ratingInput");

stars.forEach((star) => {
    star.addEventListener("click", () => {
        let rating = star.getAttribute("data-value");
        ratingInput.value = rating;

        stars.forEach((s, index) => {
            if (index < rating) {
                s.classList.add("active"); // kuning
            } else {
                s.classList.remove("active"); // abu-abu
            }
        });
    });
});

</script>

</body>
</html>
