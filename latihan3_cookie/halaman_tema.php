<?php
$tema = $_COOKIE['tema'] ?? 'terang';

if (!in_array($tema, ['terang', 'gelap'], true)) {
    $tema = 'terang';
}

$background = ($tema === 'gelap') ? '#222222' : '#ffffff';
$warna = ($tema === 'gelap') ? '#ffffff' : '#000000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Tema</title>
</head>

<body style="
    background-color: <?= $background ?>;
    color: <?= $warna ?>;
">

<h2>Halaman Website</h2>

<p>Tema yang digunakan: <?= htmlspecialchars($tema) ?></p>

<a href="tema.php">Ubah Tema</a>

</body>
</html>