<?php
require __DIR__ . '/../includes/bootstrap.php';
wajib_admin();

$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $lama  = (string) ($_POST['lama'] ?? '');
    $baru  = (string) ($_POST['baru'] ?? '');
    $ulang = (string) ($_POST['ulang'] ?? '');

    $st = $pdo->prepare('SELECT password_hash FROM pengguna WHERE id = ?');
    $st->execute([$_SESSION['admin_id']]);
    $hash = $st->fetchColumn();

    if (!$hash || !password_verify($lama, $hash)) {
        $galat = 'Kata sandi lama salah.';
    } elseif (mb_strlen($baru) < 8) {
        $galat = 'Kata sandi baru minimal 8 karakter.';
    } elseif ($baru !== $ulang) {
        $galat = 'Pengulangan kata sandi tidak sama.';
    } elseif ($baru === 'admin123') {
        $galat = 'Pilih kata sandi yang berbeda dari kata sandi bawaan.';
    } else {
        $pdo->prepare('UPDATE pengguna SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($baru, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
        session_regenerate_id(true);
        flash('Kata sandi berhasil diganti.');
        redirect('admin/index.php');
    }
}

$judul_halaman = 'Ganti Kata Sandi';
$menu_aktif = 'password';
require __DIR__ . '/../includes/admin_header.php';
?>
<h2>Ganti Kata Sandi</h2>
<?php if ($galat): ?><div class="alert alert-err"><?= e($galat) ?></div><?php endif; ?>
<form method="post" class="form" autocomplete="off">
  <?= csrf_field() ?>
  <label>Kata sandi lama
    <input type="password" name="lama" required>
  </label>
  <label>Kata sandi baru (minimal 8 karakter)
    <input type="password" name="baru" minlength="8" required>
  </label>
  <label>Ulangi kata sandi baru
    <input type="password" name="ulang" minlength="8" required>
  </label>
  <button class="btn" type="submit">Simpan</button>
</form>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
