<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

// Cek login
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if (isset($_GET['id'])) {
    $shop_id = (int)$_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Ambil data shop, pastikan milik user yang login
    $sql = "SELECT * FROM shops WHERE id = $shop_id AND user_id = $user_id";
    $shop = queryOne($sql);
    
    if ($shop) {
        echo json_encode([
            'success' => true,
            'data' => $shop
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Shop not found']);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>