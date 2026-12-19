<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/apbdes.php
 * Standar     : Transparansi Anggaran Pendapatan dan Belanja Desa (APBDes)
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$apbdes = $desa_db['apbdes'] ?? [];
$tahun = $apbdes['tahun'] ?? 2026;
$pendapatan_total = $apbdes['pendapatan_total'] ?? 2148500000;
$belanja_total = $apbdes['belanja_total'] ?? 2125300000;
$surplus = $pendapatan_total - $belanja_total;
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Transparansi APBDes TA <?= $tahun ?></span>
</nav>

<!-- Header Section -->
<div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
  <div>
    <span class="badge badge-primary" style="margin-bottom: 0.4rem;">Akuntabilitas Publik</span>
    <h2 style="font-size: 1.6rem; color: var(--color-heading); margin: 0 0 0.35rem 0;">
      Transparansi APBDes TA <?= $tahun ?> Desa <?= $nama_desa ?>
    </h2>
    <p style="font-size: 0.9rem; color: var(--color-text-muted); margin: 0;">
      Laporan terbuka penetapan dan realisasi Anggaran Pendapatan dan Belanja Desa untuk keterbukaan publik warga.
    </p>
  </div>
  <div>
    <a href="siteman.php?tab=apbdes" class="btn btn-outline" style="font-size: 0.85rem;" title="Kelola Anggaran di Admin">
      <i class="fa-solid fa-pen-to-square"></i> Kelola APBDes (Admin CRUD)
    </a>
  </div>
</div>

<!-- Highlight Ringkasan Anggaran (3 Kartu Utama) -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.25rem; margin-bottom: 2rem;">
  <div class="card-desa" style="padding: 1.5rem; border-top: 4px solid var(--color-primary);">
    <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 700; text-transform: uppercase; margin-bottom: 0.35rem;">
      <i class="fa-solid fa-arrow-down-long" style="color: var(--color-primary);"></i> Total Pendapatan Desa
    </div>
    <div style="font-size: 1.75rem; font-weight: 800; color: var(--color-primary); margin-bottom: 0.35rem;">
      Rp <?= number_format($pendapatan_total, 0, ',', '.') ?>
    </div>
    <span style="font-size: 0.775rem; color: var(--color-text-muted);">DDS, ADD, PADes, Bagi Hasil Pajak & Bantuan Prov</span>
  </div>

  <div class="card-desa" style="padding: 1.5rem; border-top: 4px solid var(--color-accent);">
    <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 700; text-transform: uppercase; margin-bottom: 0.35rem;">
      <i class="fa-solid fa-arrow-up-long" style="color: var(--color-accent);"></i> Total Belanja Desa
    </div>
    <div style="font-size: 1.75rem; font-weight: 800; color: var(--color-accent); margin-bottom: 0.35rem;">
      Rp <?= number_format($belanja_total, 0, ',', '.') ?>
    </div>
    <span style="font-size: 0.775rem; color: var(--color-text-muted);">Realisasi 5 bidang prioritas pembangunan & pelayanan</span>
  </div>

  <div class="card-desa" style="padding: 1.5rem; border-top: 4px solid #0284C7;">
    <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 700; text-transform: uppercase; margin-bottom: 0.35rem;">
      <i class="fa-solid fa-scale-balanced" style="color: #0284C7;"></i> Surplus / Defisit Anggaran
    </div>
    <div style="font-size: 1.75rem; font-weight: 800; color: #0284C7; margin-bottom: 0.35rem;">
      Rp <?= number_format($surplus, 0, ',', '.') ?>
    </div>
    <span style="font-size: 0.775rem; color: var(--color-text-muted);">Surplus dialokasikan untuk cadangan dana SiLPA</span>
  </div>
</div>

