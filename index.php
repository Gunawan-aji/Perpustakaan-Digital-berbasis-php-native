<?php
include 'config/koneksi.php';

// Mengambil statistik untuk tampilan dashboard publik
$res_buku = mysqli_query($conn, "SELECT COUNT(*) as total FROM buku");
$data_buku = mysqli_fetch_assoc($res_buku);

$res_user = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$data_user = mysqli_fetch_assoc($res_user);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library Repository UAD</title>

    <link rel="icon" type="image/png" href="img/logo.png">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        :root {
            --primary: #0f172a;
            --accent: #3b82f6;
            --soft-blue: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #334155;
            scroll-behavior: smooth;
        }

        .navbar {
            padding: 15px 0;
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            letter-spacing: -1px;
            font-size: 1.5rem;
            color: var(--primary) !important;
        }

        .logo-img {
            height: 45px;
            width: auto;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover .logo-img {
            transform: rotate(-5deg) scale(1.1);
        }

        .hero-section {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 0;
            overflow: hidden;
            color: #ffffff;


            background-image: url('img/buku.jpeg');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;

            background-color: rgba(0, 0, 0, 0.4);
            background-blend-mode: overlay;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(20px);
            z-index: 1;
        }

        .hero-section .container {
            position: relative;
            z-index: 2;
            color: #0f172a;
        }

        .hero-title {
            color: var(--primary);
        }

        .hero-title span {
            background: linear-gradient(to right, #3b82f6, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .lead.text-muted {
            color: #475569 !important;
        }

        .glass-badge {
            background: rgba(255, 255, 255, 0.6) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        /* Stat Cards */
        .stat-card {
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 32px;
            background: #ffffff;
            padding: 40px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 60px -12px rgba(15, 23, 42, 0.12);
            border-color: var(--accent);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: #eff6ff;
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            margin: 0 auto 25px auto;
            font-size: 1.7rem;
        }

        /* Custom Buttons */
        .btn-modern {
            border-radius: 16px;
            padding: 14px 35px;
            font-weight: 600;
            transition: 0.3s all;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary-modern {
            background-color: var(--accent);
            border: none;
            color: white !important;
        }

        .btn-primary-modern:hover {
            background-color: #1d4ed8;
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }

        .btn-outline-modern {
            border: 2px solid #e2e8f0;
            background: transparent;
            color: var(--primary);
        }

        .btn-outline-modern:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .logo-img {
                height: 35px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <img src="img/logo2.png" alt="Logo" class="logo-img me-2">
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <i class="bi bi-grid-3x3-gap-fill fs-2"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><a class="nav-link px-3 fw-medium" href="#statistik">Statistik</a></li>
                    <li class="nav-item"><a class="nav-link px-3 fw-medium" href="#tentang">Tentang</a></li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0 w-100">
                        <a class="btn btn-modern btn-outline-modern w-100" href="login/login.php">Masuk</a>
                    </li>
                    <li class="nav-item mt-2 mt-lg-0 w-100">
                        <a class="btn btn-modern btn-primary-modern w-100" href="login/register.php">Daftar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container text-center">
            <div
                class="glass-badge d-inline-flex align-items-center rounded-pill px-3 py-1 mb-4 shadow-sm animate__animated animate__fadeInDown">
                <span class="badge bg-primary rounded-pill me-2">Responsi PWD</span>
                <small class="fw-bold text-muted">Akses Repository Digital UAD</small>
            </div>

            <h1 class="hero-title mb-4 animate__animated animate__fadeInUp">
                <b> Eksplorasi Ilmu di <br> <span>Perpustakaan Digital </b> </span>
            </h1>

            <p class="lead text-muted mb-5 mx-auto animate__animated animate__fadeInUp"
                style="max-width: 680px; line-height: 1.8; animation-delay: 0.2s;">
                Kelola koleksi literatur, jurnal ilmiah, dan buku secara terstruktur dengan sistem repositori modern
                berbasis teknologi web dinamis.
            </p>

            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 animate__animated animate__fadeInUp"
                style="animation-delay: 0.4s;">
                <a href="login/login.php" class="btn btn-modern btn-primary-modern shadow-lg px-5">
                    Mulai Jelajah <i class="bi bi-rocket-takeoff ms-2"></i>
                </a>
                <a href="#statistik" class="btn btn-modern btn-outline-modern px-5">
                    Lihat Statistik
                </a>
            </div>
        </div>
    </section>

    <section id="statistik" class="py-5">
        <div class="container py-5">
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="stat-card h-100">
                        <div class="stat-icon"><i class="bi bi-journal-text"></i></div>
                        <div class="display-5 fw-bold text-primary mb-1"><?= number_format($data_buku['total']); ?>
                        </div>
                        <div class="text-muted fw-bold small text-uppercase ls-wide">Total Koleksi</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card h-100">
                        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                        <div class="display-5 fw-bold text-primary mb-1"><?= number_format($data_user['total']); ?>
                        </div>
                        <div class="text-muted fw-bold small text-uppercase ls-wide">Anggota Aktif</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card h-100">
                        <div class="stat-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                        <div class="display-5 fw-bold text-primary mb-1">99.9%</div>
                        <div class="text-muted fw-bold small text-uppercase ls-wide">Efisiensi Sistem</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-800 mb-4 text-primary">Sistem Perpustakaan Modern UAD</h2>
                    <p class="text-muted mb-4">"Menyongsong era digitalisasi pendidikan, E-Library UAD mengintegrasikan
                        teknologi modern untuk menciptakan ekosistem literasi yang inklusif. Dengan dukungan basis data
                        MariaDB yang responsif dan arsitektur PHP yang efisien, kami memastikan pengalaman pencarian
                        referensi bagi dosen dan mahasiswa berjalan dengan performa maksimal demi tercapainya keunggulan
                        akademik di masa depan."</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Akses 24/7 dari
                            manapun</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Keamanan Data
                            Terjamin</li>
                        <li><i class="bi bi-check-circle-fill text-primary me-2"></i> Manajemen File Terstruktur</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="stat-card p-5 bg-white text-center">
                        <i class="bi bi-shield-check display-1 text-primary mb-3"></i>
                        <h4 class="fw-bold">Keamanan Terverifikasi</h4>
                        <p class="text-muted mb-0">Proteksi data user dengan enkripsi password standar industri.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-3">
                        <img src="img/logo2.png" alt="Logo" height="30" class="me-2 opacity-75">
                    </div>
                    <p class="mb-0 text-muted small">© 2026 E-library | Sistem Perpustakaan Hybrid Kampus.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-4 mt-md-0">
                    <div class="d-flex justify-content-center justify-content-md-end gap-3">
                        <a href="#" class="text-muted text-decoration-none small">Syarat & Ketentuan</a>
                        <a href="#" class="text-muted text-decoration-none small">Bantuan</a>
                        <a href="#" class="text-muted text-decoration-none small">Kontak</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>