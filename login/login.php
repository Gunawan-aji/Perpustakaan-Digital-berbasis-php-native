<?php
session_start();
// Inisialisasi Captcha Matematika Sederhana
if (!isset($_POST['login'])) {
    $_SESSION['captcha_a'] = rand(1, 10);
    $_SESSION['captcha_b'] = rand(1, 10);
    $_SESSION['captcha_ans'] = $_SESSION['captcha_a'] + $_SESSION['captcha_b'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | E-REPOS</title>
    <link rel="icon" type="image/png" href="img/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .login-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: none;
        }

        .btn-primary {
            border-radius: 12px;
            background-color: #3b82f6;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3);
        }

        /* Styling Ikon Mata & Captcha Prefix */
        .input-group-text {
            background-color: #f8fafc;
            border-radius: 0 12px 12px 0;
            cursor: pointer;
            border: 1px solid #e2e8f0;
            border-left: none;
        }

        .password-input {
            border-right: none;
        }

        .captcha-label {
            background-color: #eff6ff;
            border: 1px solid #e2e8f0;
            border-right: none;
            border-radius: 12px 0 0 12px;
            font-weight: 700;
            color: #3b82f6;
            min-width: 80px;
            justify-content: center;
        }
    </style>
</head>

<body class="d-flex align-items-center vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <img src="../img/logo.png" alt="Logo" height="55" class="mb-2">
                    <h4 class="fw-bold text-dark">Login Ke Sistem</h4>
                </div>

                <div class="card login-card">
                    <div class="card-body p-4 p-lg-5">

                        <?php if (isset($_GET['pesan'])): ?>
                            <div
                                class="alert <?php echo ($_GET['pesan'] == 'gagal' || $_GET['pesan'] == 'captcha_salah') ? 'alert-danger' : 'alert-info'; ?> text-center small py-2 rounded-3 mb-4">
                                <?php
                                if ($_GET['pesan'] == 'gagal')
                                    echo "Username atau Password salah!";
                                else if ($_GET['pesan'] == 'captcha_salah')
                                    echo "Verifikasi Captcha gagal!";
                                else if ($_GET['pesan'] == 'logout')
                                    echo "Anda telah berhasil keluar.";
                                else if ($_GET['pesan'] == 'belum_login')
                                    echo "Silakan login terlebih dahulu.";
                                ?>
                            </div>
                        <?php endif; ?>

                        <form action="cek_login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Username</label>
                                <input type="text" name="username" class="form-control shadow-none"
                                    placeholder="Masukkan username" required autocomplete="off">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password"
                                        class="form-control password-input shadow-none" placeholder="Masukkan password"
                                        required>
                                    <span class="input-group-text text-muted" id="togglePassword">
                                        <i class="bi bi-eye" id="eyeIcon"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">Verifikasi Keamanan</label>
                                <div class="input-group">
                                    <span class="input-group-text captcha-label">
                                        <?php echo $_SESSION['captcha_a'] . " + " . $_SESSION['captcha_b']; ?>
                                    </span>
                                    <input type="number" name="captcha_input" class="form-control shadow-none"
                                        placeholder="Hasil?" required>
                                </div>
                                <div class="form-text text-center" style="font-size: 0.75rem;">Selesaikan hitungan di
                                    atas.</div>
                            </div>

                            <button type="submit" name="login" class="btn btn-primary w-100 py-3 mb-3">
                                Masuk Ke Dashboard <i class="bi bi-box-arrow-in-right ms-2"></i>
                            </button>
                        </form>

                        <div class="text-center">
                            <span class="text-muted small">Belum punya akun?</span>
                            <a href="register.php" class="text-primary small fw-bold text-decoration-none">Daftar
                                Sekarang</a>
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="text-center">
                            <a href="../index.php" class="text-decoration-none small text-muted">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fitur Show/Hide Password
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            eyeIcon.classList.toggle('bi-eye');
            eyeIcon.classList.toggle('bi-eye-slash');
        });
    </script>
</body>

</html>