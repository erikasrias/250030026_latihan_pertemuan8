<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])){ 
    $_SESSION['count'] = 0;
    header("Location: counter.php");
    exit();
 }
 $_SESSION['count'] = ($_SESSION['count'] ?? 0) + 1;
?>

<p>Anda telah mengunjungi halaman ini <?= $_SESSION['count'] ?> kali</p>
<form method="post"></form>
    <button type="submit" name="reset">Reset Counter</button>
</form>