<?php
/**
 * ==============================================================================
 * TEMA RESMI OPENSID - DESA BUMIREJO, KEC. MUNGKID, KAB. MAGELANG
 * File        : partials/card-berita.php
 * Deskripsi   : Komponen Reusable Kartu Berita 16:9
 * ==============================================================================
 */
defined('BASEPATH') or define('BASEPATH', true);

// Parameter: $berita_item (array berita)
if (!isset($berita_item)) return;
?>
<article class="card-desa">
  <div class="media-frame-16x9">
    <img src="<?= htmlspecialchars($berita_item['foto'] ?? '') ?>" alt="<?= htmlspecialchars($berita_item['judul'] ?? '') ?>">
  </div>
  <div class="card-body-desa">
    <div style="display: flex; gap: 0.5rem; align-items: center; font-size: 0.75rem; color: var(--color-text-muted); margin-bottom: 0.45rem; flex-wrap: wrap;">
      <span class="badge badge-primary"><?= htmlspecialchars($berita_item['kategori'] ?? 'Warta') ?></span>
      <span><?= htmlspecialchars($berita_item['tanggal'] ?? '') ?></span>
    </div>
    <h4 style="font-size: 1.05rem; margin-bottom: 0.5rem; line-height: 1.35;">
      <a href="artikel-detail.php?id=<?= $berita_item['id'] ?>" style="color: var(--color-heading);">
        <?= htmlspecialchars($berita_item['judul'] ?? '') ?>
      </a>
    </h4>
    <p style="font-size: 0.825rem; color: var(--color-text-muted); margin-bottom: 0.75rem;">
      <?= htmlspecialchars(mb_strimwidth($berita_item['ringkasan'] ?? '', 0, 110, '...')) ?>
    </p>
    <a href="artikel-detail.php?id=<?= $berita_item['id'] ?>" style="font-size: 0.8rem; font-weight: 600; color: var(--color-primary);">
      Baca Berita ›
    </a>
  </div>
</article>

