<?php
const TEMA_DURASI = 60 * 60 * 24 * 30; 
const TEMA_VALID  = ['terang', 'gelap'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_tema'])) {
    if ($_POST['aksi_tema'] === 'reset') {
        setcookie('tema', '', time() - 3600, '/'); 
    } else {
        $pilihan = $_POST['tema'] ?? 'terang';
        if (in_array($pilihan, TEMA_VALID, true)) { 
            setcookie('tema', $pilihan, time() + TEMA_DURASI, '/');
        }
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$tema = $_COOKIE['tema'] ?? 'terang';
if (!in_array($tema, TEMA_VALID, true)) {
    $tema = 'terang';
}

function tema_style(): void
{
    global $tema;
    $bg = $tema === 'gelap' ? '#1e1e1e' : '#ffffff';
    $fg = $tema === 'gelap' ? '#f0f0f0' : '#222222';
    echo "<style>body{background:$bg;color:$fg;font-family:sans-serif;padding:20px}</style>";
}

function tema_form(): void
{
    global $tema;
    $t = $tema === 'terang' ? 'checked' : '';
    $g = $tema === 'gelap'  ? 'checked' : '';
    echo <<<HTML
    <form method="post">
      <strong>Tema:</strong>
      <label><input type="radio" name="tema" value="terang" $t> Terang</label>
      <label><input type="radio" name="tema" value="gelap" $g> Gelap</label>
      <button name="aksi_tema" value="simpan">Terapkan</button>
      <button name="aksi_tema" value="reset">Reset</button>
    </form>
    HTML;
}