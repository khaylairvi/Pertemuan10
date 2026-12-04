<?php
require 'koneksi.php';

$id = $_GET['id'] ?? 0;

$sql = "SELECT *
        FROM produk
        WHERE id_produk = '$id'";

$hasil = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    exit('Data produk tidak ditemukan.');
}

if (isset($_POST['simpan'])) {

    $nama_produk = mysqli_real_escape_string(
        $koneksi,
        $_POST['nama_produk']
    );

    $merek = mysqli_real_escape_string(
        $koneksi,
        $_POST['merek']
    );

    $id_kategori = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $sql = "UPDATE produk SET
                nama_produk = '$nama_produk',
                merek = '$merek',
                id_kategori = '$id_kategori',
                harga = '$harga',
                stok = '$stok'
            WHERE id_produk = '$id'";

    mysqli_query($koneksi, $sql);

    header("Location: index.php");
    exit;
}

$sql_kategori = "SELECT id_kategori, nama_kategori
                 FROM kategori
                 ORDER BY id_kategori";

$kategori = mysqli_query($koneksi, $sql_kategori);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            width: 500px;
            margin: 50px auto;
            color: #444;
        }

        h1 {
            border-bottom: 2px solid #49a9bd;
            padding-bottom: 10px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }

        button,
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        button {
            background: #43a6b8;
            color: white;
        }

        a {
            background: #ddd;
            color: #333;
        }
    </style>
</head>

<body>

    <h1>Edit Produk</h1>

    <form method="post">

        <label>Nama Produk</label>

        <input
            type="text"
            name="nama_produk"
            value="<?= e($data['nama_produk']) ?>"
            required
        >

        <label>Merek</label>

        <input
            type="text"
            name="merek"
            value="<?= e($data['merek']) ?>"
            required
        >

        <label>Kategori</label>

        <select name="id_kategori" required>

            <option value="">
                -- Pilih Kategori --
            </option>

            <?php while ($row = mysqli_fetch_assoc($kategori)): ?>

                <option
                    value="<?= e($row['id_kategori']) ?>"
                    <?= $row['id_kategori'] == $data['id_kategori'] ? 'selected' : '' ?>
                >
                    <?= e($row['nama_kategori']) ?>
                </option>

            <?php endwhile; ?>

        </select>

        <label>Harga</label>

        <input
            type="number"
            name="harga"
            value="<?= e($data['harga']) ?>"
            min="0"
            required
        >

        <label>Stok</label>

        <input
            type="number"
            name="stok"
            value="<?= e($data['stok']) ?>"
            min="0"
            required
        >

        <button type="submit" name="simpan">
            Simpan Perubahan
        </button>

        <a href="index.php">
            Kembali
        </a>

    </form>

</body>

</html>