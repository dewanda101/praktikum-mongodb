<?php
require __DIR__ . '/vendor/autoload.php';

// Kita pakai MongoDB\Client tapi pastikan autoload-nya sudah masuk
try {
    // Tambahkan opsi 'driver' jika diperlukan, tapi coba standar dulu:
    $client = new MongoDB\Client("mongodb://localhost:27017");
    
    // Tes apakah koneksi bisa memanggil list database
    $dbs = $client->listDatabases();
    
    echo "Koneksi Berhasil! Berikut daftar database kamu:\n";
    foreach ($dbs as $db) {
        echo "- " . $db->getName() . "\n";
    } 
} catch (Exception $e) {
    echo "Gagal: " . $e->getMessage();
}