<?php
session_start();
// Proteksi Halaman: Cek apakah user sudah login
if ($_SESSION['status'] != "login") {
    header("location:login.php?pesan=belum_login");
    exit();
}

include '../config/koneksi.php';

// 1. Ambil Ringkasan Data
// Menghitung total semua buku
$buku_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buku"))['total'];

// Menghitung buku kategori FISIK (untuk monitoring stok)
$buku_fisik = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buku WHERE tipe_buku = 'fisik'"))['total'];

// Menghitung buku kategori DIGITAL
$buku_digital = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buku WHERE tipe_buku = 'digital'"))['total'];

// 2. Fitur Unik: Filter Peringatan Stok (Hanya berlaku untuk tipe buku FISIK)
$stok_limit_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM buku WHERE tipe_buku = 'fisik' AND stok < 5");
$stok_limit = mysqli_fetch_assoc($stok_limit_query)['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | E-Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary: #0f172a;
            --accent: #3b82f6;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: var(--primary);
            color: white;
            padding: 24px;
            z-index: 100;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
        }

        .nav-link {
            color: #94a3b8;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: 0.3s;
            display: flex;
            align-items: center;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(59, 130, 246, 0.1);
            color: var(--accent);
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 1.2rem;
        }

        .admin-card {
            border: none;
            border-radius: 24px;
            padding: 24px;
            background: #fff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
        }

        .admin-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .user-profile {
            background: #fff;
            padding: 8px 16px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .hover-bg-light:hover {
            background-color: #f1f5f9;
        }

        @media (max-width: 992px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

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

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h3 class="fw-bold mb-0">Dashboard Utama</h3>
                <p class="text-muted">Halo Admin, berikut ringkasan perpustakaan hari ini.</p>
            </div>
            <div class="user-profile">
                <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['nama']; ?>&background=3b82f6&color=fff"
                    class="rounded-circle me-2" width="35">
                <span class="fw-semibold small">
                    <?= $_SESSION['nama']; ?>
                </span>
            </div>
        </div>

        <?php if ($stok_limit > 0): ?>
            <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-2 me-3 text-warning"></i>
                <div>
                    <strong class="d-block fs-5">Peringatan Stok Koleksi Fisik!</strong>
                    Ada <strong><?= $stok_limit; ?> buku fisik</strong> yang stoknya hampir habis (di bawah 5). Segera
                    lakukan pengadaan atau perbarui data.
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="admin-card">
                    <div class="icon-circle bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-journal-bookmark fs-4"></i>
                    </div>
                    <h2 class="fw-bold"><?= $buku_count; ?></h2>
                    <p class="text-muted mb-0">Total Seluruh Koleksi</p>
                    <div class="mt-2 small text-muted">
                        <span><i class="bi bi-cloud-arrow-down"></i> <?= $buku_digital; ?> Digital</span> |
                        <span><i class="bi bi-box-seam"></i> <?= $buku_fisik; ?> Fisik</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="admin-card">
                    <div class="icon-circle bg-success bg-opacity-10 text-success">
                        <i class="bi bi-database-check fs-4"></i>
                    </div>
                    <h2 class="fw-bold">Stabil</h2>
                    <p class="text-muted mb-0">Status Sinkronisasi Data</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="admin-card">
                    <div class="icon-circle bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-shield-lock fs-4"></i>
                    </div>
                    <h2 class="fw-bold">Super Admin</h2>
                    <p class="text-muted mb-0">Level Hak Akses Anda</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="admin-card p-4 h-100">
                    <h5 class="fw-bold mb-4">Akses Cepat Pengelolaan</h5>
                    <div class="row g-3">
                        <div class="col-6 col-sm-4 text-center">
                            <a href="../modules/buku_tambah.php"
                                class="text-decoration-none p-3 d-block border rounded-4 hover-bg-light">
                                <i class="bi bi-plus-circle fs-2 text-primary d-block mb-2"></i>
                                <span class="small fw-bold text-dark">Tambah Buku</span>
                            </a>
                        </div>
                        <div class="col-6 col-sm-4 text-center">
                            <a href="../modules/buku_tampil.php"
                                class="text-decoration-none p-3 d-block border rounded-4 hover-bg-light">
                                <i class="bi bi-list-columns-reverse fs-2 text-success d-block mb-2"></i>
                                <span class="small fw-bold text-dark">Katalog Buku</span>
                            </a>
                        </div>
                        <div class="col-6 col-sm-4 text-center">
                            <a href="../modules/buku_cetak.php"
                                class="text-decoration-none p-3 d-block border rounded-4 hover-bg-light">
                                <i class="bi bi-download fs-2 text-info d-block mb-2"></i>
                                <span class="small fw-bold text-dark">Export Data</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="admin-card bg-primary text-white h-100 shadow-lg">
                    <h5 class="fw-bold mb-3">Informasi Sistem</h5>
                    <p class="small opacity-75">Sistem Hybrid E-Library v2.0 aktif. Mendukung pengelolaan file digital
                        (PDF) dan inventaris buku fisik kampus.</p>
                    <hr class="border-light opacity-25">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small">Platform OS</span>
                        <span class="badge bg-white text-primary">Kali Linux</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="small">PHP Version</span>
                        <span class="badge bg-white text-primary"><?= phpversion(); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>