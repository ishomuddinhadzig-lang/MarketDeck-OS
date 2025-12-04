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
    $name = escape($_POST['name']);
    $url_link = escape($_POST['url_link']);
    
    // Validasi input
    if (empty($name) || empty($url_link)) {
        $_SESSION['error'] = 'Nama dan URL toko harus diisi!';
        header('Location: desktop.php');
        exit;
    }
    
    // Validasi URL
    if (!filter_var($url_link, FILTER_VALIDATE_URL)) {
        $_SESSION['error'] = 'URL tidak valid!';
        header('Location: desktop.php');
        exit;
    }
    
    // Handle upload icon
    $icon_image = 'default-shop.png';
    if (isset($_FILES['icon']) && $_FILES['icon']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['icon']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $filesize = $_FILES['icon']['size'];
        
        // Validasi tipe file
        if (!in_array($filetype, $allowed)) {
            $_SESSION['error'] = 'Hanya file JPG, PNG, dan GIF yang diperbolehkan!';
            header('Location: desktop.php');
            exit;
        }
        
        // Validasi ukuran file (max 2MB)
        if ($filesize > 2097152) {
            $_SESSION['error'] = 'Ukuran file maksimal 2MB!';
            header('Location: desktop.php');
            exit;
        }
        
        // Upload file
        $icon_image = 'shop_' . time() . '_' . uniqid() . '.' . $filetype;
        $upload_path = 'assets/img/shops/' . $icon_image;
        
        // Buat folder jika belum ada
        if (!is_dir('assets/img/shops')) {
            mkdir('assets/img/shops', 0777, true);
        }
        
        if (!move_uploaded_file($_FILES['icon']['tmp_name'], $upload_path)) {
            $_SESSION['error'] = 'Gagal upload icon!';
            header('Location: desktop.php');
            exit;
        }
    }
    
    // Insert ke database dengan status pending
    $sql = "INSERT INTO shops (user_id, name, url_link, icon_image, status) 
            VALUES ($user_id, '$name', '$url_link', '$icon_image', 'pending')";
    
    if (execute($sql)) {
        $_SESSION['success'] = 'Toko berhasil ditambahkan! Menunggu approval dari admin.';
        header('Location: desktop.php');
        exit;
    } else {
        $_SESSION['error'] = 'Gagal menambahkan toko! Silakan coba lagi.';
        header('Location: desktop.php');
        exit;
    }
} else {
    header('Location: desktop.php');
    exit;
}
?>