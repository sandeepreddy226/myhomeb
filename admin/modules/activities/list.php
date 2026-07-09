<?php
define('ROOT_PATH', true);
$page_title = 'Activities Management';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$flash = bhcr_get_flash('admin_activities_list');

// Handle Delete - directly in list.php
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // Get image to delete
        $stmt = $pdo->prepare("SELECT image FROM activities WHERE id = ?");
        $stmt->execute([$id]);
        $activity = $stmt->fetch();
        
        // Delete image file
        if ($activity && !empty($activity['image'])) {
            $upload_dir = ROOT_DIR . 'uploads/activities/';
            if (file_exists($upload_dir . $activity['image'])) {
                unlink($upload_dir . $activity['image']);
            }
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM activities WHERE id = ?");
        $stmt->execute([$id]);
        
        bhcr_set_flash('admin_activities_list', 'success', 'Activity deleted successfully!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_activities_list', 'error', 'Failed to delete activity.');
    }
    header('Location: list.php');
    exit();
}

// Handle Toggle Status - directly in list.php
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    try {
        $stmt = $pdo->prepare("UPDATE activities SET status = NOT status WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_activities_list', 'success', 'Activity status updated!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_activities_list', 'error', 'Failed to update status.');
    }
    header('Location: list.php');
    exit();
}

// Handle Toggle Featured - directly in list.php
if (isset($_GET['featured'])) {
    $id = intval($_GET['featured']);
    try {
        $stmt = $pdo->prepare("UPDATE activities SET is_featured = NOT is_featured WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_activities_list', 'success', 'Featured status updated!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_activities_list', 'error', 'Failed to update featured status.');
    }
    header('Location: list.php');
    exit();
}

// Fetch all activities
try {
    $stmt = $pdo->query("SELECT * FROM activities ORDER BY sort_order ASC, created_at DESC");
    $activities = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Failed to load activities.";
    $activities = [];
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-hand-holding-heart me-2"></i>Activities Management</h1>
            <p>Manage all activities and initiatives displayed on your website</p>
        </div>
        <a href="add.php" class="btn-add">
            <i class="fas fa-plus"></i> Add New Activity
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
                        <th style="width: 80px;">Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th style="width: 100px;">Order</th>
                        <th style="width: 80px;">Featured</th>
                        <th style="width: 100px;">Status</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($activities)): ?>
                    <tr>
                        <td colspan="9">
                            <div class="module-empty-state">
                                <i class="fas fa-hand-holding-heart module-empty-state-icon"></i>
                                <p class="module-empty-state-text">No activities found</p>
                                <a href="add.php" class="btn-add">
                                    <i class="fas fa-plus"></i> Add Your First Activity
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($activities as $activity): ?>
                    <tr>
                        <td><strong>#<?php echo $activity['id']; ?></strong></td>
                        <td>
                            <div class="module-image-preview">
                                <?php if (!empty($activity['image'])): ?>
                                <img src="<?php echo BASE_URL; ?>uploads/activities/<?php echo htmlspecialchars($activity['image']); ?>" 
                                     alt="Activity" style="max-width: 80px; max-height: 50px; object-fit: cover;">
                                <?php else: ?>
                                <div class="module-image-preview-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td><strong><?php echo htmlspecialchars($activity['activity_title']); ?></strong></td>
                        <td><span class="module-badge"><?php echo htmlspecialchars($activity['activity_category']); ?></span></td>
                        <td><?php echo htmlspecialchars(mb_strimwidth($activity['description'] ?? '', 0, 80, '...')); ?></td>
                        <td><?php echo (int) $activity['sort_order']; ?></td>
                        <td>
                            <a href="?featured=<?php echo $activity['id']; ?>" class="module-status-link">
                                <span class="module-status module-status-<?php echo $activity['is_featured'] ? 'active' : 'inactive'; ?>">
                                    <?php echo $activity['is_featured'] ? '★' : '☆'; ?>
                                </span>
                            </a>
                        </td>
                        <td>
                            <a href="?toggle=<?php echo $activity['id']; ?>" class="module-status-link">
                                <span class="module-status module-status-<?php echo $activity['status'] ? 'active' : 'inactive'; ?>">
                                    <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                    <?php echo $activity['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </a>
                        </td>
                        <td>
                            <div class="module-actions">
                                <a href="edit.php?id=<?php echo $activity['id']; ?>" 
                                   class="btn-action btn-action-edit btn-action-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $activity['id']; ?>" 
                                   class="btn-action btn-action-delete btn-action-icon" 
                                   title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this activity?')">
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
