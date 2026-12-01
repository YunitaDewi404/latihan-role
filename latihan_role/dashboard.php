
<?php
require_once __DIR__ . '/auth.php';

wajibLogin();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard Manajemen Barang</h2>

<p>
    Selamat datang,
    <?= htmlspecialchars($_SESSION['username']) ?>
</p>

<p>
    Role:
    <?= htmlspecialchars($_SESSION['role']) ?>
</p>

<hr>

<h3>Menu</h3>

<a href="admin.php">Halaman Admin</a><br>
<a href="editor.php">Halaman Editor</a><br>
<a href="beranda.php">Halaman Beranda</a><br>
<a href="barang/index.php">Manajemen Data Barang</a><br><br>

<form action="logout.php" method="POST">

    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars(buatToken(), ENT_QUOTES, 'UTF-8') ?>">

    <button type="submit">Logout</button>

</form>

</body>
</html>
