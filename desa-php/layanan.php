<?php
require __DIR__ . '/includes/bootstrap.php';
$menu_aktif = 'layanan';

$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? $_GET['slug'] : '';
if ($slug !== '') {
    $st = $pdo->prepare('SELECT * FROM layanan WHERE slug = ? AND aktif = 1');
    $st->execute([$slug]);
    $l = $st->fetch();
    if (!$l) {
        http_response_code(404);
        $judul_halaman = 'Layanan tidak ditemukan';
        require __DIR__ . '/includes/header.php';
        echo '<section class="section"><div class="container"><h2>Layanan tidak ditemukan</h2>'
           . '<p><a href="' . e(url('layanan.php')) . '">&larr; Kembali ke daftar layanan</a></p></div></section>';
        require __DIR__ . '/includes/footer.php';
        exit;
    }
    $judul_halaman = $l['judul'];
    require __DIR__ . '/includes/header.php';
    $syarat = baris((string) $l['syarat']);
    ?>
<section class="section">
  <div class="container narrow">
    <p><a href="<?= e(url('layanan.php')) ?>">&larr; Semua layanan</a></p>
    <h2><?= e(($l['ikon'] ? $l['ikon'] . ' ' : '') . $l['judul']) ?></h2>
    <?= paragraf((string) $l['isi']) ?>
    <?php if ($syarat): ?>
      <h3>Persyaratan</h3>
      <ul class="cek">
        <?php foreach ($syarat as $s): ?><li><?= e($s) ?></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <p class="note">Jam pelayanan: <?= e(setting('jam_pelayanan')) ?>. Datang ke kantor desa dengan membawa persyaratan di atas.</p>
  </div>
</section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$judul_halaman = 'Layanan';
$daftar = $pdo->query('SELECT judul, slug, ikon, ringkasan FROM layanan WHERE aktif = 1 ORDER BY urutan, id')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h2>Layanan Desa</h2>
    <?php if (!$daftar): ?>
      <p class="note">Belum ada layanan.</p>
    <?php else: ?>
    <div class="cards">
      <?php foreach ($daftar as $l): ?>
        <a class="card card-link" href="<?= e(url('layanan.php?slug=' . urlencode($l['slug']))) ?>">
          <div class="card-body">
            <div class="ikon"><?= e($l['ikon'] ?: '📄') ?></div>
            <h4><?= e($l['judul']) ?></h4>
            <p><?= e($l['ringkasan']) ?></p>
            <span class="lanjut">Selengkapnya &rarr;</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
