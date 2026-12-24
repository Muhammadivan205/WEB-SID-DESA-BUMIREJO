<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : cetak-surat.php
 * Deskripsi   : Generator Template Surat Otomatis Berstandar Resmi Dinas Desa
 *               Terintegrasi dengan Layanan Surat Mandiri & Siteman Admin
 * ==============================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/data/db.php';

// Ambil data desa dan pamong (Kepala Desa) terpusat
$kades_nama = $desa_config['kades_nama'] ?? 'MUHAMMAD NUR';
if (empty($desa_config['kades_nama'])) {
    foreach (($desa_db['aparatur'] ?? []) as $ap) {
        if (stripos($ap['jabatan'] ?? '', 'Kepala Desa') !== false) {
            $kades_nama = $ap['nama'];
            break;
        }
    }
}

// Map jenis surat
$daftar_jenis_surat = [
    'SKTK'     => 'Surat Keterangan Tanggungan Keluarga',
    'SKU'      => 'Surat Keterangan Usaha (SKU)',
    'SKD'      => 'Surat Keterangan Domisili',
    'SKTM'     => 'Surat Keterangan Tidak Mampu (SKTM)',
    'SKCK'     => 'Surat Pengantar Catatan Kepolisian (SKCK)',
    'SKPN'     => 'Surat Pengantar Nikah (N1-N4)',
    'SKL'      => 'Surat Keterangan Kelahiran',
    'SKM'      => 'Surat Keterangan Kematian',
    'SKBN'     => 'Surat Keterangan Belum Menikah',
    'SKP'      => 'Surat Keterangan Pindah',
    'SKPH'     => 'Surat Keterangan Penghasilan',
    'SKAW'     => 'Surat Keterangan Ahli Waris',
    'SKU_UMUM' => 'Surat Keterangan Umum / Lainnya'
];

// Cari data berdasarkan ID permohonan atau autofill_nik dari database penduduk
$id_surat = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$autofill_nik = trim($_GET['autofill_nik'] ?? '');
$autofill_warga = null;
$autofill_keluarga = [];
$surat_data = null;
if ($id_surat > 0 && !empty($desa_db['permohonan_surat'])) {
    foreach ($desa_db['permohonan_surat'] as $item) {
        if ($item['id'] === $id_surat) {
            $surat_data = $item;
            break;
        }
    }
} elseif ($autofill_nik !== '') {
    $penduduk_json = __DIR__ . '/data/penduduk.json';
    if (file_exists($penduduk_json)) {
        $all_warga = json_decode(file_get_contents($penduduk_json), true) ?: [];
        foreach ($all_warga as $w) {
            if (($w['nik'] ?? '') === $autofill_nik) {
                $autofill_warga = $w;
                break;
            }
        }
        if (!$autofill_warga) {
            foreach ($all_warga as $w) {
                if (stripos(($w['nik'] ?? '') . ' ' . ($w['nama'] ?? ''), $autofill_nik) !== false) {
                    $autofill_warga = $w;
                    break;
                }
            }
        }
        if ($autofill_warga && !empty($autofill_warga['no_kk'])) {
            $kk_target = $autofill_warga['no_kk'];
            $no_kel = 1;
            foreach ($all_warga as $w) {
                if (($w['no_kk'] ?? '') === $kk_target) {
                    $autofill_keluarga[] = [
                        'no'         => $no_kel++,
                        'nama'       => $w['nama'] ?? '',
                        'hubungan'   => $w['hubungan'] ?? '-',
                        'ttl'        => trim(($w['tempat_lahir'] ?? '') . ' ' . ($w['tanggal_lahir'] ?? '')),
                        'pekerjaan'  => $w['pekerjaan'] ?? '-',
                        'pendidikan' => $w['pendidikan'] ?? '-'
                    ];
                }
            }
        }
    }
}

// Jika ada aksi POST untuk menyimpan update surat dari generator
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['simpan_surat']) && !empty($_SESSION['siteman_admin'])) {
    $target_id = (int)($_POST['id'] ?? 0);
    $nomor_baru = trim($_POST['nomor_surat'] ?? '');
    $status_baru = trim($_POST['status'] ?? 'Siap Diambil');
    $catatan_baru = trim($_POST['catatan'] ?? '');

    // Simpan ke database jika id ada
    if ($target_id > 0 && !empty($desa_db['permohonan_surat'])) {
        foreach ($desa_db['permohonan_surat'] as &$s) {
            if ($s['id'] === $target_id) {
                $s['nomor_surat'] = $nomor_baru;
                $s['status'] = $status_baru;
                if (!empty($catatan_baru)) {
                    $s['catatan'] = $catatan_baru;
                }
                if (isset($_POST['anggota_nama']) && is_array($_POST['anggota_nama'])) {
                    $new_anggota = [];
                    foreach ($_POST['anggota_nama'] as $idx => $nama_ang) {
                        if (trim($nama_ang) !== '') {
                            $new_anggota[] = [
                                'no'         => $idx + 1,
                                'nama'       => trim($nama_ang),
                                'hubungan'   => trim($_POST['anggota_hubungan'][$idx] ?? ''),
                                'ttl'        => trim($_POST['anggota_ttl'][$idx] ?? ''),
                                'pekerjaan'  => trim($_POST['anggota_pekerjaan'][$idx] ?? ''),
                                'pendidikan' => trim($_POST['anggota_pendidikan'][$idx] ?? '')
                            ];
                        }
                    }
                    $s['anggota_keluarga'] = $new_anggota;
                }
                break;
            }
        }
        save_db_data($desa_db);
        $_SESSION['flash_msg'] = 'Dokumen surat berhasil disimpan ke database!';
        header("Location: cetak-surat.php?id=" . $target_id . "&saved=1");
        exit;
    }
}

