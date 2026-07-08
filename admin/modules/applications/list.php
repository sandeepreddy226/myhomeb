<?php
define('ROOT_PATH', true);
$page_title = 'Job Applications';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

// Handle actions
if (isset($_GET['mark_read'])) {
    $id = intval($_GET['mark_read']);
    try {
        $stmt = $pdo->prepare("UPDATE job_applications SET is_read = 1 WHERE application_id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_applications_list', 'success', 'Application marked as read!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_applications_list', 'error', 'Failed to update application: ' . $e->getMessage());
    }

    header('Location: list.php');
    exit();
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("SELECT resume FROM job_applications WHERE application_id = ?");
        $stmt->execute([$id]);
        $app = $stmt->fetch();

        if ($app && $app['resume']) {
            $resumePath = ROOT_DIR . 'uploads/resumes/' . $app['resume'];
            if (is_file($resumePath)) {
                unlink($resumePath);
            }
        }

        $stmt = $pdo->prepare("DELETE FROM job_applications WHERE application_id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_applications_list', 'success', 'Application deleted!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_applications_list', 'error', 'Failed to delete application: ' . $e->getMessage());
    }

    header('Location: list.php');
    exit();
}

$flash = bhcr_get_flash('admin_applications_list');

// Fetch applications with job title (fallback if job_postings table is missing)
try {
    $stmt = $pdo->query("
        SELECT a.*, j.job_title 
        FROM job_applications a 
        LEFT JOIN job_postings j ON a.job_id = j.jobs_posting 
        ORDER BY a.is_read, a.created_at DESC
    ");
    $applications = $stmt->fetchAll();
} catch (PDOException $e) {
    $stmt = $pdo->query("
        SELECT a.*, NULL AS job_title
        FROM job_applications a
        ORDER BY a.is_read, a.created_at DESC
    ");
    $applications = $stmt->fetchAll();
    $error = "Job postings table missing. Showing applications without job titles.";
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-file-alt me-2"></i>Job Applications</h1>
            <p>Manage all job applications</p>
        </div>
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
            <span class="module-toolbar-title">Candidate Inbox</span>
            <span class="module-toolbar-subtitle">Use the top navbar search to find applicants, jobs, or contact details quickly.</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-module-table">
            <thead>
                <tr>
                    <th>Applicant</th>
                    <th>Job Applied</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Resume</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($applications)): ?>
                <tr><td colspan="8"><div class="module-empty-state">No applications found</div></td></tr>
                <?php else: ?>
                <?php foreach ($applications as $app): ?>
                <tr class="<?php echo !$app['is_read'] ? 'fw-bold' : ''; ?>">
                    <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($app['full_name']); ?>"><?php echo htmlspecialchars($app['full_name']); ?></span></td>
                    <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($app['job_title'] ?? 'N/A'); ?>"><?php echo htmlspecialchars($app['job_title'] ?? 'N/A'); ?></span></td>
                    <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($app['email']); ?>"><?php echo htmlspecialchars($app['email']); ?></span></td>
                    <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($app['phone']); ?>"><?php echo htmlspecialchars($app['phone']); ?></span></td>
                    <td>
                        <?php if ($app['resume']): ?>
                        <a href="<?php echo BASE_URL; ?>uploads/resumes/<?php echo $app['resume']; ?>" target="_blank" class="btn-action btn-action-view btn-action-icon" title="Download resume" aria-label="Download resume">
                            <i class="fas fa-download"></i>
                        </a>
                        <?php else: ?>No resume<?php endif; ?>
                    </td>
                    <td>
                        <?php if ($app['is_read']): ?>
                        <span class="module-status module-status-active">Reviewed</span>
                        <?php else: ?>
                        <a href="?mark_read=<?php echo $app['application_id']; ?>" class="module-status module-status-inactive">New</a>
                        <?php endif; ?>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                    <td>
                        <div class="module-actions">
                            <a href="view.php?id=<?php echo $app['application_id']; ?>" class="btn-action btn-action-view btn-action-icon" title="View application" aria-label="View application">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="?delete=<?php echo $app['application_id']; ?>" class="btn-action btn-action-delete btn-action-icon" title="Delete application" aria-label="Delete application" onclick="return confirm('Delete this application?')">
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
