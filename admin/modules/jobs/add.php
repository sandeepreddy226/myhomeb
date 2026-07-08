<?php
define('ROOT_PATH', true);
$page_title = 'Add New Job';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$error = '';
$flash = bhcr_get_flash('admin_jobs_form');
$categories = [];

try {
    $stmt = $pdo->query("SELECT id, category_name FROM categories WHERE status = 1 ORDER BY order_no, category_name");
    $categories = $stmt->fetchAll();
} catch (Exception $e) {
    $categories = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $job_title = trim($_POST['job_title']);
        $job_category = trim($_POST['job_category']);
        $location = trim($_POST['location']);
        $job_type = trim($_POST['job_type']);
        $salary_range = trim($_POST['salary_range'] ?? '');
        $experience_level = trim($_POST['experience_level'] ?? '');
        $education_level = trim($_POST['education_level'] ?? '');
        $vacancy_count = trim($_POST['vacancy_count'] ?? '');
        $application_deadline = trim($_POST['application_deadline'] ?? '');
        $short_description = trim($_POST['short_description']);
        $description = trim($_POST['description']);
        $requirements = trim($_POST['requirements']);
        $responsibilities = trim($_POST['responsibilities']);
        $status = isset($_POST['status']) ? 1 : 0;
        $vacancy_count = $vacancy_count !== '' ? (int) $vacancy_count : null;
        $application_deadline = $application_deadline !== '' ? $application_deadline : null;
        
        if (empty($job_title) || empty($job_category)) {
            $error = "Job title and category are required!";
        } elseif ($vacancy_count !== null && $vacancy_count < 1) {
            $error = "Vacancy count must be at least 1.";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO job_postings (
                    job_title, job_category, location, job_type, salary_range,
                    experience_level, education_level, vacancy_count, application_deadline,
                    short_description, description, requirements, responsibilities, status, created_at
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([
                $job_title, $job_category, $location, $job_type, $salary_range,
                $experience_level, $education_level, $vacancy_count, $application_deadline,
                $short_description, $description, $requirements,
                $responsibilities, $status
            ]);

            bhcr_set_flash('admin_jobs_form', 'success', 'Job posting added successfully!');
            header('Location: add.php');
            exit();
        }
    } catch (Exception $e) {
        $error = "Failed to add job: " . $e->getMessage();
    }
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-plus-circle me-2"></i>Add New Job</h1>
            <p>Create a new job opening</p>
        </div>
        <a href="list.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
</div>

<?php if ($error): ?>
<div class="module-alert module-alert-error"><?php echo $error; ?></div>
<?php endif; ?>
<?php if ($flash && ($flash['type'] ?? '') === 'success'): ?>
<div class="module-alert module-alert-success"><?php echo htmlspecialchars($flash['message'] ?? ''); ?></div>
<?php endif; ?>

<div class="admin-module-form">
    <form method="POST">
        <div class="row">
            <div class="col-md-8">
                <div class="form-group">
                    <label class="form-label">Job Title *</label>
                    <input type="text" class="form-control" name="job_title" value="<?php echo htmlspecialchars($_POST['job_title'] ?? ''); ?>" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Job Category *</label>
                            <select class="form-control" name="job_category" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat['category_name']); ?>"
                                        <?php echo (($_POST['job_category'] ?? '') === $cat['category_name']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Job Type</label>
                            <select class="form-control" name="job_type">
                                <option value="">Select Type</option>
                                <option value="Full-time" <?php echo ($_POST['job_type'] ?? '') == 'Full-time' ? 'selected' : ''; ?>>Full-time</option>
                                <option value="Part-time" <?php echo ($_POST['job_type'] ?? '') == 'Part-time' ? 'selected' : ''; ?>>Part-time</option>
                                <option value="Contract" <?php echo ($_POST['job_type'] ?? '') == 'Contract' ? 'selected' : ''; ?>>Contract</option>
                                <option value="Remote" <?php echo ($_POST['job_type'] ?? '') == 'Remote' ? 'selected' : ''; ?>>Remote</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Location</label>
                    <input type="text" class="form-control" name="location" value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Salary Range</label>
                            <input type="text" class="form-control" name="salary_range" value="<?php echo htmlspecialchars($_POST['salary_range'] ?? ''); ?>" placeholder="e.g. 20,000 - 30,000 / Month">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Experience Level</label>
                            <input type="text" class="form-control" name="experience_level" value="<?php echo htmlspecialchars($_POST['experience_level'] ?? ''); ?>" placeholder="e.g. 2-4 Years">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Education / Qualification</label>
                            <input type="text" class="form-control" name="education_level" value="<?php echo htmlspecialchars($_POST['education_level'] ?? ''); ?>" placeholder="e.g. Graduate / Diploma">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Vacancies</label>
                            <input type="number" class="form-control" name="vacancy_count" value="<?php echo htmlspecialchars($_POST['vacancy_count'] ?? ''); ?>" min="1" placeholder="1">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Apply Before</label>
                            <input type="date" class="form-control" name="application_deadline" value="<?php echo htmlspecialchars($_POST['application_deadline'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Short Description</label>
                    <textarea class="form-control" name="short_description" rows="3"><?php echo htmlspecialchars($_POST['short_description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Full Description</label>
                    <textarea class="form-control" name="description" rows="5"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Requirements</label>
                    <textarea class="form-control" name="requirements" rows="4"><?php echo htmlspecialchars($_POST['requirements'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Responsibilities</label>
                    <textarea class="form-control" name="responsibilities" rows="4"><?php echo htmlspecialchars($_POST['responsibilities'] ?? ''); ?></textarea>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="status" id="status" <?php echo (($_POST['status'] ?? 1) == 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit"><i class="fas fa-save me-2"></i> Save Job</button>
            <a href="list.php" class="btn-cancel"><i class="fas fa-times me-2"></i> Cancel</a>
        </div>
    </form>
</div>

<?php include_once '../../includes/footer.php'; ?>
