<?php
define('ROOT_PATH', true);
$page_title = 'Donations Management';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$flash = bhcr_get_flash('admin_donations_list');

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM donations WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_donations_list', 'success', 'Donation deleted successfully!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_donations_list', 'error', 'Failed to delete donation.');
    }
    header('Location: list.php');
    exit();
}

// Handle Mark as Read
if (isset($_GET['read'])) {
    $id = intval($_GET['read']);
    try {
        $stmt = $pdo->prepare("UPDATE donations SET is_read = 1 WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_donations_list', 'success', 'Donation marked as read!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_donations_list', 'error', 'Failed to update status.');
    }
    header('Location: list.php');
    exit();
}

// Handle Status Update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];
    $allowed_status = ['success', 'failed', 'pending'];
    
    if (in_array($status, $allowed_status)) {
        try {
            $stmt = $pdo->prepare("UPDATE donations SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            bhcr_set_flash('admin_donations_list', 'success', 'Donation status updated!');
        } catch (Exception $e) {
            bhcr_set_flash('admin_donations_list', 'error', 'Failed to update status.');
        }
    }
    header('Location: list.php');
    exit();
}

// Fetch all donations
try {
    $stmt = $pdo->query("SELECT * FROM donations ORDER BY created_at DESC");
    $donations = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Failed to load donations.";
    $donations = [];
}

// Get statistics
try {
    $total_donations = $pdo->query("SELECT COUNT(*) FROM donations")->fetchColumn();
    $total_amount = $pdo->query("SELECT SUM(amount) FROM donations WHERE status = 'success'")->fetchColumn() ?: 0;
    $pending_count = $pdo->query("SELECT COUNT(*) FROM donations WHERE status = 'pending'")->fetchColumn();
    $success_count = $pdo->query("SELECT COUNT(*) FROM donations WHERE status = 'success'")->fetchColumn();
    $failed_count = $pdo->query("SELECT COUNT(*) FROM donations WHERE status = 'failed'")->fetchColumn();
    $unread_count = $pdo->query("SELECT COUNT(*) FROM donations WHERE is_read = 0")->fetchColumn();
} catch (Exception $e) {
    $total_donations = 0;
    $total_amount = 0;
    $pending_count = 0;
    $success_count = 0;
    $failed_count = 0;
    $unread_count = 0;
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-hand-holding-heart me-2"></i>Donations Management</h1>
            <p>Manage all donations received through the website</p>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="admin-stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 25px;">
    <div class="stat-card" style="background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; border-left: 4px solid #0e913d;">
        <div style="font-size: 24px; font-weight: 700; color: #0e913d;">₹<?php echo number_format($total_amount, 2); ?></div>
        <div style="color: #666; font-size: 13px;">Total Amount</div>
    </div>
    <div class="stat-card" style="background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; border-left: 4px solid #007bff;">
        <div style="font-size: 24px; font-weight: 700; color: #007bff;"><?php echo $total_donations; ?></div>
        <div style="color: #666; font-size: 13px;">Total Donations</div>
    </div>
    <div class="stat-card" style="background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; border-left: 4px solid #28a745;">
        <div style="font-size: 24px; font-weight: 700; color: #28a745;"><?php echo $success_count; ?></div>
        <div style="color: #666; font-size: 13px;">Successful</div>
    </div>
    <div class="stat-card" style="background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; border-left: 4px solid #ffc107;">
        <div style="font-size: 24px; font-weight: 700; color: #ffc107;"><?php echo $pending_count; ?></div>
        <div style="color: #666; font-size: 13px;">Pending</div>
    </div>
    <div class="stat-card" style="background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; border-left: 4px solid #dc3545;">
        <div style="font-size: 24px; font-weight: 700; color: #dc3545;"><?php echo $failed_count; ?></div>
        <div style="color: #666; font-size: 13px;">Failed</div>
    </div>
    <div class="stat-card" style="background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; border-left: 4px solid #6c757d;">
        <div style="font-size: 24px; font-weight: 700; color: #6c757d;"><?php echo $unread_count; ?></div>
        <div style="color: #666; font-size: 13px;">Unread</div>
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
                    <th>Donor</th>
                    <th>Contact</th>
                    <th style="width: 100px;">Amount</th>
                    <th style="width: 130px;">Payment ID</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 100px;">Date</th>
                    <th style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($donations)): ?>
                <tr>
                    <td colspan="8">
                        <div class="module-empty-state">
                            <i class="fas fa-hand-holding-heart module-empty-state-icon"></i>
                            <p class="module-empty-state-text">No donations found</p>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($donations as $donation): ?>
                <tr>
                    <td><strong>#<?php echo $donation['id']; ?></strong></td>
                    <td>
                        <div class="admin-table-user">
                            <div class="admin-table-user-avatar">
                                <?php echo strtoupper(substr($donation['name'], 0, 1)); ?>
                            </div>
                            <div class="admin-table-user-info">
                                <div class="admin-table-user-name" title="<?php echo htmlspecialchars($donation['name']); ?>">
                                    <?php echo htmlspecialchars($donation['name']); ?>
                                    <?php if ($donation['is_read'] == 0): ?>
                                        <span class="badge-new" style="background: #dc3545; color: #fff; font-size: 10px; padding: 2px 6px; border-radius: 10px;">New</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div>
                            <div style="font-size: 13px; color: #333;"><?php echo htmlspecialchars($donation['email']); ?></div>
                            <div style="font-size: 12px; color: #888;"><?php echo htmlspecialchars($donation['phone']); ?></div>
                        </div>
                    </td>
                    <td><strong style="color: #0e913d;">₹<?php echo number_format($donation['amount'], 2); ?></strong></td>
                    <td>
                        <span style="font-size: 11px; color: #666; word-break: break-all;">
                            <?php echo htmlspecialchars(substr($donation['razorpay_payment_id'] ?? '', 0, 15)) . '...'; ?>
                        </span>
                    </td>
                    <td>
                        <span class="module-status module-status-<?php echo $donation['status']; ?>">
                            <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                            <?php echo ucfirst($donation['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y h:i A', strtotime($donation['created_at'])); ?></td>
                    <td>
                        <div class="module-actions">
                            <a href="view.php?id=<?php echo $donation['id']; ?>" 
                               class="btn-action btn-action-edit btn-action-icon" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <?php if ($donation['is_read'] == 0): ?>
                            <a href="?read=<?php echo $donation['id']; ?>" 
                               class="btn-action btn-action-success btn-action-icon" title="Mark as Read">
                                <i class="fas fa-check"></i>
                            </a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $donation['id']; ?>" 
                               class="btn-action btn-action-delete btn-action-icon" 
                               title="Delete"
                               onclick="return confirm('Are you sure you want to delete this donation?')">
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