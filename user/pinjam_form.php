<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}
include '../config/koneksi.php';

$id_buku = mysqli_real_escape_string($conn, $_GET['id']);
$buku = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id_buku'");
$d = mysqli_fetch_array($buku);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <title>Form Peminjaman | E-Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0 rounded-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Konfirmasi Peminjaman</h4>
                        <div class="alert alert-info small">Anda akan meminjam buku: <b>
                                <?= $d['judul']; ?>
                            </b></div>

                        <form action="pinjam_aksi.php" method="POST">
                            <input type="hidden" name="id_buku" value="<?= $id_buku; ?>">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama_mhs" class="form-control"
                                    value="<?= $_SESSION['nama']; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">NIM</label>
                                <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM Anda"
                                    required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Tanggal Pinjam</label>
                                    <input type="date" name="tgl_pinjam" class="form-control"
                                        value="<?= date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Tanggal Kembali</label>
                                    <input type="date" name="tgl_kembali" class="form-control" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Ajukan Peminjaman</button>
                            <a href="../user_dashboard.php" class="btn btn-link w-100 text-muted mt-2">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>