
<?php
require_once __DIR__ . '/auth.php';

// Logout hanya boleh menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . BASE_URL . "/dashboard.php");
    exit;
}

// Periksa token CSRF
cekToken();

// Hapus seluruh session dan cookie
hancurkanSession();

// Kembali ke halaman login
header("Location: " . BASE_URL . "/login.php");
exit;
