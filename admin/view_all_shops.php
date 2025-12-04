<?php
session_start();
require_once '../config/database.php';

// Cek login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

// Ambil semua shops
$shops = query("SELECT s.*, u.username 
                FROM shops s 
                LEFT JOIN users u ON s.user_id = u.id 
                ORDER BY s.created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Shops - Admin Panel</title>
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
        
        .shop-icon-preview {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            padding: 5px;
        }
        
        .badge {
            padding: 8px 12px;
            border-radius: 8px;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ff4444 0%, #cc0000 100%);
            border: none;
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
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $_SESSION['success']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                🏪 All Shops Management (<?= count($shops) ?> Total)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Icon</th>
                                <th>Name</th>
                                <th>URL</th>
                                <th>Owner</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($shops as $shop): ?>
                                <tr>
                                    <td><?= $shop['id'] ?></td>
                                    <td>
                                        <img src="../assets/img/shops/<?= $shop['icon_image'] ?>" 
                                             class="shop-icon-preview"
                                             onerror="this.src='../assets/img/shops/default-shop.png'">
                                    </td>
                                    <td><?= $shop['name'] ?></td>
                                    <td>
                                        <a href="<?= $shop['url_link'] ?>" target="_blank" class="text-info">
                                            <?= substr($shop['url_link'], 0, 40) ?>...
                                        </a>
                                    </td>
                                    <td>
                                        <?= $shop['username'] ?? '<span class="badge bg-secondary">System</span>' ?>
                                    </td>
                                    <td>
                                        <?php if ($shop['status'] == 'approved'): ?>
                                            <span class="badge bg-success">✓ Approved</span>
                                        <?php elseif ($shop['status'] == 'pending'): ?>
                                            <span class="badge bg-warning text-dark">⏳ Pending</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">✗ Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d M Y', strtotime($shop['created_at'])) ?></td>
                                    <td>
                                        <?php if ($shop['status'] == 'pending'): ?>
                                            <button onclick="approveShop(<?= $shop['id'] ?>)" class="btn btn-success btn-sm">
                                                ✓ Approve
                                            </button>
                                        <?php endif; ?>
                                        <button onclick="deleteShop(<?= $shop['id'] ?>)" class="btn btn-danger btn-sm">
                                            🗑️ Delete
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function approveShop(shopId) {
            if (confirm('Approve toko ini?')) {
                window.location.href = 'process_approval.php?action=approve&id=' + shopId;
            }
        }

        function deleteShop(shopId) {
            if (confirm('Hapus toko ini secara permanen?')) {
                window.location.href = 'process_approval.php?action=reject&id=' + shopId;
            }
        }
    </script>
</body>
</html>