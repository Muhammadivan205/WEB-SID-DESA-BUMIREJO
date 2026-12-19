<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : layouts/footer.php
 * Standar     : OpenSID Theme Engine Architecture (Kompatibel Natra/Esensi)
 * Karakter    : Footer Fungsional, Regulasi JDIH, Akuntabilitas & Link Siteman
 * ==============================================================================
 */

// Pastikan skrip tidak diakses langsung jika dalam framework
defined('BASEPATH') or define('BASEPATH', true);

// Konfigurasi & Variabel Fallback Kontekstual Bumirejo
require_once __DIR__ . '/../data/db.php';
$desa = array_merge($desa ?? [], $desa_config ?? []);
$nama_desa      = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$nama_kecamatan = htmlspecialchars($desa['nama_kecamatan'] ?? 'Mungkid', ENT_QUOTES, 'UTF-8');
$nama_kabupaten = htmlspecialchars($desa['nama_kabupaten'] ?? 'Magelang', ENT_QUOTES, 'UTF-8');
$kode_pos       = htmlspecialchars($desa['kode_pos'] ?? '56512', ENT_QUOTES, 'UTF-8');
$alamat_kantor  = htmlspecialchars($desa['alamat_kantor'] ?? 'Jl. Soekarno Hatta KM 03 Drojogan', ENT_QUOTES, 'UTF-8');
$telepon_desa   = htmlspecialchars($desa['telepon'] ?? '+62 811-6012-012', ENT_QUOTES, 'UTF-8');
$whatsapp_desa  = htmlspecialchars($desa['whatsapp'] ?? '628116012012', ENT_QUOTES, 'UTF-8');
$email_desa     = htmlspecialchars($desa['email_desa'] ?? 'bumirejo30082012@gmail.com', ENT_QUOTES, 'UTF-8');
$jam_senin_kamis  = htmlspecialchars($desa['jam_senin_kamis'] ?? '08.00 - 15.30 WIB', ENT_QUOTES, 'UTF-8');
$jam_jumat        = htmlspecialchars($desa['jam_jumat'] ?? '08.00 - 11.30 WIB', ENT_QUOTES, 'UTF-8');
$jam_istirahat    = htmlspecialchars($desa['jam_istirahat'] ?? '11.30 - 13.00 WIB', ENT_QUOTES, 'UTF-8');
$jam_sabtu_minggu = htmlspecialchars($desa['jam_sabtu_minggu'] ?? 'Tutup / Libur', ENT_QUOTES, 'UTF-8');
$footer_dusun   = $desa_db['dusun'] ?? [];

// Path helper untuk aset statis tema
$theme_url = isset($theme_url) ? rtrim($theme_url, '/') : '../assets';

