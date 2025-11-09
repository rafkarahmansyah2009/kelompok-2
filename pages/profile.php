<?php
session_start();
require_once '../config/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user utama
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Ambil detail tambahan berdasarkan role
if ($user['role'] == 'guru') {
    $detail_query = "SELECT * FROM guru WHERE user_id = $user_id";
    $detail_result = mysqli_query($conn, $detail_query);
    $detail = mysqli_fetch_assoc($detail_result);
} elseif ($user['role'] == 'siswa') {
    $detail_query = "SELECT * FROM siswa WHERE user_id = $user_id";
    $detail_result = mysqli_query($conn, $detail_query);
    $detail = mysqli_fetch_assoc($detail_result);
} else {
    $detail = ['nama' => 'Administrator', 'email' => '-', 'nip' => '-', 'nis' => '-', 'kelas' => '-'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - SISFO Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: url('../assets/img/bg-profil.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            border: none;
            border-radius: 20px;
            backdrop-filter: blur(15px);
            background: rgba(255, 255, 255, 0.85);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.4s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            color: white;
            padding: 25px;
        }

        .card-header i {
            font-size: 3rem;
        }

        .table th {
            width: 35%;
            color: #182848;
        }

        .table td {
            color: #555;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
            border: none;
            border-radius: 10px;
            color: #fff;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            opacity: 0.85;
        }

        .badge {
            background-color: #fff;
            color: #182848;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="card shadow-lg mx-auto" style="max-width: 700px;">
            <div class="card-header text-center">
                <i class="fas fa-user-circle mb-2"></i>
                <h4 class="fw-bold">Profil Saya</h4>
                <span class="badge text-capitalize">
                    <?php echo htmlspecialchars($user['role']); ?>
                </span>
            </div>
            <div class="card-body p-4">
                <table class="table table-borderless">
                    <tr>
                        <th>Nama Lengkap</th>
                        <td><?php echo htmlspecialchars($detail['nama'] ?? '-'); ?></td>
                    </tr>

                    <?php if ($user['role'] == 'guru'): ?>
                        <tr>
                            <th>NIP</th>
                            <td><?php echo htmlspecialchars($detail['nip'] ?? '-'); ?></td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($user['role'] == 'siswa'): ?>
                        <tr>
                            <th>NIS</th>
                            <td><?php echo htmlspecialchars($detail['NIS'] ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td><?php echo htmlspecialchars($detail['kelas'] ?? '-'); ?></td>
                        </tr>
                    <?php endif; ?>

                    <tr>
                        <th>Email</th>
                        <td><?php echo htmlspecialchars($detail['email'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>
                            <?php
                            if ($user['jenis_kelamin'] == 'L') echo 'Laki-laki';
                            elseif ($user['jenis_kelamin'] == 'P') echo 'Perempuan';
                            else echo '-';
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Username</th>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                    </tr>
                </table>
            </div>
            <div class="card-footer text-center bg-transparent border-0">
                <a href="../index.php" class="btn btn-secondary px-4 py-2">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

</body>

</html>