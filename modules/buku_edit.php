<?php
session_start();
// Proteksi Halaman: Hanya Admin
if ($_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit();
}
include '../config/koneksi.php';

// Ambil ID dari URL
$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id'");
$d = mysqli_fetch_array($query);

// Jika data tidak ditemukan
if (mysqli_num_rows($query) < 1) {
    header("location:buku_tampil.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Koleksi | Admin E-library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../assets/sidebar.css">
    <style>
        .admin-card {
            border: none;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }

        .form-label {
            color: #475569;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>

<body class="d-flex" onload="toggleStok()">
    <div class="sidebar d-none d-lg-block">
        <div class="d-flex align-items-center mb-5">
            <i class="bi bi-layers-half text-accent fs-3 me-2"></i>
            <h4 class="fw-bold mb-0">E-library</h4>
        </div>
        <nav>
            <a href="../dashboard.php" class="nav-link"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="buku_tampil.php" class="nav-link active"><i class="bi bi-book"></i> Kelola Koleksi</a>
            <a href="../logout.php" class="nav-link text-danger mt-5 pt-5"><i class="bi bi-box-arrow-left"></i>
                Keluar</a>
        </nav>
    </div>

    <div class="main-content flex-grow-1 p-4">
        <div class="container-fluid">
            <div class="admin-card">
                <div class="d-flex align-items-center mb-4 text-warning">
                    <i class="bi bi-pencil-square fs-3 me-3"></i>
                    <h4 class="fw-bold mb-0">Edit Koleksi</h4>
                </div>

                <form action="buku_edit_aksi.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_buku" value="<?= $d['id_buku']; ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Judul Buku</label>
                            <input type="text" name="judul" class="form-control" value="<?= $d['judul']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Penulis</label>
                            <input type="text" name="penulis" class="form-control" value="<?= $d['penulis']; ?>"
                                required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori Dokumen</label>
                            <select name="kategori" class="form-select" required>
                                <?php
                                $kats = ['Buku Umum', 'Jurnal', 'Makalah', 'Skripsi', 'Tesis'];
                                foreach ($kats as $k) {
                                    $selected = ($d['kategori'] == $k) ? 'selected' : '';
                                    echo "<option value='$k' $selected>$k</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" value="<?= $d['penerbit']; ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control"
                                value="<?= $d['tahun_terbit']; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tipe Koleksi</label>
                            <select name="tipe_buku" id="tipe_buku" class="form-select" onchange="toggleStok()"
                                required>
                                <option value="digital" <?= ($d['tipe_buku'] == 'digital') ? 'selected' : ''; ?>>Digital
                                </option>
                                <option value="fisik" <?= ($d['tipe_buku'] == 'fisik') ? 'selected' : ''; ?>>Fisik
                                </option>
                            </select>
                        </div>
                    </div>

                    <div id="row_stok" class="mb-3">
                        <label class="form-label fw-bold">Stok Buku Fisik</label>
                        <input type="number" name="stok" class="form-control" value="<?= $d['stok']; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"><?= $d['deskripsi']; ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Ganti File PDF <small class="text-muted">(Kosongkan jika tidak
                                ingin ganti)</small></label>
                        <input type="file" name="file_buku" class="form-control" accept=".pdf">
                        <p class="small text-primary mt-1">File sekarang:
                            <?= $d['file_buku']; ?>
                        </p>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="submit" class="btn btn-warning px-5 py-2 fw-bold text-white">Update
                            Koleksi</button>
                        <a href="buku_tampil.php" class="btn btn-outline-secondary px-4 py-2">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleStok() {
            const tipe = document.getElementById('tipe_buku').value;
            const rowStok = document.getElementById('row_stok');
            rowStok.style.display = (tipe === 'fisik') ? 'block' : 'none';
        }
    </script>
</body>

</html>