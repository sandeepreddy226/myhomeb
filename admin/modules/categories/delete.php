<?php
define('ROOT_PATH', true);
// Include configuration
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

// Get category ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch category data
try {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $category = $stmt->fetch();
    
    if (!$category) {
        header("Location: list.php");
        exit();
    }
} catch (Exception $e) {
    bhcr_set_flash('admin_categories_list', 'error', 'Failed to load category.');
    header("Location: list.php");
    exit();
}

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);

        bhcr_set_flash('admin_categories_list', 'success', 'Category deleted successfully!');
        header("Location: list.php");
        exit();
    } catch (Exception $e) {
        bhcr_set_flash('admin_categories_list', 'error', 'Failed to delete category: ' . $e->getMessage());
        header("Location: list.php");
        exit();
    }
}

// Set page title and assets
$page_title = 'Delete Category';
$page_css = ['modules.css'];
include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-trash-alt me-2"></i>Delete Category</h1>
            <p>Are you sure you want to delete this category?</p>
        </div>
        <a href="list.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<div class="admin-module-form">
    <div class="module-alert module-alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Warning:</strong> This action cannot be undone. The category will be permanently deleted.
    </div>
    
    <div class="card mb-4">
        <div class="card-body">
            <h5><?php echo htmlspecialchars($category['category_name']); ?></h5>
            <div class="row mt-3">
                <div class="col-md-4">
                    <small class="text-muted">Display Order:</small>
                    <p><?php echo $category['order_no']; ?></p>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">Status:</small>
                    <p>
                        <span class="module-status module-status-<?php echo $category['status'] ? 'active' : 'inactive'; ?>">
                            <?php echo $category['status'] ? 'Active' : 'Inactive'; ?>
                        </span>
                    </p>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">Created:</small>
                    <p><?php echo date('M d, Y', strtotime($category['created_at'])); ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <form method="POST">
        <div class="form-actions">
            <button type="submit" class="btn-submit" style="background: #ef4444; border-color: #ef4444;">
                <i class="fas fa-trash me-2"></i> Yes, Delete Category
            </button>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-times me-2"></i> No, Cancel
            </a>
        </div>
    </form>
</div>

<?php include_once '../../includes/footer.php'; ?>
