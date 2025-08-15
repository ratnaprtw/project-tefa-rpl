<?php
$servername = "localhost"; // Sesuaikan dengan pengaturan server Anda
$username = "root"; // Username untuk MySQL
$password = ""; // Password untuk MySQL (kosong untuk XAMPP default)
$dbname = "tefa_rpl"; // Nama database Anda

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
