<?php
session_start();

// Konfigurasi Database
$host = "localhost";
$username = "root";
$password = "mysql";
$database = "pariwisata";

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");
?>