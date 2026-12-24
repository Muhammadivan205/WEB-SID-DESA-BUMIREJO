<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : layouts/header.php
 * Standar     : OpenSID Theme Engine Architecture (Kompatibel Natra/Esensi)
 * Karakter    : Portal Pemdes Bersih, Bebas AI-Slop, Ringan & XSS-Safe
 * ==============================================================================
 */

// Pastikan skrip tidak diakses secara ilegal jika diterapkan dalam framework CI
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

// Gerbang login awal sebelum masuk ke web (kecuali verifikasi-surat.php)
$current_script = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
if ($current_script !== 'login.php' && $current_script !== 'verifikasi-surat.php') {
    if (empty($_SESSION['siteman_admin']) && empty($_SESSION['portal_role']) && !headers_sent()) {
        header('Location: login.php?next=' . urlencode($current_script));
        exit;
    }
}

// Gabungkan fallback array dengan pengaturan terpusat di database
$desa = array_merge($desa ?? [], $desa_config ?? []);

// Konfigurasi & Variabel Fallback Kontekstual Bumirejo (OpenSID Standard Variables)
$nama_desa        = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$nama_kecamatan   = htmlspecialchars($desa['nama_kecamatan'] ?? 'Mungkid', ENT_QUOTES, 'UTF-8');
$nama_kabupaten   = htmlspecialchars($desa['nama_kabupaten'] ?? 'Magelang', ENT_QUOTES, 'UTF-8');
$nama_provinsi    = htmlspecialchars($desa['nama_propinsi'] ?? 'Jawa Tengah', ENT_QUOTES, 'UTF-8');
$kode_pos         = htmlspecialchars($desa['kode_pos'] ?? '56512', ENT_QUOTES, 'UTF-8');
$email_desa       = htmlspecialchars($desa['email_desa'] ?? 'bumirejo30082012@gmail.com', ENT_QUOTES, 'UTF-8');
$telepon_desa     = htmlspecialchars($desa['telepon'] ?? '+62 811-6012-012', ENT_QUOTES, 'UTF-8');
$whatsapp_desa    = htmlspecialchars($desa['whatsapp'] ?? '628116012012', ENT_QUOTES, 'UTF-8');
$alamat_kantor    = htmlspecialchars($desa['alamat_kantor'] ?? 'Jl. Soekarno Hatta KM 03 Drojogan', ENT_QUOTES, 'UTF-8');

// Deteksi halaman aktif secara dinamis untuk underline menu navigasi
$script_name  = $_SERVER['SCRIPT_NAME'] ?? ($_SERVER['PHP_SELF'] ?? '');
$current_page = strtolower(basename($script_name));
if ($current_page === '' || substr($current_page, -4) !== '.php') {
    $req_path     = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
    $uri_base     = strtolower(basename($req_path));
    $current_page = ($uri_base !== '' && substr($uri_base, -4) === '.php') ? $uri_base : 'index.php';
}

$profil_pages = [
    'profil-aparatur.php',
    'tentang-desa.php',
    'lembaga-desa.php',
    'wilayah-dusun.php',
    'statistik-penduduk.php',
];
$transparansi_pages = [
    'apbdes.php',
    'rkpdes.php',
    'lppd.php',
    'unduh-dokumen.php',
];
$layanan_pages = [
    'layanan-surat.php',
    'cetak-surat.php',
    'verifikasi-surat.php',
];
$potensi_pages = [
    'produk-umkm.php',
    'potensi-tani.php',
];
$artikel_pages = [
    'artikel.php',
    'artikel-detail.php',
];
$kontak_pages = [
    'kontak.php',
];

$is_beranda      = ($current_page === 'index.php');
$is_profil       = in_array($current_page, $profil_pages, true);
$is_transparansi = in_array($current_page, $transparansi_pages, true);
$is_layanan      = in_array($current_page, $layanan_pages, true);
$is_potensi      = in_array($current_page, $potensi_pages, true);
$is_artikel      = in_array($current_page, $artikel_pages, true);
$is_kontak       = in_array($current_page, $kontak_pages, true);

// Title halaman dinamis
$page_title = isset($title) && !empty($title) 
    ? htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . " - Website Resmi Desa {$nama_desa}" 
    : "Website Resmi Desa {$nama_desa}, Kec. {$nama_kecamatan}, Kab. {$nama_kabupaten}";

