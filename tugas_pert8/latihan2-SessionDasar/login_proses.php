<?php
include 'user.php';
 session_start();

$username = $_POST['username'];
$password = $_POST['password'];

$user = new users();
$dataUser = $user->getUserByEmail($username);

if ($dataUser && password_verify($password, $dataUser['password'])) {
    $_SESSION['is_login'] = true;
    $_SESSION['username'] = $username;
    header("Location: dashboard.php");
    exit();
} else {
    // echo "Username atau password salah.";
    $_SESSION['flash'] = "Username atau password salah.";
    header("Location: login.php");
    exit();
}
?>