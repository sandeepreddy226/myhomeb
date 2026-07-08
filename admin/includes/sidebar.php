<?php
// Include config
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';

$current_route = strtolower(str_replace('\\', '/', $_SERVER['PHP_SELF']));

$is_dashboard = strpos($current_route, '/admin/dashboard.php') !== false;
$is_banners = strpos($current_route, '/modules/banners/') !== false;
$is_events = strpos($current_route, '/modules/events/') !== false;
$is_activities = strpos($current_route, '/modules/activities/') !== false;
$is_gallery = strpos($current_route, '/modules/gallery/') !== false;
$is_testimonials = strpos($current_route, '/modules/testimonials/') !== false;
$is_contacts = strpos($current_route, '/modules/messages/') !== false;
$is_settings = strpos($current_route, '/modules/settings/') !== false;
?>
<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-header">
        <a href="<?php echo ADMIN_URL; ?>dashboard.php" class="admin-sidebar-logo" aria-label="Open dashboard">
            <span class="admin-sidebar-logo-mark">
                <img src="<?php echo ASSETS_URL; ?>images/fav.png" alt="My Home Org">
            </span>
            <span class="admin-sidebar-logo-copy">
                <span class="admin-sidebar-logo-text">My Home Admin</span>
                <span class="admin-sidebar-logo-subtext">Control center</span>
            </span>
        </a>

        <button class="admin-sidebar-toggle" id="sidebarToggle" type="button" aria-label="Collapse sidebar">
            <i class="fas fa-chevron-left"></i>
            <i class="fas fa-chevron-right" style="display: none;"></i>
        </button>
    </div>

    <nav class="admin-sidebar-menu">
        <div class="admin-sidebar-section-label">Workspace</div>

        <ul class="admin-sidebar-nav">
            <li class="admin-sidebar-item">
                <a href="<?php echo ADMIN_URL; ?>dashboard.php"
                    class="admin-sidebar-link <?php echo $is_dashboard ? 'active' : ''; ?>"
                    title="Dashboard">
                    <div class="admin-sidebar-link-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <span class="admin-sidebar-link-text">Dashboard</span>
                </a>
            </li>

            <li class="admin-sidebar-item">
                <a href="<?php echo ADMIN_URL; ?>modules/events/list.php"
                    class="admin-sidebar-link <?php echo $is_events ? 'active' : ''; ?>"
                    title="Events">
                    <div class="admin-sidebar-link-icon">
                        <i class="fas fa-calendar-days"></i>
                    </div>
                    <span class="admin-sidebar-link-text">Events</span>
                </a>
            </li>

            <li class="admin-sidebar-item">
                <a href="<?php echo ADMIN_URL; ?>modules/activities/list.php"
                    class="admin-sidebar-link <?php echo $is_activities ? 'active' : ''; ?>"
                    title="Activities">
                    <div class="admin-sidebar-link-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <span class="admin-sidebar-link-text">Activities</span>
                </a>
            </li>

            <li class="admin-sidebar-item">
                <a href="<?php echo ADMIN_URL; ?>modules/banners/list.php"
                    class="admin-sidebar-link <?php echo $is_banners ? 'active' : ''; ?>"
                    title="Banners">
                    <div class="admin-sidebar-link-icon">
                        <i class="fas fa-images"></i>
                    </div>
                    <span class="admin-sidebar-link-text">Banners</span>
                </a>
            </li>

            <li class="admin-sidebar-item">
                <a href="<?php echo ADMIN_URL; ?>modules/gallery/list.php"
                    class="admin-sidebar-link <?php echo $is_gallery ? 'active' : ''; ?>"
                    title="Gallery">
                    <div class="admin-sidebar-link-icon">
                        <i class="fas fa-camera"></i>
                    </div>
                    <span class="admin-sidebar-link-text">Gallery</span>
                </a>
            </li>

            <li class="admin-sidebar-item">
                <a href="<?php echo ADMIN_URL; ?>modules/testimonials/list.php"
                    class="admin-sidebar-link <?php echo $is_testimonials ? 'active' : ''; ?>"
                    title="Testimonials">
                    <div class="admin-sidebar-link-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="admin-sidebar-link-text">Testimonials</span>
                </a>
            </li>
<!-- In admin/includes/sidebar.php or wherever your sidebar is -->

<li class="admin-sidebar-item">
    <a href="<?php echo ADMIN_URL; ?>modules/donations/list.php"
        class="admin-sidebar-link <?php echo $is_donations ? 'active' : ''; ?>"
        title="Donations">
        <div class="admin-sidebar-link-icon">
            <i class="fas fa-hand-holding-heart"></i>
            <?php
            try {
                $new_donations = $pdo->query("SELECT COUNT(*) FROM donations WHERE is_read = 0")->fetchColumn();
                if ($new_donations > 0):
                    ?>
                    <span class="admin-sidebar-badge"><?php echo $new_donations; ?></span>
                <?php endif;
            } catch (Exception $e) {
            } ?>
        </div>
        <span class="admin-sidebar-link-text">Donations</span>
    </a>
</li>
            <li class="admin-sidebar-item">
                <a href="<?php echo ADMIN_URL; ?>modules/contacts/list.php"
                    class="admin-sidebar-link <?php echo $is_contacts ? 'active' : ''; ?>"
                    title="Messages">
                    <div class="admin-sidebar-link-icon">
                        <i class="fas fa-envelope"></i>
                        <?php
                        try {
                            $new_msgs = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();
                            if ($new_msgs > 0):
                                ?>
                                <span class="admin-sidebar-badge"><?php echo $new_msgs; ?></span>
                            <?php endif;
                        } catch (Exception $e) {
                        } ?>
                    </div>
                    <span class="admin-sidebar-link-text">Messages</span>
                </a>
            </li>

            <li class="admin-sidebar-item">
                <a href="<?php echo ADMIN_URL; ?>modules/settings/index.php"
                    class="admin-sidebar-link <?php echo $is_settings ? 'active' : ''; ?>"
                    title="Settings">
                    <div class="admin-sidebar-link-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <span class="admin-sidebar-link-text">Settings</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>