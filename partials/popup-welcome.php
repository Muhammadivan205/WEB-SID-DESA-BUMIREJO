<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : partials/popup-welcome.php
 * Deskripsi   : Pop-up Gambar Pamong Desa Bumirejo (Clean Image + Tombol Silang)
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);

$theme_url = isset($theme_url) ? rtrim($theme_url, '/') : 'assets';
$nama_desa = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$nama_kecamatan = htmlspecialchars($desa['nama_kecamatan'] ?? 'Mungkid', ENT_QUOTES, 'UTF-8');
$nama_kabupaten = htmlspecialchars($desa['nama_kabupaten'] ?? 'Magelang', ENT_QUOTES, 'UTF-8');
?>

<!-- Pop-up Modal Foto Pamong Desa Bumirejo -->
<div class="modal-welcome-backdrop" id="modalWelcomeBumirejo" role="dialog" aria-modal="true" aria-label="Foto Jajaran Pamong Pemerintah Desa Bumirejo">
  <div class="modal-welcome-card">
    <!-- Tombol Silang (X) di Atas Gambar -->
    <button type="button" class="modal-welcome-close-btn" id="btnModalCloseFloating" aria-label="Tutup Gambar (Esc)" title="Tutup (Esc)">
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>

    <!-- Kontainer Gambar Pamong Desa -->
    <div class="modal-welcome-img-container">
      <img src="<?= $theme_url ?>/img/pamong-desa-bumirejo.jpg" alt="Jajaran Pamong & Perangkat Pemerintah Desa Bumirejo, Kec. Mungkid, Kab. Magelang" class="modal-welcome-img" loading="eager">
      <div class="modal-welcome-img-badge">
        <span><i class="fa-solid fa-landmark"></i> Pemerintah Desa <?= $nama_desa ?> • Kec. <?= $nama_kecamatan ?>, Kab. <?= $nama_kabupaten ?></span>
        <span style="opacity: 0.85; font-size: 0.775rem;">Klik tombol silang (✕) atau di luar gambar untuk menutup</span>
      </div>
    </div>
  </div>
</div>
