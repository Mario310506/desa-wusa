<?php
require __DIR__ . '/../includes/bootstrap.php';
wajib_admin();

$hitung = static function (string $tabel) use ($pdo): int {
    // $tabel hanya dari literal di bawah ini
    return (int) $pdo->query("SELECT COUNT(*) FROM `$tabel`")->fetchColumn();
};
$jmlBerita  = $hitung('berita');
$jmlLayanan = $hitung('layanan');
$jmlPotensi = $hitung('potensi');
$jmlPesan   = (int) $pdo->query('SELECT COUNT(*) FROM pesan WHERE dibaca = 0')->fetchColumn();

$judul_halaman = 'Dashboard';
$menu_aktif = 'dashboard';
require __DIR__ . '/../includes/admin_header.php';
?>
<h2>Dashboard</h2>
<p>Halo, <?= e($_SESSION['admin_nama'] ?? 'Admin') ?>. Kelola isi website desa dari menu di samping.</p>

<div class="stats">
  <a class="stat stat-link" href="<?= e(url('admin/modul.php?m=berita')) ?>"><span class="stat-num"><?= $jmlBerita ?></span><span>Berita</span></a>
  <a class="stat stat-link" href="<?= e(url('admin/modul.php?m=layanan')) ?>"><span class="stat-num"><?= $jmlLayanan ?></span><span>Layanan</span></a>
  <a class="stat stat-link" href="<?= e(url('admin/modul.php?m=potensi')) ?>"><span class="stat-num"><?= $jmlPotensi ?></span><span>Potensi</span></a>
  <a class="stat stat-link" href="<?= e(url('admin/pesan.php')) ?>"><span class="stat-num"><?= $jmlPesan ?></span><span>Pesan belum dibaca</span></a>
</div>

<h3>Langkah awal yang disarankan</h3>
<ol class="list">
  <li>Ganti kata sandi bawaan di menu <b>Ganti Kata Sandi</b>.</li>
  <li>Isi nama kecamatan, kabupaten, kontak, dan data desa di <b>Pengaturan Desa</b>.</li>
  <li>Isi <b>Perangkat Desa</b>, <b>Layanan</b>, dan <b>Potensi</b>.</li>
  <li>Tulis <b>Berita</b> pertama dan unggah foto.</li>
</ol>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
