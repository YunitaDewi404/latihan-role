
<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../auth.php';

// Semua role boleh melihat data barang
wajibRole(['admin', 'editor', 'viewer']);

// Ambil seluruh data barang
$stmt = $pdo->query("SELECT * FROM barang ORDER BY id DESC");
$barangs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Data Barang</title>
</head>
<body>

<h2>Manajemen Data Barang</h2>

<p>
    Login sebagai:
    <?= htmlspecialchars($_SESSION['username']) ?>
    (<?= htmlspecialchars($role) ?>)
</p>

<a href="../dashboard.php">Kembali ke Dashboard</a>

<br><br>

<?php if (in_array($role, ['admin', 'editor'], true)): ?>
    <a href="tambah.php">+ Tambah Barang</a>
<?php endif; ?>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama Barang</th>
        <th>Stok</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($barangs as $barang): ?>
        <tr>
            <td><?= htmlspecialchars($barang['id']) ?></td>
            <td><?= htmlspecialchars($barang['nama_barang']) ?></td>
            <td><?= htmlspecialchars($barang['stok']) ?></td>
            <td>Rp <?= number_format($barang['harga'], 0, ',', '.') ?></td>

            <td>
                <?php if (in_array($role, ['admin', 'editor'], true)): ?>
                    <a href="edit.php?id=<?= (int) $barang['id'] ?>">Edit</a>
                <?php endif; ?>

                <?php if ($role === 'admin'): ?>
                    |
                    <form action="hapus.php" method="POST"
                        style="display:inline;"
                        onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                        <input type="hidden" name="id"
                            value="<?= (int) $barang['id'] ?>">

                        <input type="hidden" name="csrf_token"
                           value="<?= htmlspecialchars(buatToken(), ENT_QUOTES, 'UTF-8') ?>"

                        <button type="submit">Hapus</button>

                    </form>
                <?php endif; ?>

                <?php if ($role === 'viewer'): ?>
                    Hanya melihat
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>

    <?php if (empty($barangs)): ?>
        <tr>
            <td colspan="5">Belum ada data barang.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>
