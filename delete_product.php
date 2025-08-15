<?php
session_start();
include('koneksi.php');

// Cek apakah pengguna sudah login dan memiliki hak akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak! Hanya admin yang dapat menghapus produk.");
}

// Mendapatkan ID produk dari URL dan validasi angka
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // Menghapus entri terkait di tabel 'comments' terlebih dahulu
    $delete_comments_query = "DELETE FROM comments WHERE product_id = $product_id";
    $conn->query($delete_comments_query);

    // Menghapus entri yang terkait di tabel 'favorites' (jika ada)
    $delete_favorites_query = "DELETE FROM favorites WHERE product_id = $product_id";
    $conn->query($delete_favorites_query);

    // Menghapus entri yang terkait di tabel 'likes' (jika ada)
    $delete_likes_query = "DELETE FROM likes WHERE product_id = $product_id";
    $conn->query($delete_likes_query);

    // Hapus produk dari database
    $delete_query = "DELETE FROM products WHERE id = $product_id";
    if ($conn->query($delete_query) === TRUE) {
        echo "<script>alert('Produk berhasil dihapus!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus produk!'); window.location.href='index.php';</script>";
    }
} else {
    echo "<script>alert('ID produk tidak valid!'); window.location.href='index.php';</script>";
}

$conn->close();
?>
