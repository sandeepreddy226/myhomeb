<?php
session_start();
session_unset();
session_destroy();

define('ROOT_PATH', true);
require_once __DIR__ . '/config/constants.php';

header('Location: ' . LOGIN_URL);
exit;
?>
