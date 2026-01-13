<?php
session_start();
// Proteksi Halaman: Hanya Admin
if ($_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit();
}
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku | Admin E-library</title>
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

        .input-group-text {
            border-radius: 10px 0 0 10px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: none;
        }
    </style>
</head>

<body class="d-flex">

    <div class="sidebar d-none d-lg-block">
        <div class="d-flex align-items-center mb-5">
            <i class="bi bi-layers-half text-accent fs-3 me-2"></i>
            <h4 class="fw-bold mb-0">E-library</h4>
        </div>

        <nav>
            <a href="dashboard.php" class="nav-link active">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <a href="../modules/buku_tampil.php" class="nav-link">
                <i class="bi bi-book"></i> Kelola Koleksi
            </a>

            <a href="pinjam_konfirmasi.php" class="nav-link">
                <i class="bi bi-check-circle-fill"></i> Konfirmasi Pinjam
                <?php
                // Notifikasi badge merah jika ada antrean pinjam
                $q_notif = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'pending'");
                $notif = mysqli_fetch_assoc($q_notif);
                if ($notif['total'] > 0) {
                    echo '<span class="badge bg-danger ms-auto">' . $notif['total'] . '</span>';
                }
                ?>
            </a>

            <a href="../modules/buku_cetak.php" target="_blank" class="nav-link">
                <i class="bi bi-printer"></i> Laporan Cetak
            </a>

            <a href="../modules/buku_export.php" class="nav-link">
                <i class="bi bi-file-earmark-spreadsheet"></i> Export Excel
            </a>

            <div class="mt-5 pt-5 border-top border-secondary">
                <a href="../login/logout.php" class="nav-link text-danger">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </a>
            </div>
        </nav>
    </div>

    <div class="main-content flex-grow-1 p-4">
        <div class="container-fluid">


            <div class="admin-card">
                <div class="d-flex align-items-center mb-4 text-primary">
                    <i class="bi bi-plus-circle-fill fs-3 me-3"></i>
                    <h4 class="fw-bold mb-0">Tambah Koleksi Baru</h4>
                </div>

                <form action="buku_tambah_aksi.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Judul Buku</label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Pemrograman PHP"
                                required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Penulis</label>
                            <input type="text" name="penulis" class="form-control" placeholder="Nama penulis" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori Dokumen</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-tag"></i></span>
                                <select name="kategori" class="form-select" required>
                                    <option value="" selected disabled>-- Pilih Kategori --</option>
                                    <option value="Buku Umum">Buku Umum</option>
                                    <option value="Jurnal">Jurnal Ilmiah</option>
                                    <option value="Makalah">Makalah</option>
                                    <option value="Skripsi">Skripsi</option>
                                    <option value="Tesis">Tesis</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control" placeholder="contoh: 2024">
                        </div>
                        <div class="col-md-4 mb-3"> <label class="form-label fw-bold">Tipe Koleksi</label>
                            <select name="tipe_buku" id="tipe_buku" class="form-select" onchange="toggleStok()"
                                required>
                                <option value="digital">Digital (Bebas Download)</option>
                                <option value="fisik">Fisik (Pinjam di Kampus)</option>
                            </select>
                        </div>
                    </div>

                    <div id="row_stok" class="mb-3" style="display: none;">
                        <label class="form-label fw-bold">Stok Buku Fisik</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-archive"></i></span>
                            <input type="number" name="stok" class="form-control"
                                placeholder="Masukkan jumlah buku yang tersedia">
                        </div>
                        <small class="text-muted">Isi stok hanya untuk buku yang dipinjam secara fisik.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi Buku</label>
                        <textarea name="deskripsi" class="form-control" rows="3"
                            placeholder="Ringkasan singkat isi buku..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Unggah File PDF</label>
                        <input type="file" name="file_buku" class="form-control" accept=".pdf" required>
                        <div class="form-text text-danger">
                            <i class="bi bi-info-circle me-1"></i> Format file harus PDF (Maks. 5MB).
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <button type="submit" name="submit" class="btn btn-primary px-5 py-2 fw-bold">
                            <i class="bi bi-save me-2"></i>Simpan Koleksi
                        </button>
                        <a href="buku_tampil.php" class="btn btn-outline-secondary px-4 py-2">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleStok() {
            const tipe = document.getElementById('tipe_buku').value;
            const rowStok = document.getElementById('row_stok');
            const inputStok = rowStok.querySelector('input');

            if (tipe === 'fisik') {
                rowStok.style.display = 'block';
                inputStok.setAttribute('required', 'required');
            } else {
                rowStok.style.display = 'none';
                inputStok.removeAttribute('required');
                inputStok.value = 0;
            }
        }
    </script>
</body>

</html>