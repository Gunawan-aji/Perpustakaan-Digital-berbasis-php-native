<?php
session_start();
// Proteksi: Pastikan hanya admin yang bisa mengakses aksi ini
if ($_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit();
}

include '../config/koneksi.php';

if (isset($_POST['submit'])) {

    // 1. Ambil dan Sanitasi Data String
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tipe_buku = mysqli_real_escape_string($conn, $_POST['tipe_buku']);

    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);

    // 2. Sanitasi Data Numerik (Tahun & Stok)
    $tahun_terbit = !empty($_POST['tahun_terbit']) ? (int) $_POST['tahun_terbit'] : 0;

    // Logika Stok: Jika Digital, paksa stok jadi 0. Jika Fisik, ambil dari input.
    if ($tipe_buku == 'digital') {
        $stok = 0;
    } else {
        $stok = !empty($_POST['stok']) ? (int) $_POST['stok'] : 0;
    }

    // 3. Penanganan File PDF
    $file_name = $_FILES['file_buku']['name'];
    $file_tmp = $_FILES['file_buku']['tmp_name'];
    $upload_dir = "../uploads/";

    if (!empty($file_name)) {
        // Buat nama unik agar tidak bentrok (Timestamp + Nama File tanpa spasi)
        $nama_file_baru = time() . "_" . str_replace(' ', '_', $file_name);

        if (move_uploaded_file($file_tmp, $upload_dir . $nama_file_baru)) {
            $file_db = $nama_file_baru;
        } else {
            // Debugging jika upload gagal di Kali Linux
            die("Gagal mengunggah file. Pastikan folder <b>uploads</b> tersedia dan memiliki izin 777.");
        }
    } else {
        $file_db = "";
    }

    // 4. Query INSERT (Menambahkan kolom 'kategori')
    $query = "INSERT INTO buku (judul, penulis, kategori, deskripsi, file_buku, tipe_buku, penerbit, tahun_terbit, stok) 
              VALUES ('$judul', '$penulis', '$kategori', '$deskripsi', '$file_db', '$tipe_buku', '$penerbit', $tahun_terbit, $stok)";

    // 5. Eksekusi Query
    if (mysqli_query($conn, $query)) {
        header("location: buku_tampil.php?pesan=berhasil");
        exit();
    } else {
        die("Gagal Simpan Database: " . mysqli_error($conn));
    }

} else {
    header("location: buku_tambah.php");
    exit();
}
?>