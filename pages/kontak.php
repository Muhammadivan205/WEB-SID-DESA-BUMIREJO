<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/kontak.php
 * Standar     : Informasi Kontak, Lokasi Kantor Desa & Formulir Aduan Warga
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa        = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$nama_kecamatan   = htmlspecialchars($desa['nama_kecamatan'] ?? 'Mungkid', ENT_QUOTES, 'UTF-8');
$nama_kabupaten   = htmlspecialchars($desa['nama_kabupaten'] ?? 'Magelang', ENT_QUOTES, 'UTF-8');
$alamat_kantor    = htmlspecialchars($desa['alamat_kantor'] ?? 'Jl. Soekarno Hatta KM 03 Drojogan', ENT_QUOTES, 'UTF-8');
$telepon_desa     = htmlspecialchars($desa['telepon'] ?? '+62 811-6012-012', ENT_QUOTES, 'UTF-8');
$whatsapp_desa    = htmlspecialchars($desa['whatsapp'] ?? '628116012012', ENT_QUOTES, 'UTF-8');
$email_desa       = htmlspecialchars($desa['email_desa'] ?? 'bumirejo30082012@gmail.com', ENT_QUOTES, 'UTF-8');
$list_dusun       = $desa_db['dusun'] ?? [];
$list_aduan       = $desa_db['pengaduan'] ?? [];

$flash_aduan      = $_SESSION['flash_pengaduan'] ?? null;
unset($_SESSION['flash_pengaduan']);
?>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Kontak Kantor & Kanal Aduan</span>
</nav>

<!-- Header Section -->
<div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm);">
  <span class="badge badge-primary" style="margin-bottom: 0.4rem;">Pelayanan & Partisipasi Publik</span>
  <h2 style="font-size: 1.6rem; color: var(--color-heading); margin: 0 0 0.35rem 0;">
    Hubungi Pemerintah Desa <?= $nama_desa ?>
  </h2>
  <p style="font-size: 0.9rem; color: var(--color-text-muted); margin: 0;">
    Layanan konsultasi administrasi, saran, dan pengaduan masyarakat untuk kemajuan bersama Desa Bumirejo.
  </p>
</div>

