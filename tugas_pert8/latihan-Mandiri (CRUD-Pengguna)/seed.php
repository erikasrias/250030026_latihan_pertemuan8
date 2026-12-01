<?php
require_once 'user.php';

$user = new users();
$user->createUser("Aksara",  "Aksara@example.com",  "admin123",  "admin");
$user->createUser("Nindi", "Nindi@example.com", "editor123", "editor");
$user->createUser("Viewer", "Viewer@example.com", "viewer123", "viewer");

echo "User contoh berhasil dibuat. Hapus seed.php sekarang.";
