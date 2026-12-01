<?php
require_once 'akses.php';

require_once 'user.php';
$jumlahDb = (new users())->getLoginCount($_SESSION['username']);

requireRole(['admin', 'editor', 'viewer']);   

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])){ 
    $_SESSION['count'] = 0;
    header("Location: dashboard.php");
    exit();
 }
 $_SESSION['count'] = ($_SESSION['count'] ?? 0) + 1;
 $jumlahLogin = bacaCounterLogin($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Beranda</title></head>
<body>
    <h1>Beranda</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?> (role: <?= $_SESSION['role'] ?>)</p>
    <!-- <p>Anda sudah login sebanyak <?= $jumlahLogin ?> kali</p>
    <p>Anda telah mengunjungi halaman ini <?= $_SESSION['count'] ?> kali</p> -->
    <p>Jumlah login (cookie): <?= $jumlahLogin ?> kali</p>
    <p>Jumlah login (database): <?= $jumlahDb ?> kali</p>
    <form method="post">
        <button type="submit" name="reset">Reset Counter</button>
    </form>
    <a href="admin.php">Admin</a> | <a href="editor.php">Editor</a> | <a href="dashboard.php">Beranda</a> | <a href="logout.php">Logout</a>
</body>
</html>
