<?php
include '../config/koneksi.php';

$nama = input($_POST['nama']);
$user = input($_POST['username']);
$pass = md5($_POST['password']);

$query = "INSERT INTO users (username, password, nama_lengkap) VALUES ('$user', '$pass', '$nama')";

if (mysqli_query($conn, $query)) {
    header("location:login.php?pesan=berhasil_daftar");
} else {
    echo "Pendaftaran Gagal: " . mysqli_error($conn);
}
?>