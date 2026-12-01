
<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../auth.php';

// Hanya Admin dan Editor yang boleh mengedit
wajibRole(['admin', 'editor']);

// Ambil ID barang dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("ID barang tidak valid.");
}

// Ambil data barang berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->execute([$id]);

$barang = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$barang) {
    exit("Data barang tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
</head>
<body>

<h2>Edit Data Barang</h2>

<form action="proses_edit.php" method="POST">

    <input type="hidden" name="id"
           value="<?= (int) $barang['id'] ?>">

    <label>Nama Barang</label><br>
    <input
        type="text"
        name="nama_barang"
        value="<?= htmlspecialchars($barang['nama_barang']) ?>"
        maxlength="100"
        required
    >
    <br><br>

    <label>Stok</label><br>
    <input
        type="number"
        name="stok"
        value="<?= htmlspecialchars((string) $barang['stok']) ?>"
        min="0"
        required
    >
    <br><br>

    <label>Harga</label><br>
    <input
        type="number"
        name="harga"
        value="<?= htmlspecialchars((string) $barang['harga']) ?>"
        min="0"
        step="0.01"
        required
    >
    <br><br>

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>

</form>

</body>
</html>
