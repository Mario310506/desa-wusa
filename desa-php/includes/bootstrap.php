<?php
/**
 * Dimuat di awal setiap halaman: koneksi database, sesi, dan fungsi bantu.
 */
require_once __DIR__ . '/../config.php';

mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Makassar');

if (DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// ---- Sesi yang lebih aman ----
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

// ---- Koneksi database (PDO) ----
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $ex) {
    http_response_code(500);
    echo '<h2>Koneksi database gagal</h2>';
    echo '<p>Pastikan MySQL di XAMPP sudah menyala, database <b>db_desa</b> sudah diimpor, '
       . 'dan pengaturan di <code>config.php</code> sudah benar.</p>';
    if (DEBUG) {
        echo '<pre>' . htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
    }
    exit;
}

// =====================================================================
// FUNGSI BANTU
// =====================================================================

/** Escape keluaran HTML (cegah XSS). */
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Buat URL relatif terhadap folder situs. */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/** Ambil satu nilai pengaturan desa. */
function setting(string $kunci, string $bawaan = ''): string
{
    global $pdo;
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach ($pdo->query('SELECT kunci, nilai FROM pengaturan') as $r) {
            $cache[$r['kunci']] = (string) $r['nilai'];
        }
    }
    return (isset($cache[$kunci]) && $cache[$kunci] !== '') ? $cache[$kunci] : $bawaan;
}

/** Pecah teks per baris menjadi array (baris kosong dibuang). */
function baris(string $teks): array
{
    $hasil = [];
    foreach (preg_split('/\R/u', $teks) as $b) {
        $b = trim($b);
        if ($b !== '') {
            $hasil[] = $b;
        }
    }
    return $hasil;
}

/** Ubah teks biasa menjadi paragraf HTML yang aman. */
function paragraf(string $teks): string
{
    $out = '';
    foreach (preg_split('/\R{2,}/u', trim($teks)) as $p) {
        $p = trim($p);
        if ($p !== '') {
            $out .= '<p>' . nl2br(e($p)) . '</p>';
        }
    }
    return $out;
}

function slugify(string $teks): string
{
    $teks = mb_strtolower($teks);
    $teks = preg_replace('/[^\p{L}\p{N}]+/u', '-', $teks);
    $teks = trim($teks, '-');
    $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $teks);
    if ($ascii !== false && $ascii !== '') {
        $teks = preg_replace('/[^a-z0-9-]+/', '', strtolower($ascii));
    }
    return $teks !== '' ? $teks : 'item';
}

/** Slug unik pada tabel tertentu (tabel/kolom hanya dari konfigurasi internal). */
function slug_unik(string $tabel, string $teks, int $abaikanId = 0): string
{
    global $pdo;
    $dasar = mb_substr(slugify($teks), 0, 150);
    $slug  = $dasar;
    $i = 2;
    while (true) {
        $st = $pdo->prepare("SELECT COUNT(*) FROM `$tabel` WHERE slug = ? AND id <> ?");
        $st->execute([$slug, $abaikanId]);
        if ((int) $st->fetchColumn() === 0) {
            return $slug;
        }
        $slug = $dasar . '-' . $i++;
    }
}

function tanggal_id(?string $tgl): string
{
    if (!$tgl) {
        return '';
    }
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tgl);
    if (!$t) {
        return e($tgl);
    }
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}

function angka($n): string
{
    return number_format((float) $n, 0, ',', '.');
}

/** Tag gambar dari folder uploads, atau kotak kosong jika belum ada foto. */
function foto(?string $berkas, string $alt = '', string $kelas = ''): string
{
    if ($berkas && is_file(__DIR__ . '/../uploads/' . $berkas)) {
        return '<img class="' . e($kelas) . '" src="' . e(url('uploads/' . $berkas))
             . '" alt="' . e($alt) . '" loading="lazy">';
    }
    return '<div class="noimg ' . e($kelas) . '" aria-hidden="true"></div>';
}

// ---- Pesan kilat (flash) ----
function flash(?string $pesan = null, string $jenis = 'ok')
{
    if ($pesan !== null) {
        $_SESSION['flash'] = ['pesan' => $pesan, 'jenis' => $jenis];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// ---- CSRF ----
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_cek(): void
{
    $kirim = $_POST['csrf'] ?? '';
    if (!is_string($kirim) || !hash_equals($_SESSION['csrf'] ?? '', $kirim)) {
        http_response_code(400);
        exit('Permintaan tidak valid (token keamanan salah). Muat ulang halaman lalu coba lagi.');
    }
}

// ---- Otentikasi admin ----
function admin_login(): bool
{
    return !empty($_SESSION['admin_id']);
}

function wajib_admin(): void
{
    if (!admin_login()) {
        redirect('login.php');
    }
}

// ---- Unggah gambar ----
/**
 * Proses unggahan gambar. Mengembalikan nama berkas baru, null bila tidak ada
 * berkas diunggah, atau melempar RuntimeException bila berkas ditolak.
 */
function unggah_gambar(string $nama): ?string
{
    if (empty($_FILES[$nama]) || $_FILES[$nama]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $f = $_FILES[$nama];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Unggahan gagal (kode ' . (int) $f['error'] . ').');
    }
    if ($f['size'] > MAX_UPLOAD) {
        throw new RuntimeException('Ukuran gambar maksimal ' . (MAX_UPLOAD / 1024 / 1024) . ' MB.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($f['tmp_name']);
    $ekstensi = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if (!isset($ekstensi[$mime])) {
        throw new RuntimeException('Format gambar harus JPG, PNG, WEBP, atau GIF.');
    }
    if (@getimagesize($f['tmp_name']) === false) {
        throw new RuntimeException('Berkas bukan gambar yang valid.');
    }
    $berkas = bin2hex(random_bytes(10)) . '.' . $ekstensi[$mime];
    $tujuan = __DIR__ . '/../uploads/' . $berkas;
    if (!move_uploaded_file($f['tmp_name'], $tujuan)) {
        throw new RuntimeException('Gagal menyimpan gambar. Periksa izin folder uploads.');
    }
    return $berkas;
}

function hapus_gambar(?string $berkas): void
{
    if ($berkas && preg_match('/^[a-f0-9]{20}\.(jpg|png|webp|gif)$/', $berkas)) {
        $p = __DIR__ . '/../uploads/' . $berkas;
        if (is_file($p)) {
            @unlink($p);
        }
    }
}
