<?php 
require 'vendor/autoload.php'; 
$client = new MongoDB\Client("mongodb://localhost:27017"); 
$db = $client->universitas; 
 
// Membuat collection bernama 'mahasiswa' 
$result = $db->createCollection('mahasiswa'); 
 
echo "Collection 'mahasiswa' berhasil dibuat."; 
?>

