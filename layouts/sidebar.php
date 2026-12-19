<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : layouts/sidebar.php
 * Standar     : Modular Sidebar Widgets (Aparatur, APBDes, Posyandu & Jam Layanan)
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$kades = $desa_db['aparatur'][0] ?? [
    'nama' => 'MUHAMMAD NUR',
    'periode' => '2019 – 2026',
    'foto' => 'https://desabumirejo.magelangkab.go.id/desa-lokasi/upload/user_pict/kecil_WSCbM3_WhatsApp+Image+2022-11-03+at+11.27.32.jpeg'
];

$apb = $desa_db['apbdes'] ?? [
    'tahun' => 2026,
    'pendapatan_total' => 2148500000,
    'belanja_total' => 2125300000
];
$persen_blj = round(($apb['belanja_total'] / $apb['pendapatan_total']) * 100, 1);
?>
<aside class="sidebar-wrapper" aria-label="Informasi Pelengkap dan Widget Desa">

  <!-- =========================================================================
       WIDGET 1: KEPALA DESA & APARATUR PEMERINTAH DESA
       ========================================================================= -->
  <div class="card-desa widget-item" style="margin-bottom: 1.5rem;">
    <div class="card-header-desa">
      <h3 class="card-title-desa">
        <i class="fa-solid fa-user-tie"></i> Kepala Desa <?= $nama_desa ?>
      </h3>
    </div>
    <div class="card-body-desa text-center" style="text-align: center;">
      <div style="width: 110px; height: 110px; margin: 0 auto 0.85rem; border-radius: 50%; overflow: hidden; border: 3px solid var(--color-primary); box-shadow: var(--shadow-sm); background: #E2E8F0;">
        <?php $foto_kades = !empty($kades['foto']) ? $kades['foto'] : ($theme_url . '/img/avatar-pamong.svg'); ?>
        <img src="<?= htmlspecialchars($foto_kades) ?>" alt="Foto Kepala Desa Bumirejo" onerror="this.onerror=null;this.src='<?= $theme_url ?>/img/avatar-pamong.svg';" style="width: 100%; height: 100%; object-fit: cover;">
      </div>
      <h4 style="font-size: 1.05rem; margin-bottom: 0.2rem; color: var(--color-heading);"><?= htmlspecialchars($kades['nama']) ?></h4>
      <p style="font-size: 0.8rem; color: var(--color-text-muted); margin-bottom: 0.75rem; font-weight: 500;">
        Kepala Desa Masa Bakti <?= htmlspecialchars($kades['periode']) ?>
      </p>
      <div style="background-color: var(--color-bg-muted); padding: 0.65rem; border-radius: var(--radius-sm); font-size: 0.78rem; text-align: left; border-left: 3px solid var(--color-primary);">
        <em>"Mewujudkan Desa Bumirejo yang mandiri, berdaya agraris, transparan, dan melayani warga dengan setulus hati."</em>
      </div>
      <div style="margin-top: 0.85rem;">
        <a href="profil-aparatur.php" class="btn btn-outline" style="width: 100%; font-size: 0.8rem; padding: 0.45rem;">
          <i class="fa-solid fa-users"></i> Struktur Perangkat Lengkap
        </a>
      </div>
    </div>
  </div>

  <!-- =========================================================================
       WIDGET 2: RINGKASAN TRANSPARANSI APBDES
       ========================================================================= -->
  <div class="card-desa widget-item" style="margin-bottom: 1.5rem;">
    <div class="card-header-desa">
      <h3 class="card-title-desa">
        <i class="fa-solid fa-chart-pie"></i> APBDes TA <?= $apb['tahun'] ?? 2026 ?>
      </h3>
      <span class="badge badge-primary">Transparan</span>
    </div>
    <div class="card-body-desa">
      <!-- Pendapatan Desa -->
      <div style="margin-bottom: 0.85rem;">
        <div style="display: flex; justify-content: space-between; font-size: 0.825rem; font-weight: 600; margin-bottom: 0.25rem;">
          <span>Pendapatan Desa</span>
          <span style="color: var(--color-primary);">Rp <?= number_format($apb['pendapatan_total'], 0, ',', '.') ?></span>
        </div>
        <div style="height: 6px; background-color: #E2E8F0; border-radius: 99px; overflow: hidden;">
          <div style="width: 100%; height: 100%; background-color: var(--color-primary);"></div>
        </div>
        <span style="font-size: 0.7rem; color: var(--color-text-muted);">Dana Desa (DDS), ADD Kab. Magelang, & PADes</span>
      </div>

      <!-- Belanja Desa -->
      <div style="margin-bottom: 0.85rem;">
        <div style="display: flex; justify-content: space-between; font-size: 0.825rem; font-weight: 600; margin-bottom: 0.25rem;">
          <span>Belanja Desa (Realisasi)</span>
          <span style="color: var(--color-accent);">Rp <?= number_format($apb['belanja_total'], 0, ',', '.') ?> (<?= $persen_blj ?>%)</span>
        </div>
        <div style="height: 6px; background-color: #E2E8F0; border-radius: 99px; overflow: hidden;">
          <div style="width: <?= min(100, $persen_blj) ?>%; height: 100%; background-color: var(--color-accent);"></div>
        </div>
        <span style="font-size: 0.7rem; color: var(--color-text-muted);">Pembangunan fisik dusun, bansos & pemberdayaan</span>
      </div>

      <a href="apbdes.php" class="btn btn-outline" style="width: 100%; font-size: 0.8rem; padding: 0.45rem;">
        <i class="fa-solid fa-file-invoice-dollar"></i> Rincian Infografis APBDes
      </a>
    </div>
  </div>

  <!-- =========================================================================
       WIDGET 3: AGENDA POSYANDU & KEGIATAN DUSUN
       ========================================================================= -->
  <div class="card-desa widget-item" style="margin-bottom: 1.5rem;">
    <div class="card-header-desa">
      <h3 class="card-title-desa">
        <i class="fa-solid fa-calendar-days"></i> Agenda Warga Desa
      </h3>
    </div>
    <div class="card-body-desa" style="padding: 0;">
      <ul style="margin: 0; padding: 0;">
        <li style="display: flex; gap: 0.85rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid var(--color-border); align-items: center;">
          <div style="background-color: var(--color-primary-subtle); color: var(--color-primary); padding: 0.4rem 0.65rem; border-radius: var(--radius-sm); text-align: center; font-weight: 700; line-height: 1.1; min-width: 48px;">
            <span style="font-size: 1.1rem; display: block;">12</span>
            <span style="font-size: 0.65rem; text-transform: uppercase;">Nov</span>
          </div>
          <div>
            <h5 style="font-size: 0.85rem; margin-bottom: 0.15rem; color: var(--color-heading);">Posyandu Balita Melati I</h5>
            <span style="font-size: 0.75rem; color: var(--color-text-muted);">
              <i class="fa-solid fa-location-dot"></i> Balai Dusun Drojogan (08:30 WIB)
            </span>
          </div>
        </li>

        <li style="display: flex; gap: 0.85rem; padding: 0.85rem 1.15rem; border-bottom: 1px solid var(--color-border); align-items: center;">
          <div style="background-color: var(--color-accent-subtle); color: var(--color-accent-hover); padding: 0.4rem 0.65rem; border-radius: var(--radius-sm); text-align: center; font-weight: 700; line-height: 1.1; min-width: 48px;">
            <span style="font-size: 1.1rem; display: block;">17</span>
            <span style="font-size: 0.65rem; text-transform: uppercase;">Nov</span>
          </div>
          <div>
            <h5 style="font-size: 0.85rem; margin-bottom: 0.15rem; color: var(--color-heading);">Pertemuan Gabungan Gapoktan</h5>
            <span style="font-size: 0.75rem; color: var(--color-text-muted);">
              <i class="fa-solid fa-location-dot"></i> Poktan Dusun Paremono (13:00 WIB)
            </span>
          </div>
        </li>

        <li style="display: flex; gap: 0.85rem; padding: 0.85rem 1.15rem; align-items: center;">
          <div style="background-color: #EDE9FE; color: #6D28D9; padding: 0.4rem 0.65rem; border-radius: var(--radius-sm); text-align: center; font-weight: 700; line-height: 1.1; min-width: 48px;">
            <span style="font-size: 1.1rem; display: block;">20</span>
            <span style="font-size: 0.65rem; text-transform: uppercase;">Nov</span>
          </div>
          <div>
            <h5 style="font-size: 0.85rem; margin-bottom: 0.15rem; color: var(--color-heading);">Musrenbangdes RKPDes 2027</h5>
            <span style="font-size: 0.75rem; color: var(--color-text-muted);">
              <i class="fa-solid fa-location-dot"></i> Aula Balai Desa (09:00 WIB)
            </span>
          </div>
        </li>
      </ul>
    </div>
  </div>

  <!-- =========================================================================
       WIDGET 4: PANGGILAN DARURAT & JADWAL RONDA SIAGA
       ========================================================================= -->
  <div class="card-desa widget-item" style="background-color: #FEF2F2; border-color: #FECACA;">
    <div class="card-body-desa">
      <h4 style="font-size: 0.95rem; color: #991B1B; display: flex; align-items: center; gap: 0.45rem; margin-bottom: 0.4rem;">
        <i class="fa-solid fa-triangle-exclamation"></i> Kontak Darurat Desa
      </h4>
      <p style="font-size: 0.775rem; color: #7F1D1D; margin-bottom: 0.65rem;">
        Siaga Bencana Erupsi / Banjir Lahar Merapi, Karhutla, atau insiden keamanan lingkungan:
      </p>
      <div style="font-size: 0.825rem; font-weight: 700; color: #991B1B;">
        <i class="fa-solid fa-phone-volume"></i> Posko Satgas: 0852-9011-8899
      </div>
    </div>
  </div>

</aside>
