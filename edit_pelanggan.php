<?php
require 'koneksi.php';

// Ambil ID pelanggan dari URL
$id = $_GET['id'] ?? 0;

// Ambil data pelanggan
$sql = "SELECT *
        FROM pelanggan
        WHERE id_pelanggan = '$id'";

$hasil = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($hasil);

// Jika data tidak ditemukan
if (!$data) {
    exit('Data pelanggan tidak ditemukan.');
}

// Proses update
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

    $sql = "UPDATE pelanggan SET
                id_jenis = '$id_jenis',
                nama_pelanggan = '$nama_pelanggan',
                alamat = '$alamat',
                no_handphone = '$no_handphone'
            WHERE id_pelanggan = '$id'";

    mysqli_query($koneksi, $sql);

    header("Location: pelanggan.php");
    exit;
}

// Ambil semua jenis pelanggan
$sql_jenis = "SELECT id_jenis, jenis
              FROM jenis_pelanggan
              ORDER BY id_jenis";

$jenis = mysqli_query($koneksi, $sql_jenis);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan</title>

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

    <h1>Edit Pelanggan</h1>

    <form method="post">

        <label>Jenis Pelanggan</label>

        <select name="id_jenis" required>

            <option value="">
                -- Pilih Jenis --
            </option>

            <?php while ($row = mysqli_fetch_assoc($jenis)): ?>

                <option
                    value="<?= e($row['id_jenis']) ?>"
                    <?= $row['id_jenis'] == $data['id_jenis'] ? 'selected' : '' ?>
                >
                    <?= e($row['jenis']) ?>
                </option>

            <?php endwhile; ?>

        </select>


        <label>Nama Pelanggan</label>

        <input
            type="text"
            name="nama_pelanggan"
            value="<?= e($data['nama_pelanggan']) ?>"
            required
        >


        <label>Alamat</label>

        <textarea
            name="alamat"
            required
        ><?= e($data['alamat']) ?></textarea>


        <label>No Handphone</label>

        <input
            type="text"
            name="no_handphone"
            value="<?= e($data['no_handphone']) ?>"
            required
        >


        <button type="submit" name="simpan">
            Simpan Perubahan
        </button>

        <a href="pelanggan.php">
            Kembali
        </a>

    </form>

</body>

</html>