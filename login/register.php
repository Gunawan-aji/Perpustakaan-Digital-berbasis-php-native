<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            display: flex;
            align-items: center;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }

        .register-card {
            border: none;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card register-card bg-white">
                    <h3 class="fw-bold mb-4">Daftar Akun Baru</h3>
                    <form action="proses_register.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control py-2" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Username</label>
                            <input type="text" name="username" class="form-control py-2" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control py-2" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 mt-3">Buat Akun
                            Sekarang</button>
                    </form>
                    <div class="text-center mt-4">
                        <span class="text-muted small">Sudah punya akun?</span> <a href="login.php"
                            class="text-primary small fw-bold text-decoration-none">Masuk</a>
                    </div>

                    <hr class="my-4 opacity-25">

                    <div class="text-center mt-4">
                        <a href="../index.php" class="text-decoration-none small text-muted"><i
                                class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>