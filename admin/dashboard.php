<?php
session_start();
require_once '../config/database.php';

// Cek login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

// Ambil data pending shops
$pending_shops = query("SELECT s.*, u.username FROM shops s 
                        LEFT JOIN users u ON s.user_id = u.id 
                        WHERE s.status = 'pending' 
                        ORDER BY s.created_at DESC");

// Ambil data analytics untuk chart
$analytics = query("SELECT s.name, COUNT(a.id) as total_clicks 
                    FROM activity_logs a 
                    JOIN shops s ON a.shop_id = s.id 
                    GROUP BY s.id, s.name 
                    ORDER BY total_clicks DESC");

// Statistik
$total_users = queryOne("SELECT COUNT(*) as count FROM users WHERE role = 'user'")['count'];
$total_shops = queryOne("SELECT COUNT(*) as count FROM shops WHERE status = 'approved'")['count'];
$total_clicks = queryOne("SELECT COUNT(*) as count FROM activity_logs")['count'];
$pending_count = count($pending_shops);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MarketDeck OS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.highcharts.com/highcharts.js"></script>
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
        
        .stat-card {
            background: rgba(26, 26, 46, 0.9);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 255, 255, 0.2);
        }
        
        .stat-card h3 {
            color: #00ffff;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .stat-card p {
            color: #aaa;
            margin: 0;
        }
        
        .card {
            background: rgba(26, 26, 46, 0.9);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
            margin-bottom: 20px;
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
        
        .btn-success {
            background: linear-gradient(135deg, #00ff88 0%, #00cc66 100%);
            border: none;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ff4444 0%, #cc0000 100%);
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #00ffff 0%, #0099ff 100%);
            border: none;
        }
        
        .badge {
            padding: 8px 12px;
            border-radius: 8px;
        }
        
        .shop-icon-preview {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            padding: 5px;
        }
        
        #chartContainer {
            background: rgba(26, 26, 46, 0.9);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">⚡ MarketDeck Admin</a>
            <div class="ms-auto">
                <span class="text-white me-3">👤 <?= $_SESSION['username'] ?></span>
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

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $_SESSION['error']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <h3><?= $total_users ?></h3>
                    <p>👥 Total Users</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h3><?= $total_shops ?></h3>
                    <p>🏪 Approved Shops</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h3><?= $total_clicks ?></h3>
                    <p>📊 Total Clicks</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h3><?= $pending_count ?></h3>
                    <p>⏳ Pending Approval</p>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Analytics Chart -->
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        📈 Shop Analytics - Most Clicked Shops
                    </div>
                    <div class="card-body">
                        <div id="chartContainer"></div>
                    </div>
                </div>
            </div>

            <!-- Pending Shops Table -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        ⏳ Pending Shop Approvals
                    </div>
                    <div class="card-body">
                        <?php if (empty($pending_shops)): ?>
                            <div class="alert alert-info">
                                ℹ️ Tidak ada toko yang menunggu approval.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Icon</th>
                                            <th>Shop Name</th>
                                            <th>URL</th>
                                            <th>Submitted By</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pending_shops as $shop): ?>
                                            <tr>
                                                <td>
                                                    <img src="../assets/img/shops/<?= $shop['icon_image'] ?>" 
                                                         class="shop-icon-preview" 
                                                         onerror="this.src='../assets/img/shops/default-shop.png'">
                                                </td>
                                                <td><?= $shop['name'] ?></td>
                                                <td>
                                                    <a href="<?= $shop['url_link'] ?>" target="_blank" class="text-info">
                                                        <?= substr($shop['url_link'], 0, 50) ?>...
                                                    </a>
                                                </td>
                                                <td>
                                                    <?= $shop['username'] ?? '<span class="badge bg-secondary">System</span>' ?>
                                                </td>
                                                <td><?= date('d M Y', strtotime($shop['created_at'])) ?></td>
                                                <td>
                                                    <button onclick="approveShop(<?= $shop['id'] ?>)" 
                                                            class="btn btn-success btn-sm">
                                                        ✓ Approve
                                                    </button>
                                                    <button onclick="rejectShop(<?= $shop['id'] ?>)" 
                                                            class="btn btn-danger btn-sm">
                                                        ✗ Reject
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- All Shops Management -->
            <div class="col-md-12 mt-4">
                <div class="card">
                    <div class="card-header">
                        🏪 All Shops Management
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <a href="view_all_shops.php" class="btn btn-primary">View All Shops</a>
                            <a href="view_users.php" class="btn btn-primary">View All Users</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Highcharts Analytics
        Highcharts.chart('chartContainer', {
            chart: {
                type: 'column',
                backgroundColor: 'transparent'
            },
            title: {
                text: 'Shop Click Statistics',
                style: {
                    color: '#00ffff'
                }
            },
            xAxis: {
                categories: <?= json_encode(array_column($analytics, 'name')) ?>,
                labels: {
                    style: {
                        color: '#00ffff'
                    }
                }
            },
            yAxis: {
                title: {
                    text: 'Total Clicks',
                    style: {
                        color: '#00ffff'
                    }
                },
                labels: {
                    style: {
                        color: '#00ffff'
                    }
                },
                gridLineColor: 'rgba(0, 255, 255, 0.1)'
            },
            plotOptions: {
                column: {
                    colorByPoint: true,
                    dataLabels: {
                        enabled: true,
                        style: {
                            color: '#fff'
                        }
                    }
                }
            },
            colors: ['#00ffff', '#0099ff', '#00ff88', '#ff44ff', '#ffaa00'],
            series: [{
                name: 'Clicks',
                data: <?= json_encode(array_map('intval', array_column($analytics, 'total_clicks'))) ?>
            }],
            legend: {
                enabled: false
            },
            credits: {
                enabled: false
            }
        });

        // Approve Shop
        function approveShop(shopId) {
            if (confirm('Approve toko ini?')) {
                window.location.href = 'process_approval.php?action=approve&id=' + shopId;
            }
        }

        // Reject Shop
        function rejectShop(shopId) {
            if (confirm('Reject dan hapus toko ini?')) {
                window.location.href = 'process_approval.php?action=reject&id=' + shopId;
            }
        }
    </script>
</body>
</html>