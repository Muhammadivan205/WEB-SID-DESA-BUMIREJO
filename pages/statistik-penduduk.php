<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : pages/statistik-penduduk.php
 * Deskripsi   : Halaman Statistik Agregat Kependudukan Publik + Grafik Interaktif
 * ==============================================================================
 */

$penduduk_path = __DIR__ . '/../data/penduduk.json';
$penduduk = file_exists($penduduk_path) ? (json_decode(file_get_contents($penduduk_path), true) ?: []) : [];

$total_jiwa = count($penduduk);
$kk_map = [];
$total_l = 0;
$total_p = 0;

$by_dusun = [];
// Urutan dari atas ke bawah untuk piramida penduduk
$by_umur_lp = [
    'Lansia (60+ th)'       => ['l' => 0, 'p' => 0],
    'Produktif (25-59 th)'  => ['l' => 0, 'p' => 0],
    'Remaja/Pemuda (15-24)' => ['l' => 0, 'p' => 0],
    'Anak (5-14 th)'        => ['l' => 0, 'p' => 0],
    'Balita (0-4 th)'       => ['l' => 0, 'p' => 0],
];
$by_pendidikan = [];
$by_pekerjaan = [];
$by_agama = [];
$by_kawin = [];

foreach ($penduduk as $w) {
    if (!empty($w['no_kk'])) {
        $kk_map[$w['no_kk']] = true;
    }

    $jk_raw = strtoupper(trim($w['jk'] ?? ''));
    $is_male = (strpos($jk_raw, 'LAKI') !== false || $jk_raw === 'L');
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
        $bucket = 'Balita (0-4 th)';
    } elseif ($umur <= 14) {
        $bucket = 'Anak (5-14 th)';
    } elseif ($umur <= 24) {
        $bucket = 'Remaja/Pemuda (15-24)';
    } elseif ($umur <= 59) {
        $bucket = 'Produktif (25-59 th)';
    } else {
        $bucket = 'Lansia (60+ th)';
    }
    $by_umur_lp[$bucket][$is_male ? 'l' : 'p']++;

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
$pct = function ($val) use ($total_jiwa) {
    return $total_jiwa > 0 ? round(($val / $total_jiwa) * 100, 1) : 0;
};
$rasio_jk = $total_p > 0 ? round(($total_l / $total_p) * 100, 1) : 0;

$palette_agama = ['#115E3C', '#0284C7', '#D97706', '#7C3AED', '#E11D48', '#0D9488', '#64748B'];
$palette_kawin = ['#0284C7', '#115E3C', '#D97706', '#64748B', '#E11D48', '#0D9488'];

$dusun_horizontal = count($by_dusun) > 10;
$dusun_chart_h = $dusun_horizontal ? max(320, count($by_dusun) * 34) : 300;
$pend_chart_h  = max(250, count($by_pendidikan) * 34);
$pek_chart_h   = max(280, count($top_pekerjaan) * 34);

$chart_payload = [
    'total' => $total_jiwa,
    'gender' => [
        'labels' => ['Laki-Laki', 'Perempuan'],
        'values' => [$total_l, $total_p],
    ],
    'dusun' => [
        'labels'     => array_keys($by_dusun),
        'l'          => array_column($by_dusun, 'l'),
        'p'          => array_column($by_dusun, 'p'),
        'kk'         => array_map(fn($d) => count($d['kk']), array_values($by_dusun)),
        'horizontal' => $dusun_horizontal,
    ],
    'umur' => [
        'labels' => array_keys($by_umur_lp),
        'l'      => array_column($by_umur_lp, 'l'),
        'p'      => array_column($by_umur_lp, 'p'),
    ],
    'pendidikan' => [
        'labels' => array_keys($by_pendidikan),
        'values' => array_values($by_pendidikan),
    ],
    'pekerjaan' => [
        'labels' => array_keys($top_pekerjaan),
        'values' => array_values($top_pekerjaan),
    ],
    'agama' => [
        'labels' => array_keys($by_agama),
        'values' => array_values($by_agama),
        'colors' => array_slice(array_merge($palette_agama, $palette_agama), 0, count($by_agama)),
    ],
    'kawin' => [
        'labels' => array_keys($by_kawin),
        'values' => array_values($by_kawin),
        'colors' => array_slice(array_merge($palette_kawin, $palette_kawin), 0, count($by_kawin)),
    ],
];
?>

