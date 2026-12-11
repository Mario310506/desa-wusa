</main>
<?php
$wa = preg_replace('/\D+/', '', setting('whatsapp'));
?>
<footer class="footer">
  <div class="container footer-grid">
    <div>
      <h4><?= e(setting('nama_desa', 'Desa')) ?></h4>
      <p>Kecamatan <?= e(setting('kecamatan')) ?>, <?= e(setting('kabupaten')) ?><br><?= e(setting('provinsi')) ?></p>
    </div>
    <div>
      <h4>Kontak</h4>
      <p><?= e(setting('alamat')) ?></p>
      <?php if (setting('telepon')): ?><p>Telp: <?= e(setting('telepon')) ?></p><?php endif; ?>
      <?php if (setting('email')): ?><p>Email: <?= e(setting('email')) ?></p><?php endif; ?>
    </div>
    <div>
      <h4>Jam Pelayanan</h4>
      <p><?= e(setting('jam_pelayanan')) ?></p>
    </div>
  </div>
  <div class="container footer-copy">
    &copy; <?= date('Y') ?> Pemerintah <?= e(setting('nama_desa', 'Desa')) ?>. Hak cipta dilindungi.
  </div>
</footer>
<?php if ($wa !== ''): ?>
  <a class="wa-float" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">💬 Chat kami</a>
<?php endif; ?>
<script src="<?= e(url('assets/script.js')) ?>"></script>
</body>
</html>
