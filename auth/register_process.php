<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // tanpa enkripsi

    // Validasi password
    if ($_POST['password'] !== $_POST['confirm_password']) {
        header('Location: register.php?error=Password dan konfirmasi password tidak cocok');
        exit();
    }

    // Cek apakah username sudah digunakan
    $check_query = "SELECT * FROM users WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_query);
    if (mysqli_num_rows($check_result) > 0) {
        header('Location: register.php?error=Username sudah digunakan');
        exit();
    }

    // Mulai transaksi database
    mysqli_begin_transaction($conn);
    try {
        // Insert ke tabel users
        $insert_user = "INSERT INTO users (username, password, role, jenis_kelamin) 
                        VALUES ('$username', '$password', '$role', '$jenis_kelamin')";
        mysqli_query($conn, $insert_user);
        $user_id = mysqli_insert_id($conn);

        // Insert ke tabel guru / siswa
        if ($role === 'guru') {
            $nip = mysqli_real_escape_string($conn, $_POST['nip']);
            $insert_guru = "INSERT INTO guru (user_id, nama, nip, email)
                            VALUES ($user_id, '$nama', '$nip', '$email')";
            mysqli_query($conn, $insert_guru);
        } elseif ($role === 'siswa') {
            $nis = mysqli_real_escape_string($conn, $_POST['nis']);
            $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
            $insert_siswa = "INSERT INTO siswa (user_id, nama, NIS, kelas, email)
                             VALUES ($user_id, '$nama', '$nis', '$kelas', '$email')";
            mysqli_query($conn, $insert_siswa);
        }

        mysqli_commit($conn);
        header('Location: login.php?success=Akun berhasil dibuat, silakan login.');
        exit();
    } catch (Exception $e) {
        mysqli_rollback($conn);
        header('Location: register.php?error=Terjadi kesalahan. Silakan coba lagi.');
        exit();
    }
} else {
    header('Location: register.php');
    exit();
}
