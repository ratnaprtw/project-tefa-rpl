<?php
session_start();
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'tefa_rpl';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    echo "0"; // Jika user belum login, tidak bisa like
    exit();
}

$product_id = $_GET['product_id'];
$user_id = $_SESSION['user_id'];

// Cek apakah user sudah like sebelumnya
$check = $conn->query("SELECT * FROM likes WHERE user_id = $user_id AND product_id = $product_id");

if ($check->num_rows == 0) {
    // Jika belum, tambahkan like
    $conn->query("INSERT INTO likes (user_id, product_id) VALUES ($user_id, $product_id)");
} else {
    // Jika sudah, hapus like
    $conn->query("DELETE FROM likes WHERE user_id = $user_id AND product_id = $product_id");
}

// Hitung ulang total likes
$result = $conn->query("SELECT COUNT(*) as total FROM likes WHERE product_id = $product_id");
$row = $result->fetch_assoc();
echo $row['total'];

$conn->close();
?>
