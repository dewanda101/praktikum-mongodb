<?php
require __DIR__ . '/vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$stok = isset($_POST['stok']) ? (int) $_POST['stok'] : 0;
$harga = isset($_POST['harga']) ? (int) $_POST['harga'] : 0;

if ($nama === '' || $kategori === '' || $stok < 0 || $harga < 0) {
    echo "Input tidak valid. <a href='input.php'>Kembali</a>";
    exit;
}

$client = new MongoDB\Client("mongodb://127.0.0.1:27017");
$db = $client->toko_abc;
$collection = $db->produk;

$collection->insertOne([
    'nama' => $nama,
    'kategori' => $kategori,
    'stok' => $stok,
    'harga' => $harga,
]);

header('Location: index.php');
exit;
