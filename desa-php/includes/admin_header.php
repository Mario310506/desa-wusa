<?php
/** Kepala halaman admin. Variabel: $judul_halaman, $menu_aktif */
wajib_admin();
$judul_halaman = $judul_halaman ?? 'Admin';
$menu_aktif    = $menu_aktif ?? '';

$belumBaca = (int) $pdo->query('SELECT COUNT(*) FROM pesan WHERE dibaca = 0')->fetchColumn();
$menuAdmin = [
    'dashboard'  => ['Dashboard', 'admin/index.php'],
    'berita'     => ['Berita', 'admin/modul.php?m=berita'],
    'perangkat'  => ['Perangkat Desa', 'admin/modul.php?m=perangkat'],
    'layanan'    => ['Layanan', 'admin/modul.php?m=layanan'],
    'potensi'    => ['Potensi', 'admin/modul.php?m=potensi'],
    'pesan'      => ['Pesan Masuk' . ($belumBaca ? " ($belumBaca)" : ''), 'admin/pesan.php'],
    'pengaturan' => ['Pengaturan Desa', 'admin/pengaturan.php'],
    'password'   => ['Ganti Kata Sandi', 'admin/password.php'],
];
$f = flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($judul_halaman) ?> - Admin</title>
  <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
</head>
<body class="admin">
<header class="navbar">
  <div class="container nav-inner">
    <a class="brand" href="<?= e(url('admin/index.php')) ?>"><span>Admin <?= e(setting('nama_desa', 'Desa')) ?></span></a>
    <button class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false">&#9776;</button>
    <nav id="navMenu" class="nav-menu">
      <a href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener">Lihat Website</a>
      <form method="post" action="<?= e(url('logout.php')) ?>" class="inline">
        <?= csrf_field() ?>
        <button type="submit" class="linklike">Keluar</button>
      </form>
    </nav>
  </div>
</header>
<div class="container admin-wrap">
  <aside class="admin-side">
    <nav>
      <?php foreach ($menuAdmin as $k => [$label, $href]): ?>
        <a href="<?= e(url($href)) ?>"<?= $menu_aktif === $k ? ' class="aktif"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
  </aside>
  <main class="admin-main">
    <?php if ($f): ?><div class="alert alert-<?= e($f['jenis']) ?>"><?= e($f['pesan']) ?></div><?php endif; ?>
