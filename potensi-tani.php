<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : potensi-tani.php (Root Entry Point)
 * ==============================================================================
 */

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

$title = 'Potensi Pertanian & Hasil Bumi';
$theme_url = 'assets';
$base_url = 'index.php';

include __DIR__ . '/layouts/header.php';
include __DIR__ . '/pages/potensi-tani.php';
include __DIR__ . '/layouts/footer.php';

