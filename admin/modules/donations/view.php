<?php
define('ROOT_PATH', true);
$page_title = 'View Donation';
$page_css = ['modules.css'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM donations WHERE id = ?");
    $stmt->execute([$id]);
    $donation = $stmt->fetch();
    
    if (!$donation) {
        header("Location: list.php");
        exit();
    }
    
    // Mark as read
    if ($donation['is_read'] == 0) {
        $stmt = $pdo->prepare("UPDATE donations SET is_read = 1 WHERE id = ?");
        $stmt->execute([$id]);
    }
} catch (Exception $e) {
    header("Location: list.php");
    exit();
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-eye me-2"></i>Donation Details</h1>
            <p>View complete donation information</p>
        </div>
        <div>
            <a href="list.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
</div>

<div class="admin-module-view">
    <div class="row">
        <div class="col-md-8">
            <div class="view-details">
                <h3>Donor Information</h3>
                <div class="view-section">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($donation['name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($donation['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($donation['phone']); ?></p>
                    <p><strong>Amount:</strong> <strong style="color: #0e913d;">₹<?php echo number_format($donation['amount'], 2); ?></strong></p>
                    <p><strong>Status:</strong> 
                        <span class="module-status module-status-<?php echo $donation['status']; ?>">
                            <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                            <?php echo ucfirst($donation['status']); ?>
                        </span>
                    </p>
                </div>
                
                <h3>Payment Details</h3>
                <div class="view-section">
                    <p><strong>Razorpay Order ID:</strong> <?php echo htmlspecialchars($donation['razorpay_order_id'] ?? 'N/A'); ?></p>
                    <p><strong>Razorpay Payment ID:</strong> <?php echo htmlspecialchars($donation['razorpay_payment_id'] ?? 'N/A'); ?></p>
                    <p><strong>Signature:</strong> <?php echo htmlspecialchars(substr($donation['razorpay_signature'] ?? '', 0, 30)) . '...'; ?></p>
                </div>
                
                <h3>Donation Details</h3>
                <div class="view-section">
                    <p><strong>Date:</strong> <?php echo date('F d, Y h:i A', strtotime($donation['created_at'])); ?></p>
                    <p><strong>Last Updated:</strong> <?php echo date('F d, Y h:i A', strtotime($donation['updated_at'])); ?></p>
                    <?php if ($donation['is_read']): ?>
                        <p><strong>Status:</strong> <span class="module-status module-status-read">Read</span></p>
                    <?php else: ?>
                        <p><strong>Status:</strong> <span class="module-status module-status-new">Unread</span></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="view-sidebar">
                <div class="view-actions">
                    <h4>Actions</h4>
                    <div class="btn-group-vertical" style="display: flex; flex-direction: column; gap: 10px; width: 100%;">
                        <?php if ($donation['status'] == 'pending'): ?>
                            <a href="?status=success&id=<?php echo $donation['id']; ?>" class="btn btn-success" style="text-align: center; padding: 10px; background: #28a745; color: #fff; text-decoration: none; border-radius: 4px;">
                                <i class="fas fa-check"></i> Mark as Successful
                            </a>
                            <a href="?status=failed&id=<?php echo $donation['id']; ?>" class="btn btn-danger" style="text-align: center; padding: 10px; background: #dc3545; color: #fff; text-decoration: none; border-radius: 4px;">
                                <i class="fas fa-times"></i> Mark as Failed
                            </a>
                        <?php endif; ?>
                        <a href="list.php" class="btn btn-secondary" style="text-align: center; padding: 10px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 4px;">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <a href="?delete=<?php echo $donation['id']; ?>" class="btn btn-danger" style="text-align: center; padding: 10px; background: #dc3545; color: #fff; text-decoration: none; border-radius: 4px;" onclick="return confirm('Are you sure you want to delete this donation?')">
                            <i class="fas fa-trash"></i> Delete Donation
                        </a>
                    </div>
                </div>
                
                <div class="view-info" style="margin-top: 20px; background: #f8f9fa; padding: 15px; border-radius: 4px;">
                    <h4>Donation Summary</h4>
                    <p><strong>Donor:</strong> <?php echo htmlspecialchars($donation['name']); ?></p>
                    <p><strong>Amount:</strong> ₹<?php echo number_format($donation['amount'], 2); ?></p>
                    <p><strong>Status:</strong> <?php echo ucfirst($donation['status']); ?></p>
                    <p><strong>Date:</strong> <?php echo date('M d, Y', strtotime($donation['created_at'])); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>