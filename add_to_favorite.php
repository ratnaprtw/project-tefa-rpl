<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'tefa_rpl';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$product_id = $_GET['product_id'];
$user_id = $_SESSION['user_id'];

// Cek apakah produk sudah ada di favorit
$sql_check = "SELECT * FROM favorites WHERE user_id = $user_id AND product_id = $product_id";
$result_check = $conn->query($sql_check);

if ($result_check->num_rows == 0) {
    $sql = "INSERT INTO favorites (user_id, product_id) VALUES ($user_id, $product_id)";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Produk berhasil ditambahkan ke favorit!</div>";
    } else {
        echo "<div class='alert alert-danger'>Terjadi kesalahan: " . $conn->error . "</div>";
    }
} else {
    echo "<div class='alert alert-info'>Produk sudah ada di favorit.</div>";
}

$conn->close();
?>
