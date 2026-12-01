<?php
require_once 'akses.php';
requireRole(['admin', 'editor', 'viewer']);   
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Beranda</title></head>
<body>
    <h1>Beranda</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?> (role: <?= $_SESSION['role'] ?>)</p>
    <a href="admin.php">Admin</a> | <a href="editor.php">Editor</a> | <a href="dashboard.php">Beranda</a> | <a href="logout.php">Logout</a>
</body>
</html>
