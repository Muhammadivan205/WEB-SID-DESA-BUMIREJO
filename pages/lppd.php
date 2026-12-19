<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/lppd.php
 * Standar     : Laporan Penyelenggaraan Pemerintahan Desa (LPPD Akhir Tahun)
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$lppd_list = $desa_db['lppd'] ?? [];
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <a href="apbdes.php" style="color: var(--color-primary);">Transparansi</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Laporan LPPD Akhir Tahun</span>
</nav>

<!-- Header Section -->
<div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
  <div>
    <span class="badge badge-primary" style="margin-bottom: 0.4rem;">Akuntabilitas Kades</span>
    <h2 style="font-size: 1.6rem; color: var(--color-heading); margin: 0 0 0.35rem 0;">
      Laporan Penyelenggaraan Pemerintahan Desa (LPPD)
    </h2>
    <p style="font-size: 0.9rem; color: var(--color-text-muted); margin: 0;">
      Pertanggungjawaban kinerja tahunan Kepala Desa <?= $nama_desa ?> kepada Bupati Magelang melalui Camat Mungkid.
    </p>
  </div>
</div>

<div class="layout-grid">
  <div>
    <?php foreach ($lppd_list as $l): ?>
      <div class="card-desa" style="margin-bottom: 1.5rem;">
        <div class="card-header-desa">
          <h3 class="card-title-desa">
            <i class="fa-solid fa-file-shield"></i> <?= htmlspecialchars($l['nama']) ?>
          </h3>
          <span class="badge badge-primary">Resmi Dilaporkan</span>
        </div>
        <div class="card-body-desa">
          <div style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 0.85rem;">
            <div><strong>Tanggal Penyampaian:</strong> <?= htmlspecialchars($l['tanggal']) ?></div>
            <div><strong>Tujuan Laporan:</strong> <?= htmlspecialchars($l['penerima']) ?></div>
          </div>
          <p style="font-size: 0.9rem; color: var(--color-text-main); line-height: 1.6; margin-bottom: 1rem;">
            <?= htmlspecialchars($l['keterangan']) ?>
          </p>
          <div style="display: flex; gap: 0.5rem;">
            <a href="unduh-dokumen.php?tipe=lppd&id=<?= $l['id'] ?>" class="btn btn-outline" style="font-size: 0.8rem;" title="Unduh berkas resmi PDF LPPD">
              <i class="fa-solid fa-download"></i> Unduh Dokumen Lengkap (PDF)
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div>
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
  </div>
</div>

