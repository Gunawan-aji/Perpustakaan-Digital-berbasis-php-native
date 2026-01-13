<?php
session_start();
// Proteksi: Hanya user yang sudah login yang bisa akses
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

include '../config/koneksi.php';

// Ambil ID Pinjam dari URL
if (!isset($_GET['id'])) {
    header("location:riwayat_pinjam.php");
    exit();
}

$id_pinjam = mysqli_real_escape_string($conn, $_GET['id']);

// Query ambil data peminjaman digabung dengan data buku
$query = "SELECT peminjaman.*, buku.judul, buku.penulis, buku.penerbit 
          FROM peminjaman 
          JOIN buku ON peminjaman.id_buku = buku.id_buku 
          WHERE peminjaman.id_pinjam = '$id_pinjam'";

$result = mysqli_query($conn, $query);
$d = mysqli_fetch_assoc($result);

// Validasi: Jika data tidak ada atau status belum disetujui
if (!$d || $d['status'] != 'disetujui') {
    echo "<script>alert('Surat belum tersedia atau belum disetujui admin!'); window.location='riwayat_pinjam.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Peminjaman - <?= $d['nama_mhs']; ?></title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 40px;
            color: #000;
            line-height: 1.5;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            margin-bottom: 30px;
            padding-bottom: 10px;
        }

        .kop-surat h2 {
            margin: 0;
            text-transform: uppercase;
        }

        .kop-surat p {
            margin: 5px 0;
            font-size: 14px;
        }

        .nomor-surat {
            text-align: center;
            margin-bottom: 30px;
        }

        .nomor-surat h4 {
            margin: 0;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .identitas-tabel {
            margin: 20px 0;
            width: 100%;
        }

        .identitas-tabel td {
            padding: 5px;
            vertical-align: top;
        }

        .tabel-buku {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .tabel-buku th,
        .tabel-buku td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }

        .footer-surat {
            margin-top: 50px;
            float: right;
            width: 250px;
            text-align: center;
        }

        .spacer {
            height: 80px;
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
        <a href="riwayat_pinjam.php" style="margin-left: 10px; text-decoration: none; color: blue;"> Kembali ke
            Riwayat</a>
        <hr>
    </div>

    <div class="kop-surat">
        <h2>Perpustakaan Digital E-Library</h2>
        <p>Jl. Kampus Raya No. 123, Yogyakarta, Indonesia</p>
        <p>Email: library@kampus.ac.id | Web: e-library.kampus.ac.id</p>
    </div>

    <div class="nomor-surat">
        <h4>Surat Izin Peminjaman Koleksi</h4>
        <p>Nomor: <?= date('Y'); ?>/LPJ/<?= $d['id_pinjam']; ?></p>
    </div>

    <p>Diterangkan bahwa mahasiswa di bawah ini:</p>

    <table class="identitas-tabel">
        <tr>
            <td width="150">Nama Mahasiswa</td>
            <td width="10">:</td>
            <td><strong><?= $d['nama_mhs']; ?></strong></td>
        </tr>
        <tr>
            <td>NIM</td>
            <td>:</td>
            <td><?= $d['nim']; ?></td>
        </tr>
        <tr>
            <td>Status Transaksi</td>
            <td>:</td>
            <td><strong style="color: green;">DISETUJUI / DITERIMA</strong></td>
        </tr>
    </table>

    <p>Telah diberikan izin untuk melakukan peminjaman koleksi buku dengan rincian sebagai berikut:</p>

    <table class="tabel-buku">
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Tanggal Pinjam</th>
                <th>Batas Pengembalian</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= $d['judul']; ?></td>
                <td><?= $d['penulis']; ?></td>
                <td><?= date('d F Y', strtotime($d['tgl_pinjam'])); ?></td>
                <td><strong><?= date('d F Y', strtotime($d['tgl_kembali'])); ?></strong></td>
            </tr>
        </tbody>
    </table>

    <p>Demikian surat ini diterbitkan sebagai bukti peminjaman yang sah. Mahasiswa wajib mengembalikan buku tepat waktu
        sebelum batas pengembalian berakhir guna menghindari denda.</p>

    <div class="footer-surat">
        <p>Yogyakarta, <?= date('d F Y'); ?></p>
        <p>Petugas Perpustakaan,</p>
        <div class="spacer"></div>
        <p><strong>( Admin E-Library )</strong></p>
    </div>

</body>

</html>