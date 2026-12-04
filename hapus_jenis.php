<?php
require 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'] ?? 0;

// Hapus data
$sql = "DELETE FROM jenis_pelanggan
        WHERE id_jenis = '$id'";

mysqli_query($koneksi, $sql);

// Kembali ke halaman jenis pelanggan
header("Location: jenis_pelanggan.php");
exit;
?>