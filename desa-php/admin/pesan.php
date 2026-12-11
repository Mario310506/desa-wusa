<?php
require __DIR__ . '/../includes/bootstrap.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $aksi = (string) ($_POST['aksi'] ?? '');
    $id   = (int) ($_POST['id'] ?? 0);
    if ($aksi === 'baca' && $id > 0) {
        $pdo->prepare('UPDATE pesan SET dibaca = 1 WHERE id = ?')->execute([$id]);
        flash('Pesan ditandai sudah dibaca.');
    } elseif ($aksi === 'hapus' && $id > 0) {
        $pdo->prepare('DELETE FROM pesan WHERE id = ?')->execute([$id]);
        flash('Pesan dihapus.');
    }
    redirect('admin/pesan.php');
}

$daftar = $pdo->query('SELECT * FROM pesan ORDER BY dibaca ASC, dibuat DESC LIMIT 200')->fetchAll();

$judul_halaman = 'Pesan Masuk';
$menu_aktif = 'pesan';
require __DIR__ . '/../includes/admin_header.php';
?>
<h2>Pesan Masuk</h2>
<?php if (!$daftar): ?>
  <p class="note">Belum ada pesan.</p>
<?php else: ?>
  <?php foreach ($daftar as $p): ?>
    <article class="pesan<?= $p['dibaca'] ? '' : ' baru' ?>">
      <header>
        <b><?= e($p['nama']) ?></b>
        <?php if ($p['kontak']): ?><span class="meta"> &middot; <?= e($p['kontak']) ?></span><?php endif; ?>
        <span class="meta"> &middot; <?= e(tanggal_id($p['dibuat'])) ?> <?= e(date('H:i', strtotime($p['dibuat']))) ?></span>
        <?php if (!$p['dibaca']): ?><span class="tag">Baru</span><?php endif; ?>
      </header>
      <p><?= nl2br(e($p['isi'])) ?></p>
      <div class="aksi-baris">
        <?php if (!$p['dibaca']): ?>
          <form method="post" class="inline">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="baca">
            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
            <button class="btn btn-kecil" type="submit">Tandai dibaca</button>
          </form>
        <?php endif; ?>
        <form method="post" class="inline" data-konfirmasi="Hapus pesan ini?">
          <?= csrf_field() ?>
          <input type="hidden" name="aksi" value="hapus">
          <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
          <button class="btn btn-kecil btn-bahaya" type="submit">Hapus</button>
        </form>
      </div>
    </article>
  <?php endforeach; ?>
<?php endif; ?>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
