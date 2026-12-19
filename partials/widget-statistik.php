<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : partials/widget-statistik.php
 * Deskripsi   : Komponen Reusable Widget Ringkasan Statistik Penduduk
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$dusun_list = $desa_db['dusun'] ?? [];
$tot_jiwa = 0;
$tot_kk = 0;
foreach ($dusun_list as $d) {
    $tot_jiwa += (int)($d['jiwa'] ?? 0);
    $tot_kk += (int)($d['kk'] ?? 0);
}
?>
<div class="card-desa widget-item" style="margin-bottom: 1.5rem;">
  <div class="card-header-desa">
    <h3 class="card-title-desa">
      <i class="fa-solid fa-chart-column"></i> Demografi Bumirejo
    </h3>
  </div>
  <div class="card-body-desa">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; text-align: center; margin-bottom: 0.85rem;">
      <div style="background-color: var(--color-bg-muted); padding: 0.75rem 0.5rem; border-radius: var(--radius-sm);">
        <span style="font-size: 0.7rem; color: var(--color-text-muted); text-transform: uppercase;">Penduduk</span>
        <strong style="display: block; font-size: 1.15rem; color: var(--color-primary);"><?= number_format($tot_jiwa, 0, ',', '.') ?></strong>
        <span style="font-size: 0.65rem; color: var(--color-text-muted);">Jiwa</span>
      </div>
      <div style="background-color: var(--color-bg-muted); padding: 0.75rem 0.5rem; border-radius: var(--radius-sm);">
        <span style="font-size: 0.7rem; color: var(--color-text-muted); text-transform: uppercase;">Keluarga</span>
        <strong style="display: block; font-size: 1.15rem; color: var(--color-accent);"><?= number_format($tot_kk, 0, ',', '.') ?></strong>
        <span style="font-size: 0.65rem; color: var(--color-text-muted);">KK</span>
      </div>
    </div>
    <a href="wilayah-dusun.php" class="btn btn-outline" style="width: 100%; font-size: 0.8rem; padding: 0.45rem;">
      <i class="fa-solid fa-users-viewfinder"></i> Detail Sebaran 5 Dusun
    </a>
  </div>
</div>

