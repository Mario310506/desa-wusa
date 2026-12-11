<?php
/**
 * Pengelola data umum (tambah, ubah, hapus) untuk berita, perangkat, layanan, potensi.
 * Cara kerja ditentukan oleh includes/modul.php.
 */
require __DIR__ . '/../includes/bootstrap.php';
wajib_admin();

$semua = require __DIR__ . '/../includes/modul.php';
$m = isset($_GET['m']) && is_string($_GET['m']) ? $_GET['m'] : '';
if (!isset($semua[$m])) {
    http_response_code(404);
    exit('Modul tidak ditemukan.');
}
$cfg   = $semua[$m];
$tabel = $cfg['tabel'];
$balik = 'admin/modul.php?m=' . $m;

$galat = [];
$data  = [];          // nilai yang ditampilkan di formulir
$aksi  = (isset($_GET['aksi']) && is_string($_GET['aksi'])) ? $_GET['aksi'] : 'daftar';
$id    = (int) ($_GET['id'] ?? 0);

/** Ambil satu baris dari tabel modul. */
$ambil = static function (int $id) use ($pdo, $tabel) {
    $st = $pdo->prepare("SELECT * FROM `$tabel` WHERE id = ?");
    $st->execute([$id]);
    return $st->fetch();
};

// =====================================================================
// PROSES PERMINTAAN POST
// =====================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $post = (string) ($_POST['aksi'] ?? '');
    $id   = (int) ($_POST['id'] ?? 0);

    // ---- Hapus ----
    if ($post === 'hapus') {
        $baris = $id > 0 ? $ambil($id) : false;
        if ($baris) {
            $pdo->prepare("DELETE FROM `$tabel` WHERE id = ?")->execute([$id]);
            foreach ($cfg['field'] as $f) {
                if ($f['type'] === 'image') {
                    hapus_gambar($baris[$f['name']] ?? null);
                }
            }
            flash('Data berhasil dihapus.');
        } else {
            flash('Data tidak ditemukan.', 'err');
        }
        redirect($balik);
    }

    // ---- Simpan (tambah / ubah) ----
    if ($post === 'simpan') {
        $lama = $id > 0 ? $ambil($id) : false;
        if ($id > 0 && !$lama) {
            flash('Data tidak ditemukan.', 'err');
            redirect($balik);
        }

        $nilai = [];
        $baru  = []; // berkas gambar yang baru diunggah (dihapus bila gagal)

        foreach ($cfg['field'] as $f) {
            $n = $f['name'];
            $t = $f['type'];

            if ($t === 'image') {
                try {
                    $b = unggah_gambar($n);
                } catch (RuntimeException $ex) {
                    $galat[] = $f['label'] . ': ' . $ex->getMessage();
                    continue;
                }
                if ($b !== null) {
                    $nilai[$n] = $b;
                    $baru[$n]  = $b;
                }
                continue;
            }

            $v = $_POST[$n] ?? '';
            $v = is_string($v) ? trim($v) : '';

            if ($t === 'checkbox') {
                $nilai[$n] = isset($_POST[$n]) ? 1 : 0;
                continue;
            }
            if ($t === 'number') {
                $nilai[$n] = (int) $v;
                continue;
            }
            if ($t === 'date') {
                $d = DateTime::createFromFormat('Y-m-d', $v);
                if (!$d || $d->format('Y-m-d') !== $v) {
                    $galat[] = $f['label'] . ' tidak valid.';
                } else {
                    $nilai[$n] = $v;
                }
                continue;
            }
            if ($t === 'select') {
                if (!isset($f['options'][$v])) {
                    $galat[] = $f['label'] . ' tidak valid.';
                } else {
                    $nilai[$n] = $v;
                }
                continue;
            }

            // text, textarea, textarea_besar
            if (!empty($f['required']) && $v === '') {
                $galat[] = $f['label'] . ' wajib diisi.';
            }
            if (!empty($f['max']) && mb_strlen($v) > $f['max']) {
                $galat[] = $f['label'] . ' maksimal ' . $f['max'] . ' karakter.';
            }
            $nilai[$n] = ($v === '') ? null : $v;
        }

        if ($galat) {
            foreach ($baru as $b) {
                hapus_gambar($b);
            }
            // Tampilkan kembali formulir dengan isian terakhir
            $data = $_POST;
            $data['id'] = $id;
            if ($lama) {
                foreach ($cfg['field'] as $f) {
                    if ($f['type'] === 'image') {
                        $data[$f['name']] = $lama[$f['name']];
                    }
                }
            }
            $aksi = $id > 0 ? 'ubah' : 'tambah';
        } else {
            if ($lama) {
                // Ubah
                $set = [];
                $par = [];
                foreach ($nilai as $kol => $isi) {
                    $set[] = "`$kol` = ?";
                    $par[] = $isi;
                }
                $par[] = $id;
                $pdo->prepare("UPDATE `$tabel` SET " . implode(', ', $set) . ' WHERE id = ?')->execute($par);
                foreach ($baru as $kol => $b) {
                    hapus_gambar($lama[$kol] ?? null); // hapus foto lama yang diganti
                }
                flash('Perubahan disimpan.');
            } else {
                // Tambah
                if (!empty($cfg['slug'])) {
                    $nilai['slug'] = slug_unik($tabel, (string) $nilai[$cfg['slug']]);
                }
                $kolom = array_keys($nilai);
                $tanda = implode(', ', array_fill(0, count($kolom), '?'));
                $daftar = '`' . implode('`, `', $kolom) . '`';
                $pdo->prepare("INSERT INTO `$tabel` ($daftar) VALUES ($tanda)")->execute(array_values($nilai));
                flash('Data berhasil ditambahkan.');
            }
            redirect($balik);
        }
    }
}

