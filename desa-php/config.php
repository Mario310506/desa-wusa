<?php
/**
 * PENGATURAN KONEKSI DATABASE
 * Di XAMPP biasanya tidak perlu diubah.
 * Di hosting: isi dengan data dari cPanel (nama database, pengguna, kata sandi).
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_desa');
define('DB_USER', 'root');
define('DB_PASS', '');

// Batas ukuran unggahan gambar (byte). 3 MB.
define('MAX_UPLOAD', 3 * 1024 * 1024);

// Tampilkan pesan error rinci? Isi false saat sudah dipasang di hosting.
define('DEBUG', true);

// Alamat dasar situs, terdeteksi otomatis (contoh: /desa-php di XAMPP, kosong di hosting).
$__root = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
$__dir  = realpath(__DIR__);
$__base = '';
if ($__root && $__dir) {
    $__root = str_replace('\\', '/', $__root);
    $__dir  = str_replace('\\', '/', $__dir);
    if (strpos($__dir, $__root) === 0) {
        $__base = rtrim(substr($__dir, strlen($__root)), '/');
    }
}
define('BASE_URL', $__base);
unset($__root, $__dir, $__base);
