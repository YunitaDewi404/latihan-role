
<?php
require_once __DIR__ . '/auth.php';

wajibRole(['editor', 'admin']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Editor</title>
</head>
<body>

<h2>Halaman Editor</h2>

<p>Selamat datang di halaman Editor.</p>

<p>
    Username: <?= htmlspecialchars($_SESSION['username']) ?>
</p>

<p>
    Role: <?= htmlspecialchars($_SESSION['role']) ?>
</p>

<a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