// =====================================================================
// SIAPKAN DATA UNTUK FORMULIR
// =====================================================================
if ($aksi === 'ubah' && !$data) {
    $baris = $ambil($id);
    if (!$baris) {
        flash('Data tidak ditemukan.', 'err');
        redirect($balik);
    }
    $data = $baris;
}
if ($aksi === 'tambah' && !$data) {
    $data = ['id' => 0, 'tanggal' => date('Y-m-d'), 'status' => 'terbit', 'aktif' => 1, 'urutan' => 0];
}

$judul_halaman = $cfg['judul'];
$menu_aktif = $m;
require __DIR__ . '/../includes/admin_header.php';

// =====================================================================
// TAMPILAN FORMULIR
// =====================================================================
if ($aksi === 'tambah' || $aksi === 'ubah'):
    $sedangUbah = ((int) ($data['id'] ?? 0)) > 0;
    ?>
<h2><?= $sedangUbah ? 'Ubah' : 'Tambah' ?> <?= e($cfg['judul']) ?></h2>
<?php if ($galat): ?>
  <div class="alert alert-err"><ul class="list"><?php foreach ($galat as $g): ?><li><?= e($g) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form">
  <?= csrf_field() ?>
  <input type="hidden" name="aksi" value="simpan">
  <input type="hidden" name="id" value="<?= (int) ($data['id'] ?? 0) ?>">

  <?php foreach ($cfg['field'] as $f):
      $n = $f['name'];
      $nilaiField = $data[$n] ?? '';
      ?>
    <?php if ($f['type'] === 'checkbox'): ?>
      <label class="cek-baris">
        <input type="checkbox" name="<?= e($n) ?>" value="1"<?= !empty($nilaiField) ? ' checked' : '' ?>>
        <?= e($f['label']) ?>
      </label>

    <?php elseif ($f['type'] === 'image'): ?>
      <label><?= e($f['label']) ?> (JPG/PNG/WEBP, maks. 3 MB)
        <input type="file" name="<?= e($n) ?>" accept="image/jpeg,image/png,image/webp,image/gif">
      </label>
      <?php if ($nilaiField): ?>
        <div class="foto-lama"><?= foto((string) $nilaiField, 'Foto saat ini') ?>
          <small>Foto saat ini. Pilih berkas baru hanya jika ingin menggantinya.</small></div>
      <?php endif; ?>

    <?php elseif ($f['type'] === 'select'): ?>
      <label><?= e($f['label']) ?>
        <select name="<?= e($n) ?>">
          <?php foreach ($f['options'] as $val => $teks): ?>
            <option value="<?= e($val) ?>"<?= (string) $nilaiField === (string) $val ? ' selected' : '' ?>><?= e($teks) ?></option>
          <?php endforeach; ?>
        </select>
      </label>

    <?php elseif ($f['type'] === 'textarea' || $f['type'] === 'textarea_besar'): ?>
      <label><?= e($f['label']) ?>
        <textarea name="<?= e($n) ?>" rows="<?= $f['type'] === 'textarea_besar' ? 12 : 4 ?>"<?= !empty($f['max']) ? ' maxlength="' . (int) $f['max'] . '"' : '' ?>><?= e($nilaiField) ?></textarea>
      </label>

    <?php else: ?>
      <label><?= e($f['label']) ?><?= !empty($f['required']) ? ' *' : '' ?>
        <input type="<?= $f['type'] === 'number' ? 'number' : ($f['type'] === 'date' ? 'date' : 'text') ?>"
               name="<?= e($n) ?>" value="<?= e($nilaiField) ?>"
               <?= !empty($f['max']) ? 'maxlength="' . (int) $f['max'] . '"' : '' ?>
               <?= !empty($f['required']) ? 'required' : '' ?>>
      </label>
    <?php endif; ?>
  <?php endforeach; ?>

  <div class="aksi-baris">
    <button class="btn" type="submit">Simpan</button>
    <a class="btn btn-outline-dark" href="<?= e(url($balik)) ?>">Batal</a>
  </div>
