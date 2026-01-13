<?php
session_start();
// Proteksi Halaman: Cek apakah user sudah login dan benar role-nya
if ($_SESSION['status'] != "login" || $_SESSION['role'] != "user") {
    header("location:login.php?pesan=belum_login");
    exit();
}

include '../config/koneksi.php';

// 1. TANGKAP DATA FILTER & PENCARIAN
$search = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$filter_kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';

// 2. LOGIKA QUERY DINAMIS (Pencarian + Filter)
$query = "SELECT * FROM buku WHERE (judul LIKE '%$search%' OR penulis LIKE '%$search%')";

// Jika kategori dipilih, tambahkan ke query
if ($filter_kategori != "") {
    $query .= " AND kategori = '$filter_kategori'";
}

$query .= " ORDER BY id_buku DESC";
$res_buku = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa | E-library</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }

        .book-card {
            border: none;
            border-radius: 20px;
            transition: 0.3s;
            background: white;
        }

        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .search-box {
            border-radius: 15px;
            padding: 12px 20px;
            border: 1px solid #e2e8f0;
        }

        .btn-action {
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge-type {
            position: absolute;
            top: 15px;
            right: 15px;
            border-radius: 8px;
            font-size: 0.7rem;
            padding: 5px 10px;
            z-index: 2;
        }

        .icon-container {
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
        }

        /* Styling untuk Filter Kategori */
        .category-pills .btn {
            border-radius: 12px;
            font-weight: 600;
            padding: 8px 20px;
            transition: 0.3s;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="dashboard_user.php">
                <i class="bi bi-layers-half me-2"></i>E-library
            </a>
            <div class="navbar-nav me-auto">
                <a class="nav-link active" href="user_dashboard.php">Koleksi</a>
                <a class="nav-link" href="riwayat_pinjam.php">Riwayat Pinjam</a>
            </div>
            <div class="ms-auto d-flex align-items-center">
                <div class="me-3 d-none d-md-block text-end">
                    <span class="text-muted small">Mahasiswa</span>
                    <div class="fw-bold text-dark">Hallo <?= $_SESSION['nama']; ?></div>
                </div>
                <a href="../login/logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Keluar</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row mb-5 justify-content-center text-center">
            <div class="col-md-8">
                <h1 class="fw-800 mb-2">E-Library Kampus</h1>
                <p class="text-muted mb-4">Akses koleksi digital atau cek ketersediaan buku fisik perpustakaan.</p>

                <form action="" method="GET" class="d-flex gap-2 mb-4">
                    <input type="text" name="cari" class="form-control search-box shadow-sm"
                        placeholder="Cari judul buku atau nama penulis..." value="<?= $search; ?>">
                    <?php if ($filter_kategori): ?>
                        <input type="hidden" name="kategori" value="<?= $filter_kategori; ?>">
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary rounded-4 px-4 shadow"><i
                            class="bi bi-search"></i></button>
                </form>

                <div
                    class="category-pills d-flex flex-wrap justify-content-center gap-2 animate__animated animate__fadeIn">
                    <a href="?kategori=&cari=<?= urlencode($search); ?>"
                        class="btn btn-sm <?= $filter_kategori == '' ? 'btn-primary shadow' : 'btn-outline-secondary' ?>">
                        Semua
                    </a>

                    <?php
                    $list_kategori = ['Buku Umum', 'Jurnal', 'Makalah', 'Skripsi', 'Tesis'];
                    foreach ($list_kategori as $kat):
                        ?>
                        <a href="?kategori=<?= urlencode($kat); ?>&cari=<?= urlencode($search); ?>"
                            class="btn btn-sm <?= $filter_kategori == $kat ? 'btn-primary shadow' : 'btn-outline-secondary' ?>">
                            <?= $kat; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">
                <?= $filter_kategori ? "Koleksi $filter_kategori" : "Semua Koleksi" ?>
            </h4>
            <span class="badge bg-light text-dark border p-2"><?= mysqli_num_rows($res_buku); ?> Koleksi
                ditemukan</span>
        </div>

        <div class="row g-4">
            <?php if (mysqli_num_rows($res_buku) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($res_buku)): ?>
                    <div class="col-md-4 col-lg-3 animate__animated animate__fadeInUp">
                        <div class="card h-100 book-card shadow-sm p-3 position-relative">

                            <?php if ($row['tipe_buku'] == 'digital'): ?>
                                <span
                                    class="badge badge-type bg-success bg-opacity-10 text-success border border-success border-opacity-25">Digital</span>
                            <?php else: ?>
                                <span
                                    class="badge badge-type bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">Fisik</span>
                            <?php endif; ?>

                            <div
                                class="icon-container mb-3 <?= $row['tipe_buku'] == 'digital' ? 'bg-success bg-opacity-10' : 'bg-primary bg-opacity-10' ?>">
                                <i
                                    class="bi <?= $row['tipe_buku'] == 'digital' ? 'bi-file-earmark-pdf' : 'bi-book' ?> display-5 text-<?= $row['tipe_buku'] == 'digital' ? 'success' : 'primary' ?>"></i>
                            </div>

                            <div class="card-body p-0">
                                <div class="mb-2">
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle"
                                        style="font-size: 0.65rem; text-transform: uppercase;">
                                        <i class="bi bi-tag-fill me-1"></i> <?= $row['kategori']; ?>
                                    </span>
                                </div>

                                <h6 class="fw-bold mb-1 text-truncate" title="<?= $row['judul']; ?>">
                                    <?= $row['judul']; ?>
                                </h6>
                                <p class="text-muted small mb-2">Oleh: <?= $row['penulis']; ?></p>
                                <p class="text-muted small mb-3 text-truncate" style="max-width: 100%;">
                                    <i class="bi bi-info-circle me-1"></i> <?= $row['deskripsi']; ?>
                                </p>

                                <?php if ($row['tipe_buku'] == 'digital'): ?>
                                    <div class="d-flex gap-2">
                                        <a href="uploads/<?= $row['file_buku']; ?>" target="_blank"
                                            class="btn btn-success btn-action flex-fill">
                                            <i class="bi bi-eye me-1"></i> Baca Online
                                        </a>
                                        <a href="uploads/<?= $row['file_buku']; ?>" download="<?= $row['judul']; ?>.pdf"
                                            class="btn btn-outline-success btn-action">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="mb-3">
                                        <div class="small fw-bold <?= $row['stok'] > 0 ? 'text-primary' : 'text-danger' ?>">
                                            <i class="bi bi-box-seam me-1"></i> Stok: <?= $row['stok']; ?> Buku
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <!-- <a href="uploads/<?= $row['file_buku']; ?>" target="_blank"
                                            class="btn btn-success btn-action flex-fill">
                                            <i class="bi bi-eye me-1"></i> Baca Online
                                        </a> -->

                                        <?php if ($row['stok'] > 0): ?>
                                            <a href="pinjam_form.php?id=<?= $row['id_buku']; ?>"
                                                class="btn btn-primary btn-action flex-fill">
                                                <i class="bi bi-pencil-square me-1"></i> Pinjam Buku
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-action flex-fill" disabled>
                                                <i class="bi bi-x-circle me-1"></i> Stok Habis
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-search text-muted display-1"></i>
                    <p class="mt-3 text-muted">Koleksi yang Anda cari tidak ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="text-center py-5 text-muted small border-top mt-5">
        &copy; 2026 E-library | Sistem Perpustakaan Hybrid Kampus.
    </footer>

</body>

</html>