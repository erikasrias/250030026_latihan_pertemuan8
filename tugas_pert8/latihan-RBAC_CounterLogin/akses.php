<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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
