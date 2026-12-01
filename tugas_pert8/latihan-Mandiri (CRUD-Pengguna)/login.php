<?php
require_once 'akses.php';

if (!empty($_SESSION['is_login'])) {
    header("Location: dashboard.php");
    exit();
}

if (empty($_SESSION['csrf_login'])) {
    $_SESSION['csrf_login'] = bin2hex(random_bytes(32));
}

$error    = $_SESSION['error_login'] ?? '';
$username = $_SESSION['username_lama'] ?? '';
unset($_SESSION['error_login'], $_SESSION['username_lama']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>

    <?php if (isset($_GET['expired'])): ?>
        <p style="color:red">Sesi Anda berakhir. Silakan login kembali.</p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="login_proses.php" method="POST">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf_login'] ?>">

        <label for="username">Username:</label>
        <input type="text" name="username" id="username"
               value="<?= htmlspecialchars($username) ?>" required autofocus><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br><br>

        <input type="submit" value="Login">
    </form>
</body>
</html>
