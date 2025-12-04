<?php
session_start();
require_once 'config/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user = queryOne("SELECT * FROM users WHERE id = $user_id");

// Hitung statistik
$user_shops = query("SELECT COUNT(*) as count FROM shops WHERE user_id = $user_id");
$user_clicks = query("SELECT COUNT(*) as count FROM activity_logs WHERE user_id = $user_id");
$total_shops = $user_shops[0]['count'] ?? 0;
$total_clicks = $user_clicks[0]['count'] ?? 0;

$page_title = 'Profile Settings';
$custom_css = 'assets/css/dashboard.css';
$custom_js = 'assets/js/main.js';
?>
<?php include 'layout/header.php'; ?>

<style>
    </style>

    <div class="container mt-5 mb-5">
        <div class="page-header animate-slide-in">
            <img src="assets/img/avatars/<?= $user['avatar'] ?>" 
                 class="profile-avatar" 
                 onerror="this.src='assets/img/avatars/default.png'">
            <h1>👤 Profile Settings</h1>
            <p class="text-white-50 mb-0">@<?= $user['username'] ?></p>
            <small class="text-white-50">Member since <?= date('d M Y', strtotime($user['created_at'])) ?></small>
        </div>

        <!-- Alerts -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show animate-slide-in">
                ✓ <?= $_SESSION['success']; ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show animate-slide-in">
                ✗ <?= $_SESSION['error']; ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="stat-card">
                    <div style="font-size: 32px; margin: 10px 0; color: #00ffff;">📦</div>
                    <div class="stat-value"><?= $total_shops ?></div>
                    <div class="stat-label">Total Shops</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <div style="font-size: 32px; margin: 10px 0; color: #00ffff;">👆</div>
                    <div class="stat-value"><?= $total_clicks ?></div>
                    <div class="stat-label">Total Clicks</div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <!-- Update Avatar -->
                <div class="card">
                    <div class="card-header">
                        🖼️ Update Avatar
                    </div>
                    <div class="card-body">
                        <form action="process_update_avatar.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Choose New Avatar</label>
                                <input type="file" class="form-control" name="avatar" accept="image/*" required onchange="validateImageFile(this.files[0])">
                                <small class="text-white-50">Max 2MB - JPG, PNG, GIF, WebP</small>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Update Avatar</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <!-- Change Password -->
                <div class="card">
                    <div class="card-header">
                        🔒 Change Password
                    </div>
                    <div class="card-body">
                        <form action="process_change_password.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" class="form-control" name="current_password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control" name="new_password" required minlength="6">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="confirm_password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Change Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Info -->
        <div class="card mt-4">
            <div class="card-header">
                ℹ️ Account Information
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div>
                        <strong class="text-cyan">Username</strong><br>
                        <span class="text-white-50"><?= htmlspecialchars($user['username']) ?></span>
                    </div>
                    <div>
                        <strong class="text-cyan">Role</strong><br>
                        <span class="badge bg-info"><?= ucfirst($user['role']) ?></span>
                    </div>
                    <div>
                        <strong class="text-cyan">Registered</strong><br>
                        <span class="text-white-50"><?= date('d M Y, H:i', strtotime($user['created_at'])) ?></span>
                    </div>
                    <div>
                        <strong class="text-cyan">Account Status</strong><br>
                        <span class="badge bg-success">Active</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="desktop.php" class="btn btn-primary">← Back to Desktop</a>
        </div>
    </div>

    <script>
        function validateImageFile(file) {
            if (!file) return;
            
            const maxSize = 2 * 1024 * 1024; // 2MB
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            
            if (file.size > maxSize) {
                showToast('File size exceeds 2MB limit', 'danger');
                return false;
            }
            
            if (!allowedTypes.includes(file.type)) {
                showToast('Only JPG, PNG, GIF, or WebP images are allowed', 'danger');
                return false;
            }
            
            showToast('File validation passed', 'success');
            return true;
        }
    </script>

<?php include 'layout/footer.php'; ?>