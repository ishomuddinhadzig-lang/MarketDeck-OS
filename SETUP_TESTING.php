<?php
/**
 * Quick Setup & Testing Guide
 * MarketDeck v2.0 - Marketplace Integration
 */

?>
<!DOCTYPE html>
<html>
<head>
    <title>MarketDeck v2.0 - Setup & Testing Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0a0e27 0%, #1a1a2e 100%);
            color: #fff;
            padding: 30px;
        }
        .card {
            background: rgba(26, 26, 46, 0.9);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
            margin: 20px 0;
        }
        h1, h2, h3 { color: #00ffff; }
        .step {
            background: rgba(0, 255, 255, 0.05);
            border-left: 4px solid #00ffff;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        .code {
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(0, 255, 255, 0.2);
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
        }
        .url {
            background: rgba(255, 255, 0, 0.1);
            border: 1px solid rgba(255, 255, 0, 0.3);
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            margin: 10px 0;
        }
        .status-ok { color: #00ff00; }
        .status-warning { color: #ffaa00; }
        .status-error { color: #ff6b6b; }
        .btn { margin: 5px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <h1>🚀 MarketDeck v2.0 - Setup & Testing Guide</h1>
        
        <div class="card">
            <div class="card-body">
                <h2>📋 Quick Setup Checklist</h2>
                
                <div class="step">
                    <h4>Step 1: Generate Marketplace Icons</h4>
                    <p>Create SVG icons for default marketplaces and update database.</p>
                    <div class="url">http://localhost/marketdeck/setup_icons.php</div>
                    <p class="text-muted">This will create icons for: Shopee, Tokopedia, Lazada, Bukalapak, Blibli</p>
                </div>
                
                <div class="step">
                    <h4>Step 2: Login to Dashboard</h4>
                    <p>Use your test account to access the main dashboard.</p>
                    <div class="url">http://localhost/marketdeck/index.php</div>
                </div>
                
                <div class="step">
                    <h4>Step 3: Test Marketplace Integration</h4>
                    <p>Click on any marketplace to open it in a window:</p>
                    <ul>
                        <li><strong>Shopee:</strong> https://shopee.co.id</li>
                        <li><strong>Tokopedia:</strong> https://www.tokopedia.com</li>
                        <li><strong>Lazada:</strong> https://www.lazada.co.id</li>
                        <li><strong>Bukalapak:</strong> https://bukalapak.com</li>
                        <li><strong>Blibli:</strong> https://www.blibli.com</li>
                    </ul>
                </div>
                
                <div class="step">
                    <h4>Step 4: Test Navigation</h4>
                    <p>Try clicking internal links within marketplace windows:</p>
                    <ul>
                        <li>Click on categories</li>
                        <li>Click on products</li>
                        <li>Navigate between pages</li>
                        <li>Use search functionality</li>
                    </ul>
                    <p class="text-muted">Expected: Links should work without "Not Found" errors</p>
                </div>
                
                <div class="step">
                    <h4>Step 5: Test Custom Shops</h4>
                    <p>If you've added custom shops (e.g., Kyou Hobby Shop):</p>
                    <ul>
                        <li>Verify icons display correctly</li>
                        <li>Check that CSS/styling loads properly</li>
                        <li>Test navigation within the shop</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h2>🔍 Testing Checklist</h2>
                
                <table class="table table-dark">
                    <thead>
                        <tr>
                            <th>Feature</th>
                            <th>Expected Behavior</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Icon Display</td>
                            <td>All 5 default marketplace icons visible</td>
                            <td><span class="status-ok">[ ] Test</span></td>
                        </tr>
                        <tr>
                            <td>Window Opening</td>
                            <td>Clicking marketplace opens window with iframe</td>
                            <td><span class="status-ok">[ ] Test</span></td>
                        </tr>
                        <tr>
                            <td>Navigation</td>
                            <td>Can click links within marketplace without 404 errors</td>
                            <td><span class="status-ok">[ ] Test</span></td>
                        </tr>
                        <tr>
                            <td>CSS Loading</td>
                            <td>Custom shop styling displays correctly</td>
                            <td><span class="status-ok">[ ] Test</span></td>
                        </tr>
                        <tr>
                            <td>Resource Loading</td>
                            <td>Images, scripts, stylesheets load in iframe</td>
                            <td><span class="status-ok">[ ] Test</span></td>
                        </tr>
                        <tr>
                            <td>Form Submission</td>
                            <td>Forms within marketplace work correctly</td>
                            <td><span class="status-ok">[ ] Test</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h2>🛠️ Technical Details</h2>
                
                <h4>Proxy System (proxy.php)</h4>
                <div class="code">
                    <p><strong>Purpose:</strong> Load external marketplaces in iframe</p>
                    <p><strong>Method:</strong> Server-side cURL proxy with URL rewriting</p>
                    <p><strong>Features:</strong></p>
                    <ul>
                        <li>Bypasses X-Frame-Options headers</li>
                        <li>Supports multi-page navigation (FOLLOWLOCATION)</li>
                        <li>Rewrites relative URLs to absolute</li>
                        <li>Injects base tag for better URL resolution</li>
                        <li>Handles CSS/JS/image resources</li>
                    </ul>
                </div>
                
                <h4>Icon Generation (setup_icons.php)</h4>
                <div class="code">
                    <p><strong>Purpose:</strong> Create SVG icons for marketplaces</p>
                    <p><strong>Output:</strong> assets/img/shops/*.svg</p>
                    <p><strong>Customization:</strong> Edit colors and text in setup_icons.php</p>
                </div>
                
                <h4>Icon Manager (icon_manager.php)</h4>
                <div class="code">
                    <p><strong>Purpose:</strong> Manage marketplace icons</p>
                    <p><strong>Features:</strong></p>
                    <ul>
                        <li>Create SVG placeholder icons</li>
                        <li>Download real marketplace logos</li>
                        <li>List and preview current icons</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h2>🐛 Troubleshooting</h2>
                
                <h4 class="status-error">Issue: "Not Found" error in marketplace</h4>
                <div class="step">
                    <p><strong>Cause:</strong> Proxy not following redirects or relative URLs not being rewritten</p>
                    <p><strong>Solution:</strong> Ensure proxy.php has CURLOPT_FOLLOWLOCATION enabled</p>
                    <p><strong>Check:</strong> Open browser DevTools, check Network tab for proxy.php requests</p>
                </div>
                
                <h4 class="status-error">Issue: Icons not displaying</h4>
                <div class="step">
                    <p><strong>Cause:</strong> Icons not generated or database not updated</p>
                    <p><strong>Solution:</strong> Run setup_icons.php to generate SVG icons</p>
                    <p><strong>Check:</strong> Verify files exist in assets/img/shops/</p>
                </div>
                
                <h4 class="status-error">Issue: CSS not loading in custom shops</h4>
                <div class="step">
                    <p><strong>Cause:</strong> Relative URLs in stylesheet not being rewritten</p>
                    <p><strong>Solution:</strong> Check proxy.php regex patterns for CSS rewriting</p>
                    <p><strong>Check:</strong> Browser DevTools → Elements tab, look for &lt;base&gt; tag</p>
                </div>
                
                <h4 class="status-warning">Issue: Marketplace taking long to load</h4>
                <div class="step">
                    <p><strong>Cause:</strong> cURL timeout or network issues</p>
                    <p><strong>Solution:</strong> Check server logs, increase CURLOPT_TIMEOUT if needed</p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h2>📁 File Structure</h2>
                <div class="code">
                    <pre>marketdeck/
├── proxy.php              ← Server-side marketplace proxy
├── setup_icons.php        ← Setup script for icon generation
├── icon_manager.php       ← Icon management interface
├── desktop.php            ← Main dashboard
├── assets/
│   ├── css/
│   │   ├── style.css     ← Main styles
│   │   └── dashboard.css ← Dashboard specific styles
│   ├── img/
│   │   └── shops/        ← Marketplace icons
│   │       ├── shopee.svg
│   │       ├── tokopedia.svg
│   │       ├── lazada.svg
│   │       ├── bukalapak.svg
│   │       └── blibli.svg
│   └── js/
│       └── main.js       ← JavaScript utilities
├── config/
│   └── database.php      ← Database connection
└── layout/
    ├── header.php        ← Page header
    └── footer.php        ← Page footer</pre>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h2>✅ Quick Action Links</h2>
                <a href="setup_icons.php" class="btn btn-primary">Setup Icons</a>
                <a href="icon_manager.php" class="btn btn-success">Icon Manager</a>
                <a href="desktop.php" class="btn btn-info">Dashboard</a>
                <a href="index.php" class="btn btn-warning">Login</a>
            </div>
        </div>
        
        <div class="alert alert-info mt-4">
            <h4>📚 Documentation</h4>
            <p>For more information, check the following files:</p>
            <ul>
                <li>README.md - Project overview</li>
                <li>QUICKSTART.md - Quick start guide</li>
                <li>SETUP_GUIDE.md - Detailed setup instructions</li>
                <li>TROUBLESHOOTING.md - Common issues and fixes</li>
            </ul>
        </div>
    </div>
</body>
</html>
