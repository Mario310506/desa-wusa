<?php
require __DIR__ . '/includes/bootstrap.php';
$menu_aktif = 'berita';

$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? $_GET['slug'] : '';
if ($slug !== '') {
    $st = $pdo->prepare("SELECT * FROM berita WHERE slug = ? AND status = 'terbit'");
    $st->execute([$slug]);
    $b = $st->fetch();
    if (!$b) {
        http_response_code(404);
        $judul_halaman = 'Berita tidak ditemukan';
        require __DIR__ . '/includes/header.php';
        echo '<section class="section"><div class="container"><h2>Berita tidak ditemukan</h2>'
           . '<p><a href="' . e(url('berita.php')) . '">&larr; Kembali ke daftar berita</a></p></div></section>';
        require __DIR__ . '/includes/footer.php';
        exit;
    }
    $judul_halaman = $b['judul'];
    require __DIR__ . '/includes/header.php';
    ?>
<section class="section">
  <div class="container narrow">
    <p><a href="<?= e(url('berita.php')) ?>">&larr; Semua berita</a></p>
    <h2><?= e($b['judul']) ?></h2>
    <p class="meta"><?= e(tanggal_id($b['tanggal'])) ?></p>
    <?= foto($b['foto'], $b['judul'], 'detail-foto') ?>
    <?= paragraf((string) $b['isi']) ?>
  </div>
</section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

// ---- Daftar berita dengan halaman ----
$judul_halaman = 'Berita';
$perHal = 6;
$hal = max(1, (int) ($_GET['hal'] ?? 1));
$total = (int) $pdo->query("SELECT COUNT(*) FROM berita WHERE status = 'terbit'")->fetchColumn();
$jumlahHal = max(1, (int) ceil($total / $perHal));
$hal = min($hal, $jumlahHal);
$offset = ($hal - 1) * $perHal;

$st = $pdo->prepare("SELECT judul, slug, ringkasan, foto, tanggal FROM berita
                     WHERE status = 'terbit' ORDER BY tanggal DESC, id DESC LIMIT :lim OFFSET :off");
$st->bindValue(':lim', $perHal, PDO::PARAM_INT);
$st->bindValue(':off', $offset, PDO::PARAM_INT);
$st->execute();
$daftar = $st->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h2>Berita dan Kegiatan</h2>
    <?php if (!$daftar): ?>
      <p class="note">Belum ada berita.</p>
    <?php else: ?>
    <div class="cards">
      <?php foreach ($daftar as $b): ?>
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
    <?php if ($jumlahHal > 1): ?>
      <nav class="paging" aria-label="Halaman berita">
        <?php for ($i = 1; $i <= $jumlahHal; $i++): ?>
          <a href="<?= e(url('berita.php?hal=' . $i)) ?>"<?= $i === $hal ? ' class="aktif"' : '' ?>><?= $i ?></a>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
