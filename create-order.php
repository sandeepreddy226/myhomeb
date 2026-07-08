<?php
// create-order.php - Create Razorpay Order

// Define ROOT_PATH
define('ROOT_PATH', true);

// Start session
session_start();

// Load configurations
require_once 'admin/config/db.php';
require_once 'admin/config/razorpay.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get and sanitize form data
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $amount = intval($_POST['amount'] ?? 0) * 100; // Convert to paise (₹1 = 100 paise)
        
        // Validate input
        $errors = [];
        if (empty($name)) {
            $errors[] = "Name is required";
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Valid email is required";
        }
        if (empty($phone) || strlen($phone) < 10) {
            $errors[] = "Valid phone number is required";
        }
        if ($amount < 100) { // Minimum ₹1
            $errors[] = "Minimum donation amount is ₹1";
        }
        
        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => implode(', ', $errors)
            ]);
            exit;
        }
        
        // Create Razorpay Order
        $orderData = [
            'receipt' => 'donation_' . time(),
            'amount' => $amount,
            'currency' => RAZORPAY_CURRENCY,
            'payment_capture' => 1,
            'notes' => [
                'name' => $name,
                'email' => $email,
                'phone' => $phone
            ]
        ];
        
        $razorpayOrder = $api->order->create($orderData);
        
        // Store in session for verification
        $_SESSION['donation_data'] = [
            'order_id' => $razorpayOrder['id'],
            'amount' => $amount,
            'name' => $name,
            'email' => $email,
            'phone' => $phone
        ];
        
        // Return success response
        echo json_encode([
            'success' => true,
            'order_id' => $razorpayOrder['id'],
            'amount' => $amount,
            'key' => RAZORPAY_KEY_ID,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'currency' => RAZORPAY_CURRENCY
        ]);
        
    } catch (Exception $e) {
        // Log error for debugging
        error_log("Razorpay Order Creation Error: " . $e->getMessage());
        
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create order. Please try again.'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>