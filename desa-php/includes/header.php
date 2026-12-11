<?php
/** Kepala halaman publik. Variabel: $judul_halaman, $menu_aktif */
$judul_halaman = $judul_halaman ?? 'Beranda';
$menu_aktif    = $menu_aktif ?? '';
$nama_desa     = setting('nama_desa', 'Desa');
$logo          = setting('logo');

$menu = [
    'beranda'     => ['Beranda', 'index.php'],
    'profil'      => ['Profil', 'profil.php'],
    'pemerintahan'=> ['Pemerintahan', 'pemerintahan.php'],
    'data'        => ['Data', 'data-desa.php'],
    'layanan'     => ['Layanan', 'layanan.php'],
    'potensi'     => ['Potensi', 'potensi.php'],
    'berita'      => ['Berita', 'berita.php'],
    'kontak'      => ['Kontak', 'kontak.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul_halaman) ?> - <?= e($nama_desa) ?></title>
  <meta name="description" content="Website resmi <?= e($nama_desa) ?>, <?= e(setting('kecamatan')) ?>, <?= e(setting('kabupaten')) ?>, <?= e(setting('provinsi')) ?>.">
  <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
</head>
<body>
<header class="navbar">
  <div class="container nav-inner">
    <a class="brand" href="<?= e(url('index.php')) ?>">
      <?php if ($logo && is_file(__DIR__ . '/../uploads/' . $logo)): ?>
        <img src="<?= e(url('uploads/' . $logo)) ?>" alt="Logo <?= e($nama_desa) ?>">
      <?php endif; ?>
      <span><?= e($nama_desa) ?></span>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false">&#9776;</button>
    <nav id="navMenu" class="nav-menu">
      <?php foreach ($menu as $kunci => [$label, $href]): ?>
        <a href="<?= e(url($href)) ?>"<?= $menu_aktif === $kunci ? ' class="aktif"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <?php if (admin_login()): ?>
        <a href="<?= e(url('admin/index.php')) ?>">Admin</a>
      <?php else: ?>
        <a href="<?= e(url('login.php')) ?>">Login</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main>
