<?php
session_start();
require_once 'config/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi input
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $_SESSION['error'] = 'Semua field harus diisi!';
        header('Location: profile.php');
        exit;
    }
    
    if (strlen($new_password) < 6) {
        $_SESSION['error'] = 'Password baru minimal 6 karakter!';
        header('Location: profile.php');
        exit;
    }
    
    if ($new_password !== $confirm_password) {
        $_SESSION['error'] = 'Password baru dan konfirmasi tidak cocok!';
        header('Location: profile.php');
        exit;
    }
    
    // Cek password lama
    $user = queryOne("SELECT password FROM users WHERE id = $user_id");
    
    if (!password_verify($current_password, $user['password'])) {
        $_SESSION['error'] = 'Password lama salah!';
        header('Location: profile.php');
        exit;
    }
    
    // Hash password baru
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    // Update database
    $sql = "UPDATE users SET password = '$hashed_password' WHERE id = $user_id";
    
    if (execute($sql)) {
        $_SESSION['success'] = 'Password berhasil diubah!';
    } else {
        $_SESSION['error'] = 'Gagal mengubah password!';
    }
    
    header('Location: profile.php');
    exit;
} else {
    header('Location: profile.php');
    exit;
}
?>