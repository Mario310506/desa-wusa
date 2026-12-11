<?php
require __DIR__ . '/includes/bootstrap.php';

if (admin_login()) {
    redirect('admin/index.php');
}

$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();

    // Batasi percobaan login: 5 kali gagal -> tunggu 5 menit
    $gagal = (int) ($_SESSION['gagal_login'] ?? 0);
    $sejak = (int) ($_SESSION['gagal_sejak'] ?? 0);
    if ($gagal >= 5 && time() - $sejak < 300) {
        $galat = 'Terlalu banyak percobaan. Coba lagi dalam beberapa menit.';
    } else {
        if ($gagal >= 5) {
            $gagal = 0;
        }
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $st = $pdo->prepare('SELECT id, nama, password_hash FROM pengguna WHERE username = ?');
        $st->execute([$username]);
        $u = $st->fetch();

        if ($u && password_verify($password, $u['password_hash'])) {
            session_regenerate_id(true);
            unset($_SESSION['gagal_login'], $_SESSION['gagal_sejak']);
            $_SESSION['admin_id']   = (int) $u['id'];
            $_SESSION['admin_nama'] = $u['nama'];
            redirect('admin/index.php');
        }
        $_SESSION['gagal_login'] = $gagal + 1;
        $_SESSION['gagal_sejak'] = time();
        $galat = 'Username atau kata sandi salah.';
    }
}

$judul_halaman = 'Login';
$menu_aktif = '';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container narrow">
    <h2>Login Admin</h2>
    <?php if ($galat): ?><div class="alert alert-err"><?= e($galat) ?></div><?php endif; ?>
    <form method="post" class="form" autocomplete="off">
      <?= csrf_field() ?>
      <label>Username
        <input type="text" name="username" required autofocus>
      </label>
      <label>Kata sandi
        <input type="password" name="password" required>
      </label>
      <button class="btn" type="submit">Masuk</button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