// Simpan perubahan langsung dari editor layar
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['simpan_edit_layar'])) {
    $target_id = (int)($_POST['id'] ?? 0);
    if ($target_id > 0 && !empty($desa_db['permohonan_surat'])) {
        foreach ($desa_db['permohonan_surat'] as &$s) {
            if ($s['id'] === $target_id) {
                $no_raw = trim($_POST['nomor_surat_edit'] ?? '');
                $no_raw = preg_replace('/^No\s*:\s*/i', '', $no_raw);
                if ($no_raw !== '') {
                    $s['nomor_surat'] = $no_raw;
                }
                $tgl_raw = trim($_POST['tanggal_surat_edit'] ?? '');
                $tgl_raw = preg_replace('/^Bumirejo,\s*/i', '', $tgl_raw);
                if ($tgl_raw !== '') {
                    $s['tanggal_surat'] = $tgl_raw;
                }
                $keluarga_json = $_POST['anggota_keluarga_json'] ?? '';
                $decoded_keluarga = json_decode($keluarga_json, true);
                if (is_array($decoded_keluarga)) {
                    $s['anggota_keluarga'] = $decoded_keluarga;
                }
                break;
            }
        }
        save_db_data($desa_db);
        header("Location: cetak-surat.php?id=" . $target_id . "&saved=1");
        exit;
    }
}

// Jenis surat terpilih (default SKTK sesuai lampiran)
$jenis_surat = $_GET['jenis'] ?? ($surat_data['jenis_surat'] ?? 'SKTK');

// Data dasar surat (otomatis dari permohonan atau default template lampiran)
if ($surat_data) {
    $nama_pemohon      = $surat_data['nama'] ?? '';
    $nik_pemohon       = $surat_data['nik'] ?? '';
    $jk_pemohon        = $surat_data['jenis_kelamin'] ?? 'LAKI-LAKI';
    $ttl_pemohon       = $surat_data['ttl'] ?? 'MAGELANG, -';
    $pekerjaan_pemohon = $surat_data['pekerjaan'] ?? 'WIRASWASTA';
    $agama_pemohon     = $surat_data['agama'] ?? 'ISLAM';
    $dusun_pemohon     = $surat_data['dusun'] ?? 'Dusun Bumirejo';
    $alamat_pemohon    = !empty($surat_data['alamat']) ? $surat_data['alamat'] : ($dusun_pemohon . ', Desa Bumirejo, Kec. Mungkid, Kab. Magelang');
    $keperluan         = $surat_data['keperluan'] ?? '';
    $no_wa             = $surat_data['no_wa'] ?? '';
} elseif ($autofill_warga) {
    $nama_pemohon      = $autofill_warga['nama'] ?? '';
    $nik_pemohon       = $autofill_warga['nik'] ?? '';
    $jk_pemohon        = $autofill_warga['jk'] ?? 'LAKI-LAKI';
    $ttl_pemohon       = trim(($autofill_warga['tempat_lahir'] ?? 'MAGELANG') . ', ' . ($autofill_warga['tanggal_lahir'] ?? '-'));
    $pekerjaan_pemohon = $autofill_warga['pekerjaan'] ?? '-';
    $agama_pemohon     = $autofill_warga['agama'] ?? 'ISLAM';
    $dusun_pemohon     = !empty($autofill_warga['dusun']) ? ('Dusun ' . $autofill_warga['dusun']) : 'Dusun Bumirejo';
    $rt_w              = $autofill_warga['rt'] ?? '';
    $rw_w              = $autofill_warga['rw'] ?? '';
    $alamat_raw        = trim($autofill_warga['alamat'] ?? '');
    $alamat_pemohon    = ($alamat_raw !== '' ? $alamat_raw : $dusun_pemohon)
                       . ($rt_w !== '' ? ', RT ' . $rt_w : '')
                       . ($rw_w !== '' ? '/RW ' . $rw_w : '')
                       . ', DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG';
    $keperluan         = 'Kelengkapan administrasi warga Desa Bumirejo';
    $no_wa             = '';
} else {
    $nama_pemohon      = 'AGUS HARIYADI';
    $nik_pemohon       = '3308091509770004';
    $jk_pemohon        = 'LAKI-LAKI';
    $ttl_pemohon       = 'MAGELANG, 15 SEPTEMBER 1977';
    $pekerjaan_pemohon = 'WIRASWASTA';
    $agama_pemohon     = 'ISLAM';
    $dusun_pemohon     = 'Dusun Pedak';
    $alamat_pemohon    = 'DSN PEDAK, RT 003, RW 008 BUMIREJO, KEC. MUNGKID, KAB. MAGELANG';
    $keperluan         = 'Kelengkapan administrasi beasiswa pendidikan dan data tanggungan keluarga';
    $no_wa             = '081392811510';
}

// Format Nomor Surat Sesuai Permintaan: B / 140 / 01 / 12 / 2026 (mulai dari 01)
$tahun_surat = date('Y');
$bulan_surat = '12'; // Sesuai format dinas surat desa Bumirejo
$urutan = $surat_data['id'] ?? 1;
$no_urut_default = str_pad((string)$urutan, 2, '0', STR_PAD_LEFT);
$nomor_surat = $surat_data['nomor_surat'] ?? ("B / 140 / " . $no_urut_default . " / " . $bulan_surat . " / " . $tahun_surat);

// Tanggal Surat Otomatis Tanggal Hari Ini (bahasa Indonesia)
$bulan_indo = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];
$tgl_sekarang_indo = date('j') . ' ' . ($bulan_indo[(int)date('n')] ?? '') . ' ' . date('Y');
$tanggal_surat = $_GET['tgl'] ?? ($surat_data['tanggal_surat'] ?? $tgl_sekarang_indo);

// Anggota Keluarga untuk Surat Tanggungan Keluarga
$anggota_keluarga = !empty($surat_data['anggota_keluarga']) ? $surat_data['anggota_keluarga'] : (!empty($autofill_keluarga) ? $autofill_keluarga : [
    [
        'no' => 1,
        'nama' => 'AGUS HARIYADI',
        'hubungan' => 'AYAH',
        'ttl' => 'MAGELANG 15-09-1977',
        'pekerjaan' => 'WIRASWASTA',
        'pendidikan' => 'SLTA/SEDERAJAT'
    ],
    [
        'no' => 2,
        'nama' => 'INDARWATI',
        'hubungan' => 'IBU',
        'ttl' => 'MAGELANG 19-11-1984',
        'pekerjaan' => 'MENGURUS RUMAH TANGGA',
        'pendidikan' => 'SLTA/SEDERAJAT'
    ],
    [
        'no' => 3,
        'nama' => 'KHALISA RIZQI KHAIRUNISSA',
        'hubungan' => 'ANAK',
        'ttl' => 'MAGELANG 02-11-2006',
        'pekerjaan' => 'PELAJAR/MAHASISWA',
        'pendidikan' => 'SLTA/SEDERAJAT'
    ],
    [
        'no' => 4,
        'nama' => 'KHAIRINA LAYLA MAGHFIRATUNNISSA',
        'hubungan' => 'ANAK',
        'ttl' => 'MAGELANG 15-12-2008',
        'pekerjaan' => 'PELAJAR/MAHASISWA',
        'pendidikan' => 'SLTA/SEDERAJAT'
    ],
    [
        'no' => 5,
        'nama' => 'MUHAMMAD FADHGHAM PUTRA AL BANNA',
        'hubungan' => 'ANAK',
        'ttl' => 'MAGELANG 19-12-2012',
        'pekerjaan' => 'PELAJAR/MAHASISWA',
        'pendidikan' => 'BELUM TAMAT SD/SEDERAJAT'
    ],
    [
        'no' => 6,
        'nama' => 'UWAIS AL QORNI',
        'hubungan' => 'ANAK',
        'ttl' => 'BANTUL 15-09-2020',
        'pekerjaan' => 'BELUM SEKOLAH',
        'pendidikan' => 'BELUM BEKERJA'
    ]
]);

