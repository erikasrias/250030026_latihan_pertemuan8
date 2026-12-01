<?php
require_once 'akses.php';
requireRole(['admin']);   
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Admin</title></head>
<body>
    <h1>Halaman Admin</h1>
    <p>Halo, <?= htmlspecialchars($_SESSION['username']) ?> (role: <?= $_SESSION['role'] ?>)</p>
    <a href="admin.php">Admin</a> | <a href="editor.php">Editor</a> | <a href="dashboard.php">Beranda</a> | <a href="logout.php">Logout</a>
</body>
</html>
