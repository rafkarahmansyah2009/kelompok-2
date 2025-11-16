<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Jangan escape password sebelum compare

    // Prepared statement untuk keamanan
    $query = "SELECT * FROM users WHERE username = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Bandingkan password (plaintext - untuk production gunakan password_verify)
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // REDIRECT KE INDEX.PHP (dashboard ada di root folder)
            header('Location: ../index.php');
            exit();
        } else {
            header('Location: login.php?error=Password salah');
            exit();
        }
    } else {
        header('Location: login.php?error=Username tidak ditemukan');
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}

