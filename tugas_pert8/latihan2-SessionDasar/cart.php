<?php
session_start();

$produk = [
    1 =>['nama' => 'Baju', 'harga' => 100000],
    2 =>['nama' => 'Celana', 'harga' => 150000],
    3 =>['nama' => 'Sepatu', 'harga' => 200000]
];

if (isset($_POST['add']) && isset($produk[$_POST['add']])) {
    $id = (int)$_POST['add'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header("Location: cart.php");
    exit();
}

$total = 0;
?>

<h3>Produk</h3>
<?php foreach ($produk as $id => $p):?>
    <div>
        <?= $p['nama'] ?> - Rp<?= number_format($p['harga']) ?>
        <form method="POST" style="display:inline;">
            <button type="submit" name="add" value="<?= $id ?>">+ Tambah</button>
        </form>
    </div>
<?php endforeach; ?>

<h3>Keranjang Belanja</h3>
<?php if (empty($_SESSION['cart'])): ?>
    <p>Keranjang kosong.</p>
<?php else: ?>
    <?php foreach ($_SESSION['cart'] as $id => $qty):
        $sub = $produk[$id]['harga'] * $qty;
        $total += $sub; ?>
        <p><?= $produk[$id]['nama'] ?> x <?= $qty ?> = Rp<?= number_format($sub) ?></p>
    <?php endforeach; ?>

    <hr>
    <p>Total produk dipilih: <strong><?= array_sum($_SESSION['cart']) ?> item</strong></p>
    <p>Total harga: <strong>Rp<?= number_format($total) ?></strong></p>
<?php endif; ?>