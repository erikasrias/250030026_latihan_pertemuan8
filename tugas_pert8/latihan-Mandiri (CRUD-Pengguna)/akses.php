<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function hapusSession() {
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    session_destroy();
}

function requireLogin() {
    if (empty($_SESSION['is_login'])) {
        header("Location: login.php");
        exit();
    }

    // Timeout: tidak aktif lebih lama dari expire_time (diatur di login_proses.php)
    $terakhir = $_SESSION['last_activity'] ?? 0;
    $batas    = $_SESSION['expire_time'] ?? 3600;
    if (time() - $terakhir > $batas) {
        hapusSession();
        header("Location: login.php?expired=1");
        exit();
    }
    $_SESSION['last_activity'] = time();
}

function requireRole(array $roleDiizinkan) {
    requireLogin();
    if (!in_array($_SESSION['role'], $roleDiizinkan, true)) {
        http_response_code(403);
        echo "<script>alert('Anda tidak punya akses ke halaman ini.'); window.location.href = 'dashboard.php';</script>";
        exit();
    }
}
