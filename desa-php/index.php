<?php
require __DIR__ . '/includes/bootstrap.php';

$layanan = $pdo->query('SELECT judul, slug, ikon, ringkasan FROM layanan WHERE aktif = 1 ORDER BY urutan, id LIMIT 4')->fetchAll();
$berita  = $pdo->query("SELECT judul, slug, ringkasan, foto, tanggal FROM berita WHERE status = 'terbit' ORDER BY tanggal DESC, id DESC LIMIT 3")->fetchAll();
$hero    = setting('hero_gambar');
$heroStyle = ($hero && is_file(__DIR__ . '/uploads/' . $hero))
    ? ' style="background-image: linear-gradient(rgba(18,74,41,.78), rgba(18,74,41,.78)), url(\'' . e(url('uploads/' . $hero)) . '\')"'
    : '';

$judul_halaman = 'Beranda';
$menu_aktif = 'beranda';
require __DIR__ . '/includes/header.php';
?>
<section class="hero"<?= $heroStyle ?>>
  <div class="container hero-inner">
    <h1>Website <?= e(setting('nama_desa', 'Desa')) ?></h1>
    <p><?= e(setting('tagline')) ?></p>
    <div class="hero-btn">
      <a class="btn" href="<?= e(url('login.php')) ?>">LOGIN</a>
      <a class="btn btn-outline" href="<?= e(url('layanan.php')) ?>">LAYANAN</a>
    </div>
  </div>
</section>

<?php if ($layanan): ?>
<section class="section">
  <div class="container">
    <div class="cards cards-4">
      <?php foreach ($layanan as $l): ?>
        <a class="card card-link" href="<?= e(url('layanan.php?slug=' . urlencode($l['slug']))) ?>">
          <div class="card-body">
            <div class="ikon"><?= e($l['ikon'] ?: '📄') ?></div>
            <h4><?= e($l['judul']) ?></h4>
            <span class="lanjut">Selengkapnya &rarr;</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section alt">
  <div class="container">
    <h2>Data Desa Singkat</h2>
    <div class="stats">
      <div class="stat"><span class="stat-num"><?= angka(setting('penduduk', '0')) ?></span><span>Penduduk</span></div>
      <div class="stat"><span class="stat-num"><?= angka(setting('laki_laki', '0')) ?></span><span>Laki-laki</span></div>
      <div class="stat"><span class="stat-num"><?= angka(setting('perempuan', '0')) ?></span><span>Perempuan</span></div>
      <div class="stat"><span class="stat-num"><?= angka(setting('kepala_keluarga', '0')) ?></span><span>Kepala Keluarga</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="judul-baris">
      <h2>Berita Terbaru</h2>
      <a href="<?= e(url('berita.php')) ?>">Lihat semua &rarr;</a>
    </div>
    <?php if (!$berita): ?>
      <p class="note">Belum ada berita.</p>
    <?php else: ?>
    <div class="cards">
      <?php foreach ($berita as $b): ?>
        <a class="card card-link" href="<?= e(url('berita.php?slug=' . urlencode($b['slug']))) ?>">
          <?= foto($b['foto'], $b['judul']) ?>
          <div class="card-body">
            <h4><?= e($b['judul']) ?></h4>
            <p class="meta"><?= e(tanggal_id($b['tanggal'])) ?></p>
            <p><?= e($b['ringkasan']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
