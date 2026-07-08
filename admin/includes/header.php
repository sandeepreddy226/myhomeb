<?php
// Load constants
require_once __DIR__ . '/../config/constants.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo $page_title ?? 'Dashboard'; ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo ASSETS_URL; ?>images/fav.png">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Core Admin CSS -->
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/base.css">
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/navbar.css">
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/sidebar.css">
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/modules.css">

    <!-- Page Specific CSS -->
    <?php if (!empty($page_css)): ?>
        <?php if (is_array($page_css)): ?>
            <?php foreach ($page_css as $css): ?>
                <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/<?php echo $css; ?>">
            <?php endforeach; ?>
        <?php else: ?>
            <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/<?php echo $page_css; ?>">
        <?php endif; ?>
    <?php endif; ?>

</head>
<body>

<!-- Include Navbar -->
<?php include_once INCLUDES_PATH . 'navbar.php'; ?>

<!-- Include Sidebar -->
<?php include_once INCLUDES_PATH . 'sidebar.php'; ?>

<div class="admin-main-wrapper">
    <main class="admin-main-content">
