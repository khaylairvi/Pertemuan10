<?php
require 'koneksi.php';

$id = $_GET['id'] ?? 0;

$sql = "DELETE FROM produk
        WHERE id_produk = '$id'";

mysqli_query($koneksi, $sql);

header("Location: index.php");
exit;
?>