// Siapkan tautan WhatsApp kirim notifikasi siap ambil
$clean_wa = preg_replace('/[^0-9]/', '', $no_wa);
if (substr($clean_wa, 0, 1) === '0') {
    $clean_wa = '62' . substr($clean_wa, 1);
}
$pesan_wa = "Halo Bapak/Ibu " . $nama_pemohon . ", permohonan " . ($daftar_jenis_surat[$jenis_surat] ?? 'Surat') . " Anda dengan Nomor: " . $nomor_surat . " telah selesai diproses dan siap diambil di Balai Desa Bumirejo pada jam pelayanan. Terima kasih.";
$wa_url = "https://wa.me/" . $clean_wa . "?text=" . urlencode($pesan_wa);
?>
<!DOCTYPE html>
<html lang="id" class="notranslate">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="google" content="notranslate">
  <title><?= htmlspecialchars($daftar_jenis_surat[$jenis_surat] ?? 'Surat Keterangan') ?> - <?= htmlspecialchars($nama_pemohon) ?></title>
  <link rel="icon" type="image/png" href="assets/img/logo-magelang.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <style>
    /* Reset & Base Styles */
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #525659;
      font-family: 'Times New Roman', Times, serif;
      color: #000000;
      line-height: 1.35;
      padding-top: 60px;
      padding-bottom: 50px;
    }

    /* Toolbar Aksi Atas (Layar Only) */
    .action-toolbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 54px;
      background-color: #1E293B;
      color: #FFFFFF;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 1.25rem;
      z-index: 9999;
      box-shadow: 0 2px 10px rgba(0,0,0,0.3);
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    .toolbar-left, .toolbar-right {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .tool-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.45rem 0.85rem;
      font-size: 0.825rem;
      font-weight: 600;
      border-radius: 4px;
      text-decoration: none;
      cursor: pointer;
      border: 1px solid transparent;
      transition: all 0.15s ease-in-out;
    }

    .btn-print { background-color: #2563EB; color: #FFFFFF; }
    .btn-print:hover { background-color: #1D4ED8; }
    .btn-wa { background-color: #16A34A; color: #FFFFFF; }
    .btn-wa:hover { background-color: #15803D; }
    .btn-back { background-color: rgba(255,255,255,0.12); color: #FFFFFF; border-color: rgba(255,255,255,0.2); }
    .btn-back:hover { background-color: rgba(255,255,255,0.2); }
    .btn-edit { background-color: #D97706; color: #FFFFFF; }
    .btn-edit:hover { background-color: #B45309; }

    /* Kertas Surat Berstandar A4 */
    .surat-container {
      width: 210mm;
      min-height: 297mm;
      margin: 15px auto;
      background: #FFFFFF;
      padding: 15mm 20mm 20mm 20mm;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
      position: relative;
    }

    /* Kop Surat Banner Resmi */
    .kop-banner {
      width: 100%;
      height: auto;
      max-height: 140px;
      object-fit: contain;
      display: block;
      margin-bottom: 12px;
    }

    /* Alternatif Kop HTML Presisi */
    .kop-html {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 18px;
      padding-bottom: 8px;
      border-bottom: 3px double #000000;
      margin-bottom: 16px;
    }

    .kop-html img {
      width: 75px;
      height: auto;
    }

    .kop-html-text {
      text-align: center;
      flex: 1;
    }

    .kop-html-text h3 {
      font-size: 15pt;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      line-height: 1.15;
    }

    .kop-html-text h2 {
      font-size: 19pt;
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 1px;
      line-height: 1.15;
      margin: 2px 0;
    }

    .kop-html-text p {
      font-size: 9pt;
      font-weight: normal;
      font-style: italic;
      margin-top: 2px;
      line-height: 1.2;
    }

    /* Judul & Nomor Surat */
    .judul-surat-box {
      text-align: center;
      margin: 16px 0 16px 0;
    }

    .judul-surat {
      font-size: 13pt;
      font-weight: bold;
      text-decoration: underline;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .nomor-surat {
      font-size: 11pt;
      font-weight: bold;
      margin-top: 4px;
    }

    /* Teks Pembuka */
    .pembuka {
      font-size: 11pt;
      text-align: justify;
      margin-bottom: 12px;
      text-indent: 0;
      line-height: 1.4;
    }

    /* Tabel Biodata Pemohon */
    .table-bio {
      width: 100%;
      font-size: 11pt;
      margin-bottom: 12px;
      border-collapse: collapse;
    }

    .table-bio td {
      padding: 3px 0;
      vertical-align: top;
    }

    .table-bio td.label {
      width: 180px;
    }

    .table-bio td.separator {
      width: 15px;
      text-align: center;
    }

    /* Tabel Anggota Keluarga (Untuk SKTK) */
    .table-keluarga {
      width: 100%;
      border-collapse: collapse;
      font-size: 9.5pt;
      margin: 12px 0 16px 0;
    }

    .table-keluarga th, 
    .table-keluarga td {
      border: 1px solid #000000;
      padding: 5px 6px;
      text-align: left;
      vertical-align: middle;
    }

    .table-keluarga th {
      background-color: #E2E8F0;
      font-weight: bold;
      text-align: center;
      text-transform: uppercase;
      font-size: 9pt;
    }

    .table-keluarga td.center {
      text-align: center;
    }

    /* Teks Penutup */
    .penutup {
      font-size: 11pt;
      text-align: justify;
      margin-top: 14px;
      margin-bottom: 25px;
      line-height: 1.4;
    }

    /* Bagian Tanda Tangan */
    .tanda-tangan-box {
      width: 100%;
      display: flex;
      justify-content: flex-end;
      margin-top: 20px;
    }

    .ttd-kanan {
      width: 250px;
      text-align: center;
      font-size: 11pt;
    }

    .ttd-ruang {
      height: 75px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .stempel-desa {
      position: absolute;
      width: 85px;
      opacity: 0.85;
      transform: rotate(-8deg);
      pointer-events: none;
    }

    .ttd-nama {
      font-weight: bold;
      text-decoration: underline;
      text-transform: uppercase;
      font-size: 11pt;
    }

    /* Mode Edit Helper */
    [contenteditable="true"] {
      outline: 1px dashed #3B82F6;
      background-color: rgba(59, 130, 246, 0.05);
      border-radius: 2px;
    }

    .btn-add-row {
      display: inline-block;
      margin-top: 4px;
      padding: 3px 8px;
      font-size: 8pt;
      background: #F1F5F9;
      border: 1px solid #94A3B8;
      border-radius: 3px;
      cursor: pointer;
      font-family: sans-serif;
    }

    /* =========================================================================
       MEDIA PRINT (CETAK KE KERTAS / PDF)
       ========================================================================= */
    @media print {
      body {
        background: #FFFFFF !important;
        padding: 0 !important;
        margin: 0 !important;
      }

      .no-print {
        display: none !important;
      }

      .surat-container {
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

      .table-keluarga th {
        background-color: #EEEEEE !important;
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

  <!-- Floating Toolbar Aksi Operator -->
  <header class="action-toolbar no-print">
    <div class="toolbar-left">
      <a href="siteman.php?tab=surat" class="tool-btn btn-back">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Panel Admin
      </a>
      <span style="color: #94A3B8; font-size: 0.8rem; margin-left: 0.5rem;">
        Template: <strong><?= htmlspecialchars($daftar_jenis_surat[$jenis_surat] ?? 'Surat Keterangan') ?></strong>
      </span>
    </div>

    <div class="toolbar-right">
      <!-- Autofill Warga dari Database Penduduk -->
      <?php if ($id_surat === 0): ?>
        <form method="GET" action="cetak-surat.php" style="display: inline-flex; align-items: center; gap: 0.25rem;">
          <input type="hidden" name="jenis" value="<?= htmlspecialchars($jenis_surat) ?>">
          <input type="text" name="autofill_nik" value="<?= htmlspecialchars($autofill_nik) ?>" placeholder="Cari NIK / Nama Warga..." style="padding: 0.38rem 0.6rem; font-size: 0.8rem; border-radius: 4px; background: #1E293B; color: #FFF; border: 1px solid #475569; width: 175px;">
          <button type="submit" class="tool-btn" style="background: #0284C7; color: #FFF; padding: 0.4rem 0.65rem;" title="Isi otomatis biodata & anggota KK dari database penduduk">
            <i class="fa-solid fa-magnifying-glass"></i> Isi
          </button>
        </form>
      <?php endif; ?>

      <!-- Selector Ganti Template Surat -->
      <form method="GET" action="cetak-surat.php" style="display: inline-flex; align-items: center; gap: 0.35rem;">
        <?php if ($id_surat > 0 && !empty($_SESSION['siteman_admin'])): ?>
          <input type="hidden" name="id" value="<?= $id_surat ?>">
        <?php elseif ($autofill_nik !== ''): ?>
          <input type="hidden" name="autofill_nik" value="<?= htmlspecialchars($autofill_nik) ?>">
        <?php endif; ?>
        <select name="jenis" onchange="this.form.submit()" style="padding: 0.4rem 0.6rem; font-size: 0.8rem; border-radius: 4px; background: #334155; color: #FFF; border: 1px solid #475569;">
          <?php foreach ($daftar_jenis_surat as $kode => $label): ?>
            <option value="<?= $kode ?>" <?= $jenis_surat === $kode ? 'selected' : '' ?>>
              <?= htmlspecialchars($label) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>

      <!-- Toggle Edit Langsung -->
      <button type="button" class="tool-btn btn-edit" onclick="toggleEditMode()" id="btnToggleEdit" title="Klik untuk mengedit langsung tulisan surat di layar">
        <i class="fa-solid fa-pen-to-square"></i> <span id="textToggleEdit">Edit Teks</span>
      </button>

      <?php if ($id_surat > 0 && !empty($_SESSION['siteman_admin'])): ?>
      <!-- Simpan Editan ke Database -->
      <form method="POST" action="cetak-surat.php?id=<?= $id_surat ?>" id="formSimpanEditLayar" style="display: inline;">
        <input type="hidden" name="simpan_edit_layar" value="1">
        <input type="hidden" name="id" value="<?= $id_surat ?>">
        <input type="hidden" name="nomor_surat_edit" id="hiddenNomorSurat">
        <input type="hidden" name="tanggal_surat_edit" id="hiddenTanggalSurat">
        <input type="hidden" name="anggota_keluarga_json" id="hiddenAnggotaJson">
        <button type="button" class="tool-btn" style="background-color: #0F766E; color: #FFF;" onclick="simpanEditanKeDb()" title="Simpan nomor, tanggal, dan tabel yang diedit ke database">
          <i class="fa-solid fa-floppy-disk"></i> Simpan
        </button>
      </form>
      <?php endif; ?>

      <!-- Toggle Stempel & TTD Digital -->
      <button type="button" class="tool-btn" style="background-color: #4F46E5; color: #FFF;" onclick="toggleStempelDigital()" id="btnToggleStempel" title="Tampilkan/Sembunyikan Stempel & Paraf Digital">
        <i class="fa-solid fa-stamp"></i> <span id="textToggleStempel">Stempel Digital</span>
      </button>

      <!-- Tombol WhatsApp Pemohon -->
      <a href="<?= $wa_url ?>" target="_blank" class="tool-btn btn-wa" title="Kirim Notifikasi Surat Siap Ambil ke WA Pemohon">
        <i class="fa-brands fa-whatsapp"></i> Chat Pemohon
      </a>

      <!-- Tombol Download PDF Langsung -->
      <button type="button" class="tool-btn" style="background-color: #DC2626; color: #FFF;" onclick="downloadPdfSurat()" id="btnDownloadPdf" title="Download langsung sebagai file PDF">
        <i class="fa-solid fa-file-pdf"></i> Download PDF
      </button>

      <!-- Tombol Cetak Dokumen -->
      <button type="button" class="tool-btn btn-print" onclick="window.print()" title="Cetak langsung ke Printer">
        <i class="fa-solid fa-print"></i> Cetak
      </button>
    </div>
  </header>

  <!-- Kertas Surat Resmi Berstandar A4 -->
  <div class="surat-container" id="suratArea">

    <!-- 1. KOP SURAT RESMI -->
    <!-- Jika file kop banner ada, tampilkan sebagai banner resmi tajam -->
    <?php if (file_exists(__DIR__ . '/assets/img/kop-surat-desa-bumirejo.jpg')): ?>
      <img src="assets/img/kop-surat-desa-bumirejo.jpg" alt="Kop Surat Resmi Pemerintah Desa Bumirejo" class="kop-banner">
    <?php else: ?>
      <!-- Fallback ke Kop HTML bergaris ganda resmi -->
      <div class="kop-html">
        <img src="assets/img/logo-magelang.png" alt="Logo Pemkab Magelang">
        <div class="kop-html-text">
          <h3>PEMERINTAH KABUPATEN MAGELANG</h3>
          <h3>KECAMATAN MUNGKID</h3>
          <h2>DESA BUMIREJO</h2>
          <p>Sekretariat : Jl. Soekarno Hatta KM 02, Drojogan Telp +62 811-6012-012 Kode Pos 56512</p>
        </div>
      </div>
    <?php endif; ?>

    <!-- 2. JUDUL DAN NOMOR SURAT -->
    <div class="judul-surat-box">
      <div class="judul-surat editable-field">
        <?php if ($jenis_surat === 'SKTK'): ?>
          SURAT KETERANGAN TANGGUNGAN KELUARGA
        <?php elseif ($jenis_surat === 'SKU'): ?>
          SURAT KETERANGAN USAHA
        <?php elseif ($jenis_surat === 'SKCK'): ?>
          SURAT PENGANTAR CATATAN KEPOLISIAN
        <?php elseif ($jenis_surat === 'SKTM'): ?>
          SURAT KETERANGAN TIDAK MAMPU
        <?php elseif ($jenis_surat === 'SKD'): ?>
          SURAT KETERANGAN DOMISILI
        <?php elseif ($jenis_surat === 'SKBN'): ?>
          SURAT KETERANGAN BELUM MENIKAH
        <?php else: ?>
          SURAT KETERANGAN
        <?php endif; ?>
      </div>
      <div class="nomor-surat editable-field" id="elNomorSurat">
        No: <?= htmlspecialchars($nomor_surat) ?>
      </div>
    </div>

    <!-- 3. PARAGRAF PEMBUKA -->
    <div class="pembuka editable-field">
      Yang bertanda tangan di bawah ini Kepala Desa Bumirejo, Kecamatan Mungkid, Kabupaten Magelang, dengan ini menerangkan bahwa:
    </div>

    <!-- 4. DATA IDENTITAS PEMOHON -->
    <table class="table-bio">
      <tr>
        <td class="label">Nama</td>
        <td class="separator">:</td>
        <td class="editable-field" style="font-weight: bold;"><?= htmlspecialchars(strtoupper($nama_pemohon)) ?></td>
      </tr>
      <tr>
        <td class="label">NIK</td>
        <td class="separator">:</td>
        <td class="editable-field"><?= htmlspecialchars($nik_pemohon) ?></td>
      </tr>
      <tr>
        <td class="label">Jenis kelamin</td>
        <td class="separator">:</td>
        <td class="editable-field"><?= htmlspecialchars(strtoupper($jk_pemohon)) ?></td>
      </tr>
      <tr>
        <td class="label">Tempat, Tgl lahir</td>
        <td class="separator">:</td>
        <td class="editable-field"><?= htmlspecialchars(strtoupper($ttl_pemohon)) ?></td>
      </tr>
      <tr>
        <td class="label">Pekerjaan</td>
        <td class="separator">:</td>
        <td class="editable-field"><?= htmlspecialchars(strtoupper($pekerjaan_pemohon)) ?></td>
      </tr>
      <tr>
        <td class="label">Agama</td>
        <td class="separator">:</td>
        <td class="editable-field"><?= htmlspecialchars(strtoupper($agama_pemohon)) ?></td>
      </tr>
      <tr>
        <td class="label">Alamat</td>
        <td class="separator">:</td>
        <td class="editable-field"><?= htmlspecialchars(strtoupper($alamat_pemohon)) ?></td>
      </tr>
    </table>

    <!-- 5. KONTEN KHUSUS SESUAI JENIS SURAT -->
    <?php if ($jenis_surat === 'SKTK'): ?>
      <!-- KONTEN: SURAT KETERANGAN TANGGUNGAN KELUARGA (SESUAI DOKUMEN LAMPIRAN) -->
      <div class="editable-field" style="font-size: 11pt; margin-top: 6px; margin-bottom: 8px;">
        Adalah benar-benar warga penduduk Desa Bumirejo dan yang bersangkutan memiliki susunan anggota keluarga dalam tanggungan sebagai berikut:
      </div>

      <table class="table-keluarga" id="tabelKeluarga">
        <thead>
          <tr>
            <th style="width: 32px;">NO</th>
            <th>NAMA</th>
            <th style="width: 140px;">HUBUNGAN KELUARGA</th>
            <th style="width: 140px;">TANGGAL LAHIR</th>
            <th style="width: 130px;">PEKERJAAN</th>
            <th style="width: 140px;">PENDIDIKAN</th>
            <th class="no-print" style="width: 30px;">&times;</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($anggota_keluarga as $idx => $ang): ?>
            <tr>
              <td class="center"><?= $idx + 1 ?></td>
              <td class="editable-field" style="font-weight: 600;"><?= htmlspecialchars($ang['nama']) ?></td>
              <td class="editable-field center"><?= htmlspecialchars($ang['hubungan']) ?></td>
              <td class="editable-field center"><?= htmlspecialchars($ang['ttl']) ?></td>
              <td class="editable-field"><?= htmlspecialchars($ang['pekerjaan']) ?></td>
              <td class="editable-field"><?= htmlspecialchars($ang['pendidikan']) ?></td>
              <td class="no-print center">
                <button type="button" onclick="hapusBaris(this)" style="background: none; border: none; color: #DC2626; cursor: pointer;" title="Hapus Baris">&times;</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="no-print" style="margin-bottom: 15px;">
        <button type="button" class="btn-add-row" onclick="tambahBarisKeluarga()">
          <i class="fa-solid fa-plus"></i> Tambah Anggota Keluarga
        </button>
      </div>

    <?php elseif ($jenis_surat === 'SKU'): ?>
      <!-- KONTEN: SURAT KETERANGAN USAHA (SKU) -->
      <div class="editable-field" style="font-size: 11pt; line-height: 1.5; margin: 12px 0;">
        <p style="text-indent: 35px; margin-bottom: 8px;">
          Berdasarkan catatan register dan keterangan yang bersangkutan, orang tersebut di atas benar-benar adalah warga penduduk Desa Bumirejo yang berdomisili di <?= htmlspecialchars($dusun_pemohon) ?> dan saat ini memiliki usaha aktif sebagai berikut:
        </p>
        <div style="padding-left: 35px; margin-bottom: 8px;">
          <div>&bull; <strong>Nama / Jenis Usaha :</strong> <?= htmlspecialchars($keperluan ?: 'Usaha Perdagangan & Jasa') ?></div>
          <div>&bull; <strong>Lokasi Usaha :</strong> Wilayah Desa Bumirejo, Kec. Mungkid, Kab. Magelang</div>
          <div>&bull; <strong>Status Usaha :</strong> Aktif Berjalan</div>
        </div>
        <p style="text-indent: 35px;">
          Surat Keterangan Usaha ini diberikan kepada yang bersangkutan untuk keperluan <strong><?= htmlspecialchars(strtoupper($keperluan)) ?></strong>.
        </p>
      </div>

    <?php elseif ($jenis_surat === 'SKTM'): ?>
      <!-- KONTEN: SURAT KETERANGAN TIDAK MAMPU (SKTM) -->
      <div class="editable-field" style="font-size: 11pt; line-height: 1.5; margin: 12px 0;">
        <p style="text-indent: 35px; margin-bottom: 8px;">
          Berdasarkan data kependudukan dan peninjauan lapangan yang dilakukan oleh Pemerintah Desa Bumirejo, orang tersebut di atas benar-benar adalah warga penduduk Desa Bumirejo dan tergolong dalam keluarga <strong>TIDAK MAMPU / EKONOMI LEMAH</strong>.
        </p>
        <p style="text-indent: 35px;">
          Surat Keterangan Tidak Mampu ini dibuat untuk keperluan pengajuan: <strong><?= htmlspecialchars(strtoupper($keperluan)) ?></strong>.
        </p>
      </div>

    <?php elseif ($jenis_surat === 'SKCK'): ?>
      <!-- KONTEN: SURAT PENGANTAR SKCK -->
      <div class="editable-field" style="font-size: 11pt; line-height: 1.5; margin: 12px 0;">
        <p style="text-indent: 35px; margin-bottom: 8px;">
          Orang tersebut di atas adalah benar-benar warga penduduk Desa Bumirejo, berkelakuan baik, tidak sedang menjalani proses hukum, serta tidak pernah terlibat dalam tindakan kriminalitas maupun tindak pidana lainnya.
        </p>
        <p style="text-indent: 35px;">
          Surat Pengantar Catatan Kepolisian ini diterbitkan untuk melengkapi berkas permohonan SKCK di Kepolisian Sektor (Polsek) Mungkid guna keperluan: <strong><?= htmlspecialchars(strtoupper($keperluan)) ?></strong>.
        </p>
      </div>

    <?php elseif ($jenis_surat === 'SKPN'): ?>
      <!-- KONTEN: SURAT PENGANTAR NIKAH (N1-N4) -->
      <div class="editable-field" style="font-size: 11pt; line-height: 1.5; margin: 12px 0;">
        <p style="text-indent: 35px; margin-bottom: 8px;">
          Berdasarkan data administrasi kependudukan yang ada di Pemerintah Desa Bumirejo, orang tersebut di atas benar-benar warga penduduk Desa Bumirejo yang berstatus belum pernah menikah / berstatus siap melangsungkan pernikahan secara sah menurut hukum dan agama.
        </p>
        <p style="text-indent: 35px;">
          Surat Pengantar Nikah (Model N1-N4) ini diberikan untuk melengkapi persyaratan pencatatan pernikahan di Kantor Urusan Agama (KUA) Kecamatan Mungkid. Keterangan tambahan: <strong><?= htmlspecialchars(strtoupper($keperluan ?: 'PENCATATAN PERNIKAHAN')) ?></strong>.
        </p>
      </div>

    <?php elseif ($jenis_surat === 'SKL'): ?>
      <!-- KONTEN: SURAT KETERANGAN KELAHIRAN -->
      <div class="editable-field" style="font-size: 11pt; line-height: 1.5; margin: 12px 0;">
        <p style="text-indent: 35px; margin-bottom: 8px;">
          Berdasarkan keterangan pelapor serta catatan register kependudukan Desa Bumirejo, orang tersebut di atas telah melaporkan peristiwa kelahiran warga di wilayah Desa Bumirejo, Kecamatan Mungkid, Kabupaten Magelang.
        </p>
        <p style="text-indent: 35px;">
          Surat Keterangan Kelahiran ini diterbitkan guna keperluan pengurusan Akta Kelahiran / Kartu Keluarga di Dinas Kependudukan dan Pencatatan Sipil: <strong><?= htmlspecialchars(strtoupper($keperluan ?: 'PENGURUSAN AKTA KELAHIRAN')) ?></strong>.
        </p>
      </div>

    <?php elseif ($jenis_surat === 'SKM' || $jenis_surat === 'SKK'): ?>
      <!-- KONTEN: SURAT KETERANGAN KEMATIAN -->
      <div class="editable-field" style="font-size: 11pt; line-height: 1.5; margin: 12px 0;">
        <p style="text-indent: 35px; margin-bottom: 8px;">
          Berdasarkan laporan keluarga / ketua RT setempat dan register kependudukan Desa Bumirejo, diterangkan bahwa warga tersebut di atas telah meninggal dunia dan tercatat sebagai penduduk Desa Bumirejo, Kecamatan Mungkid, Kabupaten Magelang.
        </p>
        <p style="text-indent: 35px;">
          Surat Keterangan Kematian ini dibuat untuk keperluan administrasi kependudukan / Akta Kematian / klaim hak ahli waris: <strong><?= htmlspecialchars(strtoupper($keperluan ?: 'PENGURUSAN AKTA KEMATIAN')) ?></strong>.
        </p>
      </div>

    <?php elseif ($jenis_surat === 'SKBN'): ?>
      <!-- KONTEN: SURAT KETERANGAN BELUM MENIKAH -->
      <div class="editable-field" style="font-size: 11pt; line-height: 1.5; margin: 12px 0;">
        <p style="text-indent: 35px; margin-bottom: 8px;">
          Berdasarkan data kependudukan dan catatan Pemerintah Desa Bumirejo, orang tersebut di atas adalah benar-benar warga Desa Bumirejo dan sampai dengan surat ini diterbitkan berstatus <strong>BELUM PERNAH MENIKAH</strong>.
        </p>
        <p style="text-indent: 35px;">
          Surat keterangan ini diterbitkan guna keperluan: <strong><?= htmlspecialchars(strtoupper($keperluan ?: 'PERSYARATAN ADMINISTRASI')) ?></strong>.
        </p>
      </div>

    <?php elseif ($jenis_surat === 'SKP'): ?>
      <!-- KONTEN: SURAT KETERANGAN PINDAH -->
      <div class="editable-field" style="font-size: 11pt; line-height: 1.5; margin: 12px 0;">
        <p style="text-indent: 35px; margin-bottom: 8px;">
          Berdasarkan permohonan yang bersangkutan dan data kependudukan Desa Bumirejo, orang tersebut di atas mengajukan perpindahan domisili / tempat tinggal dari wilayah Desa Bumirejo, Kecamatan Mungkid, Kabupaten Magelang.
        </p>
        <p style="text-indent: 35px;">
          Surat Keterangan Pindah ini diterbitkan sebagai pengantar pengurusan Surat Keterangan Pindah Warga Negara Indonesia (SKPWNI) dengan keterangan tujuan: <strong><?= htmlspecialchars(strtoupper($keperluan ?: 'PINDAH DOMISILI')) ?></strong>.
        </p>
      </div>

    <?php elseif ($jenis_surat === 'SKPH'): ?>
      <!-- KONTEN: SURAT KETERANGAN PENGHASILAN -->
      <div class="editable-field" style="font-size: 11pt; line-height: 1.5; margin: 12px 0;">
        <p style="text-indent: 35px; margin-bottom: 8px;">
          Berdasarkan keterangan yang bersangkutan serta kondisi sosial ekonomi di lingkungan tempat tinggalnya, orang tersebut di atas adalah warga Desa Bumirejo yang bekerja sebagai <strong><?= htmlspecialchars($pekerjaan_pemohon) ?></strong> dengan rata-rata penghasilan sebagaimana tercantum pada keterangan pemohon.
        </p>
        <p style="text-indent: 35px;">
          Surat Keterangan Penghasilan ini diterbitkan untuk keperluan: <strong><?= htmlspecialchars(strtoupper($keperluan ?: 'PERSYARATAN BEASISWA / KREDIT / ADMINISTRASI')) ?></strong>.
        </p>
      </div>

    <?php elseif ($jenis_surat === 'SKAW'): ?>
      <!-- KONTEN: SURAT KETERANGAN AHLI WARIS -->
      <div class="editable-field" style="font-size: 11pt; line-height: 1.5; margin: 12px 0;">
        <p style="text-indent: 35px; margin-bottom: 8px;">
          Berdasarkan catatan register kependudukan Desa Bumirejo dan surat pernyataan para saksi / keluarga, orang tersebut di atas adalah benar-benar merupakan ahli waris yang sah sesuai ketentuan yang berlaku di wilayah Desa Bumirejo, Kecamatan Mungkid, Kabupaten Magelang.
        </p>
        <p style="text-indent: 35px;">
          Surat Keterangan Ahli Waris ini diterbitkan guna keperluan: <strong><?= htmlspecialchars(strtoupper($keperluan ?: 'PENGURUSAN HAK WARIS / PERBANKAN')) ?></strong>.
        </p>
      </div>

    <?php else: ?>
      <!-- KONTEN: SURAT KETERANGAN UMUM / DOMISILI -->
      <div class="editable-field" style="font-size: 11pt; line-height: 1.5; margin: 12px 0;">
        <p style="text-indent: 35px; margin-bottom: 8px;">
          Berdasarkan data administrasi kependudukan yang ada di Balai Desa Bumirejo, orang tersebut di atas adalah benar-benar warga yang bertempat tinggal dan berdomisili menetap di wilayah Desa Bumirejo, Kecamatan Mungkid, Kabupaten Magelang.
        </p>
        <p style="text-indent: 35px;">
          Surat keterangan ini diterbitkan guna keperluan: <strong><?= htmlspecialchars(strtoupper($keperluan)) ?></strong>.
        </p>
      </div>
    <?php endif; ?>

    <!-- 6. PARAGRAF PENUTUP (SESUAI DOKUMEN LAMPIRAN) -->
    <div class="penutup editable-field">
      Demikian surat ini dibuat untuk dapat digunakan sebagaimana mestinya.
    </div>

    <!-- 7. TANDA TANGAN KEPALA DESA BUMIREJO -->
    <div class="tanda-tangan-box" style="display: flex; justify-content: flex-end; align-items: flex-end; margin-top: 22px;">
      <div class="ttd-kanan">
        <div class="editable-field" id="elTanggalSurat">Bumirejo, <?= htmlspecialchars($tanggal_surat) ?></div>
        <div class="editable-field" style="margin-top: 2px;">Kepala Desa Bumirejo</div>
        
        <div class="ttd-ruang" style="position: relative; height: 70px; display: flex; align-items: center; justify-content: center;">
          <!-- Placeholder TTD Fisik -->
          <div id="ttdFisikBox" style="font-size: 0.75rem; color: #64748B; font-style: italic; border: 1px dashed #CBD5E1; padding: 4px 8px; border-radius: 4px; display: inline-block;">
            [Ruang Tanda Tangan & Cap Stempel Basah]
          </div>
          <!-- Stempel & TTD Digital SVG (Opsional Toggle) -->
          <div id="ttdDigitalBox" style="display: none; position: relative; width: 170px; height: 68px; align-items: center; justify-content: center;">
            <svg viewBox="0 0 120 120" style="width: 66px; height: 66px; position: absolute; left: 6px; top: 1px; opacity: 0.78;">
              <circle cx="60" cy="60" r="54" fill="none" stroke="#1E3A8A" stroke-width="3"/>
              <circle cx="60" cy="60" r="46" fill="none" stroke="#1E3A8A" stroke-width="1.2"/>
              <text x="60" y="34" text-anchor="middle" font-size="9" font-weight="bold" fill="#1E3A8A" font-family="sans-serif">PEMERINTAH DESA</text>
              <text x="60" y="64" text-anchor="middle" font-size="11" font-weight="bold" fill="#1E3A8A" font-family="sans-serif">BUMIREJO</text>
              <text x="60" y="92" text-anchor="middle" font-size="8.5" font-weight="bold" fill="#1E3A8A" font-family="sans-serif">KEC. MUNGKID</text>
            </svg>
            <svg viewBox="0 0 160 70" style="width: 130px; height: 55px; position: relative; z-index: 2;">
              <path d="M25,52 C35,20 48,14 54,48 C58,28 72,18 76,45 C86,32 104,26 116,42 C125,38 135,36 146,38" fill="none" stroke="#0F172A" stroke-width="2.4" stroke-linecap="round"/>
              <path d="M18,58 Q85,48 148,54" fill="none" stroke="#0F172A" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
          </div>
        </div>

        <div class="ttd-nama editable-field"><?= htmlspecialchars($kades_nama) ?></div>
      </div>
    </div>

  </div>

  <!-- Script Interaktif Generator Surat -->
  <script>
    let isEditing = false;

    function toggleEditMode() {
      isEditing = !isEditing;
      const fields = document.querySelectorAll('.editable-field');
      const btn = document.getElementById('btnToggleEdit');
      const text = document.getElementById('textToggleEdit');

      fields.forEach(el => {
        el.setAttribute('contenteditable', isEditing ? 'true' : 'false');
      });

      if (isEditing) {
        btn.style.backgroundColor = '#16A34A';
        text.textContent = 'Kunci Teks (Selesai)';
      } else {
        btn.style.backgroundColor = '#D97706';
        text.textContent = 'Edit Teks';
      }
    }

    function tambahBarisKeluarga() {
      const tbody = document.querySelector('#tabelKeluarga tbody');
      if (!tbody) return;
      const rowCount = tbody.querySelectorAll('tr').length + 1;
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="center">${rowCount}</td>
        <td class="editable-field" contenteditable="${isEditing}" style="font-weight: 600;">NAMA ANGGOTA</td>
        <td class="editable-field center" contenteditable="${isEditing}">ANAK</td>
        <td class="editable-field center" contenteditable="${isEditing}">MAGELANG 01-01-2015</td>
        <td class="editable-field" contenteditable="${isEditing}">PELAJAR</td>
        <td class="editable-field" contenteditable="${isEditing}">SD/SEDERAJAT</td>
        <td class="no-print center">
          <button type="button" onclick="hapusBaris(this)" style="background: none; border: none; color: #DC2626; cursor: pointer;" title="Hapus Baris">&times;</button>
        </td>
      `;
      tbody.appendChild(tr);
    }

    function hapusBaris(btn) {
      const tr = btn.closest('tr');
      if (tr) {
        tr.remove();
        // Rekalkulasi nomor baris
        const rows = document.querySelectorAll('#tabelKeluarga tbody tr');
        rows.forEach((r, idx) => {
          const firstTd = r.querySelector('td');
          if (firstTd) firstTd.textContent = idx + 1;
        });
      }
    }

    let stempelAktif = false;
    function toggleStempelDigital() {
      stempelAktif = !stempelAktif;
      document.getElementById('ttdFisikBox').style.display = stempelAktif ? 'none' : 'inline-block';
      document.getElementById('ttdDigitalBox').style.display = stempelAktif ? 'flex' : 'none';
      const btn = document.getElementById('btnToggleStempel');
      btn.style.backgroundColor = stempelAktif ? '#16A34A' : '#4F46E5';
    }

    function downloadPdfSurat() {
      const el = document.getElementById('suratArea');
      if (typeof html2pdf === 'undefined') {
        window.print();
        return;
      }
      const noPrintEls = el.querySelectorAll('.no-print');
      noPrintEls.forEach(n => n.style.display = 'none');
      const prevPadding = el.style.padding;
      const prevBorder = el.style.border;
      const prevShadow = el.style.boxShadow;
      el.style.border = 'none';
      el.style.boxShadow = 'none';
      el.style.padding = '0';

      const fileName = <?= json_encode(preg_replace('/[^A-Za-z0-9_\-]/', '_', ($jenis_surat . '_' . ($nama_pemohon ?: 'Warga'))) . '.pdf') ?>;
      html2pdf().set({
        margin: [12, 15, 12, 15],
        filename: fileName,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
      }).from(el).save().then(() => {
        noPrintEls.forEach(n => n.style.display = '');
        el.style.border = prevBorder;
        el.style.boxShadow = prevShadow;
        el.style.padding = prevPadding;
      }).catch(() => {
        noPrintEls.forEach(n => n.style.display = '');
        el.style.border = prevBorder;
        el.style.boxShadow = prevShadow;
        el.style.padding = prevPadding;
        window.print();
      });
    }

    <?php if (isset($_GET['download']) && $_GET['download'] == '1'): ?>
    window.addEventListener('load', function() {
      setTimeout(downloadPdfSurat, 400);
    });
    <?php endif; ?>

    function simpanEditanKeDb() {
      const noEl = document.getElementById('elNomorSurat');
      const tglEl = document.getElementById('elTanggalSurat');
      document.getElementById('hiddenNomorSurat').value = noEl ? noEl.textContent.trim() : '';
      document.getElementById('hiddenTanggalSurat').value = tglEl ? tglEl.textContent.trim() : '';

      const anggota = [];
      document.querySelectorAll('#tabelKeluarga tbody tr').forEach((tr, idx) => {
        const tds = tr.querySelectorAll('td');
        if (tds.length >= 6) {
          anggota.push({
            no: idx + 1,
            nama: tds[1].textContent.trim(),
            hubungan: tds[2].textContent.trim(),
            ttl: tds[3].textContent.trim(),
            pekerjaan: tds[4].textContent.trim(),
            pendidikan: tds[5].textContent.trim()
          });
        }
      });
      document.getElementById('hiddenAnggotaJson').value = JSON.stringify(anggota);
      document.getElementById('formSimpanEditLayar').submit();
    }
  </script>
</body>
</html>
