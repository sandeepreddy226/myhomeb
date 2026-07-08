<?php
define('ROOT_PATH', true);
$page_title = 'Job Postings';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

// Handle actions
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM job_postings WHERE jobs_posting = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_jobs_list', 'success', 'Job posting deleted!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_jobs_list', 'error', 'Failed to delete job posting: ' . $e->getMessage());
    }

    header('Location: list.php');
    exit();
}

if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    try {
        $stmt = $pdo->prepare("UPDATE job_postings SET status = NOT status WHERE jobs_posting = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_jobs_list', 'success', 'Status updated!');
    } catch (Exception $e) {
        bhcr_set_flash('admin_jobs_list', 'error', 'Failed to update status: ' . $e->getMessage());
    }

    header('Location: list.php');
    exit();
}

$flash = bhcr_get_flash('admin_jobs_list');

// Fetch jobs
$stmt = $pdo->query("SELECT * FROM job_postings ORDER BY created_at DESC");
$jobs = $stmt->fetchAll();

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-briefcase me-2"></i>Job Postings</h1>
            <p>Manage all job openings</p>
        </div>
        <a href="add.php" class="btn-add"><i class="fas fa-plus"></i> Add New Job</a>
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
            <span class="module-toolbar-title">Open Positions</span>
            <span class="module-toolbar-subtitle">Use the top navbar search to filter job postings instantly.</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-module-table">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Category / Type</th>
                    <th>Location</th>
                    <th>Salary</th>
                    <th>Experience</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($jobs)): ?>
                    <tr>
                        <td colspan="9">
                            <div class="module-empty-state">No job postings found</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($jobs as $job): ?>
                        <tr>
                            <td>
                                <span class="module-cell-ellipsis module-cell-ellipsis-wide" title="<?php echo htmlspecialchars($job['job_title']); ?>">
                                    <strong><?php echo htmlspecialchars($job['job_title']); ?></strong>
                                </span>
                            </td>
                            <td>
                                <span class="module-cell-ellipsis" title="<?php echo htmlspecialchars(($job['job_category'] ?? '') . ' / ' . ($job['job_type'] ?? '')); ?>">
                                    <?php echo htmlspecialchars($job['job_category']); ?>
                                    <?php if (!empty($job['job_type'])): ?>
                                        / <?php echo htmlspecialchars($job['job_type']); ?>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($job['location']); ?>"><?php echo htmlspecialchars($job['location']); ?></span></td>
                            <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($job['salary_range'] ?? 'Negotiable'); ?>"><?php echo htmlspecialchars($job['salary_range'] ?? 'Negotiable'); ?></span></td>
                            <td><span class="module-cell-ellipsis" title="<?php echo htmlspecialchars($job['experience_level'] ?? 'Open'); ?>"><?php echo htmlspecialchars($job['experience_level'] ?? 'Open'); ?></span></td>
                            <td>
                                <span class="module-cell-ellipsis" title="<?php echo !empty($job['application_deadline']) ? htmlspecialchars(date('M d, Y', strtotime($job['application_deadline']))) : 'Open until filled'; ?>">
                                    <?php echo !empty($job['application_deadline']) ? htmlspecialchars(date('M d, Y', strtotime($job['application_deadline']))) : 'Open until filled'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="?toggle=<?php echo $job['jobs_posting']; ?>"
                                    class="module-status module-status-<?php echo $job['status'] ? 'active' : 'inactive'; ?>">
                                    <?php echo $job['status'] ? 'Active' : 'Inactive'; ?>
                                </a>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($job['created_at'])); ?></td>
                            <td>
                                <div class="module-actions">
                                    <a href="edit.php?id=<?php echo $job['jobs_posting']; ?>"
                                        class="btn-action btn-action-edit btn-action-icon"
                                        title="Edit job"
                                        aria-label="Edit job">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="view.php?id=<?php echo $job['jobs_posting']; ?>"
                                        class="btn-action btn-action-view btn-action-icon"
                                        title="View job"
                                        aria-label="View job">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="?delete=<?php echo $job['jobs_posting']; ?>" class="btn-action btn-action-delete btn-action-icon"
                                        title="Delete job"
                                        aria-label="Delete job"
                                        onclick="return confirm('Delete this job posting?')">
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
