<?php
/**
 * MarketDeck v2.0 - Quick Start
 * First-time setup wizard
 */
?>
<!DOCTYPE html>
<html>
<head>
    <title>MarketDeck v2.0 - Quick Start Wizard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0a0e27 0%, #1a1a2e 100%);
            color: #fff;
            padding: 30px 0;
            min-height: 100vh;
        }
        .wizard-container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(26, 26, 46, 0.9);
            border: 1px solid rgba(0, 255, 255, 0.3);
            border-radius: 15px;
            overflow: hidden;
        }
        .wizard-header {
            background: linear-gradient(135deg, #00ffff 0%, #0099ff 100%);
            color: #000;
            padding: 30px;
            text-align: center;
        }
        .wizard-body {
            padding: 40px;
        }
        .step {
            display: none;
        }
        .step.active {
            display: block;
        }
        .step-number {
            background: #00ffff;
            color: #000;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
        }
        .step-title {
            font-size: 24px;
            color: #00ffff;
            margin: 20px 0;
        }
        .step-desc {
            color: #aaa;
            margin: 15px 0;
            line-height: 1.6;
        }
        .step-content {
            margin: 30px 0;
        }
        .action-list {
            list-style: none;
            padding: 0;
        }
        .action-list li {
            padding: 15px;
            background: rgba(0, 255, 255, 0.05);
            border-left: 3px solid #00ffff;
            margin: 10px 0;
            border-radius: 5px;
        }
        .action-list strong {
            color: #00ffff;
        }
        .btn-next, .btn-prev {
            margin: 10px 5px;
        }
        .progress-bar-custom {
            background: #00ffff;
            height: 4px;
            margin: 0;
        }
        .status-complete {
            color: #00ff00;
        }
        .status-pending {
            color: #ffaa00;
        }
        .code-block {
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(0, 255, 255, 0.2);
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 12px;
            overflow-x: auto;
            margin: 15px 0;
        }
        .feature-box {
            background: rgba(0, 255, 255, 0.1);
            border: 1px solid rgba(0, 255, 255, 0.3);
            padding: 15px;
            border-radius: 10px;
            margin: 10px 0;
        }
        .feature-box strong {
            color: #00ffff;
        }
    </style>
</head>
<body>
    <div class="wizard-container">
        <div class="wizard-header">
            <h1>🚀 MarketDeck v2.0 Quick Start</h1>
            <p>Set up your marketplace aggregator in 5 simple steps</p>
            <div class="progress-bar-custom" style="width: 20%;"></div>
        </div>
        
        <div class="wizard-body">
            <!-- Step 1: Welcome -->
            <div class="step active">
                <div style="display: flex; align-items: center;">
                    <div class="step-number">1</div>
                    <div class="step-title">Welcome to MarketDeck!</div>
                </div>
                
                <div class="step-desc">
                    MarketDeck OS is a powerful marketplace aggregator that lets you browse multiple Indonesian marketplaces in a single desktop-like interface.
                </div>
                
                <div class="step-content">
                    <h5>✨ What's New in v2.0?</h5>
                    <div class="feature-box">
                        <strong>✅ Fixed Marketplace Navigation</strong><br>
                        Navigate within marketplace windows without errors
                    </div>
                    <div class="feature-box">
                        <strong>✅ Professional Icons</strong><br>
                        5 default marketplaces now have beautiful brand icons
                    </div>
                    <div class="feature-box">
                        <strong>✅ Better CSS Support</strong><br>
                        Custom shops display with proper styling
                    </div>
                </div>
                
                <div style="text-align: right;">
                    <button class="btn btn-primary" onclick="nextStep()">Get Started →</button>
                </div>
            </div>
            
            <!-- Step 2: System Check -->
            <div class="step">
                <div style="display: flex; align-items: center;">
                    <div class="step-number">2</div>
                    <div class="step-title">System Check</div>
                </div>
                
                <div class="step-desc">
                    Let's verify your system is properly set up.
                </div>
                
                <div class="step-content">
                    <a href="system_check.php" class="btn btn-info" target="_blank">
                        🔍 Run System Check
                    </a>
                    
                    <div style="margin-top: 20px; padding: 15px; background: rgba(0, 255, 255, 0.05); border-radius: 5px;">
                        <strong>What this checks:</strong>
                        <ul style="margin: 10px 0;">
                            <li>Required files exist</li>
                            <li>Required directories exist</li>
                            <li>Database connection</li>
                            <li>Marketplace icons</li>
                        </ul>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; margin-top: 30px;">
                    <button class="btn btn-secondary" onclick="prevStep()">← Back</button>
                    <button class="btn btn-primary" onclick="nextStep()">Continue →</button>
                </div>
            </div>
            
            <!-- Step 3: Generate Icons -->
            <div class="step">
                <div style="display: flex; align-items: center;">
                    <div class="step-number">3</div>
                    <div class="step-title">Generate Marketplace Icons</div>
                </div>
                
                <div class="step-desc">
                    Create beautiful SVG icons for default marketplaces.
                </div>
                
                <div class="step-content">
                    <a href="setup_icons.php" class="btn btn-success btn-lg" target="_blank">
                        🎨 Generate Icons Now
                    </a>
                    
                    <div style="margin-top: 20px;">
                        <h6>This will create icons for:</h6>
                        <ul class="action-list">
                            <li>🛍️ <strong>Shopee</strong> - #EE4D2D</li>
                            <li>🛍️ <strong>Tokopedia</strong> - #008C45</li>
                            <li>🛍️ <strong>Lazada</strong> - #0066CC</li>
                            <li>🛍️ <strong>Bukalapak</strong> - #FF5722</li>
                            <li>🛍️ <strong>Blibli</strong> - #FF6600</li>
                        </ul>
                    </div>
                    
                    <div style="margin-top: 15px; padding: 15px; background: rgba(255, 165, 0, 0.1); border-radius: 5px;">
                        <strong>⏱️ Takes ~30 seconds</strong><br>
                        Creates SVG files in assets/img/shops/ and updates database
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; margin-top: 30px;">
                    <button class="btn btn-secondary" onclick="prevStep()">← Back</button>
                    <button class="btn btn-primary" onclick="nextStep()">Next →</button>
                </div>
            </div>
            
            <!-- Step 4: Test Setup -->
            <div class="step">
                <div style="display: flex; align-items: center;">
                    <div class="step-number">4</div>
                    <div class="step-title">Test Your Setup</div>
                </div>
                
                <div class="step-desc">
                    Now let's test if everything is working correctly.
                </div>
                
                <div class="step-content">
                    <h6>Quick Testing Steps:</h6>
                    <ul class="action-list">
                        <li>
                            <strong>Step 1:</strong> Login to your account
                            <br><a href="index.php" class="text-light">Go to Login →</a>
                        </li>
                        <li>
                            <strong>Step 2:</strong> Check if marketplace icons visible
                        </li>
                        <li>
                            <strong>Step 3:</strong> Click a marketplace (e.g., Shopee)
                        </li>
                        <li>
                            <strong>Step 4:</strong> Try clicking links within marketplace
                        </li>
                        <li>
                            <strong>Step 5:</strong> Test custom shop if you have one
                        </li>
                    </ul>
                    
                    <div style="margin-top: 15px; padding: 15px; background: rgba(0, 255, 0, 0.05); border-radius: 5px;">
                        <strong>✅ Expected Results:</strong>
                        <ul style="margin: 10px 0;">
                            <li>Icons display with correct colors</li>
                            <li>Windows open and close smoothly</li>
                            <li>Navigation works (no "Not Found" errors)</li>
                            <li>CSS styling displays correctly</li>
                        </ul>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; margin-top: 30px;">
                    <button class="btn btn-secondary" onclick="prevStep()">← Back</button>
                    <button class="btn btn-primary" onclick="nextStep()">Next →</button>
                </div>
            </div>
            
            <!-- Step 5: Guides & Documentation -->
            <div class="step">
                <div style="display: flex; align-items: center;">
                    <div class="step-number">5</div>
                    <div class="step-title">Guides & Documentation</div>
                </div>
                
                <div class="step-desc">
                    Access comprehensive guides and documentation for advanced usage.
                </div>
                
                <div class="step-content">
                    <h6>📚 Available Resources:</h6>
                    
                    <ul class="action-list">
                        <li>
                            <strong>📋 SETUP_TESTING.php</strong>
                            <br>Interactive setup and testing guide
                            <br><a href="SETUP_TESTING.php" class="text-light">Open Guide →</a>
                        </li>
                        <li>
                            <strong>📊 MARKETPLACE_FIX_GUIDE.md</strong>
                            <br>Technical details about improvements and fixes
                            <br><span class="text-muted">(Check README section in dashboard)</span>
                        </li>
                        <li>
                            <strong>🔍 system_check.php</strong>
                            <br>Verify system components and troubleshoot issues
                            <br><a href="system_check.php" class="text-light">Run Check →</a>
                        </li>
                        <li>
                            <strong>🛠️ icon_manager.php</strong>
                            <br>Manage marketplace icons and create new ones
                            <br><a href="icon_manager.php" class="text-light">Open Manager →</a>
                        </li>
                    </ul>
                    
                    <div style="margin-top: 20px; padding: 15px; background: rgba(0, 255, 0, 0.05); border-radius: 5px;">
                        <strong>🎉 You're All Set!</strong><br>
                        You're ready to use MarketDeck v2.0. Enjoy browsing multiple marketplaces in one place!
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; margin-top: 30px;">
                    <button class="btn btn-secondary" onclick="prevStep()">← Back</button>
                    <a href="desktop.php" class="btn btn-success btn-lg">Go to Dashboard →</a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let currentStep = 1;
        const totalSteps = 5;
        
        function showStep(n) {
            const steps = document.querySelectorAll('.step');
            
            if (n > totalSteps) {
                n = totalSteps;
            }
            if (n < 1) {
                n = 1;
            }
            
            steps.forEach(step => step.classList.remove('active'));
            steps[n - 1].classList.add('active');
            
            // Update progress bar
            const progress = (n / totalSteps) * 100;
            const progressBar = document.querySelector('.progress-bar-custom');
            progressBar.style.width = progress + '%';
            
            currentStep = n;
        }
        
        function nextStep() {
            showStep(currentStep + 1);
            window.scrollTo(0, 0);
        }
        
        function prevStep() {
            showStep(currentStep - 1);
            window.scrollTo(0, 0);
        }
        
        // Initialize
        showStep(1);
    </script>
</body>
</html>
