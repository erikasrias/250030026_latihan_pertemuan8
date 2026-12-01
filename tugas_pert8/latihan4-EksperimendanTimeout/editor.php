<?php
require_once 'akses.php';
requireRole(['admin', 'editor']);   
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Editor</title></head>
<body>
    <h1>Halaman Editor</h1>
    <p>Halo, <?= htmlspecialchars($_SESSION['username']) ?> (role: <?= $_SESSION['role'] ?>)</p>
    <a href="admin.php">Admin</a> | <a href="editor.php">Editor</a> | <a href="dashboard.php">Beranda</a> | <a href="logout.php">Logout</a>
</body>
</html>
