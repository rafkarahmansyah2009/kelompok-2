<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Informasi Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            padding: 40px 20px;
        }

        .register-container {
            width: 100%;
            max-width: 550px;
        }

        .card {
            border: none;
            border-radius: 25px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.25);
            animation: slideUp 0.6s ease;
            backdrop-filter: blur(10px);
        }

        @keyframes slideUp {
            from {
                transform: translateY(40px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .card-body {
            padding: 45px 40px;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo {
            width: 90px;
            height: 90px;
            margin-bottom: 18px;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .logo-container h2 {
            font-weight: 700;
            color: #2d3748;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .logo-container p {
            color: #718096;
            font-size: 14px;
            font-weight: 400;
        }

        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            padding: 11px 16px;
            font-size: 14px;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 13px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            margin-top: 10px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 14px 18px;
            margin-bottom: 25px;
            font-size: 13px;
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .alert-danger {
            background: #fed7d7;
            color: #c53030;
        }

        .alert-success {
            background: #c6f6d5;
            color: #2f855a;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        .login-link p {
            color: #4a5568;
            font-size: 14px;
            margin: 0;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .conditional-fields {
            animation: fadeInUp 0.4s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 576px) {
            body {
                padding: 20px 15px;
            }

            .card-body {
                padding: 35px 28px;
            }

            .logo {
                width: 75px;
                height: 75px;
            }

            .logo-container h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="card">
            <div class="card-body">
                <div class="logo-container">
                    <img src="../assets/img/logo.png" alt="Logo SMKN 5" class="logo" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Ccircle cx=%2250%22 cy=%2250%22 r=%2245%22 fill=%22%23764ba2%22/%3E%3Ctext x=%2250%22 y=%2260%22 font-size=%2240%22 fill=%22white%22 text-anchor=%22middle%22%3ES%3C/text%3E%3C/svg%3E'">
                    <h2>Registrasi Akun</h2>
                    <p>Buat akun baru Anda</p>
                </div>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo htmlspecialchars($_GET['success']); ?>
                    </div>
                <?php endif; ?>

                <form action="register_process.php" method="post">
                    <div class="mb-3">
                        <label for="role" class="form-label">
                            <i class="fas fa-user-tag me-1"></i>Daftar Sebagai
                        </label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="guru">Guru</option>
                            <option value="siswa">Siswa</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label">
                            <i class="fas fa-id-card me-1"></i>Nama Lengkap
                        </label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div id="guru-fields" class="conditional-fields" style="display:none;">
                        <div class="mb-3">
                            <label for="nip" class="form-label">
                                <i class="fas fa-id-badge me-1"></i>NIP
                            </label>
                            <input type="text" class="form-control" id="nip" name="nip" placeholder="Masukkan NIP">
                        </div>
                    </div>

                    <div id="siswa-fields" class="conditional-fields" style="display:none;">
                        <div class="mb-3">
                            <label for="nis" class="form-label">
                                <i class="fas fa-id-badge me-1"></i>NIS
                            </label>
                            <input type="text" class="form-control" id="nis" name="nis" placeholder="Masukkan NIS">
                        </div>
                        <div class="mb-3">
                            <label for="kelas" class="form-label">
                                <i class="fas fa-school me-1"></i>Kelas
                            </label>
                            <input type="text" class="form-control" id="kelas" name="kelas" placeholder="Contoh: XII RPL 1">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">
                            <i class="fas fa-venus-mars me-1"></i>Jenis Kelamin
                        </label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope me-1"></i>Email
                        </label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">
                            <i class="fas fa-user me-1"></i>Username
                        </label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Pilih username" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock me-1"></i>Password
                        </label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter" required>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">
                            <i class="fas fa-lock me-1"></i>Konfirmasi Password
                        </label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Masukkan password kembali" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                        </button>
                    </div>
                </form>

                <div class="login-link">
                    <p>Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const roleSelect = document.getElementById('role');
        const guruFields = document.getElementById('guru-fields');
        const siswaFields = document.getElementById('siswa-fields');
        const nipInput = document.getElementById('nip');
        const nisInput = document.getElementById('nis');
        const kelasInput = document.getElementById('kelas');

        roleSelect.addEventListener('change', function() {
            if (this.value === 'guru') {
                guruFields.style.display = 'block';
                siswaFields.style.display = 'none';
                nipInput.required = true;
                nisInput.required = false;
                kelasInput.required = false;
            } else if (this.value === 'siswa') {
                guruFields.style.display = 'none';
                siswaFields.style.display = 'block';
                nipInput.required = false;
                nisInput.required = true;
                kelasInput.required = true;
            } else {
                guruFields.style.display = 'none';
                siswaFields.style.display = 'none';
                nipInput.required = false;
                nisInput.required = false;
                kelasInput.required = false;
            }
        });
    </script>
</body>

</html>