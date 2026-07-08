<?php
define('ROOT_PATH', true);
$page_title = 'Testimonials Management';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$flash = bhcr_get_flash('admin_testimonials_list');

// Handle Delete - directly in list.php
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // Get image to delete
        $stmt = $pdo->prepare("SELECT image FROM testimonials WHERE id = ?");
        $stmt->execute([$id]);
        $testimonial = $stmt->fetch();
        
        // Delete image file
        if ($testimonial && !empty($testimonial['image'])) {
            $upload_dir = ROOT_DIR . 'uploads/testimonials/';
            if (file_exists($upload_dir . $testimonial['image'])) {
                unlink($upload_dir . $testimonial['image']);
            }
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->execute([$id]);
        
        bhcr_set_flash('admin_testimonials_list', 'success', 'Testimonial deleted successfully!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_testimonials_list', 'error', 'Failed to delete testimonial.');
    }
    header('Location: list.php');
    exit();
}

// Handle Toggle Status - directly in list.php
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    try {
        $stmt = $pdo->prepare("UPDATE testimonials SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_testimonials_list', 'success', 'Testimonial status updated!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_testimonials_list', 'error', 'Failed to update status.');
    }
    header('Location: list.php');
    exit();
}

// Fetch all testimonials
try {
    $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY sort_order ASC, created_at DESC");
    $testimonials = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Failed to load testimonials.";
    $testimonials = [];
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-star me-2"></i>Testimonials Management</h1>
            <p>Manage all testimonials displayed on your website</p>
        </div>
        <a href="add.php" class="btn-add">
            <i class="fas fa-plus"></i> Add New Testimonial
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
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Rating</th>
                        <th style="width: 100px;">Order</th>
                        <th style="width: 100px;">Status</th>
                        <th style="width: 120px;">Created</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($testimonials)): ?>
                    <tr>
                        <td colspan="9">
                            <div class="module-empty-state">
                                <i class="fas fa-star module-empty-state-icon"></i>
                                <p class="module-empty-state-text">No testimonials found</p>
                                <a href="add.php" class="btn-add">
                                    <i class="fas fa-plus"></i> Add Your First Testimonial
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($testimonials as $testimonial): ?>
                    <tr>
                        <td><strong>#<?php echo $testimonial['id']; ?></strong></td>
                        <td>
                            <div class="module-image-preview">
                                <?php if (!empty($testimonial['image'])): ?>
                                <img src="<?php echo BASE_URL; ?>uploads/testimonials/<?php echo htmlspecialchars($testimonial['image']); ?>" 
                                     alt="Testimonial" style="max-width: 60px; max-height: 60px; border-radius: 50%; object-fit: cover;">
                                <?php else: ?>
                                <div class="module-image-preview-placeholder" style="border-radius: 50%;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td><strong><?php echo htmlspecialchars($testimonial['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($testimonial['designation']); ?></td>
                        <td>
                            <span class="module-rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i <= $testimonial['rating'] ? 'text-warning' : 'text-muted'; ?>" style="color: <?php echo $i <= $testimonial['rating'] ? '#f59e0b' : '#d1d5db'; ?>;"></i>
                                <?php endfor; ?>
                            </span>
                        </td>
                        <td><?php echo (int) $testimonial['sort_order']; ?></td>
                        <td>
                            <a href="?toggle=<?php echo $testimonial['id']; ?>" class="module-status-link">
                                <span class="module-status module-status-<?php echo $testimonial['is_active'] ? 'active' : 'inactive'; ?>">
                                    <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                    <?php echo $testimonial['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </a>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($testimonial['created_at'])); ?></td>
                        <td>
                            <div class="module-actions">
                                <a href="edit.php?id=<?php echo $testimonial['id']; ?>" 
                                   class="btn-action btn-action-edit btn-action-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $testimonial['id']; ?>" 
                                   class="btn-action btn-action-delete btn-action-icon" 
                                   title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this testimonial?')">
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
