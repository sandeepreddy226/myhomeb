<?php
define('ROOT_PATH', true);
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $stmt = $pdo->prepare("SELECT image FROM banners WHERE id = ?");
    $stmt->execute([$id]);
    $banner = $stmt->fetch();
    
    if ($banner) {
        $upload_dir = ROOT_DIR . 'uploads/banners/';
        if (!empty($banner['image']) && file_exists($upload_dir . $banner['image'])) {
            unlink($upload_dir . $banner['image']);
        }
        
        $stmt = $pdo->prepare("DELETE FROM banners WHERE id = ?");
        $stmt->execute([$id]);
        bhcr_set_flash('admin_banners_list', 'success', 'Banner deleted successfully!');
    } else {
        bhcr_set_flash('admin_banners_list', 'error', 'Banner not found!');
    }
} catch (Exception $e) {
    bhcr_set_flash('admin_banners_list', 'error', 'Failed to delete banner: ' . $e->getMessage());
}

header('Location: list.php');
exit();
?>