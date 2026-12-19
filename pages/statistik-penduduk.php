<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/statistik-penduduk.php
 * Deskripsi   : Halaman Statistik Agregat Kependudukan Publik (Privasi Terjaga)
 * ==============================================================================
 */

$penduduk_path = __DIR__ . '/../data/penduduk.json';
$penduduk = file_exists($penduduk_path) ? (json_decode(file_get_contents($penduduk_path), true) ?: []) : [];

$total_jiwa = count($penduduk);
$kk_map = [];
$total_l = 0;
$total_p = 0;

$by_dusun = [];
$by_umur = [
    'Balita (0-4 th)'        => 0,
    'Anak (5-14 th)'         => 0,
    'Remaja/Pemuda (15-24)'  => 0,
    'Produktif (25-59 th)'   => 0,
    'Lansia (60+ th)'        => 0,
];
$by_pendidikan = [];
$by_pekerjaan = [];
$by_agama = [];
$by_kawin = [];

foreach ($penduduk as $w) {
    if (!empty($w['no_kk'])) {
        $kk_map[$w['no_kk']] = true;
    }

    $is_male = (stripos($w['jk'] ?? '', 'LAKI') !== false);
    if ($is_male) {
        $total_l++;
    } else {
        $total_p++;
    }

    $dsn = trim($w['dusun'] ?? '') ?: 'Lainnya';
    if (!isset($by_dusun[$dsn])) {
        $by_dusun[$dsn] = ['total' => 0, 'l' => 0, 'p' => 0, 'kk' => []];
    }
    $by_dusun[$dsn]['total']++;
    if ($is_male) {
        $by_dusun[$dsn]['l']++;
    } else {
        $by_dusun[$dsn]['p']++;
    }
    if (!empty($w['no_kk'])) {
        $by_dusun[$dsn]['kk'][$w['no_kk']] = true;
    }

    $umur = (int)preg_replace('/[^0-9]/', '', $w['umur'] ?? '0');
    if ($umur <= 4) {
        $by_umur['Balita (0-4 th)']++;
    } elseif ($umur <= 14) {
        $by_umur['Anak (5-14 th)']++;
    } elseif ($umur <= 24) {
        $by_umur['Remaja/Pemuda (15-24)']++;
    } elseif ($umur <= 59) {
        $by_umur['Produktif (25-59 th)']++;
    } else {
        $by_umur['Lansia (60+ th)']++;
    }

    $pend = trim($w['pendidikan'] ?? '') ?: 'TIDAK DIKETAHUI';
    $by_pendidikan[$pend] = ($by_pendidikan[$pend] ?? 0) + 1;

    $pek = trim($w['pekerjaan'] ?? '') ?: 'LAINNYA';
    $by_pekerjaan[$pek] = ($by_pekerjaan[$pek] ?? 0) + 1;

    $agm = trim($w['agama'] ?? '') ?: 'LAINNYA';
    $by_agama[$agm] = ($by_agama[$agm] ?? 0) + 1;

    $kwn = trim($w['kawin'] ?? '') ?: 'LAINNYA';
    $by_kawin[$kwn] = ($by_kawin[$kwn] ?? 0) + 1;
}

$total_kk = count($kk_map);
uasort($by_dusun, fn($a, $b) => $b['total'] <=> $a['total']);
arsort($by_pendidikan);
arsort($by_pekerjaan);
arsort($by_agama);
arsort($by_kawin);

$top_pekerjaan = array_slice($by_pekerjaan, 0, 10, true);
$pct = function($val) use ($total_jiwa) {
    return $total_jiwa > 0 ? round(($val / $total_jiwa) * 100, 1) : 0;
};
?>

<section class="page-banner" style="background: linear-gradient(135deg, #0D281E 0%, #115E3C 100%); color: #fff; padding: 2.5rem 0; margin-bottom: 2rem; border-radius: var(--radius-md);">
  <div style="padding: 0 1.5rem;">
    <span class="badge badge-accent" style="margin-bottom: 0.75rem;">
      <i class="fa-solid fa-chart-pie"></i> Data Agregat Kependudukan
    </span>
    <h1 style="font-size: 1.85rem; margin: 0 0 0.5rem 0; color: #fff;">
      Statistik &amp; Demografi Penduduk Desa <?= htmlspecialchars($desa_config['nama_desa'] ?? 'Bumirejo') ?>
    </h1>
    <p style="margin: 0; color: rgba(255,255,255,0.85); max-width: 720px; font-size: 0.95rem;">
      Ringkasan data kependudukan berdasarkan kelompok wilayah dusun, jenis kelamin, rentang usia, pendidikan, pekerjaan, agama, dan status perkawinan. Sesuai prinsip perlindungan data pribadi, informasi NIK dan No. KK tidak ditampilkan secara publik.
    </p>
  </div>
</section>

