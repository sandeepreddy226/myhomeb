<?php
// Allow config includes
define('ROOT_PATH', true);

// Page Settings
$page_title = 'Dashboard';
$page_css   = 'dashboard.css';
$page_js    = 'admin-dashboard.js';

// Load Core Files
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth_check.php';

// Dashboard counts - Updated for your schema
$banner_count = $event_count = $activity_count = $gallery_count = 0;
$testimonial_count = $message_count = $settings_count = 0;

try {
    $banner_count       = $pdo->query("SELECT COUNT(*) FROM banners WHERE is_active = 1")->fetchColumn();
    $event_count        = $pdo->query("SELECT COUNT(*) FROM events WHERE status = 1")->fetchColumn();
    $activity_count     = $pdo->query("SELECT COUNT(*) FROM activities WHERE status = 1")->fetchColumn();
    $gallery_count      = $pdo->query("SELECT COUNT(*) FROM gallery_images")->fetchColumn();
    $testimonial_count  = $pdo->query("SELECT COUNT(*) FROM testimonials WHERE is_active = 1")->fetchColumn();
    $message_count      = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();
    $settings_count     = $pdo->query("SELECT COUNT(*) FROM site_settings")->fetchColumn();
} catch (Exception $e) {
    // Optional: log error
    error_log("Dashboard error: " . $e->getMessage());
}

$content_total = (int) $banner_count + (int) $event_count + (int) $activity_count + (int) $gallery_count + (int) $testimonial_count;
$dashboard_date = date('l, F j, Y');

