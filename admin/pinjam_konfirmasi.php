<?php
session_start();
include '../config/koneksi.php';

// Proteksi Halaman Admin
if ($_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("location:../login/login.php");
    exit();
}

// LOGIKA PROSES SETUJU / TOLAK / KEMBALI
if (isset($_GET['id']) && isset($_GET['aksi'])) {
    $id_p = mysqli_real_escape_string($conn, $_GET['id']);
    $aksi = $_GET['aksi'];

    // Ambil ID Buku untuk transaksi ini
    $cek = mysqli_query($conn, "SELECT id_buku FROM peminjaman WHERE id_pinjam = '$id_p'");
    $p = mysqli_fetch_array($cek);
    $id_b = $p['id_buku'];

    if ($aksi == 'setuju') {
        // Status disetujui & Kurangi Stok
        mysqli_query($conn, "UPDATE peminjaman SET status = 'disetujui' WHERE id_pinjam = '$id_p'");
        mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_b'");
        header("location: pinjam_konfirmasi.php?pesan=disetujui");
    } elseif ($aksi == 'tolak') {
        mysqli_query($conn, "UPDATE peminjaman SET status = 'ditolak' WHERE id_pinjam = '$id_p'");
        header("location: pinjam_konfirmasi.php?pesan=ditolak");
    } elseif ($aksi == 'kembali') {
        // AKSI BARU: Status dikembalikan & Tambah Stok Kembali
        mysqli_query($conn, "UPDATE peminjaman SET status = 'dikembalikan' WHERE id_pinjam = '$id_p'");
        mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_b'");
        header("location: pinjam_konfirmasi.php?pesan=dikembalikan");
    }
}

