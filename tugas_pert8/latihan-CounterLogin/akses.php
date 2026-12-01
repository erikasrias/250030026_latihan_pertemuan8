<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const PASSWORD_SALT = 's3cr3t_s@lt';

function requireLogin() {
    if (empty($_SESSION['is_login'])) {
        header("Location: login.php");
        exit();
    }
}

function requireRole(array $roleDiizinkan) {
    requireLogin();
    if (!in_array($_SESSION['role'], $roleDiizinkan, true)) {
        http_response_code(403);
        echo "<script>alert('Anda tidak punya akses ke halaman ini.'); window.location.href = 'dashboard.php';</script>";
        exit();
    }
}

function namaCookieCounter(string $username): string {
    return 'jumlah_login_' . substr(hash('sha256', $username), 0, 10);
}

function tandaTangan(string $username, int $jumlah): string {
    return hash_hmac('sha256', $username . '|' . $jumlah, PASSWORD_SALT);
}

function bacaCounterLogin(string $username): int {
    $isi = $_COOKIE[namaCookieCounter($username)] ?? '';
    $bagian = explode('.', $isi, 2);
    if (count($bagian) !== 2 || !ctype_digit($bagian[0])) {
        return 0;
    }
    $jumlah = (int) $bagian[0];
    return hash_equals(tandaTangan($username, $jumlah), $bagian[1]) ? $jumlah : 0;
}

function tambahCounterLogin(string $username): int {
    $jumlah = bacaCounterLogin($username) + 1;
    setcookie(
        namaCookieCounter($username),
        $jumlah . '.' . tandaTangan($username, $jumlah),
        [
            'expires'  => time() + 60 * 60 * 24 * 365,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]
    );
    return $jumlah;
}
