<?php

if (isset($_POST['setuju'])) {
    setcookie('consent', 'yes', [
        'expires' => time() + (365 * 24 * 60 * 60),
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    header("Location: consent.php");
    exit;
}

$consent = $_COOKIE['consent'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Persetujuan Cookie</title>
</head>
<body>

<h2>Website Saya</h2>

<p>Selamat datang di website.</p>

<?php if ($consent !== 'yes'): ?>

    <div style="background: lightgray; padding: 15px;">
        <p>Website ini menggunakan cookie.</p>

        <form method="POST">
            <button type="submit" name="setuju">
                Setuju
            </button>
        </form>
    </div>

<?php else: ?>

    <p>Terima kasih, persetujuan Anda sudah disimpan.</p>

<?php endif; ?>

</body>
</html>