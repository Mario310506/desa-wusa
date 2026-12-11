<?php
require __DIR__ . '/includes/bootstrap.php';
$judul_halaman = 'Pemerintahan Desa';
$menu_aktif = 'pemerintahan';
$perangkat = $pdo->query('SELECT nama, jabatan, foto FROM perangkat ORDER BY urutan, id')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h2>Pemerintahan Desa</h2>
    <?php if (!$perangkat): ?>
      <p class="note">Data perangkat desa belum diisi.</p>
    <?php else: ?>
    <div class="cards">
      <?php foreach ($perangkat as $p): ?>
        <article class="card">
          <?= foto($p['foto'], $p['nama']) ?>
          <div class="card-body">
            <h4><?= e($p['nama']) ?></h4>
            <p class="meta"><?= e($p['jabatan']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
