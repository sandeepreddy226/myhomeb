<?php
define('ROOT_PATH', true);
$page_title = 'View Application';
$page_css = ['modules.css'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$id = (int) ($_GET['id'] ?? 0);

try {
    $stmt = $pdo->prepare("
        SELECT a.*, j.job_title
        FROM job_applications a
        LEFT JOIN job_postings j ON a.job_id = j.jobs_posting
        WHERE a.application_id = ?
    ");
    $stmt->execute([$id]);
    $application = $stmt->fetch();
} catch (PDOException $e) {
    $stmt = $pdo->prepare("
        SELECT a.*, NULL AS job_title
        FROM job_applications a
        WHERE a.application_id = ?
    ");
    $stmt->execute([$id]);
    $application = $stmt->fetch();
}

if (!$application) {
    header("Location: list.php");
    exit();
}

$stmt = $pdo->prepare("UPDATE job_applications SET is_read = 1 WHERE application_id = ?");
$stmt->execute([$id]);

if (!function_exists('bhcr_admin_initials')) {
    function bhcr_admin_initials(string $name, string $fallback = 'NA'): string
    {
        $name = trim($name);

        if ($name === '') {
            return strtoupper($fallback);
        }

        $parts = preg_split('/\s+/', $name) ?: [];
        $initials = '';

        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }

            $initials .= strtoupper(substr($part, 0, 1));

            if (strlen($initials) >= 2) {
                break;
            }
        }

        return $initials !== '' ? $initials : strtoupper($fallback);
    }
}

$applicantName = trim((string) ($application['full_name'] ?? 'Applicant'));
$applicantEmail = trim((string) ($application['email'] ?? ''));
$applicantPhone = trim((string) ($application['phone'] ?? ''));
$jobTitle = trim((string) ($application['job_title'] ?? ''));
$jobTitle = $jobTitle !== '' ? $jobTitle : 'General application';
$coverMessage = trim((string) ($application['message'] ?? ''));
$resumeFile = basename(trim((string) ($application['resume'] ?? '')));
$resumeUrl = $resumeFile !== '' ? BASE_URL . 'uploads/resumes/' . rawurlencode($resumeFile) : '';
$appliedAt = !empty($application['created_at']) ? strtotime($application['created_at']) : false;
$appliedLabel = $appliedAt ? date('F j, Y \a\t g:i a', $appliedAt) : 'Unknown time';
$appliedShort = $appliedAt ? date('M d, Y', $appliedAt) : 'Unknown date';
$emailLink = $applicantEmail !== '' ? 'mailto:' . $applicantEmail : '';
$phoneDigits = $applicantPhone !== '' ? preg_replace('/[^0-9+]/', '', $applicantPhone) : '';
$phoneLink = $phoneDigits !== '' ? 'tel:' . $phoneDigits : '';
$applicantInitials = bhcr_admin_initials($applicantName, 'JA');

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <span class="module-detail-page-kicker">Hiring Detail</span>
            <h1><i class="fas fa-file-alt me-2"></i>Job Application</h1>
            <p>Review the candidate summary, message, and resume with a cleaner hiring workflow layout.</p>
        </div>
        <div class="admin-module-actions">
            <?php if ($resumeUrl !== ''): ?>
                <a href="<?php echo htmlspecialchars($resumeUrl); ?>" target="_blank" rel="noopener noreferrer" class="btn-back">
                    <i class="fas fa-file-arrow-down"></i> Open Resume
                </a>
            <?php endif; ?>
            <?php if ($emailLink !== ''): ?>
                <a href="<?php echo htmlspecialchars($emailLink); ?>" class="btn-add">
                    <i class="fas fa-envelope"></i> Email Applicant
                </a>
            <?php endif; ?>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-list-ul me-2"></i> Back to Applications
            </a>
        </div>
    </div>
</div>

<div class="admin-module-form module-detail-shell">
    <div class="module-detail-page">
        <div class="module-detail-stack">
            <section class="module-detail-hero">
                <div class="module-detail-hero-top">
                    <div class="module-detail-avatar"><?php echo htmlspecialchars($applicantInitials); ?></div>
                    <div class="module-detail-hero-copy">
                        <span class="module-detail-hero-kicker">Candidate Profile</span>
                        <h2 class="module-detail-hero-title"><?php echo htmlspecialchars($applicantName); ?></h2>
                        <p class="module-detail-hero-subtitle">
                            Applied for <?php echo htmlspecialchars($jobTitle); ?>
                            <?php if ($applicantEmail !== ''): ?>
                                using <?php echo htmlspecialchars($applicantEmail); ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="module-detail-hero-side">
                        <span class="module-detail-inline-chip module-detail-inline-chip-success">
                            <i class="fas fa-circle-check"></i> Reviewed
                        </span>
                        <span class="module-detail-meta-chip">
                            <i class="fas fa-calendar-days"></i> <?php echo htmlspecialchars($appliedShort); ?>
                        </span>
                    </div>
                </div>

                <div class="module-detail-badge-row">
                    <span class="module-detail-badge">
                        <i class="fas fa-briefcase"></i>
                        <span><?php echo htmlspecialchars($jobTitle); ?></span>
                    </span>

                    <?php if ($applicantEmail !== ''): ?>
                        <span class="module-detail-badge">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo htmlspecialchars($applicantEmail); ?></span>
                        </span>
                    <?php endif; ?>

                    <?php if ($applicantPhone !== ''): ?>
                        <span class="module-detail-badge">
                            <i class="fas fa-phone"></i>
                            <span><?php echo htmlspecialchars($applicantPhone); ?></span>
                        </span>
                    <?php endif; ?>

                    <span class="module-detail-badge">
                        <i class="fas fa-clock"></i>
                        <span>Submitted <?php echo htmlspecialchars($appliedLabel); ?></span>
                    </span>
                </div>
            </section>

            <section class="module-detail-card">
                <div class="module-detail-card-header">
                    <div>
                        <span class="module-detail-section-kicker">Application Message</span>
                        <h3 class="module-detail-card-title">Cover letter and notes</h3>
                    </div>
                    <span class="module-detail-card-note">Use this section to assess intent, clarity, and role fit quickly.</span>
                </div>

                <div class="module-detail-card-body">
                    <?php if ($coverMessage !== ''): ?>
                        <div class="module-detail-message-body">
                            <?php echo nl2br(htmlspecialchars($coverMessage)); ?>
                        </div>
                    <?php else: ?>
                        <div class="module-detail-empty-note">
                            No cover letter or additional message was provided with this application.
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="module-detail-card">
                <div class="module-detail-card-header">
                    <div>
                        <span class="module-detail-section-kicker">Documents</span>
                        <h3 class="module-detail-card-title">Resume and file access</h3>
                    </div>
                </div>

                <div class="module-detail-card-body">
                    <?php if ($resumeUrl !== ''): ?>
                        <div class="module-detail-file-card">
                            <div class="module-detail-file-icon">
                                <i class="fas fa-file-lines"></i>
                            </div>
                            <div class="module-detail-file-copy">
                                <p class="module-detail-file-title"><?php echo htmlspecialchars($resumeFile); ?></p>
                                <p class="module-detail-file-note">Open the original uploaded resume in a new tab or download it for offline review.</p>
                                <div class="module-detail-file-actions">
                                    <a href="<?php echo htmlspecialchars($resumeUrl); ?>" target="_blank" rel="noopener noreferrer" class="module-detail-action-link module-detail-action-link-primary">
                                        <i class="fas fa-arrow-up-right-from-square"></i> Open resume
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="module-detail-empty-note">
                            No resume file was attached to this application.
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <aside class="module-detail-stack">
            <section class="module-detail-card">
                <div class="module-detail-card-header">
                    <div>
                        <span class="module-detail-section-kicker">Applicant</span>
                        <h3 class="module-detail-card-title">Contact details</h3>
                    </div>
                </div>

                <div class="module-detail-card-body">
                    <div class="module-detail-info-grid">
                        <div class="module-detail-info-item">
                            <span class="module-detail-info-label">Full name</span>
                            <span class="module-detail-info-value"><?php echo htmlspecialchars($applicantName); ?></span>
                        </div>
                        <div class="module-detail-info-item">
                            <span class="module-detail-info-label">Email</span>
                            <span class="module-detail-info-value">
                                <?php if ($emailLink !== ''): ?>
                                    <a href="<?php echo htmlspecialchars($emailLink); ?>" class="module-detail-meta-link"><?php echo htmlspecialchars($applicantEmail); ?></a>
                                <?php else: ?>
                                    <span class="module-detail-info-value-muted">Not provided</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="module-detail-info-item">
                            <span class="module-detail-info-label">Phone</span>
                            <span class="module-detail-info-value">
                                <?php if ($phoneLink !== ''): ?>
                                    <a href="<?php echo htmlspecialchars($phoneLink); ?>" class="module-detail-meta-link"><?php echo htmlspecialchars($applicantPhone); ?></a>
                                <?php elseif ($applicantPhone !== ''): ?>
                                    <span class="module-detail-info-value-muted"><?php echo htmlspecialchars($applicantPhone); ?></span>
                                <?php else: ?>
                                    <span class="module-detail-info-value-muted">Not provided</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="module-detail-info-item">
                            <span class="module-detail-info-label">Role</span>
                            <span class="module-detail-info-value"><?php echo htmlspecialchars($jobTitle); ?></span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="module-detail-card">
                <div class="module-detail-card-header">
                    <div>
                        <span class="module-detail-section-kicker">Actions</span>
                        <h3 class="module-detail-card-title">Next steps</h3>
                    </div>
                </div>

                <div class="module-detail-card-body">
                    <div class="module-detail-action-list">
                        <?php if ($emailLink !== ''): ?>
                            <a href="<?php echo htmlspecialchars($emailLink); ?>" class="module-detail-action-link module-detail-action-link-primary">
                                <i class="fas fa-paper-plane"></i> Contact applicant
                            </a>
                        <?php endif; ?>

                        <?php if ($phoneLink !== ''): ?>
                            <a href="<?php echo htmlspecialchars($phoneLink); ?>" class="module-detail-action-link module-detail-action-link-secondary">
                                <i class="fas fa-phone-volume"></i> Call applicant
                            </a>
                        <?php endif; ?>

                        <?php if ($resumeUrl !== ''): ?>
                            <a href="<?php echo htmlspecialchars($resumeUrl); ?>" target="_blank" rel="noopener noreferrer" class="module-detail-action-link module-detail-action-link-secondary">
                                <i class="fas fa-file-arrow-down"></i> Review resume
                            </a>
                        <?php endif; ?>

                        <a href="list.php" class="module-detail-action-link module-detail-action-link-muted">
                            <i class="fas fa-arrow-left"></i> Back to applications
                        </a>
                    </div>
                </div>
            </section>

            <section class="module-detail-card">
                <div class="module-detail-card-header">
                    <div>
                        <span class="module-detail-section-kicker">Snapshot</span>
                        <h3 class="module-detail-card-title">Application summary</h3>
                    </div>
                </div>

                <div class="module-detail-card-body">
                    <div class="module-detail-stat-list">
                        <div class="module-detail-stat-row">
                            <span class="module-detail-stat-label">Status</span>
                            <span class="module-detail-stat-value">Reviewed</span>
                        </div>
                        <div class="module-detail-stat-row">
                            <span class="module-detail-stat-label">Applied for</span>
                            <span class="module-detail-stat-value"><?php echo htmlspecialchars($jobTitle); ?></span>
                        </div>
                        <div class="module-detail-stat-row">
                            <span class="module-detail-stat-label">Resume</span>
                            <span class="module-detail-stat-value"><?php echo $resumeUrl !== '' ? 'Attached' : 'Not attached'; ?></span>
                        </div>
                        <div class="module-detail-stat-row">
                            <span class="module-detail-stat-label">Submitted</span>
                            <span class="module-detail-stat-value"><?php echo htmlspecialchars($appliedLabel); ?></span>
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
