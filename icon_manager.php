<?php
/**
 * Marketplace Icon Manager
 * Manage default shop icons
 */

session_start();
require_once 'config/database.php';

// Cek akses (hanya untuk admin atau setup)
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'create_svg_icons':
        // Create SVG placeholder icons
        createSVGIcons();
        break;
    
    case 'download_icons':
        // Try to download real icons
        downloadRealIcons();
        break;
    
    case 'list_icons':
        // List existing icons
        listIcons();
        break;
    
    default:
        showUI();
}

function createSVGIcons() {
    $shops = [
        'shopee' => ['bg' => '#EE4D2D', 'text' => '#FFFFFF'],
        'tokopedia' => ['bg' => '#008C45', 'text' => '#FFFFFF'],
        'lazada' => ['bg' => '#0066CC', 'text' => '#FFFFFF'],
        'bukalapak' => ['bg' => '#FF5722', 'text' => '#FFFFFF'],
        'blibli' => ['bg' => '#FF6600', 'text' => '#FFFFFF'],
    ];
    
    @mkdir('assets/img/shops', 0777, true);
    
    $results = [];
    
    foreach ($shops as $name => $colors) {
        $svg = <<<SVG
<?xml version="1.0" encoding="UTF-8"?>
<svg width="200" height="200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
    <rect width="200" height="200" fill="{$colors['bg']}" rx="15"/>
    <rect x="5" y="5" width="190" height="190" fill="none" stroke="{$colors['text']}" stroke-width="2" rx="15"/>
    <text x="100" y="85" font-size="40" font-weight="bold" text-anchor="middle" dominant-baseline="middle" fill="{$colors['text']}" font-family="Arial, sans-serif">
        {$name}
    </text>
    <text x="100" y="130" font-size="14" text-anchor="middle" fill="{$colors['text']}" font-family="Arial, sans-serif" opacity="0.8">
        Marketplace
    </text>
</svg>
SVG;
        
        $filename = 'assets/img/shops/' . $name . '.svg';
        if (file_put_contents($filename, $svg)) {
            chmod($filename, 0644);
            $results[$name] = 'Created';
        } else {
            $results[$name] = 'Failed';
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'results' => $results]);
}

function downloadRealIcons() {
    $icons = [
        'shopee' => 'https://upload.wikimedia.org/wikipedia/commons/1/1a/Shopee_logo.png',
        'tokopedia' => 'https://upload.wikimedia.org/wikipedia/commons/7/7f/Tokopedia_Logo_%282011%29.svg',
        'lazada' => 'https://upload.wikimedia.org/wikipedia/commons/e/e3/Lazada_logo.png',
        'bukalapak' => 'https://upload.wikimedia.org/wikipedia/commons/6/6d/Bukalapak_logo.svg',
        'blibli' => 'https://upload.wikimedia.org/wikipedia/commons/1/1e/Blibli_logo.png',
    ];
    
    @mkdir('assets/img/shops', 0777, true);
    
    $results = [];
    
    foreach ($icons as $name => $url) {
        try {
            // Use cURL untuk download
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => 10,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            ]);
            
            $image_data = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($http_code == 200 && $image_data) {
                $ext = pathinfo($url, PATHINFO_EXTENSION);
                $filename = 'assets/img/shops/' . $name . '.' . ($ext ?: 'png');
                
                if (file_put_contents($filename, $image_data)) {
                    chmod($filename, 0644);
                    $results[$name] = 'Downloaded';
                } else {
                    $results[$name] = 'Save Failed';
                }
            } else {
                $results[$name] = 'Download Failed (HTTP ' . $http_code . ')';
            }
        } catch (Exception $e) {
            $results[$name] = 'Error: ' . $e->getMessage();
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'results' => $results]);
}

