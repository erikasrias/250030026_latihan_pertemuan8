<?php
const NAMA_DURASI = 60 * 60 * 24 * 30; // 30 hari

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_nama'])) {
    if ($_POST['aksi_nama'] === 'hapus') {
        setcookie('nama', '', time() - 3600, '/');
    } else {
        $nama = mb_substr(trim($_POST['nama'] ?? ''), 0, 50);
        if ($nama !== '') {
            setcookie('nama', $nama, time() + NAMA_DURASI, '/');
        }
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$nama_pengunjung = $_COOKIE['nama'] ?? null;

function sapaan(): void
{
    global $nama_pengunjung;

    if ($nama_pengunjung) {
        $aman = htmlspecialchars($nama_pengunjung, ENT_QUOTES, 'UTF-8');
        echo "<h2>Selamat datang kembali, $aman!</h2>";
        echo '<form method="post"><button name="aksi_nama" value="hapus">Bukan saya</button></form>';
    } else {
        echo <<<HTML
        <form method="post">
          <input name="nama" placeholder="Nama kamu" maxlength="50" required>
          <button name="aksi_nama" value="simpan">Simpan</button>
        </form>
        HTML;
    }
}
