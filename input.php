<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Input Produk</title>
</head>
<body>

<h2>Form Input Produk</h2>

<form action="simpan.php" method="POST">
    <label>Nama Barang:<br>
        <input type="text" name="nama" required>
    </label><br><br>

    <label>Kategori:<br>
        <input type="text" name="kategori" required>
    </label><br><br>

    <label>Stok:<br>
        <input type="number" name="stok" min="0" required>
    </label><br><br>

    <label>Harga:<br>
        <input type="number" name="harga" min="0" required>
    </label><br><br>

    <button type="submit">Simpan</button>
</form>

<br>
<a href="index.php">Lihat Data</a>

</body>
</html>