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

// Pastikan hanya user yang bisa mengakses halaman ini
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Ambil ID user dari session
$product_id = $_GET['product_id'] ?? 0; // Ambil ID produk dari parameter URL

// Ambil detail produk dari database
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Produk tidak ditemukan.");
}

$total_price = $product['price']; // Harga total untuk 1 produk

// Jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment = $_POST['payment'];

    if ($payment < $total_price) {
        $error = "Uang Anda tidak cukup!";
    } else {
        $change_amount = $payment - $total_price;

        // Simpan ke tabel orders
        $insert_order = "INSERT INTO orders (user_id, total_price, payment, change_amount) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_order);
        $stmt->bind_param("iddd", $user_id, $total_price, $payment, $change_amount);
        $stmt->execute();

        // Redirect ke index setelah sukses pembelian
        header("Location: index.php?success=1");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beli Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Beli Produk</h3>
    <p>Nama Produk: <strong><?php echo $product['name']; ?></strong></p>
    <p>Harga: <strong>Rp <?php echo number_format($total_price, 2, ',', '.'); ?></strong></p>

    <?php if (isset($error)) { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <div class="mb-3">
            <label for="payment" class="form-label">Masukkan Nominal Uang:</label>
            <input type="number" name="payment" id="payment" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Bayar Sekarang</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
