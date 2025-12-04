<?php
/**
 * MarketDeck v2.0 - Setup Verification Script
 * Check if all components are properly installed
 */

session_start();

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Check files exist
$files_to_check = [
    'proxy.php' => 'Marketplace Proxy',
    'setup_icons.php' => 'Icon Setup Script',
    'icon_manager.php' => 'Icon Manager',
    'desktop.php' => 'Dashboard',
    'assets/css/style.css' => 'Main Stylesheet',
    'assets/css/dashboard.css' => 'Dashboard Stylesheet',
    'assets/js/main.js' => 'JavaScript Utilities',
    'layout/header.php' => 'Header Layout',
    'layout/footer.php' => 'Footer Layout',
    'config/database.php' => 'Database Config',
];

$file_status = [];
foreach ($files_to_check as $file => $name) {
    $file_status[$name] = file_exists($file);
}

// Check directories
$dirs_to_check = [
    'assets/img/shops' => 'Shop Icons Directory',
    'assets/css' => 'CSS Directory',
    'assets/js' => 'JavaScript Directory',
    'config' => 'Config Directory',
    'layout' => 'Layout Directory',
    'admin' => 'Admin Directory',
];

$dir_status = [];
foreach ($dirs_to_check as $dir => $name) {
    $dir_status[$name] = is_dir($dir);
}

// Check database connection
$db_connected = false;
$db_error = '';

try {
    require_once 'config/database.php';
    $stmt = $conn->prepare("SELECT 1");
    $stmt->execute();
    $db_connected = true;
} catch (Exception $e) {
    $db_error = $e->getMessage();
}

// Check icons exist
$icons_to_check = [
    'shopee.svg' => 'Shopee Icon',
    'tokopedia.svg' => 'Tokopedia Icon',
    'lazada.svg' => 'Lazada Icon',
    'bukalapak.svg' => 'Bukalapak Icon',
    'blibli.svg' => 'Blibli Icon',
];

$icons_status = [];
foreach ($icons_to_check as $icon => $name) {
    $path = 'assets/img/shops/' . $icon;
    $icons_status[$name] = file_exists($path);
}

// Calculate overall status
$all_files_ok = count(array_filter($file_status)) === count($file_status);
$all_dirs_ok = count(array_filter($dir_status)) === count($dir_status);
$all_icons_ok = count(array_filter($icons_status)) === count($icons_status);
$overall_ok = $all_files_ok && $all_dirs_ok && $db_connected && $all_icons_ok;

