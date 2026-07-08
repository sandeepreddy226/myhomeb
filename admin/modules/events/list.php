<?php
define('ROOT_PATH', true);
$page_title = 'Events Management';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$flash = bhcr_get_flash('admin_events_list');

// Handle Delete - directly in list.php
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        // Get image to delete
        $stmt = $pdo->prepare("SELECT image FROM events WHERE id = ?");
        $stmt->execute([$id]);
        $event = $stmt->fetch();
        
        // Delete image file
        if ($event && !empty($event['image'])) {
            $upload_dir = ROOT_DIR . 'uploads/events/';
            if (file_exists($upload_dir . $event['image'])) {
                unlink($upload_dir . $event['image']);
            }
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
        $stmt->execute([$id]);
        
        bhcr_set_flash('admin_events_list', 'success', 'Event deleted successfully!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_events_list', 'error', 'Failed to delete event.');
    }
    header('Location: list.php');
    exit();
}

// Handle Toggle Status - directly in list.php
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    try {
        $stmt = $pdo->prepare("UPDATE events SET status = NOT status WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_events_list', 'success', 'Event status updated!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_events_list', 'error', 'Failed to update status.');
    }
    header('Location: list.php');
    exit();
}

// Handle Toggle Featured - directly in list.php
if (isset($_GET['featured'])) {
    $id = intval($_GET['featured']);
    try {
        $stmt = $pdo->prepare("UPDATE events SET is_featured = NOT is_featured WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_events_list', 'success', 'Featured status updated!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_events_list', 'error', 'Failed to update featured status.');
    }
    header('Location: list.php');
    exit();
}

// Fetch all events
try {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC");
    $events = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Failed to load events.";
    $events = [];
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-calendar-days me-2"></i>Events Management</h1>
            <p>Manage all events displayed on your website</p>
        </div>
        <a href="add.php" class="btn-add">
            <i class="fas fa-plus"></i> Add New Event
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
                    <th>Date</th>
                    <th>Location</th>
                    <th style="width: 80px;">Featured</th>
                    <th style="width: 80px;">Status</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($events)): ?>
                <tr>
                    <td colspan="9">
                        <div class="module-empty-state">
                            <i class="fas fa-calendar-plus module-empty-state-icon"></i>
                            <p class="module-empty-state-text">No events found</p>
                            <a href="add.php" class="btn-add">
                                <i class="fas fa-plus"></i> Add Your First Event
                            </a>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($events as $event): ?>
                <tr>
                    <td><strong>#<?php echo $event['id']; ?></strong></td>
                    <td>
                        <div class="module-image-preview">
                            <?php if (!empty($event['image'])): ?>
                            <img src="<?php echo BASE_URL; ?>uploads/events/<?php echo htmlspecialchars($event['image']); ?>" 
                                 alt="Event" style="max-width: 60px; max-height: 40px; object-fit: cover;">
                            <?php else: ?>
                            <div class="module-image-preview-placeholder">
                                <i class="fas fa-image"></i>
                            </div>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><strong><?php echo htmlspecialchars($event['event_title']); ?></strong></td>
                    <td><span class="module-badge"><?php echo htmlspecialchars($event['event_category']); ?></span></td>
                    <td><?php echo date('M d, Y', strtotime($event['event_date'])); ?></td>
                    <td><?php echo htmlspecialchars($event['location']); ?></td>
                    <td>
                        <a href="?featured=<?php echo $event['id']; ?>" class="module-status-link">
                            <span class="module-status module-status-<?php echo $event['is_featured'] ? 'active' : 'inactive'; ?>">
                                <?php echo $event['is_featured'] ? '★' : '☆'; ?>
                            </span>
                        </a>
                    </td>
                    <td>
                        <a href="?toggle=<?php echo $event['id']; ?>" class="module-status-link">
                            <span class="module-status module-status-<?php echo $event['status'] ? 'active' : 'inactive'; ?>">
                                <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                <?php echo $event['status'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </a>
                    </td>
                    <td>
                        <div class="module-actions">
                            <a href="edit.php?id=<?php echo $event['id']; ?>" 
                               class="btn-action btn-action-edit btn-action-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?delete=<?php echo $event['id']; ?>" 
                               class="btn-action btn-action-delete btn-action-icon" 
                               title="Delete"
                               onclick="return confirm('Are you sure you want to delete this event?')">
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