<?php
    require_once 'config/database.php';
    $db = new Database();
    $result = $db->query("SELECT id_buku, judul, penulis, tahun, harga_buku FROM buku");

// TAMBAH
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $tahun   = filter_var($_POST['tahun'] ?? '', FILTER_VALIDATE_INT);
    $harga   = filter_var($_POST['harga'] ?? '', FILTER_VALIDATE_INT);

    // Validasi
    if ($judul === '')   $errors[] = "Judul buku wajib diisi.";
    if ($penulis === '') $errors[] = "Pengarang wajib diisi.";
    if ($tahun === false || $tahun < 1000 || $tahun > (int)date('Y') + 1) {
        $errors[] = "Tahun terbit tidak valid.";
    }
    if ($harga === false || $harga < 0) {
        $errors[] = "Harga buku tidak valid.";
    }

    if (empty($errors)) {
        $stmt = $db->prepare("INSERT INTO buku (judul, penulis, tahun, harga_buku) VALUES (?, ?, ?, ?)");

        if ($stmt === false) {
            $errors[] = "Gagal menyiapkan query.";
        } else {
            $stmt->bind_param("ssii", $judul, $penulis, $tahun, $harga);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: index.php?status=sukses");
                exit;
            } else {
                $errors[] = "Gagal menyimpan data: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

if ($result === false) {
    die("Query error: " . htmlspecialchars($db->error())); ;
}

$cari = trim($_GET['cari'] ?? '');

if ($cari !== '') {
    // Cari berdasarkan judul saja
    $stmt = $db->prepare(
        "SELECT id_buku, judul, penulis, tahun, harga_buku FROM buku WHERE judul LIKE ?"
    );
    if ($stmt === false) {
        die("Gagal menyiapkan query: " . htmlspecialchars($db->error()));
    }
    $likeCari = '%' . $cari . '%';
    $stmt->bind_param("s", $likeCari);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $result = $db->query("SELECT id_buku, judul, penulis, tahun, harga_buku FROM buku");
    if ($result === false) {
        die("Query error: " . htmlspecialchars($db->error()));
    }
}

// Fungsi untuk menyorot kata yang dicari pada judul
function sorot(string $teks, string $kata): string {
    $aman = htmlspecialchars($teks);
    if ($kata === '') return $aman;
    return preg_replace(
        '/(' . preg_quote(htmlspecialchars($kata), '/') . ')/i',
        '<mark>$1</mark>',
        $aman
    );
}
?>

<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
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

<h2>Tambah Buku</h2>
    <form action="index.php" method="post">
        <label for="judul">Judul Buku</label>
        <br>
        <input type="text" name="judul" required value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>">
        <br><br>
        <label for="penulis">Pengarang</label>
        <br>
        <input type="text" name="penulis" required value="<?= htmlspecialchars($_POST['penulis'] ?? '') ?>">
        <br><br>
        <label for="tahun">Tahun Terbit</label>
        <br>
        <input type="number" name="tahun" required value="<?= htmlspecialchars($_POST['tahun'] ?? '') ?>">
        <br><br>
        <label for="harga">Harga Buku</label>
        <br>
        <input type="number" name="harga" required value="<?= htmlspecialchars($_POST['harga_buku'] ?? '') ?>">
        <br><br>
        <button type="submit">Tambah</button>
    </form>
<br>

<h2>Cari Buku</h2>
<form action="index.php" method="get">
    <input type="text" name="cari" placeholder="Masukkan judul buku..."
           value="<?= htmlspecialchars($cari) ?>">
    <button type="submit">Cari</button>
    <?php if ($cari !== ''): ?>
        <a href="index.php">Reset</a>
    <?php endif; ?>
</form>

<?php if ($cari !== ''): ?>
    <p>Hasil pencarian judul "<strong><?= htmlspecialchars($cari) ?></strong>":
       <?= $result->num_rows ?> buku ditemukan.</p>
<?php endif; ?>
<br>

<h2>Daftar Buku</h2>
<table class="table">
    <tr>
        <th>No</th>
        <th>Judul Buku</th>
        <th>Pengarang</th>
        <th>Tahun Terbit</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= sorot($row['judul'], $cari) ?></td>
                <td><?= htmlspecialchars($row['penulis']) ?></td>
                <td><?= htmlspecialchars($row['tahun']) ?></td>
                <td>Rp <?= number_format($row['harga_buku'], 0, ',', '.') ?></td>
                <td>
                    <a href="edit_buku.php?id=<?= (int)$row['id_buku'] ?>">Edit</a> |
                    <a href="hapus_buku.php?id=<?= (int)$row['id_buku'] ?>"
                       onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" style="text-align:center;">
                <?= $cari !== '' ? 'Judul buku tidak ditemukan.' : 'Belum ada data buku.' ?>
            </td>
        </tr>
    <?php endif; ?>
</table>
</body>
</html>