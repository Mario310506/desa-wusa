<?php
require __DIR__ . '/../includes/bootstrap.php';
wajib_admin();

// Daftar kolom pengaturan yang boleh diubah: kunci => [label, jenis, maks]
$kelompok = [
    'Identitas Desa' => [
        'nama_desa' => ['Nama desa', 'text', 100],
        'kecamatan' => ['Kecamatan', 'text', 100],
        'kabupaten' => ['Kabupaten/Kota', 'text', 100],
        'provinsi'  => ['Provinsi', 'text', 100],
        'tagline'   => ['Slogan di beranda', 'text', 200],
        'logo'        => ['Logo desa', 'image', 0],
        'hero_gambar' => ['Gambar latar beranda', 'image', 0],
    ],
    'Profil' => [
        'sejarah'       => ['Sejarah singkat (pisahkan paragraf dengan baris kosong)', 'textarea', 5000],
        'visi'          => ['Visi', 'textarea', 1000],
        'misi'          => ['Misi (satu baris = satu poin)', 'textarea', 2000],
        'batas_utara'   => ['Batas utara', 'text', 150],
        'batas_selatan' => ['Batas selatan', 'text', 150],
        'batas_timur'   => ['Batas timur', 'text', 150],
        'batas_barat'   => ['Batas barat', 'text', 150],
    ],
    'Data Desa (angka rekap)' => [
        'penduduk'        => ['Jumlah penduduk', 'number', 0],
        'laki_laki'       => ['Laki-laki', 'number', 0],
        'perempuan'       => ['Perempuan', 'number', 0],
        'kepala_keluarga' => ['Kepala keluarga', 'number', 0],
        'jumlah_dusun'    => ['Jumlah jaga/dusun', 'number', 0],
        'luas_wilayah'    => ['Luas wilayah (contoh: 250 ha)', 'text', 60],
    ],
    'Kontak' => [
        'alamat'        => ['Alamat kantor desa', 'text', 250],
        'telepon'       => ['Telepon', 'text', 40],
        'email'         => ['Email', 'text', 100],
        'whatsapp'      => ['WhatsApp (format 628xxxxxxxxxx)', 'text', 20],
        'jam_pelayanan' => ['Jam pelayanan', 'text', 120],
        'facebook'      => ['Alamat Facebook (https://...)', 'url', 250],
        'instagram'     => ['Alamat Instagram (https://...)', 'url', 250],
        'peta_embed'    => ['Alamat embed Google Maps (isi atribut src dari kode "Sematkan peta")', 'url', 600],
    ],
];

$galat = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $simpan = [];
    $baruGambar = [];

    foreach ($kelompok as $isi) {
        foreach ($isi as $kunci => [$label, $jenis, $maks]) {
            if ($jenis === 'image') {
                try {
                    $b = unggah_gambar($kunci);
                } catch (RuntimeException $ex) {
                    $galat[] = $label . ': ' . $ex->getMessage();
                    continue;
                }
                if ($b !== null) {
                    $simpan[$kunci] = $b;
                    $baruGambar[$kunci] = $b;
                }
                continue;
            }
            $v = $_POST[$kunci] ?? '';
            $v = is_string($v) ? trim($v) : '';
            if ($jenis === 'number') {
                $v = (string) max(0, (int) $v);
            } elseif ($maks > 0 && mb_strlen($v) > $maks) {
                $galat[] = $label . ' maksimal ' . $maks . ' karakter.';
                continue;
            }
            if ($jenis === 'url' && $v !== '' && !preg_match('#^https://#i', $v)) {
                $galat[] = $label . ' harus diawali https://';
                continue;
            }
            if ($kunci === 'whatsapp') {
                $v = preg_replace('/\D+/', '', $v);
            }
            $simpan[$kunci] = $v;
        }
    }

    if ($galat) {
        foreach ($baruGambar as $b) {
            hapus_gambar($b);
        }
    } else {
        // Ambil nilai gambar lama untuk dihapus bila diganti
        $lama = [];
        foreach ($pdo->query('SELECT kunci, nilai FROM pengaturan') as $r) {
            $lama[$r['kunci']] = $r['nilai'];
        }
        $st = $pdo->prepare('INSERT INTO pengaturan (kunci, nilai) VALUES (?, ?)
                             ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)');
        foreach ($simpan as $k => $v) {
            $st->execute([$k, $v]);
        }
        foreach ($baruGambar as $k => $b) {
            hapus_gambar($lama[$k] ?? null);
        }
        flash('Pengaturan disimpan.');
        redirect('admin/pengaturan.php');
    }
}

$judul_halaman = 'Pengaturan Desa';
$menu_aktif = 'pengaturan';
require __DIR__ . '/../includes/admin_header.php';
?>
<h2>Pengaturan Desa</h2>
<?php if ($galat): ?>
  <div class="alert alert-err"><ul class="list"><?php foreach ($galat as $g): ?><li><?= e($g) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form">
  <?= csrf_field() ?>
  <?php foreach ($kelompok as $judulKel => $isi): ?>
    <fieldset>
      <legend><?= e($judulKel) ?></legend>
      <?php foreach ($isi as $kunci => [$label, $jenis, $maks]):
          $nilai = $_SERVER['REQUEST_METHOD'] === 'POST' && $jenis !== 'image'
              ? (string) ($_POST[$kunci] ?? '')
              : setting($kunci); ?>
        <?php if ($jenis === 'textarea'): ?>
          <label><?= e($label) ?>
            <textarea name="<?= e($kunci) ?>" rows="5" maxlength="<?= (int) $maks ?>"><?= e($nilai) ?></textarea>
          </label>
        <?php elseif ($jenis === 'image'): ?>
          <label><?= e($label) ?> (JPG/PNG/WEBP, maks. 3 MB)
            <input type="file" name="<?= e($kunci) ?>" accept="image/jpeg,image/png,image/webp,image/gif">
          </label>
          <?php if (setting($kunci)): ?>
            <div class="foto-lama"><?= foto(setting($kunci), 'Saat ini') ?><small>Saat ini</small></div>
          <?php endif; ?>
        <?php else: ?>
          <label><?= e($label) ?>
            <input type="<?= $jenis === 'number' ? 'number' : 'text' ?>" name="<?= e($kunci) ?>"
                   value="<?= e($nilai) ?>"<?= $maks ? ' maxlength="' . (int) $maks . '"' : '' ?><?= $jenis === 'number' ? ' min="0"' : '' ?>>
          </label>
        <?php endif; ?>
      <?php endforeach; ?>
    </fieldset>
  <?php endforeach; ?>
  <button class="btn" type="submit">Simpan Pengaturan</button>
</form>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
