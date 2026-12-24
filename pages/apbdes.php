<?php
defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/../data/db.php';

$nama_desa        = htmlspecialchars($desa['nama_desa'] ?? 'Bumirejo', ENT_QUOTES, 'UTF-8');
$apbdes           = $desa_db['apbdes'] ?? [];
$tahun            = htmlspecialchars((string)($apbdes['tahun'] ?? 2026), ENT_QUOTES, 'UTF-8');
$pendapatan_total = (float)($apbdes['pendapatan_total'] ?? 2148500000);
$belanja_total    = (float)($apbdes['belanja_total'] ?? 2125300000);
$surplus          = $pendapatan_total - $belanja_total;

$pembiayaan_silpa  = (float)($apbdes['pembiayaan_silpa'] ?? 0);
$pembiayaan_bumdes = (float)($apbdes['pembiayaan_bumdes'] ?? 0);
$pembiayaan_netto  = $pembiayaan_silpa - $pembiayaan_bumdes;
$silpa_akhir       = $surplus + $pembiayaan_netto;

$fmt_rp = static function (float $val): string {
    return ($val < 0 ? '-Rp ' : 'Rp ') . number_format(abs($val), 0, ',', '.');
};

// Normalisasi rincian belanja (aman terhadap array kosong & pembagian nol)
$belanja_raw  = is_array($apbdes['belanja_rincian'] ?? null) ? $apbdes['belanja_rincian'] : [];
$belanja_rows = [];
$anggaran_rinci_total  = 0.0;
$realisasi_rinci_total = 0.0;

foreach ($belanja_raw as $b) {
    $anggaran  = (float)($b['anggaran'] ?? 0);
    $realisasi = (float)($b['realisasi'] ?? 0);
    $persen    = $anggaran > 0 ? round(($realisasi / $anggaran) * 100, 1) : 0.0;
    $anggaran_rinci_total  += $anggaran;
    $realisasi_rinci_total += $realisasi;

    $belanja_rows[] = [
        'bidang'    => (string)($b['bidang'] ?? 'Bidang Lainnya'),
        'anggaran'  => $anggaran,
        'realisasi' => $realisasi,
        'sisa'      => $anggaran - $realisasi,
        'persen'    => $persen,
    ];
}

// Urutkan dari pagu anggaran terbesar agar grafik horizontal mudah dibaca
usort($belanja_rows, static fn($a, $b) => $b['anggaran'] <=> $a['anggaran']);

$basis_belanja  = $anggaran_rinci_total > 0 ? $anggaran_rinci_total : $belanja_total;
$persen_serapan = $basis_belanja > 0 ? round(($realisasi_rinci_total / $basis_belanja) * 100, 1) : 0.0;

// Normalisasi rincian pendapatan
$pendapatan_raw  = is_array($apbdes['pendapatan_rincian'] ?? null) ? $apbdes['pendapatan_rincian'] : [];
$pendapatan_sum  = 0.0;
foreach ($pendapatan_raw as $p) {
    $pendapatan_sum += (float)($p['jumlah'] ?? 0);
}
$basis_pendapatan = $pendapatan_sum > 0 ? $pendapatan_sum : $pendapatan_total;

$pendapatan_rows = [];
foreach ($pendapatan_raw as $p) {
    $jumlah = (float)($p['jumlah'] ?? 0);
    $persen = $basis_pendapatan > 0
        ? round(($jumlah / $basis_pendapatan) * 100, 1)
        : (float)($p['persen'] ?? 0);

    $pendapatan_rows[] = [
        'sumber' => (string)($p['sumber'] ?? 'Sumber Lainnya'),
        'jumlah' => $jumlah,
        'persen' => $persen,
    ];
}
usort($pendapatan_rows, static fn($a, $b) => $b['jumlah'] <=> $a['jumlah']);

$surplus_label = $surplus > 0 ? 'Surplus' : ($surplus < 0 ? 'Defisit' : 'Berimbang');
$surplus_color = $surplus > 0 ? '#0284C7' : ($surplus < 0 ? '#DC2626' : '#475569');
$belanja_chart_h = max(270, count($belanja_rows) * 62);

