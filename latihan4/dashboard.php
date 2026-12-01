<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (time() - $_SESSION['last'] > 120) {
    session_unset();
    session_destroy();

    header("Location: login.php?expired=1");
    exit;
}

$_SESSION['last'] = time();

// Periksa fingerprint User-Agent
$fingerprintSekarang = hash(
    'sha256',
    $_SERVER['HTTP_USER_AGENT'] ?? ''
);

if (!hash_equals(
    $_SESSION['fingerprint'] ?? '',
    $fingerprintSekarang
)) {
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit;
}

// Perbarui waktu aktivitas
$_SESSION['last'] = time();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>

<p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?></p>

<p>Session aktif. Jika tidak ada aktivitas selama 2 menit, Anda akan logout.</p>

<a href="logout.php">Logout</a>

</body>
</html>