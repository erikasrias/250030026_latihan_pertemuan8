<?php
require_once 'akses.php';
require_once 'user.php';

function gagalLogin(string $pesan, string $username = '') {
    $_SESSION['error_login']   = $pesan;
    $_SESSION['username_lama'] = $username;
    header("Location: login.php");
    exit();
}

// File ini hanya boleh diakses lewat form login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$token    = $_POST['csrf'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!is_string($token) || !is_string($username) || !is_string($password)) {
    gagalLogin('Data login tidak valid.');
}
if (empty($_SESSION['csrf_login']) || !hash_equals($_SESSION['csrf_login'], $token)) {
    gagalLogin('Formulir kedaluwarsa. Silakan coba lagi.');
}

$username = trim($username);
if ($username === '' || $password === '') {
    gagalLogin('Username dan password wajib diisi.', $username);
}

$user     = new users();
$dataUser = $user->getUserByUsername($username);

if (!$dataUser || !password_verify($password, $dataUser['password'])) {
    gagalLogin('Username atau password salah.', $username);
}

session_regenerate_id(true);   // cegah session fixation
$_SESSION = [];                // buang data session sebelum login
$_SESSION['is_login']      = true;
$_SESSION['username']      = $dataUser['username'];
$_SESSION['role']          = $dataUser['role'];
$_SESSION['last_activity'] = time();
$_SESSION['expire_time']   = 3600;   // ubah ke 120 untuk uji timeout 2 menit

if ($dataUser['role'] === 'admin') {
    header("Location: crud.php");
} elseif ($dataUser['role'] === 'editor') {
    header("Location: crud.php");
} else {
    header("Location: crud.php");
}
exit();