$apb_json_flags = JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP;
$apb_chart_payload = json_encode([
    'pendapatanTotal' => $pendapatan_total,
    'belanjaTotal'    => $belanja_total,
    'realisasiTotal'  => $realisasi_rinci_total,
    'serapanPersen'   => $persen_serapan,
    'surplus'         => $surplus,
    'silpa'           => $pembiayaan_silpa,
    'bumdes'          => $pembiayaan_bumdes,
    'belanja'         => $belanja_rows,
    'pendapatan'      => $pendapatan_rows,
], $apb_json_flags);
?>

<style>
  .apb-hero {
    background-color: var(--color-bg-surface);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-lg);
    padding: 1.5rem 1.75rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--shadow-sm);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
  }
  .apb-kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(215px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
  }
  .apb-kpi-card {
    padding: 1.15rem 1.25rem;
    border-top: 4px solid var(--color-primary);
  }
  .apb-kpi-label {
    font-size: 0.74rem;
    color: var(--color-text-muted);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    margin-bottom: 0.35rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
  }
  .apb-kpi-val {
    font-size: 1.38rem;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 0.35rem;
    word-break: break-word;
  }
  .apb-kpi-sub {
    font-size: 0.75rem;
    color: var(--color-text-muted);
  }
  .apb-mini-progress {
    height: 6px;
    background-color: #E2E8F0;
    border-radius: 99px;
    overflow: hidden;
    margin: 0.45rem 0 0.25rem;
  }
  .apb-mini-progress > span {
    display: block;
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, var(--color-primary), var(--color-accent));
  }
  .apb-card-header-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.65rem;
  }
  .apb-toggle-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.78rem;
    font-weight: 600;
    padding: 0.38rem 0.75rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--color-border);
    background: var(--color-bg-surface);
    color: var(--color-heading);
    cursor: pointer;
    transition: background-color 0.15s, border-color 0.15s, color 0.15s;
  }
  .apb-toggle-btn:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
    background: var(--color-primary-subtle);
  }
  .apb-subtitle {
    font-size: 0.82rem;
    color: var(--color-text-muted);
    margin: 0 0 0.9rem 0;
  }
  .apb-chart-wrap {
    position: relative;
    width: 100%;
  }
  .apb-doughnut-layout {
    display: grid;
    grid-template-columns: minmax(210px, 240px) 1fr;
    gap: 1.25rem;
    align-items: center;
  }
  .apb-legend {
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
  }
  .apb-legend-item {
    display: grid;
    grid-template-columns: 12px 1fr auto;
    align-items: center;
    gap: 0.6rem;
    padding: 0.42rem 0.6rem;
    border-radius: var(--radius-sm);
    border: 1px solid transparent;
    background: #F8FAFC;
    cursor: pointer;
    text-align: left;
    font: inherit;
    font-size: 0.8rem;
    transition: background-color 0.15s, opacity 0.15s, border-color 0.15s;
  }
  .apb-legend-item:hover {
    border-color: var(--color-border);
    background: #F1F5F9;
  }
  .apb-legend-item.is-hidden {
    opacity: 0.42;
    text-decoration: line-through;
  }
  .apb-legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 3px;
    flex-shrink: 0;
  }
  .apb-legend-name {
    color: var(--color-heading);
    font-weight: 600;
    line-height: 1.25;
  }
  .apb-legend-meta {
    text-align: right;
    white-space: nowrap;
  }
  .apb-legend-meta strong {
    display: block;
    color: var(--color-primary);
    font-size: 0.78rem;
  }
  .apb-legend-meta span {
    color: var(--color-text-muted);
    font-size: 0.72rem;
  }
  .apb-table-wrap {
    overflow-x: auto;
    margin-top: 1rem;
    padding-top: 0.85rem;
    border-top: 1px dashed var(--color-border);
  }
  .apb-table-wrap[hidden] {
    display: none;
  }
  .apb-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.8rem;
  }
  .apb-table th,
  .apb-table td {
    padding: 0.52rem 0.65rem;
    border-bottom: 1px solid var(--color-border);
    text-align: right;
    white-space: nowrap;
  }
  .apb-table th:first-child,
  .apb-table td:first-child {
    text-align: left;
    white-space: normal;
  }
  .apb-table thead th {
    background-color: var(--color-bg-muted);
    color: var(--color-heading);
    font-weight: 700;
  }
  .apb-table tfoot td {
    background-color: #F8FAFC;
    font-weight: 800;
    border-top: 2px solid var(--color-border);
    border-bottom: none;
  }
  .apb-fin-list {
    margin-top: 0.85rem;
    padding-top: 0.75rem;
    border-top: 1px dashed var(--color-border);
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
    font-size: 0.8rem;
  }
  .apb-fin-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 0.5rem;
  }
  .apb-fin-row span {
    color: var(--color-text-muted);
  }
  .apb-fin-net {
    padding-top: 0.55rem;
    border-top: 1px solid var(--color-border);
    font-weight: 700;
  }
  .apb-empty {
    padding: 1.5rem;
    text-align: center;
    font-size: 0.85rem;
    color: var(--color-text-muted);
    background: #F8FAFC;
    border: 1px dashed var(--color-border);
    border-radius: var(--radius-sm);
  }
  @media (max-width: 680px) {
    .apb-hero { padding: 1.2rem; }
    .apb-doughnut-layout {
      grid-template-columns: 1fr;
    }
    .apb-doughnut-box {
      max-width: 240px;
      margin: 0 auto;
      width: 100%;
    }
  }
