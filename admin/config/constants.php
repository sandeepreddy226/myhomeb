<?php
defined('ROOT_PATH') or die('Direct access not allowed');

/*
|--------------------------------------------------------------------------
| Detect protocol & host
|--------------------------------------------------------------------------
*/
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    /*
    |--------------------------------------------------------------------------
    | Auto detect base path safely
    |--------------------------------------------------------------------------
    */
    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\');
    $basePath = $basePath === '.' ? '' : $basePath;

    /*
    |--------------------------------------------------------------------------
    | If inside an admin or public login entry, remove it for frontend base
    |--------------------------------------------------------------------------
    */
    foreach (['/admin', '/login'] as $entryPath) {
        $entryPos = strpos($basePath, $entryPath);

        if ($entryPos !== false) {
            $basePath = substr($basePath, 0, $entryPos);
            break;
        }
    }

    define('BASE_URL', $protocol . '://' . $host . $basePath . '/');
}

/*
|--------------------------------------------------------------------------
| Public login URL alias
|--------------------------------------------------------------------------
*/
if (!defined('LOGIN_URL')) {
    define('LOGIN_URL', BASE_URL . 'login/');
}

/*
|--------------------------------------------------------------------------
| Admin URL
|--------------------------------------------------------------------------
*/
if (!defined('ADMIN_URL')) {
    define('ADMIN_URL', BASE_URL . 'admin/');
}

/*
|--------------------------------------------------------------------------
| Absolute server paths
|--------------------------------------------------------------------------
*/
if (!defined('ADMIN_DIR')) {
    define('ADMIN_DIR', dirname(__DIR__) . '/');
}
if (!defined('ROOT_DIR')) {
    define('ROOT_DIR', dirname(ADMIN_DIR) . '/');
}
if (!defined('INCLUDES_PATH')) {
    define('INCLUDES_PATH', ADMIN_DIR . 'includes/');
}
if (!defined('MODULES_PATH')) {
    define('MODULES_PATH', ADMIN_DIR . 'modules/');
}

/*
|--------------------------------------------------------------------------
| Assets
|--------------------------------------------------------------------------
*/
if (!defined('ASSETS_URL')) {
    define('ASSETS_URL', ADMIN_URL . 'assets/');
}
if (!defined('ASSETS_PATH')) {
    define('ASSETS_PATH', ADMIN_DIR . 'assets/');
}
