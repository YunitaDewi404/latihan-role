
<?php

require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare(
    "SELECT * FROM crud_users WHERE username = ?"
);

$stmt->execute([$username]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {

    session_regenerate_id(true);

    $_SESSION['login'] = true;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    $_SESSION['last_activity'] = time();

    $_SESSION['fingerprint'] = hash(
        'sha256',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    );

    header("Location: dashboard.php");
    exit;

} else {

    $_SESSION['flash'] = "Username atau password salah!";

    header("Location: login.php");
    exit;
}
