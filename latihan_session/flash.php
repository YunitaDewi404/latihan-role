<?php
session_start();

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === "admin" && $password === "123") {

        $_SESSION['flash'] = "Login berhasil!";

    } else {

        $_SESSION['flash'] = "Username atau password salah.";

    }

    header("Location: flash.php");
    exit();
}

$pesan = $_SESSION['flash'] ?? null;

unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Flash Message</title>
</head>
<body>

<h2>Login</h2>

<?php if ($pesan !== null): ?>
    <p><?php echo htmlspecialchars($pesan); ?></p>
<?php endif; ?>

<form method="POST">

    <label>Username</label>
    <input type="text" name="username" required>

    <br><br>

    <label>Password</label>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit" name="login">Login</button>

</form>

</body>
</html>