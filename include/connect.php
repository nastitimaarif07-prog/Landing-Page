<?php
$host = 'localhost';     // Host
$user = 'root';          // Username MySQL
$password = '';          // Password MySQL
$database = 'db_nikmatin';    // Nama database

$conn = new mysqli("localhost", "root", "", "db_nikmatin");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
    
}
