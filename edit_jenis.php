<?php
require 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'] ?? 0;

// Ambil data jenis pelanggan
$sql = "SELECT * FROM jenis_pelanggan
        WHERE id_jenis = '$id'";

$hasil = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($hasil);

// Jika data tidak ditemukan
if (!$data) {
    exit('Data jenis pelanggan tidak ditemukan.');
}

// Jika tombol simpan ditekan
if (isset($_POST['simpan'])) {

    $jenis = mysqli_real_escape_string(
        $koneksi,
        $_POST['jenis']
    );

    $sql = "UPDATE jenis_pelanggan
            SET jenis = '$jenis'
            WHERE id_jenis = '$id'";

    mysqli_query($koneksi, $sql);

    header("Location: jenis_pelanggan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Jenis Pelanggan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            width: 500px;
            margin: 50px auto;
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

        input {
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

    <h1>Edit Jenis Pelanggan</h1>

    <form method="post">

        <label>Jenis Pelanggan</label>

        <input
            type="text"
            name="jenis"
            value="<?= e($data['jenis']) ?>"
            required
        >

        <br>

        <button type="submit" name="simpan">
            Simpan Perubahan
        </button>

        <a href="jenis_pelanggan.php">
            Kembali
        </a>

    </form>

</body>

</html>