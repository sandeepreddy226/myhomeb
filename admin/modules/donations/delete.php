<?php
define('ROOT_PATH', true);
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $stmt = $pdo->prepare("DELETE FROM donations WHERE id = ?");
    $stmt->execute([$id]);
    bhcr_set_flash('admin_donations_list', 'success', 'Donation deleted successfully!');
} catch (Exception $e) {
    bhcr_set_flash('admin_donations_list', 'error', 'Failed to delete donation.');
}

header('Location: list.php');
exit();
?>