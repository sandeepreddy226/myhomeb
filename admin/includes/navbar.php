<?php
// Include config
require_once __DIR__ . '/../config/constants.php';

$page_heading = $page_title ?? 'Dashboard';
?>
<!-- Navbar -->
<nav class="admin-navbar" id="adminNavbar">
    <div class="admin-navbar-left">
        <button class="admin-navbar-toggle" id="sidebarToggleBtn" type="button" aria-label="Open sidebar">
            <i class="fas fa-bars"></i>
        </button>

        <div class="admin-navbar-brand">
            <span class="admin-brand-text"><?php echo htmlspecialchars($page_heading); ?></span>
            <span class="admin-brand-subtext">Manage your admin content from one place.</span>
        </div>
    </div>

    <div class="admin-navbar-center">
        <label class="admin-navbar-search" for="adminGlobalSearch">
            <i class="fas fa-search"></i>
            <input
                type="search"
                id="adminGlobalSearch"
                placeholder="Search this screen..."
                autocomplete="off">
            <button
                class="admin-navbar-search-clear"
                id="adminGlobalSearchClear"
                type="button"
                aria-label="Clear search">
                <i class="fas fa-times"></i>
            </button>
        </label>
    </div>

    <div class="admin-navbar-right">
        <a href="<?php echo BASE_URL; ?>" class="admin-navbar-link admin-navbar-link-light" target="_blank" rel="noopener noreferrer">
            <i class="fas fa-arrow-up-right-from-square"></i>
            <span>View Site</span>
        </a>
        <a href="<?php echo ADMIN_URL; ?>logout.php" class="admin-navbar-link admin-navbar-link-danger">
            <i class="fas fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>
    </div>
</nav>
