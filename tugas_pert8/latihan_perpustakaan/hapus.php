<?php
require_once 'config/database.php';
$db = new Database();

// ===== AMBIL & VALIDASI ID =====
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    header("Location: index.php?status=gagal");
    exit;
}

// ===== HAPUS DATA (prepared statement) =====
$stmt = $db->prepare("DELETE FROM buku WHERE id_buku = ?");

if ($stmt === false) {
    die("Gagal menyiapkan query: " . htmlspecialchars($db->error()));
}

$stmt->bind_param("i", $id);
$stmt->execute();
$terhapus = $stmt->affected_rows;
$stmt->close();

// Kembali ke daftar buku
if ($terhapus > 0) {
    header("Location: index.php?status=dihapus");
} else {
    header("Location: index.php?status=gagal");
}
exit;