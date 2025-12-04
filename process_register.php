<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = escape($_POST['email']);
    $username = escape($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi input
    if (empty($email) || empty($username) || empty($password)) {
        $_SESSION['error'] = 'Email, username, dan password harus diisi!';
        header('Location: index.php');
        exit;
    }
    
    // Validasi email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Format email tidak valid!';
        header('Location: index.php');
        exit;
    }
    
    if (strlen($username) < 4) {
        $_SESSION['error'] = 'Username minimal 4 karakter!';
        header('Location: index.php');
        exit;
    }
    
    if (strlen($password) < 6) {
        $_SESSION['error'] = 'Password minimal 6 karakter!';
        header('Location: index.php');
        exit;
    }
    
    if ($password !== $confirm_password) {
        $_SESSION['error'] = 'Password dan konfirmasi password tidak cocok!';
        header('Location: index.php');
        exit;
    }
    
    // Cek email sudah ada atau belum
    $sql = "SELECT id FROM users WHERE email = '$email'";
    $existing_email = queryOne($sql);
    
    if ($existing_email) {
        $_SESSION['error'] = 'Email sudah digunakan!';
        header('Location: index.php');
        exit;
    }
    
    // Cek username sudah ada atau belum
    $sql = "SELECT id FROM users WHERE username = '$username'";
    $existing_username = queryOne($sql);
    
    if ($existing_username) {
        $_SESSION['error'] = 'Username sudah digunakan!';
        header('Location: index.php');
        exit;
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert ke database - use default avatar
    $avatar = 'default.png';
    $sql = "INSERT INTO users (email, username, password, avatar) VALUES ('$email', '$username', '$hashed_password', '$avatar')";
    
    if (execute($sql)) {
        $_SESSION['success'] = 'Registrasi berhasil! Silakan login.';
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['error'] = 'Registrasi gagal! Silakan coba lagi.';
        header('Location: index.php');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>