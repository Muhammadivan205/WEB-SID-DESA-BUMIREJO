<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/rkpdes.php
 * Standar     : Dokumen Perencanaan Pembangunan (RPJMDes, RKPDes, & Perdes)
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$rkpdes_list = $desa_db['rkpdes'] ?? [];
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <a href="apbdes.php" style="color: var(--color-primary);">Transparansi</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Dokumen Perencanaan RKPDes & RPJMDes</span>
</nav>

<!-- Header Section -->
<div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
  <div>
    <span class="badge badge-primary" style="margin-bottom: 0.4rem;">Perencanaan Desa</span>
    <h2 style="font-size: 1.6rem; color: var(--color-heading); margin: 0 0 0.35rem 0;">
      Dokumen RKPDes & RPJMDes <?= $nama_desa ?>
    </h2>
    <p style="font-size: 0.9rem; color: var(--color-text-muted); margin: 0;">
      Akses publik dokumen perencanaan pembangunan tahunan dan jangka menengah desa.
    </p>
  </div>
</div>

<div class="layout-grid">
  <div>
    <div class="card-desa" style="margin-bottom: 2rem;">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-folder-open"></i> Daftar Dokumen Perencanaan Publik
        </h3>
      </div>
      <div class="card-body-desa" style="padding: 0;">
        <ul style="margin: 0; padding: 0;">
          <?php foreach ($rkpdes_list as $doc): ?>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 1.15rem 1.25rem; border-bottom: 1px solid var(--color-border); flex-wrap: wrap; gap: 0.85rem;">
              <div style="display: flex; align-items: flex-start; gap: 0.85rem;">
                <div style="background-color: #FEF2F2; color: #DC2626; width: 44px; height: 44px; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0;">
                  <i class="fa-solid fa-file-pdf"></i>
                </div>
                <div>
                  <h4 style="font-size: 1rem; margin-bottom: 0.2rem; color: var(--color-heading);">
                    <?= htmlspecialchars($doc['nama']) ?>
                  </h4>
                  <div style="display: flex; gap: 0.5rem; font-size: 0.775rem; color: var(--color-text-muted); flex-wrap: wrap;">
                    <span class="badge badge-primary"><?= htmlspecialchars($doc['kategori']) ?></span>
                    <span><i class="fa-regular fa-calendar"></i> Tahun <?= htmlspecialchars($doc['tahun']) ?></span>
                    <span><i class="fa-solid fa-circle-check" style="color: #16A34A;"></i> <?= htmlspecialchars($doc['status']) ?></span>
                    <span>(<?= htmlspecialchars($doc['file_size']) ?>)</span>
                  </div>
                </div>
              </div>
              <div>
                <a href="unduh-dokumen.php?tipe=rkpdes&id=<?= $doc['id'] ?>" class="btn btn-outline" style="font-size: 0.825rem; padding: 0.45rem 0.85rem;" title="Unduh langsung berkas PDF">
                  <i class="fa-solid fa-download"></i> Unduh PDF
                </a>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <!-- Informasi Alur Penyusunan -->
    <div class="card-desa">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-diagram-project"></i> Tahapan Siklus Penyusunan RKPDes
        </h3>
      </div>
      <div class="card-body-desa">
        <ol style="padding-left: 1.2rem; font-size: 0.875rem; line-height: 1.8; color: var(--color-text-main);">
          <li><strong>Musyawarah Dusun (Musdus):</strong> Penjaringan aspirasi kebutuhan warga di tingkat RT/RW dan 5 dusun Bumirejo.</li>
          <li><strong>Pembentukan Tim Penyusun RKPDes:</strong> Ditetapkan melalui Keputusan Kepala Desa melibatkan perangkat desa, LPMD, dan tokoh masyarakat.</li>
          <li><strong>Pencermatan Pagu Indikatif Desa:</strong> Penghitungan estimasi Dana Desa, ADD, dan bagi hasil pajak daerah.</li>
          <li><strong>Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes):</strong> Pembahasan usulan prioritas dan perumusan draf RKPDes.</li>
          <li><strong>Penetapan Perdes RKPDes:</strong> Disepakati bersama BPD dan disahkan menjadi Peraturan Desa resmi.</li>
        </ol>
      </div>
    </div>
  </div>

  <div>
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
  </div>
</div>

