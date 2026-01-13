<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}
include '../config/koneksi.php';

$nama_mhs = $_SESSION['nama'];
// Ambil data pinjaman mahasiswa yang sedang login
$query = "SELECT peminjaman.*, buku.judul 
          FROM peminjaman 
          JOIN buku ON peminjaman.id_buku = buku.id_buku 
          WHERE peminjaman.nama_mhs = '$nama_mhs' 
          ORDER BY id_pinjam DESC";
$res_pinjam = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Pinjam | E-library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .card-riwayat {
            border: none;
            border-radius: 15px;
        }

        .status-badge {
            border-radius: 10px;
            padding: 5px 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="dashboard_user.php">E-library</a>
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="user_dashboard.php">Koleksi</a>
                <a class="nav-link active" href="riwayat_pinjam.php">Riwayat Pinjam</a>
            </div>
            <a href="../login/logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Keluar</a>
        </div>
    </nav>

    <div class="container py-5">
        <h3 class="fw-bold mb-4">Riwayat Peminjaman Saya</h3>

        <div class="card card-riwayat shadow-sm p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="text-muted small">
                        <tr>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($res_pinjam) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($res_pinjam)): ?>
                                <tr>
                                    <td class="fw-bold">
                                        <?= $row['judul']; ?>
                                    </td>
                                    <td>
                                        <?= date('d M Y', strtotime($row['tgl_pinjam'])); ?>
                                    </td>
                                    <td>
                                        <?= date('d M Y', strtotime($row['tgl_kembali'])); ?>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == 'pending'): ?>
                                            <span class="status-badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                        <?php elseif ($row['status'] == 'disetujui'): ?>
                                            <span class="status-badge bg-success text-white">Diterima</span>
                                        <?php else: ?>
                                            <span class="status-badge bg-danger text-white">Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == 'disetujui'): ?>
                                            <a href="cetak_surat.php?id=<?= $row['id_pinjam']; ?>" target="_blank"
                                                class="btn btn-sm btn-primary">
                                                <i class="bi bi-printer me-1"></i> Cetak Surat
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled>Belum Tersedia</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat peminjaman.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>