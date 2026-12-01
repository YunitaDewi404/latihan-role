
<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../auth.php';

// Hanya Admin dan Editor yang boleh menambah barang
wajibRole(['admin', 'editor']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
</head>
<body>

<h2>Tambah Data Barang</h2>

<form action="proses_tambah.php" method="POST">

    <label>Nama Barang</label><br>
    <input type="text" name="nama_barang" required maxlength="100">
    <br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" required min="0">
    <br><br>

    <label>Harga</label><br>
    <input type="number" name="harga" required min="0" step="0.01">
    <br><br>

    <button type="submit">Simpan Barang</button>
    <a href="index.php">Batal</a>

</form>

</body>
</html>
