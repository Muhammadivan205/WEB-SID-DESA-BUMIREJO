<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : unduh-dokumen.php
 * Deskripsi   : Dokumen Resmi Publik A4, Interaktif Edit Teks & Generator PDF
 * ==============================================================================
 */

require_once __DIR__ . '/data/db.php';

$tipe = $_GET['tipe'] ?? 'rkpdes';
$id   = (int)($_GET['id'] ?? 1);

$bulan_indo = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];
$tgl_hari_ini = date('j') . ' ' . ($bulan_indo[(int)date('n')] ?? '') . ' ' . date('Y');

// Siapkan Data Spesifik Berdasarkan Tipe Dokumen
if ($tipe === 'lppd') {
    $doc_item = null;
    foreach (($desa_db['lppd'] ?? []) as $item) {
        if ($item['id'] === $id) { $doc_item = $item; break; }
    }
    if (!$doc_item) {
        $doc_item = [
            'id' => 1,
            'nama' => 'Laporan Penyelenggaraan Pemerintahan Desa (LPPD) Akhir Tahun Anggaran 2025',
            'tanggal' => '25 Januari 2026',
            'penerima' => 'Bupati Magelang cq. Camat Mungkid',
            'keterangan' => 'Laporan pertanggungjawaban realisasi kegiatan fisik dan akuntabilitas keuangan desa selama 1 tahun anggaran.'
        ];
    }
    $judul_utama   = "LAPORAN PENYELENGGARAAN PEMERINTAHAN DESA (LPPD)";
    $sub_judul     = "AKHIR TAHUN ANGGARAN 2025";
    $nomor_dokumen = "Nomor : 140 / 02 / LPPD / 2026";
    $kategori_label= "Laporan Akuntabilitas Kinerja";
    $program_kerja = [
        ['no' => 1, 'bidang' => 'Penyelenggaraan Pemerintahan Desa', 'kegiatan' => 'Penatausahaan Siskeudes, Administrasi BPD, dan Operasional RT/RW', 'lokasi' => 'Balai Desa', 'anggaran' => 'Rp 285.400.000', 'sumber' => 'ADD & PADes', 'realisasi' => '100%'],
        ['no' => 2, 'bidang' => 'Pelaksanaan Pembangunan Desa', 'kegiatan' => 'Pembangunan Irigasi Tersier dan Pavingisasi Jalan Usaha Tani', 'lokasi' => 'Dusun Paremono & Pedak', 'anggaran' => 'Rp 415.800.000', 'sumber' => 'Dana Desa (DD)', 'realisasi' => '100%'],
        ['no' => 3, 'bidang' => 'Pembinaan Kemasyarakatan', 'kegiatan' => 'Pemberian PMT Posyandu Balita/Lansia, Karang Taruna & Kelembagaan', 'lokasi' => '11 Dusun', 'anggaran' => 'Rp 95.200.000', 'sumber' => 'Dana Desa (DD)', 'realisasi' => '100%'],
        ['no' => 4, 'bidang' => 'Pemberdayaan Masyarakat', 'kegiatan' => 'Pelatihan Pengolahan Pangan UMKM dan Penguatan BUMDes', 'lokasi' => 'Dusun Bumirejo I', 'anggaran' => 'Rp 78.500.000', 'sumber' => 'Dana Desa (DD)', 'realisasi' => '100%'],
        ['no' => 5, 'bidang' => 'Penanggulangan Bencana & Mendesak', 'kegiatan' => 'Bantuan Langsung Tunai Dana Desa (BLT-DD) 35 KPM Miskin Ekstrem', 'lokasi' => 'Wilayah Desa', 'anggaran' => 'Rp 126.000.000', 'sumber' => 'Dana Desa (DD)', 'realisasi' => '100%']
    ];
} else {
    // Default RKPDes / RPJMDes
    $doc_item = null;
    foreach (($desa_db['rkpdes'] ?? []) as $item) {
        if ($item['id'] === $id) { $doc_item = $item; break; }
    }
    if (!$doc_item) {
        $doc_item = [
            'id' => 1,
            'nama' => 'Rencana Kerja Pemerintah Desa (RKPDes) Tahun Anggaran 2026',
            'kategori' => 'Dokumen Perencanaan',
            'tahun' => '2026',
            'status' => 'Ditetapkan (Perdes No. 4/2025)',
            'file_size' => '2.4 MB'
        ];
    }
    $judul_utama   = "PERATURAN DESA BUMIREJO";
    $sub_judul     = "NOMOR 04 TAHUN 2025\nTENTANG\nRENCANA KERJA PEMERINTAH DESA (RKPDES) TAHUN ANGGARAN 2026";
    $nomor_dokumen = "Nomor Register Perdes: 04 / 140 / XII / 2025";
    $kategori_label= "Dokumen Perencanaan Tahunan";
    $program_kerja = [
        ['no' => 1, 'bidang' => 'Infrastruktur & Irigasi', 'kegiatan' => 'Normalisasi Saluran Irigasi Tersier Dusun Paremono (45 Ha Sawah)', 'lokasi' => 'Dusun Paremono', 'anggaran' => 'Rp 145.000.000', 'sumber' => 'Dana Desa', 'realisasi' => 'Siap Salur'],
        ['no' => 2, 'bidang' => 'Aksesibilitas Permukiman', 'kegiatan' => 'Pemasangan Paving Block & Drainase Lingkungan RT 03/RW 08', 'lokasi' => 'Dusun Pedak', 'anggaran' => 'Rp 85.500.000', 'sumber' => 'Dana Desa', 'realisasi' => 'Siap Salur'],
        ['no' => 3, 'bidang' => 'Kesehatan Masyarakat', 'kegiatan' => 'Pemberian Makanan Tambahan (PMT) Pencegahan Stunting Anak', 'lokasi' => '11 Posyandu Dusun', 'anggaran' => 'Rp 54.000.000', 'sumber' => 'Dana Desa', 'realisasi' => 'Rutin'],
        ['no' => 4, 'bidang' => 'Perekonomian & BUMDes', 'kegiatan' => 'Penyertaan Modal Mesin Dryer Gabah & Hilirisasi Beras Mentik Wangi', 'lokasi' => 'BUMDes Maju Lestari', 'anggaran' => 'Rp 100.000.000', 'sumber' => 'Dana Desa', 'realisasi' => 'Tahap II'],
        ['no' => 5, 'bidang' => 'Jaring Pengaman Sosial', 'kegiatan' => 'Penyaluran BLT-DD Kemiskinan Ekstrem Bagi 32 KPM Terdata', 'lokasi' => 'Desa Bumirejo', 'anggaran' => 'Rp 115.200.000', 'sumber' => 'Dana Desa', 'realisasi' => 'Triwulan']
    ];
}