// Path helper untuk aset statis tema
$theme_url = isset($theme_url) ? rtrim($theme_url, '/') : '../assets';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  
  <!-- Primary Meta Tags -->
  <title><?= $page_title ?></title>
  <meta name="title" content="<?= $page_title ?>">
  <meta name="description" content="Portal Sistem Informasi Desa Bumirejo, Kecamatan Mungkid, Kabupaten Magelang, Jawa Tengah. Pusat informasi publik, akuntabilitas APBDes, dan layanan administrasi persuratan warga online.">
  <meta name="keywords" content="Desa Bumirejo, Bumirejo Mungkid, Pemkab Magelang, OpenSID Magelang, Surat Desa Online, APBDes Bumirejo, Berita Desa Bumirejo">
  <meta name="author" content="Pemerintah Desa Bumirejo">
  <meta name="robots" content="index, follow">

  <!-- Open Graph / Facebook / WhatsApp Preview -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:title" content="<?= $page_title ?>">
  <meta property="og:description" content="Portal Resmi Desa Bumirejo, Kec. Mungkid, Kab. Magelang. Melayani administrasi persuratan kependudukan dan transparansi anggaran desa.">
  <meta property="og:image" content="<?= $theme_url ?>/img/og-bumirejo.jpg">

  <!-- Favicon Standar Pemkab Magelang -->
  <link rel="icon" type="image/png" href="<?= $theme_url ?>/img/logo-magelang.png">

  <!-- Google Fonts: Plus Jakarta Sans (Tipografi Resmi Instansi) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome 6 Icons (CDN Resmi) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Core Stylesheet Tema Bumirejo -->
  <link rel="stylesheet" href="<?= $theme_url ?>/css/style.css">
