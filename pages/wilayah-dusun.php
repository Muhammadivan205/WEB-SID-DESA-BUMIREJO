<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/wilayah-dusun.php
 * Standar     : Profil Wilayah Dusun & Rekapitulasi Demografi Terintegrasi CRUD
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$dusun_list = $desa_db['dusun'] ?? [];

// Hitung total agregat
$total_rw = 0;
$total_rt = 0;
$total_kk = 0;
$total_jiwa = 0;
foreach ($dusun_list as $d) {
    $total_rw += (int)($d['rw'] ?? 0);
    $total_rt += (int)($d['rt'] ?? 0);
    $total_kk += (int)($d['kk'] ?? 0);
    $total_jiwa += (int)($d['jiwa'] ?? 0);
}
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Wilayah Dusun & Kependudukan</span>
</nav>

<!-- Header Section -->
<div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
  <div>
    <span class="badge badge-primary" style="margin-bottom: 0.4rem;">Kewilayahan Desa</span>
    <h2 style="font-size: 1.6rem; color: var(--color-heading); margin: 0 0 0.35rem 0;">
      Wilayah Dusun Desa <?= $nama_desa ?>
    </h2>
    <p style="font-size: 0.9rem; color: var(--color-text-muted); margin: 0;">
      Pembagian wilayah administratif rukun warga, rukun tetangga, dan sebaran potensi <?= count($dusun_list) ?> dusun.
    </p>
  </div>
  <div>
    <a href="siteman.php?tab=dusun" class="btn btn-outline" style="font-size: 0.85rem;" title="Kelola Data Wilayah Dusun">
      <i class="fa-solid fa-pen-to-square"></i> Kelola Dusun (CRUD Admin)
    </a>
  </div>
</div>

<!-- Ringkasan Statistik Kartu Agregat -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.25rem; margin-bottom: 2rem;">
  <div class="card-desa" style="padding: 1.25rem; text-align: center; border-top: 3px solid var(--color-primary);">
    <span style="font-size: 0.775rem; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Jumlah Dusun</span>
    <h3 style="font-size: 1.85rem; color: var(--color-primary); margin: 0.25rem 0 0 0;"><?= count($dusun_list) ?></h3>
    <span style="font-size: 0.75rem; color: var(--color-text-muted);">Wilayah Kadus</span>
  </div>
  <div class="card-desa" style="padding: 1.25rem; text-align: center; border-top: 3px solid var(--color-accent);">
    <span style="font-size: 0.775rem; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Rukun Warga (RW)</span>
    <h3 style="font-size: 1.85rem; color: var(--color-accent); margin: 0.25rem 0 0 0;"><?= $total_rw ?></h3>
    <span style="font-size: 0.75rem; color: var(--color-text-muted);">Satuan RW</span>
  </div>
  <div class="card-desa" style="padding: 1.25rem; text-align: center; border-top: 3px solid #0284C7;">
    <span style="font-size: 0.775rem; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Rukun Tetangga (RT)</span>
    <h3 style="font-size: 1.85rem; color: #0284C7; margin: 0.25rem 0 0 0;"><?= $total_rt ?></h3>
    <span style="font-size: 0.75rem; color: var(--color-text-muted);">Satuan RT</span>
  </div>
  <div class="card-desa" style="padding: 1.25rem; text-align: center; border-top: 3px solid #16A34A;">
    <span style="font-size: 0.775rem; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Kepala Keluarga</span>
    <h3 style="font-size: 1.85rem; color: #16A34A; margin: 0.25rem 0 0 0;"><?= number_format($total_kk, 0, ',', '.') ?></h3>
    <span style="font-size: 0.75rem; color: var(--color-text-muted);">KK Terdaftar</span>
  </div>
  <div class="card-desa" style="padding: 1.25rem; text-align: center; border-top: 3px solid #7C3AED;">
    <span style="font-size: 0.775rem; color: var(--color-text-muted); text-transform: uppercase; font-weight: 600;">Total Penduduk</span>
    <h3 style="font-size: 1.85rem; color: #7C3AED; margin: 0.25rem 0 0 0;"><?= number_format($total_jiwa, 0, ',', '.') ?></h3>
    <span style="font-size: 0.75rem; color: var(--color-text-muted);">Jiwa</span>
  </div>
