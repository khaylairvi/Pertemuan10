<?php
session_start();

// CEK LOGIN ADMIN
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

/* =========================
   PAGINATION
========================= */

$per_halaman = 20;

$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;

if ($halaman < 1) {
    $halaman = 1;
}

$mulai = ($halaman - 1) * $per_halaman;


/* =========================
   HITUNG JUMLAH PRODUK
========================= */

$sql_jumlah = "SELECT COUNT(*) AS total FROM produk";

$hasil_jumlah = mysqli_query($koneksi, $sql_jumlah);
$data_jumlah = mysqli_fetch_assoc($hasil_jumlah);

$total_produk = $data_jumlah['total'];

$total_halaman = ceil($total_produk / $per_halaman);


/* =========================
   AMBIL DATA PRODUK
========================= */

$sql = "SELECT
            p.id_produk,
            p.nama_produk,
            p.merek,
            p.harga,
            p.stok,
            k.nama_kategori
        FROM produk p
        INNER JOIN kategori k
            ON k.id_kategori = p.id_kategori
        ORDER BY p.id_produk
        LIMIT $mulai, $per_halaman";

$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>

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
            margin-bottom: 8px;
            border-radius: 5px;
        }

        .menu a:hover {
            background: #328b9c;
        }

        .menu .logout {
            background: #dc667b;
        }

        .menu .logout:hover {
            background: #c74660;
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

        /* PAGINATION */

        .pagination {
            margin-top: 25px;
            text-align: center;
        }

        .pagination a {
            display: inline-block;
            padding: 8px 14px;
            margin: 3px;
            border: 1px solid #43a6b8;
            color: #43a6b8;
            text-decoration: none;
            border-radius: 4px;
        }

        .pagination a:hover {
            background: #43a6b8;
            color: white;
        }

        .pagination .aktif {
            background: #43a6b8;
            color: white;
        }

        .info {
            margin-top: 15px;
            margin-bottom: 10px;
        }

    </style>
</head>

<body>

    <h1>Daftar Produk</h1>

    <div class="menu">

        <a href="tambah.php">
            + Tambah Produk
        </a>

        <a href="pelanggan.php">
            Data Pelanggan
        </a>

        <a href="jenis_pelanggan.php">
            Jenis Pelanggan
        </a>

        <a href="logout.php" class="logout"
           onclick="return confirm('Yakin ingin keluar?')">
            Logout
        </a>

    </div>


    <div class="info">

        Menampilkan
        <?= $total_produk > 0 ? $mulai + 1 : 0 ?>
        -
        <?= min($mulai + $per_halaman, $total_produk) ?>

        dari
        <?= $total_produk ?>
        produk

    </div>


    <table>

        <tr>
            <th>NO</th>
            <th>NAMA</th>
            <th>MEREK</th>
            <th>KATEGORI</th>
            <th>HARGA</th>
            <th>STOK</th>
            <th>AKSI</th>
        </tr>


        <?php

        $no = $mulai + 1;

        while ($baris = mysqli_fetch_assoc($hasil)):

        ?>

        <tr>

            <td>
                <?= $no++ ?>
            </td>

            <td>
                <?= e($baris['nama_produk']) ?>
            </td>

            <td>
                <?= e($baris['merek']) ?>
            </td>

            <td>
                <?= e($baris['nama_kategori']) ?>
            </td>

            <td>
                Rp <?= e(number_format(
                    $baris['harga'],
                    0,
                    ',',
                    '.'
                )) ?>
            </td>

            <td>
                <?= e($baris['stok']) ?>
            </td>

            <td>

                <a
                    class="edit"
                    href="edit.php?id=<?= e($baris['id_produk']) ?>"
                >
                    Edit
                </a>

                |

                <a
                    class="hapus"
                    href="hapus.php?id=<?= e($baris['id_produk']) ?>"
                    onclick="return confirm('Yakin ingin menghapus produk ini?')"
                >
                    Hapus
                </a>

            </td>

        </tr>

        <?php endwhile; ?>

    </table>


    <!-- PAGINATION -->

    <div class="pagination">

        <?php if ($halaman > 1): ?>

            <a href="?halaman=<?= $halaman - 1 ?>">
                &laquo; Sebelumnya
            </a>

        <?php endif; ?>


        <?php for ($i = 1; $i <= $total_halaman; $i++): ?>

            <a
                href="?halaman=<?= $i ?>"
                class="<?= $i == $halaman ? 'aktif' : '' ?>"
            >
                <?= $i ?>
            </a>

        <?php endfor; ?>


        <?php if ($halaman < $total_halaman): ?>

            <a href="?halaman=<?= $halaman + 1 ?>">
                Berikutnya &raquo;
            </a>

        <?php endif; ?>

    </div>

</body>
</html>