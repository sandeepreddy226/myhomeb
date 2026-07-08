<?php
define('ROOT_PATH', true);
$page_title = 'View Message';
$page_css = ['modules.css'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
$stmt->execute([$id]);
$message = $stmt->fetch();

if (!$message) {
    header("Location: list.php");
    exit();
}

$stmt = $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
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

$senderName = trim((string) ($message['name'] ?? 'Contact Sender'));
$senderEmail = trim((string) ($message['email'] ?? ''));
$senderPhone = trim((string) ($message['phone'] ?? ''));
$subject = trim((string) ($message['subject'] ?? ''));
$subject = $subject !== '' ? $subject : 'No subject provided';
$messageBody = trim((string) ($message['message'] ?? ''));
$messageBody = $messageBody !== '' ? $messageBody : 'No message content was submitted.';
$receivedAt = !empty($message['created_at']) ? strtotime($message['created_at']) : false;
$receivedLabel = $receivedAt ? date('F j, Y \a\t g:i a', $receivedAt) : 'Unknown time';
$receivedShort = $receivedAt ? date('M d, Y', $receivedAt) : 'Unknown date';
$replyLink = $senderEmail !== '' ? 'mailto:' . $senderEmail : '';
$phoneDigits = $senderPhone !== '' ? preg_replace('/[^0-9+]/', '', $senderPhone) : '';
$phoneLink = $phoneDigits !== '' ? 'tel:' . $phoneDigits : '';
$senderInitials = bhcr_admin_initials($senderName, 'CM');

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <span class="module-detail-page-kicker">Inbox Detail</span>
            <h1><i class="fas fa-envelope-open me-2"></i>View Message</h1>
            <p>Review the full enquiry, keep the sender details close at hand, and reply faster from one screen.</p>
        </div>
        <div class="admin-module-actions">
            <?php if ($replyLink !== ''): ?>
                <a href="<?php echo htmlspecialchars($replyLink); ?>" class="btn-add">
                    <i class="fas fa-reply"></i> Reply by Email
                </a>
            <?php endif; ?>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-list-ul me-2"></i> Back to Inbox
            </a>
        </div>
    </div>
</div>

<div class="admin-module-form module-detail-shell">
    <div class="module-detail-page">
        <div class="module-detail-stack">
            <section class="module-detail-hero">
                <div class="module-detail-hero-top">
                    <div class="module-detail-avatar"><?php echo htmlspecialchars($senderInitials); ?></div>
                    <div class="module-detail-hero-copy">
                        <span class="module-detail-hero-kicker">Contact Message</span>
                        <h2 class="module-detail-hero-title"><?php echo htmlspecialchars($subject); ?></h2>
                        <p class="module-detail-hero-subtitle">
                            From <?php echo htmlspecialchars($senderName); ?>
                            <?php if ($senderEmail !== ''): ?>
                                via <?php echo htmlspecialchars($senderEmail); ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="module-detail-hero-side">
                        <span class="module-detail-inline-chip module-detail-inline-chip-success">
                            <i class="fas fa-circle-check"></i> Read
                        </span>
                        <span class="module-detail-meta-chip">
                            <i class="fas fa-clock"></i> <?php echo htmlspecialchars($receivedShort); ?>
                        </span>
                    </div>
                </div>

                <div class="module-detail-badge-row">
                    <?php if ($senderEmail !== ''): ?>
                        <span class="module-detail-badge">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo htmlspecialchars($senderEmail); ?></span>
                        </span>
                    <?php endif; ?>

                    <?php if ($senderPhone !== ''): ?>
                        <span class="module-detail-badge">
                            <i class="fas fa-phone"></i>
                            <span><?php echo htmlspecialchars($senderPhone); ?></span>
                        </span>
                    <?php endif; ?>

                    <span class="module-detail-badge">
                        <i class="fas fa-calendar-days"></i>
                        <span>Received <?php echo htmlspecialchars($receivedLabel); ?></span>
                    </span>
                </div>
            </section>

            <section class="module-detail-card">
                <div class="module-detail-card-header">
                    <div>
                        <span class="module-detail-section-kicker">Message Body</span>
                        <h3 class="module-detail-card-title">Original enquiry</h3>
                    </div>
                    <span class="module-detail-card-note">Keep the sender's wording intact for reference and follow-up.</span>
                </div>

                <div class="module-detail-card-body">
                    <div class="module-detail-message-body">
                        <?php echo nl2br(htmlspecialchars($messageBody)); ?>
                    </div>
                </div>
            </section>
        </div>

        <aside class="module-detail-stack">
            <section class="module-detail-card">
                <div class="module-detail-card-header">
                    <div>
                        <span class="module-detail-section-kicker">Sender</span>
                        <h3 class="module-detail-card-title">Contact details</h3>
                    </div>
                </div>

                <div class="module-detail-card-body">
                    <div class="module-detail-info-grid">
                        <div class="module-detail-info-item">
                            <span class="module-detail-info-label">Name</span>
                            <span class="module-detail-info-value"><?php echo htmlspecialchars($senderName); ?></span>
                        </div>
                        <div class="module-detail-info-item">
                            <span class="module-detail-info-label">Email</span>
                            <span class="module-detail-info-value">
                                <?php if ($replyLink !== ''): ?>
                                    <a href="<?php echo htmlspecialchars($replyLink); ?>" class="module-detail-meta-link"><?php echo htmlspecialchars($senderEmail); ?></a>
                                <?php else: ?>
                                    <span class="module-detail-info-value-muted">Not provided</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="module-detail-info-item">
                            <span class="module-detail-info-label">Phone</span>
                            <span class="module-detail-info-value">
                                <?php if ($phoneLink !== ''): ?>
                                    <a href="<?php echo htmlspecialchars($phoneLink); ?>" class="module-detail-meta-link"><?php echo htmlspecialchars($senderPhone); ?></a>
                                <?php elseif ($senderPhone !== ''): ?>
                                    <span class="module-detail-info-value-muted"><?php echo htmlspecialchars($senderPhone); ?></span>
                                <?php else: ?>
                                    <span class="module-detail-info-value-muted">Not provided</span>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="module-detail-card">
                <div class="module-detail-card-header">
                    <div>
                        <span class="module-detail-section-kicker">Actions</span>
                        <h3 class="module-detail-card-title">Quick follow-up</h3>
                    </div>
                </div>

                <div class="module-detail-card-body">
                    <div class="module-detail-action-list">
                        <?php if ($replyLink !== ''): ?>
                            <a href="<?php echo htmlspecialchars($replyLink); ?>" class="module-detail-action-link module-detail-action-link-primary">
                                <i class="fas fa-paper-plane"></i> Reply to sender
                            </a>
                        <?php endif; ?>

                        <?php if ($phoneLink !== ''): ?>
                            <a href="<?php echo htmlspecialchars($phoneLink); ?>" class="module-detail-action-link module-detail-action-link-secondary">
                                <i class="fas fa-phone-volume"></i> Call sender
                            </a>
                        <?php endif; ?>

                        <a href="list.php" class="module-detail-action-link module-detail-action-link-muted">
                            <i class="fas fa-arrow-left"></i> Back to inbox
                        </a>
                    </div>
                </div>
            </section>

            <section class="module-detail-card">
                <div class="module-detail-card-header">
                    <div>
                        <span class="module-detail-section-kicker">Snapshot</span>
                        <h3 class="module-detail-card-title">Message summary</h3>
                    </div>
                </div>

                <div class="module-detail-card-body">
                    <div class="module-detail-stat-list">
                        <div class="module-detail-stat-row">
                            <span class="module-detail-stat-label">Status</span>
                            <span class="module-detail-stat-value">Read</span>
                        </div>
                        <div class="module-detail-stat-row">
                            <span class="module-detail-stat-label">Subject</span>
                            <span class="module-detail-stat-value"><?php echo htmlspecialchars($subject); ?></span>
                        </div>
                        <div class="module-detail-stat-row">
                            <span class="module-detail-stat-label">Received</span>
                            <span class="module-detail-stat-value"><?php echo htmlspecialchars($receivedLabel); ?></span>
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>
