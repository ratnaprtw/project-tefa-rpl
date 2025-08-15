<?php
session_start();
include('koneksi.php');

// Cek apakah pengguna sudah login dan memiliki hak akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak! Hanya admin yang dapat mengedit produk.");
}

// Mendapatkan ID produk dari URL
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Ambil data produk berdasarkan ID
    $product_query = "SELECT * FROM products WHERE id = $product_id";
    $product_result = $conn->query($product_query);

    if ($product_result->num_rows > 0) {
        $product = $product_result->fetch_assoc();
    } else {
        echo "<script>alert('Produk tidak ditemukan!'); window.location.href='index.php';</script>";
        exit();
    }

    // Menangani pengeditan produk
    if (isset($_POST['submit_edit'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];

        // Cek apakah ada file yang diunggah
        if (!empty($_FILES['image']['name'])) {
            $target_dir = "uploads/"; // Folder penyimpanan gambar
            $image_name = basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Validasi tipe file (opsional)
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($imageFileType, $allowed_types)) {
                echo "<script>alert('Hanya file JPG, JPEG, PNG, dan GIF yang diperbolehkan!');</script>";
            } else {
                move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
            }
        } else {
            $target_file = $product['image_url']; // Gunakan gambar lama jika tidak ada file baru
        }

        // Update produk di database
        $update_query = "UPDATE products SET name = '$name', description = '$description', price = '$price', image_url = '$target_file' WHERE id = $product_id";
        if ($conn->query($update_query) === TRUE) {
            echo "<script>alert('Produk berhasil diperbarui!'); window.location.href='product_detail.php?id=$product_id';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui produk!');</script>";
        }
    }
} else {
    echo "<script>alert('ID produk tidak ditemukan!'); window.location.href='index.php';</script>";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Edit Produk</h2>

    <!-- Tampilkan gambar produk saat ini -->
    <div class="mb-3">
        <label>Gambar Saat Ini:</label><br>
        <img src="<?php echo $product['image_url']; ?>" alt="Gambar Produk" width="200">
    </div>

    <!-- Formulir untuk mengedit produk -->
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Nama Produk</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo $product['name']; ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi Produk</label>
            <textarea class="form-control" id="description" name="description" required><?php echo $product['description']; ?></textarea>
        </div>

        <div class="form-group">
            <label for="price">Harga Produk</label>
            <input type="number" class="form-control" id="price" name="price" value="<?php echo $product['price']; ?>" required>
        </div>

        <div class="form-group">
            <label for="image">Gambar</label>
            <input type="file" class="form-control" id="image" name="image">
        </div>

        <button type="submit" name="submit_edit" class="btn btn-primary">Update Produk</button>
    </form>

    <a href="product_detail.php?id=<?php echo $product_id; ?>" class="btn btn-secondary mt-4">Kembali ke Detail Produk</a>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
