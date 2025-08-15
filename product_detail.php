<?php
session_start();
include('koneksi.php');

// Mendapatkan ID produk dari URL
$product_id = $_GET['id'];

// Mendapatkan data produk
$product_query = "SELECT * FROM products WHERE id = $product_id";
$product_result = $conn->query($product_query);
$product = $product_result->fetch_assoc();

// Mendapatkan jumlah like produk
$likes_query = "SELECT COUNT(*) as like_count FROM likes WHERE product_id = $product_id";
$likes_result = $conn->query($likes_query);
$like_count = $likes_result->fetch_assoc()['like_count'];

// Menangani klik ikon love
if (isset($_POST['like'])) {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $check_like = "SELECT * FROM likes WHERE product_id = $product_id AND user_id = $user_id";
        $check_result = $conn->query($check_like);

        if ($check_result->num_rows == 0) {
            // Menambahkan like jika pengguna belum memberi like
            $insert_like = "INSERT INTO likes (user_id, product_id) VALUES ($user_id, $product_id)";
            $conn->query($insert_like);
        }
    } else {
        echo "<script>alert('Login untuk memberi like');</script>";
    }
}

// Menangani pengiriman komentar
if (isset($_POST['submit_comment'])) {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $comment = $_POST['comment'];

        // Menyimpan komentar ke dalam database
        $insert_comment = "INSERT INTO comments (product_id, user_id, comment) VALUES ($product_id, $user_id, '$comment')";
        if ($conn->query($insert_comment) === TRUE) {
            echo "<script>alert('Komentar berhasil dikirim');</script>";
        } else {
            echo "<script>alert('Gagal mengirim komentar');</script>";
        }
    } else {
        echo "<script>alert('Login untuk memberikan komentar');</script>";
    }
}

// Mendapatkan komentar produk
$comments_query = "SELECT c.comment, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.product_id = $product_id";
$comments_result = $conn->query($comments_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row">
        <!-- Detail Produk -->
        <div class="col-md-6">
            <h2><?php echo $product['name']; ?></h2>
            <p><?php echo $product['description']; ?></p>
            <p><strong>Harga: </strong>Rp <?php echo number_format($product['price'], 2, ',', '.'); ?></p>

            <!-- Ikon Love dan Jumlah Like -->
            <form method="POST">
                <button type="submit" name="like" class="btn btn-danger">
                    ❤️ Like (<?php echo $like_count; ?>)
                </button>
            </form>
        </div>

        <!-- Kolom Komentar -->
        <div class="col-md-6">
            <h3>Komentar</h3>
            <?php while ($comment = $comments_result->fetch_assoc()) { ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <p><strong><?php echo $comment['username']; ?>:</strong></p>
                        <p><?php echo $comment['comment']; ?></p>
                    </div>
                </div>
            <?php } ?>

            <?php if (isset($_SESSION['user_id'])) { ?>
                <!-- Formulir komentar -->
                <form method="POST">
                    <textarea name="comment" required placeholder="Tulis komentar" class="form-control mb-3"></textarea>
                    <button type="submit" name="submit_comment" class="btn btn-primary">Kirim Komentar</button>
                </form>
            <?php } else { ?>
                <p>Login untuk memberikan komentar.</p>
            <?php } ?>
        </div>
    </div>

    <!-- Kembali ke halaman sebelumnya -->
    <a href="index.php" class="btn btn-secondary mt-4">Kembali ke Halaman Index</a>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>

<?php
$conn->close();
?>
