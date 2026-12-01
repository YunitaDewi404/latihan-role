
<?php
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../auth.php';

// Hanya Admin dan Editor yang boleh menambah barang
wajibRole(['admin', 'editor']);

// Pastikan data dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Ambil data dari form
$nama_barang = trim($_POST['nama_barang'] ?? '');
$stok = $_POST['stok'] ?? '';
$harga = $_POST['harga'] ?? '';

// Validasi input
if (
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

// Simpan data ke database
$sql = "INSERT INTO barang (nama_barang, stok, harga)
        VALUES (?, ?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    $nama_barang,
    (int) $stok,
    $harga
]);

// Kembali ke halaman daftar barang
header("Location: index.php");
exit;