$safe_filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $doc_item['nama']) . '.pdf';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="google" content="notranslate">
  <title><?= htmlspecialchars($doc_item['nama']) ?> - Salinan Resmi Desa Bumirejo</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

  <style>
    /* Reset & Base */
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #525659;
      font-family: "Bookman Old Style", "Times New Roman", Times, serif;
      color: #000000;
      line-height: 1.5;
      padding: 20px 0 60px 0;
    }

    /* Toolbar Aksi Atas */
    .toolbar-top {
      position: sticky;
      top: 0;
      z-index: 100;
      background: #1E293B;
      color: #FFFFFF;
      padding: 12px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
      font-family: system-ui, -apple-system, sans-serif;
      margin-bottom: 24px;
    }

    .toolbar-left, .toolbar-right {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .btn-action {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 16px;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.2s ease;
      border: none;
    }

    .btn-back {
      background: #334155;
      color: #F8FAFC;
    }
    .btn-back:hover {
      background: #475569;
    }

    .btn-edit {
      background: #D97706;
      color: #FFFFFF;
    }
    .btn-edit:hover {
      background: #B45309;
    }

    .btn-download-pdf {
      background: #DC2626;
      color: #FFFFFF;
    }
    .btn-download-pdf:hover {
      background: #B91C1C;
    }

    .btn-print {
      background: #0284C7;
      color: #FFFFFF;
    }
    .btn-print:hover {
      background: #0369A1;
    }

    /* Kertas Dokumen Standar A4 Resmi */
    .a4-container {
      width: 210mm;
      min-height: 297mm;
      margin: 0 auto;
      background: #FFFFFF;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
      padding: 20mm 22mm 20mm 22mm;
      box-sizing: border-box;
      position: relative;
    }

    /* Kop Surat Banner Resmi */
    .kop-banner {
      width: 100%;
      height: auto;
      display: block;
      margin-bottom: 15px;
    }

    /* Judul Dokumen Resmi */
    .dokumen-header-box {
      text-align: center;
      margin-bottom: 18px;
    }

    .dokumen-judul {
      font-size: 13pt;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      line-height: 1.35;
      margin-bottom: 4px;
    }

    .dokumen-subjudul {
      font-size: 11pt;
      font-weight: bold;
      text-transform: uppercase;
      line-height: 1.35;
      margin-bottom: 6px;
      white-space: pre-line;
    }

    .dokumen-nomor {
      font-size: 10pt;
      font-weight: normal;
      font-style: italic;
    }

    .divider-double {
      border: none;
      border-top: 2px solid #000000;
      border-bottom: 1px solid #000000;
      height: 4px;
      margin: 10px 0 14px 0;
    }

    /* Isi Paragraf */
    .paragraf-resmi {
      font-size: 10pt;
      text-align: justify;
      text-indent: 10mm;
      margin-bottom: 10px;
      line-height: 1.45;
    }

    .paragraf-tanpa-indent {
      font-size: 10pt;
      text-align: justify;
      margin-bottom: 8px;
      line-height: 1.45;
    }

    /* Tabel Matriks Program Kerja */
    .table-matriks {
      width: 100%;
      border-collapse: collapse;
      margin: 12px 0 6px 0;
      font-size: 8.5pt;
      line-height: 1.3;
    }

    .table-matriks th, 
    .table-matriks td {
      border: 1px solid #000000;
      padding: 5px 7px;
      vertical-align: top;
    }

    .table-matriks th {
      background-color: #F1F5F9;
      font-weight: bold;
      text-align: center;
      text-transform: uppercase;
      font-size: 8pt;
    }

    .table-matriks td.center {
      text-align: center;
    }

    .table-matriks td.bold {
      font-weight: bold;
    }

    /* Tombol Tambah Baris */
    .btn-add-row {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-top: 6px;
      margin-bottom: 10px;
      padding: 5px 12px;
      font-size: 11px;
      font-weight: 600;
      background: #F1F5F9;
      border: 1px dashed #64748B;
      border-radius: 4px;
      cursor: pointer;
      color: #0F172A;
      font-family: sans-serif;
      transition: all 0.2s;
    }
    .btn-add-row:hover {
      background: #E2E8F0;
      border-color: #0F172A;
    }

    /* Mode Edit Teks Interaktif */
    [contenteditable="true"] {
      outline: 1.5px dashed #0284C7 !important;
      background-color: rgba(2, 132, 199, 0.05) !important;
      border-radius: 3px;
      cursor: text;
    }

    /* Blok Tanda Tangan */
    .ttd-container {
      margin-top: 22px;
      display: flex;
      justify-content: flex-end;
      page-break-inside: avoid;
    }

    .ttd-box {
      width: 65mm;
      text-align: center;
      font-size: 10pt;
      line-height: 1.35;
    }

    .ttd-space {
      height: 60px;
      position: relative;
    }

    .stempel-placeholder {
      font-size: 8.5pt;
      color: #94A3B8;
      font-style: italic;
      line-height: 60px;
    }

    .ttd-nama {
      font-weight: bold;
      text-decoration: underline;
      text-transform: uppercase;
      font-size: 10.5pt;
    }

    /* Footer Otensitas */
    .dokumen-footer-note {
      position: absolute;
      bottom: 10mm;
      left: 22mm;
      right: 22mm;
      font-size: 8pt;
      color: #64748B;
      border-top: 1px dashed #CBD5E1;
      padding-top: 5px;
      font-family: sans-serif;
      display: flex;
      justify-content: space-between;
    }

    /* Print Styles */
    @media print {
      body {
        background: #FFFFFF !important;
        padding: 0 !important;
        margin: 0 !important;
      }

      .no-print {
        display: none !important;
      }

      .a4-container {
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
      }

      [contenteditable="true"] {
        outline: none !important;
        background: transparent !important;
      }

      .table-matriks th {
        background-color: #E2E8F0 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }

      @page {
        size: A4 portrait;
        margin: 15mm 20mm 15mm 20mm;
      }
    }
  </style>
</head>
<body>

  <!-- Toolbar Aksi Dokumen -->
  <header class="toolbar-top no-print">
    <div class="toolbar-left">
      <a href="rkpdes.php" class="btn-action btn-back">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Portal
      </a>
      <span style="font-size: 14px; font-weight: 500;">
        <i class="fa-solid fa-file-pdf" style="color: #F87171;"></i> <?= htmlspecialchars($doc_item['nama']) ?>
      </span>
    </div>

    <div class="toolbar-right">
      <!-- Tombol Toggle Edit Teks Langsung -->
      <button type="button" class="btn-action btn-edit" onclick="toggleEditMode()" id="btnToggleEdit" title="Klik untuk mengedit langsung tulisan laporan di layar sebelum dicetak/diunduh">
        <i class="fa-solid fa-pen-to-square"></i> <span id="textToggleEdit">Edit Teks Laporan</span>
      </button>

      <!-- Tombol Toggle Stempel Digital -->
      <button type="button" class="btn-action" style="background: #4F46E5; color: #FFF;" onclick="toggleStempelLap()" id="btnStempelLap" title="Tampilkan/Sembunyikan Stempel & Paraf Digital">
        <i class="fa-solid fa-stamp"></i> Stempel Digital
      </button>

      <!-- Tombol Unduh PDF Asli via html2pdf -->
      <button type="button" class="btn-action btn-download-pdf" onclick="unduhPdfOtomatis()" id="btnDownloadPdf">
        <i class="fa-solid fa-download"></i> Unduh File PDF Resmi
      </button>

      <!-- Tombol Cetak / Simpan PDF Browser -->
      <button type="button" class="btn-action btn-print" onclick="window.print()">
        <i class="fa-solid fa-print"></i> Cetak / Simpan PDF (A4)
      </button>
    </div>
  </header>

  <!-- Kertas Surat Resmi Berstandar A4 -->
  <main class="a4-container" id="areaCetakDokumen">

    <!-- 1. KOP SURAT RESMI DESA BUMIREJO -->
    <?php if (file_exists(__DIR__ . '/assets/img/kop-surat-desa-bumirejo.jpg')): ?>
      <img src="assets/img/kop-surat-desa-bumirejo.jpg" alt="Kop Surat Resmi Pemerintah Desa Bumirejo" class="kop-banner">
    <?php else: ?>
      <div style="text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 16px;">
        <h3 style="font-size: 14pt; margin: 0;">PEMERINTAH KABUPATEN MAGELANG</h3>
        <h3 style="font-size: 13pt; margin: 0;">KECAMATAN MUNGKID</h3>
        <h2 style="font-size: 16pt; margin: 0; font-weight: bold;">DESA BUMIREJO</h2>
        <p style="font-size: 9.5pt; margin: 0;">Jl. Soekarno Hatta KM 03 Drojogan, Bumirejo 56512 Telp +62 811-6012-012</p>
      </div>
    <?php endif; ?>

    <!-- 2. JUDUL DOKUMEN & NOMOR -->
    <div class="dokumen-header-box">
      <div class="dokumen-judul editable-field"><?= $judul_utama ?></div>
      <div class="dokumen-subjudul editable-field"><?= $sub_judul ?></div>
      <div class="dokumen-nomor editable-field"><?= $nomor_dokumen ?></div>
    </div>

    <hr class="divider-double">

    <!-- 3. KONSIDERAN & PEMBUKA -->
    <p class="paragraf-resmi editable-field">
      Berdasarkan ketentuan Undang-Undang Nomor 6 Tahun 2014 tentang Desa serta Peraturan Menteri Dalam Negeri tentang Tata Kelola Keuangan dan Perencanaan Pembangunan Desa, Pemerintah Desa Bumirejo bersama Badan Permusyawaratan Desa (BPD) menetapkan dokumen laporan publik penyelenggaraan urusan pemerintahan dan program prioritas pembangunan desa.
    </p>

    <p class="paragraf-tanpa-indent editable-field" style="font-weight: bold; margin-top: 10px; margin-bottom: 6px;">
      Matriks Realisasi Program Prioritas Pembangunan & Penyelenggaraan Desa:
    </p>

    <!-- 4. TABEL MATRIKS KEGIATAN -->
    <table class="table-matriks">
      <thead>
        <tr>
          <th style="width: 5%;">No</th>
          <th style="width: 25%;">Bidang / Klasifikasi</th>
          <th style="width: 32%;">Uraian Kegiatan / Sasaran</th>
          <th style="width: 15%;">Lokasi</th>
          <th style="width: 13%;">Pagu Anggaran</th>
          <th style="width: 10%;">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($program_kerja as $row): ?>
          <tr>
            <td class="center editable-field"><?= $row['no'] ?></td>
            <td class="bold editable-field"><?= htmlspecialchars($row['bidang']) ?></td>
            <td class="editable-field"><?= htmlspecialchars($row['kegiatan']) ?></td>
            <td class="editable-field"><?= htmlspecialchars($row['lokasi']) ?></td>
            <td class="bold editable-field" style="text-align: right;"><?= htmlspecialchars($row['anggaran']) ?></td>
            <td class="center editable-field" style="font-size: 8pt; font-weight: bold; color: #166534;">
              <?= htmlspecialchars($row['realisasi']) ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- Tombol Tambah Baris Interaktif -->
    <button type="button" class="btn-add-row no-print" onclick="tambahBarisMatriks()" id="btnAddRow" style="display: none;">
      <i class="fa-solid fa-plus"></i> Tambah Baris Kegiatan
    </button>

    <!-- 5. KETERANGAN PENUTUP -->
    <p class="paragraf-resmi editable-field" style="margin-top: 12px;">
      Demikian dokumen laporan resmi ini dipublikasikan secara terbuka melalui Portal Informasi Publik Desa Bumirejo sebagai bentuk akuntabilitas, transparansi anggaran, dan pertanggungjawaban penyelenggaraan tata kelola pemerintahan desa kepada segenap masyarakat.
    </p>

    <!-- 6. BLOK PENGESAHAN TANDA TANGAN + QR VERIFIKASI -->
    <div class="ttd-container" style="justify-content: space-between; align-items: flex-end;">
      <div id="qrLapWrap" style="text-align: center; padding: 4px 8px; border: 1px solid #CBD5E1; border-radius: 4px; background: #FFF;">
        <div id="qrLapBox" style="display: inline-block;"></div>
        <div style="font-size: 7pt; color: #334155; font-family: sans-serif; margin-top: 2px;">Scan Verifikasi Dokumen</div>
      </div>
      <div class="ttd-box">
        <div class="editable-field">Bumirejo, <?= $tgl_hari_ini ?></div>
        <div class="editable-field" style="font-weight: bold; margin-top: 2px;">Kepala Desa <?= htmlspecialchars($desa_config['nama_desa'] ?? 'Bumirejo') ?></div>
        <div class="ttd-space" style="display: flex; align-items: center; justify-content: center;">
          <span class="stempel-placeholder" id="lapTtdFisik">[Cap Stempel &amp; Tanda Tangan]</span>
          <div id="lapTtdDigital" style="display: none; position: relative; width: 170px; height: 60px; align-items: center; justify-content: center;">
            <svg viewBox="0 0 120 120" style="width: 60px; height: 60px; position: absolute; left: 4px; top: 0; opacity: 0.78;">
              <circle cx="60" cy="60" r="54" fill="none" stroke="#1E3A8A" stroke-width="3"/>
              <circle cx="60" cy="60" r="46" fill="none" stroke="#1E3A8A" stroke-width="1.2"/>
              <text x="60" y="34" text-anchor="middle" font-size="9" font-weight="bold" fill="#1E3A8A" font-family="sans-serif">PEMERINTAH DESA</text>
              <text x="60" y="64" text-anchor="middle" font-size="11" font-weight="bold" fill="#1E3A8A" font-family="sans-serif">BUMIREJO</text>
              <text x="60" y="92" text-anchor="middle" font-size="8.5" font-weight="bold" fill="#1E3A8A" font-family="sans-serif">KEC. MUNGKID</text>
            </svg>
            <svg viewBox="0 0 160 70" style="width: 125px; height: 52px; position: relative; z-index: 2;">
              <path d="M25,52 C35,20 48,14 54,48 C58,28 72,18 76,45 C86,32 104,26 116,42 C125,38 135,36 146,38" fill="none" stroke="#0F172A" stroke-width="2.4" stroke-linecap="round"/>
              <path d="M18,58 Q85,48 148,54" fill="none" stroke="#0F172A" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
          </div>
        </div>
        <div class="ttd-nama editable-field"><?= htmlspecialchars($desa_config['kades_nama'] ?? 'MUHAMMAD NUR') ?></div>
      </div>
    </div>

    <!-- 7. FOOTER IDENTITAS ELEKTRONIK -->
    <div class="dokumen-footer-note no-print">
      <span>Portal Resmi Desa Bumirejo (desabumirejo.infinityfreeapp.com)</span>
      <span>Halaman 1 dari 1 — Standar Format Dokumen A4 Resmi</span>
    </div>

  </main>

  <script>
    let isEditing = false;

    // Toggle Mode Edit Langsung
    function toggleEditMode() {
      isEditing = !isEditing;
      const fields = document.querySelectorAll('.editable-field');
      const btn = document.getElementById('btnToggleEdit');
      const text = document.getElementById('textToggleEdit');
      const btnAdd = document.getElementById('btnAddRow');

      fields.forEach(el => {
        el.setAttribute('contenteditable', isEditing ? 'true' : 'false');
      });

      if (btnAdd) {
        btnAdd.style.display = isEditing ? 'inline-flex' : 'none';
      }

      if (isEditing) {
        btn.style.backgroundColor = '#16A34A';
        btn.innerHTML = '<i class="fa-solid fa-lock"></i> <span id="textToggleEdit">Kunci Teks (Selesai)</span>';
      } else {
        btn.style.backgroundColor = '#D97706';
        btn.innerHTML = '<i class="fa-solid fa-pen-to-square"></i> <span id="textToggleEdit">Edit Teks Laporan</span>';
      }
    }

    // Tambah Baris Matriks Dinamis
    function tambahBarisMatriks() {
      const tbody = document.querySelector('.table-matriks tbody');
      if (!tbody) return;
      const rowCount = tbody.querySelectorAll('tr').length + 1;
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="center editable-field" contenteditable="${isEditing}">${rowCount}</td>
        <td class="bold editable-field" contenteditable="${isEditing}">Bidang Baru</td>
        <td class="editable-field" contenteditable="${isEditing}">Uraian kegiatan pembangunan baru</td>
        <td class="editable-field" contenteditable="${isEditing}">Dusun Bumirejo</td>
        <td class="bold editable-field" style="text-align: right;" contenteditable="${isEditing}">Rp 50.000.000</td>
        <td class="center editable-field" style="font-size: 8pt; font-weight: bold; color: #166534;" contenteditable="${isEditing}">Rencana</td>
      `;
      tbody.appendChild(tr);
    }

    // Generator PDF Otomatis Menggunakan html2pdf.js
    function unduhPdfOtomatis() {
      // Jika mode edit sedang aktif, kunci dulu agar outline tidak ikut tercetak
      if (isEditing) {
        toggleEditMode();
      }

      const btn = document.getElementById('btnDownloadPdf');
      const originalText = btn.innerHTML;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyiapkan PDF...';
      btn.disabled = true;

      const element = document.getElementById('areaCetakDokumen');
      const opt = {
        margin:       [10, 12, 10, 12],
        filename:     '<?= $safe_filename ?>',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true, logging: false },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
      };

      html2pdf().set(opt).from(element).save().then(function() {
        btn.innerHTML = originalText;
        btn.disabled = false;
      }).catch(function(err) {
        btn.innerHTML = originalText;
        btn.disabled = false;
        // Fallback langsung ke dialog cetak jika html2pdf gagal
        window.print();
      });
    }

    // QR Verifikasi Dokumen Publik
    (function initLapQr() {
      const qrEl = document.getElementById('qrLapBox');
      if (qrEl && typeof QRCode !== 'undefined') {
        const basePath = window.location.href.substring(0, window.location.href.lastIndexOf('/') + 1);
        const verifyUrl = basePath + 'verifikasi-surat.php?tipe=dokumen&sub=<?= urlencode($tipe) ?>&id=<?= (int)$id ?>';
        new QRCode(qrEl, {
          text: verifyUrl,
          width: 60,
          height: 60,
          colorDark: "#0F172A",
          colorLight: "#ffffff",
          correctLevel: QRCode.CorrectLevel.M
        });
      }
    })();

    let lapStempelAktif = false;
    function toggleStempelLap() {
      lapStempelAktif = !lapStempelAktif;
      document.getElementById('lapTtdFisik').style.display = lapStempelAktif ? 'none' : 'inline';
      document.getElementById('lapTtdDigital').style.display = lapStempelAktif ? 'flex' : 'none';
      document.getElementById('btnStempelLap').style.background = lapStempelAktif ? '#16A34A' : '#4F46E5';
    }

    // Jika parameter ?auto=1 ada di URL, langsung pemicu download otomatis
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('auto') === '1') {
      window.addEventListener('load', function() {
        setTimeout(unduhPdfOtomatis, 800);
      });
    }
  </script>
</body>
</html>
