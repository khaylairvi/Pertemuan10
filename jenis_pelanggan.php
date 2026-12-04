<?php
require 'koneksi.php';

$sql = "SELECT id_jenis, jenis
        FROM jenis_pelanggan
        ORDER BY id_jenis";

$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Jenis Pelanggan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            width: 90%;
            margin: 40px auto;
            color: #444;
        }

        h1 {
            font-size: 32px;
            border-bottom: 2px solid #49a9bd;
            padding-bottom: 10px;
        }

        .menu {
            margin: 20px 0;
        }

        .menu a {
            display: inline-block;
            background: #43a6b8;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            margin-right: 8px;
            border-radius: 5px;
        }

        .menu a:hover {
            background: #328b9c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #43a6b8;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        tr:nth-child(even) {
            background: #fafafa;
        }

        .edit {
            color: #49a9bd;
            text-decoration: none;
        }

        .hapus {
            color: #e6a3b5;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <h1>Daftar Jenis Pelanggan</h1>

    <div class="menu">

        <a href="tambah_jenis.php">
            + Tambah Jenis Pelanggan
        </a>

        <a href="pelanggan.php">
            Ke Daftar Pelanggan
        </a>

        <a href="index.php">
            Ke Daftar Produk
        </a>

    </div>

    <table>

        <tr>
            <th>NO</th>
            <th>JENIS PELANGGAN</th>
            <th>AKSI</th>
        </tr>

        <?php
        $no = 1;

        while ($baris = mysqli_fetch_assoc($hasil)):
        ?>

        <tr>

            <td>
                <?= $no++ ?>
            </td>

            <td>
                <?= e($baris['jenis']) ?>
            </td>

            <td>

                <a
                    class="edit"
                    href="edit_jenis.php?id=<?= e($baris['id_jenis']) ?>"
                >
                    Edit
                </a>

                |

                <a
                    class="hapus"
                    href="hapus_jenis.php?id=<?= e($baris['id_jenis']) ?>"
                    onclick="return confirm('Yakin ingin menghapus jenis pelanggan ini?')"
                >
                    Hapus
                </a>

            </td>

        </tr>

        <?php endwhile; ?>

    </table>

</body>
</html>