<div class="layout-grid">
  <div>
    <!-- Notifikasi Flash Pengaduan -->
    <?php if ($flash_aduan): ?>
      <div style="background-color: <?= $flash_aduan['type'] === 'success' ? '#DCFCE7' : '#FEE2E2' ?>; border: 1px solid <?= $flash_aduan['type'] === 'success' ? '#86EFAC' : '#FCA5A5' ?>; color: <?= $flash_aduan['type'] === 'success' ? '#166534' : '#991B1B' ?>; padding: 1rem 1.25rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; display: flex; align-items: flex-start; gap: 0.75rem; box-shadow: var(--shadow-sm);">
        <i class="fa-solid <?= $flash_aduan['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>" style="font-size: 1.25rem; margin-top: 0.15rem;"></i>
        <div>
          <strong style="display: block; margin-bottom: 0.2rem; font-size: 0.95rem;"><?= $flash_aduan['type'] === 'success' ? 'Pengaduan Berhasil Disimpan!' : 'Perhatian:' ?></strong>
          <span style="font-size: 0.875rem;"><?= htmlspecialchars($flash_aduan['message'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
      </div>
    <?php endif; ?>

    <!-- Form Aduan / Aspirasi Warga -->
    <div id="form-pengaduan" class="card-desa" style="margin-bottom: 2rem;">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-bullhorn"></i> Formulir Aspirasi & Pengaduan Warga
        </h3>
        <span class="badge badge-amber">Respon Cepat</span>
      </div>
      <div class="card-body-desa">
        <form action="kontak.php" method="POST">
          <input type="hidden" name="kirim_pengaduan" value="1">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
            <div>
              <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem; color: var(--color-heading);">Nama Lengkap *</label>
              <input type="text" name="nama" required placeholder="Nama Anda" style="width: 100%; padding: 0.6rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.875rem;">
            </div>
            <div>
              <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem; color: var(--color-heading);">Nomor WhatsApp Aktif *</label>
              <input type="tel" name="telepon" required placeholder="08xxxxxxxxxx" style="width: 100%; padding: 0.6rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.875rem;">
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
            <div>
              <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem; color: var(--color-heading);">Dusun Domisili *</label>
              <select name="dusun" required style="width: 100%; padding: 0.6rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.875rem; background-color: #FFF;">
                <option value="">Pilih Dusun</option>
                <?php foreach ($list_dusun as $ds): 
                  $clean_ds = ucwords(strtolower(trim(preg_replace('/^dusun\s+/i', '', $ds['nama'] ?? ''))));
                ?>
                  <option value="<?= htmlspecialchars($ds['nama'], ENT_QUOTES, 'UTF-8') ?>">
                    Dusun <?= htmlspecialchars($clean_ds, ENT_QUOTES, 'UTF-8') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem; color: var(--color-heading);">Kategori Laporan *</label>
              <select name="kategori" required style="width: 100%; padding: 0.6rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.875rem; background-color: #FFF;">
                <option value="">Pilih Kategori</option>
                <option value="Infrastruktur">Infrastruktur & Jalan/Irigasi Rusak</option>
                <option value="Pelayanan">Pelayanan Administrasi Desa</option>
                <option value="Bansos">Bantuan Sosial (PKH/BLT/DTKS)</option>
                <option value="Kamtibmas">Keamanan & Ketertiban Lingkungan</option>
                <option value="Saran">Saran & Ide Pembangunan Desa</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom: 1.25rem;">
            <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem; color: var(--color-heading);">Rincian Aspirasi / Aduan *</label>
            <textarea name="isi" rows="4" required placeholder="Tuliskan laporan atau aduan secara detail dan santun..." style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.875rem;"></textarea>
          </div>

          <button type="submit" class="btn btn-primary" style="padding: 0.65rem 1.5rem;">
            <i class="fa-solid fa-paper-plane"></i> Kirim Aduan / Aspirasi
          </button>
        </form>
      </div>
    </div>

    <!-- Transparansi Aspirasi & Pengaduan Warga -->
    <div class="card-desa" style="margin-bottom: 2rem;">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-comments"></i> Transparansi Tindak Lanjut Aspirasi Warga
        </h3>
        <span class="badge badge-primary"><?= count($list_aduan) ?> Laporan Terdata</span>
      </div>
      <div class="card-body-desa" style="border-bottom: 1px solid var(--color-border); background-color: var(--color-bg-body);" id="lacak-aduan">
        <?php
        $q_aduan = trim($_GET['lacak_aduan'] ?? '');
        $is_searching_aduan = ($q_aduan !== '');
        if ($is_searching_aduan) {
            $filtered_aduan = array_values(array_filter($list_aduan, function($item) use ($q_aduan) {
                $tiket_ad = '#ADU-' . ($item['id'] ?? '');
                $tel_ad   = $item['telepon'] ?? '';
                return stripos($tiket_ad, $q_aduan) !== false || ($tel_ad !== '' && stripos($tel_ad, $q_aduan) !== false);
            }));
        } else {
            $filtered_aduan = array_slice($list_aduan, 0, 6);
        }
        ?>
        <form method="GET" action="kontak.php#lacak-aduan" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
          <input type="text" name="lacak_aduan" value="<?= htmlspecialchars($q_aduan, ENT_QUOTES, 'UTF-8') ?>" placeholder="Lacak aduan: masukkan No. Tiket (#ADU-1) atau No. HP/WA..." style="flex: 1; min-width: 220px; padding: 0.5rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.85rem;">
          <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
            <i class="fa-solid fa-search"></i> Lacak
          </button>
          <?php if ($is_searching_aduan): ?>
            <a href="kontak.php#lacak-aduan" class="btn btn-outline" style="padding: 0.5rem 0.85rem; font-size: 0.85rem;">Reset</a>
          <?php endif; ?>
        </form>
      </div>
      <div class="card-body-desa">
        <?php if (empty($filtered_aduan)): ?>
          <p style="color: var(--color-text-muted); font-size: 0.875rem; margin: 0; text-align: center; padding: 1.5rem 0;">
            <?= $is_searching_aduan ? 'Tiket pengaduan tidak ditemukan.' : 'Belum ada aduan masyarakat yang tercatat.' ?>
          </p>
        <?php else: ?>
          <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php foreach ($filtered_aduan as $ad): 
              $st = $ad['status'] ?? 'Menunggu';
              $badge_class = 'badge-amber';
              if ($st === 'Selesai') $badge_class = 'badge-accent';
              if ($st === 'Diproses') $badge_class = 'badge-primary';
              
              // Samarkan nama & nomor telepon untuk privasi publik
              $raw_tel = $ad['telepon'] ?? '';
              $masked_tel = strlen($raw_tel) > 7 ? substr($raw_tel, 0, 4) . '****' . substr($raw_tel, -3) : $raw_tel;
              $raw_nama_ad = trim($ad['nama'] ?? 'Warga');
              $display_nama_ad = $is_searching_aduan ? $raw_nama_ad : (mb_substr($raw_nama_ad, 0, 3) . str_repeat('*', max(3, min(7, mb_strlen($raw_nama_ad) - 3))));
            ?>
              <div style="border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: 1rem; background-color: var(--color-bg-body);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.45rem; flex-wrap: wrap; gap: 0.5rem;">
                  <div>
                    <span class="badge badge-outline" style="font-size: 0.7rem; margin-right: 0.35rem;">#ADU-<?= (int)($ad['id'] ?? 0) ?></span>
                    <strong style="color: var(--color-heading); font-size: 0.925rem;"><?= htmlspecialchars($display_nama_ad, ENT_QUOTES, 'UTF-8') ?></strong>
                    <span style="font-size: 0.775rem; color: var(--color-text-muted); margin-left: 0.35rem;">(<?= htmlspecialchars($ad['dusun'] ?? '-', ENT_QUOTES, 'UTF-8') ?> &bull; <?= htmlspecialchars($is_searching_aduan ? $raw_tel : $masked_tel, ENT_QUOTES, 'UTF-8') ?>)</span>
                    <div style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.15rem;">
                      <i class="fa-regular fa-clock"></i> <?= htmlspecialchars($ad['tanggal'] ?? '-', ENT_QUOTES, 'UTF-8') ?> &bull; Kategori: <strong><?= htmlspecialchars($ad['kategori'] ?? '-', ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                  </div>
                  <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <p style="font-size: 0.85rem; color: var(--color-text-main); margin: 0.5rem 0; line-height: 1.5;">
                  <?= nl2br(htmlspecialchars($ad['isi'], ENT_QUOTES, 'UTF-8')) ?>
                </p>
                <?php if (!empty($ad['tanggapan'])): ?>
                  <div style="margin-top: 0.75rem; padding: 0.75rem 0.85rem; background-color: var(--color-bg-surface); border-left: 3px solid var(--color-primary); border-radius: 0 var(--radius-sm) var(--radius-sm) 0; font-size: 0.825rem;">
                    <strong style="color: var(--color-primary); display: block; margin-bottom: 0.2rem;"><i class="fa-solid fa-reply"></i> Tindak Lanjut Balai Desa Bumirejo:</strong>
                    <span style="color: var(--color-heading); line-height: 1.5;"><?= nl2br(htmlspecialchars($ad['tanggapan'], ENT_QUOTES, 'UTF-8')) ?></span>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Peta Balai Desa Mungkid Magelang -->
    <div class="card-desa">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-map-location-dot"></i> Peta Lokasi Balai Desa Bumirejo
        </h3>
      </div>
      <div style="width: 100%; height: 320px; background-color: #E2E8F0; position: relative;">
        <!-- Peta OpenStreetMap Interaktif Lembah Mungkid / Magelang -->
        <iframe 
          title="Peta Lokasi Desa Bumirejo Kec Mungkid" 
          width="100%" 
          height="100%" 
          style="border:0;" 
          loading="lazy" 
          allowfullscreen 
          src="https://www.openstreetmap.org/export/embed.html?bbox=110.2000%2C-7.5800%2C110.2700%2C-7.5200&amp;layer=mapnik&amp;marker=-7.5500%2C110.2350">
        </iframe>
      </div>
    </div>
  </div>

  <div>
    <!-- Kartu Informasi Kontak Langsung -->
    <div class="card-desa" style="margin-bottom: 1.5rem;">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-id-card"></i> Sekretariat Balai Desa
        </h3>
      </div>
      <div class="card-body-desa">
        <div style="display: flex; flex-direction: column; gap: 0.85rem; font-size: 0.875rem;">
          <div>
            <strong style="color: var(--color-heading); display: block;"><i class="fa-solid fa-location-dot" style="color: var(--color-accent);"></i> Alamat Kantor:</strong>
            <span style="color: var(--color-text-muted);"><?= $alamat_kantor ?>, Kec. <?= $nama_kecamatan ?>, Kab. <?= $nama_kabupaten ?> 56512</span>
          </div>
          <div>
            <strong style="color: var(--color-heading); display: block;"><i class="fa-solid fa-phone" style="color: var(--color-primary);"></i> Telepon Kantor:</strong>
            <span style="color: var(--color-text-muted);"><?= $telepon_desa ?></span>
          </div>
          <div>
            <strong style="color: var(--color-heading); display: block;"><i class="fa-brands fa-whatsapp" style="color: #16A34A;"></i> WhatsApp Pelayanan:</strong>
            <span style="color: var(--color-text-muted);"><?= $whatsapp_desa ?></span>
          </div>
          <div>
            <strong style="color: var(--color-heading); display: block;"><i class="fa-solid fa-envelope" style="color: #0284C7;"></i> Surel Resmi:</strong>
            <span style="color: var(--color-text-muted);"><?= $email_desa ?></span>
          </div>
        </div>
      </div>
    </div>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
  </div>
</div>
