<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/index.php
 * Standar     : Beranda Portal Publik OpenSID (Fungsional, Non-AI-Slop)
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa      = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$nama_kecamatan = htmlspecialchars($desa['nama_kecamatan'] ?? 'Mungkid', ENT_QUOTES, 'UTF-8');
$nama_kabupaten = htmlspecialchars($desa['nama_kabupaten'] ?? 'Magelang', ENT_QUOTES, 'UTF-8');
$berita_list    = $desa_db['berita'] ?? [];
$featured_berita= $berita_list[0] ?? null;
$other_berita   = array_slice($berita_list, 1, 4);
?>

<!-- ===========================================================================
     HERO BANNER SAMBUTAN RESMI PEMERINTAH DESA
     =========================================================================== -->
<section style="background: linear-gradient(135deg, #1B4332 0%, #0D281E 100%); color: #FFFFFF; border-radius: var(--radius-lg); padding: 2.25rem 2rem; margin-bottom: 2rem; position: relative; overflow: hidden; box-shadow: var(--shadow-md);">
  <div style="position: relative; z-index: 2; max-width: 820px;">
    <span class="badge" style="background-color: var(--color-accent); color: #FFFFFF; margin-bottom: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">
      Portal Resmi Informasi & Layanan Kependudukan
    </span>
    <h2 style="font-size: 1.85rem; color: #FFFFFF; font-weight: 800; line-height: 1.25; margin-bottom: 0.85rem;">
      Sugeng Rawuh ing Portal Desa <?= $nama_desa ?>
    </h2>
    <p style="font-size: 0.975rem; color: #E2E8F0; line-height: 1.6; margin-bottom: 1.5rem;">
      Selamat datang di portal pelayanan dan transparansi Pemerintah Desa Bumirejo, Kecamatan Mungkid, Kabupaten Magelang. Kami berkomitmen menyelenggarakan pemerintahan desa yang akuntabel, memajukan sektor pertanian & UMKM lokal, serta memberikan kemudahan administrasi bagi seluruh warga.
    </p>
    <div style="display: flex; gap: 0.85rem; flex-wrap: wrap;">
      <a href="layanan-surat.php" class="btn btn-accent" style="font-weight: 700;">
        <i class="fa-solid fa-file-pen"></i> Ajukan Surat Mandiri
      </a>
      <a href="profil-aparatur.php" class="btn btn-outline" style="border-color: rgba(255,255,255,0.3); color: #FFFFFF !important;">
        <i class="fa-solid fa-users"></i> Profil Pamong Desa
      </a>
      <button type="button" data-open-modal="welcome" class="btn" style="background-color: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: #FFFFFF !important; font-size: 0.875rem;">
        <i class="fa-solid fa-image"></i> Foto Pamong
      </button>
    </div>
  </div>
</section>

<!-- ===========================================================================
     QUICK ACTION CARDS / PINTASAN LAYANAN UTAMA WARGA
     =========================================================================== -->
<section style="margin-bottom: 2.25rem;">
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
    
    <div class="card-desa" style="padding: 1.15rem; display: flex; align-items: flex-start; gap: 1rem;">
      <div style="background-color: var(--color-primary-subtle); color: var(--color-primary); width: 44px; height: 44px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0;">
        <i class="fa-solid fa-envelope-open-text"></i>
      </div>
      <div>
        <h4 style="font-size: 0.95rem; margin-bottom: 0.25rem;"><a href="layanan-surat.php" style="color: var(--color-heading);">Surat Pengantar</a></h4>
        <p style="font-size: 0.775rem; color: var(--color-text-muted); margin: 0;">Pengajuan SKU, SKCK, SKTM, & Domisili secara daring.</p>
      </div>
    </div>

    <div class="card-desa" style="padding: 1.15rem; display: flex; align-items: flex-start; gap: 1rem;">
      <div style="background-color: var(--color-accent-subtle); color: var(--color-accent-hover); width: 44px; height: 44px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0;">
        <i class="fa-solid fa-chart-simple"></i>
      </div>
      <div>
        <h4 style="font-size: 0.95rem; margin-bottom: 0.25rem;"><a href="apbdes.php" style="color: var(--color-heading);">Transparansi APBDes</a></h4>
        <p style="font-size: 0.775rem; color: var(--color-text-muted); margin: 0;">Realisasi pemanfaatan Dana Desa & Alokasi Dana Desa 2026.</p>
      </div>
    </div>

    <div class="card-desa" style="padding: 1.15rem; display: flex; align-items: flex-start; gap: 1rem;">
      <div style="background-color: #E0F2FE; color: #0284C7; width: 44px; height: 44px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0;">
        <i class="fa-solid fa-store"></i>
      </div>
      <div>
        <h4 style="font-size: 0.95rem; margin-bottom: 0.25rem;"><a href="produk-umkm.php" style="color: var(--color-heading);">Produk UMKM</a></h4>
        <p style="font-size: 0.775rem; color: var(--color-text-muted); margin: 0;">Etalase kerajinan dan olahan pangan khas Bumirejo.</p>
      </div>
    </div>

    <div class="card-desa" style="padding: 1.15rem; display: flex; align-items: flex-start; gap: 1rem;">
      <div style="background-color: #DCFCE7; color: #15803D; width: 44px; height: 44px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0;">
        <i class="fa-brands fa-whatsapp"></i>
      </div>
      <div>
        <h4 style="font-size: 0.95rem; margin-bottom: 0.25rem;"><a href="kontak.php" style="color: var(--color-heading);">Kanal Aduan Cepat</a></h4>
        <p style="font-size: 0.775rem; color: var(--color-text-muted); margin: 0;">Sampaikan saran dan aspirasi ke operator desa.</p>
      </div>
    </div>

  </div>
