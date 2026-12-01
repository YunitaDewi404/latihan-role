
<?php
require_once __DIR__ . '/koneksi.php';

$akun = [
    ['admin', 'admin123', 'admin'],
    ['editor', 'editor123', 'editor'],
    ['viewer', 'viewer123', 'viewer']
];

$stmt = $pdo->prepare(
    "INSERT INTO crud_users (username, password, role)
     VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE
     password = VALUES(password),
     role = VALUES(role)"
);

foreach ($akun as $data) {
    $passwordHash = password_hash($data[1], PASSWORD_DEFAULT);
    $stmt->execute([$data[0], $passwordHash, $data[2]]);
}

echo "Akun Admin, Editor, dan Viewer berhasil dibuat!";
