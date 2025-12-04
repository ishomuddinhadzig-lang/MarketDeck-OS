<?php
session_start();
require_once 'config/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['shop_id'])) {
    $user_id = $_SESSION['user_id'];
    $shop_id = (int)$_POST['shop_id'];
    
    // Insert ke activity_logs
    $sql = "INSERT INTO activity_logs (user_id, shop_id) VALUES ($user_id, $shop_id)";
    
    if (execute($sql)) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to track']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
}
?>