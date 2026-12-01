<?php
include 'user.php';
require_once 'akses.php';

$username = $_POST['username'];
$password = $_POST['password'];

$user = new users();
$dataUser = $user->getUserByUsername($username);

if ($dataUser && password_verify($password, $dataUser['password'])) {
    session_regenerate_id(true);               
    $_SESSION['is_login'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['role']     = $dataUser['role']; 
    $_SESSION['last_activity'] = time();
    $_SESSION['expire_time'] = 120;           
    $_SESSION['user_agent']  = sidikJari();   

    
    if ($dataUser['role'] === 'admin') {
        header("Location: admin.php");
    } elseif ($dataUser['role'] === 'editor') {
        header("Location: editor.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
} else {
    echo "Username atau password salah. <a href='login.php'>Coba lagi</a>";
}