function listIcons() {
    $icon_dir = 'assets/img/shops';
    $icons = [];
    
    if (is_dir($icon_dir)) {
        $files = scandir($icon_dir);
        foreach ($files as $file) {
            if ($file != '.' && $file != '..' && !is_dir($icon_dir . '/' . $file)) {
                $icons[] = [
                    'filename' => $file,
                    'path' => $icon_dir . '/' . $file,
                    'size' => filesize($icon_dir . '/' . $file),
                    'type' => mime_content_type($icon_dir . '/' . $file)
                ];
            }
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'icons' => $icons]);
}

function showUI() {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Icon Manager - MarketDeck</title>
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
            h1 { color: #00ffff; }
            .btn { margin: 10px 5px; }
            .icon-preview {
                width: 100px;
                height: 100px;
                background: rgba(0, 255, 255, 0.1);
                border: 1px solid rgba(0, 255, 255, 0.3);
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 10px;
            }
            .icon-preview img {
                max-width: 90px;
                max-height: 90px;
                object-fit: contain;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>🎨 Icon Manager</h1>
            <p>Manage marketplace icons for default shops</p>
            
            <div class="alert alert-info">
                <strong>Instructions:</strong><br>
                1. Click "Create SVG Icons" to create placeholder icons<br>
                2. Click "Download Real Icons" to download actual marketplace logos<br>
                3. Click "Refresh List" to see current icons
            </div>
            
            <div class="button-group">
                <button class="btn btn-primary" onclick="createSVG()">✨ Create SVG Icons</button>
                <button class="btn btn-success" onclick="downloadIcons()">⬇️ Download Real Icons</button>
                <button class="btn btn-info" onclick="listIcons()">🔄 Refresh List</button>
                <button class="btn btn-secondary" onclick="goBack()">← Back</button>
            </div>
            
            <hr>
            
            <div id="result"></div>
            <div id="icons-list"></div>
        </div>
        
        <script>
            function createSVG() {
                fetch('icon_manager.php?action=create_svg_icons')
                    .then(r => r.json())
                    .then(data => {
                        let html = '<div class="alert alert-success"><h4>✅ SVG Icons Created</h4><ul>';
                        for (let name in data.results) {
                            html += '<li>' + name + ': ' + data.results[name] + '</li>';
                        }
                        html += '</ul></div>';
                        document.getElementById('result').innerHTML = html;
                        listIcons();
                    })
                    .catch(e => {
                        document.getElementById('result').innerHTML = '<div class="alert alert-danger">❌ Error: ' + e.message + '</div>';
                    });
            }
            
            function downloadIcons() {
                fetch('icon_manager.php?action=download_icons')
                    .then(r => r.json())
                    .then(data => {
                        let html = '<div class="alert alert-info"><h4>📥 Download Results</h4><ul>';
                        for (let name in data.results) {
                            html += '<li>' + name + ': ' + data.results[name] + '</li>';
                        }
                        html += '</ul></div>';
                        document.getElementById('result').innerHTML = html;
                        listIcons();
                    })
                    .catch(e => {
                        document.getElementById('result').innerHTML = '<div class="alert alert-danger">❌ Error: ' + e.message + '</div>';
                    });
            }
            
            function listIcons() {
                fetch('icon_manager.php?action=list_icons')
                    .then(r => r.json())
                    .then(data => {
                        let html = '<h4>📁 Current Icons</h4><div style="display: flex; flex-wrap: wrap;">';
                        if (data.icons.length === 0) {
                            html += '<p class="text-muted">No icons found. Create or download icons first.</p>';
                        } else {
                            for (let icon of data.icons) {
                                html += '<div class="icon-preview">';
                                html += '<img src="' + icon.path + '" alt="' + icon.filename + '" onerror="this.textContent=\'Error\'">';
                                html += '</div>';
                            }
                        }
                        html += '</div><p class="text-muted mt-3">Files: ' + data.icons.length + '</p>';
                        document.getElementById('icons-list').innerHTML = html;
                    });
            }
            
            function goBack() {
                window.location.href = 'desktop.php';
            }
            
            // Load icons on page load
            listIcons();
        </script>
    </body>
    </html>
    <?php
}
?>
