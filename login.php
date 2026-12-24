<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : login.php
 * Deskripsi   : Halaman Gerbang Masuk Awal (Login Admin atau Masuk Warga Tanpa Login)
 * ==============================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/data/db.php';

// Sanitasi target redirect lokal agar aman dari open redirect
$next_raw = trim($_GET['next'] ?? $_POST['next'] ?? 'index.php');
$allowed_next = [
    'index.php', 'layanan-surat.php', 'kontak.php', 'statistik-penduduk.php',
    'profil-aparatur.php', 'apbdes.php', 'artikel.php', 'siteman.php'
];
$next_page = in_array(basename($next_raw), $allowed_next, true) ? basename($next_raw) : 'index.php';

// Logout / Ganti Mode
if (isset($_GET['logout'])) {
    unset($_SESSION['siteman_admin'], $_SESSION['portal_role']);
    header('Location: login.php');
    exit;
}

// Masuk sebagai Warga (Tanpa Login / Register)
if (($_GET['mode'] ?? '') === 'warga' || isset($_POST['masuk_warga'])) {
    unset($_SESSION['siteman_admin']);
    $_SESSION['portal_role'] = 'warga';
    header('Location: ' . $next_page);
    exit;
}

// Masuk sebagai Admin (Default: username "admin", password kosong)
$login_err = null;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['login_siteman'])) {
    $expected_pass = (string)($desa_db['pengaturan']['admin_password'] ?? '');
    $u = trim($_POST['username'] ?? '');
    $p = (string)($_POST['password'] ?? '');
    if (strtolower($u) === 'admin' && $p === $expected_pass) {
        $_SESSION['siteman_admin'] = true;
        $_SESSION['portal_role'] = 'admin';
        header('Location: siteman.php');
        exit;
    }
    $login_err = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Selamat Datang - Portal Resmi Desa Bumirejo</title>
  <link rel="icon" type="image/png" href="assets/img/logo-magelang.png">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background: linear-gradient(135deg, #0D281E 0%, #115E3C 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.25rem;">
  <div style="background: #FFFFFF; border-radius: 16px; max-width: 460px; width: 100%; padding: 2rem; box-shadow: 0 22px 50px rgba(0,0,0,0.3);">
    <div style="text-align: center; margin-bottom: 1.4rem;">
      <img src="assets/img/logo-magelang.png" alt="Logo Kabupaten Magelang" style="height: 60px; width: auto; display: inline-block; margin-bottom: 0.65rem;">
      <h1 style="font-size: 1.35rem; margin: 0 0 0.25rem 0; color: #0F172A; font-weight: 800;">Portal Resmi Desa <?= htmlspecialchars($desa_config['nama_desa'] ?? 'Bumirejo') ?></h1>
      <p style="font-size: 0.85rem; color: #64748B; margin: 0;">Kecamatan <?= htmlspecialchars($desa_config['nama_kecamatan'] ?? 'Mungkid') ?>, Kabupaten <?= htmlspecialchars($desa_config['nama_kabupaten'] ?? 'Magelang') ?></p>
    </div>

    <?php if ($login_err): ?>
      <div style="background: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B; padding: 0.75rem 1rem; border-radius: 8px; font-size: 0.85rem; margin-bottom: 1rem;">
        <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($login_err, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <!-- Pilihan 1: Warga (Tanpa Login) -->
    <div style="background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 10px; padding: 1rem; margin-bottom: 1.25rem;">
      <div style="font-size: 0.85rem; font-weight: 700; color: #166534; margin-bottom: 0.35rem;">
        <i class="fa-solid fa-users"></i> Masuk sebagai Warga (Tanpa Login / Register)
      </div>
      <p style="font-size: 0.8rem; color: #15803D; margin: 0 0 0.75rem 0;">
        Untuk pengajuan surat, laporan/pengaduan warga, dan melihat informasi desa.
      </p>
      <a href="login.php?mode=warga&next=<?= urlencode($next_page) ?>" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.7rem; font-size: 0.925rem; margin-bottom: 0.5rem;">
        <i class="fa-solid fa-door-open"></i> Masuk ke Website Warga
      </a>
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
        <a href="login.php?mode=warga&next=layanan-surat.php" class="btn btn-outline" style="justify-content: center; font-size: 0.78rem; padding: 0.45rem; background: #FFF;">
          <i class="fa-solid fa-file-pen"></i> Ajukan Surat
        </a>
        <a href="login.php?mode=warga&next=kontak.php" class="btn btn-outline" style="justify-content: center; font-size: 0.78rem; padding: 0.45rem; background: #FFF;">
          <i class="fa-solid fa-bullhorn"></i> Pengaduan Warga
        </a>
      </div>
    </div>

    <!-- Pilihan 2: Login Admin -->
    <div style="border-top: 1px solid #E2E8F0; padding-top: 1.15rem;">
      <div style="font-size: 0.825rem; font-weight: 700; color: #334155; margin-bottom: 0.65rem;">
        <i class="fa-solid fa-user-shield"></i> Login Admin / Operator Desa (Kelola CRUD)
      </div>
      <form method="POST" action="login.php">
        <input type="hidden" name="login_siteman" value="1">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.6rem; margin-bottom: 0.75rem;">
          <div>
            <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #475569; margin-bottom: 0.25rem;">Username</label>
            <input type="text" name="username" value="" required autocomplete="username" placeholder="Masukkan username" style="width: 100%; padding: 0.55rem 0.75rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem;">
          </div>
          <div>
            <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #475569; margin-bottom: 0.25rem;">Password</label>
            <input type="password" name="password" value="" autocomplete="current-password" placeholder="Masukkan password" style="width: 100%; padding: 0.55rem 0.75rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.875rem;">
          </div>
        </div>
        <button type="submit" class="btn btn-outline" style="width: 100%; justify-content: center; padding: 0.65rem; font-size: 0.875rem; border-color: #0F172A; color: #0F172A;">
          <i class="fa-solid fa-right-to-bracket"></i> Login Admin
        </button>
      </form>
    </div>
  </div>
</body>
</html>
