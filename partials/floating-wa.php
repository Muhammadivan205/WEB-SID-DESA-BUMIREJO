<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : partials/floating-wa.php
 * Deskripsi   : Komponen Reusable Tombol Floating WhatsApp Siaga Desa
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);

$wa_num = htmlspecialchars($desa['whatsapp'] ?? '6281223456789', ENT_QUOTES, 'UTF-8');
?>
<a href="https://wa.me/<?= $wa_num ?>?text=Halo%20Pemerintah%20Desa%20Bumirejo,%20saya%20warga%20ingin%20berkonsultasi%20layanan" 
   class="floating-wa-btn" 
   target="_blank" 
   rel="noopener noreferrer" 
   aria-label="Konsultasi Cepat melalui WhatsApp Siaga Desa Bumirejo">
  <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
  <span>Siaga Desa</span>
</a>

