<?php
session_start();
if ($_SESSION['role'] != "admin") {
    exit();
}
include '../config/koneksi.php';
?>
<!DOCTYPE html>
<html>

<head>
    <title>Laporan Data Buku</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            font-size: 12px;
        }

        th {
            background-color: #f2f2f2;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Klik Cetak / Save PDF</button>
        <a href="../admin/dashboard.php" style="margin-left: 10px; text-decoration: none; color: blue;"> Kembali</a>
        <hr>
    </div>


    <div class="header">
        <h2>LAPORAN DATA KOLEKSI BUKU</h2>
        <p>E-Library Digital Kampus - Laporan Per Tanggal:
            <?= date('d/m/Y'); ?>
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Tipe</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = mysqli_query($conn, "SELECT * FROM buku ORDER BY judul ASC");
            while ($d = mysqli_fetch_array($query)) {
                ?>
                <tr>
                    <td>
                        <?= $no++; ?>
                    </td>
                    <td>
                        <?= $d['judul']; ?>
                    </td>
                    <td>
                        <?= $d['penulis']; ?>
                    </td>
                    <td>
                        <?= $d['kategori']; ?>
                    </td>
                    <td>
                        <?= $d['penerbit']; ?>
                    </td>
                    <td>
                        <?= $d['tahun_terbit']; ?>
                    </td>
                    <td>
                        <?= ucfirst($d['tipe_buku']); ?>
                    </td>
                    <td>
                        <?= $d['stok']; ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Dicetak oleh:
            <?= $_SESSION['nama']; ?>
        </p>
    </div>
</body>

</html>