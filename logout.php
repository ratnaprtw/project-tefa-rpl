<?php
session_start();

// Hapus semua sesi yang terkait dengan login
session_unset();
session_destroy();

// Arahkan kembali ke halaman index setelah logout
header('Location: index.php');
exit();
?>
