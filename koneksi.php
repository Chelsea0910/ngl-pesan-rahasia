<?php
$host = 'localhost'; // Sesuaikan dengan server database Anda
$user = 'root';      // Username MySQL Anda
$pass = '';          // Password MySQL Anda
$dbname = 'ngl_app'; // Nama database yang digunakan

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
