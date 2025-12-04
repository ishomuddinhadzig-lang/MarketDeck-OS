<?php
/**
 * MarketDeck v2.0 - Admin Control Panel
 * Central hub untuk management dan setup tools
 */

session_start();

// Check if user is logged in as admin
$is_admin = isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$is_logged_in = isset($_SESSION['user_id']);

?>
<!DOCTYPE html>
<html>
<head>
    <title>MarketDeck v2.0 - Control Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0a0e27 0%, #1a1a2e 100%);
            color: #fff;
            padding: 30px 0;
            min-height: 100vh;
        }
        .header-banner {
            background: linear-gradient(135deg, #00ffff 0%, #0099ff 100%);
            color: #000;
            padding: 40px;
            text-align: center;
            margin-bottom: 30px;
        }
        .header-banner h1 {
            font-size: 48px;
            font-weight: bold;
            margin: 0;
        }
        .container {
            max-width: 1200px;
        }
        .card {
            background: rgba(26, 26, 46, 0.9);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
            margin: 20px 0;
            transition: all 0.3s;
        }
        .card:hover {
            border-color: rgba(0, 255, 255, 0.6);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
        }
        .card-header {
            background: rgba(0, 255, 255, 0.1);
            border-bottom: 1px solid rgba(0, 255, 255, 0.3);
        }
        .card-header h5 {
            color: #00ffff;
            margin: 0;
        }
        .tool-item {
            padding: 20px;
            background: rgba(0, 0, 0, 0.3);
            border-left: 3px solid #00ffff;
            margin: 10px 0;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .tool-info h6 {
            color: #00ffff;
            margin: 0;
        }
        .tool-info p {
            color: #aaa;
            font-size: 12px;
            margin: 5px 0 0 0;
        }
        .btn-icon {
            font-size: 20px;
            margin-right: 10px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
            margin: 5px 5px 5px 0;
        }
        .status-ok {
            background: rgba(0, 255, 0, 0.2);
            color: #00ff00;
        }
        .status-warning {
            background: rgba(255, 165, 0, 0.2);
            color: #ffaa00;
        }
        .status-error {
            background: rgba(255, 107, 107, 0.2);
            color: #ff6b6b;
        }
        .grid-tools {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .tool-card {
            background: rgba(26, 26, 46, 0.9);
            border: 2px solid rgba(0, 255, 255, 0.3);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .tool-card:hover {
            border-color: #00ffff;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.3);
            transform: translateY(-5px);
        }
        .tool-card .icon {
            font-size: 40px;
            color: #00ffff;
            margin: 10px 0;
        }
        .tool-card h5 {
            color: #00ffff;
            margin: 10px 0 5px 0;
        }
        .tool-card p {
            color: #aaa;
            font-size: 12px;
            margin: 0;
        }
        .section-title {
            color: #00ffff;
            font-size: 28px;
            margin: 30px 0 20px 0;
            border-bottom: 2px solid rgba(0, 255, 255, 0.3);
            padding-bottom: 10px;
        }
        .alert-custom {
            background: rgba(0, 255, 255, 0.1);
            border: 1px solid rgba(0, 255, 255, 0.3);
            color: #00ffff;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="header-banner">
        <h1>🚀 MarketDeck v2.0</h1>
        <p>Control Panel & Management Hub</p>
    </div>
    
    <div class="container">
        <!-- Welcome Section -->
        <div class="alert alert-custom">
            <strong>Welcome to MarketDeck v2.0!</strong><br>
            This is your central hub untuk setup, testing, dan management. Choose a tool below untuk memulai.
        </div>
        
        <!-- Quick Start Section -->
        <div class="section-title">🎯 Quick Start</div>
        
        <div class="grid-tools">
            <a href="quickstart.php" style="text-decoration: none; color: inherit;">
                <div class="tool-card">
                    <div class="icon">🚀</div>
                    <h5>Quick Start Wizard</h5>
                    <p>5-step interactive setup guide</p>
                    <span class="status-badge status-ok">Recommended</span>
                </div>
            </a>
            
            <a href="system_check.php" style="text-decoration: none; color: inherit;">
                <div class="tool-card">
                    <div class="icon">🔍</div>
                    <h5>System Check</h5>
                    <p>Verify all components installed</p>
                    <span class="status-badge status-ok">Important</span>
                </div>
            </a>
            
            <a href="setup_icons.php" style="text-decoration: none; color: inherit;">
                <div class="tool-card">
                    <div class="icon">🎨</div>
                    <h5>Generate Icons</h5>
                    <p>Create marketplace icons</p>
                    <span class="status-badge status-ok">Required</span>
                </div>
            </a>
        </div>
        
        <!-- Tools Section -->
        <div class="section-title">🛠️ Tools & Management</div>
        
        <div class="grid-tools">
            <a href="icon_manager.php" style="text-decoration: none; color: inherit;">
                <div class="tool-card">
                    <div class="icon">⚙️</div>
                    <h5>Icon Manager</h5>
                    <p>Manage marketplace icons</p>
                </div>
            </a>
            
            <a href="desktop.php" style="text-decoration: none; color: inherit;">
                <div class="tool-card">
                    <div class="icon">📊</div>
                    <h5>Dashboard</h5>
                    <p>Main application interface</p>
                </div>
            </a>
            
            <a href="profile.php" style="text-decoration: none; color: inherit;">
                <div class="tool-card">
                    <div class="icon">👤</div>
                    <h5>Profile</h5>
                    <p>User account management</p>
                </div>
            </a>
        </div>
        
        <!-- Documentation Section -->
        <div class="section-title">📚 Documentation & Guides</div>
        
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-book"></i> Available Guides</h5>
            </div>
            <div class="card-body">
                <div class="tool-item">
                    <div class="tool-info">
                        <h6>📋 SETUP_TESTING.php</h6>
                        <p>Interactive setup and testing guide dengan step-by-step instructions</p>
                    </div>
                    <a href="SETUP_TESTING.php" class="btn btn-sm btn-primary">Read</a>
                </div>
                
                <div class="tool-item">
                    <div class="tool-info">
                        <h6>📊 MARKETPLACE_FIX_GUIDE.md</h6>
                        <p>Technical documentation tentang perbaikan marketplace integration</p>
                    </div>
                    <a href="#" class="btn btn-sm btn-secondary" disabled>View</a>
                </div>
                
                <div class="tool-item">
                    <div class="tool-info">
                        <h6>✨ ENHANCEMENT_SUMMARY.md</h6>
                        <p>Comprehensive summary dari semua improvements di v2.0</p>
                    </div>
                    <a href="#" class="btn btn-sm btn-secondary" disabled>View</a>
                </div>
                
                <div class="tool-item">
                    <div class="tool-info">
                        <h6>📈 STATUS_REPORT.md</h6>
                        <p>Implementation status dan completion report</p>
                    </div>
                    <a href="#" class="btn btn-sm btn-secondary" disabled>View</a>
                </div>
            </div>
        </div>
        
        <!-- What's New Section -->
        <div class="section-title">✨ What's New in v2.0</div>
        
        <div class="grid-tools">
            <div class="tool-card" style="border-color: #00ff00;">
                <div class="icon" style="color: #00ff00;">✅</div>
                <h5 style="color: #00ff00;">Fixed Navigation</h5>
                <p>Navigate dalam marketplace tanpa "Not Found" errors</p>
            </div>
            
            <div class="tool-card" style="border-color: #00ff00;">
                <div class="icon" style="color: #00ff00;">✅</div>
                <h5 style="color: #00ff00;">Professional Icons</h5>
                <p>5 default marketplaces dengan brand-colored icons</p>
            </div>
            
            <div class="tool-card" style="border-color: #00ff00;">
                <div class="icon" style="color: #00ff00;">✅</div>
                <h5 style="color: #00ff00;">Better CSS Support</h5>
                <p>Custom shops display dengan proper styling</p>
            </div>
        </div>
        
        <!-- Getting Started Section -->
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-play"></i> Getting Started</h5>
            </div>
            <div class="card-body">
                <h6>Follow these steps untuk setup MarketDeck v2.0:</h6>
                <ol>
                    <li><strong>Run System Check</strong> - Verify all components installed
                        <br><a href="system_check.php" class="btn btn-sm btn-info mt-2">Run Check</a>
                    </li>
                    <li><strong>Generate Icons</strong> - Create SVG marketplace icons
                        <br><a href="setup_icons.php" class="btn btn-sm btn-success mt-2">Generate</a>
                    </li>
                    <li><strong>Login</strong> - Access your account
                        <br><a href="index.php" class="btn btn-sm btn-primary mt-2">Login</a>
                    </li>
                    <li><strong>Test</strong> - Try marketplace integration
                        <br><a href="desktop.php" class="btn btn-sm btn-warning mt-2">Go to Dashboard</a>
                    </li>
                    <li><strong>Read Documentation</strong> - Learn advanced features
                        <br><a href="SETUP_TESTING.php" class="btn btn-sm btn-secondary mt-2">View Guide</a>
                    </li>
                </ol>
            </div>
        </div>
        
        <!-- Footer -->
        <div style="text-align: center; margin-top: 50px; padding: 20px; color: #aaa;">
            <p>MarketDeck v2.0 | Built with ❤️ untuk marketplace aggregation</p>
            <p style="font-size: 12px;">All marketplace integration issues resolved | Production ready</p>
        </div>
    </div>
</body>
</html>
