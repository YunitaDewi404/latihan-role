<?php
session_start();

if (!isset($_SESSION['kunjungan'])) {
    $_SESSION['kunjungan'] = 0;
}

if (isset($_POST['reset'])) {
    $_SESSION['kunjungan'] = 0;
} else {
    $_SESSION['kunjungan']++;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Counter Kunjungan</title>
</head>
<body>

    <h2>Counter Kunjungan</h2>

    <p>
        Anda mengunjungi halaman ini
        <?php echo $_SESSION['kunjungan']; ?>
        kali.
    </p>

    <form method="POST">
        <button type="submit" name="reset">Reset Counter</button>
    </form>

</body>
</html>