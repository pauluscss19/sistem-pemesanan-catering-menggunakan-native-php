<?php
session_start();
require_once "config.php";

/**
 * NOTE:
 * Kalau tabel pemesanan_user belum punya kolom harga / tanggal:
 * ALTER TABLE pemesanan_user ADD COLUMN harga DOUBLE NOT NULL AFTER jumlah;
 * ALTER TABLE pemesanan_user ADD COLUMN tanggal DATETIME DEFAULT CURRENT_TIMESTAMP;
 */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    ini_set('display_errors', 0);
    error_reporting(E_ALL);

    try {
        // ambil data dari form
        $nama_pemesan   = trim($_POST['nama'] ?? '');        // input name="nama" -> masuk ke kolom nama_pemesan
        $email          = trim($_POST['email'] ?? '');
        $telepon        = trim($_POST['telepon'] ?? '');
        $alamat         = trim($_POST['alamat'] ?? '');
        $nama_pesanan   = trim($_POST['nama_pesanan'] ?? '');
        $detail_pesanan = trim($_POST['detail_pesanan'] ?? '');
        $jumlah         = (int)($_POST['jumlah'] ?? 0);
        $harga          = (float)($_POST['harga'] ?? 0);

        if ($nama_pemesan==='' || $email==='' || $telepon==='' || $alamat==='' || $nama_pesanan==='' || $jumlah<=0) {
            http_response_code(400);
            echo json_encode(["status"=>"ERR","message"=>"Data belum lengkap / tidak valid"]);
            exit;
        }

        // kalau harga belum diisi, minimal jangan 0 (opsional)
        if ($harga <= 0) $harga = 0;

        $status = "belum_bayar";

        // ✅ SESUAI STRUKTUR TABEL KAMU
        $sql = "INSERT INTO pemesanan_user
                (nama_pemesan, email, telepon, alamat, nama_pesanan, detail_pesanan, jumlah, harga, status, tanggal_pesan)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            http_response_code(500);
            echo json_encode(["status"=>"ERR","message"=>"Prepare gagal: ".$conn->error]);
            exit;
        }

        $stmt->bind_param(
            "ssssssids",
            $nama_pemesan,
            $email,
            $telepon,
            $alamat,
            $nama_pesanan,
            $detail_pesanan,
            $jumlah,
            $harga,
            $status
        );

        if (!$stmt->execute()) {
            http_response_code(500);
            echo json_encode(["status"=>"ERR","message"=>"Execute gagal: ".$stmt->error]);
            exit;
        }

        $order_id = $stmt->insert_id;
        $stmt->close();

        // WA link
        $no_wa = "6287859889780"; // ganti kalau perlu
        $total = $harga * $jumlah;

        $msg = "Halo Admin Aroha Catering, saya sudah kirim pesanan:\n"
             . "ID Pesanan: #$order_id\n"
             . "Nama: $nama_pemesan\n"
             . "Email: $email\n"
             . "Telepon: $telepon\n"
             . "Alamat: $alamat\n"
             . "Pesanan: $nama_pesanan\n"
             . "Detail: $detail_pesanan\n"
             . "Jumlah: $jumlah\n"
             . "Harga: Rp" . number_format($harga,0,',','.') . "\n"
             . "Total: Rp" . number_format($total,0,',','.');

        $wa_link = "https://wa.me/$no_wa?text=" . urlencode($msg);

        echo json_encode([
            "status"   => "OK",
            "order_id" => $order_id,
            "wa_link"  => $wa_link
        ]);
        exit;

    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(["status"=>"ERR","message"=>"Server error: ".$e->getMessage()]);
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { font-family:'Poppins',sans-serif; background-color:#f9f5f3; }
        .custom-navbar { background:#fff; padding:12px 0; box-shadow:0 2px 4px rgba(0,0,0,0.1); }
        .logo-header { height:52px; }

        .hero-section{
            background-color:#6d1a17;
            padding:80px 0;
            color:#f6d7a7;
            padding-top:140px;
        }
        .hero-section h1{ font-size:42px; font-weight:700; }
        .hero-section p{ font-size:20px; margin-top:10px; }

        .content-box{
            background:#fff4f2;
            border-radius:10px;
            padding:40px;
            box-shadow:0 2px 6px rgba(0,0,0,0.1);
            margin-bottom:120px;
        }

        .btn-submit{ background:#6d1a17; color:#f6d7a7; font-weight:600; padding:10px; }
        .btn-submit:hover{ background:#591513; color:#fff; }

        .modal-content{
            background:#fff4f2;
            border-radius:20px;
            padding:40px;
            text-align:center;
        }
        .modal-title{ font-weight:700; color:#6d1a17; }
        .modal-body p{ color:#6d1a17; }
        .btn-modal{
            background:#6d1a17;
            color:#f6d7a7;
            font-weight:600;
            width:160px;
            padding:10px;
            border-radius:10px;
            border:none;
        }
        .btn-modal:hover{ filter:brightness(0.95); }

        .btn-wa{ background:#198754; color:#fff; }
        .btn-wa:hover{ filter:brightness(0.95); }

        .footer{
            background:#6f2c2c;
            color:white;
            padding:60px 0 80px 0;
            width:100%;
            margin-top:80px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.html">
      <img src="logo.png" alt="Aroha Catering" class="logo-header">
    </a>
  </div>
</nav>

<section class="hero-section text-center">
  <div class="container">
    <h1>FORM PEMESANAN</h1>
    <p>Silahkan isi form pemesanan untuk detail rincian pesanan lebih lanjut.</p>
  </div>
</section>

<section class="container my-5">
  <div class="content-box">
    <form id="formPemesanan">
      <div class="mb-3">
        <label class="form-label fw-semibold">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" placeholder="Masukkan alamat email" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Nomor Telepon</label>
        <input type="text" name="telepon" class="form-control" placeholder="Masukkan nomor telepon" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Alamat</label>
        <input type="text" name="alamat" class="form-control" placeholder="Masukkan Alamat" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Nama Pesanan</label>
        <input type="text" name="nama_pesanan" class="form-control" placeholder="Masukkan nama pesanan" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Detail Pesanan</label>
        <textarea name="detail_pesanan" class="form-control" placeholder="Masukkan detail pesanan" rows="4"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Jumlah Pesanan</label>
        <input type="number" name="jumlah" class="form-control" placeholder="Masukkan jumlah pesanan" min="1" required>
      </div>

      <div class="mb-4">
        <label class="form-label fw-semibold">Harga (per item)</label>
        <input type="number" name="harga" class="form-control" placeholder="Contoh: 20000" min="1" required>
      </div>

      <button type="button" class="btn btn-submit w-100" data-bs-toggle="modal" data-bs-target="#confirmModal">
        Kirim
      </button>
    </form>
  </div>
</section>

<div class="modal fade" id="confirmModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <h3 class="modal-title mb-3">ANDA YAKIN INGIN MENGIRIM PESANAN?</h3>
      <div class="modal-body">
        <p>Pastikan data pesanan Anda sudah benar. Setelah dikirim, tim Aroha Catering akan segera menghubungi Anda.</p>
      </div>
      <div class="d-flex justify-content-center gap-4 pb-4">
        <button class="btn btn-modal" data-bs-dismiss="modal">BATAL</button>
        <button class="btn btn-modal" id="btnKirim">KIRIM</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <h3 class="modal-title mb-3">PESANAN BERHASIL TERKIRIM!</h3>
      <div class="modal-body">
        <p>Terima kasih telah melakukan pemesanan. Tim Aroha Catering akan segera menghubungi Anda.</p>
        <p class="mb-0">Urutan Pesanan: <b id="orderIdText">-</b></p>
      </div>

      <div class="d-flex justify-content-center gap-3 pb-4 flex-wrap">
        <button class="btn btn-modal" data-bs-dismiss="modal">TUTUP</button>

        <button class="btn btn-modal" onclick="location.href='status_pesanan.php'">
          LIHAT STATUS
        </button>

        <a class="btn btn-modal btn-wa" id="btnWhatsapp" href="#" target="_blank" rel="noopener">
          WHATSAPP
        </a>
      </div>
    </div>
  </div>
</div>

<footer class="footer w-100">
  <div class="container">
    <hr>
    <div class="d-flex justify-content-between small pt-2">
      <span>ALLRIGHT RESERVED – AROHA CATERING</span>
      <span>DISCLAIMER &nbsp;&nbsp; PRIVACY POLICY &nbsp;&nbsp; TERM OF USE</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById('btnKirim').addEventListener('click', async function (e) {
  e.preventDefault();

  const form = document.getElementById('formPemesanan');
  const formData = new FormData(form);

  const res = await fetch("form_pemesanan.php", { method: "POST", body: formData });

  // BACA TEXT DULU (biar kalau bukan JSON bisa kelihatan)
  const text = await res.text();

  let data;
  try {
    data = JSON.parse(text);
  } catch (err) {
    alert("Server mengirim bukan JSON. Isi respon:\n\n" + text);
    return;
  }

  if (data.status === "OK") {
    const m1 = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
    m1.hide();

    document.getElementById('orderIdText').innerText = "#" + data.order_id;
    document.getElementById('btnWhatsapp').href = data.wa_link;

    const m2 = new bootstrap.Modal(document.getElementById('successModal'));
    m2.show();
  } else {
    alert(data.message || "Terjadi error.");
  }
});
</script>

</body>
</html>
