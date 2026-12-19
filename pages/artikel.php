<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/artikel.php
 * Standar     : Indeks Warta Berita & Pengumuman Desa Terintegrasi CRUD
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$berita_list = $desa_db['berita'] ?? [];

// Filter Pencarian
$cari = trim($_GET['cari'] ?? '');
$kategori = trim($_GET['kategori'] ?? '');

if ($cari !== '') {
    $berita_list = array_filter($berita_list, function($b) use ($cari) {
        return stripos($b['judul'], $cari) !== false || stripos($b['ringkasan'], $cari) !== false;
    });
}

if ($kategori !== '') {
    $berita_list = array_filter($berita_list, function($b) use ($kategori) {
        return strcasecmp($b['kategori'], $kategori) === 0;
    });
}
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Warta & Pengumuman Desa</span>
</nav>

<!-- Header Section & Filter Pencarian -->
<div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
  <div>
    <span class="badge badge-primary" style="margin-bottom: 0.4rem;">Pusat Informasi Publik</span>
    <h2 style="font-size: 1.6rem; color: var(--color-heading); margin: 0 0 0.35rem 0;">
      Warta & Kabar Terkini Desa <?= $nama_desa ?>
    </h2>
    <p style="font-size: 0.9rem; color: var(--color-text-muted); margin: 0;">
      Publikasi kegiatan pembangunan, maklumat pelayanan, dan agenda kemasyarakatan.
    </p>
  </div>
  <div>
    <a href="siteman.php?tab=berita" class="btn btn-outline" style="font-size: 0.85rem;" title="Tulis & Kelola Berita Desa">
      <i class="fa-solid fa-pen-to-square"></i> Kelola Warta (CRUD Admin)
    </a>
  </div>
</div>

<div class="layout-grid">
  <div>
    <!-- Form Filter Cepat Kategori -->
    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
      <a href="artikel.php" class="btn <?= empty($kategori) ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 0.8rem; padding: 0.35rem 0.85rem;">Semua</a>
      <a href="artikel.php?kategori=Pemerintahan" class="btn <?= $kategori === 'Pemerintahan' ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 0.8rem; padding: 0.35rem 0.85rem;">Pemerintahan</a>
      <a href="artikel.php?kategori=Pertanian" class="btn <?= $kategori === 'Pertanian' ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 0.8rem; padding: 0.35rem 0.85rem;">Pertanian</a>
      <a href="artikel.php?kategori=Kesehatan" class="btn <?= $kategori === 'Kesehatan' ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 0.8rem; padding: 0.35rem 0.85rem;">Kesehatan</a>
      <a href="artikel.php?kategori=Pemberdayaan" class="btn <?= $kategori === 'Pemberdayaan' ? 'btn-primary' : 'btn-outline' ?>" style="font-size: 0.8rem; padding: 0.35rem 0.85rem;">Pemberdayaan</a>
    </div>

    <?php if (empty($berita_list)): ?>
      <div class="card-desa" style="padding: 2.5rem; text-align: center;">
        <i class="fa-solid fa-magnifying-glass" style="font-size: 2rem; color: var(--color-text-muted); margin-bottom: 0.75rem;"></i>
        <h4 style="color: var(--color-heading); margin-bottom: 0.35rem;">Tidak Ada Artikel Ditemukan</h4>
        <p style="font-size: 0.85rem; color: var(--color-text-muted); margin: 0;">Silakan coba kata kunci lain atau pilih kategori yang berbeda.</p>
      </div>
    <?php else: ?>
      <div style="display: flex; flex-direction: column; gap: 1.75rem;">
        <?php foreach ($berita_list as $b): ?>
          <article class="card-desa" style="display: grid; grid-template-columns: 1fr; gap: 1rem; overflow: hidden;">
            <div class="media-frame-16x9">
              <img src="<?= htmlspecialchars($b['foto']) ?>" alt="<?= htmlspecialchars($b['judul']) ?>">
            </div>
            <div class="card-body-desa" style="padding-top: 0.25rem;">
              <div style="display: flex; gap: 0.75rem; align-items: center; font-size: 0.775rem; color: var(--color-text-muted); margin-bottom: 0.5rem; flex-wrap: wrap;">
                <span class="badge badge-primary"><?= htmlspecialchars($b['kategori']) ?></span>
                <span><i class="fa-regular fa-calendar"></i> <?= htmlspecialchars($b['tanggal']) ?></span>
                <span><i class="fa-regular fa-user"></i> Oleh: <?= htmlspecialchars($b['penulis']) ?></span>
              </div>
              <h3 style="font-size: 1.25rem; margin-bottom: 0.65rem; line-height: 1.35;">
                <a href="artikel-detail.php?id=<?= $b['id'] ?>" style="color: var(--color-heading);">
                  <?= htmlspecialchars($b['judul']) ?>
                </a>
              </h3>
              <p style="font-size: 0.875rem; color: var(--color-text-muted); line-height: 1.6; margin-bottom: 1rem;">
                <?= htmlspecialchars($b['ringkasan']) ?>
              </p>
              <a href="artikel-detail.php?id=<?= $b['id'] ?>" class="btn btn-outline" style="font-size: 0.825rem;">
                Baca Berita Selengkapnya <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <div>
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
  </div>
</div>

