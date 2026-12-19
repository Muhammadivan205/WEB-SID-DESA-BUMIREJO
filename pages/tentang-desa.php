<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/tentang-desa.php
 * Standar     : Visi Misi, Sejarah & Batas Geografis Terintegrasi CRUD
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$tentang = $desa_db['tentang'] ?? [];
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Tentang Desa, Visi & Misi</span>
</nav>

<!-- Header Section -->
<div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
  <div>
    <span class="badge badge-primary" style="margin-bottom: 0.4rem;">Gambaran Umum</span>
    <h2 style="font-size: 1.6rem; color: var(--color-heading); margin: 0 0 0.35rem 0;">
      Profil Desa <?= $nama_desa ?>
    </h2>
    <p style="font-size: 0.9rem; color: var(--color-text-muted); margin: 0;">
      Sejarah historis, arah visi strategis, serta bentang letak geografis wilayah pedesaan.
    </p>
  </div>
  <div>
    <a href="siteman.php?tab=tentang" class="btn btn-outline" style="font-size: 0.85rem;" title="Edit Konten Profil Desa">
      <i class="fa-solid fa-pen-to-square"></i> Kelola Visi & Profil (CRUD Admin)
    </a>
  </div>
</div>

<div class="layout-grid">
  
  <!-- Kolom Kiri: Konten Utama Visi, Misi, Sejarah -->
  <div>
    
    <!-- Blok Visi -->
    <div class="card-desa" style="margin-bottom: 1.75rem;">
      <div class="card-header-desa" style="background-color: var(--color-primary-subtle);">
        <h3 class="card-title-desa" style="color: var(--color-primary);">
          <i class="fa-solid fa-eye"></i> Visi Pemerintah Desa <?= $nama_desa ?>
        </h3>
      </div>
      <div class="card-body-desa" style="padding: 1.5rem;">
        <blockquote style="font-size: 1.15rem; font-weight: 700; color: var(--color-primary); line-height: 1.5; margin: 0; border-left: 4px solid var(--color-accent); padding-left: 1rem;">
          "<?= htmlspecialchars($tentang['visi'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        </blockquote>
      </div>
    </div>

    <!-- Blok Misi -->
    <div class="card-desa" style="margin-bottom: 1.75rem;">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-bullseye"></i> Misi Pembangunan Desa
        </h3>
      </div>
      <div class="card-body-desa">
        <ol style="margin: 0; padding-left: 1.25rem; font-size: 0.925rem; line-height: 1.7; color: var(--color-text-main);">
          <?php 
          $misi_items = is_array($tentang['misi']) ? $tentang['misi'] : explode("\n", $tentang['misi'] ?? '');
          foreach ($misi_items as $item): 
            if (trim($item)):
          ?>
            <li style="margin-bottom: 0.65rem;"><?= htmlspecialchars(trim($item), ENT_QUOTES, 'UTF-8') ?></li>
          <?php 
            endif;
          endforeach; 
          ?>
        </ol>
      </div>
    </div>

    <!-- Blok Sejarah -->
    <div class="card-desa" style="margin-bottom: 1.75rem;">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-landmark-dome"></i> Sejarah Asal-Usul Desa
        </h3>
      </div>
      <div class="card-body-desa">
        <p style="font-size: 0.925rem; line-height: 1.8; color: var(--color-text-main); margin-bottom: 1rem; text-align: justify;">
          <?= nl2br(htmlspecialchars($tentang['sejarah'] ?? '', ENT_QUOTES, 'UTF-8')) ?>
        </p>
      </div>
    </div>

  </div>

  <!-- Kolom Kanan: Letak Geografis & Batas Wilayah -->
  <div>
    <div class="card-desa" style="margin-bottom: 1.5rem;">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-map-location-dot"></i> Batas Wilayah Desa
        </h3>
      </div>
      <div class="card-body-desa">
        <div style="font-size: 0.85rem; margin-bottom: 1rem;">
          <div style="display: flex; justify-content: space-between; padding: 0.45rem 0; border-bottom: 1px solid var(--color-border);">
            <strong style="color: var(--color-heading);"><i class="fa-solid fa-arrow-up"></i> Batas Utara:</strong>
            <span style="color: var(--color-text-muted); text-align: right;"><?= htmlspecialchars($tentang['batas_utara'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <div style="display: flex; justify-content: space-between; padding: 0.45rem 0; border-bottom: 1px solid var(--color-border);">
            <strong style="color: var(--color-heading);"><i class="fa-solid fa-arrow-down"></i> Batas Selatan:</strong>
            <span style="color: var(--color-text-muted); text-align: right;"><?= htmlspecialchars($tentang['batas_selatan'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <div style="display: flex; justify-content: space-between; padding: 0.45rem 0; border-bottom: 1px solid var(--color-border);">
            <strong style="color: var(--color-heading);"><i class="fa-solid fa-arrow-right"></i> Batas Timur:</strong>
            <span style="color: var(--color-text-muted); text-align: right;"><?= htmlspecialchars($tentang['batas_timur'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <div style="display: flex; justify-content: space-between; padding: 0.45rem 0;">
            <strong style="color: var(--color-heading);"><i class="fa-solid fa-arrow-left"></i> Batas Barat:</strong>
            <span style="color: var(--color-text-muted); text-align: right;"><?= htmlspecialchars($tentang['batas_barat'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
          </div>
        </div>

        <div style="background-color: var(--color-bg-muted); padding: 0.85rem; border-radius: var(--radius-sm); font-size: 0.825rem;">
          <div style="margin-bottom: 0.35rem;">
            <strong>Luas Total Wilayah:</strong> <?= htmlspecialchars($tentang['luas_wilayah'] ?? '248,50 Ha', ENT_QUOTES, 'UTF-8') ?>
          </div>
          <div>
            <strong>Karakteristik Wilayah:</strong> Dataran lembah agraris Panca Arga beririgasi teknis subur.
          </div>
        </div>
      </div>
    </div>

    <!-- Widget Aparatur Sidebar Singkat -->
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
  </div>

</div>

