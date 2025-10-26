<?php
// (opsional) mulai session jika ingin dipakai untuk autentikasi lanjutan
session_start();

// Kredensial contoh (bisa Anda ganti / ambil dari DB nanti)
$VALID_USERNAME = "admin";
$VALID_PASSWORD = "12345";

// Ambil data POST dengan sanitasi sederhana
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? (string)$_POST['password'] : '';

// Fungsi kecil untuk escape output HTML
function e($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

// Validasi kredensial
$authenticated = ($username === $VALID_USERNAME && $password === $VALID_PASSWORD);

// Jika ingin menyimpan status login di session (opsional)
// if ($authenticated) {
//   $_SESSION['logged_in'] = true;
//   $_SESSION['username'] = $username;
// }

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= $authenticated ? 'Login Berhasil' : 'Login Gagal'; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(135deg,#0f172a 0%, #111827 100%);
      display: grid; place-items: center; color: #e5e7eb;
    }
    .panel {
      width: min(92vw, 560px);
      background: rgba(255,255,255,.08);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255,255,255,.18);
      border-radius: 18px;
      box-shadow: 0 15px 60px rgba(0,0,0,.35);
    }
    .btn-gradient {
      background: linear-gradient(135deg,#6366f1,#22d3ee);
      border: none;
    }
    .btn-gradient:hover { filter: brightness(1.05); }
    a.muted { color: #a5b4fc; text-decoration: none; }
    a.muted:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="panel p-4 p-md-5">
    <?php if ($authenticated): ?>
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="text-success fs-3"><i class="bi bi-check-circle-fill"></i></div>
        <h1 class="h4 mb-0">Login Berhasil</h1>
      </div>
      <p class="mb-4">Selamat datang, <strong><?= e($username) ?></strong>. Kamu berhasil masuk.</p>

      <div class="card bg-dark border-0 text-light mb-4">
        <div class="card-body">
          <h2 class="h6 text-secondary mb-2">Halo Mas Raff & Mba Meyla</h2>
          <p class="mb-0">Yauda Iya..</p>
        </div>
      </div>

      <div class="d-flex gap-2">
        <a class="btn btn-gradient" href="index.html"><i class="bi bi-box-arrow-right me-1"></i> Keluar</a>
        <a class="btn btn-outline-light" href="#"><i class="bi bi-speedometer2 me-1"></i> Buka Dashboard</a>
      </div>

    <?php else: ?>
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="text-danger fs-3"><i class="bi bi-x-circle-fill"></i></div>
        <h1 class="h4 mb-0">Login Gagal</h1>
      </div>

      <div class="alert alert-danger border-0" role="alert">
        Username atau password salah. Silakan coba lagi.
      </div>

      <div class="d-flex gap-2">
        <a class="btn btn-gradient" href="index.html"><i class="bi bi-arrow-left me-1"></i> Kembali ke Login</a>
        <button class="btn btn-outline-light" onclick="window.history.back();">
          <i class="bi bi-arrow-counterclockwise me-1"></i> Halaman Sebelumnya
        </button>
      </div>
    <?php endif; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