// URL Siteman Admin OpenSID (Standar OpenSID)
$siteman_url = isset($siteman_url) ? $siteman_url : 'siteman';
?>
    </div><!-- /.container dari layouts/header.php -->
  </main><!-- /.site-main-content dari layouts/header.php -->

  <!-- =========================================================================
       FOOTER UTAMA INFORMASI DESA & TAUTAN REGULASI
       ========================================================================= -->
  <footer class="site-footer">
    <div class="footer-top">
      <div class="container">
        <div class="footer-grid">
          
          <!-- Kolom 1: Profil Singkat & Identitas Instansi -->
          <div class="footer-col">
            <div style="display: flex; align-items: center; gap: 0.85rem; margin-bottom: 1.15rem;">
              <img src="<?= $theme_url ?>/img/logo-magelang.png" alt="Lambang Kabupaten Magelang" style="height: 48px; width: auto; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">
              <div>
                <h4 style="color: #FFFFFF; font-size: 1.05rem; font-weight: 700; margin: 0; line-height: 1.2;">Pemerintah Desa <?= $nama_desa ?></h4>
                <span style="font-size: 0.75rem; color: #94A3B8;">Kec. <?= $nama_kecamatan ?>, Kab. <?= $nama_kabupaten ?></span>
              </div>
            </div>
            <p class="footer-desc">
              Pusat pelayanan administrasi dan keterbukaan informasi publik Pemerintah Desa <?= $nama_desa ?>, Kecamatan <?= $nama_kecamatan ?>, Kabupaten <?= $nama_kabupaten ?>. Menuju tata kelola desa yang transparan, mandiri, dan berdaya saing.
            </p>
            <div class="footer-info-list">
              <div class="footer-info-item">
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                <span><strong>Alamat :</strong> <?= $alamat_kantor ?></span>
              </div>
              <div class="footer-info-item">
                <i class="fa-solid fa-map-pin" aria-hidden="true"></i>
                <span><strong>Kode Pos :</strong> <?= $kode_pos ?></span>
              </div>
              <div class="footer-info-item">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                <span><strong>Telp :</strong> <a href="tel:<?= $telepon_desa ?>" style="color: #CBD5E1;"><?= $telepon_desa ?></a></span>
              </div>
              <div class="footer-info-item">
                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                <span><strong>Email :</strong> <a href="mailto:<?= $email_desa ?>" style="color: #CBD5E1;"><?= $email_desa ?></a></span>
              </div>
            </div>
            <!-- Ikon Media Sosial Resmi Sesuai Website Desa -->
            <div style="display: flex; gap: 1rem; margin-top: 1.15rem; font-size: 1.2rem;">
              <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" style="color: #94A3B8;" title="Twitter / X Desa Bumirejo"><i class="fa-brands fa-x-twitter"></i></a>
              <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" style="color: #94A3B8;" title="YouTube Desa Bumirejo"><i class="fa-brands fa-youtube"></i></a>
              <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" style="color: #94A3B8;" title="Instagram Desa Bumirejo"><i class="fa-brands fa-instagram"></i></a>
            </div>
          </div>

          <!-- Kolom 2: Jam Kerja Pelayanan Kantor Desa -->
          <div class="footer-col">
            <h4 class="footer-col-title">Jam Pelayanan Kantor</h4>
            <p class="footer-desc">
              Pelayanan administrasi kependudukan dan persuratan di Balai Desa:
            </p>
            <div class="card-jam-pelayanan">
              <div class="jam-row">
                <span class="jam-row-day">Senin - Kamis</span>
                <span class="jam-row-time"><?= $jam_senin_kamis ?></span>
              </div>
              <div class="jam-row">
                <span class="jam-row-day">Jumat</span>
                <span class="jam-row-time"><?= $jam_jumat ?></span>
              </div>
              <div class="jam-row">
                <span class="jam-row-day">Istirahat Jumat</span>
                <span class="jam-row-time"><?= $jam_istirahat ?></span>
              </div>
              <div class="jam-row">
                <span class="jam-row-day">Sabtu - Minggu</span>
                <span class="jam-row-time" style="color: #F87171;"><?= $jam_sabtu_minggu ?></span>
              </div>
            </div>
          </div>

          <!-- Kolom 3: Tautan Eksternal & Regulasi JDIH -->
          <div class="footer-col">
            <h4 class="footer-col-title">JDIH & Tautan Terkait</h4>
            <ul class="footer-links-list">
              <li>
                <a href="https://jdih.magelangkab.go.id" target="_blank" rel="noopener noreferrer">
                  JDIH Kabupaten Magelang
                </a>
              </li>
              <li>
                <a href="https://magelangkab.go.id" target="_blank" rel="noopener noreferrer">
                  Portal Pemkab Magelang
                </a>
              </li>
              <li>
                <a href="https://kemendesa.go.id" target="_blank" rel="noopener noreferrer">
                  Kementerian Desa PDTT
                </a>
              </li>
              <li>
                <a href="https://disdukcapil.magelangkab.go.id" target="_blank" rel="noopener noreferrer">
                  Disdukcapil Kab. Magelang
                </a>
              </li>
              <li>
                <a href="https://satudata.jatengprov.go.id" target="_blank" rel="noopener noreferrer">
                  Portal Satu Data Jateng
                </a>
              </li>
            </ul>
          </div>

          <!-- Kolom 4: Wilayah Dusun & Layanan Warga -->
          <div class="footer-col">
            <h4 class="footer-col-title">Dusun di <?= $nama_desa ?></h4>
            <p class="footer-desc">
              Melayani warga di <?= count($footer_dusun) ?> satuan wilayah rukun dusun:
            </p>
            <ul class="footer-links-list" style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.35rem 0.65rem; list-style: none; padding-left: 0;">
              <?php foreach ($footer_dusun as $fd): 
                $raw_nama = trim($fd['nama'] ?? '');
                $clean_nama = preg_replace('/^dusun\s+/i', '', $raw_nama);
                $display_nama = ucwords(strtolower($clean_nama));
              ?>
                <li>
                  <a href="wilayah-dusun.php#dusun-<?= (int)($fd['id'] ?? 0) ?>" title="Data Wilayah Dusun <?= htmlspecialchars($raw_nama, ENT_QUOTES, 'UTF-8') ?>" style="display: inline-flex; align-items: center; font-size: 0.825rem;">
                    <i class="fa-solid fa-angle-right" style="font-size: 0.7rem; margin-right: 0.35rem; color: var(--color-accent); flex-shrink: 0;"></i>
                    <span>Dusun <?= htmlspecialchars($display_nama, ENT_QUOTES, 'UTF-8') ?></span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

        </div><!-- /.footer-grid -->
      </div><!-- /.container -->
    </div><!-- /.footer-top -->

    <!-- Baris Bawah: Hak Cipta & Tautan Modul Operator OpenSID -->
    <div class="footer-bottom">
      <div class="container">
        <div class="footer-bottom-wrapper">
          <div class="footer-copyright">
            &copy; <?= date('Y') ?> <strong>Pemerintah Desa <?= $nama_desa ?></strong>. Seluruh Hak Cipta Dilindungi.<br>
            <span style="font-size: 0.725rem; color: #94A3B8;">Aplikasi ini didukung oleh Balai Sertifikasi Elektronik (BSrE) & Badan Siber dan Sandi Negara (BSSN) Dinas Kominfo Kab. Magelang | Support OpenSID</span>
          </div>
          <!-- Link tersembunyi/subtil ke modul login admin operator -->
          <div class="footer-access">
            <a href="<?= $siteman_url ?>" class="footer-admin-link" title="Masuk ke Modul Administrator Sistem Informasi Desa" rel="nofollow">
              <i class="fa-solid fa-lock" aria-hidden="true"></i>
              <span>Siteman Login</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- =========================================================================
       POP-UP MODAL SAMBUTAN & APARATUR DESA BUMIREJO
       ========================================================================= -->
  <?php include __DIR__ . '/../partials/popup-welcome.php'; ?>

  <!-- =========================================================================
       WIDGET FLOATING WHATSAPP SIAGA DESA
       ========================================================================= -->
  <a href="https://wa.me/<?= $whatsapp_desa ?>?text=Halo%20Pemerintah%20Desa%20Bumirejo,%20saya%20warga%20ingin%20berkonsultasi%20layanan" 
     class="floating-wa-btn" 
     target="_blank" 
     rel="noopener noreferrer" 
     aria-label="Konsultasi Cepat melalui WhatsApp Siaga Desa Bumirejo">
    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    <span>Siaga Desa</span>
  </a>

  <!-- =========================================================================
       JAVASCRIPT CORE LOADER
       ========================================================================= -->
  <script src="<?= $theme_url ?>/js/main.js"></script>
</body>
</html>

