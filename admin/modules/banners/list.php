<?php
define('ROOT_PATH', true);
$page_title = 'Banners Management';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$flash = bhcr_get_flash('admin_banners_list');

// Handle Delete - directly in list.php
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // Get image to delete
        $stmt = $pdo->prepare("SELECT image FROM banners WHERE id = ?");
        $stmt->execute([$id]);
        $banner = $stmt->fetch();
        
        // Delete image file
        if ($banner && !empty($banner['image'])) {
            $upload_dir = ROOT_DIR . 'uploads/banners/';
            if (file_exists($upload_dir . $banner['image'])) {
                unlink($upload_dir . $banner['image']);
            }
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM banners WHERE id = ?");
        $stmt->execute([$id]);
        
        bhcr_set_flash('admin_banners_list', 'success', 'Banner deleted successfully!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_banners_list', 'error', 'Failed to delete banner.');
    }
    header('Location: list.php');
    exit();
}

// Handle Toggle Status - directly in list.php
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    try {
        $stmt = $pdo->prepare("UPDATE banners SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_banners_list', 'success', 'Banner status updated!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_banners_list', 'error', 'Failed to update status.');
    }
    header('Location: list.php');
    exit();
}

// Fetch all banners
try {
    $stmt = $pdo->query("SELECT * FROM banners ORDER BY sort_order ASC, created_at DESC");
    $banners = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Failed to load banners.";
    $banners = [];
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-images me-2"></i>Banners Management</h1>
            <p>Manage all banner images displayed on your website homepage</p>
        </div>
        <a href="add.php" class="btn-add">
            <i class="fas fa-plus"></i> Add New Banner
        </a>
    </div>
</div>

<?php if ($flash): ?>
<div class="module-alert module-alert-<?php echo ($flash['type'] ?? '') === 'error' ? 'error' : 'success'; ?>">
    <i class="fas <?php echo ($flash['type'] ?? '') === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'; ?> me-2"></i> 
    <?php echo htmlspecialchars($flash['message'] ?? ''); ?>
</div>
<?php endif; ?>

<div class="admin-module-container">
    <div class="table-responsive">
        <form method="POST" id="orderForm">
            <table class="admin-module-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">ID</th>
                        <th style="width: 80px;">Image</th>
                        <th>Title</th>
                        <th>Sub Title</th>
                        <th style="width: 100px;">Order</th>
                        <th style="width: 100px;">Status</th>
                        <th style="width: 120px;">Created</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($banners)): ?>
                    <tr>
                        <td colspan="8">
                            <div class="module-empty-state">
                                <i class="fas fa-images module-empty-state-icon"></i>
                                <p class="module-empty-state-text">No banners found</p>
                                <a href="add.php" class="btn-add">
                                    <i class="fas fa-plus"></i> Add Your First Banner
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($banners as $banner): ?>
                    <tr>
                        <td><strong>#<?php echo $banner['id']; ?></strong></td>
                        <td>
                            <div class="module-image-preview">
                                <?php if (!empty($banner['image'])): ?>
                                <img src="<?php echo BASE_URL; ?>uploads/banners/<?php echo htmlspecialchars($banner['image']); ?>" 
                                     alt="Banner" style="max-width: 80px; max-height: 50px; object-fit: cover;">
                                <?php else: ?>
                                <div class="module-image-preview-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td><strong><?php echo htmlspecialchars($banner['title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($banner['sub_title'] ?? ''); ?></td>
                        <td><?php echo (int) $banner['sort_order']; ?></td>
                        <td>
                            <a href="?toggle=<?php echo $banner['id']; ?>" class="module-status-link">
                                <span class="module-status module-status-<?php echo $banner['is_active'] ? 'active' : 'inactive'; ?>">
                                    <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                    <?php echo $banner['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </a>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($banner['created_at'])); ?></td>
                        <td>
                            <div class="module-actions">
                                <a href="edit.php?id=<?php echo $banner['id']; ?>" 
                                   class="btn-action btn-action-edit btn-action-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $banner['id']; ?>" 
                                   class="btn-action btn-action-delete btn-action-icon" 
                                   title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this banner?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </form>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