</section>

<!-- ===========================================================================
     MAIN CONTENT & SIDEBAR GRID (STANDAR 8:4 OPENSID)
     =========================================================================== -->
<div class="layout-grid">
  
  <!-- KOLOM UTAMA: BERITA & PUBLIKASI RESMI DESA -->
  <section class="main-articles-flow">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; border-bottom: 2px solid var(--color-border); padding-bottom: 0.5rem;">
      <h3 style="font-size: 1.25rem; margin: 0; color: var(--color-primary); display: flex; align-items: center; gap: 0.5rem;">
        <i class="fa-solid fa-newspaper"></i> Warta & Kabar Bumirejo
      </h3>
      <a href="artikel.php" style="font-size: 0.85rem; font-weight: 600;">Lihat Arsip Berita ›</a>
    </div>

    <?php if ($featured_berita): ?>
      <!-- Artikel Unggulan -->
      <article class="card-desa" style="margin-bottom: 1.75rem;">
        <div class="media-frame-16x9">
          <img src="<?= htmlspecialchars($featured_berita['foto']) ?>" alt="<?= htmlspecialchars($featured_berita['judul']) ?>">
        </div>
        <div class="card-body-desa">
          <div style="display: flex; gap: 0.75rem; align-items: center; font-size: 0.775rem; color: var(--color-text-muted); margin-bottom: 0.5rem; flex-wrap: wrap;">
            <span class="badge badge-primary"><?= htmlspecialchars($featured_berita['kategori']) ?></span>
            <span><i class="fa-regular fa-calendar"></i> <?= htmlspecialchars($featured_berita['tanggal']) ?></span>
            <span><i class="fa-regular fa-user"></i> Ditulis oleh: <?= htmlspecialchars($featured_berita['penulis']) ?></span>
          </div>
          <h2 style="font-size: 1.35rem; margin-bottom: 0.65rem;">
            <a href="artikel-detail.php?id=<?= $featured_berita['id'] ?>" style="color: var(--color-heading);">
              <?= htmlspecialchars($featured_berita['judul']) ?>
            </a>
          </h2>
          <p style="font-size: 0.9rem; color: var(--color-text-muted); line-height: 1.6; margin-bottom: 1rem;">
            <?= htmlspecialchars($featured_berita['ringkasan']) ?>
          </p>
          <a href="artikel-detail.php?id=<?= $featured_berita['id'] ?>" class="btn btn-outline" style="font-size: 0.825rem;">
            Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </article>
    <?php endif; ?>

    <!-- Grid Kolom Berita Lainnya -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem;">
      <?php foreach ($other_berita as $b): ?>
        <article class="card-desa">
          <div class="media-frame-16x9">
            <img src="<?= htmlspecialchars($b['foto']) ?>" alt="<?= htmlspecialchars($b['judul']) ?>">
          </div>
          <div class="card-body-desa">
            <div style="display: flex; gap: 0.5rem; align-items: center; font-size: 0.75rem; color: var(--color-text-muted); margin-bottom: 0.45rem; flex-wrap: wrap;">
              <span class="badge badge-amber"><?= htmlspecialchars($b['kategori']) ?></span>
              <span><?= htmlspecialchars($b['tanggal']) ?></span>
            </div>
            <h4 style="font-size: 1.05rem; margin-bottom: 0.5rem; line-height: 1.35;">
              <a href="artikel-detail.php?id=<?= $b['id'] ?>" style="color: var(--color-heading);">
                <?= htmlspecialchars($b['judul']) ?>
              </a>
            </h4>
            <p style="font-size: 0.825rem; color: var(--color-text-muted); margin-bottom: 0.75rem;">
              <?= htmlspecialchars(mb_strimwidth($b['ringkasan'], 0, 110, '...')) ?>
            </p>
            <a href="artikel-detail.php?id=<?= $b['id'] ?>" style="font-size: 0.8rem; font-weight: 600; color: var(--color-primary);">Baca Berita ›</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  </section>

  <!-- KOLOM SAMPING / SIDEBAR -->
  <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

</div>
