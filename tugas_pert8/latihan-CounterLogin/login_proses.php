<?php
include 'user.php';
require_once 'akses.php';   

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$user = new users();
$dataUser = $user->getUserByUsername($username);

if ($dataUser && password_verify($password, $dataUser['password'])) {
    session_regenerate_id(true);
    $_SESSION['is_login'] = true;
    $_SESSION['username'] = $dataUser['username'];
    $_SESSION['role']     = $dataUser['role'];

    tambahCounterLogin($dataUser['username']);   
    $user->tambahLoginCount($dataUser['username']);

    if ($dataUser['role'] === 'admin') {
        header("Location: admin.php");
    } elseif ($dataUser['role'] === 'editor') {
        header("Location: editor.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

$_SESSION['error_login'] = 'Username atau password salah';
header("Location: login.php");
exit();