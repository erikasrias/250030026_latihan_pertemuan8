<?php
require_once 'config/database.php';
$db = new Database();
 
$errors = [];
 
// ===== AMBIL ID =====
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? '', FILTER_VALIDATE_INT);
 
if ($id === false || $id <= 0) {
    die("ID buku tidak valid. <a href='index.php'>Kembali</a>");
}
 
// ===== PROSES UPDATE =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $tahun   = filter_var($_POST['tahun'] ?? '', FILTER_VALIDATE_INT);
    $harga   = filter_var($_POST['harga'] ?? '', FILTER_VALIDATE_INT); // nama input: harga
 
    if ($judul === '')   $errors[] = "Judul buku wajib diisi.";
    if ($penulis === '') $errors[] = "Pengarang wajib diisi.";
    if ($tahun === false || $tahun < 1000 || $tahun > (int)date('Y') + 1) {
        $errors[] = "Tahun terbit tidak valid.";
    }
    if ($harga === false || $harga < 0) {
        $errors[] = "Harga buku tidak valid.";
    }
 
    if (empty($errors)) {
        $stmt = $db->prepare("UPDATE buku SET judul = ?, penulis = ?, tahun = ?, harga_buku = ? WHERE id_buku = ?");
 
        if ($stmt === false) {
            $errors[] = "Gagal menyiapkan query: " . $db->error();
        } else {
            $stmt->bind_param("ssiii", $judul, $penulis, $tahun, $harga, $id);
 
            if ($stmt->execute()) {
                $stmt->close();
                header("Location: index.php?status=diubah");
                exit;
            } else {
                $errors[] = "Gagal mengubah data: " . $stmt->error;
            }
            $stmt->close();
        }
    }
 
    // Jika ada error, tampilkan kembali input yang barusan diketik
    $buku = [
        'judul'      => $_POST['judul'] ?? '',
        'penulis'    => $_POST['penulis'] ?? '',
        'tahun'      => $_POST['tahun'] ?? '',
        'harga_buku' => $_POST['harga'] ?? '',
    ];
} else {
    // ===== AMBIL DATA BUKU =====
    $stmt = $db->prepare("SELECT id_buku, judul, penulis, tahun, harga_buku FROM buku WHERE id_buku = ?");
    if ($stmt === false) {
        die("Query error: " . htmlspecialchars($db->error()));
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $buku = $result->fetch_assoc();
    $stmt->close();
 
    if (!$buku) {
        die("Buku tidak ditemukan. <a href='index.php'>Kembali</a>");
    }
}
?>
 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 
<?php if (!empty($errors)): ?>
    <ul style="color:red;">
        <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
 
<h2>Edit Buku</h2>
<form action="edit.php?id=<?= $id ?>" method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
 
    <label for="judul">Judul Buku</label>
    <input type="text" id="judul" name="judul" required
           value="<?= htmlspecialchars((string)$buku['judul']) ?>">
    <br>
    <label for="penulis">Pengarang</label>
    <input type="text" id="penulis" name="penulis" required
           value="<?= htmlspecialchars((string)$buku['penulis']) ?>">
    <br>
    <label for="tahun">Tahun Terbit</label>
    <input type="number" id="tahun" name="tahun" required
           value="<?= htmlspecialchars((string)$buku['tahun']) ?>">
    <br>
    <label for="harga">Harga Buku</label>
    <input type="number" id="harga" name="harga" required
           value="<?= htmlspecialchars((string)$buku['harga_buku']) ?>">
    <br>
    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>
</form>
 
</body>
</html>
 
