<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/artikel-detail.php
 * Standar     : Detail Bacaan Berita / Rilis Pers Desa Terintegrasi Database
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$id = (int)($_GET['id'] ?? 1);
$berita_list = $desa_db['berita'] ?? [];

// Cari berita sesuai ID
$artikel = null;
foreach ($berita_list as $b) {
    if ($b['id'] === $id) {
        $artikel = $b;
        break;
    }
}

// Fallback jika tidak ditemukan
if (!$artikel && !empty($berita_list)) {
    $artikel = $berita_list[0];
}
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <a href="artikel.php" style="color: var(--color-primary);">Warta Desa</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;"><?= htmlspecialchars(mb_strimwidth($artikel['judul'], 0, 45, '...')) ?></span>
</nav>

<div class="layout-grid">
  <div>
    <article class="card-desa" style="padding: 2rem;">
      <div style="display: flex; gap: 0.75rem; align-items: center; font-size: 0.8rem; color: var(--color-text-muted); margin-bottom: 0.75rem; flex-wrap: wrap;">
        <span class="badge badge-primary"><?= htmlspecialchars($artikel['kategori']) ?></span>
        <span><i class="fa-regular fa-calendar"></i> <?= htmlspecialchars($artikel['tanggal']) ?></span>
        <span><i class="fa-regular fa-user"></i> Ditulis oleh: <?= htmlspecialchars($artikel['penulis']) ?></span>
      </div>

      <h1 style="font-size: 1.85rem; color: var(--color-heading); line-height: 1.3; margin-bottom: 1.25rem;">
        <?= htmlspecialchars($artikel['judul']) ?>
      </h1>

      <div class="media-frame-16x9" style="border-radius: var(--radius-md); margin-bottom: 1.5rem;">
        <img src="<?= htmlspecialchars($artikel['foto']) ?>" alt="<?= htmlspecialchars($artikel['judul']) ?>">
      </div>

      <!-- Isi Artikel -->
      <div style="font-size: 1rem; color: var(--color-text-main); line-height: 1.8; margin-bottom: 2rem;">
        <?= $artikel['isi'] ?>
      </div>

      <!-- Bagikan Berita & Navigasi -->
      <div style="border-top: 1px solid var(--color-border); padding-top: 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.85rem;">
        <a href="artikel.php" class="btn btn-outline" style="font-size: 0.825rem;">
          <i class="fa-solid fa-arrow-left"></i> Kembali ke Warta Desa
        </a>
        <a href="https://wa.me/?text=<?= urlencode($artikel['judul'] . ' - Baca selengkapnya di Website Resmi Desa Bumirejo') ?>" 
           target="_blank" 
           rel="noopener noreferrer" 
           class="btn btn-primary" 
           style="background-color: #25D366; border-color: #25D366; font-size: 0.825rem;">
          <i class="fa-brands fa-whatsapp"></i> Bagikan ke WhatsApp
        </a>
      </div>
    </article>
  </div>

  <div>
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
  </div>
</div>

