<?php
session_start();
include '../config/koneksi.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = md5($_POST['password']);
$captcha_input = $_POST['captcha_input'];

if ($captcha_input != $_SESSION['captcha_ans']) {
    header("location:login.php?pesan=captcha_salah");
    exit();
}

$query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$login = mysqli_query($conn, $query);
$cek = mysqli_num_rows($login);

if ($cek > 0) {
    $data = mysqli_fetch_assoc($login);
    $_SESSION['username'] = $username;
    $_SESSION['nama'] = $data['nama_lengkap'];
    $_SESSION['role'] = $data['role'];
    $_SESSION['status'] = "login";

    if ($data['role'] == "admin") {
        header("location:../admin/dashboard.php");
    } else {
        header("location:../user/user_dashboard.php");
    }
} else {
    header("location:login.php?pesan=gagal");
}
?>