<!-- Ringkasan KPI -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
  <div class="card-desa" style="padding: 1.25rem; border-left: 4px solid var(--color-primary);">
    <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 600;">Total Penduduk</div>
    <div style="font-size: 1.85rem; font-weight: 800; color: var(--color-heading); margin-top: 0.25rem;">
      <?= number_format($total_jiwa, 0, ',', '.') ?> <span style="font-size: 0.9rem; font-weight: 600;">Jiwa</span>
    </div>
  </div>
  <div class="card-desa" style="padding: 1.25rem; border-left: 4px solid #0284C7;">
    <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 600;">Jumlah Kepala Keluarga</div>
    <div style="font-size: 1.85rem; font-weight: 800; color: var(--color-heading); margin-top: 0.25rem;">
      <?= number_format($total_kk, 0, ',', '.') ?> <span style="font-size: 0.9rem; font-weight: 600;">KK</span>
    </div>
  </div>
  <div class="card-desa" style="padding: 1.25rem; border-left: 4px solid #16A34A;">
    <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 600;">Laki-Laki (L)</div>
    <div style="font-size: 1.85rem; font-weight: 800; color: var(--color-heading); margin-top: 0.25rem;">
      <?= number_format($total_l, 0, ',', '.') ?> <span style="font-size: 0.85rem; color: var(--color-text-muted);">(<?= $pct($total_l) ?>%)</span>
    </div>
  </div>
  <div class="card-desa" style="padding: 1.25rem; border-left: 4px solid #D97706;">
    <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 600;">Perempuan (P)</div>
    <div style="font-size: 1.85rem; font-weight: 800; color: var(--color-heading); margin-top: 0.25rem;">
      <?= number_format($total_p, 0, ',', '.') ?> <span style="font-size: 0.85rem; color: var(--color-text-muted);">(<?= $pct($total_p) ?>%)</span>
    </div>
  </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
  <!-- Sebaran per Dusun -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-map-location-dot"></i> Sebaran Penduduk per Dusun</h2>
    </div>
    <div class="card-body-desa" style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem;">
        <thead>
          <tr style="border-bottom: 2px solid var(--color-border); color: var(--color-heading); text-align: left;">
            <th style="padding: 0.5rem;">Dusun</th>
            <th style="padding: 0.5rem; text-align: right;">KK</th>
            <th style="padding: 0.5rem; text-align: right;">L</th>
            <th style="padding: 0.5rem; text-align: right;">P</th>
            <th style="padding: 0.5rem; text-align: right;">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($by_dusun as $nama_dsn => $stat): ?>
            <tr style="border-bottom: 1px solid var(--color-border);">
              <td style="padding: 0.55rem 0.5rem; font-weight: 600;"><?= htmlspecialchars($nama_dsn) ?></td>
              <td style="padding: 0.55rem 0.5rem; text-align: right;"><?= number_format(count($stat['kk']), 0, ',', '.') ?></td>
              <td style="padding: 0.55rem 0.5rem; text-align: right;"><?= number_format($stat['l'], 0, ',', '.') ?></td>
              <td style="padding: 0.55rem 0.5rem; text-align: right;"><?= number_format($stat['p'], 0, ',', '.') ?></td>
              <td style="padding: 0.55rem 0.5rem; text-align: right; font-weight: 700; color: var(--color-primary);">
                <?= number_format($stat['total'], 0, ',', '.') ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Kelompok Usia -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-users"></i> Komposisi Kelompok Usia</h2>
    </div>
    <div class="card-body-desa">
      <?php foreach ($by_umur as $label => $cnt): $p = $pct($cnt); ?>
        <div style="margin-bottom: 0.9rem;">
          <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.25rem;">
            <span style="font-weight: 600;"><?= htmlspecialchars($label) ?></span>
            <span><strong><?= number_format($cnt, 0, ',', '.') ?></strong> jiwa (<?= $p ?>%)</span>
          </div>
          <div style="background: #E2E8F0; border-radius: 999px; height: 9px; overflow: hidden;">
            <div style="background: var(--color-primary); width: <?= min(100, $p) ?>%; height: 100%;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Pendidikan -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-graduation-cap"></i> Tingkat Pendidikan (Dalam KK)</h2>
    </div>
    <div class="card-body-desa">
      <?php foreach ($by_pendidikan as $label => $cnt): $p = $pct($cnt); ?>
        <div style="margin-bottom: 0.75rem;">
          <div style="display: flex; justify-content: space-between; font-size: 0.825rem; margin-bottom: 0.2rem;">
            <span style="font-weight: 600;"><?= htmlspecialchars($label) ?></span>
            <span><strong><?= number_format($cnt, 0, ',', '.') ?></strong> (<?= $p ?>%)</span>
          </div>
          <div style="background: #E2E8F0; border-radius: 999px; height: 7px; overflow: hidden;">
            <div style="background: #0284C7; width: <?= min(100, $p) ?>%; height: 100%;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Pekerjaan Top 10 -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-briefcase"></i> 10 Pekerjaan Utama Warga</h2>
    </div>
    <div class="card-body-desa">
      <?php foreach ($top_pekerjaan as $label => $cnt): $p = $pct($cnt); ?>
        <div style="margin-bottom: 0.75rem;">
          <div style="display: flex; justify-content: space-between; font-size: 0.825rem; margin-bottom: 0.2rem;">
            <span style="font-weight: 600;"><?= htmlspecialchars($label) ?></span>
            <span><strong><?= number_format($cnt, 0, ',', '.') ?></strong> (<?= $p ?>%)</span>
          </div>
          <div style="background: #E2E8F0; border-radius: 999px; height: 7px; overflow: hidden;">
            <div style="background: #D97706; width: <?= min(100, $p) ?>%; height: 100%;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Agama -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-hands-praying"></i> Komposisi Agama</h2>
    </div>
    <div class="card-body-desa">
      <?php foreach ($by_agama as $label => $cnt): $p = $pct($cnt); ?>
        <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--color-border); font-size: 0.85rem;">
          <span style="font-weight: 600;"><?= htmlspecialchars($label) ?></span>
          <span><strong><?= number_format($cnt, 0, ',', '.') ?></strong> jiwa (<?= $p ?>%)</span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Status Perkawinan -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-ring"></i> Status Perkawinan</h2>
    </div>
    <div class="card-body-desa">
      <?php foreach ($by_kawin as $label => $cnt): $p = $pct($cnt); ?>
        <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--color-border); font-size: 0.85rem;">
          <span style="font-weight: 600;"><?= htmlspecialchars($label) ?></span>
          <span><strong><?= number_format($cnt, 0, ',', '.') ?></strong> jiwa (<?= $p ?>%)</span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
