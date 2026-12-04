<?php
require 'koneksi.php';

// Ambil ID pelanggan dari URL
$id = $_GET['id'] ?? 0;

// Hapus data pelanggan
$sql = "DELETE FROM pelanggan
        WHERE id_pelanggan = '$id'";

mysqli_query($koneksi, $sql);

// Kembali ke halaman pelanggan
header("Location: pelanggan.php");
exit;
?>