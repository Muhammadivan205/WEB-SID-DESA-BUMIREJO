<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/lembaga-desa.php
 * Standar     : Lembaga Kemasyarakatan Desa (LKD) & BPD Terintegrasi CRUD
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$lembaga_list = $desa_db['lembaga'] ?? [];
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Lembaga Kemasyarakatan Desa</span>
</nav>

<!-- Header Section -->
<div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
  <div>
    <span class="badge badge-primary" style="margin-bottom: 0.4rem;">Mitra Pemerintah Desa</span>
    <h2 style="font-size: 1.6rem; color: var(--color-heading); margin: 0 0 0.35rem 0;">
      Lembaga Desa <?= $nama_desa ?>
    </h2>
    <p style="font-size: 0.9rem; color: var(--color-text-muted); margin: 0;">
      Badan Permusyawaratan Desa (BPD) dan Lembaga Kemasyarakatan Desa (LKD) sebagai wadah partisipasi warga.
    </p>
  </div>
  <div>
    <a href="siteman.php?tab=lembaga" class="btn btn-outline" style="font-size: 0.85rem;" title="Kelola Data Lembaga Desa">
      <i class="fa-solid fa-pen-to-square"></i> Kelola Lembaga (CRUD Admin)
    </a>
  </div>
</div>

<!-- List Kartu Lembaga Desa -->
<div style="display: grid; grid-template-columns: 1fr; gap: 1.5rem; margin-bottom: 2.5rem;">
  <?php foreach ($lembaga_list as $row): ?>
    <div class="card-desa">
      <div class="card-header-desa">
        <div style="display: flex; align-items: center; gap: 0.65rem;">
          <span class="badge badge-amber" style="font-weight: 700; font-size: 0.85rem;">
            <?= htmlspecialchars($row['singkatan'] ?? 'LKD', ENT_QUOTES, 'UTF-8') ?>
          </span>
          <h3 class="card-title-desa" style="font-size: 1.15rem;">
            <?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?>
          </h3>
        </div>
        <span class="badge badge-primary">
          <i class="fa-solid fa-users"></i> <?= (int)($row['anggota_count'] ?? 0) ?> Anggota Terdaftar
        </span>
      </div>
      
      <div class="card-body-desa">
        <div style="display: grid; grid-template-columns: 1fr; gap: 1rem; margin-bottom: 1rem;">
          <div style="font-size: 0.875rem; color: var(--color-text-muted);">
            <strong style="color: var(--color-heading);"><i class="fa-solid fa-user-check"></i> Ketua / Pimpinan Lembaga:</strong> 
            <span style="color: var(--color-primary); font-weight: 700; font-size: 0.95rem; margin-left: 0.25rem;">
              <?= htmlspecialchars($row['ketua'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
            </span>
          </div>
          <p style="font-size: 0.9rem; color: var(--color-text-main); line-height: 1.6; margin: 0;">
            <?= htmlspecialchars($row['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8') ?>
          </p>
        </div>

        <div style="background-color: var(--color-bg-muted); padding: 0.85rem 1rem; border-radius: var(--radius-sm); border-left: 3px solid var(--color-primary);">
          <strong style="font-size: 0.775rem; color: var(--color-heading); text-transform: uppercase; display: block; margin-bottom: 0.2rem;">
            Tugas Pokok & Fungsi (Tupoksi):
          </strong>
          <span style="font-size: 0.825rem; color: var(--color-text-main);">
            <?= htmlspecialchars($row['tupoksi'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
          </span>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

