<?php

if (isset($_POST['simpan'])) {
    $tema = $_POST['tema'] ?? 'terang';

    if (!in_array($tema, ['terang', 'gelap'], true)) {
        $tema = 'terang';
    }

    setcookie('tema', $tema, [
        'expires' => time() + (30 * 24 * 60 * 60),
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    header("Location: halaman_tema.php");
    exit;
}

if (isset($_POST['reset'])) {
    setcookie('tema', '', time() - 3600, '/');

    header("Location: halaman_tema.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pilih Tema</title>
</head>
<body>

<h2>Pilih Tema Website</h2>

<form method="POST">
    <select name="tema">
        <option value="terang">Terang</option>
        <option value="gelap">Gelap</option>
    </select>

    <button type="submit" name="simpan">Simpan Tema</button>
</form>

<form method="POST">
    <button type="submit" name="reset">Reset Tema</button>
</form>

</body>
</html>