</style>

<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">
  <a href="index.php" style="color: var(--color-primary);"><i class="fa-solid fa-house"></i> Beranda</a>
  <span style="margin: 0 0.5rem;">/</span>
  <span style="color: var(--color-heading); font-weight: 600;">Transparansi APBDes TA <?= $tahun ?></span>
</nav>

<!-- Header Section -->
<div class="apb-hero">
  <div>
    <span class="badge badge-primary" style="margin-bottom: 0.4rem;">Akuntabilitas Publik</span>
    <h2 style="font-size: 1.55rem; color: var(--color-heading); margin: 0 0 0.3rem 0;">
      Transparansi APBDes TA <?= $tahun ?> Desa <?= $nama_desa ?>
    </h2>
    <p style="font-size: 0.88rem; color: var(--color-text-muted); margin: 0;">
      Visualisasi penetapan dan realisasi Anggaran Pendapatan dan Belanja Desa untuk keterbukaan informasi warga.
    </p>
  </div>
  <span class="badge badge-amber" style="font-size: 0.8rem; padding: 0.42rem 0.75rem;">
    <i class="fa-solid fa-chart-pie"></i> Serapan Belanja <?= number_format($persen_serapan, 1, ',', '.') ?>%
  </span>
</div>

<!-- 4 Kartu Ringkasan KPI -->
<div class="apb-kpi-grid">
  <div class="card-desa apb-kpi-card" style="border-top-color: var(--color-primary);">
    <div class="apb-kpi-label">
      <i class="fa-solid fa-arrow-down-long" style="color: var(--color-primary);"></i> Total Pendapatan
    </div>
    <div class="apb-kpi-val" style="color: var(--color-primary);"><?= $fmt_rp($pendapatan_total) ?></div>
    <span class="apb-kpi-sub"><?= count($pendapatan_rows) ?> sumber transfer &amp; PADes</span>
  </div>

  <div class="card-desa apb-kpi-card" style="border-top-color: #64748B;">
    <div class="apb-kpi-label">
      <i class="fa-solid fa-arrow-up-long" style="color: #64748B;"></i> Pagu Belanja
    </div>
    <div class="apb-kpi-val" style="color: var(--color-heading);"><?= $fmt_rp($belanja_total) ?></div>
    <span class="apb-kpi-sub"><?= count($belanja_rows) ?> bidang prioritas desa</span>
  </div>

  <div class="card-desa apb-kpi-card" style="border-top-color: var(--color-accent);">
    <div class="apb-kpi-label">
      <i class="fa-solid fa-circle-check" style="color: var(--color-accent);"></i> Realisasi Belanja
    </div>
    <div class="apb-kpi-val" style="color: var(--color-accent);"><?= $fmt_rp($realisasi_rinci_total) ?></div>
    <div class="apb-mini-progress" aria-hidden="true">
      <span style="width: <?= min(100, max(0, $persen_serapan)) ?>%;"></span>
    </div>
    <span class="apb-kpi-sub"><?= number_format($persen_serapan, 1, ',', '.') ?>% dari pagu terpakai</span>
  </div>

  <div class="card-desa apb-kpi-card" style="border-top-color: <?= $surplus_color ?>;">
    <div class="apb-kpi-label">
      <i class="fa-solid fa-scale-balanced" style="color: <?= $surplus_color ?>;"></i> <?= $surplus_label ?> Anggaran
    </div>
    <div class="apb-kpi-val" style="color: <?= $surplus_color ?>;"><?= $fmt_rp($surplus) ?></div>
    <span class="apb-kpi-sub">
      <?= $surplus >= 0 ? 'Cadangan dana ke SiLPA berjalan' : 'Ditutup melalui SiLPA tahun lalu' ?>
    </span>
  </div>