<div class="layout-grid">
  
  <!-- Kolom Kiri: Rincian Rinci Belanja & Pendapatan -->
  <div>
    
    <!-- 1. RINCIAN BELANJA PER BIDANG -->
    <div class="card-desa" style="margin-bottom: 2rem;">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-list-check"></i> Rincian Alokasi Belanja Desa TA <?= $tahun ?>
        </h3>
        <span class="badge badge-primary">5 Bidang Kerja</span>
      </div>
      <div class="card-body-desa">
        <div style="display: flex; flex-direction: column; gap: 1.35rem;">
          <?php foreach ($apbdes['belanja_rincian'] as $b): 
            $persen_real = round(($b['realisasi'] / $b['anggaran']) * 100, 1);
          ?>
            <div>
              <div style="display: flex; justify-content: space-between; align-items: flex-end; font-size: 0.875rem; margin-bottom: 0.35rem;">
                <div>
                  <strong style="color: var(--color-heading); display: block; font-size: 0.925rem;"><?= htmlspecialchars($b['bidang']) ?></strong>
                  <span style="font-size: 0.775rem; color: var(--color-text-muted);">
                    Anggaran: Rp <?= number_format($b['anggaran'], 0, ',', '.') ?> | Realisasi: <strong style="color: var(--color-primary);">Rp <?= number_format($b['realisasi'], 0, ',', '.') ?></strong>
                  </span>
                </div>
                <div style="text-align: right;">
                  <span class="badge badge-amber"><?= $persen_real ?>% Terealisasi</span>
                </div>
              </div>
              <!-- Bar Progres -->
              <div style="height: 8px; background-color: #E2E8F0; border-radius: 99px; overflow: hidden;">
                <div style="width: <?= min(100, $persen_real) ?>%; height: 100%; background: linear-gradient(90deg, var(--color-primary), var(--color-accent));"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- 2. SUMBER PENDAPATAN DESA -->
    <div class="card-desa" style="margin-bottom: 2rem;">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-hand-holding-dollar"></i> Sumber Pendapatan Transfer & PADes
        </h3>
      </div>
      <div class="card-body-desa" style="padding: 0;">
        <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left;">
          <thead>
            <tr style="background-color: var(--color-bg-muted); border-bottom: 1px solid var(--color-border);">
              <th style="padding: 0.75rem 1rem;">Sumber Penerimaan</th>
              <th style="padding: 0.75rem 1rem; text-align: right;">Jumlah (Rp)</th>
              <th style="padding: 0.75rem 1rem; text-align: center;">Proporsi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($apbdes['pendapatan_rincian'] as $p): ?>
              <tr style="border-bottom: 1px solid var(--color-border);">
                <td style="padding: 0.75rem 1rem; font-weight: 600; color: var(--color-heading);">
                  <?= htmlspecialchars($p['sumber']) ?>
                </td>
                <td style="padding: 0.75rem 1rem; text-align: right; font-weight: 700; color: var(--color-primary);">
                  Rp <?= number_format($p['jumlah'], 0, ',', '.') ?>
                </td>
                <td style="padding: 0.75rem 1rem; text-align: center;">
                  <span class="badge badge-primary"><?= $p['persen'] ?>%</span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr style="background-color: #F8FAFC; font-weight: 800; border-top: 2px solid var(--color-border);">
              <td style="padding: 0.85rem 1rem;">TOTAL PENDAPATAN</td>
              <td style="padding: 0.85rem 1rem; text-align: right; color: var(--color-primary);">
                Rp <?= number_format($pendapatan_total, 0, ',', '.') ?>
              </td>
              <td style="padding: 0.85rem 1rem; text-align: center;">100%</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

  </div>

  <!-- Kolom Kanan: Pembiayaan & Sidebar -->
  <div>
    <!-- Kartu Pembiayaan Netto -->
    <div class="card-desa" style="margin-bottom: 1.5rem;">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-coins"></i> Pembiayaan Desa
        </h3>
      </div>
      <div class="card-body-desa">
        <div style="margin-bottom: 0.85rem; padding-bottom: 0.85rem; border-bottom: 1px dashed var(--color-border);">
          <span style="font-size: 0.775rem; color: var(--color-text-muted); display: block;">Penerimaan SiLPA TA Sebelumnya:</span>
          <strong style="font-size: 1.05rem; color: var(--color-heading);">Rp <?= number_format($apbdes['pembiayaan_silpa'] ?? 0, 0, ',', '.') ?></strong>
        </div>
        <div>
          <span style="font-size: 0.775rem; color: var(--color-text-muted); display: block;">Pengeluaran Penyertaan Modal BUMDes:</span>
          <strong style="font-size: 1.05rem; color: var(--color-accent);">Rp <?= number_format($apbdes['pembiayaan_bumdes'] ?? 0, 0, ',', '.') ?></strong>
          <span style="font-size: 0.725rem; color: var(--color-text-muted); display: block; margin-top: 0.2rem;">Dialokasikan ke unit beras & alsintan BUMDes Maju Lestari</span>
        </div>
      </div>
    </div>

    <!-- Dokumen Terkait -->
    <div class="card-desa" style="margin-bottom: 1.5rem; background-color: var(--color-primary-subtle); border-color: #C8E6C9;">
      <div class="card-body-desa">
        <h4 style="font-size: 0.95rem; color: var(--color-primary); margin-bottom: 0.4rem; display: flex; align-items: center; gap: 0.4rem;">
          <i class="fa-solid fa-file-pdf"></i> Dokumen Perdes APBDes
        </h4>
        <p style="font-size: 0.8rem; color: var(--color-primary-hover); margin-bottom: 0.75rem; line-height: 1.5;">
          Peraturan Desa Bumirejo tentang APBDes TA <?= $tahun ?> telah disetujui bersama BPD dan disahkan oleh Camat Mungkid.
        </p>
        <a href="rkpdes.php" class="btn btn-primary" style="font-size: 0.8rem; width: 100%;">
          <i class="fa-solid fa-file-arrow-down"></i> Lihat Dokumen RKPDes & Perdes
        </a>
      </div>
    </div>

    <!-- Include Sidebar Widget Jam Kerja / Posyandu -->
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
  </div>

</div>

