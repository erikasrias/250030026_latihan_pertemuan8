<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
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

function paksaLogout() {
    hapusSession();
    header("Location: login.php?expired=1");
    exit();
}

function sidikJari() {
    return hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
}

function requireLogin() {
    if (empty($_SESSION['is_login'])) {
        header("Location: login.php");
        exit();
    }

    // idle timeout
    $terakhir = $_SESSION['last_activity'] ?? 0;
    $batas    = $_SESSION['expire_time'] ?? 120;
    if (time() - $terakhir > $batas) {
        paksaLogout();
    }

    // fingerprint User-Agent
    if (!hash_equals($_SESSION['user_agent'] ?? '', sidikJari())) {
        paksaLogout();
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