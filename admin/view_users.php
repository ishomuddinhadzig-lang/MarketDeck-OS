<?php
session_start();
require_once '../config/database.php';

// Cek login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

// Ambil semua users dengan statistik
$users = query("SELECT u.*, 
                COUNT(DISTINCT s.id) as total_shops,
                COUNT(DISTINCT a.id) as total_clicks
                FROM users u
                LEFT JOIN shops s ON u.id = s.user_id
                LEFT JOIN activity_logs a ON u.id = a.user_id
                GROUP BY u.id
                ORDER BY u.created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0a0e27 0%, #1a1a2e 100%);
            min-height: 100vh;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: rgba(26, 26, 46, 0.95) !important;
            border-bottom: 1px solid rgba(0, 255, 255, 0.3);
        }
        
        .navbar-brand {
            color: #00ffff !important;
            font-weight: bold;
        }
        
        .container-fluid {
            padding: 30px;
        }
        
        .card {
            background: rgba(26, 26, 46, 0.9);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
        }
        
        .card-header {
            background: rgba(0, 255, 255, 0.1);
            border-bottom: 1px solid rgba(0, 255, 255, 0.3);
            color: #00ffff;
            font-weight: bold;
            border-radius: 15px 15px 0 0 !important;
        }
        
        .table {
            color: #fff;
        }
        
        .table thead {
            background: rgba(0, 255, 255, 0.1);
            color: #00ffff;
        }
        
        .table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .table tbody tr:hover {
            background: rgba(0, 255, 255, 0.05);
        }
        
        .avatar-preview {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .badge {
            padding: 8px 12px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">⚡ MarketDeck Admin</a>
            <div class="ms-auto">
                <a href="dashboard.php" class="btn btn-outline-info btn-sm me-2">← Dashboard</a>
                <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                👥 All Users (<?= count($users) ?> Total)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Avatar</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Total Shops</th>
                                <th>Total Clicks</th>
                                <th>Registered</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= $user['id'] ?></td>
                                    <td>
                                        <img src="../assets/img/avatars/<?= $user['avatar'] ?>" 
                                             class="avatar-preview"
                                             onerror="this.src='../assets/img/avatars/default.png'">
                                    </td>
                                    <td><?= $user['username'] ?></td>
                                    <td>
                                        <?php if ($user['role'] == 'admin'): ?>
                                            <span class="badge bg-danger">👑 Admin</span>
                                        <?php else: ?>
                                            <span class="badge bg-info">👤 User</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?= $user['total_shops'] ?> shops</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success"><?= $user['total_clicks'] ?> clicks</span>
                                    </td>
                                    <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>