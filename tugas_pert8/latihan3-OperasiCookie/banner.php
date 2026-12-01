<?php
const CONSENT_DURASI = 60 * 60 * 24 * 365; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_consent'])) {
    setcookie('consent', '1', time() + CONSENT_DURASI, '/');
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$sudah_setuju = isset($_COOKIE['consent']);

function banner(): void
{
    global $sudah_setuju;
    if ($sudah_setuju) {
        return;
    }
    echo <<<HTML
    <form method="post" style="background:#e5e5e5;color:#000;padding:12px;margin-bottom:16px">
      <button name="aksi_consent" value="1">Setuju</button>
    </form>
    HTML;
}
