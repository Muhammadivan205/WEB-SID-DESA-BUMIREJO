<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : statistik-penduduk.php (Root Entry Point)
 * Deskripsi   : Infografis & Statistik Agregat Kependudukan Desa (Tanpa NIK/KK)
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

$title = 'Statistik & Demografi Penduduk';
$theme_url = 'assets';
$base_url = 'index.php';

include __DIR__ . '/layouts/header.php';
include __DIR__ . '/pages/statistik-penduduk.php';
include __DIR__ . '/layouts/footer.php';
