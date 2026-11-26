<?php 
require 'vendor/autoload.php'; 
$client = new MongoDB\Client("mongodb://localhost:27017"); 
$collection = $client->universitas->mahasiswa; 
$data = [ 
'nim' => '2024001', 
'nama' => 'Budi Santoso', 
'jurusan' => 'Teknik Informatika' 
]; 
$insertResult = $collection->insertOne($data); 
echo "Data berhasil dimasukkan dengan ID: " . $insertResult->getInsertedId(); 
?>
