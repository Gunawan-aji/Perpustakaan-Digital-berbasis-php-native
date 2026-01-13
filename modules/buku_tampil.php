<?php
session_start();
include '../config/koneksi.php';

// Proteksi Halaman
if ($_SESSION['status'] != "login") {
    header("location:../login.php");
    exit();
}

// Fitur Pencarian (Sanitasi input untuk keamanan)
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
// Query tetap mencari di judul, penulis, penerbit, dan ditambahkan pencarian berdasarkan kategori
$query = "SELECT * FROM buku WHERE judul LIKE '%$cari%' OR penulis LIKE '%$cari%' OR penerbit LIKE '%$cari%' OR kategori LIKE '%$cari%' ORDER BY id_buku DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku | Admin E-Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/sidebar.css">
    <style>
        body {
            background-color: #f8fafc;
        }

        .main-container {
            margin-left: 260px;
            padding: 40px;
            transition: 0.3s;
        }

        .table-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .badge-digital {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
            border: 1px solid rgba(25, 135, 84, 0.2);
        }

        .badge-fisik {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
            border: 1px solid rgba(13, 110, 253, 0.2);
        }

        .badge-kategori {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        @media (max-width: 992px) {
            .main-container {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body class="d-flex">

    <div class="sidebar d-none d-lg-block">
        <div class="d-flex align-items-center mb-5">
            <i class="bi bi-layers-half text-accent fs-3 me-2"></i>
            <h4 class="fw-bold mb-0 text-white">E-library</h4>
        </div>

        <nav>
            <a href="../admin/dashboard.php" class="nav-link">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <a href="../modules/buku_tampil.php" class="nav-link active">
                <i class="bi bi-book"></i> Kelola Koleksi
            </a>

            <a href="../admin/pinjam_konfirmasi.php" class="nav-link">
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

    <div class="main-container flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Daftar Koleksi</h2>
                <p class="text-muted small">Manajemen data buku digital dan fisik perpustakaan.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="buku_tambah.php" class="btn btn-primary px-4 rounded-3 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Koleksi
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 rounded-4">
            <div class="card-body p-3">
                <form action="" method="GET" class="row g-2">
                    <div class="col-md-10">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="cari" class="form-control bg-light border-0"
                                placeholder="Cari Judul, Penulis, Kategori, atau Penerbit..."
                                value="<?= htmlspecialchars($cari); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-dark w-100 rounded-3">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card table-card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4 py-3" width="5%">No</th>
                                <th width="35%">Informasi Buku & Kategori</th>
                                <th width="15%">Tipe</th>
                                <th width="10%">Stok</th>
                                <th width="15%">Penerbit / Tahun</th>
                                <th class="text-center" width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($result) > 0) {
                                while ($d = mysqli_fetch_array($result)) { ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-muted"><?= $no++; ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= $d['judul']; ?></div>
                                            <div class="text-muted small italic mb-1">Oleh: <?= $d['penulis']; ?></div>
                                            <span class="badge badge-kategori"><i
                                                    class="bi bi-tag-fill me-1"></i><?= $d['kategori']; ?></span>
                                        </td>
                                        <td>
                                            <?php if ($d['tipe_buku'] == 'digital'): ?>
                                                <span class="badge badge-digital"><i
                                                        class="bi bi-cloud-arrow-down me-1"></i>Digital</span>
                                            <?php else: ?>
                                                <span class="badge badge-fisik"><i class="bi bi-box-seam me-1"></i>Fisik</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($d['tipe_buku'] == 'fisik'): ?>
                                                <span class="fw-bold <?= $d['stok'] < 5 ? 'text-danger' : 'text-dark' ?>">
                                                    <?= $d['stok']; ?> <small>eks</small>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold"><?= $d['penerbit']; ?></div>
                                            <div class="badge bg-light text-dark border fw-normal"><?= $d['tahun_terbit']; ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group gap-1">
                                                <a href="buku_edit.php?id=<?= $d['id_buku']; ?>"
                                                    class="btn btn-sm btn-outline-warning rounded-2" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <?php if (!empty($d['file_buku'])): ?>
                                                    <a href="../uploads/<?= $d['file_buku']; ?>" target="_blank"
                                                        class="btn btn-sm btn-outline-info rounded-2" title="Lihat PDF">
                                                        <i class="bi bi-file-pdf"></i>
                                                    </a>
                                                <?php endif; ?>

                                                <a href="buku_hapus.php?id=<?= $d['id_buku']; ?>"
                                                    class="btn btn-sm btn-outline-danger rounded-2"
                                                    onclick="return confirm('Hapus buku ini?')" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php }
                            } else {
                                echo "<tr><td colspan='6' class='text-center py-5 text-muted'>
                                        <i class='bi bi-folder-x display-4 d-block mb-3'></i>
                                        Tidak ada koleksi yang ditemukan.
                                      </td></tr>";
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <footer class="mt-4 text-center text-muted small">
            &copy; 2026 E-Library Admin System.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
session_start();
include '../config/koneksi.php';

// Proteksi Halaman
if ($_SESSION['status'] != "login") {
    header("location:../login.php");
    exit();
}

// Fitur Pencarian (Sanitasi input untuk keamanan)
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
// Query tetap mencari di judul, penulis, penerbit, dan ditambahkan pencarian berdasarkan kategori
$query = "SELECT * FROM buku WHERE judul LIKE '%$cari%' OR penulis LIKE '%$cari%' OR penerbit LIKE '%$cari%' OR kategori LIKE '%$cari%' ORDER BY id_buku DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku | Admin E-Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/sidebar.css">
    <style>
        body {
            background-color: #f8fafc;
        }

        .main-container {
            margin-left: 260px;
            padding: 40px;
            transition: 0.3s;
        }

        .table-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .badge-digital {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
            border: 1px solid rgba(25, 135, 84, 0.2);
        }

        .badge-fisik {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
            border: 1px solid rgba(13, 110, 253, 0.2);
        }

        .badge-kategori {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        @media (max-width: 992px) {
            .main-container {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body class="d-flex">

    <div class="sidebar d-none d-lg-block">
        <div class="d-flex align-items-center mb-5">
            <i class="bi bi-layers-half text-accent fs-3 me-2"></i>
            <h4 class="fw-bold mb-0 text-white">E-library</h4>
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

    <div class="main-container flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Daftar Koleksi</h2>
                <p class="text-muted small">Manajemen data buku digital dan fisik perpustakaan.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="buku_tambah.php" class="btn btn-primary px-4 rounded-3 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Koleksi
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 rounded-4">
            <div class="card-body p-3">
                <form action="" method="GET" class="row g-2">
                    <div class="col-md-10">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="cari" class="form-control bg-light border-0"
                                placeholder="Cari Judul, Penulis, Kategori, atau Penerbit..."
                                value="<?= htmlspecialchars($cari); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-dark w-100 rounded-3">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card table-card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4 py-3" width="5%">No</th>
                                <th width="35%">Informasi Buku & Kategori</th>
                                <th width="15%">Tipe</th>
                                <th width="10%">Stok</th>
                                <th width="15%">Penerbit / Tahun</th>
                                <th class="text-center" width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($result) > 0) {
                                while ($d = mysqli_fetch_array($result)) { ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-muted">
                                            <?= $no++; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">
                                                <?= $d['judul']; ?>
                                            </div>
                                            <div class="text-muted small italic mb-1">Oleh:
                                                <?= $d['penulis']; ?>
                                            </div>
                                            <span class="badge badge-kategori"><i class="bi bi-tag-fill me-1"></i>
                                                <?= $d['kategori']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($d['tipe_buku'] == 'digital'): ?>
                                                <span class="badge badge-digital"><i
                                                        class="bi bi-cloud-arrow-down me-1"></i>Digital</span>
                                            <?php else: ?>
                                                <span class="badge badge-fisik"><i class="bi bi-box-seam me-1"></i>Fisik</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($d['tipe_buku'] == 'fisik'): ?>
                                                <span class="fw-bold <?= $d['stok'] < 5 ? 'text-danger' : 'text-dark' ?>">
                                                    <?= $d['stok']; ?> <small>eks</small>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold">
                                                <?= $d['penerbit']; ?>
                                            </div>
                                            <div class="badge bg-light text-dark border fw-normal">
                                                <?= $d['tahun_terbit']; ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group gap-1">
                                                <a href="buku_edit.php?id=<?= $d['id_buku']; ?>"
                                                    class="btn btn-sm btn-outline-warning rounded-2" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <?php if (!empty($d['file_buku'])): ?>
                                                    <a href="../uploads/<?= $d['file_buku']; ?>" target="_blank"
                                                        class="btn btn-sm btn-outline-info rounded-2" title="Lihat PDF">
                                                        <i class="bi bi-file-pdf"></i>
                                                    </a>
                                                <?php endif; ?>

                                                <a href="buku_hapus.php?id=<?= $d['id_buku']; ?>"
                                                    class="btn btn-sm btn-outline-danger rounded-2"
                                                    onclick="return confirm('Hapus buku ini?')" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php }
                            } else {
                                echo "<tr><td colspan='6' class='text-center py-5 text-muted'>
                                        <i class='bi bi-folder-x display-4 d-block mb-3'></i>
                                        Tidak ada koleksi yang ditemukan.
                                      </td></tr>";
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <footer class="mt-4 text-center text-muted small">
            &copy; 2026 E-Library Admin System.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>