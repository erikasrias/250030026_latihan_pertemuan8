<?php
require_once 'akses.php';
require_once 'user.php';
requireLogin();

// KEBIJAKAN AKSES
const IZIN = [
    'lihat'  => ['admin', 'editor', 'viewer'],
    'ubah'   => ['admin', 'editor'],
    'tambah' => ['admin'],
    'hapus'  => ['admin'],
];
const DAFTAR_ROLE = ['admin', 'editor', 'viewer'];

// Memakai class users yang sudah ada, ditambah fungsi lihat, ubah, dan hapus
class CrudUser extends users {
    public function semua() {
        $result = $this->conn->query("SELECT Id AS id, username, email, role FROM users ORDER BY Id");
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function cariId($id) {
        $stmt = $this->conn->prepare("SELECT Id AS id, username, email, role FROM users WHERE Id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data;
    }

    public function sudahDipakai($username, $email, $kecualiId) {
        $stmt = $this->conn->prepare(
            "SELECT Id FROM users WHERE (username = ? OR email = ?) AND Id <> ?");
        $stmt->bind_param("ssi", $username, $email, $kecualiId);
        $stmt->execute();
        $ada = (bool) $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $ada;
    }

    public function ubahData($id, $username, $email, $role) {
        $stmt = $this->conn->prepare("UPDATE users SET username = ?, email = ?, role = ? WHERE Id = ?");
        $stmt->bind_param("sssi", $username, $email, $role, $id);
        $stmt->execute();
        $stmt->close();
    }

    public function ubahPassword($id, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE users SET password = ? WHERE Id = ?");
        $stmt->bind_param("si", $hash, $id);
        $stmt->execute();
        $stmt->close();
    }

    public function hapus($id) {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE Id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

$model = new CrudUser();

// Role dibaca ulang dari database agar perubahan hak akses langsung berlaku
$saya = $model->getUserByUsername($_SESSION['username']);
if (!$saya) {
    header("Location: logout.php");
    exit();
}
$_SESSION['role'] = $saya['role'];
$idSaya = (int) ($saya['Id'] ?? $saya['id']);

function boleh(string $aksi): bool {
    return in_array($_SESSION['role'], IZIN[$aksi] ?? [], true);
}

function e($teks): string {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function input(string $kunci): string {
    return isset($_POST[$kunci]) && is_string($_POST[$kunci]) ? $_POST[$kunci] : '';
}

function tolak(int $kode, string $pesan) {
    http_response_code($kode);
    echo '<meta charset="UTF-8"><p>' . e($pesan) . '</p><a href="crud.php">Kembali</a>';
    exit();
}

function selesai(string $pesan) {
    $_SESSION['flash'] = $pesan;
    header("Location: crud.php");
    exit();
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$aksi = $_GET['aksi'] ?? 'lihat';
if (!is_string($aksi) || !isset(IZIN[$aksi])) {
    tolak(404, 'Halaman tidak ditemukan.');
}
if (!boleh($aksi)) {
    tolak(403, 'Akses ditolak. Role Anda tidak punya izin untuk aksi ini.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], input('csrf'))) {
    tolak(400, 'Token formulir tidak valid.');
}

// ===== HAPUS =====
if ($aksi === 'hapus') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        tolak(405, 'Metode tidak diizinkan.');
    }
    $id = (int) input('id');
    if ($id === $idSaya) {
        selesai('Anda tidak bisa menghapus akun sendiri.');
    }
    $model->hapus($id);
    selesai('Data berhasil dihapus.');
}

// ===== TAMBAH DAN UBAH =====
$error = '';
$id    = 0;
$data  = ['username' => '', 'email' => '', 'role' => 'viewer'];

if ($aksi === 'ubah') {
    $id   = (int) ($_GET['id'] ?? 0);
    $data = $model->cariId($id);
    if (!$data) {
        tolak(404, 'Data tidak ditemukan.');
    }
    // Editor tidak boleh mengubah akun admin
    if ($_SESSION['role'] !== 'admin' && $data['role'] === 'admin') {
        tolak(403, 'Hanya admin yang boleh mengubah akun admin.');
    }
}

// Role dan password hanya diatur admin
$isAdmin    = $_SESSION['role'] === 'admin';
$aturRole   = $isAdmin && $id !== $idSaya;
$formDibuka = $aksi === 'tambah' || $aksi === 'ubah';

if ($formDibuka && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['username'] = trim(input('username'));
    $data['email']    = trim(input('email'));
    if ($aturRole) {
        $data['role'] = input('role');
    }
    $password = $isAdmin ? input('password') : '';

    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $data['username'])) {
        $error = 'Username 3-50 karakter: huruf, angka, atau garis bawah.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif ($model->sudahDipakai($data['username'], $data['email'], $id)) {
        $error = 'Username atau email sudah dipakai.';
    } elseif (!in_array($data['role'], DAFTAR_ROLE, true)) {
        $error = 'Role tidak valid.';
    } elseif (($aksi === 'tambah' || $password !== '') && strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($aksi === 'tambah') {
        $model->createUser($data['username'], $data['email'], $password, $data['role']);
        selesai('Data berhasil ditambahkan.');
    } else {
        $model->ubahData($id, $data['username'], $data['email'], $data['role']);
        if ($password !== '') {
            $model->ubahPassword($id, $password);
        }
        if ($id === $idSaya) {
            $_SESSION['username'] = $data['username'];
        }
        selesai('Data berhasil diubah.');
    }
}

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Pengguna</title>
    <!-- <style>
        body { font-family: Arial, sans-serif; max-width: 760px; margin: 24px auto; padding: 0 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        td form { display: inline; margin-left: 8px; }
        label { display: block; margin-bottom: 12px; }
    </style> -->
</head>
<body>
    <h1>Kelola Data Pengguna</h1>
    <p>Login sebagai <?= e($_SESSION['username']) ?> (role: <?= e($_SESSION['role']) ?>)</p>
    <p><a href="dashboard.php">Beranda</a> | <a href="crud.php">Data Pengguna</a> | <a href="logout.php">Logout</a></p>

<?php if ($flash): ?><p style="color:green"><?= e($flash) ?></p><?php endif; ?>
<?php if ($error): ?><p style="color:red"><?= e($error) ?></p><?php endif; ?>

<?php if ($formDibuka): ?>
    <h2><?= $aksi === 'tambah' ? 'Tambah Data' : 'Ubah Data' ?></h2>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <label>Username: <input type="text" name="username" value="<?= e($data['username']) ?>" required></label>
        <label>Email: <input type="email" name="email" value="<?= e($data['email']) ?>" required></label>
        <?php if ($isAdmin): ?>
            <label>Password<?= $aksi === 'ubah' ? ' (kosongkan jika tidak diubah)' : '' ?>:
                <input type="password" name="password" autocomplete="new-password" <?= $aksi === 'tambah' ? 'required' : '' ?>></label>
        <?php endif; ?>
        <?php if ($aturRole): ?>
            <label>Role:
                <select name="role">
                    <?php foreach (DAFTAR_ROLE as $r): ?>
                        <option value="<?= $r ?>" <?= $data['role'] === $r ? 'selected' : '' ?>><?= $r ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
        <button type="submit">Simpan</button>
        <a href="crud.php">Batal</a>
    </form>
<?php else: ?>
    <?php if (boleh('tambah')): ?><p><a href="crud.php?aksi=tambah">+ Tambah Data</a></p><?php endif; ?>
    <table>
        <tr>
            <th>No</th><th>Username</th><th>Email</th><th>Role</th>
            <?php if (boleh('ubah')): ?><th>Aksi</th><?php endif; ?>
        </tr>
        <?php foreach ($model->semua() as $no => $u): ?>
        <tr>
            <td><?= $no + 1 ?></td>
            <td><?= e($u['username']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= e($u['role']) ?></td>
            <?php if (boleh('ubah')): ?>
            <td>
                <?php if ($isAdmin || $u['role'] !== 'admin'): ?>
                    <a href="crud.php?aksi=ubah&amp;id=<?= (int) $u['id'] ?>">Ubah</a>
                <?php endif; ?>
                <?php if (boleh('hapus') && (int) $u['id'] !== $idSaya): ?>
                    <form method="post" action="crud.php?aksi=hapus" onsubmit="return confirm('Hapus data ini?')">
                        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                        <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                        <button type="submit">Hapus</button>
                    </form>
                <?php endif; ?>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>