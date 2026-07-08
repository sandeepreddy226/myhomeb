<?php
define('ROOT_PATH', true);
$page_title = 'Contact Messages';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

// Handle actions
if (isset($_GET['mark_read'])) {
    $id = intval($_GET['mark_read']);
    try {
        $stmt = $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_contacts_list', 'success', 'Message marked as read!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_contacts_list', 'error', 'Failed to update message: ' . $e->getMessage());
    }

    header('Location: list.php');
    exit();
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_contacts_list', 'success', 'Message deleted!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_contacts_list', 'error', 'Failed to delete message: ' . $e->getMessage());
    }

    header('Location: list.php');
    exit();
}

$flash = bhcr_get_flash('admin_contacts_list');

// Fetch messages
$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY is_read, created_at DESC");
$messages = $stmt->fetchAll();

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-envelope me-2"></i>Contact Messages</h1>
            <p>Manage all contact form submissions</p>
        </div>
    </div>
</div>

<?php if ($flash): ?>
<div class="module-alert module-alert-<?php echo ($flash['type'] ?? '') === 'error' ? 'error' : 'success'; ?>">
    <i class="fas <?php echo ($flash['type'] ?? '') === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'; ?> me-2"></i> <?php echo htmlspecialchars($flash['message'] ?? ''); ?>
</div>
<?php endif; ?>

<div class="admin-module-container">
    <div class="module-toolbar">
        <div class="module-toolbar-text">
            <span class="module-toolbar-title">Message Inbox</span>
            <span class="module-toolbar-subtitle">Use the top navbar search to find messages, subjects, or contacts quickly.</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-module-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                <tr><td colspan="8"><div class="module-empty-state">No messages found</div></td></tr>
                <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                <tr class="<?php echo !$msg['is_read'] ? 'fw-bold' : ''; ?>">
                    <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($msg['name']); ?>"><?php echo htmlspecialchars($msg['name']); ?></span></td>
                    <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($msg['email']); ?>"><?php echo htmlspecialchars($msg['email']); ?></span></td>
                    <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($msg['phone']); ?>"><?php echo htmlspecialchars($msg['phone']); ?></span></td>
                    <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($msg['subject']); ?>"><?php echo htmlspecialchars($msg['subject']); ?></span></td>
                    <td><span class="module-cell-ellipsis module-cell-ellipsis-wide" title="<?php echo htmlspecialchars($msg['message']); ?>"><?php echo substr(htmlspecialchars($msg['message']), 0, 50); ?>...</span></td>
                    <td>
                        <?php if ($msg['is_read']): ?>
                        <span class="module-status module-status-active">Read</span>
                        <?php else: ?>
                        <a href="?mark_read=<?php echo $msg['id']; ?>" class="module-status module-status-inactive">Unread</a>
                        <?php endif; ?>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($msg['created_at'])); ?></td>
                    <td>
                        <div class="module-actions">
                            <a href="view.php?id=<?php echo $msg['id']; ?>" class="btn-action btn-action-view btn-action-icon" title="View message" aria-label="View message">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="?delete=<?php echo $msg['id']; ?>" class="btn-action btn-action-delete btn-action-icon" title="Delete message" aria-label="Delete message" onclick="return confirm('Delete this message?')">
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
