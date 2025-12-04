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
    $shop_id = (int)$_POST['shop_id'];
    $name = escape($_POST['name']);
    $url_link = escape($_POST['url_link']);
    
    // Validasi kepemilikan
    $shop = queryOne("SELECT * FROM shops WHERE id = $shop_id AND user_id = $user_id");
    
    if (!$shop) {
        $_SESSION['error'] = 'Toko tidak ditemukan atau bukan milik Anda!';
        header('Location: my_shops.php');
        exit;
    }
    
    // Validasi input
    if (empty($name) || empty($url_link)) {
        $_SESSION['error'] = 'Nama dan URL toko harus diisi!';
        header('Location: my_shops.php');
        exit;
    }
    
    // Validasi URL
    if (!filter_var($url_link, FILTER_VALIDATE_URL)) {
        $_SESSION['error'] = 'URL tidak valid!';
        header('Location: my_shops.php');
        exit;
    }
    
    $icon_image = $shop['icon_image']; // Keep old icon by default
    
    // Handle upload icon baru
    if (isset($_FILES['icon']) && $_FILES['icon']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['icon']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $filesize = $_FILES['icon']['size'];
        
        // Validasi tipe file
        if (!in_array($filetype, $allowed)) {
            $_SESSION['error'] = 'Hanya file JPG, PNG, dan GIF yang diperbolehkan!';
            header('Location: my_shops.php');
            exit;
        }
        
        // Validasi ukuran file (max 2MB)
        if ($filesize > 2097152) {
            $_SESSION['error'] = 'Ukuran file maksimal 2MB!';
            header('Location: my_shops.php');
            exit;
        }
        
        // Upload file baru
        $icon_image = 'shop_' . time() . '_' . uniqid() . '.' . $filetype;
        $upload_path = 'assets/img/shops/' . $icon_image;
        
        if (move_uploaded_file($_FILES['icon']['tmp_name'], $upload_path)) {
            // Hapus icon lama jika bukan default
            if ($shop['icon_image'] != 'default-shop.png') {
                $old_icon = 'assets/img/shops/' . $shop['icon_image'];
                if (file_exists($old_icon)) {
                    unlink($old_icon);
                }
            }
        } else {
            $_SESSION['error'] = 'Gagal upload icon!';
            header('Location: my_shops.php');
            exit;
        }
    }
    
    // Update database (status kembali pending karena ada perubahan)
    $sql = "UPDATE shops SET 
            name = '$name', 
            url_link = '$url_link', 
            icon_image = '$icon_image',
            status = 'pending'
            WHERE id = $shop_id AND user_id = $user_id";
    
    if (execute($sql)) {
        $_SESSION['success'] = 'Toko berhasil diupdate! Menunggu approval ulang dari admin.';
        header('Location: my_shops.php');
        exit;
    } else {
        $_SESSION['error'] = 'Gagal mengupdate toko!';
        header('Location: my_shops.php');
        exit;
    }
} else {
    header('Location: my_shops.php');
    exit;
}
?>