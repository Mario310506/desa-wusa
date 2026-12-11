<?php
require __DIR__ . '/includes/bootstrap.php';
$judul_halaman = 'Kontak';
$menu_aktif = 'kontak';

$galat = '';
$nama = $kontak = $isi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $nama   = trim((string) ($_POST['nama'] ?? ''));
    $kontak = trim((string) ($_POST['kontak'] ?? ''));
    $isi    = trim((string) ($_POST['isi'] ?? ''));
    $jebakan = (string) ($_POST['website'] ?? ''); // kolom jebakan untuk bot

    // Batasi kiriman: maksimal 1 pesan per 30 detik per sesi
    $terakhir = (int) ($_SESSION['pesan_terakhir'] ?? 0);

    if ($jebakan !== '') {
        redirect('kontak.php'); // bot: abaikan tanpa memberi tahu
    } elseif (mb_strlen($nama) < 2 || mb_strlen($nama) > 100) {
        $galat = 'Nama harus diisi (2-100 karakter).';
    } elseif (mb_strlen($kontak) > 100) {
        $galat = 'Kontak terlalu panjang.';
    } elseif (mb_strlen($isi) < 5 || mb_strlen($isi) > 2000) {
        $galat = 'Pesan harus diisi (5-2000 karakter).';
    } elseif (time() - $terakhir < 30) {
        $galat = 'Mohon tunggu sebentar sebelum mengirim pesan lagi.';
    } else {
        $st = $pdo->prepare('INSERT INTO pesan (nama, kontak, isi) VALUES (?, ?, ?)');
        $st->execute([$nama, $kontak, $isi]);
        $_SESSION['pesan_terakhir'] = time();
        flash('Terima kasih, pesan Anda sudah terkirim.');
        redirect('kontak.php');
    }
}

$f = flash();
$peta = setting('peta_embed');
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h2>Kontak</h2>
    <?php if ($f): ?><div class="alert alert-<?= e($f['jenis']) ?>"><?= e($f['pesan']) ?></div><?php endif; ?>
    <?php if ($galat): ?><div class="alert alert-err"><?= e($galat) ?></div><?php endif; ?>

    <div class="grid-2">
      <div>
        <h3>Kantor <?= e(setting('nama_desa', 'Desa')) ?></h3>
        <p><?= e(setting('alamat')) ?></p>
        <?php if (setting('telepon')): ?><p>Telepon: <?= e(setting('telepon')) ?></p><?php endif; ?>
        <?php if (setting('email')): ?><p>Email: <?= e(setting('email')) ?></p><?php endif; ?>
        <p>Jam pelayanan: <?= e(setting('jam_pelayanan')) ?></p>
        <p>
          <?php if (setting('facebook')): ?><a href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
          <?php if (setting('facebook') && setting('instagram')): ?> | <?php endif; ?>
          <?php if (setting('instagram')): ?><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?>
        </p>
        <?php if ($peta): ?>
          <iframe class="map" title="Peta lokasi kantor desa" src="<?= e($peta) ?>" loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"></iframe>
        <?php endif; ?>
      </div>
      <div>
        <h3>Kirim Pesan</h3>
        <form method="post" class="form">
          <?= csrf_field() ?>
          <label>Nama
            <input type="text" name="nama" value="<?= e($nama) ?>" maxlength="100" required>
          </label>
          <label>Email atau No. HP (opsional)
            <input type="text" name="kontak" value="<?= e($kontak) ?>" maxlength="100">
          </label>
          <label>Pesan
            <textarea name="isi" rows="5" maxlength="2000" required><?= e($isi) ?></textarea>
          </label>
          <div class="jebakan" aria-hidden="true">
            <label>Jangan diisi <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
          </div>
          <button class="btn" type="submit">Kirim</button>
        </form>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
