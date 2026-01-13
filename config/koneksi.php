<?php
$host = "localhost";
$user = "root";
$pass = "gunawan276";
$db = "perpustakaan_digital";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// FUNGSI SECURITY: Membersihkan input dari karakter berbahaya
function input($data)
{
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}
?>