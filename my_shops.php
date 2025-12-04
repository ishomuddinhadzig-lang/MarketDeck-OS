<?php
session_start();
require_once 'config/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil toko milik user
$my_shops = query("SELECT * FROM shops WHERE user_id = $user_id ORDER BY created_at DESC");

$page_title = 'My Shops';
$custom_css = 'assets/css/dashboard.css';
$custom_js = 'assets/js/main.js';
?>
<?php include 'layout/header.php'; ?>

    <div class="container mt-5 mb-5">
        <div class="page-header animate-slide-in">
            <div class="d-flex justify-content-between align-items-center">
                <h1>🏪 My Shops</h1>
                <a href="desktop.php" class="btn btn-primary">← Back to Desktop</a>
            </div>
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

        <?php if (empty($my_shops)): ?>
            <div class="card">
                <div class="card-body">
                    <div class="empty-state">
                        <div style="font-size: 80px; margin-bottom: 20px;">🏪</div>
                        <h3>No Shops Yet</h3>
                        <p>You haven't added any shops yet. Start by creating your first shop!</p>
                        <a href="desktop.php" class="btn btn-primary mt-3">+ Add New Shop</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($my_shops as $shop): ?>
                    <div class="col-md-12 mb-3">
                        <div class="shop-card">
                            <img src="assets/img/shops/<?= $shop['icon_image'] ?>" 
                                 class="shop-icon-large" 
                                 onerror="this.src='assets/img/shops/default-shop.png'">
                            <div class="shop-details">
                                <h5><?= htmlspecialchars($shop['name']) ?></h5>
                                <div class="shop-url" title="<?= $shop['url_link'] ?>">
                                    🔗 <?= htmlspecialchars(substr($shop['url_link'], 0, 60)) ?><?= strlen($shop['url_link']) > 60 ? '...' : '' ?>
                                </div>
                                <div class="mb-3">
                                    <?php if ($shop['status'] == 'pending'): ?>
                                        <span class="badge bg-warning">⏳ Pending Approval</span>
                                    <?php elseif ($shop['status'] == 'approved'): ?>
                                        <span class="badge bg-success">✓ Approved</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">✗ Rejected</span>
                                    <?php endif; ?>
                                    <small class="text-white-50">Added <?= date('d M Y', strtotime($shop['created_at'])) ?></small>
                                </div>
                                <div>
                                    <a href="<?= $shop['url_link'] ?>" target="_blank" class="btn btn-sm btn-outline-cyan me-2">
                                        🔗 Visit
                                    </a>
                                    <button onclick="editShop(<?= $shop['id'] ?>)" class="btn btn-sm btn-warning me-2">
                                        ✏️ Edit
                                    </button>
                                    <button onclick="deleteShop(<?= $shop['id'] ?>, '<?= htmlspecialchars($shop['name']) ?>')" class="btn btn-sm btn-danger">
                                        🗑️ Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal Edit Shop -->
    <div class="modal fade" id="editShopModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">✏️ Edit Shop</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="process_edit_shop.php" method="POST" enctype="multipart/form-data" onsubmit="setButtonLoading('.btn-edit-shop')">
                    <input type="hidden" name="shop_id" id="edit_shop_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Shop Name</label>
                            <input type="text" class="form-control" name="name" id="edit_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Website URL</label>
                            <input type="url" class="form-control" name="url_link" id="edit_url" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Shop Icon (Optional)</label>
                            <input type="file" class="form-control" name="icon" accept="image/*" onchange="validateImageFile(this.files[0])">
                            <small class="text-white-50">Leave empty to keep current icon (Max 2MB)</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-edit-shop">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function editShop(shopId) {
            fetch('get_shop_data.php?id=' + shopId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('edit_shop_id').value = data.data.id;
                        document.getElementById('edit_name').value = data.data.name;
                        document.getElementById('edit_url').value = data.data.url_link;
                        new bootstrap.Modal(document.getElementById('editShopModal')).show();
                    } else {
                        showToast('Failed to load shop data', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Error loading shop data', 'danger');
                });
        }

        function deleteShop(shopId, shopName) {
            confirmAction(
                `Are you sure you want to delete "${shopName}"? This action cannot be undone.`,
                function() {
                    window.location.href = 'process_delete_shop.php?id=' + shopId;
                }
            );
        }

        function validateImageFile(file) {
            if (!file) return;
            
            const maxSize = 2 * 1024 * 1024;
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            
            if (file.size > maxSize) {
                showToast(`File size exceeds 2MB limit. Current: ${(file.size / 1024 / 1024).toFixed(2)}MB`, 'danger');
                return false;
            }
            
            if (!allowedTypes.includes(file.type)) {
                showToast('Only JPG, PNG, GIF, or WebP images are allowed', 'danger');
                return false;
            }
            
            return true;
        }
    </script>

<?php include 'layout/footer.php'; ?>
