<?php
require __DIR__ . '/includes/bootstrap.php';
$judul_halaman = 'Profil Desa';
$menu_aktif = 'profil';
require __DIR__ . '/includes/header.php';
$misi = baris(setting('misi'));
?>
<section class="section">
  <div class="container">
    <h2>Profil Desa</h2>
    <div class="grid-2">
      <div>
        <h3>Sejarah Singkat</h3>
        <?= paragraf(setting('sejarah')) ?>
        <h3>Letak dan Batas Wilayah</h3>
        <ul class="list">
          <li>Utara: <?= e(setting('batas_utara', '-')) ?></li>
          <li>Selatan: <?= e(setting('batas_selatan', '-')) ?></li>
          <li>Timur: <?= e(setting('batas_timur', '-')) ?></li>
          <li>Barat: <?= e(setting('batas_barat', '-')) ?></li>
        </ul>
      </div>
      <div>
        <h3>Visi</h3>
        <?= paragraf(setting('visi')) ?>
        <h3>Misi</h3>
        <?php if ($misi): ?>
          <ol class="list">
            <?php foreach ($misi as $m): ?><li><?= e($m) ?></li><?php endforeach; ?>
          </ol>
        <?php else: ?><p class="note">Belum diisi.</p><?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
