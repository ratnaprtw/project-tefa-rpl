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

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.id, p.name, p.price, c.quantity, (p.price * c.quantity) AS total_price 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Keranjang Belanja</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $total = 0; ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td>Rp <?php echo number_format($row['price'], 2, ',', '.'); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>Rp <?php echo number_format($row['total_price'], 2, ',', '.'); ?></td>
                    <td>
                        <a href="remove_from_cart.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                <?php $total += $row['total_price']; ?>
            <?php } ?>
        </tbody>
    </table>
    <h4>Total Belanja: Rp <?php echo number_format($total, 2, ',', '.'); ?></h4>
    <a href="checkout.php" class="btn btn-success">Checkout</a>
    <a href="user_index.php" class="btn btn-warning">Kembali</a>

</div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
