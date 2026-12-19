<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : verifikasi-surat.php
 * Deskripsi   : Halaman Verifikasi Keaslian Dokumen & Surat Desa via QR Code
 * ==============================================================================
 */

defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/data/db.php';

$tipe  = $_GET['tipe'] ?? 'surat';
$id    = (int)($_GET['id'] ?? 0);
$tiket = trim($_GET['tiket'] ?? '');

$cfg = function_exists('get_desa_config') ? get_desa_config() : ($desa_db['pengaturan'] ?? [
    'nama_desa' => 'Bumirejo',
    'nama_kecamatan' => 'Mungkid',
    'nama_kabupaten' => 'Magelang',
    'kades_nama' => 'MUHAMMAD NUR'
]);
$desa = $cfg;
$found = null;

if ($tipe === 'dokumen') {
    $sub = $_GET['sub'] ?? 'rkpdes';
    foreach (($desa_db[$sub] ?? []) as $item) {
        if ((int)$item['id'] === $id) {
            $found = [
                'judul'   => $item['nama'] ?? 'Dokumen Publik Desa',
                'nomor'   => $sub === 'lppd' ? '140 / 02 / LPPD / 2026' : '04 / 140 / XII / 2025',
                'pemohon' => 'Pemerintah Desa ' . ($cfg['nama_desa'] ?? 'Bumirejo'),
                'tanggal' => $item['tanggal'] ?? ($item['tahun'] ?? date('Y')),
                'status'  => $item['status'] ?? 'Resmi / Disahkan'
            ];
            break;
        }
    }
} else {
    foreach (($desa_db['permohonan_surat'] ?? []) as $s) {
        if (($id > 0 && (int)$s['id'] === $id) || ($tiket !== '' && strcasecmp($s['tiket'] ?? '', $tiket) === 0)) {
            $urut = str_pad((string)$s['id'], 2, '0', STR_PAD_LEFT);
            $found = [
                'judul'   => $s['nama_surat'] ?? ($s['jenis_surat'] ?? 'Surat Keterangan Desa'),
                'nomor'   => $s['nomor_surat'] ?? ('B / 140 / ' . $urut . ' / 12 / ' . date('Y')),
                'pemohon' => $s['nama'] ?? '-',
                'tanggal' => $s['tanggal_surat'] ?? ($s['tanggal'] ?? '-'),
                'status'  => $s['status'] ?? 'Menunggu Verifikasi'
            ];
            break;
        }
    }
}

$title = 'Verifikasi Keaslian Dokumen';
$theme_url = 'assets';
include __DIR__ . '/layouts/header.php';
?>

<section style="max-width: 720px; margin: 2rem auto;">
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa">
        <i class="fa-solid fa-shield-halved"></i> Verifikasi Keaslian Dokumen Desa
      </h2>
    </div>
    <div class="card-body-desa">
      <?php if ($found): ?>
        <div style="background-color: #DCFCE7; border: 1px solid #86EFAC; color: #166534; padding: 1rem 1.25rem; border-radius: var(--radius-sm); display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
          <i class="fa-solid fa-circle-check" style="font-size: 1.75rem;"></i>
          <div>
            <strong style="display: block; font-size: 1rem;">DOKUMEN TERDAFTAR &amp; TERVERIFIKASI</strong>
            <span style="font-size: 0.85rem;">Dokumen ini tercatat resmi pada sistem administrasi Pemerintah Desa <?= htmlspecialchars($cfg['nama_desa']) ?>.</span>
          </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 0.925rem;">
          <tr style="border-bottom: 1px solid var(--color-border);">
            <td style="padding: 0.75rem 0; width: 170px; color: var(--color-text-muted);">Jenis Dokumen</td>
            <td style="padding: 0.75rem 0; font-weight: 700; color: var(--color-heading);"><?= htmlspecialchars($found['judul']) ?></td>
          </tr>
          <tr style="border-bottom: 1px solid var(--color-border);">
            <td style="padding: 0.75rem 0; color: var(--color-text-muted);">Nomor Register</td>
            <td style="padding: 0.75rem 0; font-weight: 700;"><?= htmlspecialchars($found['nomor']) ?></td>
          </tr>
          <tr style="border-bottom: 1px solid var(--color-border);">
            <td style="padding: 0.75rem 0; color: var(--color-text-muted);">Atas Nama / Instansi</td>
            <td style="padding: 0.75rem 0; font-weight: 600;"><?= htmlspecialchars($found['pemohon']) ?></td>
          </tr>
          <tr style="border-bottom: 1px solid var(--color-border);">
            <td style="padding: 0.75rem 0; color: var(--color-text-muted);">Tanggal Tercatat</td>
            <td style="padding: 0.75rem 0;"><?= htmlspecialchars($found['tanggal']) ?></td>
          </tr>
          <tr>
            <td style="padding: 0.75rem 0; color: var(--color-text-muted);">Status Dokumen</td>
            <td style="padding: 0.75rem 0;"><span class="badge badge-accent"><?= htmlspecialchars($found['status']) ?></span></td>
          </tr>
        </table>
      <?php else: ?>
        <div style="background-color: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B; padding: 1rem 1.25rem; border-radius: var(--radius-sm); display: flex; align-items: center; gap: 0.75rem;">
          <i class="fa-solid fa-triangle-exclamation" style="font-size: 1.75rem;"></i>
          <div>
            <strong style="display: block; font-size: 1rem;">DATA DOKUMEN TIDAK DITEMUKAN</strong>
            <span style="font-size: 0.85rem;">Nomor dokumen atau kode QR tidak terdaftar dalam basis data Pemerintah Desa <?= htmlspecialchars($cfg['nama_desa']) ?>.</span>
          </div>
        </div>
      <?php endif; ?>

      <div style="margin-top: 1.5rem; text-align: center;">
        <a href="index.php" class="btn btn-outline"><i class="fa-solid fa-house"></i> Kembali ke Beranda</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>
