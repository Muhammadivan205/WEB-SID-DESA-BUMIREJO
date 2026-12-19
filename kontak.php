<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : kontak.php (Root Entry Point)
 * ==============================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

defined('BASEPATH') or define('BASEPATH', true);
require_once __DIR__ . '/data/db.php';

// Tangani pengiriman formulir aspirasi & pengaduan warga
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_pengaduan'])) {
    $nama     = trim($_POST['nama'] ?? '');
    $telepon  = trim($_POST['telepon'] ?? '');
    $dusun    = trim($_POST['dusun'] ?? '');
    $kategori = trim($_POST['kategori'] ?? 'Lainnya');
    $isi      = trim($_POST['isi'] ?? '');

    if ($nama !== '' && $telepon !== '' && $isi !== '') {
        $list_aduan = $desa_db['pengaduan'] ?? [];
        $new_id = count($list_aduan) ? max(array_column($list_aduan, 'id')) + 1 : 1;

        $new_item = [
            'id'        => $new_id,
            'nama'      => $nama,
            'telepon'   => $telepon,
            'dusun'     => $dusun,
            'kategori'  => $kategori,
            'isi'       => $isi,
            'tanggal'   => date('d F Y, H:i') . ' WIB',
            'status'    => 'Menunggu',
            'tanggapan' => ''
        ];

        if (!isset($desa_db['pengaduan']) || !is_array($desa_db['pengaduan'])) {
            $desa_db['pengaduan'] = [];
        }
        array_unshift($desa_db['pengaduan'], $new_item);
        save_db_data($desa_db);

        $_SESSION['flash_pengaduan'] = [
            'type'    => 'success',
            'message' => 'Terima kasih, aspirasi/pengaduan Anda (Nomor Tiket: #ADU-' . str_pad((string)$new_id, 4, '0', STR_PAD_LEFT) . ') berhasil tersimpan di sistem desa dan akan segera ditindaklanjuti.'
        ];
    } else {
        $_SESSION['flash_pengaduan'] = [
            'type'    => 'error',
            'message' => 'Mohon lengkapi seluruh kolom formulir pengaduan yang bertanda bintang (*).'
        ];
    }

    header('Location: kontak.php#form-pengaduan');
    exit;
}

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

$title = 'Kontak & Kanal Pengaduan';
$theme_url = 'assets';
$base_url = 'index.php';

include __DIR__ . '/layouts/header.php';
include __DIR__ . '/pages/kontak.php';
include __DIR__ . '/layouts/footer.php';
