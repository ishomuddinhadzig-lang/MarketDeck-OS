<?php
session_start();
require_once '../config/database.php';

// Cek login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $shop_id = (int)$_GET['id'];
    
    if ($action == 'approve') {
        // Update status menjadi approved
        $sql = "UPDATE shops SET status = 'approved' WHERE id = $shop_id";
        
        if (execute($sql)) {
            $_SESSION['success'] = 'Toko berhasil di-approve!';
        } else {
            $_SESSION['error'] = 'Gagal approve toko!';
        }
    } elseif ($action == 'reject') {
        // Hapus toko
        // Ambil data icon untuk dihapus
        $shop = queryOne("SELECT icon_image FROM shops WHERE id = $shop_id");
        
        $sql = "DELETE FROM shops WHERE id = $shop_id";
        
        if (execute($sql)) {
            // Hapus file icon jika bukan default
            if ($shop && $shop['icon_image'] != 'default-shop.png') {
                $icon_path = '../assets/img/shops/' . $shop['icon_image'];
                if (file_exists($icon_path)) {
                    unlink($icon_path);
                }
            }
            
            $_SESSION['success'] = 'Toko berhasil di-reject dan dihapus!';
        } else {
            $_SESSION['error'] = 'Gagal reject toko!';
        }
    }
}

header('Location: dashboard.php');
exit;
?>