<?php if (isset($_GET['success'])) { ?>
    <div class="alert alert-success">Pembayaran berhasil! Terima kasih telah berbelanja.</div>
<?php } ?>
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

$searchQuery = "";
if (isset($_POST['search'])) {
    $searchQuery = $_POST['search'];
}

// Pastikan hanya user yang bisa mengakses halaman ini
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT p.*, COUNT(l.product_id) as likes FROM products p 
        LEFT JOIN likes l ON p.id = l.product_id
        WHERE p.name LIKE '%$searchQuery%'
        GROUP BY p.id";
$result = $conn->query($sql);

$user_status = isset($_SESSION['username']) ? $_SESSION['username'] : "Guest";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tefa RPL - User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-card img {
            max-height: 200px;
            object-fit: cover;
        }
        .product-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            background-color: #f8f9fa;
        }
        .like-icon {
            font-size: 24px;
            color: red;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <h3 class="text-center">Selamat Datang, <?php echo $_SESSION['username']; ?>!</h3>

    
    <h3>Produk Tersedia</h3>
    <div class="row">
        <?php while($product = $result->fetch_assoc()) { ?>
            <div class="col-md-4 mb-4">
                <div class="product-card">
                    <a href="product_detail.php?id=<?php echo $product['id']; ?>">
                        <img src="<?php echo $product['image_url']; ?>" class="card-img-top" alt="product image">
                    </a>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $product['name']; ?></h5>
                        <p class="card-text"><?php echo substr($product['description'], 0, 100); ?>...</p>
                        <p class="text-danger">Rp <?php echo number_format($product['price'], 2, ',', '.'); ?></p>
                        <p>
                            <span class="like-icon" onclick="likeProduct(<?php echo $product['id']; ?>)">❤️</span> 
                            <span id="likes-<?php echo $product['id']; ?>"><?php echo $product['likes']; ?></span> Likes
                        </p>
                        <a href="add_to_cart.php?product_id=<?php echo $product['id']; ?>" class="btn btn-primary">Tambah ke Keranjang</a>
                        <a href="buy_product.php?product_id=<?php echo $product['id']; ?>" class="btn btn-success">Beli Sekarang</a>
                        <br>
                        <br>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<script>
function likeProduct(productId) {
    fetch("like_product.php?product_id=" + productId)
    .then(response => response.text())
    .then(data => {
        document.getElementById("likes-" + productId).innerText = data;
    });
}
</script>

<a href="cart.php" class="btn btn-primary btn-sm w-100 mb-2">Lihat keranjang</a>
<a href="logout.php" class="btn btn-danger btn-sm w-100 mb-2">Logout</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
