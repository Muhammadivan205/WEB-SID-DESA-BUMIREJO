<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/produk-umkm.php
 * Standar     : Etalase Katalog Produk UMKM Desa Terintegrasi CRUD & WhatsApp
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$umkm_list = $desa_db['umkm'] ?? [];
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Katalog Produk UMKM Warga</span>
</nav>

<!-- Header Section -->
<div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
  <div>
    <span class="badge badge-amber" style="margin-bottom: 0.4rem;">Pemberdayaan Ekonomi Lokal</span>
    <h2 style="font-size: 1.6rem; color: var(--color-heading); margin: 0 0 0.35rem 0;">
      Katalog Produk UMKM Desa <?= $nama_desa ?>
    </h2>
    <p style="font-size: 0.9rem; color: var(--color-text-muted); margin: 0;">
      Etalase produk olahan pangan, hasil bumi, dan kerajinan tangan karya warga dari 5 dusun se-Desa Bumirejo.
    </p>
  </div>
  <div>
    <a href="siteman.php?tab=umkm" class="btn btn-outline" style="font-size: 0.85rem;" title="Kelola Produk UMKM di Admin">
      <i class="fa-solid fa-pen-to-square"></i> Kelola Produk (CRUD Admin)
    </a>
  </div>
</div>

<!-- Grid Kartu Produk UMKM -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
  <?php foreach ($umkm_list as $item): ?>
    <div class="card-desa" style="display: flex; flex-direction: column;">
      <div class="media-frame-16x9">
        <img src="<?= htmlspecialchars($item['foto']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
        <span class="badge badge-primary" style="position: absolute; top: 12px; left: 12px; font-size: 0.75rem;">
          <i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($item['dusun']) ?>
        </span>
      </div>
      <div class="card-body-desa" style="flex: 1; display: flex; flex-direction: column;">
        <span style="font-size: 0.775rem; color: var(--color-text-muted); margin-bottom: 0.25rem;">
          Pelaku Usaha: <strong><?= htmlspecialchars($item['pengusaha']) ?></strong>
        </span>
        <h3 style="font-size: 1.15rem; color: var(--color-heading); margin-bottom: 0.5rem; line-height: 1.3;">
          <?= htmlspecialchars($item['nama']) ?>
        </h3>
        <p style="font-size: 0.85rem; color: var(--color-text-muted); line-height: 1.5; margin-bottom: 1rem;">
          <?= htmlspecialchars($item['deskripsi']) ?>
        </p>

        <div style="margin-top: auto; border-top: 1px dashed var(--color-border); padding-top: 0.85rem; display: flex; justify-content: space-between; align-items: center;">
          <div>
            <span style="font-size: 0.7rem; color: var(--color-text-muted); display: block;">Estimasi Harga:</span>
            <strong style="color: var(--color-accent); font-size: 1.05rem;"><?= htmlspecialchars($item['harga']) ?></strong>
          </div>
          <a href="https://wa.me/<?= htmlspecialchars($item['wa']) ?>?text=Halo%20<?= urlencode($item['pengusaha']) ?>,%20saya%20tertarik%20dengan%20produk%20<?= urlencode($item['nama']) ?>%20yang%20ada%20di%20website%20Desa%20Bumirejo" 
             target="_blank" 
             rel="noopener noreferrer" 
             class="btn btn-primary" 
             style="font-size: 0.8rem; padding: 0.45rem 0.85rem;">
            <i class="fa-brands fa-whatsapp"></i> Hubungi
          </a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

