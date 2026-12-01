<?php
session_start();

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=latihan_session;charset=utf8mb4",
        "root",
        ""
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

$pesan = '';

if (isset($_POST['login'])) {

    $username = trim($_POST['user'] ?? '');
    $password = $_POST['pass'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE username = ?"
    );

    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: audit_aman.php");
        exit;

    } else {
        $pesan = "Username atau password salah!";
    }
}

$nama = htmlspecialchars(
    $_GET['nama'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Audit Keamanan Aman</title>
</head>
<body>

<h2>Audit Keamanan</h2>

<?php if (!empty($pesan)): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<?php if (!empty($_SESSION['login'])): ?>

    <p>
        Login berhasil. Halo,
        <?= htmlspecialchars($_SESSION['username']) ?>!
    </p>

    <p>Role: <?= htmlspecialchars($_SESSION['role']) ?></p>

    <p><?= $nama ?></p>

    <a href="audit_aman.php?nama=Pengunjung">Tes sapaan</a>
    <br><br>

    <a href="logout.php">Logout</a>

<?php else: ?>

    <form method="POST">
        <input type="text" name="user"
               placeholder="Username" required>
        <br><br>

        <input type="password" name="pass"
               placeholder="Password" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>

<?php endif; ?>

</body>
</html>