<?php
session_start();
include '../config/koneksi.php';

// Pastikan yang akses adalah user
if ($_SESSION['role'] != "user") {
    die("Akses ditolak");
}

$id_buku = $_GET['id'];
$id_user = $_SESSION['id_user'];
$tgl_sekarang = date('Y-m-d');

// 1. Cek apakah stok masih ada
$cek_stok = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku = '$id_buku'");
$data = mysqli_fetch_assoc($cek_stok);

if ($data['stok'] > 0) {
    // 2. Kurangi stok di tabel buku
    mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");

    // 3. Catat di tabel peminjaman
    $query_pinjam = "INSERT INTO peminjaman (id_user, id_buku, tgl_pinjam, status) 
                     VALUES ('$id_user', '$id_buku', '$tgl_sekarang', 'diajukan')";

    if (mysqli_query($conn, $query_pinjam)) {
        echo "<script>alert('Peminjaman diajukan! Silakan ke perpustakaan untuk ambil buku.'); window.location='../user_dashboard.php';</script>";
    }
} else {
    echo "<script>alert('Maaf, stok baru saja habis!'); window.location='../user_dashboard.php';</script>";
}
?>