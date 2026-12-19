<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : lembaga-desa.php (Root Entry Point)
 * ==============================================================================
 */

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

$title = 'Lembaga Kemasyarakatan Desa';
$theme_url = 'assets';
$base_url = 'index.php';

// Muat Header
include __DIR__ . '/layouts/header.php';

// Muat Konten Halaman Lembaga Desa
include __DIR__ . '/pages/lembaga-desa.php';

// Muat Footer
include __DIR__ . '/layouts/footer.php';