// Ambil semua data peminjaman
$query = "SELECT peminjaman.*, buku.judul FROM peminjaman 
          JOIN buku ON peminjaman.id_buku = buku.id_buku 
          ORDER BY FIELD(status, 'pending', 'disetujui', 'dikembalikan', 'ditolak') ASC, id_pinjam DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Peminjaman | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/sidebar.css">
    <style>
        .main-container {
            margin-left: 260px;
            padding: 40px;
        }

        .table-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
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
            <a href="dashboard.php" class="nav-link"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="../modules/buku_tampil.php" class="nav-link"><i class="bi bi-book"></i> Kelola Koleksi</a>
            <a href="pinjam_konfirmasi.php" class="nav-link active"><i class="bi bi-check-circle-fill"></i> Konfirmasi
                Pinjam</a>
            <a href="../modules/buku_cetak.php" target="_blank" class="nav-link"><i class="bi bi-printer"></i> Laporan
                Cetak</a>
            <a href="../modules/buku_export.php" class="nav-link"><i class="bi bi-file-earmark-spreadsheet"></i> Export
                Excel</a>
            <div class="mt-5 pt-5 border-top border-secondary">
                <a href="../login/logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-left"></i>
                    Keluar</a>
            </div>
        </nav>
    </div>

    <div class="main-container flex-grow-1">
        <h2 class="fw-bold text-dark mb-4">Manajemen Peminjaman</h2>

        <div class="card table-card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">Mahasiswa</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($d = mysqli_fetch_array($result)) { ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?= $d['nama_mhs']; ?></div>
                                    <div class="small text-muted"><?= $d['nim']; ?></div>
                                </td>
                                <td><?= $d['judul']; ?></td>
                                <td><?= $d['tgl_pinjam']; ?></td>
                                <td>
                                    <?php if ($d['status'] == 'pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php elseif ($d['status'] == 'disetujui'): ?>
                                        <span class="badge bg-info">Dipinjam</span>
                                    <?php elseif ($d['status'] == 'dikembalikan'): ?>
                                        <span class="badge bg-success">Sudah Kembali</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($d['status'] == 'pending'): ?>
                                        <a href="?id=<?= $d['id_pinjam']; ?>&aksi=setuju"
                                            class="btn btn-sm btn-success rounded-pill px-3"
                                            onclick="return confirm('Setujui?')">Setuju</a>
                                        <a href="?id=<?= $d['id_pinjam']; ?>&aksi=tolak"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3">Tolak</a>

                                    <?php elseif ($d['status'] == 'disetujui'): ?>
                                        <a href="?id=<?= $d['id_pinjam']; ?>&aksi=kembali"
                                            class="btn btn-sm btn-primary rounded-pill px-3"
                                            onclick="return confirm('Konfirmasi pengembalian buku? Stok akan bertambah.')">
                                            <i class="bi bi-arrow-return-left me-1"></i> Kembalikan
                                        </a>

                                    <?php else: ?>
                                        <i class="bi bi-check-all text-success"></i> <span
                                            class="text-muted small">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
<?php
session_start();
include '../config/koneksi.php';

// Proteksi Halaman Admin
if ($_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("location:../login/login.php");
    exit();
}

// LOGIKA PROSES SETUJU / TOLAK / KEMBALI
if (isset($_GET['id']) && isset($_GET['aksi'])) {
    $id_p = mysqli_real_escape_string($conn, $_GET['id']);
    $aksi = $_GET['aksi'];

    // Ambil ID Buku untuk transaksi ini
    $cek = mysqli_query($conn, "SELECT id_buku FROM peminjaman WHERE id_pinjam = '$id_p'");
    $p = mysqli_fetch_array($cek);
    $id_b = $p['id_buku'];

    if ($aksi == 'setuju') {
        // Status disetujui & Kurangi Stok
        mysqli_query($conn, "UPDATE peminjaman SET status = 'disetujui' WHERE id_pinjam = '$id_p'");
        mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_b'");
        header("location: pinjam_konfirmasi.php?pesan=disetujui");
    } elseif ($aksi == 'tolak') {
        mysqli_query($conn, "UPDATE peminjaman SET status = 'ditolak' WHERE id_pinjam = '$id_p'");
        header("location: pinjam_konfirmasi.php?pesan=ditolak");
    } elseif ($aksi == 'kembali') {
        // AKSI BARU: Status dikembalikan & Tambah Stok Kembali
        mysqli_query($conn, "UPDATE peminjaman SET status = 'dikembalikan' WHERE id_pinjam = '$id_p'");
        mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_b'");
        header("location: pinjam_konfirmasi.php?pesan=dikembalikan");
    }
}

// Ambil semua data peminjaman
$query = "SELECT peminjaman.*, buku.judul FROM peminjaman 
          JOIN buku ON peminjaman.id_buku = buku.id_buku 
          ORDER BY FIELD(status, 'pending', 'disetujui', 'dikembalikan', 'ditolak') ASC, id_pinjam DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Peminjaman | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/sidebar.css">
    <style>
        .main-container {
            margin-left: 260px;
            padding: 40px;
        }

        .table-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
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
            <a href="dashboard.php" class="nav-link"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="../modules/buku_tampil.php" class="nav-link"><i class="bi bi-book"></i> Kelola Koleksi</a>
            <a href="pinjam_konfirmasi.php" class="nav-link active"><i class="bi bi-check-circle-fill"></i> Konfirmasi
                Pinjam</a>
            <a href="../modules/buku_cetak.php" target="_blank" class="nav-link"><i class="bi bi-printer"></i> Laporan
                Cetak</a>
            <a href="../modules/buku_export.php" class="nav-link"><i class="bi bi-file-earmark-spreadsheet"></i> Export
                Excel</a>
            <div class="mt-5 pt-5 border-top border-secondary">
                <a href="../login/logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-left"></i>
                    Keluar</a>
            </div>
        </nav>
    </div>

    <div class="main-container flex-grow-1">
        <h2 class="fw-bold text-dark mb-4">Manajemen Peminjaman</h2>

        <div class="card table-card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">Mahasiswa</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($d = mysqli_fetch_array($result)) { ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">
                                        <?= $d['nama_mhs']; ?>
                                    </div>
                                    <div class="small text-muted">
                                        <?= $d['nim']; ?>
                                    </div>
                                </td>
                                <td>
                                    <?= $d['judul']; ?>
                                </td>
                                <td>
                                    <?= $d['tgl_pinjam']; ?>
                                </td>
                                <td>
                                    <?php if ($d['status'] == 'pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php elseif ($d['status'] == 'disetujui'): ?>
                                        <span class="badge bg-info">Dipinjam</span>
                                    <?php elseif ($d['status'] == 'dikembalikan'): ?>
                                        <span class="badge bg-success">Sudah Kembali</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($d['status'] == 'pending'): ?>
                                        <a href="?id=<?= $d['id_pinjam']; ?>&aksi=setuju"
                                            class="btn btn-sm btn-success rounded-pill px-3"
                                            onclick="return confirm('Setujui?')">Setuju</a>
                                        <a href="?id=<?= $d['id_pinjam']; ?>&aksi=tolak"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3">Tolak</a>

                                    <?php elseif ($d['status'] == 'disetujui'): ?>
                                        <a href="?id=<?= $d['id_pinjam']; ?>&aksi=kembali"
                                            class="btn btn-sm btn-primary rounded-pill px-3"
                                            onclick="return confirm('Konfirmasi pengembalian buku? Stok akan bertambah.')">
                                            <i class="bi bi-arrow-return-left me-1"></i> Kembalikan
                                        </a>

                                    <?php else: ?>
                                        <i class="bi bi-check-all text-success"></i> <span
                                            class="text-muted small">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>