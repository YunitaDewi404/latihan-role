
<?php
require_once __DIR__ . '/auth.php';

wajibRole(['admin', 'editor', 'viewer']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Beranda</title>
</head>
<body>

<h2>Halaman Beranda</h2>

<p>Anda berhasil masuk ke halaman beranda.</p>

<p>
    Selamat datang,
    <?= htmlspecialchars($_SESSION['username']) ?>!
</p>

<p>
    Role: <?= htmlspecialchars($_SESSION['role']) ?>
</p>

<a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
