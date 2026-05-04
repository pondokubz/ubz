<?php
$host = "localhost";
$username = "root";      // Ganti dengan username MySQL Anda
$password = "";          // Ganti dengan password MySQL Anda
$database = "myubz_computer"; // Ganti dengan nama database

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");
?>