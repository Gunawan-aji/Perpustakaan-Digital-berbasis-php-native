<?php
session_start();
if ($_SESSION['role'] != "admin") {
    exit();
}
include '../config/koneksi.php';

// Fungsi header untuk render file excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Buku_Elibrary.xls");
?>

<table border="1">
    <thead>
        <tr>
            <th colspan="8" style="font-size: 16px; font-weight: bold;">DATA KOLEKSI BUKU E-LIBRARY</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Penerbit</th>
            <th>Tahun Terbit</th>
            <th>Tipe Koleksi</th>
            <th>Stok Fisik</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT * FROM buku");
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
                    <?= $d['tipe_buku']; ?>
                </td>
                <td>
                    <?= $d['stok']; ?>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>