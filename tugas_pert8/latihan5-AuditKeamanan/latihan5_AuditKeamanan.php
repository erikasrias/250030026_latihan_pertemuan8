<?php
// Perbaikan 4: cookie session diberi atribut pengaman
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
require_once 'user.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Perbaikan 6: validasi input
    $username = $_POST['user'] ?? '';
    $password = $_POST['pass'] ?? '';

    if (!is_string($username) || !is_string($password)
        || trim($username) === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        // Perbaikan 1: data pengguna diambil dari database
        $data = (new users())->getUserByUsername(trim($username));

        // Perbaikan 1  verifikasi hash dan 7 penggunaan ==
        if ($data && password_verify($password, $data['password'])) {
            session_regenerate_id(true);       // Perbaikan 2
            $_SESSION = [];
            $_SESSION['login'] = true;
            $_SESSION['role']  = $data['role']; // Perbaikan 3
            header("Location: audit.php");
            exit();
        }
        $error = 'Username atau password salah.';
    }
}

$nama = $_GET['nama'] ?? 'Tamu';
if (!is_string($nama)) {
    $nama = 'Tamu';
}

// Perbaikan 5: cegah XSS
echo "Halo " . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
?>

<?php if (!empty($_SESSION['login'])): ?>
    <p>Login berhasil. Role: <?= htmlspecialchars($_SESSION['role']) ?></p>
<?php else: ?>
    <p><?= htmlspecialchars($error) ?></p>
    <form method="post">
        Username: <input type="text" name="user" required><br>
        Password: <input type="password" name="pass" required><br>
        <button type="submit">Login</button>
    </form>
<?php endif; ?>