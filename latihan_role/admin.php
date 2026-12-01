
<?php
require_once __DIR__ . '/auth.php';

wajibRole(['admin']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin</title>
</head>
<body>

<h2>Halaman Admin</h2>

<p>Selamat datang di halaman khusus Admin.</p>

<p>
    Username: <?= htmlspecialchars($_SESSION['username']) ?>
</p>

<p>
    Role: <?= htmlspecialchars($_SESSION['role']) ?>
</p>

<a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
