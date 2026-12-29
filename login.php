<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : login.php
 * Deskripsi   : Halaman Login Khusus Admin / Operator Desa
 * ==============================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/data/db.php';

// Sanitasi target redirect lokal (khusus halaman publik)
$next_raw = trim($_GET['next'] ?? $_POST['next'] ?? 'index.php');
$allowed_next = [
    'index.php', 'layanan-surat.php', 'kontak.php', 'statistik-penduduk.php',
    'profil-aparatur.php', 'apbdes.php', 'artikel.php', 'tentang-desa.php',
    'wilayah-dusun.php', 'lembaga-desa.php', 'rkpdes.php', 'lppd.php',
    'produk-umkm.php', 'potensi-tani.php', 'artikel-detail.php'
];
$next_page = in_array(basename($next_raw), $allowed_next, true) ? basename($next_raw) : 'index.php';

// Logout admin -> kembali ke halaman utama publik
if (isset($_GET['logout'])) {
    unset($_SESSION['siteman_admin'], $_SESSION['portal_role']);
    header('Location: index.php');
    exit;
}

// Kompatibilitas tautan lama mode warga -> langsung ke halaman publik
if (($_GET['mode'] ?? '') === 'warga' || isset($_POST['masuk_warga'])) {
    unset($_SESSION['siteman_admin']);
    $_SESSION['portal_role'] = 'warga';
    header('Location: ' . $next_page);
    exit;
}

// Jika sudah login sebagai admin, langsung masuk ke panel Siteman
if (!empty($_SESSION['siteman_admin'])) {
    header('Location: siteman.php');
    exit;
}

// Proses Login Admin (Default: username "admin", password dari data/desa_data.json / db.php)
$login_err = null;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['login_siteman'])) {
    $expected_pass = (string)($desa_db['pengaturan']['admin_password'] ?? '');
    $u = trim($_POST['username'] ?? '');
    $p = (string)($_POST['password'] ?? '');

    $pass_info  = password_get_info($expected_pass);
    $pass_valid = !empty($pass_info['algo'])
        ? password_verify($p, $expected_pass)
        : hash_equals($expected_pass, $p);

    if (strtolower($u) === 'admin' && $pass_valid) {
        session_regenerate_id(true);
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
  <title>Login Admin - Portal Resmi Desa <?= htmlspecialchars($desa_config['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="icon" type="image/png" href="assets/img/logo-magelang.png">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background: linear-gradient(135deg, #0D281E 0%, #115E3C 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.25rem;">
  <div style="background: #FFFFFF; border-radius: 16px; max-width: 420px; width: 100%; padding: 2rem; box-shadow: 0 22px 50px rgba(0,0,0,0.3);">
    <div style="text-align: center; margin-bottom: 1.5rem;">
      <img src="assets/img/logo-magelang.png" alt="Logo Kabupaten Magelang" style="height: 60px; width: auto; display: inline-block; margin-bottom: 0.65rem;">
      <h1 style="font-size: 1.3rem; margin: 0 0 0.25rem 0; color: #0F172A; font-weight: 800;">Login Admin Desa <?= htmlspecialchars($desa_config['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8') ?></h1>
      <p style="font-size: 0.82rem; color: #64748B; margin: 0;">Kecamatan <?= htmlspecialchars($desa_config['nama_kecamatan'] ?? 'Mungkid', ENT_QUOTES, 'UTF-8') ?>, Kabupaten <?= htmlspecialchars($desa_config['nama_kabupaten'] ?? 'Magelang', ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <?php if ($login_err): ?>
      <div style="background: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B; padding: 0.75rem 1rem; border-radius: 8px; font-size: 0.85rem; margin-bottom: 1rem;">
        <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($login_err, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <input type="hidden" name="login_siteman" value="1">
      <input type="hidden" name="next" value="<?= htmlspecialchars($next_page, ENT_QUOTES, 'UTF-8') ?>">

      <div style="margin-bottom: 0.85rem;">
        <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #334155; margin-bottom: 0.3rem;">Username</label>
        <input type="text" name="username" required autocomplete="username" placeholder="Masukkan username admin" style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
      </div>

      <div style="margin-bottom: 1.15rem;">
        <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #334155; margin-bottom: 0.3rem;">Password</label>
        <input type="password" name="password" autocomplete="current-password" placeholder="Masukkan password admin" style="width: 100%; padding: 0.6rem 0.8rem; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.7rem; font-size: 0.9rem;">
        <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Panel Admin
      </button>
    </form>

    <div style="text-align: center; margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #E2E8F0;">
      <a href="index.php" style="font-size: 0.82rem; font-weight: 600; color: #115E3C; text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda Warga
      </a>
    </div>
  </div>
</body>
</html>
