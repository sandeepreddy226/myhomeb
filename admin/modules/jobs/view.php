<?php
define('ROOT_PATH', true);
$page_title = 'View Job';
$page_css = ['modules.css'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM job_postings WHERE jobs_posting = ?");
$stmt->execute([$id]);
$job = $stmt->fetch();

if (!$job) {
    header("Location: list.php");
    exit();
}

if (!function_exists('bhcr_job_list_items')) {
    function bhcr_job_list_items(?string $text): array
    {
        $value = trim((string) $text);
        if ($value === '') {
            return [];
        }

        $value = str_replace(["\r\n", "\r"], "\n", $value);
        $rows = explode("\n", $value);
        $items = [];

        foreach ($rows as $row) {
            $row = trim($row);
            $row = trim($row, "-* \t");
            if ($row !== '') {
                $items[] = $row;
            }
        }

        return !empty($items) ? $items : [$value];
    }
}

$responsibilities = bhcr_job_list_items($job['responsibilities'] ?? '');
$requirements = bhcr_job_list_items($job['requirements'] ?? '');
$publicUrl = BASE_URL . 'job-details.php?id=' . (int) $job['jobs_posting'];

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-eye me-2"></i>View Job</h1>
            <p>Review the full job posting before publishing or updating it.</p>
        </div>
        <div class="admin-module-actions">
            <?php if ((int) ($job['status'] ?? 0) === 1): ?>
                <a href="<?php echo $publicUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn-back">
                    <i class="fas fa-arrow-up-right-from-square"></i> Preview Public Page
                </a>
            <?php endif; ?>
            <a href="edit.php?id=<?php echo (int) $job['jobs_posting']; ?>" class="btn-add">
                <i class="fas fa-edit"></i> Edit Job
            </a>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-list-ul me-2"></i> Back to List
            </a>
        </div>
    </div>
</div>

<div class="admin-module-form">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Job Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Job Title</label>
                            <div><?php echo htmlspecialchars($job['job_title'] ?? ''); ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <div><?php echo htmlspecialchars($job['job_category'] ?? ''); ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Job Type</label>
                            <div><?php echo htmlspecialchars($job['job_type'] ?: 'Not specified'); ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <div><?php echo htmlspecialchars($job['location'] ?: 'Not specified'); ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salary Range</label>
                            <div><?php echo htmlspecialchars($job['salary_range'] ?: 'Negotiable'); ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Experience Level</label>
                            <div><?php echo htmlspecialchars($job['experience_level'] ?: 'Open'); ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Education / Qualification</label>
                            <div><?php echo htmlspecialchars($job['education_level'] ?: 'Not specified'); ?></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Vacancies</label>
                            <div><?php echo !empty($job['vacancy_count']) ? (int) $job['vacancy_count'] : 'Not specified'; ?></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Apply Before</label>
                            <div>
                                <?php echo !empty($job['application_deadline']) ? htmlspecialchars(date('M d, Y', strtotime($job['application_deadline']))) : 'Open until filled'; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <div>
                                <span class="module-status module-status-<?php echo (int) ($job['status'] ?? 0) === 1 ? 'active' : 'inactive'; ?>">
                                    <?php echo (int) ($job['status'] ?? 0) === 1 ? 'Active' : 'Inactive'; ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Created</label>
                            <div><?php echo !empty($job['created_at']) ? htmlspecialchars(date('M d, Y', strtotime($job['created_at']))) : '-'; ?></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Updated</label>
                            <div><?php echo !empty($job['updated_at']) ? htmlspecialchars(date('M d, Y', strtotime($job['updated_at']))) : '-'; ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Descriptions</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label">Short Description</label>
                        <div><?php echo nl2br(htmlspecialchars($job['short_description'] ?: 'No short description added.')); ?></div>
                    </div>
                    <div>
                        <label class="form-label">Full Description</label>
                        <div><?php echo nl2br(htmlspecialchars($job['description'] ?: 'No full description added.')); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Responsibilities</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($responsibilities)): ?>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($responsibilities as $item): ?>
                                <li class="mb-2"><?php echo htmlspecialchars($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="mb-0 text-muted">No responsibilities added.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Requirements</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($requirements)): ?>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($requirements as $item): ?>
                                <li class="mb-2"><?php echo htmlspecialchars($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="mb-0 text-muted">No requirements added.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