?>
<!DOCTYPE html>
<html>
<head>
    <title>MarketDeck v2.0 - System Check</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0a0e27 0%, #1a1a2e 100%);
            color: #fff;
            padding: 30px;
        }
        .container {
            background: rgba(26, 26, 46, 0.9);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
            padding: 30px;
        }
        h1, h3 { color: #00ffff; }
        .status-ok { color: #00ff00; }
        .status-fail { color: #ff6b6b; }
        .status-warning { color: #ffaa00; }
        .check-item {
            padding: 10px;
            border-bottom: 1px solid rgba(0, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .check-section {
            margin: 20px 0;
        }
        .overall-status {
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .status-ok { background: rgba(0, 255, 0, 0.1); border: 1px solid rgba(0, 255, 0, 0.3); }
        .status-fail { background: rgba(255, 107, 107, 0.1); border: 1px solid rgba(255, 107, 107, 0.3); }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 MarketDeck v2.0 - System Check</h1>
        
        <!-- Overall Status -->
        <div class="overall-status <?= $overall_ok ? 'status-ok' : 'status-fail' ?>">
            <h3><?= $overall_ok ? '✅ System OK!' : '⚠️ System Issues Detected' ?></h3>
            <p><?php
                $checks = [
                    'Files: ' . count(array_filter($file_status)) . '/' . count($file_status),
                    'Directories: ' . count(array_filter($dir_status)) . '/' . count($dir_status),
                    'Icons: ' . count(array_filter($icons_status)) . '/' . count($icons_status),
                    'Database: ' . ($db_connected ? 'Connected' : 'Disconnected'),
                ];
                echo implode(' | ', $checks);
            ?></p>
        </div>
        
        <!-- Files Check -->
        <div class="check-section">
            <h3>📁 Required Files</h3>
            <?php foreach ($file_status as $name => $exists): ?>
            <div class="check-item">
                <span><?= $name ?></span>
                <span class="<?= $exists ? 'status-ok' : 'status-fail' ?>">
                    <?= $exists ? '✓ OK' : '✗ Missing' ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Directories Check -->
        <div class="check-section">
            <h3>📂 Required Directories</h3>
            <?php foreach ($dir_status as $name => $exists): ?>
            <div class="check-item">
                <span><?= $name ?></span>
                <span class="<?= $exists ? 'status-ok' : 'status-fail' ?>">
                    <?= $exists ? '✓ OK' : '✗ Missing' ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Database Check -->
        <div class="check-section">
            <h3>🗄️ Database</h3>
            <div class="check-item">
                <span>Database Connection</span>
                <span class="<?= $db_connected ? 'status-ok' : 'status-fail' ?>">
                    <?= $db_connected ? '✓ Connected' : '✗ ' . htmlspecialchars($db_error) ?>
                </span>
            </div>
        </div>
        
        <!-- Icons Check -->
        <div class="check-section">
            <h3>🎨 Marketplace Icons</h3>
            <?php if (count(array_filter($icons_status)) === 0): ?>
            <div class="alert alert-warning">
                <strong>⚠️ Icons not generated yet!</strong><br>
                Please run <a href="setup_icons.php" class="text-light text-decoration-underline">setup_icons.php</a> to generate marketplace icons.
            </div>
            <?php endif; ?>
            
            <?php foreach ($icons_status as $name => $exists): ?>
            <div class="check-item">
                <span><?= $name ?></span>
                <span class="<?= $exists ? 'status-ok' : 'status-fail' ?>">
                    <?= $exists ? '✓ Generated' : '✗ Not Generated' ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Recommendations -->
        <div class="check-section">
            <h3>✅ Setup Recommendations</h3>
            <?php if (!$overall_ok): ?>
            <div class="alert alert-danger">
                <p><strong>Issues Found:</strong></p>
                <ul>
                    <?php if (!$all_files_ok): ?>
                    <li>Some files are missing. Check file structure.</li>
                    <?php endif; ?>
                    <?php if (!$all_dirs_ok): ?>
                    <li>Some directories are missing. Create required directories.</li>
                    <?php endif; ?>
                    <?php if (!$db_connected): ?>
                    <li>Database connection failed: <?= htmlspecialchars($db_error) ?></li>
                    <?php endif; ?>
                    <?php if (!$all_icons_ok): ?>
                    <li><a href="setup_icons.php" class="text-light text-decoration-underline">Generate marketplace icons</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php else: ?>
            <div class="alert alert-success">
                <p>All systems ready! You can now:</p>
                <ol>
                    <li><a href="desktop.php" class="text-light">Go to Dashboard</a></li>
                    <li><a href="SETUP_TESTING.php" class="text-light">View Setup & Testing Guide</a></li>
                    <li><a href="icon_manager.php" class="text-light">Manage Icons</a></li>
                </ol>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Action Buttons -->
        <div class="mt-4">
            <a href="desktop.php" class="btn btn-primary">📊 Dashboard</a>
            <a href="setup_icons.php" class="btn btn-success">🎨 Setup Icons</a>
            <a href="icon_manager.php" class="btn btn-info">🛠️ Icon Manager</a>
            <a href="SETUP_TESTING.php" class="btn btn-warning">📋 Testing Guide</a>
            <button onclick="location.reload()" class="btn btn-secondary">🔄 Refresh Check</button>
        </div>
    </div>
</body>
</html>
