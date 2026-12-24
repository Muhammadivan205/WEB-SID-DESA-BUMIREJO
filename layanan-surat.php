<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : layanan-surat.php (Root Entry Point Layanan)
 * ==============================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/data/db.php';

// Map jenis surat ke label
$map_surat = [
    'SKTK'     => 'Surat Keterangan Tanggungan Keluarga (SKTK)',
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

// Handle form submission jika ada POST permohonan surat
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajukan_surat'])) {
    $nik         = trim($_POST['nik'] ?? '');
    $nama        = trim($_POST['nama'] ?? '');
    $no_wa       = trim($_POST['no_wa'] ?? '');
    $dusun       = trim($_POST['dusun'] ?? '');
    $jenis_surat = trim($_POST['jenis_surat'] ?? '');
    $keperluan   = trim($_POST['keperluan'] ?? '');

    if ($nik !== '' && $nama !== '' && $no_wa !== '' && $dusun !== '' && $jenis_surat !== '') {
        $list_surat = $desa_db['permohonan_surat'] ?? [];
        $new_id = count($list_surat) ? max(array_column($list_surat, 'id')) + 1 : 1;
        $tiket = 'SRT-' . date('Y') . '-' . str_pad((string)$new_id, 4, '0', STR_PAD_LEFT);

        $no_urut_str = str_pad((string)$new_id, 2, '0', STR_PAD_LEFT);
        $nomor_surat_otomatis = "B/140/" . $no_urut_str . "/12/" . date('Y');

        $new_item = [
            'id'          => $new_id,
            'tiket'       => $tiket,
            'nomor_surat' => $nomor_surat_otomatis,
            'nik'         => $nik,
            'nama'        => $nama,
            'no_wa'       => $no_wa,
            'dusun'       => $dusun,
            'jenis_surat' => $jenis_surat,
            'nama_surat'  => $map_surat[$jenis_surat] ?? $jenis_surat,
            'keperluan'   => $keperluan,
            'tanggal'     => format_tanggal_indo(true),
            'status'      => 'Menunggu Verifikasi',
            'catatan'     => ''
        ];

        if (!isset($desa_db['permohonan_surat']) || !is_array($desa_db['permohonan_surat'])) {
            $desa_db['permohonan_surat'] = [];
        }
        array_unshift($desa_db['permohonan_surat'], $new_item);
        save_db_data($desa_db);

        $_SESSION['flash_surat'] = [
            'type'       => 'success',
            'tiket'      => $tiket,
            'nama'       => $nama,
            'nama_surat' => $new_item['nama_surat'],
            'message'    => 'Permohonan surat berhasil diajukan dengan Nomor Tiket: ' . $tiket . '. Petugas pelayanan Balai Desa Bumirejo akan memverifikasi berkas Anda.'
        ];
    } else {
        $_SESSION['flash_surat'] = [
            'type'    => 'error',
            'message' => 'Mohon lengkapi seluruh kolom formulir yang wajib diisi (*).'
        ];
    }

    header('Location: layanan-surat.php#form-surat');
    exit;
}

// Data mock kontekstual Desa Bumirejo
$desa = [
    'nama_desa'      => 'Bumirejo',
    'nama_kecamatan' => 'Mungkid',
    'nama_kabupaten' => 'Magelang',
    'nama_propinsi'  => 'Jawa Tengah',
    'kode_pos'       => '56512',
    'email_desa'     => 'bumirejo30082012@gmail.com',
    'telepon'        => '+62 811-6012-012',
    'whatsapp'       => '628116012012',
    'alamat_kantor'  => 'Jl. Soekarno Hatta KM 03 Drojogan'
];

$title = 'Layanan Surat Warga Mandiri';
$theme_url = 'assets';
$base_url = 'index.php';

// Muat Header
include __DIR__ . '/layouts/header.php';

// Muat Konten Halaman Layanan Surat
include __DIR__ . '/pages/layanan-surat.php';

// Muat Footer
include __DIR__ . '/layouts/footer.php';
