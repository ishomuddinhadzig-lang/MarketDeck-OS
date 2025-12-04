<?php
session_start();
require_once 'config/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Jika admin, redirect ke dashboard
if ($_SESSION['role'] == 'admin') {
    header('Location: admin/dashboard.php');
    exit;
}

// Ambil data shops yang approved atau milik user sendiri
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM shops WHERE status = 'approved' OR user_id = $user_id ORDER BY created_at DESC";
$shops = query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarketDeck OS - Desktop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #0a0e27 0%, #1a1a2e 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
            height: 100vh;
        }
        
        /* Desktop Area */
        #desktop {
            position: relative;
            height: calc(100vh - 60px);
            padding: 20px;
            overflow: auto;
        }
        
        /* Shop Icons Grid */
        .shop-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 30px;
            padding: 20px;
        }
        
        .shop-icon {
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            padding: 15px;
            border-radius: 10px;
        }
        
        .shop-icon:hover {
            background: rgba(0, 255, 255, 0.1);
            transform: translateY(-5px);
        }
        
        .shop-icon img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 10px;
            filter: drop-shadow(0 0 10px rgba(0, 255, 255, 0.3));
        }
        
        .shop-icon .shop-name {
            color: #00ffff;
            font-size: 14px;
            word-wrap: break-word;
        }
        
        .shop-icon .shop-status {
            font-size: 11px;
            color: #ffa500;
            margin-top: 5px;
        }
        
        /* Window System */
        .window-box {
            position: fixed;
            background: rgba(26, 26, 46, 0.98);
            border: 1px solid rgba(0, 255, 255, 0.5);
            border-radius: 10px;
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.5);
            display: none;
            z-index: 1000;
            min-width: 400px;
            min-height: 300px;
        }
        
        .window-box.active {
            display: flex;
            flex-direction: column;
        }
        
        .window-box.minimized {
            display: none;
        }
        
        .title-bar {
            background: linear-gradient(135deg, #00ffff 0%, #0099ff 100%);
            padding: 10px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: move;
            border-radius: 10px 10px 0 0;
        }
        
        .title-bar span {
            color: #0a0e27;
            font-weight: bold;
            flex: 1;
        }
        
        .title-bar button {
            background: rgba(0, 0, 0, 0.3);
            border: none;
            color: white;
            width: 30px;
            height: 30px;
            margin-left: 5px;
            cursor: pointer;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.2s;
        }
        
        .title-bar button:hover {
            background: rgba(0, 0, 0, 0.6);
        }
        
        .window-content {
            flex: 1;
            overflow: auto;
            border-radius: 0 0 10px 10px;
            background: white;
            position: relative;
        }
        
        .window-content iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        
        /* Content Loader */
        .content-loader {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            z-index: 10;
        }
        
        .spinner {
            border: 4px solid rgba(0, 255, 255, 0.2);
            border-top: 4px solid #00ffff;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Content Container */
        .embedded-content {
            width: 100%;
            height: 100%;
            position: relative;
            background: white;
        }
        
        .embedded-content-inner {
            width: 100%;
            height: 100%;
            overflow: auto;
            padding: 0;
            margin: 0;
        }
        
        /* Error Display */
        .content-error {
            padding: 20px;
            background: #fee;
            color: #c00;
            border: 1px solid #fcc;
            border-radius: 5px;
            margin: 20px;
        }
        
        /* Taskbar */
        #taskbar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: rgba(10, 14, 39, 0.95);
            border-top: 1px solid rgba(0, 255, 255, 0.3);
            display: flex;
            align-items: center;
            padding: 0 20px;
            z-index: 2000;
        }
        
        .start-button {
            background: linear-gradient(135deg, #00ffff 0%, #0099ff 100%);
            border: none;
            color: #0a0e27;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .start-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 255, 255, 0.4);
        }
        
        .taskbar-windows {
            display: flex;
            gap: 10px;
            margin-left: 20px;
            flex: 1;
            overflow-x: auto;
        }
        
        .taskbar-window {
            background: rgba(0, 255, 255, 0.2);
            padding: 8px 15px;
            border-radius: 8px;
            color: #00ffff;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
        }
        
        .taskbar-window:hover {
            background: rgba(0, 255, 255, 0.3);
        }
        
        .taskbar-clock {
            color: #00ffff;
            font-size: 16px;
            font-weight: bold;
            margin-left: auto;
        }
        
        /* Search Box */
        #search-box {
            margin: 0 20px;
            flex: 0 0 300px;
        }
        
        #search-box input {
            width: 100%;
            padding: 8px 15px;
            background: rgba(0, 255, 255, 0.1);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 20px;
            color: #00ffff;
        }
        
        #search-box input:focus {
            outline: none;
            background: rgba(0, 255, 255, 0.15);
            box-shadow: 0 0 10px rgba(0, 255, 255, 0.3);
        }
        
        /* Start Menu */
        #start-menu {
            position: fixed;
            bottom: 70px;
            left: 20px;
            width: 300px;
            background: rgba(26, 26, 46, 0.98);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
            padding: 20px;
            display: none;
            z-index: 2500;
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.5);
        }
        
        #start-menu.active {
            display: block;
        }
        
        .menu-item {
            padding: 12px;
            color: #00ffff;
            cursor: pointer;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.2s;
        }
        
        .menu-item:hover {
            background: rgba(0, 255, 255, 0.2);
        }
        
        .user-info {
            border-bottom: 1px solid rgba(0, 255, 255, 0.3);
            padding-bottom: 15px;
            margin-bottom: 15px;
            color: #00ffff;
        }
        
        .user-info img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <!-- Desktop Area -->
    <div id="desktop">
        <div class="shop-grid" id="shop-grid">
            <?php foreach ($shops as $shop): ?>
                <div class="shop-icon" onclick="openWindow(<?= $shop['id'] ?>, '<?= addslashes($shop['name']) ?>', '<?= addslashes($shop['url_link']) ?>')" data-name="<?= strtolower($shop['name']) ?>">
                    <img src="assets/img/shops/<?= $shop['icon_image'] ?>" 
                         onerror="this.src='assets/img/shops/default-shop.png'" 
                         alt="<?= $shop['name'] ?>">
                    <div class="shop-name"><?= $shop['name'] ?></div>
                    <?php if ($shop['status'] == 'pending'): ?>
                        <div class="shop-status">⏳ Pending</div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Windows Container -->
    <div id="windows-container"></div>

    <!-- Taskbar -->
    <div id="taskbar">
        <button class="start-button" onclick="toggleStartMenu()">⚡ Start</button>
        
        <div id="search-box">
            <input type="text" id="search-input" placeholder="🔍 Search shops..." onkeyup="searchShops()">
        </div>
        
        <div class="taskbar-windows" id="taskbar-windows"></div>
        
        <div class="taskbar-clock" id="clock"></div>
    </div>

    <!-- Start Menu -->
    <div id="start-menu">
        <div class="user-info">
            <img src="assets/img/avatars/<?= $_SESSION['avatar'] ?>" 
                 onerror="this.src='assets/img/avatars/default.png'" 
                 alt="Avatar">
            <strong><?= $_SESSION['username'] ?></strong>
        </div>
        <div class="menu-item" onclick="openAddShopModal()">➕ Add New Shop</div>
        <div class="menu-item" onclick="openMyShopsModal()">🏪 My Shops</div>
        <div class="menu-item" onclick="window.location.href='profile.php'">👤 Profile Settings</div>
        <div class="menu-item" onclick="window.location.href='logout.php'">🚪 Logout</div>
    </div>

    <!-- Modal Add Shop -->
    <div class="modal fade" id="addShopModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="background: rgba(26, 26, 46, 0.98); border: 1px solid rgba(0, 255, 255, 0.3); color: #00ffff;">
                <div class="modal-header">
                    <h5 class="modal-title">➕ Add New Shop</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="process_add_shop.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Shop Name</label>
                            <input type="text" class="form-control" name="name" required style="background: rgba(255,255,255,0.1); border-color: rgba(0,255,255,0.3); color: #fff;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Website URL</label>
                            <input type="url" class="form-control" name="url_link" required placeholder="https://example.com" style="background: rgba(255,255,255,0.1); border-color: rgba(0,255,255,0.3); color: #fff;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Shop Icon</label>
                            <input type="file" class="form-control" name="icon" accept="image/*" required style="background: rgba(255,255,255,0.1); border-color: rgba(0,255,255,0.3); color: #fff;">
                            <small class="text-white-50">Max 2MB - JPG, PNG, GIF</small>
                        </div>
                        <div class="alert alert-info" style="background: rgba(0,255,255,0.1); border-color: rgba(0,255,255,0.3); color: #00ffff;">
                            ℹ️ Your shop will be reviewed by admin before appearing to other users.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let windowCounter = 0;
        let activeWindows = {};
        
        // Open Window - Embedded Content with AJAX Loading
        function openWindow(shopId, shopName, url) {
            windowCounter++;
            const winId = 'win-' + windowCounter;
            
            // Track click immediately
            fetch('track_click.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'shop_id=' + shopId
            });
            
            // Create window dengan content placeholder
            const windowHtml = `
                <div class="window-box active" id="${winId}" style="width: 80%; height: 80%; left: ${50 + (windowCounter * 20)}px; top: ${50 + (windowCounter * 20)}px;">
                    <div class="title-bar" onmousedown="dragStart(event, '${winId}')">
                        <span>${shopName}</span>
                        <div>
                            <button onclick="minimizeWindow('${winId}')">_</button>
                            <button onclick="closeWindow('${winId}')">×</button>
                        </div>
                    </div>
                    <div class="window-content" id="content-${winId}">
                        <div class="content-loader">
                            <div class="spinner"></div>
                            <p style="color: #00ffff;">Loading ${shopName}...</p>
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('windows-container').insertAdjacentHTML('beforeend', windowHtml);
            
            // Add to taskbar
            const taskbarHtml = `
                <div class="taskbar-window" id="task-${winId}" onclick="restoreWindow('${winId}')">
                    ${shopName}
                </div>
            `;
            document.getElementById('taskbar-windows').insertAdjacentHTML('beforeend', taskbarHtml);
            
            activeWindows[winId] = shopName;
            
            // Load content via AJAX
            loadEmbeddedContent(winId, shopName, url);
        }
        
        // Load marketplace content via iframe + proxy
        function loadEmbeddedContent(winId, shopName, url) {
            const contentDiv = document.getElementById('content-' + winId);
            
            // Create iframe for marketplace display
            const proxyUrl = 'proxy.php?url=' + encodeURIComponent(url);
            
            // Show loading spinner
            contentDiv.innerHTML = '<div class="content-loader"></div>';
            
            // Create iframe
            const iframe = document.createElement('iframe');
            iframe.id = 'iframe-' + winId;
            iframe.style.width = '100%';
            iframe.style.height = '100%';
            iframe.style.border = 'none';
            iframe.style.margin = '0';
            iframe.style.padding = '0';
            iframe.src = proxyUrl;
            
            // Error handler
            iframe.onerror = function() {
                contentDiv.innerHTML = `
                    <div class="content-error">
                        <h4>⚠️ Error Loading Marketplace</h4>
                        <p>Failed to load content for ${shopName}</p>
                        <p style="font-size: 12px; opacity: 0.7;">Check internet connection or open in new tab</p>
                    </div>
                `;
            };
            
            // Wait before inserting (let loader show)
            setTimeout(function() {
                contentDiv.innerHTML = '';
                contentDiv.appendChild(iframe);
            }, 300);
        }
        
        // Close Window
        function closeWindow(winId) {
            document.getElementById(winId).remove();
            document.getElementById('task-' + winId).remove();
            delete activeWindows[winId];
        }
        
        // Minimize Window
        function minimizeWindow(winId) {
            document.getElementById(winId).classList.add('minimized');
            document.getElementById(winId).classList.remove('active');
        }
        
        // Restore Window
        function restoreWindow(winId) {
            document.getElementById(winId).classList.remove('minimized');
            document.getElementById(winId).classList.add('active');
        }
        
        // Drag Window
        let draggedElement = null;
        let offsetX = 0, offsetY = 0;
        
        function dragStart(e, winId) {
            draggedElement = document.getElementById(winId);
            offsetX = e.clientX - draggedElement.offsetLeft;
            offsetY = e.clientY - draggedElement.offsetTop;
            
            document.addEventListener('mousemove', dragMove);
            document.addEventListener('mouseup', dragEnd);
        }
        
        function dragMove(e) {
            if (draggedElement) {
                draggedElement.style.left = (e.clientX - offsetX) + 'px';
                draggedElement.style.top = (e.clientY - offsetY) + 'px';
            }
        }
        
        function dragEnd() {
            document.removeEventListener('mousemove', dragMove);
            document.removeEventListener('mouseup', dragEnd);
            draggedElement = null;
        }
        
        // Clock
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
        }
        setInterval(updateClock, 1000);
        updateClock();
        
        // Start Menu Toggle
        function toggleStartMenu() {
            document.getElementById('start-menu').classList.toggle('active');
        }
        
        // Close start menu when clicking outside
        document.addEventListener('click', function(e) {
            const startMenu = document.getElementById('start-menu');
            const startButton = document.querySelector('.start-button');
            if (!startMenu.contains(e.target) && !startButton.contains(e.target)) {
                startMenu.classList.remove('active');
            }
        });
        
        // Search Shops
        function searchShops() {
            const query = document.getElementById('search-input').value.toLowerCase();
            const shops = document.querySelectorAll('.shop-icon');
            
            shops.forEach(shop => {
                const name = shop.getAttribute('data-name');
                if (name.includes(query)) {
                    shop.style.display = 'block';
                } else {
                    shop.style.display = 'none';
                }
            });
        }
        
        // Open Modals
        function openAddShopModal() {
            new bootstrap.Modal(document.getElementById('addShopModal')).show();
            document.getElementById('start-menu').classList.remove('active');
        }
        
        function openMyShopsModal() {
            window.location.href = 'my_shops.php';
        }
        
        // Handle Content Error - Now used for embedded content
        function handleIframeError(winId, shopName) {
            // Error handling untuk embedded content
            const contentDiv = document.getElementById('content-' + winId);
            if (contentDiv) {
                contentDiv.innerHTML = `
                    <div class="content-error">
                        <h4>⚠️ Unable to Load</h4>
                        <p>There was a problem loading this marketplace.</p>
                        <p>Please try again later.</p>
                    </div>
                `;
            }
        }
    </script>
</body>
</html>