<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/layanan-surat.php
 * Deskripsi   : Modul Form Pengajuan Surat Mandiri Warga Desa Bumirejo
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa   = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$list_dusun  = $desa_db['dusun'] ?? [];
$list_surat  = $desa_db['permohonan_surat'] ?? [];

$flash_surat = $_SESSION['flash_surat'] ?? null;
unset($_SESSION['flash_surat']);
?>
<section style="margin-bottom: 2rem;">
  <!-- Breadcrumb Navigasi -->
  <nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
    <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
    <span style="margin: 0 0.5rem;">/</span>
    <span style="color: var(--color-heading); font-weight: 600;">Layanan Persuratan Mandiri</span>
  </nav>

  <div style="background-color: var(--color-bg-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 1.75rem; margin-bottom: 2rem; box-shadow: var(--shadow-sm);">
    <div style="display: flex; gap: 1.25rem; align-items: flex-start; flex-wrap: wrap;">
      <div style="background-color: var(--color-primary-subtle); color: var(--color-primary); width: 56px; height: 56px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; flex-shrink: 0;">
        <i class="fa-solid fa-file-signature"></i>
      </div>
      <div style="flex: 1; min-width: 260px;">
        <h2 style="font-size: 1.5rem; color: var(--color-heading); margin-bottom: 0.35rem;">
          Layanan Permohonan Surat Online Desa <?= $nama_desa ?>
        </h2>
        <p style="font-size: 0.9rem; color: var(--color-text-muted); line-height: 1.6; margin: 0;">
          Layanan mandiri warga untuk mempercepat proses administrasi kependudukan tanpa harus antre lama di Balai Desa. Isi formulir identitas, pilih jenis surat yang dibutuhkan, dan berkas akan segera diverifikasi oleh operator pelayanan desa.
        </p>
      </div>
    </div>
  </div>

  <!-- Flash Notifikasi Pengajuan Surat -->
  <?php if ($flash_surat): ?>
    <div style="background-color: <?= $flash_surat['type'] === 'success' ? '#DCFCE7' : '#FEE2E2' ?>; border: 1px solid <?= $flash_surat['type'] === 'success' ? '#86EFAC' : '#FCA5A5' ?>; color: <?= $flash_surat['type'] === 'success' ? '#166534' : '#991B1B' ?>; padding: 1rem 1.25rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; display: flex; align-items: flex-start; gap: 0.75rem; box-shadow: var(--shadow-sm);">
      <i class="fa-solid <?= $flash_surat['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>" style="font-size: 1.25rem; margin-top: 0.15rem;"></i>
      <div>
        <strong style="display: block; margin-bottom: 0.2rem; font-size: 0.95rem;"><?= $flash_surat['type'] === 'success' ? 'Permohonan Surat Berhasil Terkirim!' : 'Perhatian:' ?></strong>
        <span style="font-size: 0.875rem;"><?= htmlspecialchars($flash_surat['message'], ENT_QUOTES, 'UTF-8') ?></span>
        <?php if ($flash_surat['type'] === 'success' && !empty($flash_surat['tiket'])):
          $wa_admin = htmlspecialchars($desa['whatsapp'] ?? '628116012012', ENT_QUOTES, 'UTF-8');
          $pesan_notif_wa = "Halo Admin Desa Bumirejo, saya " . ($flash_surat['nama'] ?? 'Warga') . " baru saja mengajukan " . ($flash_surat['nama_surat'] ?? 'Surat') . " dengan No. Tiket: " . $flash_surat['tiket'] . ". Mohon dibantu verifikasi. Terima kasih.";
        ?>
          <div style="margin-top: 0.65rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="https://wa.me/<?= $wa_admin ?>?text=<?= urlencode($pesan_notif_wa) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="padding: 0.4rem 0.85rem; font-size: 0.8rem; background-color: #16A34A; border-color: #16A34A;">
              <i class="fa-brands fa-whatsapp"></i> Kirim Notifikasi ke WA Admin Desa
            </a>
            <a href="layanan-surat.php?lacak=<?= urlencode($flash_surat['tiket']) ?>#lacak-surat" class="btn btn-outline" style="padding: 0.4rem 0.85rem; font-size: 0.8rem; background: #FFF;">
              <i class="fa-solid fa-search"></i> Lacak &amp; Download Berkas
            </a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <div class="layout-grid">
    <!-- Formulir Pengajuan Persuratan -->
    <div id="form-surat" class="card-desa">
      <div class="card-header-desa">
        <h3 class="card-title-desa">
          <i class="fa-solid fa-pen-to-square"></i> Formulir Pengajuan Permohonan Surat
        </h3>
        <span class="badge badge-amber">Verifikasi Cepat</span>
      </div>
      <div class="card-body-desa">
        <form action="layanan-surat.php" method="POST">
          <input type="hidden" name="ajukan_surat" value="1">
          
          <!-- Nomor Induk Kependudukan -->
          <div style="margin-bottom: 1.25rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.4rem; color: var(--color-heading);">
              Nomor Induk Kependudukan (NIK) Sesuai KTP <span style="color: var(--color-danger);">*</span>
            </label>
            <input type="text" name="nik" placeholder="Contoh: 330809xxxxxxxxxx" required maxlength="16" pattern="[0-9]{16}" style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.9rem;">
            <span style="font-size: 0.75rem; color: var(--color-text-muted);">NIK 16 digit terdaftar di database kependudukan Bumirejo.</span>
          </div>

          <!-- Nama Lengkap Pemohon -->
          <div style="margin-bottom: 1.25rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.4rem; color: var(--color-heading);">
              Nama Lengkap Pemohon <span style="color: var(--color-danger);">*</span>
            </label>
            <input type="text" name="nama" placeholder="Masukkan nama lengkap sesuai KTP" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.9rem;">
          </div>

          <!-- Nomor WhatsApp Aktif -->
          <div style="margin-bottom: 1.25rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.4rem; color: var(--color-heading);">
              Nomor WhatsApp Aktif Pemohon <span style="color: var(--color-danger);">*</span>
            </label>
            <input type="tel" name="no_wa" placeholder="08xxxxxxxxxx" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.9rem;">
            <span style="font-size: 0.75rem; color: var(--color-text-muted);">Notifikasi kesiapan surat fisik / TTE akan dikirimkan ke nomor ini.</span>
          </div>

          <!-- Pilihan Dusun Domisili -->
          <div style="margin-bottom: 1.25rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.4rem; color: var(--color-heading);">
              Dusun Tempat Tinggal <span style="color: var(--color-danger);">*</span>
            </label>
            <select name="dusun" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.9rem; background-color: #FFFFFF;">
              <option value="">-- Pilih Dusun di Desa Bumirejo --</option>
              <?php foreach ($list_dusun as $ds): 
                $clean_ds = ucwords(strtolower(trim(preg_replace('/^dusun\s+/i', '', $ds['nama'] ?? ''))));
              ?>
                <option value="<?= htmlspecialchars($ds['nama'], ENT_QUOTES, 'UTF-8') ?>">
                  Dusun <?= htmlspecialchars($clean_ds, ENT_QUOTES, 'UTF-8') ?> (<?= (int)($ds['rw'] ?? 0) ?> RW / <?= (int)($ds['rt'] ?? 0) ?> RT)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Jenis Permohonan Surat -->
          <div style="margin-bottom: 1.25rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.4rem; color: var(--color-heading);">
              Jenis Surat Yang Diajukan <span style="color: var(--color-danger);">*</span>
            </label>
            <select name="jenis_surat" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.9rem; background-color: #FFFFFF;">
              <option value="">-- Pilih Jenis Layanan Surat --</option>
              <option value="SKTK">Surat Keterangan Tanggungan Keluarga (SKTK)</option>
              <option value="SKU">Surat Keterangan Usaha (SKU) - Untuk KUR / Izin Dagang</option>
              <option value="SKD">Surat Keterangan Domisili Warga / Lembaga</option>
              <option value="SKTM">Surat Keterangan Tidak Mampu (SKTM) - Beasiswa / KIP / BPJS</option>
              <option value="SKCK">Surat Pengantar Catatan Kepolisian (SKCK ke Polsek Mungkid)</option>
              <option value="SKPN">Surat Pengantar Nikah (N1-N4)</option>
              <option value="SKL">Surat Keterangan Kelahiran</option>
              <option value="SKM">Surat Keterangan Kematian</option>
              <option value="SKBN">Surat Keterangan Belum Menikah</option>
              <option value="SKP">Surat Keterangan Pindah</option>
              <option value="SKPH">Surat Keterangan Penghasilan</option>
              <option value="SKAW">Surat Keterangan Ahli Waris</option>
              <option value="SKU_UMUM">Surat Keterangan Umum / Lainnya</option>
            </select>
          </div>

          <!-- Keperluan Pembuatan Surat -->
          <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.4rem; color: var(--color-heading);">
              Rincian Keperluan / Keterangan Tambahan
            </label>
            <textarea name="keperluan" rows="3" placeholder="Jelaskan secara singkat keperluan Anda, misal: Untuk pengajuan modal usaha pertanian Gapoktan ke Bank Jateng" style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.9rem;"></textarea>
          </div>

          <!-- Tombol Submit -->
          <div style="display: flex; gap: 0.75rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.5rem; font-size: 0.95rem;">
              <i class="fa-solid fa-paper-plane"></i> Kirim Permohonan Surat
            </button>
            <button type="reset" class="btn btn-outline" style="padding: 0.75rem 1.25rem;">
              Reset Form
            </button>
          </div>

        </form>
      </div>
    </div>

    <!-- Informasi Alur & Syarat Administrasi -->
    <div>
      <div class="card-desa" style="margin-bottom: 1.5rem;">
        <div class="card-header-desa">
          <h3 class="card-title-desa">
            <i class="fa-solid fa-circle-info"></i> Alur Prosedur Pelayanan
          </h3>
        </div>
        <div class="card-body-desa">
          <ol style="padding-left: 1.2rem; font-size: 0.85rem; line-height: 1.7; color: var(--color-text-main); list-style: decimal;">
            <li style="margin-bottom: 0.5rem;"><strong>Isi Formulir Online:</strong> Lengkapi data NIK, nama lengkap, dan nomor kontak aktif pada formulir mandiri.</li>
            <li style="margin-bottom: 0.5rem;"><strong>Verifikasi Operator Desa:</strong> Petugas Seksi Pelayanan Balai Desa Bumirejo akan memvalidasi data dengan buku register kependudukan.</li>
            <li style="margin-bottom: 0.5rem;"><strong>Penandatanganan (TTE/Fisik):</strong> Berkas diparaf oleh Sekretaris Desa dan ditandatangani oleh Kepala Desa Bumirejo.</li>
            <li><strong>Pengambilan / Unduh:</strong> Warga akan menerima pemberitahuan via WhatsApp bahwa surat siap diambil di loket pelayanan Balai Desa Bumirejo tanpa biaya (Gratis).</li>
          </ol>
        </div>
      </div>

      <div class="card-desa" style="background-color: var(--color-primary-subtle); border-color: #C8E6C9;">
        <div class="card-body-desa">
          <h4 style="font-size: 0.95rem; color: var(--color-primary); margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.4rem;">
            <i class="fa-solid fa-shield-halved"></i> Bebas Pungli
          </h4>
          <p style="font-size: 0.8rem; color: var(--color-primary-hover); margin: 0; line-height: 1.5;">
            Seluruh pelayanan administrasi surat-menyurat di Balai Desa Bumirejo tidak dipungut biaya apapun (<strong>Rp 0,- / GRATIS</strong>).
          </p>
        </div>
      </div>
    </div>

  </div>

  <!-- Riwayat / Pelacak Permohonan Surat Terkini -->
  <?php
  $q_lacak = trim($_GET['lacak'] ?? '');
  $is_searching_surat = ($q_lacak !== '');
  if ($is_searching_surat) {
      $filtered_surat = array_values(array_filter($list_surat, function($item) use ($q_lacak) {
          $tiket_item = $item['tiket'] ?? ('#SRT-' . ($item['id'] ?? ''));
          $nik_item   = $item['nik'] ?? '';
          return stripos($tiket_item, $q_lacak) !== false || ($nik_item !== '' && $nik_item === $q_lacak);
      }));
  } else {
      $filtered_surat = array_slice($list_surat, 0, 5);
  }
  ?>
  <div class="card-desa" style="margin-top: 2rem;" id="lacak-surat">
    <div class="card-header-desa" style="flex-wrap: wrap; gap: 0.75rem;">
      <h3 class="card-title-desa">
        <i class="fa-solid fa-magnifying-glass"></i> Lacak Status &amp; Privasi Permohonan Surat
      </h3>
      <span class="badge badge-primary"><?= count($list_surat) ?> Permohonan Tercatat</span>
    </div>
    <div class="card-body-desa" style="border-bottom: 1px solid var(--color-border); background-color: var(--color-bg-body);">
      <form method="GET" action="layanan-surat.php#lacak-surat" style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
        <input type="text" name="lacak" value="<?= htmlspecialchars($q_lacak, ENT_QUOTES, 'UTF-8') ?>" placeholder="Masukkan No. Tiket (misal: SRT-2026-0001) atau 16 digit NIK Anda..." style="flex: 1; min-width: 240px; padding: 0.55rem 0.85rem; border: 1px solid var(--color-border); border-radius: var(--radius-sm); font-size: 0.875rem;">
        <button type="submit" class="btn btn-primary" style="padding: 0.55rem 1.15rem; font-size: 0.875rem;">
          <i class="fa-solid fa-search"></i> Lacak Berkas
        </button>
        <?php if ($is_searching_surat): ?>
          <a href="layanan-surat.php#lacak-surat" class="btn btn-outline" style="padding: 0.55rem 0.9rem; font-size: 0.85rem;">Reset</a>
        <?php endif; ?>
      </form>
      <p style="font-size: 0.775rem; color: var(--color-text-muted); margin: 0.5rem 0 0 0;">
        <i class="fa-solid fa-shield-halved" style="color: var(--color-primary);"></i> Demi privasi warga, nama &amp; NIK disamarkan pada daftar umum. Masukkan No. Tiket atau NIK Anda untuk melihat detail &amp; tombol cetak surat.
      </p>
    </div>
    <div class="card-body-desa" style="padding: 0; overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left;">
        <thead>
          <tr style="background-color: var(--color-bg-muted); border-bottom: 2px solid var(--color-border); color: var(--color-heading);">
            <th style="padding: 0.85rem 1rem;">No. Tiket</th>
            <th style="padding: 0.85rem 1rem;">Pemohon</th>
            <th style="padding: 0.85rem 1rem;">Jenis Surat</th>
            <th style="padding: 0.85rem 1rem;">Tanggal Pengajuan</th>
            <th style="padding: 0.85rem 1rem;">Status</th>
            <th style="padding: 0.85rem 1rem;">Keterangan / Dokumen</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($filtered_surat)): ?>
            <tr>
              <td colspan="6" style="padding: 2rem; text-align: center; color: var(--color-text-muted);">
                <?= $is_searching_surat ? 'Berkas dengan No. Tiket / NIK tersebut tidak ditemukan.' : 'Belum ada permohonan surat warga yang terdata.' ?>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($filtered_surat as $srt): 
              $st = $srt['status'] ?? 'Menunggu Verifikasi';
              $badge_class = 'badge-amber';
              if ($st === 'Selesai' || $st === 'Siap Diambil') $badge_class = 'badge-accent';
              if ($st === 'Diproses') $badge_class = 'badge-primary';
              
              // Samarkan Nama & NIK jika bukan hasil pencarian spesifik
              $raw_nik = $srt['nik'] ?? '';
              $masked_nik = strlen($raw_nik) === 16 ? substr($raw_nik, 0, 6) . '******' . substr($raw_nik, -4) : $raw_nik;
              $raw_nama = trim($srt['nama'] ?? '-');
              $display_nama = $is_searching_surat ? $raw_nama : (mb_substr($raw_nama, 0, 3) . str_repeat('*', max(3, min(8, mb_strlen($raw_nama) - 3))));
            ?>
              <tr style="border-bottom: 1px solid var(--color-border);">
                <td style="padding: 0.85rem 1rem; font-weight: 700; color: var(--color-primary);">
                  <?= htmlspecialchars($srt['tiket'] ?? ('#SRT-' . $srt['id']), ENT_QUOTES, 'UTF-8') ?>
                </td>
                <td style="padding: 0.85rem 1rem;">
                  <strong style="color: var(--color-heading); display: block;"><?= htmlspecialchars($display_nama, ENT_QUOTES, 'UTF-8') ?></strong>
                  <span style="font-size: 0.775rem; color: var(--color-text-muted);">NIK: <?= htmlspecialchars($is_searching_surat ? $raw_nik : $masked_nik, ENT_QUOTES, 'UTF-8') ?></span>
                </td>
                <td style="padding: 0.85rem 1rem;">
                  <span class="badge badge-outline" style="font-size: 0.8rem;"><?= htmlspecialchars($srt['nama_surat'] ?? $srt['jenis_surat'], ENT_QUOTES, 'UTF-8') ?></span>
                </td>
                <td style="padding: 0.85rem 1rem; font-size: 0.8rem; color: var(--color-text-muted);">
                  <?= htmlspecialchars($srt['tanggal'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                </td>
                <td style="padding: 0.85rem 1rem;">
                  <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?></span>
                </td>
                <td style="padding: 0.85rem 1rem; font-size: 0.825rem; color: var(--color-text-main);">
                  <div><?= htmlspecialchars($srt['catatan'] ?: ($st === 'Menunggu Verifikasi' ? 'Sedang menunggu telaah operator' : '-'), ENT_QUOTES, 'UTF-8') ?></div>
                  <?php if ($is_searching_surat): ?>
                    <div style="margin-top: 0.45rem; display: flex; gap: 0.4rem; flex-wrap: wrap;">
                      <a href="cetak-surat.php?id=<?= $srt['id'] ?>&download=1" target="_blank" class="btn btn-primary" style="padding: 0.25rem 0.65rem; font-size: 0.75rem;">
                        <i class="fa-solid fa-download"></i> Download PDF
                      </a>
                      <a href="cetak-surat.php?id=<?= $srt['id'] ?>" target="_blank" class="btn btn-outline" style="padding: 0.25rem 0.6rem; font-size: 0.75rem; color: var(--color-primary);">
                        <i class="fa-solid fa-print"></i> Lihat / Cetak
                      </a>
                    </div>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
