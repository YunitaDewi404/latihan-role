
<?php

require_once __DIR__ . '/koneksi.php';

$users = [
    ['admin', 'admin123', 'admin'],
    ['editor', 'editor123', 'editor'],
    ['viewer', 'viewer123', 'viewer']
];

$sql = "INSERT INTO crud_users (username, password, role)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE
        password = VALUES(password),
        role = VALUES(role)";

$stmt = $pdo->prepare($sql);

foreach ($users as $user) {
    $passwordHash = password_hash($user[1], PASSWORD_DEFAULT);

    $stmt->execute([
        $user[0],
        $passwordHash,
        $user[2]
    ]);
}

echo "Data user berhasil dibuat!";
