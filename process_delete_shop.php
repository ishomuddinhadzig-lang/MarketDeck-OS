<?php
session_start();
require_once 'config/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if (isset($_GET['id'])) {
    $user_id = $_SESSION['user_id'];
    $shop_id = (int)$_GET['id'];
    
    // Validasi kepemilikan
    $shop = queryOne("SELECT * FROM shops WHERE id = $shop_id AND user_id = $user_id");
    
    if (!$shop) {
        $_SESSION['error'] = 'Toko tidak ditemukan atau bukan milik Anda!';
        header('Location: my_shops.php');
        exit;
    }
    
    // Hapus dari database
    $sql = "DELETE FROM shops WHERE id = $shop_id AND user_id = $user_id";
    
    if (execute($sql)) {
        // Hapus file icon jika bukan default
        if ($shop['icon_image'] != 'default-shop.png') {
            $icon_path = 'assets/img/shops/' . $shop['icon_image'];
            if (file_exists($icon_path)) {
                unlink($icon_path);
            }
        }
        
        $_SESSION['success'] = 'Toko berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus toko!';
    }
} else {
    $_SESSION['error'] = 'Invalid request!';
}

header('Location: my_shops.php');
exit;
?>