<?php 
require 'vendor/autoload.php'; 
$client = new MongoDB\Client("mongodb://localhost:27017"); 
$collection = $client->universitas->mahasiswa; 
// Mencari semua data (setara dengan SELECT * di SQL) 
$cursor = $collection->find(); 
echo "<h2>Daftar Mahasiswa</h2>"; 
echo "<ul>"; 
foreach ($cursor as $dokumen) { 
echo "<li>" . $dokumen['nama'] . " (" . $dokumen['nim'] . ") - " . 
$dokumen['jurusan'] . "</li>"; 
} 
echo "</ul>"; 
?> 