</div>

<div class="layout-grid">

  <!-- Kolom Kiri: Grafik Utama APBDes -->
  <div style="display: flex; flex-direction: column; gap: 1.5rem; min-width: 0;">

    <!-- 1. Grafik Perbandingan Pendapatan vs Pagu Belanja vs Realisasi -->
    <div class="card-desa">
      <div class="card-header-desa apb-card-header-flex">
        <h3 class="card-title-desa" style="margin: 0;">
          <i class="fa-solid fa-chart-column"></i> Ringkasan Postur APBDes TA <?= $tahun ?>
        </h3>
        <span class="badge badge-primary">Skala Rupiah</span>
      </div>
      <div class="card-body-desa">
        <p class="apb-subtitle">Perbandingan langsung antara total pendapatan, pagu belanja yang ditetapkan, dan realisasi belanja berjalan.</p>
        <div class="apb-chart-wrap" style="height: 245px;">
          <canvas id="chartApbRingkasan" aria-label="Grafik perbandingan pendapatan, pagu belanja, dan realisasi belanja APBDes" role="img"></canvas>
        </div>
      </div>
    </div>

    <!-- 2. Grafik Anggaran vs Realisasi Belanja per Bidang (Horizontal Grouped Bar) -->
    <div class="card-desa">
      <div class="card-header-desa apb-card-header-flex">
        <h3 class="card-title-desa" style="margin: 0;">
          <i class="fa-solid fa-bars-progress"></i> Anggaran vs Realisasi Belanja per Bidang
        </h3>
        <?php if (!empty($belanja_rows)): ?>
          <button type="button" class="apb-toggle-btn" data-apb-toggle="apbBelanjaTable" aria-expanded="false" aria-controls="apbBelanjaTable">
            <i class="fa-solid fa-table"></i> <span>Tampilkan Tabel</span>
          </button>
        <?php endif; ?>
      </div>
      <div class="card-body-desa">
        <?php if (empty($belanja_rows)): ?>
          <div class="apb-empty">Belum ada rincian belanja yang dicatat untuk TA <?= $tahun ?>.</div>
        <?php else: ?>
          <p class="apb-subtitle">Diurutkan dari pagu anggaran terbesar. Arahkan kursor atau sentuh batang grafik untuk melihat sisa anggaran dan persentase serapan.</p>
          <div class="apb-chart-wrap" style="height: <?= $belanja_chart_h ?>px;">
            <canvas id="chartApbBelanja" aria-label="Grafik horizontal perbandingan anggaran dan realisasi belanja per bidang" role="img"></canvas>
          </div>

          <div class="apb-table-wrap" id="apbBelanjaTable" hidden>
            <table class="apb-table">
              <thead>
                <tr>
                  <th>Bidang Belanja</th>
                  <th>Anggaran</th>
                  <th>Realisasi</th>
                  <th>Sisa</th>
                  <th>Serapan</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($belanja_rows as $b): ?>
                  <tr>
                    <td style="font-weight: 600; color: var(--color-heading);"><?= htmlspecialchars($b['bidang'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $fmt_rp($b['anggaran']) ?></td>
                    <td style="font-weight: 700; color: var(--color-primary);"><?= $fmt_rp($b['realisasi']) ?></td>
                    <td style="color: var(--color-text-muted);"><?= $fmt_rp($b['sisa']) ?></td>
                    <td><span class="badge badge-amber"><?= number_format($b['persen'], 1, ',', '.') ?>%</span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
              <tfoot>
                <tr>
                  <td>TOTAL</td>
                  <td><?= $fmt_rp($anggaran_rinci_total) ?></td>
                  <td style="color: var(--color-primary);"><?= $fmt_rp($realisasi_rinci_total) ?></td>
                  <td><?= $fmt_rp($anggaran_rinci_total - $realisasi_rinci_total) ?></td>
                  <td><?= number_format($persen_serapan, 1, ',', '.') ?>%</td>
                </tr>
              </tfoot>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- 3. Grafik Proporsi Sumber Pendapatan Desa (Doughnut Chart + Legenda Interaktif) -->
    <div class="card-desa">
      <div class="card-header-desa apb-card-header-flex">
        <h3 class="card-title-desa" style="margin: 0;">
          <i class="fa-solid fa-chart-pie"></i> Proporsi Sumber Pendapatan Desa
        </h3>
        <?php if (!empty($pendapatan_rows)): ?>
          <button type="button" class="apb-toggle-btn" data-apb-toggle="apbPendapatanTable" aria-expanded="false" aria-controls="apbPendapatanTable">
            <i class="fa-solid fa-table"></i> <span>Tampilkan Tabel</span>
          </button>
        <?php endif; ?>
      </div>
      <div class="card-body-desa">
        <?php if (empty($pendapatan_rows)): ?>
          <div class="apb-empty">Belum ada rincian sumber pendapatan untuk TA <?= $tahun ?>.</div>
        <?php else: ?>
          <p class="apb-subtitle">Klik item pada legenda untuk menyembunyikan atau menampilkan kembali sumber penerimaan pada grafik.</p>
          <div class="apb-doughnut-layout">
            <div class="apb-doughnut-box apb-chart-wrap" style="height: 235px;">
              <canvas id="chartApbPendapatan" aria-label="Grafik donat proporsi sumber pendapatan desa" role="img"></canvas>
            </div>
            <div class="apb-legend" id="apbPendapatanLegend" aria-label="Legenda sumber pendapatan"></div>
          </div>

          <div class="apb-table-wrap" id="apbPendapatanTable" hidden>
            <table class="apb-table">
              <thead>
                <tr>
                  <th>Sumber Penerimaan</th>
                  <th>Jumlah (Rp)</th>
                  <th>Proporsi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($pendapatan_rows as $p): ?>
                  <tr>
                    <td style="font-weight: 600; color: var(--color-heading);"><?= htmlspecialchars($p['sumber'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td style="font-weight: 700; color: var(--color-primary);"><?= $fmt_rp($p['jumlah']) ?></td>
                    <td><span class="badge badge-primary"><?= number_format($p['persen'], 1, ',', '.') ?>%</span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
              <tfoot>
                <tr>
                  <td>TOTAL PENDAPATAN</td>
                  <td style="color: var(--color-primary);"><?= $fmt_rp($pendapatan_total) ?></td>
                  <td>100%</td>
                </tr>
              </tfoot>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <!-- Kolom Kanan: Pembiayaan Mini Chart & Sidebar -->
  <div style="display: flex; flex-direction: column; gap: 1.5rem; min-width: 0;">

    <!-- Kartu Pembiayaan Desa -->
    <div class="card-desa">
      <div class="card-header-desa">
        <h3 class="card-title-desa" style="margin: 0;">
          <i class="fa-solid fa-coins"></i> Pembiayaan Desa
        </h3>
      </div>
      <div class="card-body-desa">
        <div class="apb-chart-wrap" style="height: 118px;">
          <canvas id="chartApbPembiayaan" aria-label="Grafik perbandingan SiLPA tahun lalu dan penyertaan modal BUMDes" role="img"></canvas>
        </div>

        <div class="apb-fin-list">
          <div class="apb-fin-row">
            <span>Penerimaan SiLPA Lalu</span>
            <strong style="color: #0284C7;"><?= $fmt_rp($pembiayaan_silpa) ?></strong>
          </div>
          <div class="apb-fin-row">
            <span>Modal BUMDes</span>
            <strong style="color: var(--color-accent);"><?= $fmt_rp($pembiayaan_bumdes) ?></strong>
          </div>
          <div class="apb-fin-row apb-fin-net">
            <span style="color: var(--color-heading);">Pembiayaan Netto</span>
            <strong style="color: var(--color-heading);"><?= $fmt_rp($pembiayaan_netto) ?></strong>
          </div>
          <div class="apb-fin-row">
            <span>Proyeksi SiLPA Akhir</span>
            <strong style="color: var(--color-primary);"><?= $fmt_rp($silpa_akhir) ?></strong>
          </div>
          <small style="color: var(--color-text-muted); font-size: 0.72rem; line-height: 1.4;">
            Penyertaan modal dialokasikan ke unit beras &amp; alsintan BUMDes Maju Lestari.
          </small>
        </div>
      </div>
    </div>

    <!-- Dokumen Terkait -->
    <div class="card-desa" style="background-color: var(--color-primary-subtle); border-color: #C8E6C9;">
      <div class="card-body-desa">
        <h4 style="font-size: 0.95rem; color: var(--color-primary); margin: 0 0 0.4rem 0; display: flex; align-items: center; gap: 0.4rem;">
          <i class="fa-solid fa-file-pdf"></i> Dokumen Perdes APBDes
        </h4>
        <p style="font-size: 0.8rem; color: var(--color-primary-hover); margin: 0 0 0.75rem 0; line-height: 1.5;">
          Peraturan Desa <?= $nama_desa ?> tentang APBDes TA <?= $tahun ?> telah disetujui bersama BPD dan disahkan oleh Camat Mungkid.
        </p>
        <a href="rkpdes.php" class="btn btn-primary" style="font-size: 0.8rem; width: 100%; justify-content: center;">
          <i class="fa-solid fa-file-arrow-down"></i> Lihat Dokumen RKPDes &amp; Perdes
        </a>
      </div>
    </div>

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
  </div>

</div>

<script>
(function () {
  const apbData = <?= $apb_chart_payload ?>;

  // Toggle tampil/sembunyi tabel rincian
  document.querySelectorAll('[data-apb-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = document.getElementById(btn.getAttribute('data-apb-toggle'));
      if (!target) return;
      const willShow = target.hidden;
      target.hidden = !willShow;
      btn.setAttribute('aria-expanded', willShow ? 'true' : 'false');
      const label = btn.querySelector('span');
      if (label) label.textContent = willShow ? 'Sembunyikan Tabel' : 'Tampilkan Tabel';
    });
  });

  const cssVar = (name, fallback) => {
    const val = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    return val || fallback;
  };

  const fmtRp = (n) => {
    const num = Number(n) || 0;
    return (num < 0 ? '-Rp ' : 'Rp ') + new Intl.NumberFormat('id-ID').format(Math.round(Math.abs(num)));
  };

  const fmtCompact = (n) => {
    const num = Number(n) || 0;
    const abs = Math.abs(num);
    const sign = num < 0 ? '-' : '';
    const f = (v) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(v);
    if (abs >= 1e9) return sign + 'Rp ' + f(abs / 1e9) + ' M';
    if (abs >= 1e6) return sign + 'Rp ' + f(abs / 1e6) + ' Jt';
    if (abs >= 1e3) return sign + 'Rp ' + f(abs / 1e3) + ' Rb';
    return sign + 'Rp ' + Math.round(abs);
  };

  const fmtPct = (n) => new Intl.NumberFormat('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }).format(Number(n) || 0) + '%';

  const wrapLabel = (text, maxLen) => {
    const words = String(text || '').split(/\s+/);
    const lines = [];
    let current = '';
    words.forEach((w) => {
      if ((current + ' ' + w).trim().length > maxLen && current) {
        lines.push(current);
        current = w;
      } else {
        current = (current + ' ' + w).trim();
      }
    });
    if (current) lines.push(current);
    return lines;
  };

  function initApbdesCharts() {
    if (typeof Chart === 'undefined') return;

    const cPrimary = cssVar('--color-primary', '#115E3C');
    const cAccent  = cssVar('--color-accent', '#D97706');
    const cHeading = cssVar('--color-heading', '#0F172A');
    const cMuted   = cssVar('--color-text-muted', '#64748B');
    const cSlate   = '#94A3B8';
    const cBlue    = '#0284C7';
    const palette  = [cPrimary, cBlue, cAccent, '#0D9488', '#6366F1', '#E11D48', '#64748B', '#65A30D'];

    Chart.defaults.font.family = '"Plus Jakarta Sans", system-ui, -apple-system, sans-serif';
    Chart.defaults.color = cMuted;

    // 1. Ringkasan Postur APBDes (Vertical Bar)
    const elRingkasan = document.getElementById('chartApbRingkasan');
    if (elRingkasan) {
      new Chart(elRingkasan, {
        type: 'bar',
        data: {
          labels: ['Total Pendapatan', 'Pagu Belanja', 'Realisasi Belanja'],
          datasets: [{
            label: 'Nominal',
            data: [apbData.pendapatanTotal, apbData.belanjaTotal, apbData.realisasiTotal],
            backgroundColor: [cPrimary, cSlate, cAccent],
            borderRadius: 8,
            borderSkipped: false,
            maxBarThickness: 72,
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: (ctx) => {
                  const val = ctx.parsed.y;
                  if (ctx.dataIndex === 2) {
                    return ` ${fmtRp(val)} (${fmtPct(apbData.serapanPersen)} dari pagu)`;
                  }
                  return ` ${fmtRp(val)}`;
                },
              },
            },
          },
          scales: {
            x: {
              grid: { display: false },
              ticks: { color: cHeading, font: { weight: '600', size: 12 } },
            },
            y: {
              beginAtZero: true,
              grid: { color: '#E2E8F0' },
              ticks: { callback: (v) => fmtCompact(v), font: { size: 11 } },
            },
          },
        },
      });
    }

    // 2. Anggaran vs Realisasi per Bidang (Horizontal Grouped Bar)
    const elBelanja = document.getElementById('chartApbBelanja');
    if (elBelanja && apbData.belanja.length) {
      const isNarrow = window.innerWidth < 600;
      new Chart(elBelanja, {
        type: 'bar',
        data: {
          labels: apbData.belanja.map((r) => wrapLabel(r.bidang, isNarrow ? 18 : 28)),
          datasets: [
            {
              label: 'Anggaran (Pagu)',
              data: apbData.belanja.map((r) => r.anggaran),
              backgroundColor: '#CBD5E1',
              borderRadius: 5,
              barPercentage: 0.85,
              categoryPercentage: 0.72,
            },
            {
              label: 'Realisasi',
              data: apbData.belanja.map((r) => r.realisasi),
              backgroundColor: cPrimary,
              borderRadius: 5,
              barPercentage: 0.85,
              categoryPercentage: 0.72,
            },
          ],
        },
        options: {
          indexAxis: 'y',
          responsive: true,
          maintainAspectRatio: false,
          interaction: { mode: 'index', axis: 'y', intersect: false },
          plugins: {
            legend: {
              position: 'top',
              align: 'start',
              labels: { usePointStyle: true, pointStyle: 'rectRounded', boxWidth: 10, padding: 14 },
            },
            tooltip: {
              callbacks: {
                title: (items) => (items.length ? apbData.belanja[items[0].dataIndex].bidang : ''),
                label: (ctx) => ` ${ctx.dataset.label}: ${fmtRp(ctx.parsed.x)}`,
                footer: (items) => {
                  if (!items.length) return '';
                  const row = apbData.belanja[items[0].dataIndex];
                  return `Sisa: ${fmtRp(row.sisa)}  |  Serapan: ${fmtPct(row.persen)}`;
                },
              },
            },
          },
          scales: {
            x: {
              beginAtZero: true,
              grid: { color: '#E2E8F0' },
              ticks: { callback: (v) => fmtCompact(v), font: { size: 11 } },
            },
            y: {
              grid: { display: false },
              ticks: { color: cHeading, font: { weight: '600', size: 11 } },
            },
          },
        },
      });
    }

    // 3. Proporsi Sumber Pendapatan (Doughnut + Legenda Interaktif)
    const elPendapatan = document.getElementById('chartApbPendapatan');
    if (elPendapatan && apbData.pendapatan.length) {
      const colors = apbData.pendapatan.map((_, i) => palette[i % palette.length]);

      const centerTextPlugin = {
        id: 'apbCenterText',
        afterDraw(chart) {
          const meta = chart.getDatasetMeta(0);
          if (!meta || !meta.data || !meta.data.length) return;
          const { x, y } = meta.data[0];
          const { ctx } = chart;
          ctx.save();
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.font = '600 10.5px "Plus Jakarta Sans", system-ui, sans-serif';
          ctx.fillStyle = cMuted;
          ctx.fillText('Total Pendapatan', x, y - 10);
          ctx.font = '800 15px "Plus Jakarta Sans", system-ui, sans-serif';
          ctx.fillStyle = cHeading;
          ctx.fillText(fmtCompact(apbData.pendapatanTotal), x, y + 10);
          ctx.restore();
        },
      };

      const dChart = new Chart(elPendapatan, {
        type: 'doughnut',
        data: {
          labels: apbData.pendapatan.map((r) => r.sumber),
          datasets: [{
            data: apbData.pendapatan.map((r) => r.jumlah),
            backgroundColor: colors,
            borderColor: '#FFFFFF',
            borderWidth: 2,
            hoverOffset: 6,
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '64%',
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: (ctx) => {
                  const row = apbData.pendapatan[ctx.dataIndex];
                  return ` ${fmtRp(row.jumlah)} (${fmtPct(row.persen)})`;
                },
              },
            },
          },
        },
        plugins: [centerTextPlugin],
      });

      const legendEl = document.getElementById('apbPendapatanLegend');
      if (legendEl) {
        apbData.pendapatan.forEach((row, idx) => {
          const item = document.createElement('button');
          item.type = 'button';
          item.className = 'apb-legend-item';

          const dot = document.createElement('span');
          dot.className = 'apb-legend-dot';
          dot.style.backgroundColor = colors[idx];

          const name = document.createElement('span');
          name.className = 'apb-legend-name';
          name.textContent = row.sumber;

          const meta = document.createElement('span');
          meta.className = 'apb-legend-meta';
          const amt = document.createElement('strong');
          amt.textContent = fmtCompact(row.jumlah);
          const pct = document.createElement('span');
          pct.textContent = fmtPct(row.persen);
          meta.appendChild(amt);
          meta.appendChild(pct);

          item.appendChild(dot);
          item.appendChild(name);
          item.appendChild(meta);

          item.addEventListener('click', () => {
            dChart.toggleDataVisibility(idx);
            dChart.update();
            item.classList.toggle('is-hidden');
          });
          legendEl.appendChild(item);
        });
      }
    }

    // 4. Pembiayaan Desa (Mini Horizontal Bar)
    const elPembiayaan = document.getElementById('chartApbPembiayaan');
    if (elPembiayaan) {
      new Chart(elPembiayaan, {
        type: 'bar',
        data: {
          labels: ['SiLPA Lalu', 'BUMDes'],
          datasets: [{
            data: [apbData.silpa, apbData.bumdes],
            backgroundColor: [cBlue, cAccent],
            borderRadius: 6,
            maxBarThickness: 26,
          }],
        },
        options: {
          indexAxis: 'y',
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (ctx) => ` ${fmtRp(ctx.parsed.x)}` } },
          },
          scales: {
            x: {
              beginAtZero: true,
              grid: { color: '#E2E8F0' },
              ticks: { callback: (v) => fmtCompact(v), maxTicksLimit: 4, font: { size: 10 } },
            },
            y: {
              grid: { display: false },
              ticks: { color: cHeading, font: { weight: '600', size: 11 } },
            },
          },
        },
      });
    }
  }

  function boot() {
    if (typeof Chart !== 'undefined') {
      initApbdesCharts();
      return;
    }
    const existing = document.querySelector('script[src*="chart.js"]');
    if (existing) {
      existing.addEventListener('load', initApbdesCharts, { once: true });
      return;
    }
    const s = document.createElement('script');
    s.src = 'https://cdn.jsdelivr.net/npm/chart.js';
    s.onload = initApbdesCharts;
    document.head.appendChild(s);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
</script>
