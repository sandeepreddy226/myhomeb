<?php
// admin/config/razorpay.php - Razorpay Configuration

defined('ROOT_PATH') or die('Direct access not allowed');

// Load Composer autoload
require_once __DIR__ . '/../../vendor/autoload.php';

use Razorpay\Api\Api;

// Your Razorpay API Keys
// Get from: https://dashboard.razorpay.com/app/keys
// Test Keys (for development)
$keyId = "rzp_test_RxizQDyxG1bASz"; // Replace with your test key
$keySecret = "Y7O20oKHajdcjd2sjx1lMwvB"; // Replace with your test secret

// Production Keys (uncomment when going live)
// $keyId = "rzp_live_xxxxxxxxxxxxxxxx";
// $keySecret = "xxxxxxxxxxxxxxxxxxxxxxxx";

// Initialize Razorpay API
$api = new Api($keyId, $keySecret);

// Define constants for easy access
define('RAZORPAY_KEY_ID', $keyId);
define('RAZORPAY_KEY_SECRET', $keySecret);
define('RAZORPAY_CURRENCY', 'INR');
?>