</head>
<body>

  <!-- =========================================================================
       1. TOPBAR INFORMASI & KONTAK LAYANAN KANTOR
       ========================================================================= -->

  <!-- =========================================================================
       2. RUNNING TEXT / PENGUMUMAN RESMI PEMERINTAH DESA (TICKER)
       ========================================================================= -->
  <div class="site-ticker" role="region" aria-label="Warta dan Pengumuman Terkini Desa Bumirejo">
    <div class="ticker-label">
      <i class="fa-solid fa-bullhorn" aria-hidden="true"></i> Warta Terkini
    </div>
    <div class="ticker-marquee-box">
      <div class="ticker-track">
        <span class="ticker-item">
          <strong>[Musrenbangdes]</strong> Pembahasan Rancangan RKPDes Bumirejo Tahun Anggaran 2027 di Aula Balai Desa.
        </span>
        <span class="ticker-item">
          <strong>[Kesehatan]</strong> Jadwal Layanan Posyandu Balita & Lansia Serentak di Dusun Drojogan & Dusun Dukuh mulai Senin depan.
        </span>
        <span class="ticker-item">
          <strong>[Administrasi]</strong> Permohonan Surat Keterangan Usaha (SKU) & Domisili kini dapat diajukan mandiri via menu Layanan Surat Online.
        </span>
        <span class="ticker-item">
          <strong>[Bansos]</strong> Validasi Data Terpadu Kesejahteraan Sosial (DTKS) Tahap 4 dibuka hingga akhir bulan di Seksi Kesejahteraan.
        </span>
      </div>
    </div>
  </div>

  <!-- =========================================================================
       3. SITE BRANDING & IDENTITAS PEMDES
       ========================================================================= -->
  <header class="site-branding-header">
    <div class="container">
      <div class="branding-wrapper">
        <!-- Logo & Nama Resmi Desa -->
        <a href="<?= isset($base_url) ? $base_url : 'index.php' ?>" class="brand-identity" title="Beranda Desa Bumirejo">
          <img src="<?= $theme_url ?>/img/logo-magelang.png" alt="Lambang Kabupaten Magelang" class="brand-logo-img" height="58">
          <div class="brand-title-wrap">
            <span class="brand-instansi-kabupaten">Pemerintah Kabupaten <?= $nama_kabupaten ?></span>
            <h1 class="brand-desa-name">DESA <?= strtoupper($nama_desa) ?></h1>
            <span class="brand-kecamatan-desc">Kecamatan <?= $nama_kecamatan ?> • Kode Pos <?= $kode_pos ?></span>
          </div>
        </a>

        <!-- Tombol Aksi Cepat Portal -->
        <div class="header-action-portal">
          <a href="layanan-surat.php" class="btn-header-layanan" title="Buat Pengajuan Surat Pengantar Kependudukan">
            <i class="fa-solid fa-envelope-open-text" aria-hidden="true"></i>
            <span>Layanan Surat Mandiri</span>
          </a>
          <a href="https://wa.me/<?= $whatsapp_desa ?>?text=Halo%20Admin%20Desa%20Bumirejo,%20saya%20ingin%20menyampaikan%20aduan/pertanyaan" target="_blank" rel="noopener noreferrer" class="btn-header-lapor" title="Kanal Aduan Cepat WhatsApp Siaga Desa">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            <span>Aduan Warga</span>
          </a>
        </div>
      </div>
    </div>
  </header>

  <!-- =========================================================================
       4. NAVIGASI UTAMA (RESPONSIVE MULTI-LEVEL DROPDOWN)
       ========================================================================= -->
  <nav class="site-navigation-bar" aria-label="Navigasi Utama Situs">
    <div class="container nav-container">
      <!-- Menu Navigasi Desktop -->
      <ul class="nav-desktop-menu">
        <li<?= $is_beranda ? ' class="active"' : '' ?>>
          <a href="index.php"<?= $is_beranda ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-house" aria-hidden="true"></i> Beranda</a>
        </li>
        <li<?= $is_profil ? ' class="active"' : '' ?>>
          <a href="#profil" aria-haspopup="true">
            Profil Desa <i class="fa-solid fa-chevron-down chevron" aria-hidden="true"></i>
          </a>
          <ul class="nav-dropdown" aria-label="Submenu Profil Desa">
            <li<?= $current_page === 'profil-aparatur.php' ? ' class="active"' : '' ?>><a href="profil-aparatur.php"<?= $current_page === 'profil-aparatur.php' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-users-gear" aria-hidden="true"></i> Struktur Aparatur & Pamong</a></li>
            <li<?= $current_page === 'tentang-desa.php' ? ' class="active"' : '' ?>><a href="tentang-desa.php"<?= $current_page === 'tentang-desa.php' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-landmark" aria-hidden="true"></i> Sejarah, Visi & Misi</a></li>
            <li<?= $current_page === 'lembaga-desa.php' ? ' class="active"' : '' ?>><a href="lembaga-desa.php"<?= $current_page === 'lembaga-desa.php' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-sitemap" aria-hidden="true"></i> BPD, LPMD & RT/RW</a></li>
            <li<?= $current_page === 'wilayah-dusun.php' ? ' class="active"' : '' ?>><a href="wilayah-dusun.php"<?= $current_page === 'wilayah-dusun.php' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i> Wilayah Dusun & Batas Desa</a></li>
            <li<?= $current_page === 'statistik-penduduk.php' ? ' class="active"' : '' ?>><a href="statistik-penduduk.php"<?= $current_page === 'statistik-penduduk.php' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-chart-column" aria-hidden="true"></i> Statistik & Demografi Penduduk</a></li>
          </ul>
        </li>
        <li<?= $is_transparansi ? ' class="active"' : '' ?>>
          <a href="#transparansi" aria-haspopup="true">
            Transparansi <i class="fa-solid fa-chevron-down chevron" aria-hidden="true"></i>
          </a>
          <ul class="nav-dropdown" aria-label="Submenu Transparansi Anggaran">
            <li<?= $current_page === 'apbdes.php' ? ' class="active"' : '' ?>><a href="apbdes.php"<?= $current_page === 'apbdes.php' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-chart-pie" aria-hidden="true"></i> APBDes 2026 Transparan</a></li>
            <li<?= $current_page === 'rkpdes.php' ? ' class="active"' : '' ?>><a href="rkpdes.php"<?= $current_page === 'rkpdes.php' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-file-contract" aria-hidden="true"></i> Dokumen RKPDes & RPJMDes</a></li>
            <li<?= $current_page === 'lppd.php' ? ' class="active"' : '' ?>><a href="lppd.php"<?= $current_page === 'lppd.php' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-file-invoice" aria-hidden="true"></i> LPPD Akhir Tahun Anggaran</a></li>
          </ul>
        </li>
        <li<?= $is_layanan ? ' class="active"' : '' ?>>
          <a href="layanan-surat.php"<?= $is_layanan ? ' aria-current="page"' : '' ?>>
            <i class="fa-solid fa-file-pen" aria-hidden="true"></i> Layanan Surat Warga
          </a>
        </li>
        <li<?= $is_potensi ? ' class="active"' : '' ?>>
          <a href="#potensi" aria-haspopup="true">
            Potensi & UMKM <i class="fa-solid fa-chevron-down chevron" aria-hidden="true"></i>
          </a>
          <ul class="nav-dropdown" aria-label="Submenu Potensi Desa">
            <li<?= $current_page === 'produk-umkm.php' ? ' class="active"' : '' ?>><a href="produk-umkm.php"<?= $current_page === 'produk-umkm.php' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-store" aria-hidden="true"></i> Katalog UMKM & Produk Desa</a></li>
            <li<?= $current_page === 'potensi-tani.php' ? ' class="active"' : '' ?>><a href="potensi-tani.php"<?= $current_page === 'potensi-tani.php' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-wheat-awn" aria-hidden="true"></i> Pertanian & Hasil Bumi</a></li>
          </ul>
        </li>
        <li<?= $is_artikel ? ' class="active"' : '' ?>>
          <a href="artikel.php"<?= $is_artikel ? ' aria-current="page"' : '' ?>>Warta Desa</a>
        </li>
        <li<?= $is_kontak ? ' class="active"' : '' ?>>
          <a href="kontak.php"<?= $is_kontak ? ' aria-current="page"' : '' ?>>Kontak & Lokasi</a>
        </li>
      </ul>

      <!-- Form Pencarian Publik Desktop -->
      <div class="nav-search-box">
        <form action="artikel.php" method="GET" class="nav-search-form" role="search">
          <input type="search" name="cari" class="nav-search-input" placeholder="Cari informasi..." aria-label="Cari informasi berita atau regulasi">
          <button type="submit" class="nav-search-btn" aria-label="Mulai Pencarian">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
          </button>
        </form>
      </div>

      <!-- Tombol Trigger Navigasi Mobile -->
      <button type="button" class="nav-mobile-toggle" id="mobileNavToggle" aria-label="Buka Menu Navigasi">
        <i class="fa-solid fa-bars" aria-hidden="true"></i> Menu
      </button>
    </div>
  </nav>

  <!-- =========================================================================
       5. OFFCANVAS DRAWER UNTUK SMARTPHONE / TABLET
       ========================================================================= -->
  <div class="mobile-nav-overlay" id="mobileNavOverlay" aria-hidden="true"></div>
  <aside class="mobile-nav-drawer" id="mobileNavDrawer" aria-label="Menu Mobile Desa Bumirejo">
    <div class="mobile-nav-header">
      <span class="mobile-nav-title">Menu Portal Desa</span>
      <button type="button" class="mobile-nav-close" id="mobileNavClose" aria-label="Tutup Menu">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
      </button>
    </div>
    <ul class="mobile-nav-list">
      <li<?= $is_beranda ? ' class="active"' : '' ?>><a href="index.php"<?= $is_beranda ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-house"></i> Beranda</a></li>
      <li<?= $is_profil ? ' class="active"' : '' ?>>
        <a href="#" class="mobile-dropdown-toggle">
          <span><i class="fa-solid fa-building-columns"></i> Profil Desa</span>
          <i class="fa-solid fa-chevron-down"></i>
        </a>
        <ul class="mobile-nav-sublist">
          <li<?= $current_page === 'profil-aparatur.php' ? ' class="active"' : '' ?>><a href="profil-aparatur.php">Struktur Pamong & Aparatur</a></li>
          <li<?= $current_page === 'tentang-desa.php' ? ' class="active"' : '' ?>><a href="tentang-desa.php">Visi, Misi & Gambaran Umum</a></li>
          <li<?= $current_page === 'lembaga-desa.php' ? ' class="active"' : '' ?>><a href="lembaga-desa.php">BPD & Lembaga Kemasyarakatan</a></li>
          <li<?= $current_page === 'wilayah-dusun.php' ? ' class="active"' : '' ?>><a href="wilayah-dusun.php">Pembagian Wilayah Dusun</a></li>
          <li<?= $current_page === 'statistik-penduduk.php' ? ' class="active"' : '' ?>><a href="statistik-penduduk.php">Statistik & Demografi Penduduk</a></li>
        </ul>
      </li>
      <li<?= $is_transparansi ? ' class="active"' : '' ?>>
        <a href="#" class="mobile-dropdown-toggle">
          <span><i class="fa-solid fa-chart-line"></i> Transparansi APBDes</span>
          <i class="fa-solid fa-chevron-down"></i>
        </a>
        <ul class="mobile-nav-sublist">
          <li<?= $current_page === 'apbdes.php' ? ' class="active"' : '' ?>><a href="apbdes.php">Realisasi APBDes 2026</a></li>
          <li<?= $current_page === 'rkpdes.php' ? ' class="active"' : '' ?>><a href="rkpdes.php">Dokumen RKPDes & RPJMDes</a></li>
          <li<?= $current_page === 'lppd.php' ? ' class="active"' : '' ?>><a href="lppd.php">Laporan Penyelenggaraan (LPPD)</a></li>
        </ul>
      </li>
      <li<?= $is_layanan ? ' class="active"' : '' ?>><a href="layanan-surat.php"<?= $is_layanan ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-file-pen"></i> Layanan Surat Mandiri</a></li>
      <li<?= $is_potensi ? ' class="active"' : '' ?>><a href="produk-umkm.php"<?= $is_potensi ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-store"></i> Produk UMKM Warga</a></li>
      <li<?= $is_artikel ? ' class="active"' : '' ?>><a href="artikel.php"<?= $is_artikel ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-newspaper"></i> Warta & Pengumuman</a></li>
      <li<?= $is_kontak ? ' class="active"' : '' ?>><a href="kontak.php"<?= $is_kontak ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-headset"></i> Kontak & Pengaduan</a></li>
    </ul>
  </aside>

  <!-- Container Pembungkus Konten Utama Situs -->
  <main class="site-main-content">
    <div class="container">
