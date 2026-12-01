<?php
session_start();

$produk = [
    1 => [
        'nama' => 'Buku',
        'harga' => 20000
    ],
    2 => [
        'nama' => 'Pulpen',
        'harga' => 5000
    ],
    3 => [
        'nama' => 'Tas',
        'harga' => 100000
    ]
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['tambah'])) {
    $id = (int) $_POST['id'];

    if (isset($produk[$id])) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            $_SESSION['cart'][$id] = 1;
        }
    }
}

if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];
    unset($_SESSION['cart'][$id]);
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
</head>
<body>

<h2>Daftar Produk</h2>

<?php foreach ($produk as $id => $item): ?>

    <p>
        <?php echo $item['nama']; ?> -
        Rp<?php echo number_format($item['harga']); ?>

        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button type="submit" name="tambah">Tambah</button>
        </form>
    </p>

<?php endforeach; ?>

<hr>

<h2>Keranjang Belanja</h2>

<?php if (empty($_SESSION['cart'])): ?>

    <p>Keranjang masih kosong.</p>

<?php else: ?>

    <?php foreach ($_SESSION['cart'] as $id => $jumlah): ?>

        <?php
        $subtotal = $produk[$id]['harga'] * $jumlah;
        $total += $subtotal;
        ?>

        <p>
            <?php echo $produk[$id]['nama']; ?>
            |
            Jumlah: <?php echo $jumlah; ?>
            |
            Subtotal: Rp<?php echo number_format($subtotal); ?>
        </p>

        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button type="submit" name="hapus">Hapus</button>
        </form>

    <?php endforeach; ?>

<?php endif; ?>

<h3>Total: Rp<?php echo number_format($total); ?></h3>

</body>
</html>