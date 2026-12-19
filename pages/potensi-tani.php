<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/potensi-tani.php
 * Standar     : Profil Sektor Pertanian & Potensi Agraris Lembah Magelang
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <a href="produk-umkm.php" style="color: var(--color-primary);">Potensi Desa</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Pertanian & Potensi Agraris</span>
</nav>

<!-- Header Section -->
<div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm);">
  <span class="badge badge-primary" style="margin-bottom: 0.4rem;">Ketahanan Pangan Desa</span>
  <h2 style="font-size: 1.6rem; color: var(--color-heading); margin: 0 0 0.35rem 0;">
    Potensi Pertanian & Hasil Bumi Desa <?= $nama_desa ?>
  </h2>
  <p style="font-size: 0.9rem; color: var(--color-text-muted); margin: 0;">
    Keunggulan tanah subur lembah Panca Arga Magelang yang ditopang sistem irigasi teknis dan kelompok tani aktif.
  </p>
</div>

<div class="layout-grid">
  <div>
    <!-- Kartu Gambaran Lahan -->
    <div class="card-desa" style="margin-bottom: 1.75rem;">
      <div class="media-frame-16x9">
        <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80" alt="Hamparan Sawah Bumirejo">
      </div>
      <div class="card-body-desa">
        <h3 style="font-size: 1.25rem; color: var(--color-heading); margin-bottom: 0.65rem;">
          Lumbung Beras Organik & Sentra Padi Mentik Wangi
        </h3>
        <p style="font-size: 0.9rem; color: var(--color-text-main); line-height: 1.7; margin-bottom: 1rem;">
          Desa Bumirejo memiliki hamparan lahan pertanian sawah produktif seluas kurang lebih 142 hektar. Sekitar 45 hektar di antaranya berada di kawasan persawahan Dusun Paremono yang telah memiliki saluran irigasi teknis teratur bersumber dari aliran sungai Progo.
        </p>
        <p style="font-size: 0.9rem; color: var(--color-text-main); line-height: 1.7;">
          Komoditas unggulan utama adalah padi lokal mentik wangi yang dibudidayakan secara semi-organik oleh Gapoktan Sumber Makmur. Padi mentik wangi Bumirejo dikenal memiliki aroma wangi pandan alami dan tekstur pulen yang sangat diminati pasar di Magelang, Yogyakarta, dan sekitarnya.
        </p>
      </div>
    </div>

    <!-- 4 Komoditas Unggulan -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
      <div class="card-desa" style="padding: 1.15rem; border-left: 3px solid var(--color-primary);">
        <h4 style="font-size: 0.95rem; margin-bottom: 0.25rem;"><i class="fa-solid fa-wheat-awn" style="color: var(--color-primary);"></i> Padi Sawah</h4>
        <p style="font-size: 0.8rem; color: var(--color-text-muted); margin: 0;">Produksi rata-rata 6,8 ton GKP per hektar tiap musim panen.</p>
      </div>

      <div class="card-desa" style="padding: 1.15rem; border-left: 3px solid var(--color-accent);">
        <h4 style="font-size: 0.95rem; margin-bottom: 0.25rem;"><i class="fa-solid fa-pepper-hot" style="color: var(--color-accent);"></i> Cabai & Palawija</h4>
        <p style="font-size: 0.8rem; color: var(--color-text-muted); margin: 0;">Ditanam bergantian saat musim gadu untuk menjaga kesuburan tanah.</p>
      </div>

      <div class="card-desa" style="padding: 1.15rem; border-left: 3px solid #0284C7;">
        <h4 style="font-size: 0.95rem; margin-bottom: 0.25rem;"><i class="fa-solid fa-seedling" style="color: #0284C7;"></i> Pembibitan Buah</h4>
        <p style="font-size: 0.8rem; color: var(--color-text-muted); margin: 0;">Sentra bibit alpukat miki dan kelengkeng di Dusun Gondang.</p>
      </div>

      <div class="card-desa" style="padding: 1.15rem; border-left: 3px solid #16A34A;">
        <h4 style="font-size: 0.95rem; margin-bottom: 0.25rem;"><i class="fa-solid fa-cow" style="color: #16A34A;"></i> Peternakan Terpadu</h4>
        <p style="font-size: 0.8rem; color: var(--color-text-muted); margin: 0;">Kambing peranakan etawa & pemanfaatan pupuk kandang organik.</p>
      </div>
    </div>
  </div>

  <div>
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
  </div>
</div>

