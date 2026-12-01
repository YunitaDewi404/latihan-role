
<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../auth.php';

// Hanya Admin dan Editor yang boleh mengedit barang
wajibRole(['admin', 'editor']);

// Pastikan data dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Ambil data dari form
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nama_barang = trim($_POST['nama_barang'] ?? '');
$stok = $_POST['stok'] ?? '';
$harga = $_POST['harga'] ?? '';

// Validasi input
if (
    !$id || $id < 1 ||
    $nama_barang === '' ||
    !is_numeric($stok) ||
    filter_var($stok, FILTER_VALIDATE_INT) === false ||
    (int) $stok < 0 ||
    !is_numeric($harga) ||
    !is_finite((float) $harga) ||
    (float) $harga < 0
) {
    exit("Data tidak valid. Silakan kembali dan periksa input.");
}

if (strlen($nama_barang) > 100) {
    exit("Nama barang maksimal 100 karakter.");
}

// Periksa apakah barang tersedia
$cek = $pdo->prepare("SELECT id FROM barang WHERE id = ?");
$cek->execute([$id]);

if (!$cek->fetch()) {
    exit("Data barang tidak ditemukan.");
}

// Update data barang
$sql = "UPDATE barang
        SET nama_barang = ?, stok = ?, harga = ?
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $nama_barang,
    (int) $stok,
    $harga,
    $id
]);

// Kembali ke daftar barang
header("Location: index.php");
exit;
