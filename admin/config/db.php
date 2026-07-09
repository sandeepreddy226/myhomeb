<?php
defined('ROOT_PATH') or die('Direct access not allowed');

if (!defined('BASE_URL')) {
    require_once __DIR__ . '/constants.php';
}

require_once __DIR__ . '/flash.php';

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'myhome_db');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $bannerHighlightColumn = $pdo->query("SHOW COLUMNS FROM `banners` LIKE 'title_highlight'")->fetch();
    if (!$bannerHighlightColumn) {
        $pdo->exec("ALTER TABLE `banners` ADD COLUMN `title_highlight` varchar(255) DEFAULT NULL AFTER `title`");
    }
} catch (PDOException $e) {
    http_response_code(500);
    exit("Database connection failed: " . $e->getMessage());
}
?>
