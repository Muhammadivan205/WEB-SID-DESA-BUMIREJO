<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/profil-aparatur.php
 * Standar     : Struktur Aparatur & Pamong Desa Terintegrasi Database CRUD
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$aparatur_list = $desa_db['aparatur'] ?? [];
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Struktur Aparatur & Pamong Desa</span>
</nav>

<!-- Header Section -->
<div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
  <div>
    <span class="badge badge-primary" style="margin-bottom: 0.4rem;">Pemerintahan Desa</span>
    <h2 style="font-size: 1.6rem; color: var(--color-heading); margin: 0 0 0.35rem 0;">
      Aparatur & Pamong Desa <?= $nama_desa ?>
    </h2>
    <p style="font-size: 0.9rem; color: var(--color-text-muted); margin: 0;">
      Susunan Organisasi dan Tata Kerja (SOTK) Pemerintah Desa Bumirejo, Kecamatan Mungkid, Kabupaten Magelang.
    </p>
  </div>
  <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
    <button type="button" data-open-modal="welcome" class="btn btn-outline" style="font-size: 0.85rem;" title="Lihat Foto Bersama Pamong Desa">
      <i class="fa-solid fa-image"></i> Lihat Foto Resmi Pamong
    </button>
    <a href="siteman.php?tab=aparatur" class="btn btn-primary" style="font-size: 0.85rem;" title="Masuk ke Panel Pengelolaan Data">
      <i class="fa-solid fa-pen-to-square"></i> Kelola Data (CRUD)
    </a>
  </div>
</div>

<!-- Foto Bersama Jajaran Pamong & Perangkat Desa Bumirejo -->
<div class="card-desa" style="margin-bottom: 2.25rem; overflow: hidden; border: 1px solid var(--color-border); box-shadow: var(--shadow-md);">
  <div style="position: relative;">
    <img src="<?= $theme_url ?>/img/pamong-desa-bumirejo.jpg" alt="Foto Bersama Jajaran Pamong & Perangkat Desa Bumirejo" style="width: 100%; height: auto; max-height: 520px; object-fit: cover; object-position: center 25%; display: block;">
    <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(15, 23, 42, 0.92) 0%, rgba(15, 23, 42, 0.55) 60%, transparent 100%); padding: 1.5rem; color: #FFFFFF; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem;">
      <div>
        <span class="badge badge-accent" style="margin-bottom: 0.35rem;">Dokumentasi Resmi Kedinasan</span>
        <h3 style="font-size: 1.4rem; color: #FFFFFF; margin: 0 0 0.25rem 0; font-weight: 700;">Jajaran Pamong & Perangkat Desa Bumirejo</h3>
        <p style="font-size: 0.875rem; color: #E2E8F0; margin: 0;">Pemerintah Desa Bumirejo, Kecamatan Mungkid, Kabupaten Magelang, Jawa Tengah</p>
      </div>
      <button type="button" data-open-modal="welcome" class="btn" style="background-color: rgba(255, 255, 255, 0.2); color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.4); font-size: 0.825rem; backdrop-filter: blur(4px);">
        <i class="fa-solid fa-expand"></i> Buka Pop-up Foto
      </button>
    </div>
  </div>
</div>

<!-- Grid Kartu Aparatur Desa -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
  <?php foreach ($aparatur_list as $row): ?>
    <div class="card-desa" style="display: flex; flex-direction: column;">
      <div style="height: 240px; overflow: hidden; background-color: var(--color-bg-muted); position: relative; border-bottom: 1px solid var(--color-border);">
        <?php $foto_ap = !empty($row['foto']) ? $row['foto'] : ($theme_url . '/img/avatar-pamong.svg'); ?>
        <img src="<?= htmlspecialchars($foto_ap, ENT_QUOTES, 'UTF-8') ?>" 
             alt="<?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?>" 
             onerror="this.onerror=null;this.src='<?= $theme_url ?>/img/avatar-pamong.svg';"
             style="width: 100%; height: 100%; object-fit: cover; object-position: top center;">
        <span class="badge badge-primary" style="position: absolute; top: 12px; right: 12px; font-size: 0.75rem;">
          <?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?>
        </span>
      </div>
      <div class="card-body-desa" style="flex: 1; display: flex; flex-direction: column;">
        <span style="font-size: 0.775rem; font-weight: 700; color: var(--color-accent); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">
          <?= htmlspecialchars($row['jabatan'], ENT_QUOTES, 'UTF-8') ?>
        </span>
        <h3 style="font-size: 1.15rem; color: var(--color-heading); margin-bottom: 0.4rem;">
          <?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?>
        </h3>
        
        <div style="font-size: 0.8rem; color: var(--color-text-muted); margin-bottom: 0.85rem; border-bottom: 1px dashed var(--color-border); padding-bottom: 0.65rem;">
          <div><strong>NIAP/NIP:</strong> <?= htmlspecialchars($row['nip_niap'] ?? '-', ENT_QUOTES, 'UTF-8') ?></div>
          <div><strong>Masa Bakti:</strong> <?= htmlspecialchars($row['periode'] ?? '-', ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <div style="font-size: 0.825rem; color: var(--color-text-main); line-height: 1.5; margin-top: auto; background-color: var(--color-bg-body); padding: 0.75rem; border-radius: var(--radius-sm);">
          <strong style="color: var(--color-heading); display: block; font-size: 0.75rem; text-transform: uppercase; margin-bottom: 0.2rem;">Tugas Pokok:</strong>
          <?= htmlspecialchars($row['tupoksi'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

