<?php 
require 'vendor/autoload.php'; 
$client = new MongoDB\Client("mongodb://localhost:27017"); 
$collection = $client->universitas->mahasiswa; 
$dataBanyak = [ 
['nim' => '2024002', 'nama' => 'Ani Wijaya', 'jurusan' => 'Sistem Informasi'], 
['nim' => '2024003', 'nama' => 'Citra Lestari', 'jurusan' => 'Teknik Informatika'] 
]; 
$result = $collection->insertMany($dataBanyak); 
echo "Berhasil memasukkan " . $result->getInsertedCount() . " data."; 
?>