<style>
  .stat-kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 1rem;
    margin-bottom: 1.75rem;
  }
  .stat-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
  }
  .stat-card-full {
    grid-column: 1 / -1;
  }
  .chart-wrap {
    position: relative;
    width: 100%;
  }
  .chart-doughnut-box {
    position: relative;
    width: 100%;
    max-width: 260px;
    height: 230px;
    margin: 0 auto 1rem auto;
  }
  .stat-legend-list {
    list-style: none;
    margin: 0;
    padding: 0;
    font-size: 0.84rem;
  }
  .stat-legend-list li {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.45rem 0;
    border-bottom: 1px solid var(--color-border);
  }
  .stat-legend-list li:last-child {
    border-bottom: none;
  }
  .stat-legend-label {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    font-weight: 600;
    color: var(--color-heading);
    min-width: 0;
  }
  .stat-dot {
    width: 10px;
    height: 10px;
    border-radius: 999px;
    flex-shrink: 0;
  }
  .stat-table-wrap {
    overflow-x: auto;
    margin-top: 1.25rem;
    border-top: 1px solid var(--color-border);
    padding-top: 1rem;
  }
  .stat-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.84rem;
  }
  .stat-table th,
  .stat-table td {
    padding: 0.55rem 0.6rem;
    border-bottom: 1px solid var(--color-border);
  }
  .stat-table thead th {
    border-bottom: 2px solid var(--color-border);
    color: var(--color-heading);
    font-weight: 700;
  }
  .stat-table tbody tr:hover {
    background: rgba(17, 94, 60, 0.04);
  }
  .chart-subtitle {
    font-size: 0.8rem;
    color: var(--color-text-muted);
    margin: -0.35rem 0 1rem 0;
  }
  .stat-empty-box {
    text-align: center;
    padding: 2.5rem 1.25rem;
    color: var(--color-text-muted);
    font-size: 0.92rem;
  }
  .stat-toggle-btn {
    border: 1px solid var(--color-border);
    background: #fff;
    color: var(--color-heading);
    font-size: 0.78rem;
    font-weight: 600;
    padding: 0.35rem 0.75rem;
    border-radius: 6px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
  }
  .stat-toggle-btn:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
  }
  .stat-card-header-flex {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }
  @media (max-width: 900px) {
    .stat-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<section class="page-banner" style="background: linear-gradient(135deg, #0D281E 0%, #115E3C 100%); color: #fff; padding: 2.5rem 0; margin-bottom: 2rem; border-radius: var(--radius-md);">
  <div style="padding: 0 1.5rem;">
    <span class="badge badge-accent" style="margin-bottom: 0.75rem;">
      <i class="fa-solid fa-chart-pie"></i> Data Agregat Kependudukan
    </span>
    <h1 style="font-size: 1.85rem; margin: 0 0 0.5rem 0; color: #fff;">
      Statistik &amp; Demografi Penduduk Desa <?= htmlspecialchars($desa_config['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8') ?>
    </h1>
    <p style="margin: 0; color: rgba(255,255,255,0.85); max-width: 720px; font-size: 0.95rem;">
      Visualisasi ringkas kependudukan berdasarkan dusun, jenis kelamin, piramida usia, pendidikan, pekerjaan, agama, dan status perkawinan. Sesuai perlindungan data pribadi, NIK dan No. KK tidak ditampilkan secara publik.
    </p>
  </div>
</section>

<?php if ($total_jiwa === 0): ?>
  <div class="card-desa stat-empty-box">
    <i class="fa-solid fa-database" style="font-size: 2rem; margin-bottom: 0.75rem; opacity: 0.5;"></i>
    <div>Data kependudukan belum tersedia atau file <code>data/penduduk.json</code> masih kosong.</div>
  </div>
<?php else: ?>

<!-- Ringkasan KPI -->
<div class="stat-kpi-grid">
  <div class="card-desa" style="padding: 1.25rem; border-left: 4px solid var(--color-primary);">
    <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 600;">Total Penduduk</div>
    <div style="font-size: 1.85rem; font-weight: 800; color: var(--color-heading); margin-top: 0.25rem;">
      <?= number_format($total_jiwa, 0, ',', '.') ?> <span style="font-size: 0.9rem; font-weight: 600;">Jiwa</span>
    </div>
    <div style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
      Tersebar di <?= count($by_dusun) ?> wilayah dusun
    </div>
  </div>
  <div class="card-desa" style="padding: 1.25rem; border-left: 4px solid #0284C7;">
    <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 600;">Jumlah Kepala Keluarga</div>
    <div style="font-size: 1.85rem; font-weight: 800; color: var(--color-heading); margin-top: 0.25rem;">
      <?= number_format($total_kk, 0, ',', '.') ?> <span style="font-size: 0.9rem; font-weight: 600;">KK</span>
    </div>
    <div style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
      Rata-rata <?= $total_kk > 0 ? number_format($total_jiwa / $total_kk, 1, ',', '.') : '0' ?> jiwa/KK
    </div>
  </div>
  <div class="card-desa" style="padding: 1.25rem; border-left: 4px solid #16A34A;">
    <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 600;">Laki-Laki (L)</div>
    <div style="font-size: 1.85rem; font-weight: 800; color: var(--color-heading); margin-top: 0.25rem;">
      <?= number_format($total_l, 0, ',', '.') ?> <span style="font-size: 0.85rem; color: var(--color-text-muted);">(<?= number_format($pct($total_l), 1, ',', '.') ?>%)</span>
    </div>
    <div style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
      Rasio sex: <?= number_format($rasio_jk, 1, ',', '.') ?> L per 100 P
    </div>
  </div>
  <div class="card-desa" style="padding: 1.25rem; border-left: 4px solid #D97706;">
    <div style="font-size: 0.8rem; color: var(--color-text-muted); font-weight: 600;">Perempuan (P)</div>
    <div style="font-size: 1.85rem; font-weight: 800; color: var(--color-heading); margin-top: 0.25rem;">
      <?= number_format($total_p, 0, ',', '.') ?> <span style="font-size: 0.85rem; color: var(--color-text-muted);">(<?= number_format($pct($total_p), 1, ',', '.') ?>%)</span>
    </div>
    <div style="font-size: 0.76rem; color: var(--color-text-muted); margin-top: 0.2rem;">
      Selisih <?= number_format(abs($total_l - $total_p), 0, ',', '.') ?> jiwa
    </div>
  </div>
</div>

<div class="stat-grid">
  <!-- 1. Sebaran Penduduk per Dusun (Full Width Stacked Bar + Toggle Tabel) -->
  <div class="card-desa stat-card-full">
    <div class="card-header-desa stat-card-header-flex">
      <h2 class="card-title-desa" style="margin: 0;">
        <i class="fa-solid fa-map-location-dot"></i> Sebaran Penduduk per Dusun
      </h2>
      <button type="button" class="stat-toggle-btn" id="toggleDusunTable" aria-expanded="true" aria-controls="dusunTableWrap">
        <i class="fa-solid fa-table"></i> <span>Sembunyikan Tabel</span>
      </button>
    </div>
    <div class="card-body-desa">
      <p class="chart-subtitle">Perbandingan jumlah penduduk Laki-Laki dan Perempuan di setiap dusun (diurutkan dari populasi terbesar).</p>
      <div class="chart-wrap" style="height: <?= $dusun_chart_h ?>px;">
        <canvas id="chartDusun" aria-label="Grafik sebaran penduduk per dusun" role="img"></canvas>
      </div>
      <div class="stat-table-wrap" id="dusunTableWrap">
        <table class="stat-table">
          <thead>
            <tr>
              <th style="text-align: left;">Dusun</th>
              <th style="text-align: right;">KK</th>
              <th style="text-align: right;">L</th>
              <th style="text-align: right;">P</th>
              <th style="text-align: right;">Total</th>
              <th style="text-align: right;">%</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($by_dusun as $nama_dsn => $stat): ?>
              <tr>
                <td style="font-weight: 600;"><?= htmlspecialchars($nama_dsn, ENT_QUOTES, 'UTF-8') ?></td>
                <td style="text-align: right;"><?= number_format(count($stat['kk']), 0, ',', '.') ?></td>
                <td style="text-align: right;"><?= number_format($stat['l'], 0, ',', '.') ?></td>
                <td style="text-align: right;"><?= number_format($stat['p'], 0, ',', '.') ?></td>
                <td style="text-align: right; font-weight: 700; color: var(--color-primary);">
                  <?= number_format($stat['total'], 0, ',', '.') ?>
                </td>
                <td style="text-align: right; color: var(--color-text-muted);"><?= number_format($pct($stat['total']), 1, ',', '.') ?>%</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- 2. Piramida Penduduk (Kelompok Usia L/P) -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-users"></i> Piramida Kelompok Usia</h2>
    </div>
    <div class="card-body-desa">
      <p class="chart-subtitle">Distribusi usia berdasarkan jenis kelamin (kiri: Laki-Laki, kanan: Perempuan).</p>
      <div class="chart-wrap" style="height: 290px;">
        <canvas id="chartUmur" aria-label="Grafik piramida kelompok usia penduduk" role="img"></canvas>
      </div>
    </div>
  </div>

  <!-- 3. Rasio Jenis Kelamin (Doughnut) -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-venus-mars"></i> Proporsi Jenis Kelamin</h2>
    </div>
    <div class="card-body-desa">
      <p class="chart-subtitle">Perbandingan komposisi penduduk Laki-Laki dan Perempuan.</p>
      <div class="chart-doughnut-box">
        <canvas id="chartGender" aria-label="Grafik proporsi jenis kelamin" role="img"></canvas>
      </div>
      <ul class="stat-legend-list">
        <li>
          <span class="stat-legend-label"><span class="stat-dot" style="background: #115E3C;"></span>Laki-Laki</span>
          <span><strong><?= number_format($total_l, 0, ',', '.') ?></strong> jiwa (<?= number_format($pct($total_l), 1, ',', '.') ?>%)</span>
        </li>
        <li>
          <span class="stat-legend-label"><span class="stat-dot" style="background: #D97706;"></span>Perempuan</span>
          <span><strong><?= number_format($total_p, 0, ',', '.') ?></strong> jiwa (<?= number_format($pct($total_p), 1, ',', '.') ?>%)</span>
        </li>
      </ul>
    </div>
  </div>

  <!-- 4. Tingkat Pendidikan (Horizontal Bar) -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-graduation-cap"></i> Tingkat Pendidikan (Dalam KK)</h2>
    </div>
    <div class="card-body-desa">
      <p class="chart-subtitle">Jumlah dan persentase warga menurut jenjang pendidikan tercatat.</p>
      <div class="chart-wrap" style="height: <?= $pend_chart_h ?>px;">
        <canvas id="chartPendidikan" aria-label="Grafik tingkat pendidikan penduduk" role="img"></canvas>
      </div>
    </div>
  </div>

  <!-- 5. 10 Pekerjaan Utama Warga (Horizontal Bar) -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-briefcase"></i> 10 Pekerjaan Utama Warga</h2>
    </div>
    <div class="card-body-desa">
      <p class="chart-subtitle">Sepuluh jenis mata pencaharian dengan jumlah penduduk terbanyak.</p>
      <div class="chart-wrap" style="height: <?= $pek_chart_h ?>px;">
        <canvas id="chartPekerjaan" aria-label="Grafik 10 pekerjaan utama warga" role="img"></canvas>
      </div>
    </div>
  </div>

  <!-- 6. Komposisi Agama (Doughnut + Legenda Lengkap) -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-hands-praying"></i> Komposisi Agama</h2>
    </div>
    <div class="card-body-desa">
      <p class="chart-subtitle">Distribusi pemeluk agama terdaftar di Desa Bumirejo.</p>
      <div class="chart-doughnut-box">
        <canvas id="chartAgama" aria-label="Grafik komposisi agama penduduk" role="img"></canvas>
      </div>
      <ul class="stat-legend-list">
        <?php $i = 0; foreach ($by_agama as $label => $cnt): $color = $chart_payload['agama']['colors'][$i++] ?? '#64748B'; ?>
          <li>
            <span class="stat-legend-label"><span class="stat-dot" style="background: <?= $color ?>;"></span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
            <span><strong><?= number_format($cnt, 0, ',', '.') ?></strong> jiwa (<?= number_format($pct($cnt), 1, ',', '.') ?>%)</span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <!-- 7. Status Perkawinan (Doughnut + Legenda Lengkap) -->
  <div class="card-desa">
    <div class="card-header-desa">
      <h2 class="card-title-desa"><i class="fa-solid fa-ring"></i> Status Perkawinan</h2>
    </div>
    <div class="card-body-desa">
      <p class="chart-subtitle">Proporsi penduduk menurut status pernikahan dalam KK.</p>
      <div class="chart-doughnut-box">
        <canvas id="chartKawin" aria-label="Grafik status perkawinan penduduk" role="img"></canvas>
      </div>
      <ul class="stat-legend-list">
        <?php $i = 0; foreach ($by_kawin as $label => $cnt): $color = $chart_payload['kawin']['colors'][$i++] ?? '#64748B'; ?>
          <li>
            <span class="stat-legend-label"><span class="stat-dot" style="background: <?= $color ?>;"></span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
            <span><strong><?= number_format($cnt, 0, ',', '.') ?></strong> jiwa (<?= number_format($pct($cnt), 1, ',', '.') ?>%)</span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>

<script id="statPayload" type="application/json"><?= json_encode($chart_payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
  const toggleBtn = document.getElementById('toggleDusunTable');
  const tableWrap = document.getElementById('dusunTableWrap');
  if (toggleBtn && tableWrap) {
    toggleBtn.addEventListener('click', function () {
      const hidden = tableWrap.style.display === 'none';
      tableWrap.style.display = hidden ? '' : 'none';
      this.setAttribute('aria-expanded', hidden ? 'true' : 'false');
      this.querySelector('span').textContent = hidden ? 'Sembunyikan Tabel' : 'Tampilkan Tabel';
    });
  }

  if (typeof Chart === 'undefined') {
    document.querySelectorAll('.chart-wrap, .chart-doughnut-box').forEach((box) => {
      box.innerHTML = '<div class="stat-empty-box" style="padding:1.5rem 0.5rem;">Grafik membutuhkan koneksi internet untuk memuat Chart.js. Data tabel tetap tersedia.</div>';
    });
    return;
  }

  const data = JSON.parse(document.getElementById('statPayload').textContent || '{}');
  const totalJiwa = Number(data.total || 0);
  const fmtNum = (n) => Number(n || 0).toLocaleString('id-ID');
  const fmtPct = (n) => totalJiwa > 0 ? ((Number(n || 0) / totalJiwa) * 100).toFixed(1).replace('.', ',') + '%' : '0,0%';

  Chart.defaults.font.family = '"Plus Jakarta Sans", system-ui, -apple-system, sans-serif';
  Chart.defaults.color = '#475569';

  // Plugin label nilai di ujung batang horizontal (tanpa CDN tambahan)
  const barValuePlugin = {
    id: 'barValuePlugin',
    afterDatasetsDraw(chart) {
      if (chart.config.options?.plugins?.barValue?.enabled !== true) return;
      const { ctx } = chart;
      const meta = chart.getDatasetMeta(0);
      ctx.save();
      ctx.font = '600 11px "Plus Jakarta Sans", system-ui, sans-serif';
      ctx.fillStyle = '#334155';
      ctx.textAlign = 'left';
      ctx.textBaseline = 'middle';
      meta.data.forEach((bar, i) => {
        const val = chart.data.datasets[0].data[i];
        ctx.fillText(fmtNum(val) + ' (' + fmtPct(val) + ')', bar.x + 6, bar.y);
      });
      ctx.restore();
    }
  };

  // 1. Stacked Bar: Sebaran Penduduk per Dusun
  const isDusunHoriz = !!data.dusun.horizontal;
  new Chart(document.getElementById('chartDusun'), {
    type: 'bar',
    data: {
      labels: data.dusun.labels,
      datasets: [
        {
          label: 'Laki-Laki',
          data: data.dusun.l,
          backgroundColor: '#115E3C',
          borderRadius: 4,
          maxBarThickness: 38
        },
        {
          label: 'Perempuan',
          data: data.dusun.p,
          backgroundColor: '#D97706',
          borderRadius: 4,
          maxBarThickness: 38
        }
      ]
    },
    options: {
      indexAxis: isDusunHoriz ? 'y' : 'x',
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { position: 'top', align: 'end' },
        tooltip: {
          callbacks: {
            label: (ctx) => ctx.dataset.label + ': ' + fmtNum(ctx.raw) + ' jiwa',
            afterBody: (items) => {
              if (!items.length) return '';
              const idx = items[0].dataIndex;
              const jml = (data.dusun.l[idx] || 0) + (data.dusun.p[idx] || 0);
              const kk = data.dusun.kk[idx] || 0;
              return '\nTotal: ' + fmtNum(jml) + ' jiwa (' + fmtPct(jml) + ')\nJumlah KK: ' + fmtNum(kk) + ' KK';
            }
          }
        }
      },
      scales: {
        x: {
          stacked: true,
          grid: { display: isDusunHoriz, color: '#E2E8F0' },
          ticks: {
            precision: 0,
            callback: (v) => isDusunHoriz ? fmtNum(v) : v
          }
        },
        y: {
          stacked: true,
          grid: { display: !isDusunHoriz, color: '#E2E8F0' },
          ticks: {
            precision: 0,
            callback: (v) => isDusunHoriz ? v : fmtNum(v)
          }
        }
      }
    }
  });

  // 2. Piramida Penduduk (Diverging Horizontal Bar)
  const maxAge = Math.max(...data.umur.l, ...data.umur.p, 1);
  const ageBound = Math.ceil(maxAge * 1.15);
  new Chart(document.getElementById('chartUmur'), {
    type: 'bar',
    data: {
      labels: data.umur.labels,
      datasets: [
        {
          label: 'Laki-Laki',
          data: data.umur.l.map((v) => -v),
          backgroundColor: '#115E3C',
          borderRadius: 4,
          maxBarThickness: 28
        },
        {
          label: 'Perempuan',
          data: data.umur.p,
          backgroundColor: '#D97706',
          borderRadius: 4,
          maxBarThickness: 28
        }
      ]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { position: 'top' },
        tooltip: {
          callbacks: {
            label: (ctx) => {
              const absVal = Math.abs(ctx.raw || 0);
              return ctx.dataset.label + ': ' + fmtNum(absVal) + ' jiwa (' + fmtPct(absVal) + ')';
            },
            afterBody: (items) => {
              if (!items.length) return '';
              const idx = items[0].dataIndex;
              const sum = (data.umur.l[idx] || 0) + (data.umur.p[idx] || 0);
              return '\nTotal Kelompok: ' + fmtNum(sum) + ' jiwa (' + fmtPct(sum) + ')';
            }
          }
        }
      },
      scales: {
        x: {
          stacked: true,
          min: -ageBound,
          max: ageBound,
          grid: { color: '#E2E8F0' },
          ticks: {
            callback: (val) => fmtNum(Math.abs(val))
          }
        },
        y: {
          stacked: true,
          grid: { display: false }
        }
      }
    }
  });

  // Helper Doughnut Chart
  const renderDoughnut = (canvasId, labels, values, colors) => {
    new Chart(document.getElementById(canvasId), {
      type: 'doughnut',
      data: {
        labels,
        datasets: [{
          data: values,
          backgroundColor: colors,
          borderWidth: 2,
          borderColor: '#FFFFFF',
          hoverOffset: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: (ctx) => ' ' + ctx.label + ': ' + fmtNum(ctx.raw) + ' jiwa (' + fmtPct(ctx.raw) + ')'
            }
          }
        }
      }
    });
  };

  // 3. Gender, 6. Agama, 7. Status Perkawinan
  renderDoughnut('chartGender', data.gender.labels, data.gender.values, ['#115E3C', '#D97706']);
  renderDoughnut('chartAgama', data.agama.labels, data.agama.values, data.agama.colors);
  renderDoughnut('chartKawin', data.kawin.labels, data.kawin.values, data.kawin.colors);

  // Helper Horizontal Ranking Bar Chart
  const renderRankBar = (canvasId, labels, values, color) => {
    new Chart(document.getElementById(canvasId), {
      type: 'bar',
      data: {
        labels,
        datasets: [{
          data: values,
          backgroundColor: color,
          borderRadius: 5,
          maxBarThickness: 22
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        layout: { padding: { right: 92 } },
        plugins: {
          legend: { display: false },
          barValue: { enabled: true },
          tooltip: {
            callbacks: {
              label: (ctx) => ' ' + fmtNum(ctx.raw) + ' jiwa (' + fmtPct(ctx.raw) + ')'
            }
          }
        },
        scales: {
          x: {
            beginAtZero: true,
            grace: '10%',
            grid: { color: '#E2E8F0' },
            ticks: { precision: 0, callback: (v) => fmtNum(v) }
          },
          y: {
            grid: { display: false },
            ticks: {
              font: { size: 11, weight: '600' },
              callback: function (value) {
                const label = this.getLabelForValue(value) || '';
                return label.length > 26 ? label.slice(0, 25) + '…' : label;
              }
            }
          }
        }
      },
      plugins: [barValuePlugin]
    });
  };

  // 4. Tingkat Pendidikan & 5. 10 Pekerjaan Utama
  renderRankBar('chartPendidikan', data.pendidikan.labels, data.pendidikan.values, '#0284C7');
  renderRankBar('chartPekerjaan', data.pekerjaan.labels, data.pekerjaan.values, '#D97706');
})();
</script>
<?php endif; ?>