</div>

<!-- Tabel Rekapitulasi Data Dusun -->
<div class="card-desa" style="margin-bottom: 2.5rem; overflow-x: auto;">
  <div class="card-header-desa">
    <h3 class="card-title-desa">
      <i class="fa-solid fa-table-list"></i> Tabel Data Dusun & Kependudukan Bumirejo
    </h3>
  </div>
  <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left;">
    <thead>
      <tr style="background-color: var(--color-bg-muted); border-bottom: 2px solid var(--color-border); color: var(--color-heading);">
        <th style="padding: 0.85rem 1rem;">No</th>
        <th style="padding: 0.85rem 1rem;">Nama Dusun</th>
        <th style="padding: 0.85rem 1rem;">Kepala Dusun (Kadus)</th>
        <th style="padding: 0.85rem 1rem; text-align: center;">RW</th>
        <th style="padding: 0.85rem 1rem; text-align: center;">RT</th>
        <th style="padding: 0.85rem 1rem; text-align: right;">Jumlah KK</th>
        <th style="padding: 0.85rem 1rem; text-align: right;">Jumlah Jiwa</th>
        <th style="padding: 0.85rem 1rem;">Potensi Unggulan Dusun</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; foreach ($dusun_list as $row): ?>
        <tr id="dusun-<?= (int)($row['id'] ?? $no) ?>" style="border-bottom: 1px solid var(--color-border); transition: background-color 0.15s ease;">
          <td style="padding: 0.85rem 1rem; font-weight: 600;"><?= $no++ ?></td>
          <td style="padding: 0.85rem 1rem; font-weight: 700; color: var(--color-primary);">
            <?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?>
          </td>
          <td style="padding: 0.85rem 1rem;">
            <i class="fa-solid fa-user" style="color: var(--color-accent); font-size: 0.8rem; margin-right: 0.35rem;"></i>
            <?= htmlspecialchars($row['kadus'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
          </td>
          <td style="padding: 0.85rem 1rem; text-align: center;"><?= (int)($row['rw'] ?? 0) ?></td>
          <td style="padding: 0.85rem 1rem; text-align: center;"><?= (int)($row['rt'] ?? 0) ?></td>
          <td style="padding: 0.85rem 1rem; text-align: right; font-weight: 600;"><?= number_format((int)($row['kk'] ?? 0), 0, ',', '.') ?></td>
          <td style="padding: 0.85rem 1rem; text-align: right; font-weight: 700; color: var(--color-heading);"><?= number_format((int)($row['jiwa'] ?? 0), 0, ',', '.') ?></td>
          <td style="padding: 0.85rem 1rem; font-size: 0.825rem; color: var(--color-text-muted); max-width: 280px;">
            <?= htmlspecialchars($row['potensi'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr style="background-color: #F8FAFC; font-weight: 800; border-top: 2px solid var(--color-border); color: var(--color-heading);">
        <td colspan="3" style="padding: 0.85rem 1rem; text-align: center; text-transform: uppercase;">Total Agregat Desa</td>
        <td style="padding: 0.85rem 1rem; text-align: center;"><?= $total_rw ?></td>
        <td style="padding: 0.85rem 1rem; text-align: center;"><?= $total_rt ?></td>
        <td style="padding: 0.85rem 1rem; text-align: right; color: var(--color-primary);"><?= number_format($total_kk, 0, ',', '.') ?></td>
        <td style="padding: 0.85rem 1rem; text-align: right; color: var(--color-primary);"><?= number_format($total_jiwa, 0, ',', '.') ?></td>
        <td style="padding: 0.85rem 1rem; font-size: 0.775rem; color: var(--color-text-muted); font-weight: 700;"><?= count($dusun_list) ?> Wilayah Dusun</td>
      </tr>
    </tfoot>
  </table>
</div>