// Include header
require_once INCLUDES_PATH . 'header.php';
?>
<div class="admin-dashboard">
    <div class="admin-dashboard-hero">
        <div class="admin-dashboard-hero-top">
            <div class="admin-dashboard-hero-main">
                <div class="admin-dashboard-kicker-row">
                    <span class="admin-dashboard-kicker">Dashboard</span>
                    <span class="admin-dashboard-date-chip">
                        <i class="fas fa-calendar-alt"></i>
                        <?php echo $dashboard_date; ?>
                    </span>
                </div>

                <h1 class="admin-dashboard-title">Welcome to My Home Organization Admin Panel</h1>
                <p class="admin-dashboard-subtitle">Manage events, activities, gallery, testimonials, and website content from one place. Keep your community engaged and informed.</p>

                <div class="admin-dashboard-pills">
                    <span class="admin-dashboard-pill">
                        <i class="fas fa-calendar-check"></i>
                        <?php echo (int) $event_count; ?> Active Events
                    </span>
                    <span class="admin-dashboard-pill">
                        <i class="fas fa-hand-holding-heart"></i>
                        <?php echo (int) $activity_count; ?> Active Activities
                    </span>
                    <span class="admin-dashboard-pill">
                        <i class="fas fa-envelope"></i>
                        <?php echo (int) $message_count; ?> Unread Messages
                    </span>
                    <span class="admin-dashboard-pill">
                        <i class="fas fa-star"></i>
                        <?php echo (int) $testimonial_count; ?> Testimonials
                    </span>
                </div>

                <div class="admin-dashboard-hero-actions">
                    <a href="<?php echo ADMIN_URL; ?>modules/events/list.php" class="admin-dashboard-action admin-dashboard-action-primary">
                        <i class="fas fa-calendar-plus"></i>
                        <span>Manage Events</span>
                    </a>
                    <a href="<?php echo ADMIN_URL; ?>modules/messages/list.php" class="admin-dashboard-action admin-dashboard-action-secondary">
                        <i class="fas fa-envelope-open-text"></i>
                        <span>Open Inbox</span>
                    </a>
                </div>
            </div>

            <div class="admin-dashboard-hero-side">
                <div class="admin-dashboard-quicklinks-card">
                    <div class="admin-dashboard-quicklinks-title">Quick Actions</div>
                    <div class="admin-dashboard-quicklinks">
                        <a href="<?php echo ADMIN_URL; ?>modules/events/add.php" class="admin-dashboard-quicklink">
                            <span class="admin-dashboard-quicklink-icon"><i class="fas fa-plus"></i></span>
                            <span>Add Event</span>
                        </a>
                        <a href="<?php echo ADMIN_URL; ?>modules/activities/add.php" class="admin-dashboard-quicklink">
                            <span class="admin-dashboard-quicklink-icon"><i class="fas fa-plus"></i></span>
                            <span>Add Activity</span>
                        </a>
                        <a href="<?php echo ADMIN_URL; ?>modules/banners/add.php" class="admin-dashboard-quicklink">
                            <span class="admin-dashboard-quicklink-icon"><i class="fas fa-image"></i></span>
                            <span>Add Banner</span>
                        </a>
                        <a href="<?php echo ADMIN_URL; ?>modules/gallery/add.php" class="admin-dashboard-quicklink">
                            <span class="admin-dashboard-quicklink-icon"><i class="fas fa-camera"></i></span>
                            <span>Add Gallery</span>
                        </a>
                        <a href="<?php echo ADMIN_URL; ?>modules/testimonials/add.php" class="admin-dashboard-quicklink">
                            <span class="admin-dashboard-quicklink-icon"><i class="fas fa-star"></i></span>
                            <span>Add Testimonial</span>
                        </a>
                        <a href="<?php echo ADMIN_URL; ?>modules/settings/index.php" class="admin-dashboard-quicklink">
                            <span class="admin-dashboard-quicklink-icon"><i class="fas fa-cog"></i></span>
                            <span>Settings</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-dashboard-stats">
        <!-- Events Card -->
        <div class="admin-stat-card admin-stat-card-primary">
            <div class="admin-stat-card-header">
                <div class="admin-stat-icon admin-stat-icon-primary">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <span class="admin-stat-tag">Events</span>
            </div>
            <div class="admin-stat-card-body">
                <p class="admin-stat-label">Active Events</p>
                <h3 class="admin-stat-value"><?php echo $event_count; ?></h3>
                <p class="admin-stat-note">Upcoming and ongoing events</p>
            </div>
            <div class="admin-stat-card-footer">
                <a href="<?php echo ADMIN_URL; ?>modules/events/list.php" class="admin-stat-link">
                    Manage Events
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Activities Card -->
        <div class="admin-stat-card admin-stat-card-success">
            <div class="admin-stat-card-header">
                <div class="admin-stat-icon admin-stat-icon-success">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <span class="admin-stat-tag">Activities</span>
            </div>
            <div class="admin-stat-card-body">
                <p class="admin-stat-label">Active Activities</p>
                <h3 class="admin-stat-value"><?php echo $activity_count; ?></h3>
                <p class="admin-stat-note">Ongoing community initiatives</p>
            </div>
            <div class="admin-stat-card-footer">
                <a href="<?php echo ADMIN_URL; ?>modules/activities/list.php" class="admin-stat-link">
                    Manage Activities
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Banners Card -->
        <div class="admin-stat-card admin-stat-card-warning">
            <div class="admin-stat-card-header">
                <div class="admin-stat-icon admin-stat-icon-warning">
                    <i class="fa-solid fa-images"></i>
                </div>
                <span class="admin-stat-tag">Banners</span>
            </div>
            <div class="admin-stat-card-body">
                <p class="admin-stat-label">Active Banners</p>
                <h3 class="admin-stat-value"><?php echo $banner_count; ?></h3>
                <p class="admin-stat-note">Homepage slider banners</p>
            </div>
            <div class="admin-stat-card-footer">
                <a href="<?php echo ADMIN_URL; ?>modules/banners/list.php" class="admin-stat-link">
                    Manage Banners
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Gallery Card -->
        <div class="admin-stat-card admin-stat-card-info">
            <div class="admin-stat-card-header">
                <div class="admin-stat-icon admin-stat-icon-info">
                    <i class="fa-solid fa-camera"></i>
                </div>
                <span class="admin-stat-tag">Gallery</span>
            </div>
            <div class="admin-stat-card-body">
                <p class="admin-stat-label">Gallery Images</p>
                <h3 class="admin-stat-value"><?php echo $gallery_count; ?></h3>
                <p class="admin-stat-note">Photos in the gallery</p>
            </div>
            <div class="admin-stat-card-footer">
                <a href="<?php echo ADMIN_URL; ?>modules/gallery/list.php" class="admin-stat-link">
                    Manage Gallery
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Testimonials Card -->
        <div class="admin-stat-card admin-stat-card-secondary">
            <div class="admin-stat-card-header">
                <div class="admin-stat-icon admin-stat-icon-secondary">
                    <i class="fa-solid fa-star"></i>
                </div>
                <span class="admin-stat-tag">Testimonials</span>
            </div>
            <div class="admin-stat-card-body">
                <p class="admin-stat-label">Active Testimonials</p>
                <h3 class="admin-stat-value"><?php echo $testimonial_count; ?></h3>
                <p class="admin-stat-note">User feedback and reviews</p>
            </div>
            <div class="admin-stat-card-footer">
                <a href="<?php echo ADMIN_URL; ?>modules/testimonials/list.php" class="admin-stat-link">
                    Manage Testimonials
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Messages Card -->
        <div class="admin-stat-card admin-stat-card-danger">
            <div class="admin-stat-card-header">
                <div class="admin-stat-icon admin-stat-icon-danger">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <span class="admin-stat-tag">Messages</span>
            </div>
            <div class="admin-stat-card-body">
                <p class="admin-stat-label">Unread Messages</p>
                <h3 class="admin-stat-value"><?php echo $message_count; ?></h3>
                <p class="admin-stat-note">Contact form submissions</p>
            </div>
            <div class="admin-stat-card-footer">
                <a href="<?php echo ADMIN_URL; ?>modules/messages/list.php" class="admin-stat-link">
                    Open Inbox
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Settings Card -->
        <div class="admin-stat-card admin-stat-card-info">
            <div class="admin-stat-card-header">
                <div class="admin-stat-icon admin-stat-icon-info">
                    <i class="fa-solid fa-gear"></i>
                </div>
                <span class="admin-stat-tag">System</span>
            </div>
            <div class="admin-stat-card-body">
                <p class="admin-stat-label">Settings</p>
                <h3 class="admin-stat-value"><?php echo $settings_count; ?></h3>
                <p class="admin-stat-note">Site configuration</p>
            </div>
            <div class="admin-stat-card-footer">
                <a href="<?php echo ADMIN_URL; ?>modules/settings/index.php" class="admin-stat-link">
                    Open Settings
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="admin-dashboard-tables">
        <!-- Recent Messages Table -->
        <div class="admin-table-card">
            <div class="admin-table-header">
                <h4 class="admin-table-title">
                    <i class="fas fa-envelope me-2"></i>
                    Recent Messages
                </h4>
                <a href="<?php echo ADMIN_URL; ?>modules/messages/list.php" class="admin-table-link">
                    View All <i class="fas fa-external-link-alt ms-1"></i>
                </a>
            </div>
            <div class="admin-table-body">
                <?php
                try {
                    $msg = $pdo->query("SELECT id, name, email, created_at, is_read FROM contact_messages ORDER BY id DESC LIMIT 10");
                    if ($msg->rowCount() > 0):
                ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($msg as $m): ?>
                        <tr>
                            <td><strong>#<?php echo $m['id']; ?></strong></td>
                            <td>
                                <div class="admin-table-user">
                                    <div class="admin-table-user-avatar">
                                        <?php echo strtoupper(substr($m['name'], 0, 1)); ?>
                                    </div>
                                    <div class="admin-table-user-info">
                                        <div class="admin-table-user-name" title="<?php echo htmlspecialchars($m['name']); ?>"><?php echo htmlspecialchars($m['name']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="admin-table-ellipsis" title="<?php echo htmlspecialchars($m['email']); ?>"><?php echo htmlspecialchars($m['email']); ?></span></td>
                            <td><?php echo date("M d, Y", strtotime($m['created_at'])); ?></td>
                            <td>
                                <span class="admin-table-status <?php echo $m['is_read'] == 0 ? 'new' : 'read'; ?>">
                                    <i class="fas <?php echo $m['is_read'] == 0 ? 'fa-envelope' : 'fa-check-circle'; ?> me-1"></i>
                                    <?php echo $m['is_read'] == 0 ? 'New' : 'Read'; ?>
                                </span>
                            </td>
                            <td>
                                <div class="admin-table-actions">
                                    <a href="<?php echo ADMIN_URL; ?>modules/messages/view.php?id=<?php echo $m['id']; ?>" 
                                       class="admin-table-action admin-table-action-icon" title="View Message" aria-label="View message">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="admin-table-empty">
                    <i class="fas fa-inbox fa-2x"></i>
                    <p>No messages found</p>
                </div>
                <?php endif; } catch (Exception $e) { ?>
                <div class="admin-table-empty">
                    <i class="fas fa-exclamation-circle fa-2x"></i>
                    <p>Unable to load messages</p>
                </div>
                <?php } ?>
            </div>
        </div>

        <!-- Recent Events Table -->
        <div class="admin-table-card">
            <div class="admin-table-header">
                <h4 class="admin-table-title">
                    <i class="fas fa-calendar me-2"></i>
                    Upcoming Events
                </h4>
                <a href="<?php echo ADMIN_URL; ?>modules/events/list.php" class="admin-table-link">
                    View All <i class="fas fa-external-link-alt ms-1"></i>
                </a>
            </div>
            <div class="admin-table-body">
                <?php
                try {
                    $events = $pdo->query("SELECT id, event_title, event_category, event_date, location, status FROM events WHERE status = 1 ORDER BY event_date ASC LIMIT 10");
                    if ($events->rowCount() > 0):
                ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Event</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Location</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $e): ?>
                        <tr>
                            <td><strong>#<?php echo $e['id']; ?></strong></td>
                            <td>
                                <div class="admin-table-user">
                                    <div class="admin-table-user-info">
                                        <div class="admin-table-user-name" title="<?php echo htmlspecialchars($e['event_title']); ?>"><?php echo htmlspecialchars($e['event_title']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="admin-table-badge"><?php echo htmlspecialchars($e['event_category']); ?></span></td>
                            <td><?php echo date("M d, Y", strtotime($e['event_date'])); ?></td>
                            <td><span class="admin-table-ellipsis" title="<?php echo htmlspecialchars($e['location']); ?>"><?php echo htmlspecialchars($e['location']); ?></span></td>
                            <td>
                                <div class="admin-table-actions">
                                    <a href="<?php echo ADMIN_URL; ?>modules/events/edit.php?id=<?php echo $e['id']; ?>" 
                                       class="admin-table-action admin-table-action-icon" title="Edit Event" aria-label="Edit event">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?php echo ADMIN_URL; ?>modules/events/view.php?id=<?php echo $e['id']; ?>" 
                                       class="admin-table-action admin-table-action-icon" title="View Event" aria-label="View event">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="admin-table-empty">
                    <i class="fas fa-calendar-plus fa-2x"></i>
                    <p>No upcoming events</p>
                </div>
                <?php endif; } catch (Exception $e) { ?>
                <div class="admin-table-empty">
                    <i class="fas fa-exclamation-circle fa-2x"></i>
                    <p>Unable to load events</p>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
require_once INCLUDES_PATH . 'footer.php';
?>