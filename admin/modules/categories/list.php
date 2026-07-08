<?php
define('ROOT_PATH', true);
// Set page title and assets
$page_title = 'Categories Management';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

// Include configuration
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

// Handle delete action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_categories_list', 'success', 'Category deleted successfully!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_categories_list', 'error', 'Failed to delete category: ' . $e->getMessage());
    }

    header('Location: list.php');
    exit();
}

// Handle status toggle
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    try {
        // Get current status
        $stmt = $pdo->prepare("SELECT status FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $category = $stmt->fetch();
        
        if ($category) {
            $new_status = $category['status'] ? 0 : 1;
            $stmt = $pdo->prepare("UPDATE categories SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $id]);
            bhcr_set_flash('admin_categories_list', 'success', 'Category status updated!');
        }
    } catch (Exception $e) {
        bhcr_set_flash('admin_categories_list', 'error', 'Failed to update status: ' . $e->getMessage());
    }

    header('Location: list.php');
    exit();
}

$flash = bhcr_get_flash('admin_categories_list');

// Fetch all categories
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY order_no, created_at DESC");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Failed to load categories: " . $e->getMessage();
    $categories = [];
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-folder me-2"></i>Categories Management</h1>
            <p>Manage all product categories</p>
        </div>
        <a href="add.php" class="btn-add">
            <i class="fas fa-plus"></i> Add New Category
        </a>
    </div>
</div>

<?php if ($flash): ?>
<div class="module-alert module-alert-<?php echo ($flash['type'] ?? '') === 'error' ? 'error' : 'success'; ?>">
    <i class="fas <?php echo ($flash['type'] ?? '') === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'; ?> me-2"></i> <?php echo htmlspecialchars($flash['message'] ?? ''); ?>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="module-alert module-alert-error">
    <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?>
</div>
<?php endif; ?>

<div class="admin-module-container">
    <div class="module-toolbar">
        <div class="module-toolbar-text">
            <span class="module-toolbar-title">Category Directory</span>
            <span class="module-toolbar-subtitle">Use the top navbar search to filter categories instantly.</span>
        </div>
        <?php if (!empty($categories)): ?>
        <div class="module-filters">
            <select class="form-control filter-status">
                <option value="">All Status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
        <?php endif; ?>
    </div>

    <!-- Categories Table -->
    <div class="table-responsive">
        <table class="admin-module-table" id="categoriesTable">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th>Category Name</th>
                    <th style="width: 100px;">Order</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 120px;">Created</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                <tr>
                    <td colspan="6">
                        <div class="module-empty-state">
                            <i class="fas fa-folder-open module-empty-state-icon"></i>
                            <p class="module-empty-state-text">No categories found</p>
                            <a href="add.php" class="btn-add">
                                <i class="fas fa-plus"></i> Add Your First Category
                            </a>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($categories as $category): ?>
                <tr>
                    <td><strong>#<?php echo $category['id']; ?></strong></td>
                    <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($category['category_name']); ?>"><?php echo htmlspecialchars($category['category_name']); ?></span></td>
                    <td><?php echo $category['order_no']; ?></td>
                    <td>
                        <a href="?toggle=<?php echo $category['id']; ?>" class="module-status module-status-<?php echo $category['status'] ? 'active' : 'inactive'; ?>">
                            <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                            <?php echo $category['status'] ? 'Active' : 'Inactive'; ?>
                        </a>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($category['created_at'])); ?></td>
                    <td>
                        <div class="module-actions">
                            <a href="edit.php?id=<?php echo $category['id']; ?>" 
                               class="btn-action btn-action-edit btn-action-icon" title="Edit category" aria-label="Edit category">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?delete=<?php echo $category['id']; ?>" 
                               class="btn-action btn-action-delete btn-action-icon" 
                               title="Delete category"
                               aria-label="Delete category"
                               onclick="return confirm('Are you sure you want to delete this category?')">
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

<script>
// Filter by status
const categoryStatusFilter = document.querySelector('.filter-status');

categoryStatusFilter?.addEventListener('change', function() {
    const status = this.value;
    const rows = document.querySelectorAll('#categoriesTable tbody tr');
    
    rows.forEach(row => {
        if (!row.querySelector('.module-actions')) return;
        
        const statusCell = row.querySelector('.module-status');
        const rowStatus = statusCell.classList.contains('module-status-active') ? '1' : '0';
        
        if (status === '' || rowStatus === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>

<?php include_once '../../includes/footer.php'; ?>
