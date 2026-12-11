<?php
require __DIR__ . '/includes/bootstrap.php';

// Keluar hanya lewat POST (dengan token) agar tidak bisa dipicu dari tautan luar.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $c = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $c['path'], $c['domain'], $c['secure'], $c['httponly']);
    }
    session_destroy();
}
redirect('index.php');
