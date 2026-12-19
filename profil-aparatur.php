<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : profil-aparatur.php (Root Entry Point)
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

$title = 'Struktur Pamong & Aparatur Desa';
$theme_url = 'assets';
$base_url = 'index.php';

// Muat Header
include __DIR__ . '/layouts/header.php';

// Muat Konten Halaman Profil Aparatur
include __DIR__ . '/pages/profil-aparatur.php';

// Muat Footer
include __DIR__ . '/layouts/footer.php';

