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
    
    // Get current user data
    $user = queryOne("SELECT avatar FROM users WHERE id = $user_id");
    
    // Handle upload avatar
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['avatar']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $filesize = $_FILES['avatar']['size'];
        
        // Validasi tipe file
        if (!in_array($filetype, $allowed)) {
            $_SESSION['error'] = 'Hanya file JPG, PNG, dan GIF yang diperbolehkan!';
            header('Location: profile.php');
            exit;
        }
        
        // Validasi ukuran file (max 2MB)
        if ($filesize > 2097152) {
            $_SESSION['error'] = 'Ukuran file maksimal 2MB!';
            header('Location: profile.php');
            exit;
        }
        
        // Upload file
        $avatar = 'avatar_' . time() . '_' . uniqid() . '.' . $filetype;
        $upload_path = 'assets/img/avatars/' . $avatar;
        
        // Buat folder jika belum ada
        if (!is_dir('assets/img/avatars')) {
            mkdir('assets/img/avatars', 0777, true);
        }
        
        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
            // Hapus avatar lama jika bukan default
            if ($user['avatar'] != 'default.png') {
                $old_avatar = 'assets/img/avatars/' . $user['avatar'];
                if (file_exists($old_avatar)) {
                    unlink($old_avatar);
                }
            }
            
            // Update database
            $sql = "UPDATE users SET avatar = '$avatar' WHERE id = $user_id";
            
            if (execute($sql)) {
                $_SESSION['avatar'] = $avatar; // Update session
                $_SESSION['success'] = 'Avatar berhasil diupdate!';
            } else {
                $_SESSION['error'] = 'Gagal mengupdate avatar!';
            }
        } else {
            $_SESSION['error'] = 'Gagal upload avatar!';
        }
    } else {
        $_SESSION['error'] = 'Tidak ada file yang diupload!';
    }
    
    header('Location: profile.php');
    exit;
} else {
    header('Location: profile.php');
    exit;
}
?>