</form>

<?php
// =====================================================================
// TAMPILAN DAFTAR
// =====================================================================
else:
    // $cfg['urut'] berasal dari konfigurasi internal, bukan input pengguna
    $baris = $pdo->query("SELECT * FROM `$tabel` ORDER BY " . $cfg['urut'])->fetchAll();
    ?>
<div class="judul-baris">
  <h2><?= e($cfg['judul']) ?></h2>
  <a class="btn" href="<?= e(url($balik . '&aksi=tambah')) ?>">+ Tambah</a>
</div>

<?php if (!$baris): ?>
  <p class="note">Belum ada data.</p>
<?php else: ?>
<div class="tabel-bungkus">
<table class="tabel">
  <thead>
    <tr>
      <?php foreach ($cfg['kolom'] as $label): ?><th><?= e($label) ?></th><?php endforeach; ?>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($baris as $r): ?>
    <tr>
      <?php foreach ($cfg['kolom'] as $kol => $label): ?>
        <td>
          <?php
          $v = $r[$kol];
          if ($kol === 'tanggal') {
              echo e(tanggal_id($v));
          } elseif ($kol === 'aktif') {
              echo $v ? 'Ya' : 'Tidak';
          } else {
              echo e($v);
          }
          ?>
        </td>
      <?php endforeach; ?>
      <td class="aksi-sel">
        <a class="btn btn-kecil" href="<?= e(url($balik . '&aksi=ubah&id=' . (int) $r['id'])) ?>">Ubah</a>
        <form method="post" class="inline" data-konfirmasi="Hapus data ini? Tindakan tidak bisa dibatalkan.">
          <?= csrf_field() ?>
          <input type="hidden" name="aksi" value="hapus">
          <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
          <button class="btn btn-kecil btn-bahaya" type="submit">Hapus</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
