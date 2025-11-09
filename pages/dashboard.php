<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

require_once '../config/database.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Ambil data sesuai role
if ($role == 'guru') {
    $query = "SELECT g.nama, g.nip, g.email, u.username, u.role, u.jenis_kelamin 
              FROM guru g
              JOIN users u ON g.user_id = u.id
              WHERE u.id = $user_id";
} else {
    $query = "SELECT s.nama, s.NIS, s.email, u.username, u.role, u.jenis_kelamin 
              FROM siswa s
              JOIN users u ON s.user_id = u.id
              WHERE u.id = $user_id";
}

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

require_once '../includes/header.php';
?>

<link rel="stylesheet" href="../assets/css/dashboard.css">

<div class="dashboard-container">
    <div class="dashboard-header">
        <h2>Dashboard <?= ucfirst($role) ?></h2>
        <p>Selamat datang, <?= htmlspecialchars($data['nama']) ?> — ini area kerja Anda.</p>
    </div>

    <div class="dashboard-content">
        <div class="info-card glass">
            <h3>Informasi Akun</h3>
            <div class="info-grid">
                <div>
                    <small>Username</small>
                    <div class="muted"><?= htmlspecialchars($data['username']) ?></div>
                </div>
                <div>
                    <small>Role</small>
                    <div class="muted"><?= ucfirst($data['role']) ?></div>
                </div>
                <div>
                    <small>Nama Lengkap</small>
                    <div class="muted"><?= htmlspecialchars($data['nama']) ?></div>
                </div>
                <div>
                    <small><?= $role == 'guru' ? 'NIP' : 'NIS' ?></small>
                    <div class="muted"><?= htmlspecialchars($role == 'guru' ? $data['nip'] : $data['NIS']) ?></div>
                </div>
                <div>
                    <small>Email</small>
                    <div class="muted"><?= htmlspecialchars($data['email']) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>