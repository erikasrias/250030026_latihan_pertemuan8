<?php
session_start();
// echo $_SESSION['username'];

if (!isset($_SESSION['is_login']) ) {
   echo "<script>alert('Anda harus login terlebih dahulu.'); window.location.href = 'login.php';</script>";
}
echo "Selamat datang, " . $_SESSION['username'] . "! <a href='logout.php'>Logout</a>";
?>