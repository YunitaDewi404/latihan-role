
<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../auth.php';

// Hanya Admin yang boleh menghapus barang
wajibRole(['admin']);

// Pastikan data dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Periksa token CSRF
cekToken();

// Ambil ID barang
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("ID barang tidak valid.");
}

// Hapus data barang
$stmt = $pdo->prepare("DELETE FROM barang WHERE id = ?");
$stmt->execute([$id]);

// Kembali ke halaman daftar barang
header("Location: index.php");
exit;
