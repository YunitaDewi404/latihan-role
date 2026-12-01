
<?php
require_once __DIR__ . '/auth.php';

$pesan = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if (!empty($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login RBAC</title>
</head>
<body>

<h2>Login RBAC - Manajemen Barang</h2>

<?php if (isset($_GET['expired'])): ?>
    <p style="color:red">
        Session kamu telah berakhir karena tidak aktif selama 2 menit.
        Silakan login kembali.
    </p>
<?php endif; ?>

<?php if ($pesan): ?>
    <p style="color:red">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<form action="proses_login.php" method="POST">

    <label>Username</label><br>
    <input type="text" name="username"
           placeholder="Username" required>
    <br><br>

    <label>Password</label><br>
    <input type="password" name="password"
           placeholder="Password" required>
    <br><br>

    <button type="submit">Login</button>

</form>

</body>
</html>
