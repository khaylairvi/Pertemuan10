<?php
require 'koneksi.php';

// Proses simpan
if (isset($_POST['simpan'])) {

    $id_jenis = $_POST['id_jenis'];
    $nama_pelanggan = mysqli_real_escape_string(
        $koneksi,
        $_POST['nama_pelanggan']
    );
    $alamat = mysqli_real_escape_string(
        $koneksi,
        $_POST['alamat']
    );
    $no_handphone = mysqli_real_escape_string(
        $koneksi,
        $_POST['no_handphone']
    );

    $sql = "INSERT INTO pelanggan
            (id_jenis, nama_pelanggan, alamat, no_handphone)
            VALUES
            ('$id_jenis', '$nama_pelanggan', '$alamat', '$no_handphone')";

    mysqli_query($koneksi, $sql);

    header("Location: pelanggan.php");
    exit;
}

// Ambil jenis pelanggan
$sql_jenis = "SELECT id_jenis, jenis
              FROM jenis_pelanggan
              ORDER BY id_jenis";

$jenis = mysqli_query($koneksi, $sql_jenis);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>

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
        select,
        textarea {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
            resize: vertical;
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

    <h1>Tambah Pelanggan</h1>

    <form method="post">

        <label>Jenis Pelanggan</label>

        <select name="id_jenis" required>
            <option value="">-- Pilih Jenis --</option>

            <?php while ($row = mysqli_fetch_assoc($jenis)): ?>

                <option value="<?= e($row['id_jenis']) ?>">
                    <?= e($row['jenis']) ?>
                </option>

            <?php endwhile; ?>

        </select>


        <label>Nama Pelanggan</label>

        <input
            type="text"
            name="nama_pelanggan"
            placeholder="Masukkan nama pelanggan"
            required
        >


        <label>Alamat</label>

        <textarea
            name="alamat"
            placeholder="Masukkan alamat"
            required
        ></textarea>


        <label>No Handphone</label>

        <input
            type="text"
            name="no_handphone"
            placeholder="Masukkan nomor handphone"
            required
        >


        <button type="submit" name="simpan">
            Simpan
        </button>

        <a href="pelanggan.php">
            Kembali
        </a>

    </form>

</body>

</html>