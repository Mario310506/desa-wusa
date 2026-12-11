<?php
require __DIR__ . '/includes/bootstrap.php';
$menu_aktif = 'potensi';

$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? $_GET['slug'] : '';
if ($slug !== '') {
    $st = $pdo->prepare('SELECT * FROM potensi WHERE slug = ?');
    $st->execute([$slug]);
    $p = $st->fetch();
    if (!$p) {
        http_response_code(404);
        $judul_halaman = 'Potensi tidak ditemukan';
        require __DIR__ . '/includes/header.php';
        echo '<section class="section"><div class="container"><h2>Potensi tidak ditemukan</h2>'
           . '<p><a href="' . e(url('potensi.php')) . '">&larr; Kembali</a></p></div></section>';
        require __DIR__ . '/includes/footer.php';
        exit;
    }
    $judul_halaman = $p['judul'];
    require __DIR__ . '/includes/header.php';
    ?>
<section class="section">
  <div class="container narrow">
    <p><a href="<?= e(url('potensi.php')) ?>">&larr; Semua potensi</a></p>
    <h2><?= e($p['judul']) ?></h2>
    <?php if ($p['kategori']): ?><p class="meta"><?= e($p['kategori']) ?></p><?php endif; ?>
    <?= foto($p['foto'], $p['judul'], 'detail-foto') ?>
    <?= paragraf((string) $p['deskripsi']) ?>
  </div>
</section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$judul_halaman = 'Potensi Desa';
$daftar = $pdo->query('SELECT judul, slug, kategori, deskripsi, foto FROM potensi ORDER BY id')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h2>Potensi Desa</h2>
    <?php if (!$daftar): ?>
      <p class="note">Belum ada data potensi.</p>
    <?php else: ?>
    <div class="cards">
      <?php foreach ($daftar as $p): ?>
        <a class="card card-link" href="<?= e(url('potensi.php?slug=' . urlencode($p['slug']))) ?>">
          <?= foto($p['foto'], $p['judul']) ?>
          <div class="card-body">
            <?php if ($p['kategori']): ?><span class="tag"><?= e($p['kategori']) ?></span><?php endif; ?>
            <h4><?= e($p['judul']) ?></h4>
            <p><?= e(mb_strimwidth((string) $p['deskripsi'], 0, 130, '...')) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
