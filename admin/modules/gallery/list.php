<?php
define('ROOT_PATH', true);
$page_title = 'Gallery Management';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$flash = bhcr_get_flash('admin_gallery_list');

// Handle Delete - directly in list.php
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // Get image to delete
        $stmt = $pdo->prepare("SELECT image_path FROM gallery_images WHERE id = ?");
        $stmt->execute([$id]);
        $image = $stmt->fetch();
        
        // Delete image file
        if ($image && !empty($image['image_path'])) {
            $upload_dir = ROOT_DIR . 'uploads/gallery/';
            $file_path = $upload_dir . basename($image['image_path']);
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM gallery_images WHERE id = ?");
        $stmt->execute([$id]);
        
        bhcr_set_flash('admin_gallery_list', 'success', 'Image deleted successfully!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_gallery_list', 'error', 'Failed to delete image.');
    }
    header('Location: list.php');
    exit();
}

// Handle Toggle Home Display - directly in list.php
if (isset($_GET['toggle_home'])) {
    $id = intval($_GET['toggle_home']);
    try {
        $stmt = $pdo->prepare("UPDATE gallery_images SET show_on_home = NOT show_on_home WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_gallery_list', 'success', 'Home display status updated!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_gallery_list', 'error', 'Failed to update status.');
    }
    header('Location: list.php');
    exit();
}

// Fetch all gallery images
try {
    $stmt = $pdo->query("SELECT * FROM gallery_images ORDER BY sort_order ASC, created_at DESC");
    $images = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Failed to load gallery images.";
    $images = [];
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-camera me-2"></i>Gallery Management</h1>
            <p>Manage all images displayed in your website gallery</p>
        </div>
        <a href="add.php" class="btn-add">
            <i class="fas fa-plus"></i> Add New Image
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
        <table class="admin-module-table">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th style="width: 120px;">Image</th>
                    <th style="width: 100px;">Show on Home</th>
                    <th style="width: 120px;">Created</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($images)): ?>
                <tr>
                    <td colspan="5">
                        <div class="module-empty-state">
                            <i class="fas fa-images module-empty-state-icon"></i>
                            <p class="module-empty-state-text">No images found</p>
                            <a href="add.php" class="btn-add">
                                <i class="fas fa-plus"></i> Add Your First Image
                            </a>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($images as $image): ?>
                <tr>
                    <td><strong>#<?php echo $image['id']; ?></strong></td>
                    <td>
                        <div class="module-image-preview">
                            <?php 
                            $img_path = $image['image_path'];
                            // Check if image is from uploads or assets
                            if (strpos($img_path, 'assets/') === 0 || strpos($img_path, 'http') === 0) {
                                $display_path = $img_path;
                            } else {
                                $display_path = BASE_URL . 'uploads/gallery/' . basename($img_path);
                            }
                            ?>
                            <img src="<?php echo $display_path; ?>" 
                                 alt="Gallery" style="max-width: 100px; max-height: 60px; object-fit: cover;">
                        </div>
                    </td>
                    <td>
                        <a href="?toggle_home=<?php echo $image['id']; ?>" class="module-status-link">
                            <span class="module-status module-status-<?php echo $image['show_on_home'] ? 'active' : 'inactive'; ?>">
                                <i class="fas <?php echo $image['show_on_home'] ? 'fa-check-circle' : 'fa-circle'; ?> me-1"></i>
                                <?php echo $image['show_on_home'] ? 'Yes' : 'No'; ?>
                            </span>
                        </a>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($image['created_at'])); ?></td>
                    <td>
                        <div class="module-actions">
                            <a href="edit.php?id=<?php echo $image['id']; ?>" 
                               class="btn-action btn-action-edit btn-action-icon" title="Edit Image">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?delete=<?php echo $image['id']; ?>" 
                               class="btn-action btn-action-delete btn-action-icon" 
                               title="Delete"
                               onclick="return confirm('Are you sure you want to delete this image?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>