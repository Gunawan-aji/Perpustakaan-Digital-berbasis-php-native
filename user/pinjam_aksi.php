<?php
session_start();
include '../config/koneksi.php';

$id_buku = $_POST['id_buku'];
$nama = $_POST['nama_mhs'];
$nim = $_POST['nim'];
$tgl_p = $_POST['tgl_pinjam'];
$tgl_k = $_POST['tgl_kembali'];

$query = "INSERT INTO peminjaman (id_buku, nama_mhs, nim, tgl_pinjam, tgl_kembali, status) 
          VALUES ('$id_buku', '$nama', '$nim', '$tgl_p', '$tgl_k', 'pending')";

if (mysqli_query($conn, $query)) {
    header("location: user_dashboard.php?pesan=menunggu_konfirmasi");
}
?>