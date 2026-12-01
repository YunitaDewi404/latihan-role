<?php

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama'] ?? '');

    if ($nama !== '') {
        setcookie('nama_pengunjung', $nama, [
            'expires' => time() + (30 * 24 * 60 * 60),
            'path' => '/',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        header("Location: pengunjung.php");
        exit;
    }
}

$nama = $_COOKIE['nama_pengunjung'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sapaan Pengunjung</title>
</head>
<body>

<h2>Sapaan Pengunjung</h2>

<?php if ($nama !== ''): ?>

    <p>
        Selamat datang kembali,
        <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>!
    </p>

<?php else: ?>

    <form method="POST">
        <input type="text" name="nama"
               placeholder="Masukkan nama" required>

        <button type="submit" name="simpan">Simpan</button>
    </form>

<?php endif; ?>

</body>
</html>