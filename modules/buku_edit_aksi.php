<?php
//
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
// Proteksi: Pastikan hanya admin yang bisa mengakses aksi ini
if ($_SESSION['role'] != "admin") {
    exit();
}

include '../config/koneksi.php';

if (isset($_POST['submit'])) {

    // Ambil ID Buku (PENTING: Harus ada di form edit)
    $id = mysqli_real_escape_string($conn, $_POST['id_buku']);

    // 2. Ambil dan Sanitasi Data String
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tipe_buku = mysqli_real_escape_string($conn, $_POST['tipe_buku']);

    // 3. Sanitasi Data Numerik (Tahun & Stok)
    $tahun = !empty($_POST['tahun_terbit']) ? (int) $_POST['tahun_terbit'] : 0;

    // Logika Stok: Jika Digital, paksa stok jadi 0. Jika Fisik, ambil dari input.
    if ($tipe_buku == 'digital') {
        $stok = 0;
    } else {
        $stok = !empty($_POST['stok']) ? (int) $_POST['stok'] : 0;
    }

    // 4. Penanganan File PDF
    $file_name = $_FILES['file_buku']['name'];
    $file_tmp = $_FILES['file_buku']['tmp_name'];
    $upload_dir = "../uploads/";

    if (!empty($file_name)) {
        // Hapus file lama jika ada file baru yang diunggah
        $data_lama = mysqli_query($conn, "SELECT file_buku FROM buku WHERE id_buku = '$id'");
        $row_lama = mysqli_fetch_array($data_lama);

        if (!empty($row_lama['file_buku']) && file_exists($upload_dir . $row_lama['file_buku'])) {
            unlink($upload_dir . $row_lama['file_buku']);
        }

        // Buat nama unik baru
        $nama_file_baru = time() . "_" . str_replace(' ', '_', $file_name);
        move_uploaded_file($file_tmp, $upload_dir . $nama_file_baru);

        // QUERY UPDATE DENGAN FILE BARU
        $query = "UPDATE buku SET 
                    judul='$judul', 
                    penulis='$penulis', 
                    kategori='$kategori', 
                    deskripsi='$deskripsi', 
                    file_buku='$nama_file_baru', 
                    tipe_buku='$tipe_buku', 
                    penerbit='$penerbit', 
                    tahun_terbit=$tahun, 
                    stok=$stok 
                  WHERE id_buku='$id'";
    } else {
        // QUERY UPDATE TANPA GANTI FILE
        $query = "UPDATE buku SET 
                    judul='$judul', 
                    penulis='$penulis', 
                    kategori='$kategori', 
                    deskripsi='$deskripsi', 
                    tipe_buku='$tipe_buku', 
                    penerbit='$penerbit', 
                    tahun_terbit=$tahun, 
                    stok=$stok 
                  WHERE id_buku='$id'";
    }

    // 5. Eksekusi Query
    if (mysqli_query($conn, $query)) {
        header("location: buku_tampil.php?pesan=update_berhasil");
        exit();
    } else {
        // Jika query gagal (misal kolom kategori nggak ada di DB), ini bakal munculin alasannya
        die("Gagal Simpan ke Database: " . mysqli_error($conn));
    }

} else {
    // Jika mencoba akses langsung tanpa POST
    header("location: buku_tampil.php");
    exit();
}
?>