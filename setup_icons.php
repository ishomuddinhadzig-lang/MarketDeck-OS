<?php
/**
 * Setup Icons untuk Default Shops
 * Create SVG icons dan update database
 */

require_once 'config/database.php';

// Create icons directory
@mkdir('assets/img/shops', 0777, true);

// Define shops dengan warna brand
$shops = [
    [
        'name' => 'Shopee',
        'icon_file' => 'shopee.svg',
        'color' => '#EE4D2D',
        'text_color' => '#FFFFFF'
    ],
    [
        'name' => 'Tokopedia',
        'icon_file' => 'tokopedia.svg',
        'color' => '#008C45',
        'text_color' => '#FFFFFF'
    ],
    [
        'name' => 'Lazada',
        'icon_file' => 'lazada.svg',
        'color' => '#0066CC',
        'text_color' => '#FFFFFF'
    ],
    [
        'name' => 'Bukalapak',
        'icon_file' => 'bukalapak.svg',
        'color' => '#FF5722',
        'text_color' => '#FFFFFF'
    ],
    [
        'name' => 'Blibli',
        'icon_file' => 'blibli.svg',
        'color' => '#FF6600',
        'text_color' => '#FFFFFF'
    ],
];

$results = [];
$db_updates = [];

// Create SVG icons
foreach ($shops as $shop) {
    $svg = <<<SVG
<?xml version="1.0" encoding="UTF-8"?>
<svg width="200" height="200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <style>
            .shop-bg { fill: {$shop['color']}; }
            .shop-border { stroke: {$shop['text_color']}; stroke-width: 2; }
            .shop-text { fill: {$shop['text_color']}; }
        </style>
    </defs>
    <rect class="shop-bg shop-border" width="200" height="200" rx="15"/>
    <text x="100" y="85" font-size="40" font-weight="bold" text-anchor="middle" dominant-baseline="middle" class="shop-text" font-family="Arial, sans-serif">
        {$shop['name']}
    </text>
    <text x="100" y="130" font-size="14" text-anchor="middle" class="shop-text" font-family="Arial, sans-serif" opacity="0.8">
        Marketplace
    </text>
</svg>
SVG;
    
    $filepath = 'assets/img/shops/' . $shop['icon_file'];
    
    if (file_put_contents($filepath, $svg)) {
        chmod($filepath, 0644);
        $results[] = [
            'shop' => $shop['name'],
            'file' => $shop['icon_file'],
            'status' => 'Created ✓'
        ];
    } else {
        $results[] = [
            'shop' => $shop['name'],
            'file' => $shop['icon_file'],
            'status' => 'Failed ✗'
        ];
    }
}

// Update database
foreach ($shops as $shop) {
    try {
        $stmt = $conn->prepare("UPDATE shops SET icon_image = ? WHERE name = ?");
        if ($stmt->execute([$shop['icon_file'], $shop['name']])) {
            $db_updates[] = [
                'shop' => $shop['name'],
                'status' => 'Updated ✓',
                'affected' => $stmt->rowCount()
            ];
        } else {
            $db_updates[] = [
                'shop' => $shop['name'],
                'status' => 'Update Failed ✗'
            ];
        }
    } catch (Exception $e) {
        $db_updates[] = [
            'shop' => $shop['name'],
            'status' => 'Error ✗'
        ];
    }
}

// Get all shops dari database
try {
    $stmt = $conn->prepare("SELECT id, name, icon_image FROM shops");
    $stmt->execute();
    $db_shops = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $db_shops = [];
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Setup Icons Result - MarketDeck</title>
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
        h2, h3 { color: #00ffff; }
        table { margin: 20px 0; }
        .status-ok { color: #00ffff; }
        .status-fail { color: #ff6b6b; }
        .icon-preview {
            width: 80px;
            height: 80px;
            background: rgba(0, 255, 255, 0.1);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .icon-preview img {
            max-width: 75px;
            max-height: 75px;
            object-fit: contain;
        }
        .btn { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ Setup Complete!</h1>
        
        <div class="alert alert-success mt-4">
            <h4>Icons Created & Database Updated</h4>
        </div>
        
        <h3>📁 Icon Files Created</h3>
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>Shop</th>
                    <th>Filename</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['shop']) ?></td>
                    <td><code><?= htmlspecialchars($r['file']) ?></code></td>
                    <td class="<?= $r['status'] === 'Created ✓' ? 'status-ok' : 'status-fail' ?>">
                        <?= $r['status'] ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <h3>🗄️ Database Updated</h3>
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>Shop</th>
                    <th>Records Affected</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($db_updates as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['shop']) ?></td>
                    <td><?= isset($u['affected']) ? $u['affected'] : '0' ?></td>
                    <td class="<?= strpos($u['status'], '✓') !== false ? 'status-ok' : 'status-fail' ?>">
                        <?= $u['status'] ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <h3>🎨 Icon Preview</h3>
        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
            <?php foreach ($db_shops as $shop): ?>
            <div>
                <div class="icon-preview">
                    <img src="assets/img/shops/<?= htmlspecialchars($shop['icon_image']) ?>" 
                         alt="<?= htmlspecialchars($shop['name']) ?>" 
                         onerror="this.innerHTML='Error'">
                </div>
                <p class="text-center mt-2 text-muted"><?= htmlspecialchars($shop['name']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="alert alert-info mt-4">
            <strong>✨ All Done!</strong><br>
            Icons have been created and database has been updated.<br>
            <br>
            <strong>Next Steps:</strong>
            <ol>
                <li>Go back to <a href="desktop.php" class="text-light text-decoration-underline">Dashboard</a></li>
                <li>Test marketplace integration</li>
                <li>Verify icons display correctly</li>
                <li>Try navigating within marketplace windows</li>
            </ol>
        </div>
        
        <a href="desktop.php" class="btn btn-primary btn-lg">🏠 Back to Dashboard</a>
    </div>
</body>
</html>
