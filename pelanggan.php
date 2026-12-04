<?php
require 'koneksi.php';

/* =========================
   PAGINATION
========================= */

$per_halaman = 20;

$halaman = isset($_GET['halaman'])
    ? (int)$_GET['halaman']
    : 1;

if ($halaman < 1) {
    $halaman = 1;
}

$mulai = ($halaman - 1) * $per_halaman;


/* =========================
   HITUNG JUMLAH PELANGGAN
========================= */

$sql_jumlah = "SELECT COUNT(*) AS total
               FROM pelanggan";

$hasil_jumlah = mysqli_query($koneksi, $sql_jumlah);

$data_jumlah = mysqli_fetch_assoc($hasil_jumlah);

$total_pelanggan = $data_jumlah['total'];

$total_halaman = ceil(
    $total_pelanggan / $per_halaman
);


/* =========================
   AMBIL DATA
========================= */

$sql = "SELECT
            p.id_pelanggan,
            p.nama_pelanggan,
            p.alamat,
            p.no_handphone,
            j.jenis
        FROM pelanggan p
        INNER JOIN jenis_pelanggan j
            ON p.id_jenis = j.id_jenis
        ORDER BY p.id_pelanggan
        LIMIT $mulai, $per_halaman";

$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Daftar Pelanggan</title>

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

        .info {
            margin: 15px 0;
        }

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

    </style>

</head>

<body>

    <h1>Daftar Pelanggan</h1>

    <div class="menu">

        <a href="tambah_pelanggan.php">
            + Tambah Pelanggan
        </a>

        <a href="jenis_pelanggan.php">
            Jenis Pelanggan
        </a>

        <a href="index.php">
            Ke Daftar Produk
        </a>

    </div>


    <div class="info">

        Menampilkan
        <?= $mulai + 1 ?>
        -
        <?= min(
            $mulai + $per_halaman,
            $total_pelanggan
        ) ?>

        dari
        <?= $total_pelanggan ?>
        pelanggan

    </div>


    <table>

        <tr>

            <th>NO</th>
            <th>NAMA PELANGGAN</th>
            <th>JENIS</th>
            <th>ALAMAT</th>
            <th>NO HANDPHONE</th>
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
                <?= e($baris['nama_pelanggan']) ?>
            </td>

            <td>
                <?= e($baris['jenis']) ?>
            </td>

            <td>
                <?= e($baris['alamat']) ?>
            </td>

            <td>
                <?= e($baris['no_handphone']) ?>
            </td>

            <td>

                <a
                    class="edit"
                    href="edit_pelanggan.php?id=<?= e($baris['id_pelanggan']) ?>"
                >
                    Edit
                </a>

                |

                <a
                    class="hapus"
                    href="hapus_pelanggan.php?id=<?= e($baris['id_pelanggan']) ?>"
                    onclick="return confirm('Yakin ingin menghapus pelanggan ini?')"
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


        <?php for (
            $i = 1;
            $i <= $total_halaman;
            $i++
        ): ?>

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