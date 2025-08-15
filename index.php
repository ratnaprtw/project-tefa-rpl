<?php
session_start(); // Mulai session hanya sekali di awal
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

// **HAPUS session_start() yang kedua**
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); // Redirect jika bukan admin
    exit();
}

$sql = "SELECT p.*, u.username, COUNT(l.product_id) as likes FROM products p 
        LEFT JOIN users u ON p.added_by = u.id
        LEFT JOIN likes l ON p.id = l.product_id
        WHERE p.name LIKE '%$searchQuery%'
        GROUP BY p.id";
$result = $conn->query($sql);

$user_status = isset($_SESSION['username']) ? $_SESSION['username'] : "Guest";

// Produk Favorit Minggu Ini
$week_sql = "SELECT p.*, COUNT(l.product_id) as likes FROM products p 
             LEFT JOIN likes l ON p.id = l.product_id
             GROUP BY p.id ORDER BY likes DESC LIMIT 3";
$week_result = $conn->query($week_sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tefa RPL - eCommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar {
            height: 100%;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .sidebar a {
            padding: 10px 15px;
            text-decoration: none;
            font-size: 18px;
            display: block;
            color: #000;
        }
        .sidebar a:hover {
            background-color: #ddd;
        }
        .container {
            margin-left: 270px;
        }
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
        }
    </style>
</head>
<body>



        <h3>Semua Produk</h3>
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
                            <p><span class="like-icon">❤️</span> <?php echo $product['likes']; ?> Likes</p>
                            <?php if ($user_status == "Guest") { ?>
                                <p class="text-danger">Login untuk membeli produk ini.</p>
                            <?php } else { ?>
                                <?php if ($_SESSION['role'] == 'admin') { ?>
    <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-warning">Edit Produk</a>
    <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus Produk</a>
<?php } ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <?php if ($user_status != "Guest") { ?>
    <a href="logout.php" class="btn btn-danger btn-sm w-100 mb-2">Logout</a>
    <a href="add_product.php" class="btn btn-primary btn-sm w-100 mb-2">Tambah Produk</a>
<?php } else { ?>
    <a href="login.php" class="btn btn-success btn-sm w-100 mb-2">Login</a>
    <a href="register.php" class="btn btn-warning btn-sm w-100 mb-2">Register</a>
    <p class="text-center text-danger">Anda ingin menambah produk? Login terlebih dahulu!</p>
<?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>

