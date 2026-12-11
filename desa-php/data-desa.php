<?php
require __DIR__ . '/includes/bootstrap.php';
$judul_halaman = 'Data Desa';
$menu_aktif = 'data';
require __DIR__ . '/includes/header.php';

$total = (int) setting('penduduk', '0');
$lk    = (int) setting('laki_laki', '0');
$pr    = (int) setting('perempuan', '0');
$persenLk = ($lk + $pr) > 0 ? round($lk / ($lk + $pr) * 100) : 0;
$persenPr = ($lk + $pr) > 0 ? 100 - $persenLk : 0;
?>
<section class="section">
  <div class="container">
    <h2>Data Desa</h2>
    <p class="note">Data berikut adalah angka rekap. Data pribadi warga tidak ditampilkan.</p>

    <div class="stats">
      <div class="stat"><span class="stat-num"><?= angka($total) ?></span><span>Penduduk</span></div>
      <div class="stat"><span class="stat-num"><?= angka($lk) ?></span><span>Laki-laki</span></div>
      <div class="stat"><span class="stat-num"><?= angka($pr) ?></span><span>Perempuan</span></div>
      <div class="stat"><span class="stat-num"><?= angka(setting('kepala_keluarga', '0')) ?></span><span>Kepala Keluarga</span></div>
    </div>

    <?php if ($lk + $pr > 0): ?>
      <h3>Perbandingan Jenis Kelamin</h3>
      <div class="bar" role="img" aria-label="Laki-laki <?= $persenLk ?> persen, perempuan <?= $persenPr ?> persen">
        <span class="bar-lk" style="width: <?= $persenLk ?>%"><?= $persenLk ?>% laki-laki</span>
        <span class="bar-pr" style="width: <?= $persenPr ?>%"><?= $persenPr ?>% perempuan</span>
      </div>
    <?php endif; ?>

    <h3>Informasi Wilayah</h3>
    <table class="tabel">
      <tr><th>Jumlah Jaga/Dusun</th><td><?= angka(setting('jumlah_dusun', '6')) ?></td></tr>
      <tr><th>Luas Wilayah</th><td><?= e(setting('luas_wilayah', '-')) ?></td></tr>
      <tr><th>Kecamatan</th><td><?= e(setting('kecamatan', '-')) ?></td></tr>
      <tr><th>Kabupaten/Kota</th><td><?= e(setting('kabupaten', '-')) ?></td></tr>
    </table>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
