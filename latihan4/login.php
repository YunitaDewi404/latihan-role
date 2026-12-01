<?php
session_start();

if (isset($_POST['login'])) {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === '123') {

        session_regenerate_id(true);

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['last'] = time();

        $_SESSION['fingerprint'] = hash(
            'sha256',
            $_SERVER['HTTP_USER_AGENT'] ?? ''
        );

        header("Location: dashboard.php");
        exit;

    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Timeout</title>
</head>
<body>

<h2>Login</h2>
<?php if (isset($_GET['expired'])): ?>
    <p>Sesi Anda berakhir.</p>
<?php endif; ?>

<?php if (!empty($pesan)): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="text" name="username"
           placeholder="Username" required>
    <br><br>

    <input type="password" name="password"
           placeholder="Password" required>
    <br><br>

    <button type="submit" name="login">Login</button>
</form>

</body>
</html>