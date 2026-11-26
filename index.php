
  
<?php
require __DIR__ . '/vendor/autoload.php';

$client = new MongoDB\Client("mongodb://127.0.0.1:27017");
$db = $client->toko_abc;
$collection = $db->produk;

$filter = [];
$isLowStockMode = false;
if (isset($_GET['filter']) && $_GET['filter'] === 'low') {
    $filter = ['stok' => ['$lt' => 5]];
    $isLowStockMode = true;
}

$data = $collection->find($filter);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>
</head>
<body>

<h2>Data Inventaris Barang</h2>

<a href="input.php">+ Tambah Data</a> |
<a href="index.php">Tampilkan Semua</a> |
<a href="index.php?filter=low">Stok < 5</a><br><br>

<?php if ($isLowStockMode): ?>
    <p><strong>Menampilkan produk dengan stok kurang dari 5</strong></p>
<?php endif; ?>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th>Harga</th>
    </tr>

    <?php
    $no = 1;
    $hasData = false;
    foreach ($data as $item) {
        $hasData = true;
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . htmlspecialchars($item['nama'] ?? '') . "</td>";
        echo "<td>" . htmlspecialchars($item['kategori'] ?? '') . "</td>";
        echo "<td>" . ((int)($item['stok'] ?? 0)) . "</td>";
        echo "<td>" . ((int)($item['harga'] ?? 0)) . "</td>";
        echo "</tr>";
    }
    if (!$hasData) {
        echo "<tr><td colspan=5>Tidak ada data</td></tr>";
    }
    ?>
</table>

</body>
</html>