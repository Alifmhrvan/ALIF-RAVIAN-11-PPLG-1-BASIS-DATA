<?php

$host = "localhost"; 
$user = "root";      
$pass = "";          
$dbname = "nama_database"; 
$koneksi = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>