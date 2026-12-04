<?php
require 'koneksi.php';

if (isset($_POST['simpan'])) {

    $jenis = mysqli_real_escape_string(
        $koneksi,
        $_POST['jenis']
    );

    $sql = "INSERT INTO jenis_pelanggan (jenis)
            VALUES ('$jenis')";

    mysqli_query($koneksi, $sql);

    header("Location: jenis_pelanggan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jenis Pelanggan</title>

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

    <h1>Tambah Jenis Pelanggan</h1>

    <form method="post">

        <label>Jenis Pelanggan</label>

        <input
            type="text"
            name="jenis"
            placeholder="Contoh: Member"
            required
        >

        <br>

        <button type="submit" name="simpan">
            Simpan
        </button>

        <a href="jenis_pelanggan.php">
            Kembali
        </a>

    </form>

</body>
</html>